<?php
session_start();
include '../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori = trim($_POST['nama_kategori']);
    
    if (empty($nama_kategori)) {
        echo json_encode(['status' => 'error', 'message' => 'Nama kategori tidak boleh kosong']);
        exit;
    }

    if (strlen($nama_kategori) > 50) {
        echo json_encode(['status' => 'error', 'message' => 'Nama kategori terlalu panjang']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO kategori_produk (nama_kategori) VALUES (?)");
    $stmt->bind_param("s", $nama_kategori);

    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Kategori produk berhasil ditambahkan'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menambahkan kategori'
        ]);
    }

    $stmt->close();
    $conn->close();
}
?>
