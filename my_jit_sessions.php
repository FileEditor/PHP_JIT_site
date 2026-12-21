<?php
session_start();
require_once 'includes/dbh.inc.php';
require_once 'includes/resource_functions.inc.php';

if(!isset($_SESSION['usersId'])) {
    header("Location: login.php");
    exit();
}

cleanupExpiredSessions($conn);
$my_sessions = getActiveJITSessions($conn, $_SESSION['usersId']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="UTF-8">
    <title>My JIT Sessions</title>
</head>
<body>
<h1>My Active JIT Sessions</h1>
<div class="nav">
    <a href="index.php">Home</a> |
    <a href="profile.php">Profile</a> |
    <a href="request_jit.php">Request JIT Access</a> |
    <a href="logout.php">Logout</a>
</div>

<?php if(empty($my_sessions)): ?>
    <p>You have no active JIT sessions.</p>
    <p><a href="request_jit.php">Request JIT Access</a></p>
<?php else: ?>
    <table>
        <tr>
            <th>Role Name</th>
            <th>Resource Type</th>
            <th>Permissions</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Time Remaining</th>
        </tr>
        <?php
        //prikazuva lista na site aktivni sesii i start/end na tie sesii
        foreach($my_sessions as $session):
            $time_remaining = strtotime($session['end_time']) - time();
            $hours = floor($time_remaining / 3600);
            $minutes = floor(($time_remaining % 3600) / 60);
            ?>
            <tr class="active">
                <td><?php echo $session['role_name']; ?></td>
                <td><?php echo $session['resource_type']; ?></td>
                <td><?php echo $session['permissions']; ?></td>
                <td><?php echo $session['start_time']; ?></td>
                <td><?php echo $session['end_time']; ?></td>
                <td><?php echo "$hours hours, $minutes minutes"; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>