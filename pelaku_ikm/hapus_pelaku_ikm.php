<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

try {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        throw new Exception('ID tidak valid');
    }

    $id_pelaku = $_GET['id'];

    // Check if pelaku_ikm has related products
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM produk WHERE id_pelaku = ?");
    $stmt->bind_param("i", $id_pelaku);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['count'];

    if ($count > 0) {
        throw new Exception('Pelaku IKM tidak dapat dihapus karena memiliki produk terkait');
    }

    // Delete pelaku_ikm
    $stmt = $conn->prepare("DELETE FROM pelaku_ikm WHERE id_pelaku = ?");
    $stmt->bind_param("i", $id_pelaku);
    
    if (!$stmt->execute()) {
        throw new Exception('Gagal menghapus data: ' . $stmt->error);
    }

    echo json_encode(['status' => 'success', 'message' => 'Data pelaku IKM berhasil dihapus']);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>