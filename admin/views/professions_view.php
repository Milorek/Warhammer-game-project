<h2>Zarządzanie Profesjami</h2>

<?php if (isset($error)): ?>
    <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

<h3>Dodaj Nową Profesję</h3>
<form method="POST" action="">
    <input type="hidden" name="add_prof" value="1"> <label for="name">Nazwa:</label>
    <input type="text" id="name" name="name" required><br><br>
    
    <label for="description">Opis:</label>
    <textarea id="description" name="description" required></textarea><br><br>
    
    <button type="submit">Dodaj Profesję</button>
</form>

<hr>

<h3>Istniejące Profesje (<?= count($races) ?>)</h3>
<?php if (count($races) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nazwa</th>
                <th>Opis</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($races as $race): ?>
                <tr>
                    <td><?= $race['ID_Race'] ?></td>
                    <td><?= htmlspecialchars($race['Name']) ?></td>
                    <td><?= htmlspecialchars($race['Description']) ?></td>
                    <td>
                        <a href="?module=races&action=edit&id=<?= $race['ID_Race'] ?>">Edytuj</a> |
                        <a href="logic/races_logic.php?action=delete&id=<?= $race['ID_Race'] ?>"onclick="return confirm('Czy na pewno?');">Usuń</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Brak zdefiniowanych profesji.</p>
<?php endif; ?>