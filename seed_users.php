<?php
require 'db_connect.php';

try {
    // 1. Create the Users table if it doesn't exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('receptionist', 'security', 'admin') NOT NULL
    )");
    echo "Table 'users' checked/created successfully.<br>";

    // 2. Insert Default Users
    $users = [
        ['reception', '1234', 'receptionist'],
        ['security', '1234', 'security'],
        ['admin', '1234', 'admin']
    ];

    foreach ($users as $user) {
        $username = $user[0];
        $password = password_hash($user[1], PASSWORD_DEFAULT);
        $role = $user[2];

        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE password = VALUES(password)");
        $stmt->execute([$username, $password, $role]);
        echo "User '$username' created/updated.<br>";
    }
    echo "All default users setup complete.";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
