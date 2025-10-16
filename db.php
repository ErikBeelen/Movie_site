<?php
define('DB_SERVER', 'localhost');    // Je database server (meestal 'localhost')
define('DB_USERNAME', 'bit_academy');       // Je database gebruikersnaam
define('DB_PASSWORD', 'bit_academy');           // Je database wachtwoord
define('DB_NAME', 'explosive_cinema'); // Je database naam


// Maak de databaseverbinding
function getDbConnection() {
    // Maakt de verbinding met de MySQL database
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    // Controleert of de verbinding gelukt is
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
?>
