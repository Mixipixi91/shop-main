<?php
ob_start();

session_start();

require_once("utils/router.php");
require_once("vendor/autoload.php");

$logger = require_once("utils/Logging.php");

$dotenv = Dotenv\Dotenv::createImmutable(".");
$dotenv->load();

set_exception_handler('exception_handler');


$router = new Router();

$router->addRoute('/', function () {
    require_once(__DIR__ . '/pages/index.php');
});
$router->addRoute('/products', function () {
    require_once(__DIR__ . '/pages/products.php');
});
$router->addRoute('/about', function () {
    require_once(__DIR__ . '/pages/about.php');
});
$router->addRoute('/category', function () {
    require_once(__DIR__ . '/pages/category.php');
});
$router->addRoute('/search', function () {
    require_once(__DIR__ . '/pages/search.php');
});
$router->addRoute('/logIn', function () {
    require_once(__DIR__ . '/pages//users/logIn.php');
});
$router->addRoute('/register', function () {
    require_once(__DIR__ . '/pages//users/register.php');
});
$router->addRoute('/forgotPassword', function () {
    require_once(__DIR__ . '/pages//users/forgotPassword.php');
});
$router->addRoute('/viewCart', function () {
    require_once(__DIR__ . '/pages/viewCart.php');
});
$router->addRoute('/api/addToCart', function () {
    require_once(__DIR__ . '/ApiCode/cart.php');
});
$router->addRoute('/addToCart', function () {
    require_once(__DIR__ . '/pages/addToCart.php');
});
$router->addRoute('/removeFromCart', function () {
    require_once(__DIR__ . '/pages/removeFromCart.php');
});
$router->addRoute('/checkout', function () {
    require_once(__DIR__ . '/pages/checkout.php');
});
$router->addRoute('/checkoutSuccess', function () {
    require_once(__DIR__ . '/pages/checkoutSuccess.php');
});

$router->dispatch();

function exception_handler(Throwable $exception)
{
    global $logger;
    $logger->error("exception", [$exception->getMessage()]);
    $logger->error("exception", $exception->getTrace());
}

?>