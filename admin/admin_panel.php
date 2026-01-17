<?php 
require_once '../config/auth.php';


requireRole(ROLE_ADMIN);

require_once '../config/db.php';

$module = $_GET['module'] ?? 'races';

switch ($module) {
    case 'races':
        require_once 'logic/races_logic.php';
        break;
    case 'professions':
        require_once 'logic/profession_logic.php';
        break;
    case 'stats':
        require_once 'logic/stats_logic.php';
        break;
    default:
        $module = 'dashboard';
        break;
}
$pageTitle = ucfirst($module)." Management";
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel = <?= $pageTitle ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Warhammer Admin Dashboard</h1>

    <nav>
        <a href="?module=races">Zarządzaj Rasami</a> |
        <a href="?module=professions">Zarządzaj Profesjami</a> |
        <a href="?module=stats">Zarządzaj Statystykami</a> |
        <a href="../dashboard.php">Powórt</a>
    </nav>
    <hr>

    <?php
        include"views/{$module}_view.php";
    ?>
</body>
</html>