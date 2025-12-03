<?php
require_once 'config/db.php';
require_once 'config/auth.php';

$stmt_races = $pdo->query("SELECT ID_Race, Name FROM races ORDER BY Name");
$races = $stmt_races->fetchAll();

$stmt_professions = $pdo->query("SELECT ID_Profession, Name FROM professions ORDER BY Name");
$professions = $stmt_professions->fetchAll();


$userId = $currentUserId;
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $raceId = $_POST['race_id'] ?? 0;
    $professionId = $_POST['profession_id'] ?? 0;

    if(empty($name)) {
        $errorMessage = "Imię bohatera nie może być puste.";
    } else {

    
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO characters (Name, ID_User, ID_Profession, ID_Race, Exp)
                                VALUES (:name, :user, :profession, :race, 0)");

            $stmt->execute([
                'name' => $name,
                'user' => $userId,
                'profession' => $professionId,
                'race' => $raceId
            ]);

            $newCharacterId = $pdo->lastInsertId();
            $pdo->commit();
            $successMessage = "Bohater {$name} został pomyślnie stworzony! ID: {$newCharacterId}";
            header("Location: view_characters.php");
        }catch (Exception $e) {
            $pdo->rollBack();
            $errorMessage = "Błąd bazy danych (transakcja cofnięta). Spróbuj ponownie. Błąd: " . $e->getMessage();
        }
    }
}



?>

<!DOCTYPE html>
<html>
<head>
    <title>Tworzenie Postaci</title>
</head>
<body>
    <?php if ($successMessage): ?>
        <p style="color: green;"><?= $successMessage ?></p>
    <?php endif; ?>
    <?php if ($errorMessage): ?>
        <p style="color: red;"><?= $errorMessage ?></p>
    <?php endif; ?>

    <form method="POST">
    <h2>Stwórz Nowego Bohatera</h2>
    
    <label for="name">Imię Bohatera:</label>
    <input type="text" id="name" name="name" required><br><br>

    <label for="race">Rasa:</label>
    <select id="race" name="race_id" required>
        <?php foreach ($races as $race): ?>
            <option value="<?= $race['ID_Race'] ?>"><?= htmlspecialchars($race['Name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label for="profession">Profesja:</label>
    <select id="profession" name="profession_id" required>
        <?php foreach ($professions as $profession): ?>
            <option value="<?= $profession['ID_Profession'] ?>"><?= htmlspecialchars($profession['Name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">STWÓRZ BOHATERA</button>
</form>
</body>
</html>