<?php
// admin_tabs/admin_edit_item.php
$itemId = (int)($_GET['id'] ?? 0);

if (!$itemId) {
    echo "<p class='status-locked'>Nie wybrano przedmiotu do edycji.</p>";
    return;
}

// 1. Pobieranie podstawowych danych o przedmiocie
$stmt = $pdo->prepare("SELECT * FROM items WHERE ID_Item = ?");
$stmt->execute([$itemId]);
$item = $stmt->fetch();

if (!$item) {
    echo "<p class='status-locked'>Przedmiot nie istnieje.</p>";
    return;
}

// 2. Pobieranie typów i wszystkich atrybutów
$item_types = $pdo->query("SELECT * FROM Item_types ORDER BY Name ASC")->fetchAll();
$all_attributes = $pdo->query("SELECT * FROM Item_Atributes ORDER BY Name ASC")->fetchAll();

// 3. Pobieranie aktualnych wartości atrybutów tego przedmiotu
$stmt_current_attrs = $pdo->prepare("SELECT ID_Item_Atribute, Value FROM Item_atribute_values WHERE ID_Item = ?");
$stmt_current_attrs->execute([$itemId]);
$current_values = $stmt_current_attrs->fetchAll(PDO::FETCH_KEY_PAIR);

// 4. Pobieranie mapowania Typ -> Atrybuty (dla JavaScriptu)
$stmt_rel = $pdo->query("SELECT ID_Item_Type, ID_Atribute FROM item_type_atributes");
$type_mapping = [];
foreach ($stmt_rel->fetchAll() as $rel) {
    $type_mapping[$rel['ID_Item_Type']][] = (int)$rel['ID_Atribute'];
}

// 5. Logika zapisu zmian
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_edit_item'])) {
    $name = trim($_POST['item_name']);
    $desc = $_POST['item_description'];
    $typeId = (int)$_POST['id_item_type'];
    $attributes = $_POST['attr'] ?? [];

    try {
        $pdo->beginTransaction();

        // DODATKOWA WALIDACJA: Pobierz listę dozwolonych atrybutów dla NOWEGO typu z bazy
        $stmt_allowed = $pdo->prepare("SELECT ID_Atribute FROM item_type_atributes WHERE ID_Item_Type = ?");
        $stmt_allowed->execute([$typeId]);
        $allowedAttrIds = $stmt_allowed->fetchAll(PDO::FETCH_COLUMN);

        // A. Aktualizacja danych podstawowych przedmiotu
        $stmt_upd = $pdo->prepare("UPDATE items SET Name = ?, Description = ?, ID_Item_Type = ? WHERE ID_Item = ?");
        $stmt_upd->execute([$name, $desc, $typeId, $itemId]);

        // B. Aktualizacja atrybutów
        // Usuwamy WSZYSTKIE stare wartości dla tego przedmiotu
        $pdo->prepare("DELETE FROM Item_atribute_values WHERE ID_Item = ?")->execute([$itemId]);
        
        $stmt_attr = $pdo->prepare("INSERT INTO Item_atribute_values (ID_Item, ID_Item_Atribute, Value) VALUES (?, ?, ?)");
        
        foreach ($attributes as $attrId => $value) {
            // Zapisujemy tylko jeśli:
            // 1. Wartość nie jest pusta
            // 2. ID atrybutu znajduje się na liście dozwolonych dla aktualnie wybranego typu przedmiotu
            if ($value !== '' && $value !== null && in_array($attrId, $allowedAttrIds)) {
                $stmt_attr->execute([$itemId, (int)$attrId, $value]);
            }
        }

        $pdo->commit();
        echo "<script>window.location.href='dashboard.php?tab=admin_dashboard&sub=item_details&id=$itemId&success=item_updated';</script>";
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $error = "Błąd zapisu: " . $e->getMessage();
    }
}
?>

<div class="mod-search-bar">
    <a href="?tab=admin_dashboard&sub=item_details&id=<?= $itemId ?>" class="btn-parchment">« Anuluj edycję</a>
    <h3 style="margin: 0; color: var(--accent);">Edytuj przedmiot: <?= htmlspecialchars($item['Name']) ?></h3>
</div>

<?php if(isset($error)): ?>
    <div class="btn-burn" style="padding:15px; margin-top:10px;">⚠️ <?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <div class="details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
        <div class="column">
            <div class="summary-card">
                <h4>Dane podstawowe</h4>
                <label>Nazwa przedmiotu:</label>
                <input type="text" name="item_name" required value="<?= htmlspecialchars($item['Name']) ?>" 
                       style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white; margin-bottom: 15px;">
                
                <label>Typ przedmiotu:</label>
                <select name="id_item_type" id="typeSelect" required style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white; margin-bottom: 15px;">
                    <?php foreach ($item_types as $t): ?>
                        <option value="<?= $t['ID_Item_Type'] ?>" <?= $item['ID_Item_Type'] == $t['ID_Item_Type'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t['Name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Opis:</label>
                <textarea name="item_description" required rows="6" style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;"><?= htmlspecialchars($item['Description']) ?></textarea>
            </div>
        </div>

        <div class="column">
            <div class="summary-card">
                <h4>Atrybuty i Parametry</h4>
                <p id="attr-hint" style="font-size:0.8em; color:#7a6e5d; margin-bottom:15px;">Dostępne atrybuty zależą od typu przedmiotu.</p>
                <div id="attributes-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <?php foreach ($all_attributes as $attr): ?>
                        <div class="attr-row" data-attr-id="<?= $attr['ID_Atribute'] ?>" style="display: none; background:rgba(0,0,0,0.2); padding:10px; border-left: 2px solid var(--accent);">
                            <label style="font-size:0.85em; display:block; margin-bottom:5px; color:var(--accent);"><?= htmlspecialchars($attr['Name']) ?></label>
                            <input type="text" name="attr[<?= $attr['ID_Atribute'] ?>]" 
                                   value="<?= htmlspecialchars($current_values[$attr['ID_Atribute']] ?? '') ?>"
                                   style="width:100%; background:transparent; border:none; border-bottom:1px solid #3d352a; color:white;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div style="margin-top: 25px; text-align: right;">
                <button type="submit" name="submit_edit_item" class="btn-parchment" style="padding: 15px 40px;">Zapisz zmiany</button>
            </div>
        </div>
    </div>
</form>

<script>
const typeSelect = document.getElementById('typeSelect');
const attrRows = document.querySelectorAll('.attr-row');
const typeMapping = <?= json_encode($type_mapping) ?>;

function updateAttrs() {
    const typeId = typeSelect.value;
    attrRows.forEach(row => {
        const rowAttrId = parseInt(row.getAttribute('data-attr-id'));
        if (typeMapping[typeId] && typeMapping[typeId].includes(rowAttrId)) {
            row.style.display = 'block';
        } else {
            row.style.display = 'none';
            // DODATKOWO: Czyścimy wartość inputa przy ukrywaniu, aby nie została wysłana niepoprawnie
            const input = row.querySelector('input');
            if(input) input.value = '';
        }
    });
}

typeSelect.addEventListener('change', updateAttrs);
window.onload = updateAttrs;
</script>