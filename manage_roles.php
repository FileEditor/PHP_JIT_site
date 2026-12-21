<?php
session_start();
require_once 'includes/dbh.inc.php';
require_once 'includes/admin_functions.inc.php';
require_once 'includes/resource_functions.inc.php';

if(!isset($_SESSION['usersId']) || !isAdmin()) {
    header("Location: login.php");
    exit();
}

//Menadziraj form submission
if(isset($_POST['create_role'])) {
    $role_name = $_POST['role_name'];
    $resource_type = $_POST['resource_type'];
    $permissions = implode(',', $_POST['permissions'] ?? []);
    $description = $_POST['description'];

    if(createResourceRole($conn, $role_name, $resource_type, $permissions, $description)) {
        $success = "Role created successfully!";
    } else {
        $error = "Failed to create role.";
    }
}

cleanupExpiredSessions($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta charset="UTF-8">
    <title>Manage Resource Roles</title>
</head>
<body>
<h1>Manage Resource Roles</h1>
<div class="nav">
    <a href="index.php">Home</a> |
    <a href="admin_panel.php">Admin Panel</a> |
    <a href="jit_requests.php">JIT Requests</a> |
    <a href="logout.php">Logout</a>
</div>

<div style="display: flex; gap: 20px;">
    <!-- Forma za kreiranje roles (ex.: org specific roles)-->
    <div style="flex: 1;">
        <h2>Create New Resource Role</h2>
        <?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

        <form method="POST">
            <div class="form-group">
                <label>Role Name:</label>
                <input type="text" name="role_name" required style="width: 100%;">
            </div>

            <div class="form-group">
                <label>Resource Type:</label>
                <select name="resource_type" required style="width: 100%;">
                    <option value="database">Database</option>
                    <option value="file_system">File System</option>
                    <option value="api">API</option>
                    <option value="admin_panel">Admin Panel</option>
                </select>
            </div>

            <div class="form-group">
                <label>Permissions:</label><br>
                <div class="permission-checkbox">
                    <input type="checkbox" name="permissions[]" value="read"> Read
                </div>
                <div class="permission-checkbox">
                    <input type="checkbox" name="permissions[]" value="write"> Write
                </div>
                <div class="permission-checkbox">
                    <input type="checkbox" name="permissions[]" value="delete"> Delete
                </div>
                <div class="permission-checkbox">
                    <input type="checkbox" name="permissions[]" value="execute"> Execute
                </div>
            </div>

            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" rows="3" style="width: 100%;"></textarea>
            </div>

            <button type="submit" name="create_role">Create Role</button>
        </form>
    </div>

    <!-- Veke postoecki roles -->
    <div style="flex: 2;">
        <h2>Existing Resource Roles</h2>
        <table>
            <tr>
                <th>Role Name</th>
                <th>Resource Type</th>
                <th>Permissions</th>
                <th>Description</th>
            </tr>
            <?php
            $roles = getResourceRoles($conn);
            foreach($roles as $role): ?>
                <tr>
                    <td><?php echo $role['role_name']; ?></td>
                    <td><?php echo $role['resource_type']; ?></td>
                    <td><?php echo $role['permissions']; ?></td>
                    <td><?php echo $role['description']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>