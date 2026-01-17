<?php
if (!isset($pdo)) {
    require_once '../../config/db.php';
}

if (!function_exists('requireRole')) {
    require_once '../../config/auth.php';
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_race'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if(!empty($name) && !empty($description)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO races (Name, Description) VALUES (?,?)");
            $stmt->execute([$name, $description]);
            $message = "Nowa rasa została pomyśłnie dodana.";
            header('Location: admin_panel.php?module=races&status=added');
            exit;
        }catch (Exception $e) {
            $message = "Błąd dodwania rasy: ". $e->getMessage();
        }
    } else {
        $message = "Wypełnij pola Nazwa i Opis.";
    }
}

if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'delete') {
    $raceId = (int)$_GET['id'] ?? 0;
    
    if ($raceId > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM races WHERE ID_Race = :id");
            $stmt->execute(['id' =>$raceId]);

            header('Location: ../admin_panel.php?module=races&status=deleted');
            exit;
        } catch (PDOException $e) {
            $message = "Błąd usuwania: ". $e->getMessage();
        }
    }
}

$editData = null;

if($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'edit') {
    $raceId = (int)$_GET['id'] ?? 0;

    if($raceId > 0) {
        try {
            $stmt = $pdo->prepare("SELECT Name, Description FROM races WHERE ID_Race = :id");
            $stmt->execute(['id'=>$itemId]);
            $editData = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$editData) {
                $message = "Rasa o podanym ID nie istnieje.";
            }
            header('Location: ../admin_panel.php?module=races&status=edited');
            exit;
        }catch (Exception $e) {
            $message = "Błąd pobierania danych do edycji:". $e->getMessage();
        }
    }
}

try {
    $races = $pdo->query("SELECT ID_Race, Name, Description FROM races")->fetchAll(PDO::FETCH_ASSOC);

}catch (Exception $e) {
    $message = "Błąd pobierania listy ras.";
    $races = [];
}
?>