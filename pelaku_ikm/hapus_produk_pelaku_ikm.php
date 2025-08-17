<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pelaku_ikm') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE' && !isset($_GET['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed or ID not provided']);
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
    
    if ($id_produk <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'ID produk tidak valid']);
        exit;
    }
    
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
    
    // Ambil data produk untuk validasi kepemilikan dan mendapatkan path foto
    $stmt_check = $conn->prepare("SELECT foto_produk FROM produk WHERE id_produk = ? AND id_pelaku = ?");
    $stmt_check->bind_param("ii", $id_produk, $id_pelaku);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan atau Anda tidak memiliki akses']);
        exit;
    }
    
    $product = $result_check->fetch_assoc();
    $foto_produk_path = $product['foto_produk'];
    
    // Hapus produk dari database
    $stmt_delete = $conn->prepare("DELETE FROM produk WHERE id_produk = ? AND id_pelaku = ?");
    $stmt_delete->bind_param("ii", $id_produk, $id_pelaku);
    
    if ($stmt_delete->execute()) {
        // Hapus file foto jika ada
        if ($foto_produk_path && file_exists('../' . $foto_produk_path)) {
            unlink('../' . $foto_produk_path);
        }
        
        echo json_encode(['status' => 'success', 'message' => 'Produk berhasil dihapus']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus produk: ' . $stmt_delete->error]);
    }
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}

$conn->close();
?>
