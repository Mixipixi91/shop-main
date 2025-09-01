<?php

require_once("models/Product.php");
require_once("models/Database.php");
require_once("components/navbar.php");
require_once("components/footer.php");
require_once("utils/searchengine.php");
require_once("components/singleProduct.php");
require_once("components/htmlHead.php");
require_once("components/sortSection.php");


$dbContext = new Database();
$q = $_GET['q'] ?? "";
$sortCol = $_GET['sortCol'] ?? "title";
$sortOrder = $_GET['sortOrder'] ?? "asc";
$pageNo = $_GET['pageNo'] ?? "1";
$pageSize = $_GET['pageSize'] ?? "9";

$searchEngine = new SearchEngine();

$result = $searchEngine->search($q, $sortCol, $sortOrder, $pageNo, $pageSize);

?>
<!-- Head -->
<?php HTMLHead() ?>

<body>

    <!-- Navbaren -->
    <?php Navbar() ?>

    <!-- Sort section -->
    <?php sortSection() ?>

    <!-- Result section -->
    <div class="row row-cols-2 row-cols-md-3 g-3 my-2">
        <?php
        if ($result) {
            foreach ($result["aggregations"] as $agg) { ?>
                <h3> <?php $agg["key"]; ?> </h3>
            <?php }
            ?>
            <p>
                <?php foreach ($agg["values"]["buckets"] as $bucket) { ?>
                <div>
                    <a href="">
                        <?php echo $bucket["key"]; ?> (<?php echo $bucket["doc_count"]; ?>)
                    </a>
                </div>
            <?php }
        } ?>
        </p>
    </div>
    </div>
    </div>
    <div class="row row-cols-1 row-cols-md-3 g-3">
        <?php
        if ($result) {
            foreach ($result["data"] as $product) {
                singleProduct($product);
            }
        } else {
            echo "<h2 class='text-center'>No results found for '$q'</h2>";
        }
        ?>
    </div>
    <!-- Footer -->
    <?php Footer() ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>