<?php
$charId = $activeChar['ID_Character'];
$error = "";

if (isset($_GET['finish_view'])) {
    $duelIdToClose = (int)$_GET['finish_view'];
    // Zapisujemy w sesji, że ta konkretna walka została już obejrzana
    $_SESSION['last_viewed_duel_id'] = $duelIdToClose;
    
    header("Location: game.php?tab=arena");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'leave_queue') {
        // Usuwanie rekordu z tabeli kolejki dla bieżącej postaci
        $stmt = $pdo->prepare("DELETE FROM arena_queue WHERE ID_Character = ?");
        $stmt->execute([$charId]);
        header("Location: game.php?tab=arena");
        exit;
    } 
    elseif ($action === 'fight_bot') {
        // 1. Losujemy postać innego gracza (bot)
        $stmt_bot = $pdo->prepare("
            SELECT ID_Character 
            FROM characters 
            WHERE ID_Character != ? 
            ORDER BY RAND() 
            LIMIT 1
        ");
        $stmt_bot->execute([$charId]);
        $botId = $stmt_bot->fetchColumn();

        if ($botId) {
            try {
                $pdo->beginTransaction();

                // 2. Tworzymy pojedynek (Status 'in progress' wymusi przeliczenie w combat_processor)
                $stmt_duel = $pdo->prepare("INSERT INTO duels (Status, Duel_Log) VALUES ('in progress', '')");
                $stmt_duel->execute();
                $newDuelId = $pdo->lastInsertId();

                // 3. Dodajemy zawodników: Ciebie i wylosowanego "bota"
                $stmt_dl = $pdo->prepare("INSERT INTO duelists (ID_Character, ID_Duel) VALUES (?, ?)");
                $stmt_dl->execute([$charId, $newDuelId]);
                $stmt_dl->execute([$botId, $newDuelId]);

                $pdo->commit();

                // 4. Przekierowanie do walki
                header("Location: game.php?tab=combat&duel_id=" . $newDuelId);
                exit;
            } catch (PDOException $e) {
                $pdo->rollBack();
                die("Błąd inicjacji walki z botem: " . $e->getMessage());
            }
        } else {
            die("Nie znaleziono żadnych innych postaci w świecie gry!");
        }
    }
}


// 1. ZAWSZE SPRAWDZAJ CZY JUŻ JEST POJEDYNEK (dla obu graczy)
$stmt = $pdo->prepare("
    SELECT d.ID_Duel, d.Status 
    FROM duels d
    JOIN duelists dl ON d.ID_Duel = dl.ID_Duel
    WHERE dl.ID_Character = ? 
    ORDER BY d.ID_Duel DESC 
    LIMIT 1
");
$stmt->execute([$charId]);
$latestDuel = $stmt->fetch(PDO::FETCH_ASSOC);

if ($latestDuel) {
    $currentDuelId = (int)$latestDuel['ID_Duel'];
    $lastViewedId = $_SESSION['last_viewed_duel_id'] ?? 0;

    // Przekieruj do combat TYLKO JEŚLI:
    // a) Walka trwa (Status 'in progress')
    // LUB b) Walka jest 'finished', ale jej ID różni się od ostatnio obejrzanej w tej sesji
    if ($latestDuel['Status'] === 'in progress' || $currentDuelId !== $lastViewedId) {
        header("Location: game.php?tab=combat&duel_id=" . $currentDuelId);
        exit;
    }
}

// 2. DOŁĄCZANIE DO KOLEJKI (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'join_queue') {
    // Używamy REPLACE zamiast INSERT IGNORE, żeby odświeżyć czas przy każdym kliknięciu
    $pdo->prepare("REPLACE INTO arena_queue (ID_Character, Time) VALUES (?, NOW())")->execute([$charId]);
    header("Location: game.php?tab=arena");
    exit;
}

// 3. SPRAWDŹ CZY JESTEŚ W KOLEJCE
$stmt = $pdo->prepare("SELECT 1 FROM arena_queue WHERE ID_Character = ?");
$stmt->execute([$charId]);
$inQueue = $stmt->fetch();

// 4. MATCHMAKING
if ($inQueue) {
    $stmt = $pdo->prepare("SELECT ID_Character FROM arena_queue WHERE ID_Character != ? LIMIT 1");
    $stmt->execute([$charId]);
    $opponentId = $stmt->fetchColumn();

    if ($opponentId) {
        try {
            $pdo->beginTransaction();

            // A. Tworzymy pojedynek
            $stmt_duel = $pdo->prepare("INSERT INTO duels (Status, Duel_Log) VALUES ('in progress', '')");
            $stmt_duel->execute();
            $newDuelId = $pdo->lastInsertId();

            // B. Dodajemy OBU zawodników (Kolejność musi zgadzać się z Twoim SQL)
            // Zakładam kolejność: (ID_Character, ID_Duel)
            $stmt_dl = $pdo->prepare("INSERT INTO duelists (ID_Character, ID_Duel) VALUES (?, ?)");
            
            $stmt_dl->execute([$charId, $newDuelId]);     // Dodaję siebie
            $stmt_dl->execute([$opponentId, $newDuelId]); // Dodaję przeciwnika

            // C. Czyścimy kolejkę
            $pdo->prepare("DELETE FROM arena_queue WHERE ID_Character IN (?, ?)")->execute([$charId, $opponentId]);

            // D. KLUCZOWE: Zatwierdzamy zmiany w bazie!
            $pdo->commit();

            header("Location: game.php?tab=combat&duel_id=" . $newDuelId);
            exit;
        } catch (PDOException $e) {
            $pdo->rollBack(); // Cofa zmiany w razie błędu
            $error = "BŁĄD SQL: " . $e->getMessage();
        }
    }
}
?>