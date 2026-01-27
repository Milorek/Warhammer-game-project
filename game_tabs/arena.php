<div class="arena-container">
    <h2>Arena Chwały</h2>
    
    <?php if (isset($inQueue) && $inQueue): ?>
        <div class="status-waiting">
            <p><strong>Szukam godnego przeciwnika...</strong></p>
            <div class="spinner"></div>
            <p>Odśwież stronę za chwilę lub poczekaj na wyzwanie.</p>
            
            <form method="POST" style="margin-top: 20px;">
                <input type="hidden" name="action" value="leave_queue">
                <button type="submit" class="btn-burn">OPUŚĆ KOLEJKĘ</button>
            </form>
            <meta http-equiv="refresh" content="5">
        </div>
    <?php else: ?>
        <div class="arena-choices">
            <div class="choice-box">
                <p>Twoja krew wrze na myśl o walce z innymi? Zapisz się na listę ochotników!</p>
                <form method="POST">
                    <input type="hidden" name="action" value="join_queue">
                    <button type="submit" class="btn-battle-join">WALKA PVP (KOLEJKA)</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>