<?php
// admin_tabs/admin_characters.php

$stmt_all_chars = $pdo->query("
    SELECT c.*, u.Name as OwnerName, r.Name as RaceName, p.Name as ProfName
    FROM characters c
    JOIN users u ON c.ID_User = u.ID_User
    JOIN races r ON c.ID_Race = r.ID_Race
    JOIN professions p ON c.ID_Profession = p.ID_Profession
    ORDER BY c.Name ASC
");
$all_characters = $stmt_all_chars->fetchAll();
?>

<div class="admin-characters-container">
    <h3>Zarządzanie Wszystkimi Postaciami</h3>

    <?php if(isset($_GET['success']) && $_GET['success'] === 'deleted'): ?>
        <p class="status-ok" style="color: lime; margin-bottom: 15px;">Postać została pomyślnie usunięta.</p>
    <?php endif; ?>

    <?php if(isset($_GET['success']) && $_GET['success'] === 'updated'): ?>
        <p class="status-ok" style="color: cyan; margin-bottom: 15px;">Zmiany zostały pomyślnie zapisane.</p>
    <?php endif; ?>

    <table class="mod-table">
        <thead>
            <tr>
                <th>Imię</th>
                <th>Właściciel</th>
                <th>Rasa / Profesja</th>
                <th>PD</th>
                <th class="text-center">Akcja</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($all_characters as $c): ?>
            <tr>
                <td><strong><?= htmlspecialchars($c['Name']) ?></strong></td>
                <td><small><?= htmlspecialchars($c['OwnerName']) ?></small></td>
                <td><?= htmlspecialchars($c['RaceName']) ?> / <?= htmlspecialchars($c['ProfName']) ?></td>
                <td><?= $c['Exp'] ?></td>
                <td class="text-center">
                    <a href="?tab=admin_dashboard&sub=characters&delete_char_admin=<?= $c['ID_Character'] ?>" 
                       class="btn-burn" 
                       onclick="return confirm('Czy na pewno chcesz nieodwracalnie usunąć postać <?= htmlspecialchars($c['Name']) ?>?')">
                       Usuń
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>