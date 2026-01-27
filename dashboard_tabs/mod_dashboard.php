<?php
if (!hasAccess(ROLE_MODERATOR)) {
    die("Brak uprawnień do przeglądania panelu moderatora.");
}

$mod_subtab = $_GET['mod_subtab'] ?? 'players';

$players = [];
$all_characters = [];

try {
    if ($mod_subtab === 'players') {
        $col_map = [
            'ID_User'   => 'u.ID_User',
            'UserName'  => 'u.Name',
            'Email'     => 'u.Email',
            'CharCount' => 'CharCount',
            'Last_login'=> 'u.Last_login'
        ];
     // 2. LOGIKA SORTOWANIA
        $sort_key = $_GET['sort'] ?? 'Last_login';
        $sort_sql = $col_map[$sort_key] ?? 'u.Last_login';
        $order = (strtolower($_GET['order'] ?? '') === 'asc') ? 'ASC' : 'DESC';
        $next_order = ($order === 'ASC') ? 'desc' : 'asc';

        // 3. LOGIKA WYSZUKIWANIA
        $search = $_GET['search'] ?? '';
        $search_col_key = $_GET['search_col'] ?? 'UserName';
        $search_sql_col = $col_map[$search_col_key] ?? 'u.Name';

        $params = [];
        $where_clause = "";

        if (!empty($search)) {
            // Używamy zmapowanej kolumny (np. u.Name zamiast UserName)
            $where_clause = "WHERE $search_sql_col LIKE ?";
            $params[] = "%$search%";
        }

        $sql = "SELECT u.ID_User, u.Name AS UserName, u.Email, u.Last_login,
                       COUNT(c.ID_Character) AS CharCount
                FROM users u
                LEFT JOIN characters c ON u.ID_User = c.ID_User
                $where_clause
                GROUP BY u.ID_User
                ORDER BY $sort_sql $order";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $players = $stmt->fetchAll(PDO::FETCH_ASSOC);

    } elseif ($mod_subtab === 'characters') {
        // 1. ROZSZERZONE MAPOWANIE KOLUMN
        $char_col_map = [
            'ID_Character'   => 'c.ID_Character',
            'Name'           => 'c.Name',
            'RaceName'       => 'r.Name',
            'ProfessionName' => 'p.Name',
            'ID_User'        => 'u.ID_User',
            'OwnerName'      => 'u.Name',
            'Exp'            => 'c.Exp'
        ];

        // 2. LOGIKA SORTOWANIA (bez zmian)
        $sort_key = $_GET['sort'] ?? 'ID_Character';
        $sort_sql = $char_col_map[$sort_key] ?? 'c.ID_Character';
        $order = (strtolower($_GET['order'] ?? '') === 'asc') ? 'ASC' : 'DESC';
        $next_order = ($order === 'ASC') ? 'desc' : 'asc';

        // 3. ROZSZERZONA LOGIKA WYSZUKIWANIA
        $search = $_GET['search'] ?? '';
        $search_col_key = $_GET['search_col'] ?? 'Name';
        // Pobieramy mapowaną kolumnę SQL na podstawie klucza z formularza
        $search_sql_col = $char_col_map[$search_col_key] ?? 'c.Name';

        $params = [];
        $where_clause = "";

        if (!empty($search)) {
            // Używamy bezpiecznego mapowania, aby uniknąć błędów składni SQL
            $where_clause = "WHERE $search_sql_col LIKE ?";
            $params[] = "%$search%";
        }

        $sql = "SELECT c.ID_Character, c.Name, r.Name AS RaceName, p.Name AS ProfessionName, 
                       u.ID_User, u.Name AS OwnerName, c.Exp
                FROM characters c
                JOIN users u ON c.ID_User = u.ID_User
                JOIN races r ON c.ID_Race = r.ID_Race
                JOIN professions p ON c.ID_Profession = p.ID_Profession
                $where_clause
                ORDER BY $sort_sql $order";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $all_characters = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($mod_subtab === 'summary') {
        $stats = [
            'total_players'   => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'active_players'  => $pdo->query("SELECT COUNT(*) FROM users WHERE Last_login > NOW() - INTERVAL 7 DAY")->fetchColumn(),
            'total_chars'     => $pdo->query("SELECT COUNT(*) FROM characters")->fetchColumn(),
            'total_races'     => $pdo->query("SELECT COUNT(*) FROM races")->fetchColumn(),
            'total_profs'     => $pdo->query("SELECT COUNT(*) FROM professions")->fetchColumn()
        ];
    }
} catch (Exception $e) {
    echo "<p class='error'>Błąd bazy danych: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>

<section class="mod-panel">
    <h2>Panel Moderatora</h2>
    
    <nav class="mod-submenu">
        <a href="?tab=mod_dashboard&mod_subtab=players" class="<?= $mod_subtab === 'players' ? 'active' : '' ?>">Gracze</a>
        <a href="?tab=mod_dashboard&mod_subtab=characters" class="<?= $mod_subtab === 'characters' ? 'active' : '' ?>">Postaci</a>
        <a href="?tab=mod_dashboard&mod_subtab=summary" class="<?= $mod_subtab === 'summary' ? 'active' : '' ?>">Statystyki Świata</a>
    </nav>

    <div class="mod-table-container">
       <?php if ($mod_subtab === 'players'): ?>
            <div class="mod-search-bar">
                <form method="GET" action="dashboard.php">
                    <input type="hidden" name="tab" value="mod_dashboard">
                    <input type="hidden" name="mod_subtab" value="players">
                    
                    <select name="search_col">
                        <option value="UserName" <?= ($search_col_key ?? '') == 'UserName' ? 'selected' : '' ?>>Nazwa gracza</option>
                        <option value="Email" <?= ($search_col_key ?? '') == 'Email' ? 'selected' : '' ?>>Email</option>
                        <option value="ID_User" <?= ($search_col_key ?? '') == 'ID_User' ? 'selected' : '' ?>>ID gracza</option>
                    </select>
                    
                    <input type="text" name="search" placeholder="Szukaj..." value="<?= htmlspecialchars($search ?? '') ?>">
                    <button type="submit" class="btn-parchment">Filtruj</button>
                    <a href="?tab=mod_dashboard&mod_subtab=players" class="btn-burn" style="text-decoration:none;">Resetuj</a>
                </form>
            </div>
            <table class="mod-table">
                <thead>
                    <tr>
                        <th><a href="?tab=mod_dashboard&mod_subtab=players&sort=ID_User&order=<?= $next_order ?>">ID ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=players&sort=UserName&order=<?= $next_order ?>">Gracz ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=players&sort=Email&order=<?= $next_order ?>">Email ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=players&sort=CharCount&order=<?= $next_order ?>">Postaci ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=players&sort=Last_login&order=<?= $next_order ?>">Ostatni zalogowany ↕</a></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($players)): ?>
                        <tr><td colspan="5" style="text-align:center;">Nie znaleziono mieszkańców spełniających kryteria.</td></tr>
                    <?php else: ?>
                        <?php foreach ($players as $p): ?>
                            <tr>
                                <td><small>#<?= $p['ID_User'] ?></small></td>
                                <td class="player-name"><?= htmlspecialchars($p['UserName']) ?></td>
                                <td><small><?= htmlspecialchars($p['Email'] ?? '---') ?></small></td>
                                <td class="text-center"><?= $p['CharCount'] ?></td>
                                <td><small><?= $p['Last_login'] ? date('d.m.Y H:i', strtotime($p['Last_login'])) : 'Nigdy' ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
    

        <?php elseif ($mod_subtab === 'characters'): ?>
            <div class="mod-search-bar">
                <form method="GET" action="dashboard.php">
                    <input type="hidden" name="tab" value="mod_dashboard">
                    <input type="hidden" name="mod_subtab" value="characters">
                    
                    <select name="search_col">
                        <option value="Name" <?= ($search_col_key ?? '') == 'Name' ? 'selected' : '' ?>>Imię postaci</option>
                        <option value="ID_Character" <?= ($search_col_key ?? '') == 'ID_Character' ? 'selected' : '' ?>>ID postaci</option>
                        <option value="OwnerName" <?= ($search_col_key ?? '') == 'OwnerName' ? 'selected' : '' ?>>Właściciel (nazwa)</option>
                        <option value="ID_User" <?= ($search_col_key ?? '') == 'ID_User' ? 'selected' : '' ?>>ID Właściciela</option>
                        <option value="RaceName" <?= ($search_col_key ?? '') == 'RaceName' ? 'selected' : '' ?>>Rasa</option>
                        <option value="ProfessionName" <?= ($search_col_key ?? '') == 'ProfessionName' ? 'selected' : '' ?>>Profesja</option>
                    </select>
                    
                    <input type="text" name="search" placeholder="Szukaj..." value="<?= htmlspecialchars($search ?? '') ?>">
                    <button type="submit" class="btn-parchment">Filtruj</button>
                    <a href="?tab=mod_dashboard&mod_subtab=characters" class="btn-burn" style="text-decoration:none;">Resetuj</a>
                </form>
            </div>

            <table class="mod-table">
                <thead>
                    <tr>
                        <th><a href="?tab=mod_dashboard&mod_subtab=characters&sort=ID_Character&order=<?= $next_order ?>">ID ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=characters&sort=Name&order=<?= $next_order ?>">Imię ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=characters&sort=RaceName&order=<?= $next_order ?>">Rasa ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=characters&sort=ProfessionName&order=<?= $next_order ?>">Profesja ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=characters&sort=ID_User&order=<?= $next_order ?>">ID Właściciela ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=characters&sort=OwnerName&order=<?= $next_order ?>">Właściciel ↕</a></th>
                        <th><a href="?tab=mod_dashboard&mod_subtab=characters&sort=Exp&order=<?= $next_order ?>">PD ↕</a></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($all_characters)): ?>
                        <tr><td colspan="7" style="text-align:center;">Nie znaleziono postaci.</td></tr>
                    <?php else: ?>
                        <?php foreach ($all_characters as $c): ?>
                            <tr>
                                <td><small>#<?= $c['ID_Character'] ?></small></td>
                                <td><strong><?= htmlspecialchars($c['Name']) ?></strong></td>
                                <td><?= htmlspecialchars($c['RaceName']) ?></td>
                                <td><?= htmlspecialchars($c['ProfessionName']) ?></td>
                                <td><small>#<?= $c['ID_User'] ?></small></td>
                                <td><?= htmlspecialchars($c['OwnerName']) ?></td>
                                <td class="text-center"><?= $c['Exp'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($mod_subtab === 'summary'): ?>
            <div class="mod-summary-grid">
                <div class="summary-card"><h3>Gracze ogółem</h3><p><?= $stats['total_players'] ?></p></div>
                <div class="summary-card"><h3>Aktywni (7 dni)</h3><p><?= $stats['active_players'] ?></p></div>
                <div class="summary-card"><h3>Wszystkie postaci</h3><p><?= $stats['total_chars'] ?></p></div>
                <div class="summary-card"><h3>Dostępne rasy</h3><p><?= $stats['total_races'] ?></p></div>
                <div class="summary-card"><h3>Dostępne profesje</h3><p><?= $stats['total_profs'] ?></p></div>
            </div>
        <?php endif; ?>
    </div>
</section>