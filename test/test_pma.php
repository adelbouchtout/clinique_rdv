<?php
// Tester si phpMyAdmin est accessible
$url = "http://localhost/phpmyadmin/";
$headers = @get_headers($url);

if ($headers && strpos($headers[0], '200')) {
    echo "✅ phpMyAdmin est accessible : <a href='$url'>Clique ici</a>";
} else {
    echo "❌ phpMyAdmin non accessible directement.<br>";
    echo "Utilise plutôt la ligne de commande :<br>";
    echo "1. Ouvre XAMPP Shell<br>";
    echo "2. Tape: <code>mysql -u root</code><br>";
    echo "3. Puis: <code>USE clinique_rdv; SHOW TABLES;</code>";
}
?>