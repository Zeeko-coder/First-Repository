<?php
require_once('../config/config.php');
require_once('../class/User.php');

$user = new User(USER_FILE);

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $login = $user->login($username, $password);
    $user->checkValid($login);
}
?>