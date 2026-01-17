<?php

if (session_status() === PHP_SESSION_NONE)
{
    session_start();
}


define('STATUS_PENDING_DELETE', 1);
define('ROLE_ADMIN', 1);
define('ROLE_MODERATOR', 2);
define('ROLE_PLAYER', 3);
define('BASE_URL','/');

function hasAccess($required_role = ROLE_PLAYER) {
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true)
    {
        return false;
    }
    return $_SESSION['rights_group_id'] <= $required_role;
}



function authorize($min_role = ROLE_PLAYER)
{
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true)
    {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }

    if (!hasAccess($min_role))
    {
        header(('Location: ' . BASE_URL . 'dashboard.php?err=brak_uprawnien'));
        exit;
    }

    return true;
}



$currentUserId = $_SESSION['user_id'] ?? null;
$currentUserRoleId = $_SESSION['rights_group_id'] ?? null;


?>