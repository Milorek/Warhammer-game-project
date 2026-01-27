<?php
// admin_tabs/admin_item_details.php
$itemId = (int)($_GET['id'] ?? 0);

if (!$itemId) {
    echo "<p class='status-locked'>Nie wybrano przedmiotu.</p>";
    return;
}

// 1. Pobieranie podstawowych danych o przedmiocie i jego typie
$stmt = $pdo->prepare("
    SELECT i.*, it.Name as TypeName 
    FROM items i
    LEFT JOIN Item_types it ON i.ID_Item_Type = it.ID_Item_Type
    WHERE i.ID_Item = ?
");
$stmt->execute([$itemId]);
$item = $stmt->fetch();

if (!$item) {
    echo "<p class='status-locked'>Przedmiot nie istnieje.</p>";
    return;
}

// 2. Pobieranie atrybutów przedmiotu (Cena, Waga, itp.)
$stmt_attrs = $pdo->prepare("
    SELECT ia.Name, iav.Value 
    FROM Item_atribute_values iav
    JOIN Item_Atributes ia ON iav.ID_Item_Atribute = ia.ID_Atribute
    WHERE iav.ID_Item = ?
");
$stmt_attrs->execute([$itemId]);
$attributes = $stmt_attrs->fetchAll();

// 3. Pobieranie liczby posiadaczy (statystyka)
$stmt_usage = $pdo->prepare("SELECT COUNT(DISTINCT ID_Character) FROM Items_in_EQ WHERE ID_Item = ?");
$stmt_usage->execute([$itemId]);
$usageCount = $stmt_usage->fetchColumn();
?>

<div class="mod-search-bar">
    <a href="?tab=admin_dashboard&sub=items" class="btn-parchment">« Powrót do listy</a>
    <a href="?tab=admin_dashboard&sub=edit_item&id=<?= $item['ID_Item'] ?>" class="btn-parchment" style="margin-left: auto;">Edytuj Przedmiot</a>
    <h3 style="margin: 0; color: var(--accent);">Szczegóły przedmiotu: <?= htmlspecialchars($item['Name']) ?></h3>
</div>

<div class="details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
    
    <div class="column">
        <div class="summary-card" style="margin-bottom: 20px;">
            <h4>Informacje ogólne</h4>
            <div style="background: rgba(0,0,0,0.2); padding: 15px; border-radius: 5px; border-left: 3px solid var(--accent);">
                <p><strong>Nazwa:</strong> <?= htmlspecialchars($item['Name']) ?></p>
                <p><strong>Typ:</strong> <span class="badge"><?= htmlspecialchars($item['TypeName'] ?? 'Brak typu') ?></span></p>
                <p><strong>W świecie:</strong> Posiadany przez <?= $usageCount ?> postaci</p>
                <p style="margin-top: 10px;"><strong>Opis:</strong></p>
                <p style="font-style: italic; color: #ccc;">
                    <?= nl2br(htmlspecialchars($item['Description'] ?? 'Brak opisu przedmiotu.')) ?>
                </p>
            </div>
        </div>
    </div>

    <div class="column">
        <div class="summary-card">
            <h4 style="border-bottom: 1px solid var(--accent); padding-bottom: 10px;">Parametry i Atrybuty</h4>
            <div style="margin-top: 15px;">
                <table class="mod-table">
                    <thead>
                        <tr>
                            <th style="text-align: left;">Atrybut</th>
                            <th>Wartość</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($attributes)): ?>
                            <tr><td colspan="2" class="text-center">Brak zdefiniowanych parametrów.</td></tr>
                        <?php else: ?>
                            <?php foreach ($attributes as $attr): ?>
                            <tr>
                                <td style="text-align: left;"><strong><?= htmlspecialchars($attr['Name']) ?></strong></td>
                                <td class="text-center"><?= htmlspecialchars($attr['Value']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .badge {
        background: rgba(186, 164, 122, 0.2);
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.85em;
        border: 1px solid var(--accent);
    }
</style>