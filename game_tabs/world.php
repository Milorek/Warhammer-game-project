<section class="world-navigation">
    <div class="step-header">
        <h2>Eksploracja Starego Świata</h2>
        <p>Gdzie skierujesz swoje kroki, śmiałku?</p>
    </div>

    <div class="location-grid">
        <a href="?tab=arena" class="location-card">
            <div class="location-icon">⚔️</div>
            <h3>Arena Walk</h3>
            <p>Zmierz się z innymi wojownikami i zdobądź chwałę (oraz złoto).</p>
            <div class="select-indicator">Wejdź na piach</div>
        </a>

        <a href="?tab=shop" class="location-card">
            <div class="location-icon">💰</div>
            <h3>Kram Handlarza</h3>
            <p>Uzupełnij zapasy, kup lepszy oręż lub sprzedaj zdobyczne łupy.</p>
            <div class="select-indicator">Podejdź do lady</div>
        </a>
    </div>
</section>

<style>
.location-grid {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 50px;
}

.location-card {
    flex: 1;
    max-width: 350px;
    background: #2c241e;
    border: 2px solid #5a4a3a;
    border-radius: 10px;
    padding: 40px 20px;
    text-decoration: none;
    color: var(--text-color);
    text-align: center;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    box-shadow: 0 10px 20px rgba(0,0,0,0.5);
}

.location-card:hover {
    transform: translateY(-10px);
    border-color: var(--accent);
    background: #362c25;
}

.location-icon {
    font-size: 4em;
    margin-bottom: 20px;
}

.location-card h3 {
    color: var(--accent);
    text-transform: uppercase;
    margin-bottom: 15px;
    letter-spacing: 1px;
}

.location-card p {
    font-size: 0.9em;
    color: #ccc;
    line-height: 1.6;
    margin-bottom: 25px;
    flex-grow: 1;
}

.location-card .select-indicator {
    color: var(--accent);
    font-weight: bold;
    text-transform: uppercase;
    font-size: 0.8em;
    border-top: 1px solid #444;
    padding-top: 15px;
    width: 100%;
}
</style>