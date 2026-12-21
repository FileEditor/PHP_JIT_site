<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer-master/src/SMTP.php';
require __DIR__ . '/../PHPMailer-master/src/Exception.php';
function login2fa($fa)
{
    // Start na session ako vee ne zapocnat
//    if (session_status() === PHP_SESSION_NONE) {
//        session_start();
//    }

    // Proverka dal postoi kodot
    if (!isset($_SESSION["2fa_code"])) {
        header("location: ../login.php?error=nocode");
        exit();
    }

    if (trim($fa) !== trim($_SESSION["2fa_code"])) {
        header("location: ../2fa.php?error=wrong2fa");
        exit();
    }

    // 2FA projde, premest temp sesson data do vistinskata sesija
    $_SESSION["usersId"] = $_SESSION["usersId_temp"];
    $_SESSION["usersName"] = $_SESSION["usersName_temp"];

    // Rascisti temp prom
    unset($_SESSION["2fa_code"], $_SESSION["usersId_temp"], $_SESSION["usersName_temp"]);

    //Vrakanje na main page
    header("location: ../index.php");
    exit();
}

// Database konekcja
/*$servername = "localhost";
$username = "root";
$password = "Dragan12345!";
$dbname = "lab_2";

$conn = mysqli_connect($servername, $username, $password, $dbname);*/


function generateCode($length)
{
    $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = '';
    for ($i = 0; $i < $length; $i++) {
        $code .= $chars[mt_rand(0, strlen($chars) - 1)];
    }
    return $code;
}

function send_2fa($email)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'mail@mail.com';
        $mail->Password = 'qimxagfcyzugkxmx';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('mail@mail.com', 'kb');
        $mail->addAddress('mail@mail.com');

        $mail->isHTML(true);
        $mail->Subject = 'Tvojot 2-FA kod';
        $mail->Body = 'Tvojot 2-FA kod e: </br><b>' . $_SESSION["2fa_code"] . '</b>';

        $mail->send();
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        exit();
    }
}

//Log funk

function uidExists($conn, $username, $email)
{
    $sql = "SELECT * FROM users WHERE usersName = ? OR usersEmail = ?";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../login.php?error=stmtfailed");
        exit();
    }
    mysqli_stmt_bind_param($stmt, "ss", $username, $email);
    mysqli_stmt_execute($stmt);
    $resultData = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($resultData)) {
        mysqli_stmt_close($stmt);
        return $row;
    }
    mysqli_stmt_close($stmt);
    return false;
}

function loginUser($conn, $username, $email, $pwd)
{
    $user = uidExists($conn, $username, $email);
    if (!$user) {
        header("location: ../login.php?error=wronglogin");
        exit();
    }

    if (!password_verify($pwd, $user["usersPass"])) {
        header("location: ../login.php?error=wrongpassword");
        exit();
    }

    $_SESSION["usersId_temp"] = $user["usersId"];
    $_SESSION["usersName_temp"] = $user["usersName"];
    $_SESSION["usersPerms_temp"] = $user["usersPerms"];//pamti user permissions
    $_SESSION["2fa_code"] = generateCode(8);

    // Prati 2FA code na email+

    send_2fa($email);

    header("location: ../2fa.php");
    exit();
}

function verify2fa($inputCode)
{
    if (!isset($_SESSION["2fa_code"])) {
        header("location: ../login.php?error=nocode");
        exit();
    }

    if (trim($inputCode) !== trim($_SESSION["2fa_code"])) {
        header("location: ../2fa.php?error=wrong2fa");
        exit();
    }

    $_SESSION["usersId"] = $_SESSION["usersId_temp"];
    $_SESSION["usersName"] = $_SESSION["usersName_temp"];
    $_SESSION["usersPerms_temp"] = $_SESSION["usersPerms"];
    // Rascstuvanje na temp prom.
    unset($_SESSION["2fa_code"], $_SESSION["usersId_temp"], $_SESSION["usersName_temp"]);

    header("location: ../index.php");
    exit();
}


// Send verification email for signup
function send_verification_email($email, $verification_code)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'mail@mail.com';
        $mail->Password = 'qimxagfcyzugkxmx';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('mail@mail.com', 'Account Verification');
        $mail->addAddress('mail@mail.com');

        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Account';
        $mail->Body = 'Tvojot 2fa verifikaciski kod e: <b>' . $verification_code . '</b>.';

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Verification email error: " . $e->getMessage());
        return false;
    }
}

// createUser funkcija so email verif.
function createUserWithVerification($conn, $username, $email, $pwd)
{
// proveri dali korisnikot veke postoi
    $existingUser = uidExists($conn, $username, $email);
    if ($existingUser) {
        header("location: ../signup.php?error=userexists");
        exit();
    }

    $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);

// Vnesi user nov user so default perms/uloga guest (global perm???)
    $sql = "INSERT INTO users (usersName, usersEmail, usersPass, usersPerms)
VALUES (?, ?, ?, 'guest')";
    $stmt = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../signup.php?error=stmtfailed");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashedPwd);
    mysqli_stmt_execute($stmt);

    $user_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

// Prevzemi userId na noviot user
    $sql2 = "SELECT * FROM users WHERE usersId = ?";
    $stmt2 = mysqli_stmt_init($conn);

    if (!mysqli_stmt_prepare($stmt2, $sql2)) {
        header("location: ../signup.php?error=stmtfailed");
        exit();
    }

    mysqli_stmt_bind_param($stmt2, "i", $user_id);
    mysqli_stmt_execute($stmt2);
    $result = mysqli_stmt_get_result($stmt2);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt2);

// Zacuvaj user data vo session
    $_SESSION["usersId_temp"] = $user["usersId"];
    $_SESSION["usersName_temp"] = $user["usersName"];
    $_SESSION["usersPerms_temp"] = $user["usersPerms"];
    $_SESSION["2fa_code"] = generateCode(6);
    $_SESSION["is_signup_verification"] = true; // Flag to indicate this is signup verification

    send_verification_email("draganmatov@gmail.com", $_SESSION["2fa_code"]);
    

    header("location: ../2fa.php?signup=verify");
    exit();
}

// Proverka na signup posle 2fa
function completeSignupVerification()
{
    if (isset($_SESSION["is_signup_verification"]) && $_SESSION["is_signup_verification"] === true) {
// Premesti temp data vo main session
        $_SESSION["usersId"] = $_SESSION["usersId_temp"];
        $_SESSION["usersName"] = $_SESSION["usersName_temp"];
        $_SESSION["usersPerms"] = $_SESSION["usersPerms_temp"];

// Rascisti temp data
        unset($_SESSION["usersId_temp"], $_SESSION["usersName_temp"],
            $_SESSION["usersPerms_temp"], $_SESSION["2fa_code"],
            $_SESSION["is_signup_verification"]);

        return true;
    }
    return false;
}


function createUser($conn, $username, $email, $pwd)
{
    createUserWithVerification($conn, $username, $email, $pwd);
}


?>
