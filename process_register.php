<?php
session_start();
$jsonData = file_get_contents('users.json');
$data = json_decode($jsonData, true);

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $newUser = $_POST['username'];
    $newPassword = $_POST['password'];

    if (empty($newUser) && empty($newPassword)){
        $_SESSION['error'] = "All fields are required!";
        header("Location: register.php");
        exit();
    }

    if (strlen($newPassword) < 8 ||
        !preg_match("/[A-Z]/", $newPassword) ||
        !preg_match("/[a-z]/" , $newPassword) ||
        !preg_match("/[0-9]/" , $newPassword) ||
        !preg_match("/[\W]/" , $newPassword)
    ){
        $_SESSION['error'] = "Password must be atleast 8 characters long and includes uppercase, lowercase, numbers, and special characters!";
        header("Location: register.php");
        exit();
    }

    foreach($data['users'] as $user) {
        if($user['username'] === $newUser){
            $_SESSION['error'] = "Username already exists!";
            header("Location: register.php");
            exit();
        }
    }

    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    $data['users'][] = [
        "username" => $newUser,
        "password" => $hashedPassword
    ];

    file_put_contents('users.json', json_encode($data, JSON_PRETTY_PRINT));

    $_SESSION['success'] = "Registration successfully! you can now login.";
    header("Location: register.php");
    exit();
}
?>
