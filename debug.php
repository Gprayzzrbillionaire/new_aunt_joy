<?php
echo "<h1>Debug Info</h1>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>PHP working: " . phpversion() . "</p>";
echo "<p>Time: " . date('Y-m-d H:i:s') . "</p>";

// Test database connection
try {
    require 'config/db.php';
    $pdo = db();
    echo "<p style='color:green'>✅ Database connection: OK</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Database error: " . $e->getMessage() . "</p>";
}

// List files
echo "<h2>Files in directory:</h2><ul>";
$files = scandir(__DIR__);
foreach ($files as $file) {
    if ($file !== '.' && $file !== '..') {
        echo "<li>$file</li>";
    }
}
echo "</ul>";
?>