<?php
session_start();
require_once 'includes/admin_functions.inc.php';
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="UTF-8">
    <title>Profile Page</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .profile-info { background: #f0f0f0; padding: 20px; margin: 10px 0; }
    </style>
</head>
<body>
<h1>Profile Page</h1>
<?php
if (isset($_SESSION["usersName"])) {
    echo "<h2>Welcome to your profile page: "  . $_SESSION["usersName"] . "</h2>";

    echo '<div class="profile-info">';
    echo "<p><strong>Username:</strong> " . $_SESSION["usersName"] . "</p>";
    echo "<p><strong>Permission Level:</strong> " . $_SESSION["usersPerms_temp"] . "</p>";
    echo "<p><strong>User ID:</strong> " . $_SESSION["usersId"] . "</p>";
    echo '</div>';

    echo "<a href='index.php'>Main page</a> <br>";
    //proverka za dali korisnikot e admin, dali da mu displayne admin panel kade so moze da se promeni user perms
    if(isAdmin()) {
        echo "<a href='admin_panel.php'>Admin Panel</a> <br>";
    }
    echo "<a href='logout.php'>Log out</a>";


}
else{

    echo "<a href='signup.php'>Sign up page</a> <br>";
    echo "<a href='login.php'>log in page</a>";
}
?>
</body>
</html>