<?php
// ============================================================
//  index.php  –  Homepage
//  - Fetches live offers from tbl_offers
//  - Shows personalised greeting when logged in (PHP session)
// ============================================================

session_start();
require_once 'db.php';

$db = getDB();

// Fetch all offers from the database
$offersResult = $db->query('SELECT offer_id, offer_title, offer_dec FROM tbl_offers');
$offers = $offersResult ? $offersResult->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>ULan Emporium</title>
    <link rel="icon" type="image/jpeg" href="images/Extras/logo_icon1.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

<?php require_once 'nav.php'; ?>

<div class="Content">
    <div class="TextBody">
        <h1 class="homepageTitle">ULAN Emporium</h1>

        <!-- Personalised greeting for logged-in users -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="greeting-banner">
                <p>Welcome back, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>! 👋</p>
            </div>
        <?php endif; ?>

        <div class="firstrow">
            <div class="videoEmbed">
                <iframe
                    src="https://www.youtube.com/embed/wuvxfxrrOYs"
                    title="Welcome to the University of Lancashire"
                    allowfullscreen>
                </iframe>
            </div>
            <div class="text">
                <p class="homepage">
                    Every student at the University of Lancashire automatically becomes a member of the Students' Union,
                    a community dedicated to supporting, representing, and empowering students throughout their university journey.
                    The Students' Union is here to enhance student life by providing academic support, social opportunities,
                    and a strong student voice, ensuring that every student feels heard, valued, and inspired to succeed.
                </p>
            </div>
        </div>

        <div class="videoIframe">
            <iframe
                width="1040"
                height="589"
                src="https://www.youtube.com/embed/vzbO3x3OUJQ"
                title="Ignite Your Potential at the University of Lancashire"
                allowfullscreen>
            </iframe>
        </div>

        <!-- ============ LIVE OFFERS SECTION ============ -->
        <div class="offers-section">
            <h2>Current Offers</h2>
            <?php if (empty($offers)): ?>
                <p class="no-offers">No current offers available. Check back soon!</p>
            <?php else: ?>
                <div class="offers-grid">
                    <?php foreach ($offers as $offer): ?>
                        <div class="offer-card">
                            <h3><?= htmlspecialchars($offer['offer_title']) ?></h3>
                            <p><?= htmlspecialchars($offer['offer_dec']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div><!-- /.TextBody -->
</div><!-- /.Content -->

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