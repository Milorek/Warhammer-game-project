<?php
session_start();

define('ROLE_ADMIN', 1);
define('ROLE_MODERATOR', 2);
define('ROLE_PLAYER', 3);

function isUserLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function hasPermission($required_role_id) {
    if (!isUserLoggedIn()) {
        header('Location: login.php');
        exit;
    }

    return $_SESSION['rights_group_id'] <= $required_role_id;
}


$currentUserId = null;
if (isUserLoggedIn()) {
    $currentUserId = $_SESSION['user_id'];
}
?>