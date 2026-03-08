<?php
session_start();

$jsonData = file_get_contents('users.json');
$data = json_decode($jsonData, true);

if ($_SERVER['REQUEST_METHOD'] === "POST"){
    $InputUser = $_POST['username'];
    $InputPassword = $_POST['password'];
    
    $isValid = false;

    if (empty($InputUser) && empty($InputPassword)){
        $_SESSION['error'] = "All fields are required!";
        header("Location: login.php");
        exit();
    }

    foreach($data['users'] as $user){
        if($user['username'] === $InputUser){
            if (password_verify($InputPassword, $user['password'])){
                $isValid = true;
                $_SESSION['username'] = $InputUser;
            }
            break;
        }
    }

    if ($isValid){
        header("Location: dashboard.php");

    } else {
         $_SESSION['error'] = "Invalid username or password";
         header("Location: login.php");
         exit();
    }
}
?>