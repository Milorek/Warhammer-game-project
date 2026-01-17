<?php

$stmt_races = $pdo->query("SELECT ID_Race, Name FROM races ORDER BY Name");
$races = $stmt_races->fetchAll();

$stmt_professions = $pdo->query("SELECT ID_Profession, Name FROM professions ORDER BY Name");
$professions = $stmt_professions->fetchAll();

?>

<section class="create-character-module">
    <h2>Stwórz Nowego Bohatera</h2>
    
    <?php if (isset($errorMessage)): ?>
        <p style="color: red;"><?= $errorMessage ?></p>
    <?php endif; ?>

    <form method="POST" action="dashboard.php?tab=create_character" class="game-form">
        <div class="input-field">
            <label for="name">Imię Bohatera:</label>
            <input type="text" id="name" name="charName" required>
        </div>

        <div class="input-field">
            <label for="race">Rasa:</label>
            <select id="race" name="raceId" required>
                <?php foreach ($races as $race): ?>
                    <option value="<?= $race['ID_Race'] ?>"><?= htmlspecialchars($race['Name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="input-field">
            <label for="profession">Profesja:</label>
            <select id="profession" name="professionId" required>
                <?php foreach ($professions as $profession): ?>
                    <option value="<?= $profession['ID_Profession'] ?>"><?= htmlspecialchars($profession['Name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="stamped-button">Tchnij życie w bohatera</button>
        <a href="?tab=view_characters" class="btn-cancel">Powrót</a>
    </form>
</section>