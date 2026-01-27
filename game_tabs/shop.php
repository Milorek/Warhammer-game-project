<?php
// --- LOGIKA PROCESORA ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_item_id'])) {
    $itemId = (int)$_POST['buy_item_id'];
    $charId = $_SESSION['active_char_id'];
    $goldItemId = 1;

    // 1. Sprawdź, czy gracz już posiada ten przedmiot
    $stmt_check_owned = $pdo->prepare("SELECT Amount FROM Items_in_EQ WHERE ID_Character = ? AND ID_Item = ?");
    $stmt_check_owned->execute([$charId, $itemId]);
    $alreadyOwned = $stmt_check_owned->fetch();

    if ($alreadyOwned) {
        $error = "Posiadasz już ten przedmiot w ekwipunku!";
    } else {
        // 2. Pobierz cenę
        $stmt = $pdo->prepare("
            SELECT iav.Value FROM item_atribute_values iav 
            JOIN Item_atributes ia ON iav.ID_Item_Atribute = ia.ID_Atribute 
            WHERE iav.ID_Item = ? AND ia.Name = 'Cena'
        ");
        $stmt->execute([$itemId]);
        $price = $stmt->fetchColumn();

        // 3. Sprawdź stan portfela
        $stmt_wallet = $pdo->prepare("SELECT Amount FROM Items_in_EQ WHERE ID_Character = ? AND ID_Item = ?");
        $stmt_wallet->execute([$charId, $goldItemId]);
        $currentGold = $stmt_wallet->fetchColumn() ?: 0;

        if ($price && $currentGold >= $price) {
            try {
                $pdo->beginTransaction();
                // Odejmij złoto
                $pdo->prepare("UPDATE Items_in_EQ SET Amount = Amount - ? WHERE ID_Character = ? AND ID_Item = ?")
                    ->execute([$price, $charId, $goldItemId]);
                // Dodaj przedmiot (tylko 1 sztuka)
                $pdo->prepare("INSERT INTO Items_in_EQ (ID_Character, ID_Item, Amount) VALUES (?, ?, 1)")
                    ->execute([$charId, $itemId]);
                
                $pdo->commit();
                header("Location: game.php?tab=shop&success=bought");
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Błąd transakcji: " . $e->getMessage();
            }
        } else {
            $error = "Brak funduszy!";
        }
    }
}

// --- LOGIKA WIDOKU ---
// Pobieramy listę ID przedmiotów, które gracz już posiada, aby zablokować przyciski
$stmt_owned_list = $pdo->prepare("SELECT ID_Item FROM Items_in_EQ WHERE ID_Character = ?");
$stmt_owned_list->execute([$_SESSION['active_char_id']]);
$ownedItemsIds = $stmt_owned_list->fetchAll(PDO::FETCH_COLUMN);

$current_type = (int)($_GET['type'] ?? 2);
$stmt_types = $pdo->query("SELECT * FROM Item_types WHERE ID_Item_Type IN (2, 3)");
$shop_types = $stmt_types->fetchAll();

$stmt_items = $pdo->prepare("
    SELECT i.ID_Item, i.Name, i.Description, iav.Value as Price
    FROM Items i
    JOIN item_atribute_values iav ON i.ID_Item = iav.ID_Item
    JOIN Item_atributes ia ON iav.ID_Item_Atribute = ia.ID_Atribute
    WHERE i.ID_Item_Type = ? AND ia.Name = 'Cena'
");
$stmt_items->execute([$current_type]);
$shopItems = $stmt_items->fetchAll();
?>

<div class="shop-container">
    <div class="mod-search-bar">
        <h2>Zbrojownia u Hansa</h2>
        <?php if(isset($error)): ?> 
            <p style="color: #ff4d4d; background: rgba(255,0,0,0.1); padding: 10px; border: 1px solid #800000; border-radius: 4px;">
                <?= $error ?>
            </p> 
        <?php endif; ?>
        
        <nav class="mod-submenu">
            <?php foreach ($shop_types as $type): ?>
                <a href="?tab=shop&type=<?= $type['ID_Item_Type'] ?>" 
                   class="<?= $current_type === (int)$type['ID_Item_Type'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($type['Name']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>

    <div class="mod-summary-grid">
        <?php foreach ($shopItems as $item): 
            $isOwned = in_array($item['ID_Item'], $ownedItemsIds); // Sprawdzamy posiadanie
        ?>
            <div class="summary-card" style="<?= $isOwned ? 'opacity: 0.7; border-color: #222;' : '' ?>">
                <h4><?= htmlspecialchars($item['Name']) ?></h4>
                <p><?= htmlspecialchars($item['Description']) ?></p>
                <div style="margin-top: 15px; border-top: 1px dashed #3d352a; padding-top: 10px;">
                    <span style="color: gold; font-weight: bold;"><?= $item['Price'] ?> ZK</span>
                    
                    <form method="POST" action="game.php?tab=shop&type=<?= $current_type ?>" style="display:inline; float:right;">
                        <input type="hidden" name="buy_item_id" value="<?= $item['ID_Item'] ?>">
                        
                        <?php if ($isOwned): ?>
                            <button type="button" class="btn-small" disabled style="border-color: #555; color: #555;">
                                Posiadasz
                            </button>
                        <?php else: ?>
                            <button type="submit" class="btn-small" <?= ($goldAmount < $item['Price']) ? 'disabled' : '' ?>>
                                Kupuję
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>