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

    if ($id == $_SESSION['id_pengguna']) {
        throw new Exception('Tidak dapat menghapus akun sendiri');
    }

    $stmt = $conn->prepare("DELETE FROM pengguna WHERE id_pengguna = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Data pengguna berhasil dihapus'
        ]);
    } else {
        throw new Exception('Gagal menghapus data');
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
