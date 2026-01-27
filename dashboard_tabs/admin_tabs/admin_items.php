<?php
// admin_tabs/admin_items.php

// 1. Logika usuwania przedmiotu
if (isset($_GET['delete_item'])) {
    $itemId = (int)$_GET['delete_item'];
    
    // Sprawdzamy użycie w ekwipunkach (Items_in_EQ)
    $check = $pdo->prepare("SELECT COUNT(*) FROM Items_in_EQ WHERE ID_Item = ?");
    $check->execute([$itemId]);
    
    if ($check->fetchColumn() == 0) {
        try {
            $pdo->beginTransaction();

            // Usuwamy powiązane atrybuty przedmiotu (Item_atribute_values)
            $stmt_attr = $pdo->prepare("DELETE FROM Item_atribute_values WHERE ID_Item = ?");
            $stmt_attr->execute([$itemId]);

            // Usuwamy sam przedmiot
            $stmt_item = $pdo->prepare("DELETE FROM items WHERE ID_Item = ?");
            $stmt_item->execute([$itemId]);

            $pdo->commit();
            echo "<script>window.location.href='dashboard.php?tab=admin_dashboard&sub=items&success=deleted';</script>";
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            echo "<p class='btn-burn'>Błąd podczas usuwania: " . $e->getMessage() . "</p>";
        }
    }
}

// 2. Pobieranie listy przedmiotów z dołączonymi nazwami typów i licznikiem użycia
// Łączymy: items + item_types oraz podzapytanie do Items_in_EQ
$query = "
    SELECT 
        i.ID_Item, 
        i.Name, 
        i.Description, 
        it.Name as TypeName,
        (SELECT COUNT(*) FROM Items_in_EQ eq WHERE eq.ID_Item = i.ID_Item) as in_use
    FROM items i
    LEFT JOIN Item_types it ON i.ID_Item_Type = it.ID_Item_Type
    ORDER BY i.Name ASC
";
$items = $pdo->query($query)->fetchAll();
?>

<div class="mod-search-bar" style="justify-content: flex-end;">
    <a href="?tab=admin_dashboard&sub=add_item" class="btn-parchment">Dodaj nowy przedmiot</a>
</div>

<table class="mod-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nazwa</th>
            <th>Typ</th>
            <th>Opis</th>
            <th class="text-center">W użyciu (Postacie)</th>
            <th class="text-center">Akcje</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $i): ?>
            <tr>
                <td><small>#<?= $i['ID_Item'] ?></small></td>
                <td><strong><?= htmlspecialchars($i['Name']) ?></strong></td>
                <td><span class="badge"><?= htmlspecialchars($i['TypeName'] ?? 'Brak typu') ?></span></td>
                <td><small><?= mb_strimwidth(htmlspecialchars($i['Description']), 0, 50, "...") ?></small></td>
                <td class="text-center"><?= $i['in_use'] ?></td>
                <td class="text-center">
                    <div style="display: flex; gap: 5px; justify-content: center;">
                        <a href="?tab=admin_dashboard&sub=item_details&id=<?= $i['ID_Item'] ?>" class="btn-parchment">Szczegóły</a>
                        
                        <?php if ($i['in_use'] == 0): ?>
                            <a href="?tab=admin_dashboard&sub=items&delete_item=<?= $i['ID_Item'] ?>" 
                               class="btn-burn" 
                               onclick="return confirm('Czy na pewno chcesz usunąć przedmiot: <?= htmlspecialchars($i['Name']) ?>?')">Usuń</a>
                        <?php else: ?>
                            <button class="btn-disabled" title="Przedmiot znajduje się w ekwipunku graczy">Usuń</button>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<style>
    .badge {
        background: rgba(186, 164, 122, 0.2);
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.85em;
        border: 1px solid var(--accent);
    }
</style>