<?php
$selectedRaceId = $_GET['race_id'] ?? null;

if (!$selectedRaceId) {
    header("Location: dashboard.php?tab=create_character");
    exit;
}

// Pobieramy profesje powiązane z wybraną rasą
$stmt = $pdo->prepare("
    SELECT p.ID_Profession, p.Name, p.Description 
    FROM professions p
    JOIN race_profession_sets rps ON p.ID_Profession = rps.ID_Profession
    WHERE rps.ID_Race = ?
");
$stmt->execute([$selectedRaceId]);
$availableProfessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Losujemy 3 profesje w PHP
shuffle($availableProfessions);
$randomProfessions = array_slice($availableProfessions, 0, 3);
?>

<section class="create-character-module">
    <div class="step-header">
        <h2>Krok 2: Wybierz Profesję</h2>
        <p>Twoja rasa określiła Twoje pochodzenie, ale to profesja określi Twoją przyszłość.</p>
    </div>

    <form method="POST" action="dashboard.php?tab=finalize_character" class="game-form" id="final-form">
        <input type="hidden" name="raceId" value="<?= htmlspecialchars($selectedRaceId) ?>">

        <div class="profession-grid">
            <?php foreach ($randomProfessions as $prof): ?>
                <label class="prof-tile">
                    <input type="radio" name="professionId" value="<?= $prof['ID_Profession'] ?>" required>
                    <div class="prof-card-inner">
                        <div class="prof-icon">
                            <?= substr(htmlspecialchars($prof['Name']), 0, 1) ?>
                        </div>
                        <h3><?= htmlspecialchars($prof['Name']) ?></h3>
                        <div class="prof-divider"></div>
                        <p><?= htmlspecialchars($prof['Description']) ?></p>
                        <div class="select-indicator">Wybierz tę ścieżkę</div>
                    </div>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="final-step-container">
            <div class="input-field name-final">
                <label for="name">Imię Twojego Bohatera:</label>
                <input type="text" 
                    id="name" 
                    name="charName" 
                    required 
                    minlength="3" 
                    maxlength="25" 
                    pattern="^[a-zA-ZąęćłńóśźżĄĘĆŁŃÓŚŹŻ\s]+$" 
                    title="Imię może zawierać tylko litery i spacje (3-25 znaków)"
                    placeholder="Wpisz imię...">
            </div>

            <button type="submit" class="hero-create-btn">Tchnij życie w bohatera</button>
            <br>
            <a href="dashboard.php?tab=create_character" class="btn-back">Zmień rasę</a>
        </div>
    </form>
</section>

<style>
    /* Główny kontener na kafelki */
    .profession-grid {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 40px auto;
        height: 100%;
        max-width: 1000px;
    }

    /* Styl pojedynczego kafelka (labela) */
    .prof-tile {
        flex: 1;
        cursor: pointer;
        min-width: 250px;
    }

    /* Ukrycie domyślnego kółka radio */
    .prof-tile input[type="radio"] {
        display: none;
    }

    /* Wnętrze kafelka */
    .prof-card-inner {
        background: #2c241e;
        border: 2px solid #5a4a3a;
        border-radius: 10px;
        padding: 30px 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }

    /* Ikona (kółko z literą) */
    .prof-icon {
        width: 50px;
        height: 50px;
        background: #3e332a;
        border: 2px solid gold;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: gold;
        margin-bottom: 15px;
    }

    .prof-card-inner h3 {
        color: gold;
        margin: 10px 0;
        text-transform: uppercase;
    }

    .prof-divider {
        width: 40px;
        height: 2px;
        background: gold;
        margin: 10px 0;
        opacity: 0.5;
    }

    .prof-card-inner p {
        color: #ccc;
        font-size: 0.9em;
        line-height: 1.5;
        flex-grow: 1; /* Sprawia, że opis zajmuje dostępną przestrzeń */
    }

    .select-indicator {
        margin-top: 15px;
        font-size: 0.8em;
        color: #777;
    }

    /* Efekt po wybraniu (kliknięciu) */
    .prof-tile input[type="radio"]:checked + .prof-card-inner {
        border-color: #00ff00;
        background: #1e261e;
        transform: scale(1.05);
    }

    /* Styl dla sekcji imienia i przycisku */
    .final-step-container {
        text-align: center;
        margin-top: 40px;
        padding: 20px;
        border-top: 1px solid #444;
    }

    .hero-create-btn {
        background: #800000;
        color: white;
        border: 2px solid gold;
        padding: 15px 30px;
        font-size: 1.1em;
        cursor: pointer;
        margin-top: 20px;
    }
</style>