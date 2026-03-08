<?php
require_once('../config/config.php');
require_once('../class/User.php');

session_unset();
session_destroy();
header("Location: ../public/login.php");
exit();

?>