<?php
session_start();
require_once 'config/db.php';


$error = '';
$user = null;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if(empty($email) || empty($password)) {
        $error = "Wypełnij oba pola";
    }else {
        $stmt = $pdo->prepare("SELECT ID_User, Hashed_password, ID_Rights_Group FROM users WHERE Email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['Hashed_password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['user_id'] = $user['ID_User'];
            $_SESSION['rights_group_id'] = $user['ID_Rights_Group'];

            header('Location: view_characters.php');
            exit;
        }else {
            $error = "Nieprawidłowy email lub hasło.";
        }
    }

    
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Logowanie</title>
</head>
<body>
    <?php if (!empty($error)): ?>
        <p style="color: red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <label for="email">Login (Email):</label>
        <input type="text" id="email" name="email" required><br><br>
        
        <label for="password">Hasło:</label>
        <input type="password" id="password" name="password" required><br><br> 
        
        <button type="submit">Zaloguj</button><br>
    </form>
    <label for="register">Nie masz jeszcze konta?</label><br>
    <a href="register.php">Dołącz teraz</a>
</body>
</html>