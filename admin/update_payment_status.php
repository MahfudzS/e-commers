<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    die('Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $order_id = $_POST['order_id'];
        $payment_status = $_POST['payment_status'];

        // Begin transaction
        $pdo->beginTransaction();

        // Update payment_details first (trigger will update orders table)
        $stmt = $pdo->prepare("
            UPDATE payment_details 
            SET payment_status = ?,
                updated_at = CURRENT_TIMESTAMP
            WHERE order_id = ?
        ");
        $stmt->execute([$payment_status, $order_id]);

        // If no payment details exist (e.g., for COD orders)
        if ($stmt->rowCount() === 0) {
            // Update orders table directly
            $stmt = $pdo->prepare("
                UPDATE orders 
                SET payment_status = ?,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            $stmt->execute([$payment_status, $order_id]);
        }

        $pdo->commit();
        
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}