<?php
require_once 'config/auth.php';

if (isUserLoggedIn()) {
    header('Location: view_characters.php');
    exit;
} else {
    header('Location: login.php');
    exit;
}


?>