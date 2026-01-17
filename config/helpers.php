<?php


function displayMessage($message) {
    if (!empty($message)) {
    
    // Wyświetlenie komunikatu
    echo "<p style='border: 1px solid; padding: 10px; margin: 10px 0;'>";
    echo htmlspecialchars($message);
    echo "</p>";
}
}
?>