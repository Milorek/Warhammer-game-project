<?php
// admin_tabs/admin_add_item.php

// 1. Pobieramy dostępne typy przedmiotów
$stmt_types = $pdo->query("SELECT * FROM Item_types ORDER BY Name ASC");
$item_types = $stmt_types->fetchAll();

// 2. Pobieramy listę wszystkich atrybutów
$stmt_attr_list = $pdo->query("SELECT * FROM Item_Atributes ORDER BY Name ASC");
$all_attributes = $stmt_attr_list->fetchAll();

// 3. POBIERANIE POWIĄZAŃ Z BAZY (Zamiast sztywnego mapowania)
// Pobieramy relacje z tabeli item_type_atributes
$stmt_rel = $pdo->query("SELECT ID_Item_Type, ID_Atribute FROM item_type_atributes");
$relations = $stmt_rel->fetchAll();

// Grupowanie atrybutów po ID typu przedmiotu dla JavaScriptu
$type_mapping = [];
foreach ($relations as $rel) {
    $type_mapping[$rel['ID_Item_Type']][] = (int)$rel['ID_Atribute'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_new_item'])) {
    $name = trim($_POST['item_name']);
    $desc = $_POST['item_description'];
    $typeId = (int)$_POST['id_item_type'];
    $attributes = $_POST['attr'] ?? [];

    $check = $pdo->prepare("SELECT COUNT(*) FROM items WHERE Name = ?");
    $check->execute([$name]);

    if ($check->fetchColumn() > 0) {
        $error = "Przedmiot o nazwie '<strong>" . htmlspecialchars($name) . "</strong>' już istnieje!";
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO items (Name, Description, ID_Item_Type) VALUES (?, ?, ?)");
            $stmt->execute([$name, $desc, $typeId]);
            $newItemId = $pdo->lastInsertId();

            $stmt_attr = $pdo->prepare("INSERT INTO Item_atribute_values (ID_Item, ID_Item_Atribute, Value) VALUES (?, ?, ?)");
            foreach ($attributes as $attrId => $value) {
                if ($value !== '' && $value !== null) {
                    $stmt_attr->execute([$newItemId, (int)$attrId, $value]);
                }
            }

            $pdo->commit();
            echo "<script>window.location.href='dashboard.php?tab=admin_dashboard&sub=items&success=added';</script>";
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = "Błąd bazy danych: " . $e->getMessage();
        }
    }
}
?>

<div class="mod-search-bar">
    <a href="?tab=admin_dashboard&sub=items" class="btn-parchment">« Powrót do listy</a>
    <h3 style="margin: 0; color: var(--accent);">Wykuj Nowy Przedmiot</h3>
</div>

<?php if(isset($error)): ?>
    <div class="btn-burn" style="padding:15px; margin-top:10px;">⚠️ <?= $error ?></div>
<?php endif; ?>

<form method="POST" id="itemForm">
    <div class="details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
        
        <div class="column">
            <div class="summary-card">
                <h4>Informacje podstawowe</h4>
                <div style="margin-bottom: 15px;">
                    <label>Nazwa przedmiotu:</label>
                    <input type="text" name="item_name" required style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label>Typ przedmiotu:</label>
                    <select name="id_item_type" id="typeSelect" required style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;">
                        <option value="">-- Wybierz typ --</option>
                        <?php foreach ($item_types as $t): ?>
                            <option value="<?= $t['ID_Item_Type'] ?>">
                                <?= htmlspecialchars($t['Name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Opis przedmiotu:</label>
                    <textarea name="item_description" required rows="6" style="width:100%; padding:8px; background:#1a1612; border:1px solid var(--accent); color:white;"></textarea>
                </div>
            </div>
        </div>

        <div class="column">
            <div class="summary-card">
                <h4>Atrybuty i Parametry</h4>
                <p id="attr-hint" style="font-size:0.8em; color:#7a6e5d; margin-bottom:15px;">Najpierw wybierz typ przedmiotu.</p>
                
                <div id="attributes-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <?php foreach ($all_attributes as $attr): ?>
                        <div class="attr-row" 
                             data-attr-id="<?= $attr['ID_Atribute'] ?>" 
                             style="display: none; background:rgba(0,0,0,0.2); padding:10px; border-left: 2px solid var(--accent);">
                            
                            <label style="font-size:0.85em; display:block; margin-bottom:5px; color:var(--accent);">
                                <?= htmlspecialchars($attr['Name']) ?>
                            </label>
                            <input type="text" name="attr[<?= $attr['ID_Atribute'] ?>]" 
                                   placeholder="Wartość..."
                                   style="width:100%; background:transparent; border:none; border-bottom:1px solid #3d352a; color:white;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="margin-top: 25px; text-align: right;">
                <button type="submit" name="submit_new_item" class="btn-parchment" style="padding: 15px 40px; font-size: 1.1em;">
                    Zapisz w Zbrojowni
                </button>
            </div>
        </div>
    </div>
</form>

<script>
/**
 * Logika dynamicznego wyświetlania atrybutów na podstawie ID typu
 */
const typeSelect = document.getElementById('typeSelect');
const attrRows = document.querySelectorAll('.attr-row');
const hint = document.getElementById('attr-hint');

// Mapowanie przekazane z PHP: { ID_Typu: [ID_Atrybutu, ID_Atrybutu, ... ] }
const typeMapping = <?= json_encode($type_mapping) ?>;

typeSelect.addEventListener('change', function() {
    const typeId = this.value;
    
    // Resetuj widoczność wszystkich atrybutów
    attrRows.forEach(row => {
        row.style.display = 'none';
        row.querySelector('input').value = '';
    });

    if (!typeId || !typeMapping[typeId]) {
        hint.textContent = "Ten typ nie ma zdefiniowanych atrybutów.";
        return;
    }

    hint.textContent = "Uzupełnij atrybuty dla wybranego typu:";
    const allowedAttrIds = typeMapping[typeId];

    attrRows.forEach(row => {
        const rowAttrId = parseInt(row.getAttribute('data-attr-id'));
        if (allowedAttrIds.includes(rowAttrId)) {
            row.style.display = 'block';
        }
    });
});
</script>