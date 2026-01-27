<?php
$raceId = $activeChar['ID_Race'];
$profId = $activeChar['ID_Profession'];

$charId = $activeChar['ID_Character'];

// Obsługa zakładania/zdejmowania przedmiotu
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_equip'])) {
    $eqItemId = (int)$_POST['eq_item_id'];
    $newState = (int)$_POST['new_state'];
    $charId = $activeChar['ID_Character'];

    if ($newState === 1) {
        // 1. Pobierz typ przedmiotu, który gracz chce założyć
        $stmt_type = $pdo->prepare("SELECT ID_Item_Type FROM Items WHERE ID_Item = ?");
        $stmt_type->execute([$eqItemId]);
        $itemTypeId = $stmt_type->fetchColumn();

        // 2. Zdejmij wszystkie inne przedmioty tego samego typu, które postać ma aktualnie założone
        $stmt_unequip = $pdo->prepare("
            UPDATE Items_in_EQ eq
            JOIN Items i ON eq.ID_Item = i.ID_Item
            SET eq.Is_Equiped = 0
            WHERE eq.ID_Character = ? AND i.ID_Item_Type = ?
        ");
        $stmt_unequip->execute([$charId, $itemTypeId]);
    }

    // 3. Załóż (lub zdejmij) wybrany przedmiot
    $stmt_toggle = $pdo->prepare("UPDATE Items_in_EQ SET Is_Equiped = ? WHERE ID_Character = ? AND ID_Item = ?");
    $stmt_toggle->execute([$newState, $charId, $eqItemId]);

    header("Location: game.php?tab=character&success=inv_updated");
    exit;
}

// Pobieranie przedmiotów gracza (wykluczając złoto o ID 1)
$stmt_inv = $pdo->prepare("
    SELECT i.ID_Item, i.Name, i.Description, it.Name as TypeName, eq.Amount, eq.Is_Equiped
    FROM Items_in_EQ eq
    JOIN Items i ON eq.ID_Item = i.ID_Item
    JOIN Item_types it ON i.ID_Item_Type = it.ID_ITEM_TYPE
    WHERE eq.ID_Character = ? AND i.ID_Item != 1
");
$stmt_inv->execute([$charId]);
$inventory = $stmt_inv->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['advance_stat'])) {
    $statId = (int)$_POST['stat_id'];
    $charId = $activeChar['ID_Character'];

    // Pobieramy dane o statystyce, schemacie i PD
    // UWAGA: Używam Twojej nazwy tabeli 'profesion_stat_sets' (z błędem literowym, tak jak masz w bazie)
    $stmt = $pdo->prepare("
        SELECT 
            css.Current_Value, 
            css.Advancements_Bought,
            adv.Progress_Value as MaxAdvance,
            c.Exp,
            s.Short_Name
        FROM character_stat_sets css
        JOIN characters c ON css.ID_Character = c.ID_Character
        JOIN profesion_stat_sets adv ON c.ID_Profession = adv.ID_Profession AND adv.ID_Stat = css.ID_Stat
        JOIN stats s ON css.ID_Stat = s.ID_Stat
        WHERE css.ID_Character = ? AND css.ID_Stat = ?
    ");
    $stmt->execute([$charId, $statId]);
    $data = $stmt->fetch();

    if ($data && $data['Exp'] >= 100) {
    // Określamy o ile podnosimy statystykę
    $increment = (in_array($data['Short_Name'], ['S', 'Wt', 'Żyw', 'A', 'Szyb'])) ? 1 : 5;
    
    // ZMIANA: Sprawdzamy bezpośrednio, czy to co już kupiliśmy jest mniejsze niż limit w schemacie
    if ($data['Advancements_Bought'] < $data['MaxAdvance']) {
        $pdo->beginTransaction();
        
        // Zabierz 100 PD
        $pdo->prepare("UPDATE characters SET Exp = Exp - 100 WHERE ID_Character = ?")->execute([$charId]);
        
        // ZMIANA: Zwiększamy Advancements_Bought o wartość $increment (np. o 5)
        $pdo->prepare("
            UPDATE character_stat_sets 
            SET Current_Value = Current_Value + ?, 
                Advancements_Bought = Advancements_Bought + ? 
            WHERE ID_Character = ? AND ID_Stat = ?
        ")->execute([$increment, $increment, $charId, $statId]);
        
        $pdo->commit();
        header("Location: game.php?tab=character&success=1");
        exit;
    }
}
}
// Pobieranie opisów rasy i profesji
$stmt_lore = $pdo->prepare("
    SELECT r.Description AS RaceDesc, p.Description AS ProfDesc 
    FROM races r, professions p 
    WHERE r.ID_Race = ? AND p.ID_Profession = ?
");
$stmt_lore->execute([$raceId, $profId]);
$lore = $stmt_lore->fetch(PDO::FETCH_ASSOC);

// POPRAWIONE: Pobieranie schematu rozwoju z Twojej tabeli profession_stat_set
$stmt_adv = $pdo->prepare("
    SELECT ID_Stat, Progress_Value 
    FROM profesion_stat_sets 
    WHERE ID_Profession = ?
");
$stmt_adv->execute([$profId]);
$advancements = $stmt_adv->fetchAll(PDO::FETCH_KEY_PAIR);

// Statystyki bazowe rasy
$stmt_race_stats = $pdo->prepare("
    SELECT s.Short_Name, rss.Start_Value 
    FROM race_stat_sets rss
    JOIN stats s ON rss.ID_Stat = s.ID_Stat
    WHERE rss.ID_Race = ?
");
$stmt_race_stats->execute([$raceId]);
$raceBaseStats = $stmt_race_stats->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<div class="character-sheet-container">
    <div class="sheet-header">
        <h2>Karta Postaci: <?= htmlspecialchars($activeChar['Name']) ?></h2>
        
        <div class="lore-accordions">
            <details class="lore-details">
                <summary>Pochodzenie: <?= htmlspecialchars($activeChar['RaceName']) ?></summary>
                <div class="lore-content"><?= nl2br(htmlspecialchars($lore['RaceDesc'] ?? 'Brak opisu rasy.')) ?></div>
            </details>
            <details class="lore-details">
                <summary>Kariera: <?= htmlspecialchars($activeChar['ProfName']) ?></summary>
                <div class="lore-content"><?= nl2br(htmlspecialchars($lore['ProfDesc'] ?? 'Brak opisu profesji.')) ?></div>
            </details>
        </div>
    </div>

    <div class="stats-section-table">
        <h3>Profil Cech</h3>
        <table class="warhammer-table">
            <thead>
                <tr>
                    <th>Cecha</th>
                    <th>Bazowa (Rasa)</th>
                    <th>Schemat Rozwoju</th>
                    <th> Rozwój </th>
                    <th>Aktualna</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($characterStats as $stat): 
                    $sId = $stat['ID_Stat'];
                    $shortName = $stat['Short_Name'];
                    $step = (in_array($shortName, ['S', 'Wt', 'Żyw', 'A', 'Szyb'])) ? 1 : 5;
                    
                    $maxFromSchema = $advancements[$sId] ?? 0;
                    
                    // ZMIANA: Pobieramy wartość bezpośrednio z bazy, bo teraz tam jest np. "5" zamiast "1"
                    $alreadyBought = $stat['Advancements_Bought'] ?? 0; 
                    
                    $canAfford = ($activeChar['Exp'] >= 100);
                    $hasRoomInSchema = ($alreadyBought < $maxFromSchema);
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($shortName) ?></strong></td>
                    <td><?= $raceBaseStats[$shortName] ?? '-' ?></td>
                    <td>+<?= $maxFromSchema ?> (kupiono: <?= $alreadyBought ?>)</td>
                    <td>
                        <?php if ($maxFromSchema > 0): ?>
                            <form method="POST" style="margin:0;">
                                <input type="hidden" name="stat_id" value="<?= $sId ?>">
                                <button type="submit" name="advance_stat" class="btn-advance" 
                                <?= (!$canAfford || !$hasRoomInSchema) ? 'disabled' : '' ?>
                                title="<?= !$hasRoomInSchema ? 'Osiągnięto limit profesji' : 'Koszt: 100 PD' ?>">
                                +<?= $step ?>
                            </button>
                        </form>
                        <?php else: ?>
                            <span style="opacity:0.3">-</span>
                            <?php endif; ?>
                        </td>
                    <td><?= htmlspecialchars($stat['Current_Value']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="inventory-section">
    <h3>Twój Ekwipunek</h3>
    <div class="inventory-grid">
        <?php if (empty($inventory)): ?>
            <p style="grid-column: 1/-1; text-align: center; opacity: 0.5;">Twoje torby są obecnie puste.</p>
        <?php else: ?>
            <?php foreach ($inventory as $item): ?>
                <div class="inv-card <?= $item['Is_Equiped'] ? 'equipped' : '' ?>">
                    <div class="inv-header">
                        <span class="type-tag"><?= htmlspecialchars($item['TypeName']) ?></span>
                        <span class="amount-tag">x<?= $item['Amount'] ?></span>
                    </div>
                    <h4><?= htmlspecialchars($item['Name']) ?></h4>
                    <p class="inv-desc"><?= htmlspecialchars($item['Description']) ?></p>
                    
                    <form method="POST" style="margin-top: 10px;">
                        <input type="hidden" name="eq_item_id" value="<?= $item['ID_Item'] ?>">
                        <input type="hidden" name="toggle_equip" value="1">
                        <input type="hidden" name="new_state" value="<?= $item['Is_Equiped'] ? 0 : 1 ?>">
                        
                        <button type="submit" class="btn-inv <?= $item['Is_Equiped'] ? 'btn-unequip' : 'btn-equip' ?>">
                            <?= $item['Is_Equiped'] ? 'Zdejmij' : 'Załóż' ?>
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<style>
    /* Lore Accordions */
    .lore-accordions { margin-bottom: 30px; }
    .lore-details {
        background: #2a241e;
        border: 1px solid var(--accent);
        margin-bottom: 5px;
        color: #d1c7b7;
    }
    .lore-details summary {
        padding: 10px 15px;
        cursor: pointer;
        font-weight: bold;
        text-transform: uppercase;
        color: var(--accent);
        list-style: none;
    }
    .lore-details summary::-webkit-details-marker { display: none; }
    .lore-details[open] summary { border-bottom: 1px dashed var(--accent); }
    .lore-content { padding: 15px; font-style: italic; font-size: 0.9em; line-height: 1.6; }

    /* Tabela Statystyk */
    .warhammer-table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(0,0,0,0.4);
    }
    .warhammer-table th, .warhammer-table td {
        padding: 12px;
        border: 1px solid #3d352a;
        text-align: center;
    }
    .warhammer-table th {
        background: #1a1612;
        color: var(--accent);
        text-transform: uppercase;
        font-size: 0.8em;
    }
    .stat-name { text-align: left !important; }
    .stat-name small { color: #7a6e5d; margin-left: 5px; }
    .adv-cell { color: #aa9161; }
    .current-cell { font-size: 1.2em; color: #fff; font-weight: bold; }

    .btn-advance {
    background: #3e332a;
    color: gold;
    border: 1px solid gold;
    cursor: pointer;
    padding: 2px 8px;
    font-weight: bold;
    border-radius: 3px;
    transition: 0.2s;
}
.btn-advance:hover:not(:disabled) {
    background: gold;
    color: black;
}
.btn-advance:disabled {
    border-color: #555;
    color: #555;
    cursor: not-allowed;
    opacity: 0.5;
}

/* Ekwipunek w Karcie Postaci */
    .inventory-section {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 2px solid var(--accent);
    }
    .inventory-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }
    .inv-card {
        background: rgba(26, 22, 18, 0.8);
        border: 1px solid #3d352a;
        padding: 15px;
        border-radius: 4px;
        transition: 0.3s;
    }
    .inv-card.equipped {
        border-color: gold;
        background: rgba(170, 145, 97, 0.1);
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.1);
    }
    .inv-header {
        display: flex;
        justify-content: space-between;
        font-size: 0.7em;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 5px;
    }
    .inv-desc {
        font-size: 0.8em;
        font-style: italic;
        color: #8c7d6b;
        min-height: 40px;
    }
    .btn-inv {
        width: 100%;
        padding: 5px;
        border: 1px solid var(--accent);
        background: transparent;
        color: var(--accent);
        cursor: pointer;
        font-size: 0.8em;
        font-weight: bold;
    }
    .btn-equip:hover { background: var(--accent); color: #000; }
    .btn-unequip { border-color: #800000; color: #ff4d4d; }
    .btn-unequip:hover { background: #800000; color: #fff; }
</style>