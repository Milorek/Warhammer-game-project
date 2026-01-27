

<div class="combat-container">
    <h2>Pojedynek: Arena Chwały</h2>
    
    <div id="combat-log-display" class="combat-log"></div>

    <div id="combat-actions" style="display: none; margin-top: 20px;">
        <a href="game.php?tab=arena&finish_view=<?php echo $duelId; ?>" class="stamped-button">Powrót do Areny</a>
    </div>
</div>

<script>
    // Przekazujemy dane z PHP do JS
    const combatLog = <?php echo json_encode($combatLog); ?>;
    const logDisplay = document.getElementById('combat-log-display');
    const actionsDiv = document.getElementById('combat-actions');

    let currentStep = 0;

    function displayNextRound() {
    if (currentStep < combatLog.length) {
        const entry = combatLog[currentStep];
        const myId = <?php echo json_encode($charId); ?>; // ID Twojej aktywnej postaci
        
        const isMeAttacking = (entry.attacker_id == myId);
        let message = "";

        if (entry.round === 'KONIEC') {
            message = `<strong style="color: gold;">${entry.message}</strong>`;
        } else {
            // Określamy opis broni
            const weaponDesc = entry.weapon_name === 'Pięść' ? 'pięścią' : `używając ${entry.weapon_name}`;
            // Określamy opis pancerza
            const armorDesc = entry.armor_name === 'Ciało' ? 'gołe ciało' : `pancerz (${entry.armor_name})`;

            if (isMeAttacking) {
                message = entry.is_hit 
                    ? `Atakujesz ${weaponDesc} i <strong>trafiasz</strong> ${entry.defender_name} w ${armorDesc} za <span class="damage">${entry.damage}</span>!` 
                    : `Atakujesz ${weaponDesc}, ale <strong>pudłujesz</strong> próbując uderzyć ${entry.defender_name}.`;
            } else {
                message = entry.is_hit 
                    ? `<strong>${entry.attacker_name}</strong> atakuje ${weaponDesc} i <strong>trafia Cię</strong> w ${armorDesc} za <span class="damage">${entry.damage}</span>!` 
                    : `<strong>${entry.attacker_name}</strong> atakuje ${weaponDesc}, ale <strong>pudłuje</strong>.`;
            }
        }

        const roundDiv = document.createElement('div');
        roundDiv.className = 'log-entry ' + (entry.is_hit ? 'hit' : 'miss');
        
        roundDiv.innerHTML = `
            <div class="log-header">
                <span class="round-num">Runda ${entry.round}</span>
                <span class="hp-info">${entry.defender_name}: ${entry.defender_hp} HP</span>
            </div>
            <div class="message-body">${message}</div>
            <hr class="log-divider">
        `;

        logDisplay.appendChild(roundDiv);
            
            // Prosta animacja pojawiania się
            setTimeout(() => { 
                roundDiv.style.opacity = '1'; 
                
                // 2. KLUCZOWE: Przewijanie na sam dół po dodaniu elementu
                logDisplay.scrollTo({
                    top: logDisplay.scrollHeight,
                    behavior: 'smooth' // Płynne przewijanie
                });
            }, 50);

            currentStep++;
            setTimeout(displayNextRound, 1000);
        } else {
            // Koniec walki - pokaż przycisk powrotu
            actionsDiv.style.display = 'block';
        }
    }

    // Uruchomienie animacji
    if (combatLog.length > 0) {
        displayNextRound();
    } else {
        logDisplay.innerHTML = "<p>Oczekiwanie na wynik starcia...</p>";
    }
</script>

<style>
    .log-entry {
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 4px;
        background: rgba(255,255,255,0.05);
    }
    .log-header {
        display: flex;
        justify-content: space-between;
        font-size: 0.85em;
        margin-bottom: 5px;
    }
    .hp-info { color: #00ff00; }
    .message-body { font-size: 1.1em; line-height: 1.4; }
    .damage { color: #ff4444; font-weight: bold; font-size: 1.2em; }
    .log-divider { border: 0; border-top: 1px solid #333; margin: 8px 0; }
    
    /* Wyróżnienie Twoich trafień */
    .hit { border-left: 4px solid #ff4444; }
    .miss { border-left: 4px solid #666; }
</style>