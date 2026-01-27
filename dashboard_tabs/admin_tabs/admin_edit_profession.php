<?php
// admin_tabs/admin_edit_profession.php
$profId = (int)($_GET['id'] ?? 0);

if (!$profId) {
    echo "<p class='status-locked'>Nie wybrano profesji do edycji.</p>";
    return;
}

// 1. Pobranie danych profesji
$stmt = $pdo->prepare("SELECT * FROM professions WHERE ID_Profession = ?");
$stmt->execute([$profId]);
$profession = $stmt->fetch();

if (!$profession) {
    echo "<p class='status-locked'>Profesja nie istnieje.</p>";
    return;
}

// 2. Pobranie wszystkich statystyk i aktualnego schematu rozwoju
$stmt_stats = $pdo->query("
    SELECT s.ID_Stat, s.Name, s.Short_Name, IFNULL(pss.Progress_Value, 0) as current_val
    FROM stats s
    LEFT JOIN profesion_stat_sets pss ON s.ID_Stat = pss.ID_Stat AND pss.ID_Profession = $profId
    ORDER BY s.ID_Stat ASC
");
$all_stats = $stmt_stats->fetchAll();

// 3. Pobranie wszystkich ras i zaznaczenie tych przypisanych
$stmt_races = $pdo->query("
    SELECT r.ID_Race, r.Name, 
    (SELECT COUNT(*) FROM race_profession_sets rps WHERE rps.ID_Race = r.ID_Race AND rps.ID_Profession = $profId) as is_assigned
    FROM races r ORDER BY Name ASC
");
$all_races = $stmt_races->fetchAll();

// 4. Logika aktualizacji
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_edit_profession'])) {
    $name = $_POST['prof_name'];
    $desc = $_POST['prof_description'];
    $advances = $_POST['stats']; 
    $selected_races = $_POST['races'] ?? [];

    if (empty($selected_races)) {
        $error = "Musisz przypisać profesję do przynajmniej jednej rasy!";
    } else {
        try {
            $pdo->beginTransaction();

            // A. Aktualizacja nazwy i opisu
            $stmt_upd = $pdo->prepare("UPDATE professions SET Name = ?, Description = ? WHERE ID_Profession = ?");
            $stmt_upd->execute([$name, $desc, $profId]);

            // B. Aktualizacja statystyk (schemat rozwoju)
            $pdo->prepare("DELETE FROM profesion_stat_sets WHERE ID_Profession = ?")->execute([$profId]);
            $stmt_pss = $pdo->prepare("INSERT INTO profesion_stat_sets (ID_Profession, ID_Stat, Progress_Value) VALUES (?, ?, ?)");
            foreach ($advances as $id_stat => $val) {
                if ((int)$val > 0) {
                    $stmt_pss->execute([$profId, (int)$id_stat, (int)$val]);
                }
            }

            // C. Aktualizacja przypisania do ras
            $pdo->prepare("DELETE FROM race_profession_sets WHERE ID_Profession = ?")->execute([$profId]);
            $stmt_rps = $pdo->prepare("INSERT INTO race_profession_sets (ID_Race, ID_Profession) VALUES (?, ?)");
            foreach ($selected_races as $id_race) {
                $stmt_rps->execute([(int)$id_race, $profId]);
            }

            $pdo->commit();
            // Zmień prof_details na profession_details
echo "<script>window.location.href='dashboard.php?tab=admin_dashboard&sub=profession_details&id=$profId&success=updated';</script>";
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = "Błąd zapisu: " . $e->getMessage();
        }
    }
}
?>

<div class="mod-search-bar">
    <a href="?tab=admin_dashboard&sub=prof_details&id=<?= $profId ?>" class="btn-parchment">« Anuluj edycję</a>
    <h3 style="margin: 0; color: var(--accent);">Edytuj Profesję: <?= htmlspecialchars($profession['Name']) ?></h3>
</div>

<?php if(isset($error)): ?>
    <div class="btn-burn" style="padding:15px; margin-top:10px;">⚠️ <?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
        <div class="column">
            <div class="summary-card">
                <h4>Informacje podstawowe</h4>
                <div style="margin-bottom: 15px;">
                    <label>Nazwa profesji:</label>
                    <input type="text" name="prof_name" required value="<?= htmlspecialchars($profession['Name']) ?>" 
                           style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label>Opis profesji:</label>
                    <textarea name="prof_description" rows="6" 
                              style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;"><?= htmlspecialchars($profession['Description']) ?></textarea>
                </div>
                
                <h4>Dostępność dla ras</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 5px;">
                    <?php foreach ($all_races as $r): ?>
                        <label style="background: rgba(0,0,0,0.2); padding: 5px; cursor: pointer;">
                            <input type="checkbox" name="races[]" value="<?= $r['ID_Race'] ?>" 
                                   <?= $r['is_assigned'] ? 'checked' : '' ?>>
                            <?= htmlspecialchars($r['Name']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="column">
            <div class="summary-card">
                <h4>Schemat rozwoju (Statystyki)</h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px;">
                    <?php foreach ($all_stats as $s): ?>
                        <div class="mini-stat-input" style="background:rgba(0,0,0,0.3); padding:10px; border:1px solid #3d352a;">
                            <label style="font-size:0.8em; color:var(--accent);"><?= htmlspecialchars($s['Name']) ?></label>
                            <input type="number" name="stats[<?= $s['ID_Stat'] ?>]" 
                                   value="<?= $s['current_val'] ?>" step="5" min="0" 
                                   style="width:100%; background:transparent; border:none; border-bottom:1px solid #5a4a3a; color:white; text-align:center; font-weight:bold;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="margin-top: 25px; text-align: right;">
                <button type="submit" name="submit_edit_profession" class="btn-parchment" style="padding: 15px 40px;">
                    Aktualizuj Profesję
                </button>
            </div>
        </div>
    </div>
</form>