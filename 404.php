<?php
// ============================================================
//  404.php  –  Custom not-found page
//  Referenced in .htaccess: ErrorDocument 404 /404.php
// ============================================================

session_start();
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>ULan Emporium – Page Not Found</title>
    <link rel="icon" type="image/jpeg" href="images/Extras/logo_icon1.png">
</head>
<body>

<?php require_once 'nav.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card" style="text-align:center;">
        <div class="order-icon" style="background:#002147;font-size:40px;">404</div>
        <h1>Page Not Found</h1>
        <p>Sorry, the page you're looking for doesn't exist.</p>
        <a href="index.php" class="auth-btn" style="margin-top:20px;display:inline-block;">
            Go Back Home
        </a>
        <a href="store.php" class="btn-outline" style="margin-top:10px;display:inline-block;">
            Browse the Store
        </a>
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
