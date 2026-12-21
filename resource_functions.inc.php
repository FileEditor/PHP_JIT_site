<?php
// Resource-specific role management funkcii

function getResourceRoles($conn, $resource_type = null) {
    $sql = 'SELECT * FROM resource_roles';
    if ($resource_type) {
        $sql .= ' WHERE resource_type = ?';
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt, $sql)) return false;
        mysqli_stmt_bind_param($stmt, 's', $resource_type);
    } else {
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt, $sql)) return false;
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $roles = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $roles[] = $row;
    }
    return $roles;
}

function createResourceRole($conn, $role_name, $resource_type, $permissions, $description = '') {
    if (!isAdmin()) return false;

    $sql = 'INSERT INTO resource_roles (role_name, resource_type, permissions, description) VALUES (?, ?, ?, ?)';
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) return false;
    mysqli_stmt_bind_param($stmt, 'ssss', $role_name, $resource_type, $permissions, $description);
    return mysqli_stmt_execute($stmt);
}

function requestJITAccess($conn, $user_id, $role_id, $resource_id = null, $duration_hours = 4) {
    //deklaracija na start i end time:
    $start_time = date('Y-m-d H:i:s');
    $end_time = date('Y-m-d H:i:s', strtotime("+{$duration_hours} hours"));
    //start i end time za time limited resources
    $sql = 'INSERT INTO jit_requests (user_id, role_id, resource_id, start_time, end_time) VALUES (?, ?, ?, ?, ?)';
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) return false;

    mysqli_stmt_bind_param($stmt, 'iisss', $user_id, $role_id, $resource_id, $start_time, $end_time);
    return mysqli_stmt_execute($stmt) ? mysqli_insert_id($conn) : false;
}

function approveJITRequest($conn, $request_id, $approved_by) {
    if (!isAdmin()) return false;

    // Prevzemi detali/informacija od toj request
    $sql = 'SELECT * FROM jit_requests WHERE request_id = ?';
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) return false;

    mysqli_stmt_bind_param($stmt, 'i', $request_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $request = mysqli_fetch_assoc($result);

    if (!$request || $request['status'] != 'pending') return false;

    // Update request status (prifateno/odbieno)
    $sql = 'UPDATE jit_requests SET status = "approved", approved_by = ? WHERE request_id = ?';
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) return false;

    mysqli_stmt_bind_param($stmt, 'ii', $approved_by, $request_id);
    mysqli_stmt_execute($stmt);

    // Sozdadi aktivna sesija
    $sql = 'INSERT INTO jit_sessions (request_id, user_id, role_id, resource_id, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?)';
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) return false;

    mysqli_stmt_bind_param($stmt, 'iiisss', $request_id, $request['user_id'], $request['role_id'],
        $request['resource_id'], $request['start_time'], $request['end_time']);
    return mysqli_stmt_execute($stmt);
}
//lista za aktivnit just in time sesii koi sto se vidlivi samo za admin/users so admin privilegii
function getActiveJITSessions($conn, $user_id = null) {
    $sql = 'SELECT js.*, rr.role_name, rr.resource_type, rr.permissions, u.usersName 
            FROM jit_sessions js 
            JOIN resource_roles rr ON js.role_id = rr.role_id 
            JOIN users u ON js.user_id = u.usersId 
            WHERE js.active = TRUE AND js.end_time > NOW()';

    if ($user_id) {
        $sql .= ' AND js.user_id = ?';
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt, $sql)) return false;
        mysqli_stmt_bind_param($stmt, 'i', $user_id);
    } else {
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt, $sql)) return false;
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $sessions = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $sessions[] = $row;
    }
    return $sessions;
}
/* nesto eksperimentirav ni ja ne znam veke ova so bese????
function hasJITPermission($conn, $user_id, $resource_type, $required_permission) {
    $sessions = getActiveJITSessions($conn, $user_id);

    foreach ($sessions as $session) {
        if ($session['resource_type'] == $resource_type) {
            $permissions = explode(',', $session['permissions']);
            if (in_array($required_permission, $permissions)) {
                return true;
            }
        }
    }
    return false;
}*/

function cleanupExpiredSessions($conn) {
    // Expire old requests
    $sql = 'UPDATE jit_requests SET status = "expired" WHERE end_time < NOW() AND status = "approved"';
    mysqli_query($conn, $sql);

    // Deaktiviraj stari sesii
    $sql = 'UPDATE jit_sessions SET active = FALSE WHERE end_time < NOW()';
    mysqli_query($conn, $sql);

    return true;
}
?>
