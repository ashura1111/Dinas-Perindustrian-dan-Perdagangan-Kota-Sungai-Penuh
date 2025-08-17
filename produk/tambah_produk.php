<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        if (!isset($_FILES['foto_produk']) || $_FILES['foto_produk']['error'] != 0) {
            throw new Exception('Foto produk harus diupload');
        }

        $foto_produk = 'uploads/' . time() . '_' . basename($_FILES['foto_produk']['name']);
        
        if (!move_uploaded_file($_FILES['foto_produk']['tmp_name'], '../' . $foto_produk)) {
            throw new Exception('Gagal mengupload foto');
        }

        $id_jadwal = !empty($_POST['id_jadwal']) ? $_POST['id_jadwal'] : 6;

        $stmt = $conn->prepare("INSERT INTO produk (nama_produk, id_kategori, foto_produk, deskripsi, id_pelaku, id_jadwal) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissii", 
            $_POST['nama_produk'], 
            $_POST['id_kategori'], 
            $foto_produk, 
            $_POST['deskripsi'], 
            $_POST['id_pelaku'], 
            $id_jadwal
        );
        
        if (!$stmt->execute()) {
            throw new Exception('Gagal menyimpan data: ' . $stmt->error);
        }

        echo json_encode(['status' => 'success', 'message' => 'Produk berhasil ditambahkan']);

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>
