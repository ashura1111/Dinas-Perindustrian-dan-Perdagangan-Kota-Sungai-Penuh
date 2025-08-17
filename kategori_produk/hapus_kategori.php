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
    
    // Check if category is being used in products
    $check = $conn->prepare("SELECT COUNT(*) as count FROM produk WHERE id_kategori = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();
    $count = $result->fetch_assoc()['count'];

    if ($count > 0) {
        throw new Exception('Kategori tidak dapat dihapus karena sedang digunakan oleh produk');
    }

    $stmt = $conn->prepare("DELETE FROM kategori_produk WHERE id_kategori = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Kategori berhasil dihapus'
        ]);
    } else {
        throw new Exception('Gagal menghapus kategori');
    }

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>
