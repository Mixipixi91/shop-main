<?php

require_once("components/htmlHead.php");
require_once("components/Footer.php");
require_once("components/Navbar.php");
require_once("models/Database.php");
require_once("models/Cart.php");

$dbContext = new Database();

$userId = null;
$session_id = null;

if ($dbContext->getUserDatabase()->getAuth()->isLoggedIn()) {
    $userId = $dbContext->getUserDatabase()->getAuth()->getUserId();
}

$session_id = session_id();

HTMLHead();

if (!isset($_GET['success']) || $_GET['success'] !== 'true') {
    http_response_code(400);
    echo "<h1>Bad Request</h1>";
    echo "<p>Invalid request. Something went wrong please try again.</p>";
    exit;
} else {
    $cart = new Cart($dbContext, $session_id, $userId);
    $cart->clearCartForUser();
}

?>

<?php

$googleItems = [];
foreach ($cart->getItems() as $cartitem) {
    array_push($googleItems, [

        "quantity" => $cartitem->quantity,
        "price" => $cartitem->price,
        "item_id" => $cartitem->id,
        "item_name" => $cartitem->productName,
    ]);
}

?>

<script>
    gtag("event", "purchase", {
        transaction_id: Math.floor(Math.random() * 99999999),
        currency: "SEK",
        value: <?php echo $cart->getTotalPrice(); ?>,
        items:
            <?php echo json_encode($googleItems); ?>
    });
</script>


<body>

    <?php Navbar() ?>
    <div class="d-flex justify-content-center">
        <h1>Checkout Successful!</h1>
    </div>
    <div class="d-flex flex-column align-items-center">
        <p>Thank you for your purchase! Your order has been processed successfully.
        </p>
        <p>Your order will be handled shortly</p>

        <a href=" /">Return to Home</a>
    </div>
</body>

<?php Footer() ?>