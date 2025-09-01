<?php

require_once("models/Product.php");
require_once("models/Database.php");
require_once("components/navbar.php");
require_once("components/footer.php");
require_once("components/singleProduct.php");
require_once("components/htmlHead.php");
require_once("utils/Shoplogger.php");
require_once("vendor/autoload.php");

$dbContext = new Database();


?>

<!-- Head -->
<?php HTMLHead() ?>

<body>
    <!-- Navbaren -->
    <?php Navbar() ?>

    <!-- Hero section -->
    <div id="hero-video-container">
        <a href="#Products">
            <video class="video-bg" autoplay muted loop>
                <source src="assets/video/GameSHOP.mp4" type="video/mp4" />
            </video>
        </a>
    </div>

    <!-- Card section -->
    <div id="Products" class="row row-cols-1 row-cols-md-2 g-3">
        <?php
        foreach ($dbContext->getPopProducts() as $product) {
            singleProduct($product);
        } ?>
    </div>

    <!-- Footer -->
    <?php Footer() ?>