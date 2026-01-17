<?php 
require_once 'config/auth.php';
require_once 'config/db.php';
authorize();

$roleId = $_SESSION['rights_group_id'];
$userId = $_SESSION['user_id'];
$tab = $_GET['tab'] ?? 'view_characters';
$allowed_tabs = ['view_characters', 'create_character', 'mod_dashboard', 'admin_dashboard'];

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



if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tab === 'create_character')
{
    $charName = $_POST['charName'] ?? '';
    $raceId = $_POST['raceId'] ?? 0;
    $professionId = $_POST['professionId'] ?? 0;

    if(!empty($charName))
    {
        try
        {
            $stmt = $pdo->prepare("INSERT INTO characters (Name, ID_User, ID_Profession, ID_Race, Exp)
                                    VALUES (:name, :user, :profession, :race, 0)");

            $stmt->execute([
                'name' => $charName,
                'user' => $userId,
                'profession' => $professionId,
                'race' => $raceId
            ]);

            header("Location: dashboard.php?tab=view_characters");
            exit;
        } catch (Exception $e) {
            error_log("Błąd: " . $e->getMessage());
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
</head>
<body class="dashboard-page">
    <div class="dashboard-container">
        <header class="dashboard-header">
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

        <div class="dashboard-footer">
            <a href="logout.php" class="logout-link">Opuść Stary Świat</a>
        </div>
    </div>
</body>
</html>