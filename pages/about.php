<?php

require_once("models/Product.php");
require_once("models/Database.php");
require_once("components/navbar.php");
require_once("components/footer.php");

$dbContext = new Database();
?>

<?php HTMLHead() ?>

<body>
    <!-- Navbaren -->
    <?php Navbar() ?>

    <!-- Body -->
    <div class="image-container">
        <img id="aboutImage" src="assets/images/aboutImage.jpeg">
        <br />
        <h2>About us</h2>
        <p class="text-center text-white d-flex justify-content-center align-items-center fs-4 mx-5">🎮 Welcome to
            GameShop!
            <br />
            <br />
            At GameShop, we believe gaming is more than just a hobby — it’s a way to connect, explore, and
            have fun. Founded by gamers, for gamers, our mission is to create a place where everyone from casual players
            to hardcore enthusiasts can find what they’re looking for.
            <br />
            <br />
            We offer a wide selection of games across all major platforms — from the newest AAA titles and indie gems to
            beloved classics and hard-to-find retro games. Whether you're a fan of fast-paced shooters, epic RPGs,
            family-friendly favorites, or competitive esports, we’ve got something for you.
            <br />
            <br />
            But we're more than just a store. We’re a community. Our passion for games goes beyond the screen, and we
            love sharing that excitement with fellow players. Whether you're shopping online or visiting us in-store,
            we’re here to offer friendly service, expert advice, and maybe even a few gaming recommendations along the
            way.
            <br />
            <br />
            At the end of the day, it’s all about having fun and sharing the joy of gaming with others. So power up,
            level up, and join us on the adventure!
            <br />
            <br />
            Let’s play!
        </p>
    </div>

    <!-- Footer -->
    <?php Footer() ?>