<?php 
require_once 'config/auth.php';
require_once 'config/db.php';


$userId = $currentUserId;
$charId = (int)$_GET['id'] ?? (int)$_POST['char_id'] ?? 0; //do czego to służy?
$error = '';

if($charId <= 0) {
    header('Location: view_characters.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    $stmt_user = $pdo->prepare("SELECT Hashed_password FROM users WHERE ID_User = :user_id"); //czemu to jest ":"
    $stmt_user->execute(['user_id'=>$userId]);
    $user_hash = $stmt_user->fetchColumn();

    if($user_hash && password_verify($password, $user_hash)) {

        try{
            $pdo->beginTransaction();
            $stmt_insert_status = $pdo->prepare("
                INSERT INTO character_statuses (ID_Character, ID_Status, Date_Set)
                VALUES (:char_id, :status_id_insert, NOW())
                ON DUPLICATE KEY UPDATE ID_Status = :status_id_update, Date_Set = NOW()
            ");

            $stmt_insert_status->execute([
                'char_id' =>$charId,
                'status_id_insert' => STATUS_PENDING_DELETE,
                'status_id_update' => STATUS_PENDING_DELETE
                
            ]);

            $pdo->commit();
            header('Location: view_characters.php?status=pending_deleted'); //Co to robi?
            exit;

        }catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Błąd serwera: Cofnięto transakcję statusu. " . $e->getMessage();
        }
        
        

    }else {
        $error = "Nieprawidłowe hasło.";
    }


}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Potwierdzenie Usunięcia</title>
</head>
<body>
    <h1>Potwierdź Usunięcie Postaci</h1>

    <?php if (!empty($error)): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>

    <p>Jesteś pewien?</p>
    
    <form method="POST">
        <input type="hidden" name="char_id" value="<?= $charId ?>">
        
        <label for="password">Wprowadź hasło, aby potwierdzić:</label>
        <input type="password" id="password" name="password" required><br><br>
        
        <button type="submit">Usuń Postać</button>
        <a href="view_characters.php">Anuluj</a>
    </form>
</body>
</html>