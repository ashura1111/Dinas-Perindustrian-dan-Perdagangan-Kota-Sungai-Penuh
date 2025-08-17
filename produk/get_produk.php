<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id_produk = $_GET['id'];
    
    $stmt = $conn->prepare("
        SELECT 
            p.id_produk,
            p.nama_produk,
            p.id_kategori,
            p.foto_produk,
            p.deskripsi,
            p.id_pelaku,
            p.id_jadwal,
            k.nama_kategori
        FROM produk p
        JOIN kategori_produk k ON p.id_kategori = k.id_kategori
        WHERE p.id_produk = ?
    ");
    
    $stmt->bind_param("i", $id_produk);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo json_encode($result->fetch_assoc());
    } else {
        echo json_encode(['error' => 'Produk tidak ditemukan']);
    }
    exit;
}
?>