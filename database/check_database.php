<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=new_aunt_joy_db", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
    echo "✅ Database 'new_aunt_joy_db' exists with tables:\n";
    foreach ($tables as $table) {
        $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "- $table ($count records)\n";
    }
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>