<?php
ob_start();
// admin_dashboard.php
authorize('ROLE_ADMIN');

$admin_tab = $_GET['sub'] ?? 'main'; // Podzakładka administratora
?>

<section class="mod-panel">
    <h2>Panel Administratora</h2>
    
    <nav class="mod-submenu">
        <a href="?tab=admin_dashboard&sub=users" class="<?= $admin_tab === 'users' ? 'active' : '' ?>">Użytkownicy</a>
        <a href="?tab=admin_dashboard&sub=characters" class="<?= $admin_tab === 'characters' ? 'active' : '' ?>">Postacie</a>
        <a href="?tab=admin_dashboard&sub=races" class="<?= $admin_tab === 'races' ? 'active' : '' ?>">Rasy</a>
        <a href="?tab=admin_dashboard&sub=professions" class="<?= $admin_tab === 'professions' ? 'active' : '' ?>">Profesje</a>
        <a href="?tab=admin_dashboard&sub=items" class="<?= $admin_tab === 'items' ? 'active' : '' ?>">Przedmioty</a>
     </nav>

    <div class="mod-table-container">
        <?php 
        switch($admin_tab) {
            case 'edit_item':
                include 'admin_tabs/admin_edit_item.php';
                break;
            case 'edit_profession':
                include 'admin_tabs/admin_edit_profession.php';
                break;
            case 'edit_race':
                include 'admin_tabs/admin_edit_race.php';
                break;
            case 'item_details':
                include 'admin_tabs/admin_item_details.php';
                break;
            case 'items':
                include 'admin_tabs/admin_items.php';
                break;
            case 'add_item':
                include 'admin_tabs/admin_add_item.php';
                break;
            case 'add_profession':
                include 'admin_tabs/admin_add_profession.php';
                break;
            case 'profession_details':
                include 'admin_tabs/admin_profession_details.php';
                break;
            case 'characters':
                include 'admin_tabs/admin_characters.php';
                break;
            case 'users':
                include 'admin_tabs/admin_users.php';
                break;
            case 'races':
                include 'admin_tabs/admin_races.php';
                break;
            case 'race_details': // Nowa podzakładka
                include 'admin_tabs/admin_race_details.php';
                break;
            case 'professions':
                include 'admin_tabs/admin_professions.php';
                break;
            case 'add_race':
                include 'admin_tabs/admin_add_race.php';
                break;
            default:
                include 'admin_tabs/admin_characters.php';
                break;
        }
        ?>
    </div>
</section>