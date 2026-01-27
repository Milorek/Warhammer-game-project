<?php
// Logika usuwania - bez zmian, zabezpieczona po stronie serwera
if (isset($_GET['delete_race'])) {
    $raceId = (int)$_GET['delete_race'];
    
    // 1. Sprawdzamy czy postacie używają tej rasy (warunek zablokowania przycisku)
    $check = $pdo->prepare("SELECT COUNT(*) FROM characters WHERE ID_Race = ?");
    $check->execute([$raceId]);
    
    if ($check->fetchColumn() == 0) {
        try {
            $pdo->beginTransaction();

            // 2. Najpierw usuwamy statystyki powiązane z tą rasą
            $stmt_stats = $pdo->prepare("DELETE FROM race_stat_sets WHERE ID_Race = ?");
            $stmt_stats->execute([$raceId]);

            // 3. Opcjonalnie: usuwamy powiązania z profesjami (jeśli masz tabelę race_profession_sets)
            $stmt_profs = $pdo->prepare("DELETE FROM race_profession_sets WHERE ID_Race = ?");
            $stmt_profs->execute([$raceId]);

            // 4. Na końcu usuwamy samą rasę
            $stmt_race = $pdo->prepare("DELETE FROM races WHERE ID_Race = ?");
            $stmt_race->execute([$raceId]);

            $pdo->commit();
            
            echo "<script>window.location.href='dashboard.php?tab=admin_dashboard&sub=races&success=deleted';</script>";
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            echo "<p class='btn-burn'>Błąd podczas usuwania: " . $e->getMessage() . "</p>";
        }
    }
}

$stmt_races = $pdo->prepare("
    SELECT r.*, (SELECT COUNT(*) FROM characters c WHERE c.ID_Race = r.ID_Race) as char_count 
    FROM races r
");
$stmt_races->execute();
$races = $stmt_races->fetchAll();
?>

<div class="mod-search-bar" style="justify-content: flex-end;">
    <a href="?tab=admin_dashboard&sub=add_race" class="btn-parchment">Dodaj nową rasę</a>
</div>

<table class="mod-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nazwa Rasy</th>
            <th class="text-center">Liczba Postaci</th>
            <th class="text-center">Akcje</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($races as $r): ?>
            <tr>
                <td><small>#<?= $r['ID_Race'] ?></small></td>
                <td><strong><?= htmlspecialchars($r['Name']) ?></strong></td>
                <td class="text-center"><?= $r['char_count'] ?></td>
                <td class="text-center">
                    <a href="?tab=admin_dashboard&sub=race_details&id=<?= $r['ID_Race'] ?>" class="btn-parchment">Wyświetl</a>
                    
                    <?php if ($r['char_count'] == 0): ?>
                        <a href="?tab=admin_dashboard&sub=races&delete_race=<?= $r['ID_Race'] ?>" 
                           class="btn-burn" 
                           onclick="return confirm('Czy na pewno chcesz na zawsze usunąć tę rasę ze świata?')">Usuń</a>
                    <?php else: ?>
                        <button class="btn-disabled" title="Nie można usunąć rasy, która jest używana przez graczy">Usuń</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<style>
    /* Dodatkowe style dla przycisków w tabeli */
    .btn-disabled {
        background: #3d352a; /* Ciemniejszy, "zgaszony" kolor */
        color: #7a6e5d;
        border: 1px solid #5a4a3a;
        padding: 5px 10px;
        cursor: not-allowed;
        text-transform: uppercase;
        font-size: 0.8em;
        opacity: 0.6;
    }
</style>