<?php

require_once("vendor/autoload.php");
require_once("components/htmlHead.php");
require_once("components/footer.php");
require_once("models/Database.php");
require_once("models/Cart.php");

$dbContext = new Database();

$userId = null;
$session_id = null;

if ($dbContext->getUserDatabase()->getAuth()->isLoggedIn()) {
    $userId = $dbContext->getUserDatabase()->getAuth()->getUserId();
}

$session_id = session_id();

$cart = new Cart($dbContext, $session_id, $userId);

\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

HTMLHead()
    ?>

<body>

    <?php
    $lineItems = [];
    foreach ($cart->getItems() as $cartItem) {
        array_push($lineItems, [
            "quantity" => $cartItem->quantity,
            "price_data" => [
                "currency" => "sek",
                "unit_amount" => $cartItem->productPrice * 100,
                "product_data" => [
                    "name" => $cartItem->productName,
                    "images" => $cartItem->productImage ? [$cartItem->productImage] : []
                ]
            ]
        ]);
    }

    $checkoutSession = \Stripe\Checkout\Session::create([
        "mode" => "payment",
        "success_url" => ($_ENV['APP_URL_SUCCESS'] . "?success=true"),
        "cancel_url" => ($_ENV['APP_URL_CANCEL']),
        "locale" => "sv",
        "line_items" => $lineItems
    ]);

    http_response_code(303);
    header("Location:" . $checkoutSession->url);

    ?>

    <?php Footer() ?>