<?php
session_start();
include '../config/koneksi.php';
header('Content-Type: application/json; charset=utf-8');

try {
    // Validate session
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        throw new Exception('Unauthorized access');
    }

    // Validate ID
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        throw new Exception('ID tidak valid');
    }

    $id = (int)$_GET['id'];
    
    // Get user data
    $stmt = $conn->prepare("SELECT * FROM pengguna WHERE id_pengguna = ? LIMIT 1");
    if (!$stmt) {
        throw new Exception($conn->error);
    }

    $stmt->bind_param("i", $id);
    
    if (!$stmt->execute()) {
        throw new Exception($stmt->error);
    }

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        throw new Exception('Data pengguna tidak ditemukan');
    }

    // Remove sensitive data
    unset($user['password']);

    echo json_encode([
        'status' => 'success',
        'data' => $user
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    if (isset($conn)) {
        $conn->close();
    }
}
?>