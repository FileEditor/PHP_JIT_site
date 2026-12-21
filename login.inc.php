<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST["submit"])){
    $name = $_POST["lname"];
    $_SESSION["lname"] = $name;
    $pwd = $_POST["lpass"];
    $_SESSION["lpass"] = $pwd;
    $email = $_POST["lmail"];
    $_SESSION["lmail"] = $email;
    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

//    if(emptyInputLogin($name,$pwd) !== false){
//        header("location: ../login.php?error=emptyinput_login");
//        exit();
//    }
//    send_2fa($email);
    loginUser($conn,$name,$email,$pwd);
}
else{
    header("location: ../login.php");
    exit();
}