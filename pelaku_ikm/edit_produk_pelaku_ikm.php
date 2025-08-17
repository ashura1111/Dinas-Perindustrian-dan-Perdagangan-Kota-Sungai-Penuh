<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pelaku_ikm') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

try {
    $id_produk = (int)$_POST['id_produk'];
    $nama_produk = trim($_POST['nama_produk']);
    $id_kategori = (int)$_POST['id_kategori'];
    $deskripsi = trim($_POST['deskripsi']);
    // Gunakan 6 sebagai default jika jadwal kosong (ID record default di tabel jadwal_kegiatan)
    $id_jadwal = !empty($_POST['id_jadwal']) ? (int)$_POST['id_jadwal'] : 6;
    
    // Ambil data pengguna dari session
    $username = $_SESSION['username'];
    $stmt_user = $conn->prepare("SELECT id_pengguna, nama FROM pengguna WHERE username = ? LIMIT 1");
    $stmt_user->bind_param("s", $username);
    $stmt_user->execute();
    $user = $stmt_user->get_result()->fetch_assoc();
    $id_pengguna = $user['id_pengguna'];
    
    // Validasi input
    if (empty($nama_produk) || empty($deskripsi) || $id_kategori <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Nama produk, deskripsi, dan kategori wajib diisi']);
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
    
    // Validasi kepemilikan produk
    $stmt_check = $conn->prepare("SELECT foto_produk FROM produk WHERE id_produk = ? AND id_pelaku = ?");
    $stmt_check->bind_param("ii", $id_produk, $id_pelaku);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Produk tidak ditemukan atau Anda tidak memiliki akses']);
        exit;
    }
    
    $current_product = $result_check->fetch_assoc();
    $foto_produk_path = $current_product['foto_produk'];
    
    // Handle file upload jika ada file baru
    if (isset($_FILES['foto_produk']) && $_FILES['foto_produk']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($_FILES['foto_produk']['type'], $allowed_types)) {
            echo json_encode(['status' => 'error', 'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF']);
            exit;
        }
        
        if ($_FILES['foto_produk']['size'] > $max_size) {
            echo json_encode(['status' => 'error', 'message' => 'Ukuran file terlalu besar. Maksimal 5MB']);
            exit;
        }
        
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_extension = pathinfo($_FILES['foto_produk']['name'], PATHINFO_EXTENSION);
        $new_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($_FILES['foto_produk']['name'], PATHINFO_FILENAME)) . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['foto_produk']['tmp_name'], $upload_path)) {
            // Hapus foto lama jika ada
            if ($foto_produk_path && file_exists('../' . $foto_produk_path)) {
                unlink('../' . $foto_produk_path);
            }
            $foto_produk_path = 'uploads/' . $new_filename;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupload file']);
            exit;
        }
    }
    
    // Update produk
    $stmt = $conn->prepare("UPDATE produk SET nama_produk = ?, id_kategori = ?, foto_produk = ?, deskripsi = ?, id_jadwal = ? WHERE id_produk = ? AND id_pelaku = ?");
    $stmt->bind_param("sissiii", $nama_produk, $id_kategori, $foto_produk_path, $deskripsi, $id_jadwal, $id_produk, $id_pelaku);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Produk berhasil diperbarui']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui produk: ' . $stmt->error]);
    }
    
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}

$conn->close();
?>
