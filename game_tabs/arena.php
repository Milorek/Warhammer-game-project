<?php
$charId = $activeChar['ID_Character'];
$error = "";

// 1. ZAWSZE SPRAWDZAJ CZY JUŻ JEST POJEDYNEK (dla obu graczy)
$stmt = $pdo->prepare("
    SELECT d.ID_Duel 
    FROM duels d
    JOIN duelists dl ON d.ID_Duel = dl.ID_Duel
    WHERE dl.ID_Character = ? AND d.Status = 'in progress'
    LIMIT 1
");
$stmt->execute([$charId]);
$activeDuel = $stmt->fetchColumn();

if ($activeDuel) {
    header("Location: game.php?tab=combat&duel_id=" . $activeDuel);
    exit;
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
            $stmt_duel = $pdo->prepare("INSERT INTO duels (Status) VALUES ('in progress')");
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

<div class="arena-view">
    <h2>Arena Walk</h2>
    <p>Wybierz przeciwnika, aby rozpocząć pojedynek o złoto i chwałę!</p>
</div>

<div class="arena-container">
    <h2>Arena Chwały</h2>
    
    <?php if ($inQueue): ?>
        <div class="status-waiting">
            <p><strong>Szukam godnego przeciwnika...</strong></p>
            <div class="spinner"></div>
            <p>Odśwież stronę za chwilę lub poczekaj na wyzwanie.</p>
            <meta http-equiv="refresh" content="5">
        </div>
    <?php else: ?>
        <p>Twoja krew wrze na myśl o walce? Zapisz się na listę ochotników!</p>
        <form method="POST">
            <input type="hidden" name="action" value="join_queue">
            <button type="submit" class="btn-battle-join">DOŁĄCZ DO KOLEJKI</button>
        </form>
    <?php endif; ?>
</div>

<style>
    .game-table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #1a1a1a; }
    .game-table th, .game-table td { padding: 12px; text-align: left; border-bottom: 1px solid #333; }
    .game-table th { background: #252525; color: gold; }
    .btn-challenge { 
        background: #800000; color: white; border: 1px solid #ff0000; 
        padding: 5px 15px; cursor: pointer; transition: 0.3s;
    }
    .btn-challenge:hover { background: #ff0000; box-shadow: 0 0 10px rgba(255,0,0,0.5); }
</style>