<?php
// admin_tabs/admin_race_details.php
$raceId = (int)($_GET['id'] ?? 0);

if (!$raceId) {
    echo "<p class='status-locked'>Nie wybrano rasy.</p>";
    return;
}

// 1. Pobieranie podstawowych danych o rasie
$stmt = $pdo->prepare("SELECT * FROM races WHERE ID_Race = ?");
$stmt->execute([$raceId]);
$race = $stmt->fetch();

if (!$race) {
    echo "<p class='status-locked'>Rasa nie istnieje.</p>";
    return;
}

// 2. Pobieranie cech (statystyk startowych) rasy
$stmt_stats = $pdo->prepare("
    SELECT s.Name, s.Short_Name, rss.Start_Value 
    FROM race_stat_sets rss
    JOIN stats s ON rss.ID_Stat = s.ID_Stat
    WHERE rss.ID_Race = ?
");
$stmt_stats->execute([$raceId]);
$race_stats = $stmt_stats->fetchAll();

// 3. Pobieranie profesji początkowych dla tej rasy
$stmt_profs = $pdo->prepare("
    SELECT p.Name, p.ID_Profession 
    FROM professions p
    JOIN race_profession_sets rps ON p.ID_Profession = rps.ID_Profession
    WHERE rps.ID_Race = ?
");
$stmt_profs->execute([$raceId]);
$available_profs = $stmt_profs->fetchAll();
?>

<div class="race-details-container">
    <div class="mod-search-bar">
        <a href="?tab=admin_dashboard&sub=races" class="btn-parchment">« Powrót do listy</a>
        <a href="?tab=admin_dashboard&sub=edit_race&id=<?= $race['ID_Race'] ?>" class="btn-parchment" style="margin-left: auto;">Edytuj Rasę</a>
        <h3 style="margin: 0; color: var(--accent);">Szczegóły rasy: <?= htmlspecialchars($race['Name']) ?></h3>
    </div>

    <div class="summary-card" style="margin-bottom: 25px; width: 100%;">
        <h4 style="border-bottom: 1px solid var(--accent); padding-bottom: 10px;">Opis fabularny</h4>
        <div class="lore-content" style="padding: 15px 0; font-style: italic; color: var(--text-color); line-height: 1.6;">
            <?= nl2br(htmlspecialchars($race['Description'] ?? 'Brak opisu dla tej rasy.')) ?>
        </div>
    </div>

    <div class="summary-card" style="margin-bottom: 25px; width: 100%;">
        <h4 style="border-bottom: 1px solid var(--accent); padding-bottom: 10px;">Cechy Początkowe</h4>
        <div style="max-width: 500px; margin-top: 15px;">
            <table class="mod-table">
                <thead>
                    <tr>
                        <th style="text-align: left;">Cecha</th>
                        <th>Wartość bazowa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($race_stats as $stat): ?>
                    <tr>
                        <td style="text-align: left;">
                            <?= htmlspecialchars($stat['Name']) ?> 
                            <small style="color: #7a6e5d;">(<?= $stat['Short_Name'] ?>)</small>
                        </td>
                        <td class="text-center"><strong><?= $stat['Start_Value'] ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="summary-card" style="width: 100%;">
        <h4 style="border-bottom: 1px solid var(--accent); padding-bottom: 10px;">Dostępne Profesje Początkowe</h4>
        <div class="mod-table-container" style="margin-top: 15px;">
            <?php if (empty($available_profs)): ?>
                <p class="status-locked">Brak przypisanych profesji dla tej rasy.</p>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 10px;">
                    <?php foreach ($available_profs as $p): ?>
                        <a href="?tab=admin_dashboard&sub=prof_details&id=<?= $p['ID_Profession'] ?>" 
                           class="btn-parchment" style="text-align: center; display: block; text-decoration: none;">
                            <?= htmlspecialchars($p['Name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>