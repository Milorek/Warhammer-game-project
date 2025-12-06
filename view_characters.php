<?php 
require_once 'config/db.php';
require_once 'config/auth.php';

$userId = $currentUserId;
$userName = null;
$characters = [];

try {
    $sql_user_name = "SELECT Name FROM users WHERE ID_User = :user_id";

    $stmt_user = $pdo->prepare($sql_user_name);
    $stmt_user->execute(['user_id' => $userId]);
    $userName = $stmt_user->fetchColumn();

    $sql = "SELECT
                c.ID_Character,
                c.Name,
                r.Name AS RaceName,
                p.Name AS ProfessionName
            FROM characters c
            JOIN users u ON c.ID_User = u.ID_User
            JOIN races r ON c.ID_Race = r.ID_Race
            JOIN professions p ON c.ID_Profession = p.ID_Profession
            WHERE c.ID_User = :user_id
            ORDER BY c.Name DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id'=>$userId]);
    $characters = $stmt->fetchAll(PDO::FETCH_ASSOC);


    

}catch (Exception $e) {
    echo "<p style='color: red;'>Błąd pobierania danych: ".htmlspecialchars($e->getMessage()) . "</p>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Twoje Postacie</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 20px auto; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    </style>
</head>
<body>
    <h1>Witaj <?= $userName ?>, w jaką postać sie dzisiaj wcielisz?</h1>
    
    <?php if (count($characters) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Imię</th>
                    <th>Rasa</th>
                    <th>Profesja</th>
                    <th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($characters as $char): ?>
                    <tr>
                        <td><?= htmlspecialchars($char['Name']) ?></td>
                        <td><?= htmlspecialchars($char['RaceName']) ?></td>
                        <td><?= htmlspecialchars($char['ProfessionName']) ?></td>
                        <td><button>GRAJ</button>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Brak postaci do wyświetlenia. Stwórz nową!</p>
    <?php endif; ?>

    <p><a href="create_character.php">Stwórz nową postać</a></p>
    <p><a href="logout.php">Wyloguj</a></p>
</body>
</html>