<?php
// ============================================================
//  cart.php  –  Shopping cart
//  - Cart stored entirely in PHP session (replaces localStorage)
//  - Supports: add, remove, update quantity, clear, apply promo
//  - Discount code GRAD25 (25% off – from tbl_offers data)
//  - Guests can view cart but checkout requires login
// ============================================================

session_start();
require_once 'db.php';

// Initialise cart in session if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['discount'])) {
    $_SESSION['discount'] = 0; // percentage (0 or 25)
}

// ============================================================
//  Handle POST actions (add / remove / update / clear / promo)
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {

        // Add item to cart
        case 'add':
            $id    = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
            $name  = htmlspecialchars(trim($_POST['name']  ?? ''), ENT_QUOTES);
            $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
            $image = htmlspecialchars(trim($_POST['image'] ?? ''), ENT_QUOTES);

            if ($id && $name && $price !== false) {
                if (isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['qty']++;
                } else {
                    $_SESSION['cart'][$id] = [
                        'id'    => $id,
                        'name'  => $name,
                        'price' => round($price, 2),
                        'image' => $image,
                        'qty'   => 1,
                    ];
                }
            }
            // Redirect back to store if item added from store page
            $ref = $_SERVER['HTTP_REFERER'] ?? 'cart.php';
            header('Location: ' . $ref);
            exit;

        // Remove single item
        case 'remove':
            $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
            if ($id && isset($_SESSION['cart'][$id])) {
                unset($_SESSION['cart'][$id]);
            }
            break;

        // Update quantity
        case 'update':
            $id  = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
            $qty = filter_input(INPUT_POST, 'qty', FILTER_VALIDATE_INT);
            if ($id && $qty && $qty >= 1 && isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['qty'] = $qty;
            }
            break;

        // Clear entire cart
        case 'clear':
            $_SESSION['cart']     = [];
            $_SESSION['discount'] = 0;
            break;

        // Apply promo code
        case 'promo':
            $code = strtoupper(trim($_POST['promo_code'] ?? ''));
            if ($code === 'GRAD25') {
                $_SESSION['discount'] = 25;
                $_SESSION['promo_msg'] = 'success';
            } else {
                $_SESSION['discount'] = 0;
                $_SESSION['promo_msg'] = 'invalid';
            }
            break;
    }

    header('Location: cart.php');
    exit;
}

// ============================================================
//  Compute totals
// ============================================================
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$discountAmt = round($subtotal * ($_SESSION['discount'] / 100), 2);
$total       = round($subtotal - $discountAmt, 2);

// Grab promo message flash and clear it
$promoMsg = $_SESSION['promo_msg'] ?? '';
unset($_SESSION['promo_msg']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>ULan Emporium – Cart</title>
    <link rel="icon" type="image/jpeg" href="images/Extras/logo_icon1.png">
</head>
<body class="cart-body">

<?php require_once 'nav.php'; ?>

<div class="cart-page">
    <h1>Your Cart</h1>

    <!-- ============ PROMO CODE ============ -->
    <div class="discount-box">
        <h3>Apply Promo Code</h3>
        <form method="POST" action="cart.php" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <input type="hidden" name="action" value="promo">
            <input type="text" name="promo_code"
                   placeholder="e.g. GRAD25"
                   value="<?= $_SESSION['discount'] > 0 ? 'GRAD25' : '' ?>">
            <button type="submit">Apply</button>
        </form>
        <?php if ($promoMsg === 'success'): ?>
            <p style="color:green;">✓ Code applied! <?= $_SESSION['discount'] ?>% discount active.</p>
        <?php elseif ($promoMsg === 'invalid'): ?>
            <p style="color:red;">✗ Invalid promo code.</p>
        <?php elseif ($_SESSION['discount'] > 0): ?>
            <p style="color:green;">✓ GRAD25 applied — <?= $_SESSION['discount'] ?>% off!</p>
        <?php endif; ?>
    </div>

    <!-- ============ CART TABLE ============ -->
    <?php if (empty($_SESSION['cart'])): ?>
        <p style="text-align:center;padding:40px;color:#666;">
            Your cart is empty. <a href="store.php">Continue shopping</a>
        </p>
    <?php else: ?>

        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price (£)</th>
                    <th>Quantity</th>
                    <th>Subtotal (£)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <img src="<?= htmlspecialchars($item['image']) ?>"
                                     alt="<?= htmlspecialchars($item['name']) ?>"
                                     style="width:50px;height:50px;object-fit:contain;border-radius:6px;">
                                <?= htmlspecialchars($item['name']) ?>
                            </div>
                        </td>
                        <td><?= number_format($item['price'], 2) ?></td>

                        <!-- Quantity update form -->
                        <td>
                            <form method="POST" action="cart.php"
                                  style="display:inline-flex;gap:4px;align-items:center;">
                                <input type="hidden" name="action"     value="update">
                                <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                <input type="number"  name="qty"
                                       min="1" value="<?= (int)$item['qty'] ?>"
                                       style="width:55px;">
                                <button type="submit" title="Update">↻</button>
                            </form>
                        </td>

                        <td><?= number_format($item['price'] * $item['qty'], 2) ?></td>

                        <!-- Remove item form -->
                        <td>
                            <form method="POST" action="cart.php" style="display:inline;">
                                <input type="hidden" name="action"     value="remove">
                                <input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>">
                                <button type="submit">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- ============ TOTALS ============ -->
        <div class="cart-total">
            <p><span>Subtotal</span>  <span>£<?= number_format($subtotal, 2) ?></span></p>
            <p><span>Discount (<?= $_SESSION['discount'] ?>%)</span>
               <span>-£<?= number_format($discountAmt, 2) ?></span></p>
            <h2><span>Total</span> <span>£<?= number_format($total, 2) ?></span></h2>

            <!-- Clear cart -->
            <form method="POST" action="cart.php" style="margin-top:10px;">
                <input type="hidden" name="action" value="clear">
                <button type="submit" id="clear-cart">Clear Cart</button>
            </form>

            <!-- Checkout -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
            <?php else: ?>
                <a href="login.php" class="checkout-btn">Login to Checkout</a>
            <?php endif; ?>
        </div>

    <?php endif; ?>
</div><!-- /.cart-page -->

<footer>
    <div class="Footy">
        <div class="FootyLinks">
            <h3>Links</h3>
            <a href="https://www.uclansu.co.uk" target="_blank">Students Union</a>
        </div>
        <div class="FootyContacts">
            <h3>Contact</h3>
            <p>Email: suinformation@uclan.ac.uk</p>
            <p>Phone: 880 1772 893 000</p>
        </div>
        <div class="FootyLocation">
            <h3>Location</h3>
            <p>University of Lancashire Students Union</p>
            <p>Fylde Road, Preston, PR1 7BY</p>
            <p>Registered in England</p>
            <p>Company Number 07623917</p>
            <p>Registered Charity Number 1142616</p>
        </div>
    </div>
</footer>

</body>
</html>
