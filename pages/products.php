<?php

require_once("models/Product.php");
require_once("models/Database.php");
require_once("components/navbar.php");
require_once("components/footer.php");
require_once("components/singleProduct.php");
require_once("components/htmlHead.php");

$dbContext = new Database();

//Gör en variabel för produkternas Id
$prodId = $_GET['id'] ?? '';
// $header = $prodId; <- Om vi har en header
// if ($prodId == "") {
//     $header = "All Products";
// }
//När jag skriver $product menar jag $prodId som ska referera till mina produkters id från databasen
$product = $dbContext->getProduct($prodId);
$dbContext->incrementPopularity($prodId);


$docId = $product->id;
$recommendationsUrl = $_ENV['RECOMMENDATION_URL'];


?>

<?php HTMLHead() ?>

<body>
    <!-- Navbaren -->
    <?php Navbar() ?>

    <!-- Card section -->
    <div class="row row-cols-1 row-cols-md-1 g-1">

        <div class="col d-flex justify-content-center">
            <div class="card text-center" style="width: 18rem;">
                <?php singleProduct($product) ?>
            </div>
        </div>
    </div>
    </div>

    <h1>Viewers were also interested in:</h1>
    <div id="recommendation-root" data-docid="puz8P5cBjv4AvNg2AJE1" data-api-url="<?php echo $recommendationsUrl; ?>">
    </div>


    <!-- Footer -->
    <?php Footer() ?>