<?php
// admin_tabs/admin_add_profession.php

// 1. Pobieramy listę wszystkich dostępnych statystyk
$stmt_stats = $pdo->query("SELECT * FROM stats ORDER BY ID_Stat ASC");
$all_stats = $stmt_stats->fetchAll();

// 2. Pobieramy listę wszystkich ras
$stmt_races = $pdo->query("SELECT ID_Race, Name FROM races ORDER BY Name ASC");
$all_races = $stmt_races->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_new_profession'])) {
    $name = trim($_POST['prof_name']); // trim usuwa zbędne spacje
    $desc = $_POST['prof_description'];
    $advances = $_POST['stats']; 
    $selected_races = $_POST['races'] ?? []; 

    // --- WALIDACJA ---
    
    // Sprawdzenie czy wybrano rasy
    if (empty($selected_races)) {
        $error = "Musisz przypisać profesję do przynajmniej jednej rasy!";
    } 
    else {
        // Sprawdzenie czy nazwa już istnieje w bazie
        $checkName = $pdo->prepare("SELECT COUNT(*) FROM professions WHERE Name = ?");
        $checkName->execute([$name]);
        
        if ($checkName->fetchColumn() > 0) {
            $error = "Profesja o nazwie '<strong>" . htmlspecialchars($name) . "</strong>' już istnieje w Starym Świecie!";
        } 
        else {
            try {
                $pdo->beginTransaction();

                // 1. Dodajemy profesję
                $stmt = $pdo->prepare("INSERT INTO professions (Name, Description) VALUES (?, ?)");
                $stmt->execute([$name, $desc]);
                $newProfId = $pdo->lastInsertId();

                // 2. Dodajemy schemat rozwoju
                // Uwaga: Upewnij się, że nazwa tabeli i kolumny Progress_Value są poprawne w Twojej bazie
                $stmt_pss = $pdo->prepare("INSERT INTO profesion_stat_sets (ID_Profession, ID_Stat, Progress_Value) VALUES (?, ?, ?)");
                foreach ($advances as $id_stat => $val) {
                    $val = ($val === '') ? 0 : (int)$val;
                    if ($val > 0) {
                        $stmt_pss->execute([$newProfId, $id_stat, $val]);
                    }
                }

                // 3. Dodajemy powiązania z rasami
                $stmt_rps = $pdo->prepare("INSERT INTO race_profession_sets (ID_Race, ID_Profession) VALUES (?, ?)");
                foreach ($selected_races as $id_race) {
                    $stmt_rps->execute([(int)$id_race, $newProfId]);
                }

                $pdo->commit();
                echo "<script>window.location.href='dashboard.php?tab=admin_dashboard&sub=professions&success=added';</script>";
                exit;

            } catch (Exception $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $error = "Błąd bazy danych: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="mod-search-bar">
    <a href="?tab=admin_dashboard&sub=professions" class="btn-parchment">« Powrót do listy</a>
    <h3 style="margin: 0; color: var(--accent);">Dodaj Nową Profesję</h3>
</div>

<?php if(isset($error)): ?>
    <div class="btn-burn" style="padding:15px; margin-top:10px; border: 1px solid #ff4444; border-radius: 4px;">
        ⚠️ <?= $error ?>
    </div>
<?php endif; ?>

<form method="POST" action="">
    <div class="details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
        
        <div class="column">
            <div class="summary-card">
                <h4>Podstawowe informacje</h4>
                <div style="margin-bottom: 15px;">
                    <label>Nazwa profesji:</label><br>
                    <input type="text" name="prof_name" required value="<?= isset($_POST['prof_name']) ? htmlspecialchars($_POST['prof_name']) : '' ?>" 
                           style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label>Opis fabularny:</label><br>
                    <textarea name="prof_description" required rows="5" 
                              style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;"><?= isset($_POST['prof_description']) ? htmlspecialchars($_POST['prof_description']) : '' ?></textarea>
                </div>
            </div>

            <div class="summary-card" style="margin-top: 20px;">
                <h4>Dostępność dla ras (Wymagane)</h4>
                <p style="font-size:0.8em; color:#7a6e5d; margin-bottom:15px;">Zaznacz rasy, które mogą wybrać tę profesję:</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px;">
                    <?php foreach ($all_races as $r): ?>
                        <label class="btn-parchment" style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 0.9em;">
                            <input type="checkbox" name="races[]" value="<?= $r['ID_Race'] ?>" 
                                <?= (isset($_POST['races']) && in_array($r['ID_Race'], $_POST['races'])) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($r['Name']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="column">
            <div class="summary-card">
                <h4>Schemat rozwoju (Statystyki)</h4>
                <p style="font-size:0.8em; color:#7a6e5d; margin-bottom:15px;">Wpisz wartości rozwinięć. Zostaw 0 dla braku rozwoju.</p>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px;">
                    <?php foreach ($all_stats as $s): ?>
                        <div class="mini-stat-input" style="background:rgba(0,0,0,0.3); padding:10px; border:1px solid #3d352a;">
                            <label style="font-size:0.8em; color:var(--accent);"><?= htmlspecialchars($s['Name']) ?> (<?= $s['Short_Name'] ?>)</label>
                            <input type="number" name="stats[<?= $s['ID_Stat'] ?>]" 
                                   value="<?= isset($_POST['stats'][$s['ID_Stat']]) ? (int)$_POST['stats'][$s['ID_Stat']] : '0' ?>" 
                                   step="5" min="0" 
                                   style="width:100%; background:transparent; border:none; border-bottom:1px solid #5a4a3a; color:white; text-align:center; font-weight:bold;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="margin-top: 20px; text-align: right;">
                <button type="submit" name="submit_new_profession" class="btn-parchment" style="padding: 15px 40px; font-size: 1.1em;">
                    Zapisz Profesję w Księgach
                </button>
            </div>
        </div>
    </div>
</form>