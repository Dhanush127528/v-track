<?php
require 'db_connect.php';

try {
    // Attempt to query the database to ensure connection is real
    $stmt = $pdo->query("SELECT DATABASE()");
    $dbName = $stmt->fetchColumn();
    
    echo "<div style='font-family: sans-serif; padding: 20px; background: #dcfce7; color: #166534; border: 1px solid #22c55e; border-radius: 8px;'>";
    echo "<h1>✅ Database Connected Successfully!</h1>";
    echo "<p>Connected to database: <strong>$dbName</strong></p>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div style='font-family: sans-serif; padding: 20px; background: #fee2e2; color: #991b1b; border: 1px solid #ef4444; border-radius: 8px;'>";
    echo "<h1>❌ Connection Failed</h1>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    echo "</div>";
}
?>
