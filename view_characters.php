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

            LEFT JOIN character_statuses cs ON c.ID_Character = cs.ID_Character

            WHERE c.ID_User = :user_id

            AND (cs.ID_Status IS NULL OR cs.ID_Status != :status_deleted) 

            ORDER BY c.Name DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'user_id'=>$userId,
        'status_deleted' => STATUS_PENDING_DELETE
    ]);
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
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($characters as $char): ?>
                    <tr>
                        <td><?= htmlspecialchars($char['Name']) ?></td>
                        <td><?= htmlspecialchars($char['RaceName']) ?></td>
                        <td><?= htmlspecialchars($char['ProfessionName']) ?></td>
                        <td>
                            <a href="game.php?id=<?= $char['ID_Character'] ?>">Graj</a> |
                            <a href="delete_character.php?id=<?= $char['ID_Character'] ?>"
                                onclick="return confirm('Czy na pewno chcesz usunąć tę postać?');">Usuń</a>
                        </td>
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