<?php
$duelId = (int)$_GET['duel_id'] ?? 0;
if($duelId <= 0)
{
    return;
}
// 1. Pobieramy dane o przeciwniku (szukamy drugiego duelisty w tym pojedynku)
$stmt = $pdo->prepare("
    SELECT c.Name, c.ID_Character, r.Name as RaceName, p.Name as ProfName
    FROM duelists dl
    JOIN characters c ON dl.ID_Character = c.ID_Character
    JOIN races r ON c.ID_Race = r.ID_Race
    JOIN professions p ON c.ID_Profession = p.ID_Profession
    WHERE dl.ID_Duel = ? AND dl.ID_Character != ?
");
$stmt->execute([$duelId, $charId]);
$opponent = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$opponent) {
    echo "Oczekiwanie na przeciwnika lub pojedynek się zakończył...";
    return;
}
?>

<div class="combat-container">
    <div class="combat-header">
        <h2>⚔️ POJEDYNEK ⚔️</h2>
    </div>

    <div class="combat-arena">
        <div class="fighter player">
            <div class="fighter-name"><?= htmlspecialchars($activeChar['Name']) ?></div>
            <div class="hp-bar"><div class="hp-fill" style="width: 100%;"></div></div>
            <img src="img/player_placeholder.png" alt="Ty">
        </div>

        <div class="vs">VS</div>

        <div class="fighter enemy">
            <div class="fighter-name"><?= htmlspecialchars($opponent['Name']) ?></div>
            <div class="hp-bar"><div class="hp-fill" style="width: 100%;"></div></div>
            <img src="img/enemy_placeholder.png" alt="Przeciwnik">
        </div>
    </div>

    <div class="combat-logs" id="combatLogs">
        <p>Bitwa się rozpoczyna! <?= htmlspecialchars($activeChar['Name']) ?> vs <?= htmlspecialchars($opponent['Name']) ?></p>
        </div>
</div>

<style>
    .combat-arena { display: flex; justify-content: space-around; align-items: center; padding: 40px; background: #111; border: 2px solid #444; }
    .fighter { text-align: center; width: 200px; }
    .hp-bar { width: 100%; height: 20px; background: #300; border: 1px solid #f00; margin: 10px 0; }
    .hp-fill { height: 100%; background: #c00; transition: width 0.5s; }
    .vs { font-size: 3em; color: gold; font-weight: bold; font-style: italic; }
    .combat-logs { margin-top: 20px; height: 150px; background: #000; padding: 10px; overflow-y: auto; border: 1px solid #333; font-family: monospace; color: #0f0; }
</style>