<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');
error_reporting(0);

try {
    if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
        throw new Exception('ID tidak valid');
    }

    $id = (int)$_POST['id'];
    $nama_kategori = trim($_POST['nama_kategori']);

    if (empty($nama_kategori)) {
        throw new Exception('Nama kategori tidak boleh kosong');
    }

    $stmt = $conn->prepare("UPDATE kategori_produk SET nama_kategori = ? WHERE id_kategori = ?");
    $stmt->bind_param("si", $nama_kategori, $id);

    if (!$stmt->execute()) {
        throw new Exception('Gagal memperbarui kategori');
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Kategori berhasil diperbarui'
    ]);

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
