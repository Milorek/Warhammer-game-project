<?php 

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']))
{
    $character_id = (int)$_POST['character_id'];
    $action = $_POST['action'];

    $stmt = $pdo->prepare("SELECT c.ID_Character FROM characters c
                        LEFT JOIN character_statuses cs ON c.ID_Character = cs.ID_Character 
                        WHERE c.ID_Character = ? 
                        AND c.ID_User = ? 
                        AND (cs.ID_Status IS NULL OR cs.ID_Status != ?)");
    $stmt->execute([$character_id, $userId, STATUS_PENDING_DELETE]);

    if($stmt->fetch())
    {
        $_SESSION['active_char_id'] = $character_id;

        if($action === 'play')
        {
            header('Location: game.php');
            exit;
        }
        elseif ($action === 'delete')
        {
            $pdo->beginTransaction();
            $stmt_insert_status = $pdo->prepare("
                INSERT INTO character_statuses (ID_Character, ID_Status, Date_Set)
                VALUES (:char_id, :status_id_insert, NOW())
                ON DUPLICATE KEY UPDATE ID_Status = :status_id_update, Date_Set = NOW()
            ");

            $stmt_insert_status->execute([
                'char_id' =>$character_id,
                'status_id_insert' => STATUS_PENDING_DELETE,
                'status_id_update' => STATUS_PENDING_DELETE
                
            ]);

            $pdo->commit();
        }
    }
}


try {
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
<section class="inn-notice-board">
    <h2>Tablica Ogłoszeń</h2>
    <p class="subtitle">Wybierz śmiałka, który wyruszy w nieznane...</p>
    
    <div class="board-grid">
        <?php foreach ($characters as $char): ?>
            <div class="notice-poster">
                <div class="poster-nail"></div>
                <div class="poster-content">
                    <span class="poster-wanted">POSZUKIWANY</span>
                    <h3 class="poster-name"><?= htmlspecialchars($char['Name']) ?></h3>
                    <div class="poster-divider"></div>
                    <span class="poster-details">
                        <strong>Rasa:</strong> <?= htmlspecialchars($char['RaceName']) ?><br>
                        <strong>Profesja:</strong> <?= htmlspecialchars($char['ProfessionName']) ?>
                    </span>
                    
                    <div class="poster-actions">
                        <form method="POST" action="dashboard.php?tab=view_characters">
                            <input type="hidden" name="character_id" value="<?= $char['ID_Character'] ?>">
                            <input type="hidden" name="action" value="play">
                            <button type="submit" class="btn-parchment">Wyrusz</button>
                        </form>
                        
                        <form method="POST" action="dashboard.php?tab=view_characters" 
                              onsubmit="return confirm('Czy na pewno chcesz porzucić tego bohatera?');">
                            <input type="hidden" name="character_id" value="<?= $char['ID_Character'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="btn-burn">Porzuć</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    
    <?php if (count($characters) < 3): ?>
        <div class="create-char-container">
            <a href="dashboard.php?tab=create_character" class="btn-create-char">Stwórz postać</a>
        </div>
    <?php endif;?>
    
</section>
