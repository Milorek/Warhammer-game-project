<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ob_start();
require_once 'config/auth.php';
require_once 'config/db.php';



authorize();



if(!isset($_SESSION['active_char_id']))
{
    header('Location: view_characters.php');
    exit;
}

$charId = $_SESSION['active_char_id'];


//Dodać pobranie danych o postaci:
$stmt = $pdo->prepare("
    SELECT c.*, r.Name as RaceName, p.Name as ProfName
    FROM characters c
    JOIN races r ON c.ID_Race = r.ID_Race
    JOIN professions p ON c.ID_Profession = p.ID_Profession
    WHERE c.ID_Character = ? AND c.ID_User = ? 
");
$stmt->execute([$charId, $currentUserId]);
$activeChar = $stmt->fetch(PDO::FETCH_ASSOC); //????

$stmt_gold = $pdo->prepare("
    SELECT Amount 
    FROM Items_in_EQ 
    WHERE ID_Character = ? AND ID_Item = 1
");
// ... (kod pobierający złoto) ...
$stmt_gold->execute([$charId]);
$goldAmount = $stmt_gold->fetchColumn() ?: 0;

// NOWE: Pobieranie tylko założonych przedmiotów
$stmt_equipped = $pdo->prepare("
    SELECT i.Name, it.Name as TypeName
    FROM Items_in_EQ eq
    JOIN Items i ON eq.ID_Item = i.ID_Item
    JOIN Item_types it ON i.ID_Item_Type = it.ID_ITEM_TYPE
    WHERE eq.ID_Character = ? AND eq.Is_Equiped = 1
");
$stmt_equipped->execute([$charId]);
$equippedItems = $stmt_equipped->fetchAll(PDO::FETCH_ASSOC);

$stmt_stats = $pdo->prepare("
    SELECT 
        s.ID_Stat, 
        s.Name AS StatName,
        s.Short_Name,
        css.Current_Value,
        css.Advancements_Bought
    FROM character_stat_sets css
    JOIN stats s ON css.ID_Stat = s.ID_Stat
    WHERE css.ID_Character = :charId
    ORDER BY s.ID_Stat ASC
");

$stmt_stats->execute(['charId' => $charId]);
$characterStats = $stmt_stats->fetchAll(PDO::FETCH_ASSOC);

$maxHP = 0;
foreach ($characterStats as $stat)
{
    if ($stat['Short_Name'] === 'Żyw')
    {
        $maxHP = $stat['Current_Value'];
        break;
    }
}

$tab = $_GET['tab'] ?? 'world';
$allowed_tabs = ['world','shop', 'character', 'option', 'combat','arena'];
if(!in_array($tab,$allowed_tabs)) $tab = 'world';

$logic_file = 'game_logic/' . $tab . "_processor.php";
if(file_exists($logic_file))
{
    include $logic_file;
}


?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Warhammer RPG - Gra</title>
    <link rel="stylesheet" href="css/game_style.css">
</head>
<body>
    <div class="game-wrapper">
    <header class="game-header">
        <nav class="game-menu">
            <a href="?tab=world" class="<?= $tab == 'world' ? 'active' : '' ?>">Świat</a>
            <a href="?tab=character" class="<?= $tab == 'character' ? 'active' : '' ?>">Postać</a>
            <a href="dashboard.php?tab=view_characters" class="exit-btn">Wyjdź</a>
        </nav>
    </header>

    <div class="game-layout">
        <div class="main-column">
            <section class="game-action">
                <?php 
                    $tab_path = "game_tabs/" . $tab . ".php";
                    include(file_exists($tab_path) ? $tab_path : "game_tabs/arena.php");
                ?>
            </section>
        </div>

        <aside class="side-column">
            <div class="char-mini-card">
                <div class="portrait-placeholder">
                    <span><?= substr($activeChar['Name'] ?? '?', 0, 1) ?></span>
                </div>
                <h3><?= htmlspecialchars($activeChar['Name'] ?? 'Bohater') ?></h3>
                <p class="subtitle"><?= $activeChar['RaceName'] ?> | <?= $activeChar['ProfName'] ?></p>
                
                <div class="stat-bar-group">
                    <label>Zdrowie: <?= $activeChar['Current_HP'] ?> / <?= $maxHP ?></label>
                    <div class="hp-bar-outer">
                        <?php $hpPercent = ($maxHP > 0) ? ($activeChar['Current_HP'] / $maxHP) * 100 : 0; ?>
                        <div class="hp-bar-inner" style="width: <?= $hpPercent ?>%"></div>
                    </div>
                </div>

                <div class="stat-bar-group" style="margin-top: 10px;">
                    <label>Doświadczenie (PD): <?= htmlspecialchars($activeChar['Exp']) ?></label>
                    <div class="exp-bar-outer" style="height: 8px; background: #1a1a1a; border: 1px solid #3d352a; border-radius: 4px; overflow: hidden;">
                        <?php 
                            // Prosta wizualizacja paska PD (np. do kolejnych 100 pkt)
                            $expProgress = $activeChar['Exp'] % 100; 
                        ?>
                        <div class="exp-bar-inner" style="width: <?= $expProgress ?>%; height: 100%; background: #4a90e2; transition: width 0.3s;"></div>
                    </div>
                </div>

                <div class="quick-inv">
                    <h4>Majętność:</h4>
                    <div class="gold-status" style="margin-bottom: 15px; color: #ffd700; font-weight: bold; display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 1.2em;">💰</span> 
                        <span><?= number_format($goldAmount, 0, ',', ' ') ?> ZK</span>
                    </div>

                    <h4>Ekwipunek w użyciu:</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; font-size: 0.85em;">
                        <?php if (empty($equippedItems)): ?>
                            <li style="color: #666; font-style: italic;">Brak założonego sprzętu</li>
                        <?php else: ?>
                            <?php foreach ($equippedItems as $item): ?>
                                <li style="margin-bottom: 5px; padding-bottom: 5px; border-bottom: 1px solid #2a241e;">
                                    <small style="color: var(--accent); display: block; text-transform: uppercase; font-size: 0.7em;">
                                        <?= htmlspecialchars($item['TypeName']) ?>
                                    </small>
                                    <span style="color: #ccc;"><?= htmlspecialchars($item['Name']) ?></span>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                    
                    <div style="margin-top: 15px; text-align: center;">
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
</body>
</html>