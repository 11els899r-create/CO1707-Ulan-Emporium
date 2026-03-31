<?php
// ============================================================
//  checkout.php  –  Order placement
//  - Only accessible to logged-in users
//  - Saves product IDs (JSON) to tbl_orders
//  - Verifies the insert was successful before clearing the cart
//  - Uses prepared statements
//  - NOTE: No payment gateway — "Checkout" = "Create an order"
// ============================================================

session_start();
require_once 'db.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Must have items in cart
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$db      = getDB();
$userId  = $_SESSION['user_id'];

// Build a JSON list of product IDs (with quantities)
$productIds = json_encode(
    array_map(fn($item) => ['id' => $item['id'], 'qty' => $item['qty']],
              array_values($_SESSION['cart']))
);

// Insert order into tbl_orders
$stmt = $db->prepare(
    'INSERT INTO tbl_orders (user_id, product_ids) VALUES (?, ?)'
);
$stmt->bind_param('is', $userId, $productIds);
$success = $stmt->execute();
$stmt->close();

if ($success) {
    // Empty the cart
    $_SESSION['cart']     = [];
    $_SESSION['discount'] = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>ULan Emporium – <?= $success ? 'Order Confirmed' : 'Checkout Error' ?></title>
    <link rel="icon" type="image/jpeg" href="images/Extras/logo_icon1.png">
</head>
<body>

<?php require_once 'nav.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card" style="text-align:center;">

        <?php if ($success): ?>
            <div class="order-success">
                <div class="order-icon">✓</div>
                <h1>Order Placed!</h1>
                <p>Thank you, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>!</p>
                <p>Your order has been confirmed and will be with you shortly.</p>
                <a href="store.php" class="auth-btn" style="margin-top:20px;display:inline-block;">
                    Continue Shopping
                </a>
                <a href="index.php" class="btn-outline" style="margin-top:10px;display:inline-block;">
                    Back to Home
                </a>
            </div>
        <?php else: ?>
            <div class="order-error">
                <div class="order-icon" style="background:#c0392b;">✗</div>
                <h1>Something went wrong</h1>
                <p>We could not place your order. Please try again.</p>
                <a href="cart.php" class="auth-btn" style="margin-top:20px;display:inline-block;">
                    Back to Cart
                </a>
            </div>
        <?php endif; ?>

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
