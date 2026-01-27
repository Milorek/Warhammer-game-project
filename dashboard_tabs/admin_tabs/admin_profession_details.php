<?php
// admin_tabs/admin_profession_details.php
$profId = (int)($_GET['id'] ?? 0);

if (!$profId) {
    echo "<p class='status-locked'>Nie wybrano profesji.</p>";
    return;
}

// 1. Pobieranie podstawowych danych o profesji
$stmt = $pdo->prepare("SELECT * FROM professions WHERE ID_Profession = ?");
$stmt->execute([$profId]);
$profession = $stmt->fetch();

if (!$profession) {
    echo "<p class='status-locked'>Profesja nie istnieje.</p>";
    return;
}

// 2. Pobieranie schematu rozwoju dla tej profesji (analogicznie do statystyk rasy)
// Zakładamy strukturę: profession_stat_sets (ID_Profession, ID_Stat, Advance_Value)
$stmt_stats = $pdo->prepare("
    SELECT s.Name, s.Short_Name, pss.Progress_Value 
    FROM profesion_stat_sets pss
    JOIN stats s ON pss.ID_Stat = s.ID_Stat
    WHERE pss.ID_Profession = ?
");
$stmt_stats->execute([$profId]);
$prof_stats = $stmt_stats->fetchAll();

// 3. Pobieranie ras, które mogą wybrać tę profesję
$stmt_races = $pdo->prepare("
    SELECT r.Name, r.ID_Race 
    FROM races r
    JOIN race_profession_sets rps ON r.ID_Race = rps.ID_Race
    WHERE rps.ID_Profession = ?
");
$stmt_races->execute([$profId]);
$available_races = $stmt_races->fetchAll();
?>

<div class="mod-search-bar">
    <a href="?tab=admin_dashboard&sub=professions" class="btn-parchment">« Powrót do listy</a>
    <a href="?tab=admin_dashboard&sub=edit_profession&id=<?= $profession['ID_Profession'] ?>" class="btn-parchment" style="margin-left: auto;">Edytuj Profesję</a>
    <h3 style="margin: 0; color: var(--accent);">Szczegóły Profesji: <?= htmlspecialchars($profession['Name']) ?></h3>
</div>

<div class="details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
    
    <div class="column">
        <div class="summary-card" style="margin-bottom: 20px;">
            <h4>Informacje o profesji</h4>
            <div style="background: rgba(0,0,0,0.2); padding: 15px; border-radius: 5px; border-left: 3px solid var(--accent);">
                <p><strong>Nazwa:</strong> <?= htmlspecialchars($profession['Name']) ?></p>
                <p style="margin-top: 10px;"><strong>Opis:</strong></p>
                <p style="font-style: italic; color: #ccc;">
                    <?= nl2br(htmlspecialchars($profession['Description'] ?? 'Brak opisu fabularnego.')) ?>
                </p>
            </div>
        </div>

        <div class="summary-card">
            <h4 style="border-bottom: 1px solid var(--accent); padding-bottom: 10px;">Schemat Rozwoju</h4>
            <div style="margin-top: 15px;">
                <table class="mod-table">
                    <thead>
                        <tr>
                            <th style="text-align: left;">Cecha</th>
                            <th>Rozwinięcie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($prof_stats)): ?>
                            <tr><td colspan="2" class="text-center">Brak zdefiniowanego schematu.</td></tr>
                        <?php else: ?>
                            <?php foreach ($prof_stats as $stat): ?>
                            <tr>
                                <td style="text-align: left;">
                                    <?= htmlspecialchars($stat['Name']) ?> 
                                    <small style="color: #7a6e5d;">(<?= $stat['Short_Name'] ?>)</small>
                                </td>
                                <td class="text-center"><strong>+<?= $stat['Progress_Value'] ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="column">
        <div class="summary-card">
            <h4 style="border-bottom: 1px solid var(--accent); padding-bottom: 10px;">Dostępna dla Ras</h4>
            <div class="mod-table-container" style="margin-top: 15px;">
                <?php if (empty($available_races)): ?>
                    <p class="status-locked">Ta profesja nie jest obecnie przypisana do żadnej rasy.</p>
                <?php else: ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                        <?php foreach ($available_races as $r): ?>
                            <a href="?tab=admin_dashboard&sub=race_details&id=<?= $r['ID_Race'] ?>" 
                               class="btn-parchment" style="text-align: center; display: block; text-decoration: none;">
                                <?= htmlspecialchars($r['Name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>