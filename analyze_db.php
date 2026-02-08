<?php
// Script to analyze the quotes_db.db SQLite database

$db_path = __DIR__ . '/extracted_apk/assets/quotes_db.db';

if (!file_exists($db_path)) {
    die("Database not found at: $db_path");
}

try {
    $pdo = new PDO("sqlite:$db_path");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== DATABASE TABLES ===\n\n";
    
    // Get all tables
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($tables as $table) {
        echo "TABLE: $table\n";
        echo str_repeat("-", 50) . "\n";
        
        // Get table schema
        $schema = $pdo->query("PRAGMA table_info($table)")->fetchAll(PDO::FETCH_ASSOC);
        echo "COLUMNS:\n";
        foreach ($schema as $col) {
            echo "  - {$col['name']} ({$col['type']})\n";
        }
        
        // Count rows
        $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "ROW COUNT: $count\n";
        
        // Show sample data (first 3 rows)
        echo "SAMPLE DATA:\n";
        $sample = $pdo->query("SELECT * FROM $table LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($sample as $i => $row) {
            echo "  Row " . ($i + 1) . ":\n";
            foreach ($row as $key => $value) {
                $display = strlen($value) > 100 ? substr($value, 0, 100) . "..." : $value;
                echo "    $key: $display\n";
            }
        }
        echo "\n\n";
    }
    
    echo "=== ANALYSIS COMPLETE ===\n";
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
