<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pelaku_ikm') {
    echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Validasi input
        if (empty($_POST['nama_produk'])) {
            throw new Exception('Nama produk harus diisi');
        }
        if (empty($_POST['id_kategori'])) {
            throw new Exception('Kategori harus dipilih');
        }
        if (empty($_POST['deskripsi'])) {
            throw new Exception('Deskripsi harus diisi');
        }
        if (empty($_POST['id_pelaku'])) {
            throw new Exception('ID pelaku tidak valid');
        }

        // Validasi upload foto
        if (!isset($_FILES['foto_produk']) || $_FILES['foto_produk']['error'] != 0) {
            throw new Exception('Foto produk harus diupload');
        }

        // Validasi tipe file
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $file_type = $_FILES['foto_produk']['type'];
        if (!in_array($file_type, $allowed_types)) {
            throw new Exception('Format file tidak didukung. Gunakan JPG, PNG, atau GIF');
        }

        // Validasi ukuran file (maksimal 5MB)
        if ($_FILES['foto_produk']['size'] > 5000000) {
            throw new Exception('Ukuran file terlalu besar. Maksimal 5MB');
        }

        // Upload foto
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_extension = pathinfo($_FILES['foto_produk']['name'], PATHINFO_EXTENSION);
        $foto_produk = 'uploads/' . time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', pathinfo($_FILES['foto_produk']['name'], PATHINFO_FILENAME)) . '.' . $file_extension;
        
        if (!move_uploaded_file($_FILES['foto_produk']['tmp_name'], '../' . $foto_produk)) {
            throw new Exception('Gagal mengupload foto');
        }

        // Simpan data produk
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
            // Hapus file yang sudah diupload jika gagal simpan ke database
            if (file_exists('../' . $foto_produk)) {
                unlink('../' . $foto_produk);
            }
            throw new Exception('Gagal menyimpan data: ' . $stmt->error);
        }

        $stmt->close();
        echo json_encode(['status' => 'success', 'message' => 'Produk berhasil ditambahkan']);

    } catch (Exception $e) {
        // Hapus file yang sudah diupload jika terjadi error
        if (isset($foto_produk) && file_exists('../' . $foto_produk)) {
            unlink('../' . $foto_produk);
        }
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
} else {
    echo json_encode(['status' => 'error', 'message' => 'Method tidak diizinkan']);
    exit;
}
?>
