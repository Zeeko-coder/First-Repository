<?php
session_start();

$jsonData = file_get_contents('users.json');
$data = json_decode($jsonData, true);

$LoginError = $_SESSION['error'] ?? null;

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
    <h2>Login</h2>

     <?php if (isset($LoginError)): ?>
        <p style="color: red;"><?php echo htmlspecialchars($LoginError); ?></p>
    <?php endif; ?>

    <form action="process_login.php" method="post">
        <label for="">Username: </label><br>
        <input type="text" name="username" class="username-input"><br><br>

        <label for="">Password: </label><br>
        <input type="password" name="password" class="password-input"><br><br>

        <button type="submit">Login</button>
    </form>
    <h3>Dont have an account? <a href="register.php">Register here</a></h3>

    <script>
        /*
        function loginKeydown(event) {
            if (event.key === 'Enter') {
                submitLogin();
            }
        }

        function submitLogin() {
             const InputUser = document.querySelector('.username-input');
             const InputPassword = document.querySelector('.password-input');

             InputUser.value = '';
             InputPassword.value = '';
        }
             */
    </script>
</body>
</html>