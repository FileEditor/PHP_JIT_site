<?php
session_start();
require_once 'includes/dbh.inc.php';
require_once 'includes/admin_functions.inc.php';
require_once 'includes/resource_functions.inc.php';

if(!isset($_SESSION['usersId']) || !isAdmin()) {
    header("Location: login.php");
    exit();
}

// Menadziranje actions
if(isset($_POST['approve_request'])) {
    $request_id = $_POST['request_id'];
    if(approveJITRequest($conn, $request_id, $_SESSION['usersId'])) {
        $success = "Request approved!";
    } else {
        $error = "Failed to approve request.";
    }
}

if(isset($_POST['deny_request'])) {
    $request_id = $_POST['request_id'];
    if(denyJITRequest($conn, $request_id)) {
        $success = "Request denied!";
    } else {
        $error = "Failed to deny request.";
    }
}

cleanupExpiredSessions($conn);
$pending_requests = getPendingJITRequests($conn);
$active_sessions = getActiveJITSessions($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="UTF-8">
    <title>Just-in-time Access Requests</title>
</head>
<body>
<h1>JIT Access Management</h1>
<div class="nav">
    <a href="index.php">Home</a> |
    <a href="admin_panel.php">Admin Panel</a> |
    <a href="manage_roles.php">Manage Roles</a> |
    <a href="request_jit.php">Request JIT Access</a> |
    <a href="logout.php">Log out</a>
</div>

<?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<!-- Ovde e za pending JIT requests -->
<h2>Pending JIT Requests</h2>
<?php if(empty($pending_requests)): ?>
    <p>No pending requests.</p>
<?php else: ?>
    <table>
        <tr>
            <th>User</th>
            <th>Role</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Requested</th>
            <th>Actions</th>
        </tr>
        <?php foreach($pending_requests as $request): ?>
            <tr class="pending">
                <td><?php echo htmlspecialchars($request['usersName']); ?></td>
                <td><?php echo htmlspecialchars($request['role_name']); ?></td>
                <td><?php echo $request['start_time']; ?></td>
                <td><?php echo $request['end_time']; ?></td>
                <td><?php echo $request['created_at']; ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                        <button type="submit" name="approve_request">Approve</button>
                    </form>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                        <button type="submit" name="deny_request">Deny</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<!-- Aktivni sesii: -->
<h2>Active JIT Sessions</h2>
<?php if(empty($active_sessions)): ?>
    <p>No active JIT sessions.</p>
<?php else: ?>
    <table>
        <tr>
            <th>User</th>
            <th>Role</th>
            <th>Resource Type</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Permissions</th>
        </tr>
        <?php foreach($active_sessions as $session): ?>
            <tr class="approved">
                <td><?php echo htmlspecialchars($session['usersName']); ?></td>
                <td><?php echo htmlspecialchars($session['role_name']); ?></td>
                <td><?php echo htmlspecialchars($session['resource_type']); ?></td>
                <td><?php echo $session['start_time']; ?></td>
                <td><?php echo $session['end_time']; ?></td>
                <td><?php echo htmlspecialchars($session['permissions']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>