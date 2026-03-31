<?php
// ============================================================
//  register.php  –  New user registration
//  - Validates all fields server-side
//  - Hashes password with bcrypt (password_hash + PASSWORD_BCRYPT)
//  - Checks for duplicate email before inserting
//  - Uses prepared statements throughout
// ============================================================

session_start();
require_once 'db.php';

// Redirect already-logged-in users
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $address  = trim($_POST['address']  ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    // ---- Validation ----
    if ($name === '' || $address === '' || $email === '' || $password === '' || $confirm === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $error = 'Password must contain at least one uppercase letter.';
    } elseif (!preg_match('/[0-9]/', $password)) {
        $error = 'Password must contain at least one number.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $db = getDB();

        // Check for duplicate email
        $stmt = $db->prepare('SELECT user_id FROM tbl_users WHERE user_email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'An account with that email already exists.';
        } else {
            // Hash password securely with bcrypt
            $hashed = password_hash($password, PASSWORD_BCRYPT);

            $insert = $db->prepare(
                'INSERT INTO tbl_users (user_full_name, user_address, user_email, user_pass)
                 VALUES (?, ?, ?, ?)'
            );
            $insert->bind_param('ssss', $name, $address, $email, $hashed);

            if ($insert->execute()) {
                $success = 'Account created successfully! You can now <a href="login.php">log in</a>.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
            $insert->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>ULan Emporium – Register</title>
    <link rel="icon" type="image/jpeg" href="images/Extras/logo_icon1.png">
</head>
<body>

<?php require_once 'nav.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h1>Create Account</h1>

        <?php if ($error !== ''): ?>
            <p class="auth-error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <p class="auth-success"><?= $success /* contains a trusted link – not user input */ ?></p>
        <?php endif; ?>

        <form method="POST" action="register.php" novalidate>
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name"
                       placeholder="Jane Smith"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address"
                       placeholder="123 Example Street, Preston"
                       value="<?= htmlspecialchars($_POST['address'] ?? '') ?>"
                       required>
            </div>

            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email"
                       placeholder="you@example.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       required autocomplete="email">
            </div>

            <div class="form-group">
                <label for="password">
                    Password
                    <span class="field-hint">Min 8 chars, 1 uppercase, 1 number</span>
                </label>
                <input type="password" id="password" name="password"
                       placeholder="Create a strong password"
                       required autocomplete="new-password">
            </div>

            <div class="form-group">
                <label for="confirm">Confirm Password</label>
                <input type="password" id="confirm" name="confirm"
                       placeholder="Repeat your password"
                       required autocomplete="new-password">
            </div>

            <button type="submit" class="auth-btn">Register</button>
        </form>

        <p class="auth-switch">Already have an account? <a href="login.php">Login here</a></p>
    </div>
</div>

<footer>
    <div class="Footy">
        <div class="FootyLinks">
            <h3>Links</h3>
            <a href="https://www.uclansu.co.uk" target="_blank">Students Union</a>
        </div>
        <div class="FootyContacts">
            <h3>Contact</h3>
            <p>Email: suinformation@uclan.ac.uk</p>
        </div>
        <div class="FootyLocation">
            <h3>Location</h3>
            <p>University of Lancashire Students Union</p>
            <p>Fylde Road, Preston, PR1 7BY</p>
        </div>
    </div>
</footer>

</body>
</html>
