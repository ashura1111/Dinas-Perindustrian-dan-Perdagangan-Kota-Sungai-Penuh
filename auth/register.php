<?php
session_start();
header('Content-Type: application/json');
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check (opsional, jika ingin lebih aman)
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode(['status' => 'error', 'message' => 'Token tidak valid']);
        exit;
    }

    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $telpon = trim($_POST['telpon'] ?? '');
    $nib = trim($_POST['nib'] ?? ''); // Tambahkan field NIB
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = 'pelaku_ikm';

    // Validasi
    if (strlen($nama) < 3 || strlen($nama) > 50) {
        echo json_encode(['status' => 'error', 'message' => 'Nama harus antara 3-50 karakter']);
        exit;
    }
    if (empty($alamat)) {
        echo json_encode(['status' => 'error', 'message' => 'Alamat wajib diisi']);
        exit;
    }
    if (!preg_match('/^[0-9]{1,15}$/', $telpon)) {
        echo json_encode(['status' => 'error', 'message' => 'Format nomor telepon tidak valid (hanya angka, maksimal 15 digit)']);
        exit;
    }
    if (!preg_match('/^[a-zA-Z0-9_-]{3,20}$/', $username)) {
        echo json_encode(['status' => 'error', 'message' => 'Username tidak valid']);
        exit;
    }
    if (strlen($password) < 8) {
        echo json_encode(['status' => 'error', 'message' => 'Password minimal 8 karakter']);
        exit;
    }

    // Cek username sudah ada
    $stmt = $conn->prepare("SELECT id_pengguna FROM pengguna WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Username sudah digunakan']);
        exit;
    }
    $stmt->close();

    // Simpan ke database dengan status pending untuk pelaku_ikm
    $status = 'pending'; // Default status untuk pelaku_ikm yang baru mendaftar
    
    // Begin transaction
    $conn->begin_transaction();
    
    try {
        // Insert ke tabel pengguna
        $stmt = $conn->prepare("INSERT INTO pengguna (nama, alamat, telpon, username, password, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $nama, $alamat, $telpon, $username, $password, $role, $status);
        
        if (!$stmt->execute()) {
            throw new Exception('Gagal menyimpan data pengguna: ' . $stmt->error);
        }
        
        // Dapatkan ID pengguna yang baru saja dibuat
        $id_pengguna = $conn->insert_id;
        $stmt->close();
        
        // Insert ke tabel pelaku_ikm dengan data dari pendaftaran
        // Nama kelompok usaha diambil dari nama pengguna, NIB dari form pendaftaran
        $stmt2 = $conn->prepare("INSERT INTO pelaku_ikm (nama_kelompok_usaha, nib, alamat_usaha, telpon) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("ssss", $nama, $nib, $alamat, $telpon);
        
        if (!$stmt2->execute()) {
            throw new Exception('Gagal menyimpan data pelaku IKM: ' . $stmt2->error);
        }
        
        $stmt2->close();
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode(['status' => 'success', 'message' => 'Pendaftaran berhasil! Akun Anda sedang menunggu persetujuan admin. Anda akan dapat login setelah admin menyetujui akun Anda.']);
        
    } catch (Exception $e) {
        // Rollback transaction jika ada error
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => 'Gagal mendaftar: ' . $e->getMessage()]);
    }
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Metode tidak diizinkan']);
}
?>
