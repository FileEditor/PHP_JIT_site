<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST["submit"])) {
    $fa = $_POST["fac"];
    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';
    login2fa($fa);

}