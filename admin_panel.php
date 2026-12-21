<?php
session_start();
require_once 'includes/dbh.inc.php';
require_once 'includes/admin_functions.inc.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['usersId'])) {
    header("Location: login.php");
    exit();
}

if(!isAdmin()) {
    echo "<h2>Access Denied - Admin Only</h2>";
    echo "<p>You need admin permissions to access this page.</p>";
    echo "<a href='index.php'>Go to Home</a>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" type="text/css" href="style.css">`
    <meta charset="UTF-8">
    <title>Admin Panel</title>

</head>
<body>
<h1>Admin Panel</h1>
<a href="logout.php" class="logout">Logout</a>

<div class="nav">
    <a href="index.php">Home</a> |
    <a href="profile.php">Profile</a> |
    <strong>Admin Panel</strong>
</div>

<div class="admin-panel">
    <h2>User Management</h2>

    <?php
    // Za promena na perms za nekoj user
    if(isset($_POST['change_permission'])) {
        $userId = $_POST['user_id'];
        $newPerm = $_POST['new_permission'];

        if(changeUserPermission($conn, $userId, $newPerm)) {
            echo "<p style='color:green;'>Permission updated successfully!</p>";
        } else {
            echo "<p style='color:red;'>Failed to update permission</p>";
        }
    }

    // Prevzemi lista od site korisnici vo databazata
    $users = getAllUsers($conn);
    $totalUsers = countTotalUsers($conn);
    ?>

    <p>Total Users: <?php echo $totalUsers; ?></p>

    <table>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Current Permission</th>
            <th>Change Permission</th>
        </tr>

        <?php foreach($users as $user): ?>
            <tr>
                <td><?php echo $user['usersId']; ?></td>
                <td><?php echo $user['usersName']; ?></td>
                <td><?php echo $user['usersEmail']; ?></td>
                <td><?php echo $user['usersPerms']; ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="user_id" value="<?php echo $user['usersId']; ?>">
                        <select name="new_permission">
                            <option value="admin" <?php echo $user['usersPerms']=='admin'?'selected':''; ?>>Admin</option>
                            <option value="member" <?php echo $user['usersPerms']=='member'?'selected':''; ?>>Member</option>
                            <option value="guest" <?php echo $user['usersPerms']=='guest'?'selected':''; ?>>Guest</option>
                        </select>
                        <button type="submit" name="change_permission">Change</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>