<?php

require_once("components/htmlHead.php");
require_once('components/Navbar.php');
require_once('components/Footer.php');
require_once('Models/Database.php');

$dbContext = new Database();
$username = "";
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        $userId = $dbContext->getUsersDatabase()->getAuth()->register($username, $password, $username);
        header('Location: /user/registerThanks');
        exit;
    } catch (\Delight\Auth\InvalidEmailException $e) {
        $errorMessage = "Not a valid email address";
    } catch (\Delight\Auth\InvalidEmailException $e) {
        $errorMessage = "Invalid password";
    } catch (\Delight\Auth\InvalidEmailException $e) {
        $errorMessage = "Invalid email address";
    } catch (\Exception $e) {
        $errorMessage = "Something went wrong";
    }
}

?>

<?php HTMLHead() ?>
<?php Navbar() ?>

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <h1>Register</h1>
        <?php
        if ($errorMessage != "") {
            echo "<div class='alert alert-danger' role='alert'>" . $errorMessage . "</div>";
        }
        ?>
        <p>Please register with an email and password</p>
        <form method="POST">
            <div class="form-group">
                <label for="username">Email</label>
                <input type="text" class="form-control" name="username" value="<?php echo $username ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" name="password" value="">
            </div>
            <div class="form-group">
                <label for="password">Password igen</label>
                <input type="password" class="form-control" name="password2" value="">
            </div>
            <input type="submit" class="btn btn-primary" value="Register">
        </form>
    </div>
</section>

<?php Footer() ?>