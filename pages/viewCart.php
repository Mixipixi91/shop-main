<?php

require_once("models/Database.php");
require_once("components/navbar.php");
require_once("components/footer.php");
require_once("components/htmlHead.php");
require_once("models/Cart.php");

$dbContext = new Database();

$session_id = session_id();
$userId = null;
if ($dbContext->getUserDatabase()->getAuth()->isLoggedIn()) {
    $userId = $dbContext->getUserDatabase()->getAuth()->getUserId();
}

$cart = new Cart($dbContext, $session_id, $userId);

$cartItems = $cart->getItems();

?>

<script>
    gtag("event", "begin_checkout", {
        "currency": "SEK",
        "value": "<?php echo $cart->getTotalPrice() ?>",
        "items": [{
            "item_id": "<?php echo $cart->getCartItem($productId) ?>",
        }]
    });
</script>

<?php HTMLHead() ?>

<body>
    <!-- Navbaren -->
    <?php Navbar() ?>

    <!-- Kundvagnssektion -->

    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <h1>Your shoppingcart</h1>
            <?php if (!empty($cartItems)): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Sum</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item) { ?>
                            <tr>
                                <td><?php echo $item->productName; ?></td>
                                <td><?php echo $item->productPrice; ?> kr</td>
                                <td><?php echo $item->quantity; ?></td>
                                <td><?php echo $item->rowPrice; ?> kr</td>
                                <td>
                                    <a href="/removeFromCart?productId=<?php echo $item->productId; ?>&fromPage=<?php echo urlencode((empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>"
                                        class="btn btn-danger">Delete</a>
                                    <a href="/addToCart?productId=<?php echo $item->productId ?>&fromPage=<?php echo urlencode((empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>"
                                        class="btn btn-primary">+</a>
                                    <a href="/removeFromCart?productId=<?php echo $item->productId ?>&fromPage=<?php echo urlencode((empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>"
                                        class="btn btn-danger">-</a>
                                    <a href="/removeFromCart?removeCount=<?php echo $item->quantity ?>&productId=<?php echo $item->productId ?>&fromPage=<?php echo urlencode((empty($_SERVER['HTTPS']) ? 'http' : 'https') . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]") ?>"
                                        class="btn btn-danger">DELETE ALL</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <p><strong>Total price: </strong> <?php echo $cart->getTotalPrice(); ?> kr</p>
                <td>
                    <a href="/checkout" onclick="onCheckout()" class="btn btn-success">Checkout</a>
                </td>
            <?php else: ?>
                <p>Your cart is empty</p>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <?php Footer() ?>

</body>

</html>