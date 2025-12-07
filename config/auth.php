<?php
session_start();
define('STATUS_PENDING_DELETE', 1);
define('ROLE_ADMIN', 1);
define('ROLE_MODERATOR', 2);
define('ROLE_PLAYER', 3);

function isUserLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function hasPermission($required_role_id) {
    if (!isUserLoggedIn()) {
        return false;
    }

    return $_SESSION['rights_group_id'] <= $required_role_id;
}


$currentUserId = null;
if (isUserLoggedIn()) {
    $currentUserId = $_SESSION['user_id'];
    echo "<h2>STATUS SESJI</h2>";
    var_dump($_SESSION); 
    echo "<hr>";
}
?>