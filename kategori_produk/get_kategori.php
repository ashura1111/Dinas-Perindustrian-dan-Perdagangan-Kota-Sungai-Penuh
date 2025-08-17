<?php
session_start();
include '../config/koneksi.php';
header('Content-Type: application/json');
error_reporting(0);

try {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        throw new Exception('ID tidak valid');
    }

    $id = (int)$_GET['id'];
    
    $stmt = $conn->prepare("SELECT id_kategori, nama_kategori FROM kategori_produk WHERE id_kategori = ? LIMIT 1");
    if (!$stmt) {
        throw new Exception($conn->error);
    }

    $stmt->bind_param("i", $id);
    
    if (!$stmt->execute()) {
        throw new Exception($stmt->error);
    }

    $result = $stmt->get_result();
    $kategori = $result->fetch_assoc();

    if (!$kategori) {
        throw new Exception('Kategori tidak ditemukan');
    }

    echo json_encode([
        'status' => 'success',
        'data' => $kategori
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>
