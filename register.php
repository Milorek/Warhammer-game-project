<?php 
session_start();
require_once 'config/db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $name = $_POST['name'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if(empty($email) || empty($password) || empty($name) || empty($password_confirm)) {
        $message = "Wypełnij wszystkie pola!";

    }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Podany adres email jest niepoprawny!";
    }elseif ($password != $password_confirm) {
        $message = "Hasła nie są identyczne!";
    }else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE Email = :email");
        $stmt->execute(['email' => $email]);
        $exists = $stmt->fetchColumn();

        if ($exists > 0) {
            $message = "Ten emial jest już w uzyciu!";
        }else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $currentDate = date('Y-m-d');

            try {
                $sql = "INSERT INTO users (Name, Email, Hashed_password, Register_date, Last_login)
                        VALUES (:name, :email, :pass, :reg_date, :last_login)";

                $insertStmt = $pdo->prepare($sql);
                $insertStmt->execute([
                    'name' => $name,
                    'email' => $email,
                    'pass' => $hashed_password,
                    'reg_date' => $currentDate,
                    'last_login' => $currentDate
                ]);

                $message = "Rejestracja udana! Możesz się teraz zalogować.";
                $newUserId = $pdo->lastInsertId();

                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $newUserId;
                header('Location: view_characters.php');
                
            }catch (PDOException $e) {
                $message = "Błąd serwera: ". $e->getMessage();
            }
        }
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Rejestracja</title>
</head>
<body>
    <?php if(!empty($message)): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <label for="name">Nazwa urzytkownika:</label>
        <input type="text" id="name" name="name" require><br><br>

        <label for="email">Email:</label>
        <input type="text" id="email" name="email" require><br><br>

        <label for="password">Hasło:</label>
        <input type="password" id="password" name="password" require><br><br>

        <label for="password_confirm">Potwierdź hasło</label>
        <input type="password" id="password_confirm" name="password_confirm" require><br><br>

        <button type="submit">Zaloguj</button>
    </form>
</body>
</html>