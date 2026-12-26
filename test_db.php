<?php
require __DIR__ . '/config.php';

try {
    $count = $pdo->query("SELECT COUNT(*) FROM record_data")->fetchColumn();
    $items = $pdo->query("SELECT COUNT(*) FROM library_items")->fetchColumn();
    echo "✅ DB connected!<br>";
    echo "record_data rows: $count<br>";
    echo "library_items rows: $items<br>";
} catch (Throwable $e) {
    echo "❌ Error: " . $e->getMessage();
}