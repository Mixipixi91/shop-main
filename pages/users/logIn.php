<?php

require_once("components/htmlHead.php");
require_once("components/navbar.php");
require_once("components/footer.php");
require_once("models/Database.php");
require_once("models/UsersDatabase.php");

$dbContext = new Database();
$username = "";
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username']; //Superglobala variabel $_POST - formulär som har postats
    $password = $_POST['password'];

    try { // om det är felaktigt användarnamn eller lösenord så kastas ett undantag
        // och vi hamnar i catch

        $dbContext->getUsersDatabase()->getAuth()->login($username, $password); // $dbContext använder getUSersDatabase som då kör getAuth och därefter login.
        header('Location: /');
        exit;
    } catch (Exception $e) {
        $errorMessage = "Cpuld not log in. Please check your email and password.";
    }
}

?>

<?php HTMLHead() ?>

<?php Navbar() ?>

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <h1>Log in</h1>
        <?php
        if ($errorMessage != "") {
            echo "<div class='alert alert-danger' role='alert'>" . $errorMessage . "</div>";
        }
        ?>
        <p>Login with your email and password</p>
        <form method="POST">
            <div class="form-group">
                <label for="username">Email</label>
                <input type="text" class="form-control" name="username" value="<?php echo $username ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" value="">
            </div>
            <input type="submit" class="btn btn-primary" value="Login">
            <a href="/register" class="btn btn-secondary">Register</a>
            <a href="/forgotPassword" class="btn btn-secondary">Forgot password</a>
        </form>
    </div>
</section>

<?php Footer() ?>