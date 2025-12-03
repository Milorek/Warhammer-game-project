<?php 
require_once 'config/db.php';
require_once 'config/auth.php';

$userId = $currentUserId;
$characters = [];

try {
    $sql = "SELECT
                c.ID_Character,
                c.Name,
                c.Exp,
                r.Name AS RaceName,
                p.Name AS ProfessionName
            FROM characters c
            JOIN races r ON c.ID_Race = r.ID_Race
            JOIN professions p ON c.ID_Profession = p.ID_Profession
            WHERE c.ID_User = :user_id
            ORDER BY c.Exp DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id'=>$userId]);
    $characters = $stmt->fetchAll(PDO::FETCH_ASSOC);

}catch (Exception $e) {
    echo "<p style='color: red;'>Błąd pobierania dancych: ".htmlspecialchars($e->getMessage()) . "</p>";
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
    <h1>Twoje Postacie (ID Użytkownika: <?= $userId ?>)</h1>
    
    <?php if (count($characters) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imię</th>
                    <th>Rasa</th>
                    <th>Profesja</th>
                    <th>Doświadczenie (EXP)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($characters as $char): ?>
                    <tr>
                        <td><?= htmlspecialchars($char['ID_Character']) ?></td>
                        <td><?= htmlspecialchars($char['Name']) ?></td>
                        <td><?= htmlspecialchars($char['RaceName']) ?></td>
                        <td><?= htmlspecialchars($char['ProfessionName']) ?></td>
                        <td><?= htmlspecialchars($char['Exp']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Brak postaci do wyświetlenia. Stwórz nową!</p>
    <?php endif; ?>

    <p><a href="create_character.php">Stwórz nową postać</a></p>
</body>
</html>