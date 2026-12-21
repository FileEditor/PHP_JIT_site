<?php
// Proverka za dali korisnikot e admin
function isAdmin() {
    // Ne dava nekad so usersPerms pa morav da proveram so usersPerms_temp :-(
    if(isset($_SESSION['usersPerms'])) {
        return $_SESSION['usersPerms'] === 'admin';
    } elseif(isset($_SESSION['usersPerms_temp'])) {
        return $_SESSION['usersPerms_temp'] === 'admin';
    }
    return false;
}

// Proveri dali user e member
function isMember() {
    // Check both possible session keys
    if(isset($_SESSION['usersPerms'])) {
        return $_SESSION['usersPerms'] === 'member';
    } elseif(isset($_SESSION['usersPerms_temp'])) {
        return $_SESSION['usersPerms_temp'] === 'member';
    }
    return false;
}

// Dali e guest
function isGuest() {
    // Proverka so userPerms i userPerms_temp
    if(isset($_SESSION['usersPerms'])) {
        return $_SESSION['usersPerms'] === 'guest';
    } elseif(isset($_SESSION['usersPerms_temp'])) {
        return $_SESSION['usersPerms_temp'] === 'guest';
    }
    return false;
}

// Helper function da se zemat user perms na toj specificen profil
function getUserPermission() {
    if(isset($_SESSION['usersPerms'])) {
        return $_SESSION['usersPerms'];
    } elseif(isset($_SESSION['usersPerms_temp'])) {
        return $_SESSION['usersPerms_temp'];
    }
    return false;
}

function getAllUsers($conn) {
    if(!isAdmin()) {
        return false;
    }

    $sql = 'SELECT usersId, usersName, usersEmail, usersPerms FROM users ORDER BY usersPerms DESC, usersName';
    $result = mysqli_query($conn, $sql);

    $users = [];
    while($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }

    return $users;
}

function countTotalUsers($conn) {
    $sql = 'SELECT COUNT(*) as total FROM users';
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

function changeUserPermission($conn, $userId, $newPermission) {
    if(!isAdmin()) {
        return false;
    }
    //lista na permissions
    $allowedPermissions = ['admin', 'member', 'guest'];

    if(!in_array($newPermission, $allowedPermissions)) {
        return false;
    }

    $sql = 'UPDATE users SET usersPerms = ? WHERE usersId = ?';
    $stmt = mysqli_stmt_init($conn);

    if(!mysqli_stmt_prepare($stmt, $sql)) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'si', $newPermission, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if(isset($_SESSION['usersId']) && $userId == $_SESSION['usersId']) {
        $_SESSION['usersPerms'] = $newPermission;
    }

    return true;
}

function getPendingJITRequests($conn) {
    if(!isAdmin()) return false;
//prevzemanje na pending jit requests od databazata
    $sql = 'SELECT jr.*, u.usersName, rr.role_name 
            FROM jit_requests jr 
            JOIN users u ON jr.user_id = u.usersId 
            JOIN resource_roles rr ON jr.role_id = rr.role_id 
            WHERE jr.status = "pending" 
            ORDER BY jr.created_at DESC';
    $result = mysqli_query($conn, $sql);
//    Executenuva SQL query koja so spojuva 3 tables
//
//        -jit_requests (main requests table)
//
//        -users (da se zeme imeto na toj so napravil jit request)
//
//        -resource_roles (da se prikaze so role saka)
//
//    Filternuva za requests so status pending,newest first
//
//
//
//Data Processing:
//
//      pretvara query rezultatot vo php array
    //vraka array od site pending requests
    $requests = [];
    while($row = mysqli_fetch_assoc($result)) {
        $requests[] = $row;
    }
    return $requests;
}
//prosta funkcija za odbivanje na JIT request
function denyJITRequest($conn, $request_id) {
    if(!isAdmin()) return false;

    $sql = 'UPDATE jit_requests SET status = "denied" WHERE request_id = ?';
    $stmt = mysqli_stmt_init($conn);
    if(!mysqli_stmt_prepare($stmt, $sql)) return false;

    mysqli_stmt_bind_param($stmt, 'i', $request_id);
    return mysqli_stmt_execute($stmt);
}
?>
