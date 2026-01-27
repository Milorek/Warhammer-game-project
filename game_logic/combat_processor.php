<?php
$duelId = $_GET['duel_id'] ?? null;
$charId = $activeChar['ID_Character'];
$combatLog = [];

if (!$duelId) {
    header("Location: game.php?tab=arena");
    exit;
}

$stmt = $pdo->prepare("SELECT duel_log, Status FROM duels WHERE ID_Duel = ?");
$stmt->execute([$duelId]);
$duelData = $stmt->fetch(PDO::FETCH_ASSOC);

if (!empty($duelData['duel_log']))
{
    $combatLog = json_decode($duelData['duel_log'], true);
}
else
{
    // 1. Pobierz dane obu zawodników i ich statystyki
   $stmt = $pdo->prepare("
        SELECT 
            c.ID_Character,
            c.Name,
            MAX(CASE WHEN s.Short_Name = 'WW' THEN css.Current_Value END) as WW,
            MAX(CASE WHEN s.Short_Name = 'Zr' THEN css.Current_Value END) as Zr,
            MAX(CASE WHEN s.Short_Name = 'K' THEN css.Current_Value END) as K,
            MAX(CASE WHEN s.Short_Name = 'Wt' THEN css.Current_Value END) as Wt,
            MAX(CASE WHEN s.Short_Name = 'Żyw' THEN css.Current_Value END) as Zyw,
            -- Pobieranie obrażeń i NAZWY broni
            COALESCE((
                SELECT i.Name
                FROM Items_in_EQ eq
                JOIN Items i ON eq.ID_Item = i.ID_Item
                JOIN Item_atribute_values iav ON i.ID_Item = iav.ID_Item
                JOIN Item_atributes ia ON iav.ID_Item_Atribute = ia.ID_Atribute
                WHERE eq.ID_Character = c.ID_Character AND eq.Is_Equiped = 1 AND ia.Name = 'Obrażenia'
                LIMIT 1
            ), 'Pięść') as ActiveWeapon,
            COALESCE((
                SELECT SUM(iav.Value) 
                FROM Items_in_EQ eq
                JOIN item_atribute_values iav ON eq.ID_Item = iav.ID_Item
                JOIN Item_atributes ia ON iav.ID_Item_Atribute = ia.ID_Atribute
                WHERE eq.ID_Character = c.ID_Character AND eq.Is_Equiped = 1 AND ia.Name = 'Obrażenia'
            ), 0) as WeaponDamage,
            -- Pobieranie pancerza i NAZWY pancerza
            COALESCE((
                SELECT i.Name
                FROM Items_in_EQ eq
                JOIN Items i ON eq.ID_Item = i.ID_Item
                JOIN Item_atribute_values iav ON i.ID_Item = iav.ID_Item
                JOIN Item_atributes ia ON iav.ID_Item_Atribute = ia.ID_Atribute
                WHERE eq.ID_Character = c.ID_Character AND eq.Is_Equiped = 1 AND ia.Name = 'Pancerz'
                LIMIT 1
            ), 'Ciało') as ActiveArmor,
            COALESCE((
                SELECT SUM(iav.Value) 
                FROM Items_in_EQ eq
                JOIN item_atribute_values iav ON eq.ID_Item = iav.ID_Item
                JOIN Item_atributes ia ON iav.ID_Item_Atribute = ia.ID_Atribute
                WHERE eq.ID_Character = c.ID_Character AND eq.Is_Equiped = 1 AND ia.Name = 'Pancerz'
            ), 0) as ArmorValue
        FROM duelists dl
        JOIN characters c ON dl.ID_Character = c.ID_Character
        JOIN character_stat_sets css ON c.ID_Character = css.ID_Character
        JOIN stats s ON css.ID_Stat = s.ID_Stat
        WHERE dl.ID_Duel = ?
        GROUP BY c.ID_Character
    ");
$stmt->execute([$duelId]);
$fighters = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->execute([$duelId]);
    $fighters = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($fighters) < 2) {
        $error = "Oczekiwanie na przeciwnika...";
    } else {
        $p1 = $fighters[0];
        $p2 = $fighters[1];

        $roll1 = rand(1,10);
        $roll2 = rand(1,10);
        if ($p1['Zr'] + $roll1 > $p2['Zr'] + $roll2)
        {
            $currentFighter = &$p1;
            $enemy = &$p2;
        }
        else
        {
            $currentFighter = &$p2;
            $enemy = &$p1;
        }

        $rountCounter = 0;
        while ($p1['Zyw'] > 0 && $p2['Zyw'] > 0)
        {
            $rountCounter++;
            $roll1 = rand(1,100);
            $hit = $roll1 <= $currentFighter['WW'];
            $damage = 0;

            if ($hit)
            {
                // Podstawowe obrażenia: Siła/10 + rzut 1k10 + Obrażenia broni
                $rawAttack = rand(1,10) + ($currentFighter["K"] / 10) + $currentFighter['WeaponDamage'];
                
                // Redukcja: Wytrzymałość/10 + Pancerz przeciwnika
                $reduction = ($enemy['Wt'] / 10) + $enemy['ArmorValue'];
                
                // Obrażenia nie mogą być mniejsze niż 0 (minimalnie 1, jeśli trafienie nastąpiło)
                $damage = max(1, round($rawAttack - $reduction));
                
                $enemy['Zyw'] -= $damage;
            }

            $combatLog[] = [
                'round' => $rountCounter,
                'attacker_id' => $currentFighter['ID_Character'],
                'attacker_name' => $currentFighter['Name'],
                'defender_name' => $enemy['Name'],
                'is_hit' => $hit,
                'damage' => $damage,
                'weapon_name' => $currentFighter['ActiveWeapon'], // Dodajemy nazwę broni
                'armor_name' => $enemy['ActiveArmor'],           // Dodajemy nazwę pancerza przeciwnika
                'defender_hp' => max(0, $enemy['Zyw'])
            ];

            if($currentFighter['ID_Character'] == $p1['ID_Character'])
            {
                $currentFighter = &$p2;
                $enemy = &$p1;
            }
            else
            {
                $currentFighter = &$p1;
                $enemy = &$p2;
            }
       
        }
        $winnerId = null;
        $winnerName = "";
        if ($p1['Zyw'] > 0) {
            $winnerId = $p1['ID_Character'];
            $winnerName = $p1['Name'];
        } elseif ($p2['Zyw'] > 0) {
            $winnerId = $p2['ID_Character'];
            $winnerName = $p2['Name'];
        }

        if ($winnerId) {
            $stmt_exp = $pdo->prepare("UPDATE characters SET Exp = Exp + 10 WHERE ID_Character = ?");
            $stmt_exp->execute([$winnerId]);
            
            $stmt_gold = $pdo->prepare("
                INSERT INTO items_in_eq(ID_Character, ID_Item, Amount)
                SELECT ?, ID_Item, 10
                FROM Items
                WHERE Name = 'Złote Korony'
                ON DUPLICATE KEY UPDATE Amount = Amount + 10");

            $stmt_gold->execute([$winnerId]);

            // Zmieniony komunikat z nazwą gracza
            $combatLog[] = [
                'round' => 'KONIEC',
                'message' => "Wojownik " . $winnerName . " otrzymuje 10 punktów doświadczenia oraz 10 Złotych Koron!",
                'damage' => 0,
                'defender_hp' => 0
            ];
        }

        // 4. Zapisanie logu walki do bazy (to już masz, upewnij się że jest na końcu)
        $jsonLog = json_encode($combatLog);
        $stmt_update = $pdo->prepare("UPDATE duels SET duel_log = ?, Status = 'end' WHERE ID_Duel = ?");
        $stmt_update->execute([$jsonLog, $duelId]);
    }
}

