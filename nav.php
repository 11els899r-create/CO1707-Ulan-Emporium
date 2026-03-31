<?php
// ============================================================
//  nav.php  –  Shared navigation bar included on every page.
//  Requires session_start() to have been called first.
// ============================================================

// Count total items in session cart for the badge
$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['qty'];
    }
}
?>
<nav>
    <div class="navTitle">
        <img src="images/Extras/logo_reverse.png" alt="UCLan logo">
    </div>
    <div class="navLinks">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="store.php">Store</a></li>
            <li>
                <a href="cart.php">Cart<?php if ($cartCount > 0) echo " ($cartCount)"; ?></a>
            </li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
