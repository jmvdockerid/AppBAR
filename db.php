<?php
// Database instellingen (pas de gebruikersnaam aan als die afwijkt)
$host = 'localhost';
$dbname = 'AppBAR';
$username = 'AppBAR';
$password = 'wachtwoord-db';

try {
    // Verbinding opzetten via PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Zorg dat eventuele fouten netjes als uitzondering worden gemeld
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Zorg dat gegevens standaard als overzichtelijke array worden opgehaald
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Stop het script en toon een foutmelding als de verbinding mislukt
    die("Databaseverbinding mislukt: " . $e->getMessage());
}
?>

