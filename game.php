<?php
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

$tab = $_GET['tab'] ?? 'arena';
$allowed_tabs = ['shop', 'character', 'option', 'combat'];
if(!in_array($tab,$allowed_tabs)) $tab = 'arena';

?>

<!DOCTYPE hyml>
<html lang="pl">
<head>
    <link rel="stylesheet" href="css/game_style.css">
</head>
<body>
    <div class="game-wrapper">
        <header class="game-header">
        <div class="char-info">
            <span class="char-name"><?= htmlspecialchars($activeChar['Name']) ?></span>
            <span class="char-details"><?= $activeChar['RaceName'] ?> | <?= $activeChar['ProfName'] ?></span>
        </div>
        <div class="currency">
            <span>Złoto: <strong>150 GC</strong></span>
        </div>
        <nav class="game-menu">
            <a href="?tab=arena" class="<?= $tab == 'arena' ? 'active' : '' ?>">Arena</a>
            <a href="?tab=equipment" class="<?= $tab == 'equipment' ? 'active' : '' ?>">Ekwipunek</a>
            <a href="?tab=shop" class="<?= $tab == 'shop' ? 'active' : '' ?>">Sklep</a>
            <a href="?tab=character" class="<?= $tab == 'character' ? 'active' : '' ?>">Postać</a>
            <a href="dashboard.php?tab=view_characters" class="exit-btn">Wyjdź</a>
        </nav>
    </header>
    <div class="main-content">
        <aside class="game-logs">
            <h3>Dziennik Wydarzeń</h3>
            <div id="log-container">
                <p class="log-entry">Witaj na arenie, <?= htmlspecialchars($activeChar['Name']) ?>!</p>
                <p class="log-entry system">Tłum wiwatuje na Twój widok...</p>
            </div>
        </aside>

        <section class="game-action">
            <?php 
                $tab_path = "game_tabs/" . $tab . ".php";
                if (file_exists($tab_path)) {
                    include $tab_path;
                } else {
                    echo "<h3>W budowie...</h3>";
                }
            ?>
        </section>

        <aside class="game-chat">
            <h3>Chat Globalny</h3>
            <div id="chat-messages">
                <p><span>Karczmarz:</span> Słyszeliście o tym nowym na arenie?</p>
            </div>
            <div class="chat-input">
                <input type="text" placeholder="Napisz coś...">
            </div>
        </aside>
    </div>

    </div>
</body>
</html>