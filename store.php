<?php
// ============================================================
//  store.php  –  Shop / product listing
//  - Loads ALL products from tbl_products (no hardcoded JS array)
//  - Filter by product type via dropdown (re-queries DB each time)
//  - Keyword search using SQL LIKE with wildcard operators
//  - Guests are redirected to login when clicking "Add to Cart"
// ============================================================

session_start();
require_once 'db.php';

$db = getDB();

// ---- Build query based on filter / search inputs ----
$allowedTypes = ['UCLan Hoodie', 'UCLan Logo Tshirt', 'UCLan Logo Jumper'];

$type   = isset($_GET['type'])   ? trim($_GET['type'])   : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Start with base query
$sql    = 'SELECT * FROM tbl_products WHERE 1=1';
$params = [];
$types  = '';

// Apply type filter
if ($type !== '' && in_array($type, $allowedTypes, true)) {
    $sql    .= ' AND product_type = ?';
    $params[] = $type;
    $types   .= 's';
}

// Apply keyword search using LIKE
if ($search !== '') {
    $like     = '%' . $search . '%';
    $sql     .= ' AND (product_title LIKE ? OR product_desc LIKE ?)';
    $params[] = $like;
    $params[] = $like;
    $types   .= 'ss';
}

$sql .= ' ORDER BY product_type, product_title';

$stmt = $db->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>ULan Emporium – Store</title>
    <link rel="icon" type="image/jpeg" href="images/Extras/logo_icon1.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

<?php require_once 'nav.php'; ?>

<div class="product-section">
    <h2>Store</h2>

    <!-- ============ SEARCH & FILTER FORM ============ -->
    <form method="GET" action="store.php" class="filter-form">
        <div class="filter-bar">

            <!-- Keyword search -->
            <input
                type="text"
                name="search"
                placeholder="Search products..."
                value="<?= htmlspecialchars($search) ?>"
                class="search-input">

            <!-- Type filter dropdown -->
            <select name="type" class="filter-select">
                <option value="">All products</option>
                <?php foreach ($allowedTypes as $t): ?>
                    <option value="<?= htmlspecialchars($t) ?>"
                        <?= ($type === $t) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="filter-btn">Search / Filter</button>

            <?php if ($type !== '' || $search !== ''): ?>
                <a href="store.php" class="clear-filter-btn">Clear</a>
            <?php endif; ?>
        </div>
    </form>

    <!-- ============ RESULTS COUNT ============ -->
    <p class="results-count">
        <?php if ($search !== '' || $type !== ''): ?>
            <?= count($products) ?> result<?= count($products) !== 1 ? 's' : '' ?> found
            <?= $search !== '' ? 'for "<strong>' . htmlspecialchars($search) . '</strong>"' : '' ?>
        <?php endif; ?>
    </p>

    <!-- ============ PRODUCT GRID ============ -->
    <?php if (empty($products)): ?>
        <div class="no-results">
            <p>No products found. <a href="store.php">View all products</a></p>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($p['product_image']) ?>"
                         alt="<?= htmlspecialchars($p['product_title']) ?>">

                    <h3>
                        £<?= number_format($p['product_price'], 2) ?><br><br>
                        <?= htmlspecialchars($p['product_title']) ?>
                    </h3>

                    <p class="product-type-label"><?= htmlspecialchars($p['product_type']) ?></p>

                    <!-- Read More → goes to item.php via GET -->
                    <a href="item.php?id=<?= (int)$p['product_id'] ?>" class="btn-outline">
                        Read More
                    </a>

                    <!-- Add to Cart — guests get redirected to login -->
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form method="POST" action="cart.php" style="display:inline;">
                            <input type="hidden" name="action"     value="add">
                            <input type="hidden" name="product_id" value="<?= (int)$p['product_id'] ?>">
                            <input type="hidden" name="name"       value="<?= htmlspecialchars($p['product_title']) ?>">
                            <input type="hidden" name="price"      value="<?= (float)$p['product_price'] ?>">
                            <input type="hidden" name="image"      value="<?= htmlspecialchars($p['product_image']) ?>">
                            <button type="submit" class="btn-primary">Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn-primary">Add to Cart</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div><!-- /.product-section -->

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
