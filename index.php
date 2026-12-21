<!---->
<!--<!DOCTYPE html>-->
<!--                        DOCUMENTATION:
    To access site with a working XAMPP + Mysql database,go to:
                http://localhost/lab2
                TODO:FIX DATABASE
                TODO:FIX ERRORS
                TODO:SET UP XAMPP+MYSQL(MARIA_DB)
-->
<!--<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
</head>
<body>
<h1>Home page</h1>
<?php
/*if (isset($_SESSION["usersName"])) {
    echo "<h2> Welcome to the main page: "  . $_SESSION["usersName"] . "</h2>";
    echo "<a href='profile.php'>Profile page</a> <br>";
    echo "<a href='logout.php'>Log out</a>";

}
else{
    echo "<a href='signup.php'>Sign up page</a> <br>";
    echo "<a href='login.php'>log in page</a>";
}
*/?>
</body>
</html>-->


<?php
session_start();
require_once 'includes/dbh.inc.php';
require_once 'includes/admin_functions.inc.php';

echo "<pre>DEBUG - Session contents:\n";
print_r($_SESSION);
echo "</pre>";
?>


<!DOCTYPE html>
<!--                        DOCUMENTATION:
    To access site with a working XAMPP + Mysql database,go to:
                http://localhost/lab2
                TODO:FIX DATABASE
                TODO:FIX ERRORS
                TODO:SET UP XAMPP+MYSQL(MARIA_DB)
-->
<html lang="en">
<link rel="stylesheet" type="text/css" href="style.css">
<head>
    <meta charset="UTF-8">
    <title>Home Page</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .user-info { background: #f0f0f0; padding: 15px; margin: 10px 0; }
        .admin-panel { background: #e6f7ff; padding: 15px; margin: 10px 0; }
        .member-info { background: #f9f9f9; padding: 15px; margin: 10px 0; }
        .guest-info { background: #fff3cd; padding: 15px; margin: 10px 0; }
        .logout { float: right; }
        .nav { margin-bottom: 20px; }
    </style>
</head>
<body>
<h1>Home page</h1>

<?php

// ... existing code ...

if (isset($_SESSION["usersName"])) {
    echo "<h2>Welcome, " . $_SESSION["usersName"] . "!</h2>";
    echo "<p>Your permission level: <strong>" . $_SESSION["usersPerms_temp"] . "</strong></p>";

    // Prikazhi JIT sessions ako voopsto ima
    require_once 'includes/resource_functions.inc.php';
    cleanupExpiredSessions($conn);
    $jit_sessions = getActiveJITSessions($conn, $_SESSION["usersId"]);

    if(!empty($jit_sessions)) {
        echo '<div style="background:#e6ffed; padding:10px; margin:10px 0; border:1px solid #00a854;">';
        echo "<h3>🔐 Active JIT Sessions</h3>";
        foreach($jit_sessions as $session) {
            echo "<p><strong>" . htmlspecialchars($session['role_name']) . ":</strong> ";
            echo htmlspecialchars($session['permissions']) . " on " . htmlspecialchars($session['resource_type']);
            $end = strtotime($session['end_time']);
            $remaining = $end - time();
            $hours = floor($remaining / 3600);
            $minutes = floor(($remaining % 3600) / 60);
            echo " (expires in: $hours h $minutes m)</p>";
        }
        echo '</div>';
    }

    echo '<div class="nav">';
    echo "<a href='profile.php'>Profile page</a> | ";
    if(isAdmin()) {
        echo "<a href='admin_panel.php'>Admin Panel</a> | ";
        echo "<a href='manage_roles.php'>Manage Roles</a> | ";
        echo "<a href='jit_requests.php'>JIT Requests</a> | ";
    }
    echo "<a href='request_jit.php'>Request JIT Access</a> | ";
    echo "<a href='my_jit_sessions.php'>My JIT Sessions</a> | ";
    echo "<a href='logout.php' class='logout'>Log out</a>";
    echo '</div>';
}


else{
    echo "<h2>Welcome!</h2>";
    echo "<a href='login.php'>Login</a><br>";
    echo "<a href='signup.php'>Register</a>";
}
?>

<hr>
<p>This content is visible to everyone regardless of permission level.</p>
</body>
</html>
