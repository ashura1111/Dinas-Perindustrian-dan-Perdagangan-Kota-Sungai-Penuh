<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

try {
    if (!isset($_GET['id'])) {
        throw new Exception('ID produk tidak ditemukan');
    }

    $id_produk = $_GET['id'];
    
    // Get photo path before deleting
    $stmt = $conn->prepare("SELECT foto_produk FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id_produk);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {
        throw new Exception('Produk tidak ditemukan');
    }

    // Delete the product
    $stmt = $conn->prepare("DELETE FROM produk WHERE id_produk = ?");
    $stmt->bind_param("i", $id_produk);

    if (!$stmt->execute()) {
        throw new Exception('Gagal menghapus produk');
    }

    // Delete photo file if exists
    if (!empty($product['foto_produk']) && file_exists('../' . $product['foto_produk'])) {
        unlink('../' . $product['foto_produk']);
    }
    
    echo json_encode(['status' => 'success', 'message' => 'Produk berhasil dihapus']);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>