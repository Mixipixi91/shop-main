<?php

require_once("models/Product.php");
require_once("models/Database.php");
require_once("components/navbar.php");
require_once("components/footer.php");
require_once("components/singleProduct.php");
require_once("components/htmlHead.php");
require_once("components/sortSection.php");

$dbContext = new Database();

$catName = $_GET['catname'] ?? '';
$sortCol = $_GET['sortCol'] ?? '';
$sortOrder = $_GET['sortOrder'] ?? '';

?>
<!-- Head -->
<?php HTMLHead() ?>

<body>
    <!-- Navbaren -->
    <?php Navbar() ?>

    <!-- Sort section -->
    <?php sortSection() ?>

    <!-- Card section -->
    <div class="row row-cols-1 row-cols-md-3 g-3">
        <?php
        foreach ($dbContext->getCategories($catName, $sortCol, $sortOrder) as $product) {
            singleProduct($product);
        } ?>
    </div>

    <!-- Footer -->
    <?php Footer() ?>

</body>

</html>