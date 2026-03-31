<?php
// ============================================================
//  item.php  –  Individual product page
//  - Uses $_GET['id'] to query tbl_products (replaces sessionStorage)
//  - Fetches reviews from tbl_reviews and calculates average rating
//  - Logged-in users can post a new review (inserted into tbl_reviews)
//  - All output sanitised with htmlspecialchars()
//  - All DB operations use prepared statements
// ============================================================

session_start();
require_once 'db.php';

$db = getDB();

// ---- Validate the product ID from the URL ----
$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$productId) {
    header('Location: 404.php');
    exit;
}

// ---- Fetch product from database ----
$stmt = $db->prepare('SELECT * FROM tbl_products WHERE product_id = ? LIMIT 1');
$stmt->bind_param('i', $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    header('Location: 404.php');
    exit;
}

// ---- Handle review submission ----
$reviewError   = '';
$reviewSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $reviewTitle  = trim($_POST['review_title']  ?? '');
    $reviewDesc   = trim($_POST['review_desc']   ?? '');
    $reviewRating = trim($_POST['review_rating'] ?? '');
    $validRatings = ['1','2','3','4','5'];

    if ($reviewTitle === '' || $reviewDesc === '') {
        $reviewError = 'Please fill in all review fields.';
    } elseif (!in_array($reviewRating, $validRatings, true)) {
        $reviewError = 'Please select a valid rating (1–5).';
    } else {
        $userId = $_SESSION['user_id'];
        $ins = $db->prepare(
            'INSERT INTO tbl_reviews (user_id, product_id, review_title, review_desc, review_rating)
             VALUES (?, ?, ?, ?, ?)'
        );
        $ins->bind_param('iisss', $userId, $productId, $reviewTitle, $reviewDesc, $reviewRating);
        if ($ins->execute()) {
            $reviewSuccess = 'Your review has been posted!';
        } else {
            $reviewError = 'Could not post review. Please try again.';
        }
        $ins->close();
    }
}

// ---- Fetch all reviews for this product ----
$rstmt    = $db->prepare(
    'SELECT r.review_title, r.review_desc, r.review_rating, r.review_timestamp,
            u.user_full_name
     FROM   tbl_reviews r
     JOIN   tbl_users   u ON r.user_id = u.user_id
     WHERE  r.product_id = ?
     ORDER  BY r.review_timestamp DESC'
);
$rstmt->bind_param('i', $productId);
$rstmt->execute();
$reviews = $rstmt->get_result()->fetch_all(MYSQLI_ASSOC);
$rstmt->close();

// ---- Calculate average rating ----
$avgRating  = 0;
$totalReviews = count($reviews);
if ($totalReviews > 0) {
    $sum = array_sum(array_column($reviews, 'review_rating'));
    $avgRating = round($sum / $totalReviews, 1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>ULan Emporium – <?= htmlspecialchars($product['product_title']) ?></title>
    <link rel="icon" type="image/jpeg" href="images/Extras/logo_icon1.png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>

<?php require_once 'nav.php'; ?>

<div class="item-page">

    <!-- ============ PRODUCT DETAIL ============ -->
    <div class="item-detail">
        <div class="item-image-wrap">
            <img src="<?= htmlspecialchars($product['product_image']) ?>"
                 alt="<?= htmlspecialchars($product['product_title']) ?>">
        </div>
        <div class="item-info">
            <p class="item-type"><?= htmlspecialchars($product['product_type']) ?></p>
            <h1><?= htmlspecialchars($product['product_title']) ?></h1>
            <p class="item-price">£<?= number_format($product['product_price'], 2) ?></p>
            <p class="item-desc"><?= htmlspecialchars($product['product_desc']) ?></p>

            <!-- Star rating summary -->
            <div class="rating-summary">
                <?php if ($totalReviews > 0): ?>
                    <span class="stars"><?= str_repeat('★', (int)round($avgRating)) . str_repeat('☆', 5 - (int)round($avgRating)) ?></span>
                    <span class="rating-text"><?= $avgRating ?> / 5 (<?= $totalReviews ?> review<?= $totalReviews !== 1 ? 's' : '' ?>)</span>
                <?php else: ?>
                    <span class="rating-text">No reviews yet — be the first!</span>
                <?php endif; ?>
            </div>

            <!-- Add to cart button -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST" action="cart.php">
                    <input type="hidden" name="action"     value="add">
                    <input type="hidden" name="product_id" value="<?= (int)$product['product_id'] ?>">
                    <input type="hidden" name="name"       value="<?= htmlspecialchars($product['product_title']) ?>">
                    <input type="hidden" name="price"      value="<?= (float)$product['product_price'] ?>">
                    <input type="hidden" name="image"      value="<?= htmlspecialchars($product['product_image']) ?>">
                    <button type="submit" class="auth-btn">Add to Cart</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="auth-btn" style="text-align:center;">Login to Add to Cart</a>
            <?php endif; ?>

            <a href="store.php" class="back-link">← Back to Store</a>
        </div>
    </div>

    <!-- ============ REVIEWS SECTION ============ -->
    <div class="reviews-section">
        <h2>Customer Reviews</h2>

        <?php if (empty($reviews)): ?>
            <p class="no-reviews">No reviews yet for this product.</p>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <div class="review-header">
                        <strong><?= htmlspecialchars($review['user_full_name']) ?></strong>
                        <span class="review-stars">
                            <?= str_repeat('★', (int)$review['review_rating']) ?>
                            <?= str_repeat('☆', 5 - (int)$review['review_rating']) ?>
                        </span>
                        <span class="review-date">
                            <?= htmlspecialchars(date('d M Y', strtotime($review['review_timestamp']))) ?>
                        </span>
                    </div>
                    <h4><?= htmlspecialchars($review['review_title']) ?></h4>
                    <p><?= htmlspecialchars($review['review_desc']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- ============ POST A REVIEW (logged-in only) ============ -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="review-form-wrap">
                <h3>Write a Review</h3>

                <?php if ($reviewError !== ''): ?>
                    <p class="auth-error"><?= htmlspecialchars($reviewError) ?></p>
                <?php endif; ?>
                <?php if ($reviewSuccess !== ''): ?>
                    <p class="auth-success"><?= htmlspecialchars($reviewSuccess) ?></p>
                <?php endif; ?>

                <form method="POST" action="item.php?id=<?= (int)$productId ?>">
                    <div class="form-group">
                        <label for="review_title">Review Title</label>
                        <input type="text" id="review_title" name="review_title"
                               placeholder="Summarise your experience"
                               value="<?= htmlspecialchars($_POST['review_title'] ?? '') ?>"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="review_desc">Review</label>
                        <textarea id="review_desc" name="review_desc"
                                  rows="4"
                                  placeholder="Tell us what you thought..."
                                  required><?= htmlspecialchars($_POST['review_desc'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="review_rating">Rating</label>
                        <select id="review_rating" name="review_rating" required>
                            <option value="">Select a rating</option>
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <option value="<?= $i ?>"
                                    <?= (isset($_POST['review_rating']) && $_POST['review_rating'] == $i) ? 'selected' : '' ?>>
                                    <?= str_repeat('★', $i) ?> (<?= $i ?>/5)
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <button type="submit" class="auth-btn">Submit Review</button>
                </form>
            </div>
        <?php else: ?>
            <p class="login-prompt"><a href="login.php">Login</a> to leave a review.</p>
        <?php endif; ?>
    </div>

</div><!-- /.item-page -->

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
