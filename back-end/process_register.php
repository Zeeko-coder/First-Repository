<?php
require_once('../config/config.php');
require_once('../class/User.php');

$user = new User(USER_FILE);

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $register = $user->register($username, $password);
    echo $register;
}

?>
<br>
<a href="../public/login.php">Go to Login Page</a>