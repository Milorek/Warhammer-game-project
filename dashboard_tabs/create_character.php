<?php

$stmt_races = $pdo->query("SELECT ID_Race, Name, Description FROM races ORDER BY Name");
$races = $stmt_races->fetchAll();

// Przygotowanie opisów dla JS
$raceDescriptions = json_encode(array_column($races, 'Description', 'ID_Race'));

?>

<section class="create-character-module">
    <h2>Krok 1: Wybierz Rasę</h2>
    
    <div class="input-field">
        <label for="race-select">Rasa:</label>
        <select id="race-select" onchange="updateRaceView()">
            <option value="" disabled selected>-- Wybierz rasę --</option>
            <?php foreach ($races as $race): ?>
                <option value="<?= $race['ID_Race'] ?>"><?= htmlspecialchars($race['Name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div id="race-description-box" class="description-box" style="display: none;">
        <h4>O wybranej rasie:</h4>
        <p id="race-description-text"></p>
        
        <div class="btn-container">
            <a href="#" id="next-step-btn" class="stamped-button">Wybierz tę rasę</a>
        </div>
    </div>
</section>

<script>
    const raceData = <?= $raceDescriptions ?>;

    function updateRaceView() {
        const select = document.getElementById('race-select');
        const box = document.getElementById('race-description-box');
        const text = document.getElementById('race-description-text');
        const btn = document.getElementById('next-step-btn');
        
        const selectedId = select.value;

        if (raceData[selectedId]) {
            text.textContent = raceData[selectedId];
            box.style.display = 'block';
            // Aktualizujemy link, aby zawierał ID rasy
            btn.href = `dashboard.php?tab=create_character_professions&race_id=${selectedId}`;
        } else {
            box.style.display = 'none';
        }
    }
</script>

<style>
    .description-box {
        background: rgba(40, 30, 20, 0.8);
        border: 1px solid #d4af37;
        padding: 20px; /* Zwiększono padding dla lepszej czytelności */
        margin: 20px 0;
        border-radius: 5px;
        color: #f0e68c;
        font-style: italic;
        line-height: 1.5;
        box-shadow: inset 0 0 10px #000;
        display: flex; /* Użycie flexbox dla pionowego układu */
        flex-direction: column;
    }

    #race-description-text {
        margin-bottom: 20px; /* Zapewnia odstęp pod tekstem opisu */
    }

    .btn-container {
        display: flex;
        justify-content: center; /* Środkuje przycisk pod opisem */
        margin-top: 10px;
    }

    .stamped-button {
        display: inline-block;
        text-decoration: none;
        /* Klasa stamped-button powinna dziedziczyć kolory z Twojego głównego CSS */
    }

    .description-box h4 {
        margin-top: 0;
        color: #d4af37;
        text-transform: uppercase;
        font-size: 0.9em;
        border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        padding-bottom: 5px;
        margin-bottom: 10px;
    }
</style>