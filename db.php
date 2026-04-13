<?php
// db.php - Database connection setup for Laragon
$host = 'localhost';
$dbname = 'web_cty_db';
$username = 'root';
$password = ''; // Default password for Laragon's MySQL is empty

try {
    // Create direct connection to the server first to ensure DB exists
    $pdo_setup = new PDO("mysql:host=$host;charset=utf8", $username, $password);
    $pdo_setup->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if database exists, if not, it should be created via schema.sql manually 
    // or we can attempt to create it here for convenience.
    $pdo_setup->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8 COLLATE utf8_general_ci;");

    // Now connect to the specific database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Configure PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    // Log the error and show a user-friendly message
    error_log("Database Connection Error: " . $e->getMessage());
    die("Hệ thống hiện đang bảo trì. Vui lòng quay lại sau.");
}
?>
