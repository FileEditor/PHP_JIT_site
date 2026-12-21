<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

/*$servername = "localhost";
$username = "root";
$password = "Dragan12345!";
$dbname = "lab_2";

$conn = mysqli_connect($servername, $username, $password, $dbname);*/


if(isset($_POST["submit"])){
    $Username = $_POST["sname"];
    $pwd = $_POST["spass"];
    $email=$_POST["smail"];
    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';
    /*if(emptyInputSignup($Username, $email, $pwd) !== false){
        header("location: ../signup.php?error=emptyinput_sgnup");
        exit();
    }*/

    if(uidExists($conn, $username,$email) !== false){//username exists
        header("location: ../signup.php?error=username_or_mail_taken");
        exit();
    }
/*    if(mailExists($conn, $email) !== false){//mail exists
        header("location: ../signup.php?error=mailtakena");
        exit();
    }
    if(invalidEmail($email) !== false){//username exists
        header("location: ../signup.php?error=invalidemail");
        exit();
    }*/
    createUser($conn, $Username, $email, $pwd);

}
else{
    header("location: ../index.php");
    exit();
}