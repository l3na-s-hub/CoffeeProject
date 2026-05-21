
<?php
session_start();

require_once 'db.php';

// Featured mugs
$stmtFeatured = $pdo->query("
    SELECT *
    FROM products
    WHERE is_active = 1 AND category = 'featured'
    ORDER BY id ASC
    LIMIT 2
");
$featured = $stmtFeatured->fetchAll();


// More products
$stmtMore = $pdo->query("
    SELECT *
    FROM products
    WHERE is_active = 1 AND category = 'more'
    ORDER BY id ASC
");
$more = $stmtMore->fetchAll();


// Posts
$stmtPosts = $pdo->query("
    SELECT *
    FROM posts
    ORDER BY created_at DESC
");
$posts = $stmtPosts->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeStyle</title>
    <link rel="stylesheet" href="assets/style/style.css">
</head>
<body>
    <header>
        <div class="nav">
            <img class="logo" src="assets/images/IMAGE.png" alt="logo">
            <div class="navigation">
                <ul>
                    <li>HOME</li>
                    <li>OUR PRODUCTS</li>
                    <li>BLOG</li>
                    <li>ABOUT</li>
                    <li>CONTACT</li>
                    <li>STYLEGUIDE</li>
                    <li>
    <a href="cart.php">
        <div class="count">
            <img src="assets/images/IMAGE (1).png" alt="cart image">

            CART

            <p class="cart-count">
                <?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>
            </p>
        </div>
    </a>
</li>
                    <li><?php if (isset($_SESSION['user'])): ?>
                        <p>
                            Hello, 
                            <?= $_SESSION['user']['name'] ?>
                        </p>
                        <a class="log-button" href="logout.php"><u>Logout</u></a>
                    <?php else: ?>
                        <a href="login.php"><u>Login</u></a>
                    <?php endif; ?></li>
                </ul>
            </div>
        </div>
        <div class="coffee-mugs">
            <p>Best place to buy design</p>
            <p class="coffee-mugs-title">Coffee Mugs</p>
            <p>The most versatile furniture system ever created. Designed to fit your life, made to move and grow.</p>
            <div class="explore">
                <a href="">EXPLORE OUR PRODUCTS</a>
            </div>
        </div>
    </header>
    <main>
        <div class="bugs-main">
            <div class="story">
                <p class="text">Even the all-powerful Pointing has no control about the blind texts.</p>
                <p class="text2">It is a paradisematic country, in which roasted parts of sentences 
                fly into your mouth. Even the all-powerful Pointing has no control about the blind 
                texts it is an almost unorthographic life One day however a small line of blind text 
                by the name of Lorem Ipsum decided to leave for the far World of Grammar.</p>
                <a href="">Read the full Story</a>
            </div>
        </div>
        <div class="Featured Mugs">
            <p class="section-name">FEATURED MUGS</p>
            <div class="items">

            <?php foreach ($featured as $item): ?>

                <div class="bug">
                    <img src="<?= $item['image_url'] ?>" alt="bug">

                    <div class="item">
                        <p><?= $item['name'] ?></p>

                        <p class="price">
                            <?php if ($item['old_price'] !== null): ?>
                                <span class="sale">$<?= $item['price'] ?></span>
                                <span class="old-price">$<?= $item['old_price'] ?> USD</span>
                            <?php else: ?>
                                $<?= $item['price'] ?> USD
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

            <?php endforeach; ?>

            </div>
        </div>
        <div class="more-products">
            <p class="section-name">MORE PRODUCTS</p>

            <div class="products">

            <?php foreach ($more as $item): ?>

            <div class="product">
                    <img class="product-image" src="<?= $item['image_url'] ?>" alt="product">

                    <div class="item">
                        <p><?= $item['name'] ?></p>

                        <p class="price">
                            <?php if ($item['old_price'] !== null): ?>
                                <span class="sale">$<?= $item['price'] ?></span>
                                <span class="old-price">$<?= $item['old_price'] ?> USD</span>
                            <?php else: ?>
                                $<?= $item['price'] ?> USD
                            <?php endif; ?>
                        </p>
                    </div>
                   <button class="add-button" onclick="addToCart(<?= $item['id'] ?>)">
    Add to cart
</button>
                </div>

            <?php endforeach; ?>

        </div>
        </div>

        <div class="promotion">
            <p class="section-name">BUY 2 MUGS AND GET A COFFEE MAGAZINE FREE</p>
            <div class="offer">
                <div class="offer-images">
                    <img src="assets/images/IMAGE (14).png" alt="image">
                    <div class="offer-mini-images">
                        <img src="assets/images/IMAGE (15).png" alt="image">
                        <img src="assets/images/IMAGE (16).png" alt="image">
                    </div>
                </div>
                <div class="offer-description">
                    <p class="offer-premium">PREMIUM OFFER</p>
                    <p class="offer-get">Get our Coffee Magazine</p>
                    <p class="offer-most">The most versatile furniture system ever created. Designed to fit your life.</p>
                    <div class="offer-button"><p>START SHOPPING</p></div>
                </div>
            </div>
        </div>
        <div class="image-background">
        </div>
        <div class="lifestyle">
            <p class="section-name">BEHIND THE MUGS, LIFESTYLE STORIES</p>
            <div class="lifestyle-blocks">

            <?php foreach ($posts as $post): ?>

                <div class="lifestyle-block">

                        <img src="<?= $post['image_url'] ?>" alt="">

                        <p class="lifestyle-text1">
                            <?= $post['title'] ?>
                        </p>

                        <p class="lifestyle-text2">
                            <?= $post['description'] ?>
                        </p>

                        <p class="lifestyle-data">
                            <?= date('F d, Y', strtotime($post['created_at'])) ?>
                        </p>

                </div>

                <?php endforeach; ?>

            </div>
        </div>

    <div class="coffee-updates">
        <div class="update-text">
            <p class="uppercase">Sign up and get free coffee bags</p>
            <p class="coffee-updates-text">Coffee Updates</p>
            <div class="update-form">
                <input class="update-input" type="text" placeholder="CUSTOMER@COFFESTYLE.IO">
                <div class="subscribe-button"><p>SUBSCRIBE</p></div>
            </div>
            
        </div>
    </div>

    </main>
</body>
</html>

<script>
function addToCart(id) {

    fetch('add-to-cart.php?id=' + id)
        .then(res => res.text())
        .then(() => {

            let counter = document.querySelector('.cart-count');
            counter.innerText = parseInt(counter.innerText || 0) + 1;

        });

}
</script>