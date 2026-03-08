<?php
session_start();
$jsonData = file_get_contents('users.json');
$data = json_decode($jsonData, true);

$registerError = $_SESSION['error'] ?? null;

if (isset($_SESSION['error'])) {
    unset($_SESSION['error']);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Account Registration</h2>

    <?php if (isset($registerError)): ?>
        <p style="color: red;"><?php echo htmlspecialchars($registerError); ?></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <p style="color: green;"><?php echo htmlspecialchars($_SESSION['success']); ?></p>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <form action="process_register.php" method="post">
        <label for="">Username: </label><br>
        <input type="text" name="username"><br><br>

        <label for="">Password: </label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Register</button>
    </form>

    <h3>Already have an account? <a href="login.php">Login here</a></h3>
</body>
</html>