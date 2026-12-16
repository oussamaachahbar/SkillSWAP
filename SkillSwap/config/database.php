
<?php

$dbHost = 'localhost';
$dbPort = '3306';
$dbName = 'skillswap';
$dbUser = 'root';
$dbPassword = '';

try {
    $db = new PDO(
        "mysql:host=$dbHost;port=$dbPort;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    die('Database connection error.');
}
