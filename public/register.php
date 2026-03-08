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
    <title>Register</title>
</head>
<body>
    <h2>Register Form</h2>
    <form action="../back-end/process_register.php" method="post">
        <label for="">Username: </label><br>
        <input type="text" name="username"><br><br>

        <label for="">Password: </label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Register</button>
    </form>
    <p style="color: red;">
        <?php if(isset($_SESSION['error'])): ?>
            <?php echo htmlspecialchars($_SESSION['error'])?>
            <?php unset($_SESSION['error'])?>
        <?php endif; ?>
    </p>
    <p style="color: green;">
        <?php if(isset($_SESSION['success'])): ?>
            <?php echo htmlspecialchars($_SESSION['success'])?>
            <?php unset($_SESSION['success'])?>
        <?php endif; ?>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</body>
</html>