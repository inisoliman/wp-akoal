<?php
// Script to export quotes_db.db to JSON

$db_path = __DIR__ . '/extracted_apk/assets/quotes_db.db';
$json_path = __DIR__ . '/quotes_data.json';

if (!file_exists($db_path)) {
    die("Database not found at: $db_path");
}

try {
    $pdo = new PDO("sqlite:$db_path");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch all quotes
    $stmt = $pdo->query("SELECT title, quote, img FROM quotes");
    $quotes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Clean up image paths
    foreach ($quotes as &$quote) {
        $quote['img'] = basename($quote['img']); // Keep only filename (e.g., ath.jpg)
    }

    // Save to JSON
    $json_data = json_encode($quotes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if (file_put_contents($json_path, $json_data)) {
        echo "Successfully exported " . count($quotes) . " quotes to $json_path";
    } else {
        echo "Failed to write JSON file.";
    }

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
