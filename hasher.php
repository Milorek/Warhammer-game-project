<?php
// hasher.php

$test_password = 'test123'; // Hasło, którego chcesz użyć do testów

// Użyj bezpiecznej funkcji PHP do hashowania
$hashed_password = password_hash($test_password, PASSWORD_DEFAULT);

echo "Hasło testowe: " . $test_password . "<br>";
echo "Wygenerowany Hash (do wklejenia): " . $hashed_password;

// Po wyświetleniu, skasuj ten plik, by nie pozostawiać go na serwerze!
?>