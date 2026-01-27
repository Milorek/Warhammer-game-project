<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'config/auth.php';
require_once 'config/db.php';
authorize();

if (hasAccess(ROLE_ADMIN)) { // Najpierw sprawdź ogólny dostęp admina
    $currentAdminId = $_SESSION['user_id'];

    // 1. OBSŁUGA USUWANIA (Niezależnie od 'sub')
    if (isset($_GET['delete_user'])) {
        $deleteId = (int)$_GET['delete_user'];
        
        // Zabezpieczenie przed usunięciem samego siebie
        if ($deleteId !== $currentAdminId) {
            try {
                $pdo->beginTransaction();
                // Usuwamy najpierw rekordy zależne (np. statystyki, przedmioty postaci)
                $pdo->prepare("DELETE FROM character_stat_sets WHERE ID_Character IN (SELECT ID_Character FROM characters WHERE ID_User = ?)")->execute([$deleteId]);
                $pdo->prepare("DELETE FROM Items_in_EQ WHERE ID_Character IN (SELECT ID_Character FROM characters WHERE ID_User = ?)")->execute([$deleteId]);
                
                // Usuwamy postacie i użytkownika
                $pdo->prepare("DELETE FROM characters WHERE ID_User = ?")->execute([$deleteId]);
                $pdo->prepare("DELETE FROM users WHERE ID_User = ?")->execute([$deleteId]);
                
                $pdo->commit();
                header("Location: dashboard.php?tab=admin_dashboard&sub=users&success=deleted");
                exit;
            } catch (Exception $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                die("Błąd bazy danych: " . $e->getMessage()); // Debugowanie
            }
        }
    }

    // 2. OBSŁUGA ZMIANY ROLI
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
        $targetUserId = (int)$_POST['user_id'];
        $newRoleId = (int)$_POST['role_id'];
        if ($targetUserId !== $currentAdminId) {
            $stmt = $pdo->prepare("UPDATE users SET ID_Rights_Group = ? WHERE ID_User = ?");
            $stmt->execute([$newRoleId, $targetUserId]);
            header("Location: dashboard.php?tab=admin_dashboard&sub=users&success=role_updated");
            exit;
        }
    }

    if (isset($_GET['delete_char_admin'])) {
        $delCharId = (int)$_GET['delete_char_admin'];
        try {
            $pdo->beginTransaction();
            
            // 1. Usuwamy powiązania z pojedynkami (to naprawia Twój błąd)
            $pdo->prepare("DELETE FROM duelists WHERE ID_Character = ?")->execute([$delCharId]);
            
            // 2. Usuwamy dane ze statystyk i ekwipunku
            $pdo->prepare("DELETE FROM character_stat_sets WHERE ID_Character = ?")->execute([$delCharId]);
            $pdo->prepare("DELETE FROM Items_in_EQ WHERE ID_Character = ?")->execute([$delCharId]);
            
            // 3. Usuwamy z kolejki areny
            $pdo->prepare("DELETE FROM arena_queue WHERE ID_Character = ?")->execute([$delCharId]);
            
            // 4. Na samym końcu usuwamy samą postać
            $pdo->prepare("DELETE FROM characters WHERE ID_Character = ?")->execute([$delCharId]);
            
            $pdo->commit();
            header("Location: dashboard.php?tab=admin_dashboard&sub=characters&success=char_deleted");
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            die("Błąd przy usuwaniu postaci: " . $e->getMessage());
        }
    }
}

$roleId = $_SESSION['rights_group_id'];
$userId = $_SESSION['user_id'];
$tab = $_GET['tab'] ?? 'view_characters';
$allowed_tabs = ['view_characters', 'create_character', 'create_character_professions','mod_dashboard', 'admin_dashboard'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tab === 'view_characters' && isset($_POST['action']))
{
    $character_id = (int)$_POST['character_id'];
    $action = $_POST['action'];

    $stmt = $pdo->prepare("SELECT ID_Character FROM characters WHERE ID_Character = ? AND ID_User = ?");
    $stmt->execute([$character_id, $userId]);

    if($stmt->fetch())
    {
        $_SESSION['active_char_id'] = $character_id;

        if($action === 'play')
        {
            header('Location: game.php');
            exit;
        }
    }
}



if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($tab === 'create_character' || $tab === 'finalize_character'))
{
    $charName = $_POST['charName'] ?? '';
    $raceId = $_POST['raceId'] ?? 0;
    $professionId = $_POST['professionId'] ?? 0;

    if (!preg_match("/^[a-zA-ZąęćłńóśźżĄĘĆŁŃÓŚŹŻ\s]{3,20}$/u", $charName)) {
        die("Błąd: Imię musi mieć od 3 do 20 znaków i zawierać tylko litery.");
    }

    if(!empty($charName))
    {
        try
        {
            $stmt_count = $pdo->prepare("
                SELECT COUNT(*) 
                FROM characters AS c
                LEFT JOIN character_statuses AS cs ON c.ID_Character = cs.ID_Character
                WHERE c.ID_User = ?
                AND (cs.ID_Status IS NULL OR cs.ID_Status != ?)
            ");
            $stmt_count->execute([$userId, STATUS_PENDING_DELETE]);
            $activeCharCount = $stmt_count->fetchColumn();

            if($activeCharCount >= 3) {
                die ("Nie możesz mieć więcej niż 3 aktywne postaci.");
            }

            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                INSERT INTO characters (Name, ID_User, ID_Profession, ID_Race, Exp, Current_HP)
                    VALUES (:name, :user, :profession, :race, 0,
                    (SELECT Start_Value FROM race_stat_sets WHERE ID_Race = :race2
                    AND ID_Stat = (SELECT ID_Stat FROM stats WHERE Short_Name = 'Żyw')))");

            $stmt->execute([
                'name' => $charName,
                'user' => $userId,
                'profession' => $professionId,
                'race' => $raceId,
                'race2' => $raceId
            ]);

            $newCharId = $pdo->lastInsertId();

            $stmt_stats = $pdo->prepare("
                INSERT INTO character_stat_sets (ID_Character, ID_Stat, Current_Value)
                SELECT :charId, ID_Stat, Start_Value
                FROM race_stat_sets
                WHERE ID_Race = :raceId");

            $stmt_stats->execute([
                'charId' => $newCharId,
                'raceId' => $raceId
            ]);


            $pdo->commit();

            header("Location: dashboard.php?tab=view_characters");
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            die("Błąd zapisu postaci: " . $e->getMessage());

        }
    }
}




if(!in_array($tab,$allowed_tabs)) $tab = 'view_characters';

try 
{
    $sql_user_name = "SELECT Name FROM users WHERE ID_User = :userId";
    $stmt_user = $pdo->prepare($sql_user_name);
    $stmt_user->execute(['userId' => $userId]);
    $userName = $stmt_user->fetchColumn();
}catch (Exception $e) {
    error_log("Błąd bazy: " . $e->getMessage());
    $userName = "Bezimienny";
}


?>


<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Warhammer RPG</title>
    <link rel="stylesheet" href="css/dashboard_style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-container">
        <header class="dashboard-header">
            <a href="logout.php" class="logout-link-top">Opuść Stary Świat</a>
            <h1>Witaj, <?php echo htmlspecialchars($userName); ?></h1>
        </header>

        <nav class="dashbord-menu">
            <a href="?tab=view_characters" class="<?= $tab == 'view_characters' ? 'active' : '' ?>">Postaci</a>
            <?php if (hasAccess(ROLE_MODERATOR)): ?>
            <a href="?tab=mod_dashboard" class="<?= $tab == 'mod_dashboard' ? 'active' : '' ?>">Moderator</a>
            <?php endif; ?>
            <?php if (hasAccess(ROLE_ADMIN)): ?>
            <a href="?tab=admin_dashboard" class="<?= $tab == 'admin_dashboard' ? 'active' : '' ?>">Admin</a>
            <?php endif; ?>
        </nav>
        
        <section class="dashbord_main">
            <?php 
                $tab_path = "dashboard_tabs/" . $tab . ".php";
                if (file_exists($tab_path)) {
                    include $tab_path;
                } else {
                    echo "<h3>W budowie...</h3>";
                }
            ?>
        </section>


    </div>
</body>
</html>

