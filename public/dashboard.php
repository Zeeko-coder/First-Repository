<?php
require_once('../config/config.php');
require_once('../class/User.php');

$user = new User(USER_FILE);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <h2>Welcome <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2><br>
        <a href="../auth/logout.php">Logout</a>
</body>
</html>