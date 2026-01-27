<?php
// Logika usuwania profesji - zabezpieczona po stronie serwera
if (isset($_GET['delete_profession'])) {
    $professionId = (int)$_GET['delete_profession'];
    
    // 1. Sprawdzamy czy postacie używają tej profesji (warunek zablokowania usuwania)
    $check = $pdo->prepare("SELECT COUNT(*) FROM characters WHERE ID_Profession = ?");
    $check->execute([$professionId]);
    
    if ($check->fetchColumn() == 0) {
        try {
            $pdo->beginTransaction();

            // 2. Opcjonalnie: usuwamy powiązania z rasami (jeśli masz tabelę race_profession_sets)
            $stmt_races = $pdo->prepare("DELETE FROM race_profession_sets WHERE ID_Profession = ?");
            $stmt_races->execute([$professionId]);

            // 3. Na końcu usuwamy samą profesję
            $stmt_prof = $pdo->prepare("DELETE FROM professions WHERE ID_Profession = ?");
            $stmt_prof->execute([$professionId]);

            $pdo->commit();
            
            echo "<script>window.location.href='dashboard.php?tab=admin_dashboard&sub=professions&success=deleted';</script>";
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            echo "<p class='btn-burn'>Błąd podczas usuwania: " . $e->getMessage() . "</p>";
        }
    }
}

// Pobieranie listy profesji wraz z licznikiem postaci
$stmt_profs = $pdo->prepare("
    SELECT p.*, (SELECT COUNT(*) FROM characters c WHERE c.ID_Profession = p.ID_Profession) as char_count 
    FROM professions p
    ORDER BY p.Name ASC
");
$stmt_profs->execute();
$professions = $stmt_profs->fetchAll();
?>

<div class="mod-search-bar" style="justify-content: flex-end;">
    <a href="?tab=admin_dashboard&sub=add_profession" class="btn-parchment">Dodaj nową profesję</a>
</div>

<table class="mod-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nazwa Profesji</th>
            <th class="text-center">Liczba Postaci</th>
            <th class="text-center">Akcje</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($professions as $p): ?>
            <tr>
                <td><small>#<?= $p['ID_Profession'] ?></small></td>
                <td><strong><?= htmlspecialchars($p['Name']) ?></strong></td>
                <td class="text-center"><?= $p['char_count'] ?></td>
                <td class="text-center">
                    <a href="?tab=admin_dashboard&sub=profession_details&id=<?= $p['ID_Profession'] ?>" class="btn-parchment">Wyświetl</a>
                    
                    <?php if ($p['char_count'] == 0): ?>
                        <a href="?tab=admin_dashboard&sub=professions&delete_profession=<?= $p['ID_Profession'] ?>" 
                           class="btn-burn" 
                           onclick="return confirm('Czy na pewno chcesz na zawsze usunąć tę profesję?')">Usuń</a>
                    <?php else: ?>
                        <button class="btn-disabled" title="Nie można usunąć profesji, która jest używana przez graczy">Usuń</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<style>
    /* Spójne style dla zablokowanych przycisków */
    .btn-disabled {
        background: #3d352a;
        color: #7a6e5d;
        border: 1px solid #5a4a3a;
        padding: 5px 10px;
        cursor: not-allowed;
        text-transform: uppercase;
        font-size: 0.8em;
        opacity: 0.6;
    }
</style>