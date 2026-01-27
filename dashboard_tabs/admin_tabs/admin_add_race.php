<?php
// admin_tabs/admin_add_race.php

// 1. Pobieramy listę wszystkich dostępnych statystyk z bazy
$stmt_stats = $pdo->query("SELECT * FROM stats ORDER BY ID_Stat ASC");
$all_stats = $stmt_stats->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_new_race'])) {
    $name = trim($_POST['race_name']); // Usuwamy zbędne spacje
    $desc = $_POST['race_description'];
    $starting_stats = $_POST['stats']; // Tablica [ID_Stat => Wartość]

    // --- WALIDACJA: Sprawdzenie powtarzającej się nazwy ---
    $checkName = $pdo->prepare("SELECT COUNT(*) FROM races WHERE Name = ?");
    $checkName->execute([$name]);

    if ($checkName->fetchColumn() > 0) {
        $error = "Rasa o nazwie '<strong>" . htmlspecialchars($name) . "</strong>' już istnieje w świecie!";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Dodajemy rasę do tabeli 'races'
            $stmt = $pdo->prepare("INSERT INTO races (Name, Description) VALUES (?, ?)");
            $stmt->execute([$name, $desc]);
            $newRaceId = $pdo->lastInsertId();

            // 2. Dodajemy statystyki startowe do 'race_stat_sets'
            $stmt_rss = $pdo->prepare("INSERT INTO race_stat_sets (ID_Race, ID_Stat, Start_Value) VALUES (?, ?, ?)");
            foreach ($starting_stats as $id_stat => $val) {
                if ($val === '') $val = 0;
                $stmt_rss->execute([$newRaceId, $id_stat, (int)$val]);
            }

            $pdo->commit();
            echo "<script>window.location.href='dashboard.php?tab=admin_dashboard&sub=races&success=added';</script>";
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = "Błąd: " . $e->getMessage();
        }
    }
}
?>

<section class="mod-panel">
    <div class="mod-search-bar">
        <a href="?tab=admin_dashboard&sub=races" class="btn-parchment">← Powrót</a>
        <h2 style="display:inline; margin-left:20px;">Tworzenie Nowej Rasy</h2>
    </div>

    <?php if(isset($error)): ?>
        <div class="btn-burn" style="padding:15px; margin-bottom:20px; border: 1px solid #ff4444;">
            ⚠️ <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="admin-form-parchment">
        <div class="summary-card" style="margin-bottom:20px;">
            <h4>Dane podstawowe</h4>
            <div style="margin-top:15px;">
                <label>Nazwa rasy:</label><br>
                <input type="text" name="race_name" required 
                       value="<?= isset($_POST['race_name']) ? htmlspecialchars($_POST['race_name']) : '' ?>" 
                       style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white; margin-bottom:15px;">
                
                <label>Opis fabularny:</label><br>
                <textarea name="race_description" required rows="5" 
                          style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;"><?= isset($_POST['race_description']) ? htmlspecialchars($_POST['race_description']) : '' ?></textarea>
            </div>
        </div>

        <div class="summary-card">
            <h4>Statystyki startowe rasy</h4>
            <p style="font-size:0.8em; color:#7a6e5d; margin-bottom:15px;">Wpisz wartości bazowe, które postać otrzyma na start.</p>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px;">
                <?php foreach ($all_stats as $s): ?>
                    <div class="mini-stat-input" style="background:rgba(0,0,0,0.3); padding:10px; border:1px solid #3d352a;">
                        <label style="font-size:0.8em; color:var(--accent);"><?= htmlspecialchars($s['Name']) ?> (<?= $s['Short_Name'] ?>)</label>
                        <input type="number" name="stats[<?= $s['ID_Stat'] ?>]" 
                               value="<?= isset($_POST['stats'][$s['ID_Stat']]) ? (int)$_POST['stats'][$s['ID_Stat']] : '0' ?>" 
                               style="width:100%; background:transparent; border:none; border-bottom:1px solid #5a4a3a; color:white; text-align:center;">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="margin-top:20px; text-align:right;">
            <button type="submit" name="submit_new_race" class="btn-battle-join">Wykuj nową rasę w świecie</button>
        </div>
    </form>
</section>