<?php

class User{

    private $file;

    public function __construct($file){
        $this->file = $file;
    }

    public function readData(){
        if (!file_exists($this->file)) {
            return ['users' => []];
        }

        $jsonData = file_get_contents($this->file);
        $data = json_decode($jsonData, true);
        
        if ($data === null) {
            return ['users' => []];
        }
        return $data;
    }

    private function saveData($data){
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function register($username, $password){
        $data = $this->readData();

        if (empty($username) || empty($password)){
            $_SESSION['error'] = "All fields are required!";
            header("Location: ../public/register.php");
            exit();
        }

        if (strlen($password) < 8 ||
            !preg_match("/[A-Z]/", $password) ||
            !preg_match("/[a-z]/" , $password) ||
            !preg_match("/[0-9]/" , $password) ||
            !preg_match("/[\W]/" , $password)
        ){
            $_SESSION['error'] = "Password must be atleast 8 characters long and includes uppercase, lowercase, numbers, and special characters!";
            header("Location: ../public/register.php");
            exit();
        }

        foreach($data['users'] as $user) {
            if($user['username'] === $username){
                $_SESSION['error'] = "Username already exists!";
                header("Location: ../public/register.php");
                exit();
            }
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $data['users'][] = [
            "username" => $username,
            "password" => $hashedPassword
        ];
        $this->saveData($data);
        $_SESSION['success'] = "Registration successfully! you can now login.";
        header("Location: ../public/register.php");
        exit();
    }

    public function login($username, $password){
        $data = $this->readData();
        $isValid = false;

        if (empty($username) || empty($password)){
            $_SESSION['error'] = "All fields are required!";
            header("Location: ../public/login.php");
            exit();
        }

        foreach($data['users'] as $user) {
            if($user['username'] === $username){
                if (password_verify($password, $user['password'])) {
                    $isValid = true;
                    $_SESSION['username'] = $username;
                }
                break;
            }
        }
        return $isValid;
    }

    public function checkValid($isValid){
        if ($isValid){  
            header("Location: ../public/dashboard.php");
            exit();
        } else {
            $_SESSION['error'] = "Invalid username or password";
            header("Location: ../public/login.php");
            exit();
        }
    }
}
?>