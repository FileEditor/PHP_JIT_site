<?php
session_start();
require_once 'includes/dbh.inc.php';
require_once 'includes/resource_functions.inc.php';

if(!isset($_SESSION['usersId'])) {
    header("Location: login.php");
    exit();
}

//menadziranje na request subs
if(isset($_POST['request_access'])) {
    $role_id = $_POST['role_id'];
    $resource_id = $_POST['resource_id'];
    $duration = $_POST['duration'];

    if(requestJITAccess($conn, $_SESSION['usersId'], $role_id, $resource_id, $duration)) {
        $success = "JIT access requested! Waiting for admin approval.";
    } else {
        $error = "Failed to request access.";
    }
}

$resource_roles = getResourceRoles($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request JIT Access</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .form-group { margin: 15px 0; }
        label { display: block; margin: 5px 0; }
        select, input { width: 100%; padding: 8px; }
    </style>
</head>
<body>
<h1>Request Just-in-Time Access</h1>
<div class="nav">
    <a href="index.php">Home</a> |
    <a href="profile.php">Profile</a> |
    <a href="my_jit_sessions.php">My JIT Sessions</a> |
    <a href="logout.php">Logout</a>
</div>

<?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>
<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
    <div class="form-group">
        <label>Select Resource Role:</label>
        <select name="role_id" required>
            <option value="">-- Choose a role --</option>
            <?php foreach($resource_roles as $role): ?>
                <option value="<?php echo $role['role_id']; ?>">
                    <?php echo $role['role_name']; ?>
                    (<?php echo $role['resource_type']; ?> - <?php echo $role['permissions']; ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Resource ID (optional):</label>
        <input type="text" name="resource_id" placeholder="e.g., database_name, file_path">
    </div>

    <div class="form-group">
        <label>Access Duration (hours):</label>
        <select name="duration">
            <option value="1">1 hour</option>
            <option value="4" selected>4 hours</option>
            <option value="8">8 hours</option>
            <option value="24">24 hours</option>
        </select>
    </div>

    <div class="form-group">
        <button type="submit" name="request_access">Request JIT Access</button>
    </div>
</form>

<div style="margin-top: 30px; padding: 15px; background: #f0f0f0;">
    <h3>About JIT Access</h3>
    <p>Just-in-Time (JIT) access provides temporary permissions for specific resources.</p>
    <ul>
        <li>Access must be approved by an administrator</li>
        <li>Permissions expire automatically after the selected duration</li>
        <li>Only request access when you actually need it</li>
        <li>Follow the principle of least privilege</li>
    </ul>
</div>
<link rel="stylesheet" type="text/css" href="style.css">
</body>
</html>