<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['admin_id'])) {
    die('Unauthorized');
}

if(!isset($_GET['id'])) {
    die('Invalid request');
}

$user_id = (int)$_GET['id'];

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if(!$user) {
    die('User not found');
}

// Get user's order