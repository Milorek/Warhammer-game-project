<?php
// admin_tabs/admin_edit_race.php
$raceId = (int)($_GET['id'] ?? 0);

if (!$raceId) {
    echo "<p class='status-locked'>Nie wybrano rasy do edycji.</p>";
    return;
}

// 1. Pobranie aktualnych danych rasy
$stmt = $pdo->prepare("SELECT * FROM races WHERE ID_Race = ?");
$stmt->execute([$raceId]);
$race = $stmt->fetch();

if (!$race) {
    echo "<p class='status-locked'>Rasa nie istnieje.</p>";
    return;
}

// 2. Pobranie wszystkich statystyk i ich aktualnych wartości dla tej rasy
$stmt_stats = $pdo->query("
    SELECT s.ID_Stat, s.Name, s.Short_Name, IFNULL(rss.Start_Value, 0) as current_val
    FROM stats s
    LEFT JOIN race_stat_sets rss ON s.ID_Stat = rss.ID_Stat AND rss.ID_Race = $raceId
    ORDER BY s.ID_Stat ASC
");
$all_stats = $stmt_stats->fetchAll();

// 3. Logika zapisu zmian
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_edit_race'])) {
    $name = $_POST['race_name'];
    $desc = $_POST['race_description'];
    $updated_stats = $_POST['stats']; // [ID_Stat => Wartość]

    try {
        $pdo->beginTransaction();

        // A. Aktualizacja nazwy i opisu
        $stmt_update = $pdo->prepare("UPDATE races SET Name = ?, Description = ? WHERE ID_Race = ?");
        $stmt_update->execute([$name, $desc, $raceId]);

        // B. Aktualizacja statystyk (najpierw czyścimy stare, potem wstawiamy nowe)
        $pdo->prepare("DELETE FROM race_stat_sets WHERE ID_Race = ?")->execute([$raceId]);
        
        $stmt_rss = $pdo->prepare("INSERT INTO race_stat_sets (ID_Race, ID_Stat, Start_Value) VALUES (?, ?, ?)");
        foreach ($updated_stats as $id_stat => $val) {
            $val = ($val === '') ? 0 : (int)$val;
            $stmt_rss->execute([$raceId, $id_stat, $val]);
        }

        $pdo->commit();
        echo "<script>window.location.href='dashboard.php?tab=admin_dashboard&sub=race_details&id=$raceId&success=updated';</script>";
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = "Błąd podczas aktualizacji: " . $e->getMessage();
    }
}
?>

<div class="mod-search-bar">
    <a href="?tab=admin_dashboard&sub=race_details&id=<?= $raceId ?>" class="btn-parchment">« Anuluj edycję</a>
    <h3 style="margin: 0; color: var(--accent);">Edytuj Rasę: <?= htmlspecialchars($race['Name']) ?></h3>
</div>

<?php if(isset($error)): ?>
    <div class="btn-burn" style="padding:15px; margin-top:10px;">⚠️ <?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
        
        <div class="column">
            <div class="summary-card">
                <h4>Dane podstawowe</h4>
                <div style="margin-bottom: 15px;">
                    <label>Nazwa rasy:</label>
                    <input type="text" name="race_name" required value="<?= htmlspecialchars($race['Name']) ?>" 
                           style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;">
                </div>
                <div>
                    <label>Opis fabularny:</label>
                    <textarea name="race_description" rows="10" 
                              style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;"><?= htmlspecialchars($race['Description']) ?></textarea>
                </div>
            </div>
        </div>

        <div class="column">
            <div class="summary-card">
                <h4>Statystyki startowe</h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px;">
                    <?php foreach ($all_stats as $s): ?>
                        <div class="mini-stat-input" style="background:rgba(0,0,0,0.3); padding:10px; border:1px solid #3d352a;">
                            <label style="font-size:0.8em; color:var(--accent);"><?= htmlspecialchars($s['Name']) ?> (<?= $s['Short_Name'] ?>)</label>
                            <input type="number" name="stats[<?= $s['ID_Stat'] ?>]" 
                                   value="<?= $s['current_val'] ?>" 
                                   style="width:100%; background:transparent; border:none; border-bottom:1px solid #5a4a3a; color:white; text-align:center;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="margin-top: 25px; text-align: right;">
                <button type="submit" name="submit_edit_race" class="btn-parchment" style="padding: 15px 40px;">
                    Zapisz Zmiany
                </button>
            </div>
        </div>
    </div>
</form>