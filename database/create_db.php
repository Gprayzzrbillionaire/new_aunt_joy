<?php
$host = 'localhost';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS new_aunt_joy_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE new_aunt_joy_db");
    
    // Create tables
    $sql = file_get_contents('database_corrected.sql');
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement) && !preg_match('/^(CREATE DATABASE|USE)/', $statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "Database created successfully!";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>