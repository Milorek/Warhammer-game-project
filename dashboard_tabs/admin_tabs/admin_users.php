<?php
// admin_tabs/admin_users.php
$currentAdminId = $_SESSION['user_id'];

// Pobieranie ról i użytkowników (tylko odczyt)
$roles = $pdo->query("SELECT * FROM right_groups ORDER BY ID_Right_Group ASC")->fetchAll();
$stmt_users = $pdo->prepare("
    SELECT u.*, rg.Name as RoleName 
    FROM users u 
    JOIN right_groups rg ON u.ID_Rights_Group = rg.ID_Right_Group 
    ORDER BY u.Name ASC
");
$stmt_users->execute();
$allUsers = $stmt_users->fetchAll();
?>

<div class="admin-users-container">
    <h3>Zarządzanie Użytkownikami</h3>
    
    <?php if(isset($_GET['success'])): ?>
        <p style="color: lime; padding: 10px; background: rgba(0,255,0,0.1); border: 1px solid lime;">
            Akcja wykonana pomyślnie!
        </p>
    <?php endif; ?>

    <table class="mod-table">
        <thead>
            <tr>
                <th>Nazwa Użytkownika</th>
                <th>E-mail</th>
                <th>Rola</th>
                <th class="text-center">Akcje</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($allUsers as $u): ?>
            <tr style="<?= $u['ID_User'] == $currentAdminId ? 'background: rgba(255,215,0,0.05);' : '' ?>">
                <td>
                    <strong><?= htmlspecialchars($u['Name']) ?></strong>
                    <?= $u['ID_User'] == $currentAdminId ? ' <small>(Ty)</small>' : '' ?>
                </td>
                <td><?= htmlspecialchars($u['Email'] ?? 'Brak danych') ?></td>
                <td>
                    <form method="POST" style="display:inline-flex; gap:5px; align-items:center;">
                        <input type="hidden" name="user_id" value="<?= $u['ID_User'] ?>">
                        <select name="role_id" class="mod-input" style="padding:2px;" <?= $u['ID_User'] == $currentAdminId ? 'disabled' : '' ?>>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['ID_Right_Group'] ?>" <?= $u['ID_Rights_Group'] == $role['ID_Right_Group'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($role['Name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($u['ID_User'] != $currentAdminId): ?>
                            <button type="submit" name="change_role" class="btn-small">Zmień</button>
                        <?php endif; ?>
                    </form>
                </td>
                <td class="text-center">
                    <?php if ($u['ID_User'] != $currentAdminId): ?>
                        <a href="?tab=admin_dashboard&sub=users&delete_user=<?= $u['ID_User'] ?>" 
                           class="btn-burn" 
                           onclick="return confirm('Czy na pewno chcesz usunąć tego użytkownika i wszystkie jego postacie?')">Usuń</a>
                    <?php else: ?>
                        <span class="status-locked">🔒 Nietykalny</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<style>
    .mod-input {
        background: #1a1612;
        border: 1px solid var(--accent);
        color: white;
        font-family: inherit;
    }
    .text-center { text-align: center; }
</style>