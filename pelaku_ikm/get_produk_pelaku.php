<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pelaku_ikm') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

include '../config/koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'ID produk tidak valid']);
    exit;
}

try {
    $id_produk = (int)$_GET['id'];
    
    // Ambil data pengguna dari session
    $username = $_SESSION['username'];
    $stmt_user = $conn->prepare("SELECT id_pengguna, nama FROM pengguna WHERE username = ? LIMIT 1");
    $stmt_user->bind_param("s", $username);
    $stmt_user->execute();
    $user = $stmt_user->get_result()->fetch_assoc();
    $id_pengguna = $user['id_pengguna'];
    
    // Ambil id_pelaku dari nama pengguna
    $stmt_pelaku = $conn->prepare("SELECT id_pelaku FROM pelaku_ikm WHERE nama_kelompok_usaha = ?");
    $stmt_pelaku->bind_param("s", $user['nama']);
    $stmt_pelaku->execute();
    $result_pelaku = $stmt_pelaku->get_result();
    
    if ($result_pelaku->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Anda tidak terdaftar sebagai pelaku IKM']);
        exit;
    }
    
    $pelaku = $result_pelaku->fetch_assoc();
    $id_pelaku = $pelaku['id_pelaku'];
    
    // Ambil data produk dengan validasi kepemilikan
    $stmt = $conn->prepare("
        SELECT p.*, k.nama_kategori, j.judul as jadwal_kegiatan 
        FROM produk p 
        LEFT JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
        LEFT JOIN jadwal_kegiatan j ON p.id_jadwal = j.id_jadwal 
        WHERE p.id_produk = ? AND p.id_pelaku = ?
    ");
    $stmt->bind_param("ii", $id_produk, $id_pelaku);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan atau Anda tidak memiliki akses']);
        exit;
    }
    
    $produk = $result->fetch_assoc();
    
    echo json_encode([
        'status' => 'success',
        'data' => $produk
    ]);
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}

$conn->close();
?>
