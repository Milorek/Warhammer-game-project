<?php
require_once 'config/auth.php';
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

            $stmt_dateUpdate = $pdo->prepare("UPDATE users SET Last_login = NOW()
                                                WHERE ID_User = :user_id");
            
            $stmt_dateUpdate->execute(['user_id' => $_SESSION['user_id']]);

            header('Location: dashboard.php');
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warhammer RPG - Logowanie</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <div class="parchement-container">
        <header class="game-header">
            <h1>WARHAMMMER</h1>
            <div class="diver"></div>
            <h2>Grim & Perilous Adventure</h2>
        </header>

        <?php if (!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="login-form">
            <div class="input-field">
                <label for="email">Login (Email):</label>
                <input type="email" id="email" name="email" required>
            </div>
        
            <div class="input-field">
                <label for="password">Hasło:</label>
                <input type="password" id="password" name="password" required> 
            </div>
            
            <button type="submit" class="stamped-button">Zaloguj</button><br>
        </form>
        
        <div class="login-footer">
            <p>Nie masz jeszcze konta?</p>
            <a href="register.php">Dołącz teraz</a>
        </div>
    </div>
   
</body>
</html>