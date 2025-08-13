<?php
require_once '../config/database.php';

// This is a one-time setup script to create the first admin
// After creating the admin, you should remove or secure this file

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = 'admin';
    $email = 'admin@example.com';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$username, $email, $password]);
        echo "Admin created successfully!";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <form method="POST">
        <button type="submit">Create Admin</button>
    </form>
</body>
</html>