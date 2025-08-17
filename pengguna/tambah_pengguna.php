<?php
session_start();
include '../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate inputs
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $telpon = trim($_POST['telpon']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'] ?? 'admin'; // Ambil role dari form

    // Input validation
    if (strlen($nama) < 3 || strlen($nama) > 50) {
        echo json_encode(['status' => 'error', 'message' => 'Nama harus antara 3-50 karakter']);
        exit;
    }

    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        echo json_encode(['status' => 'error', 'message' => 'Username tidak valid']);
        exit;
    }

    if (strlen($password) < 8) {
        echo json_encode(['status' => 'error', 'message' => 'Password minimal 8 karakter']);
        exit;
    }

    if (!preg_match('/^[0-9]{10,13}$/', $telpon)) {
        echo json_encode(['status' => 'error', 'message' => 'Format nomor telepon tidak valid']);
        exit;
    }

    // Validasi role
    if (!in_array($role, ['admin', 'pelaku_ikm'])) {
        echo json_encode(['status' => 'error', 'message' => 'Role tidak valid']);
        exit;
    }

    // Remove password hashing
    $password = $_POST['password'];

    // Check if username exists
    $stmt = $conn->prepare("SELECT id_pengguna FROM pengguna WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Username sudah digunakan']);
        exit;
    }

    // Tentukan status berdasarkan role
    if ($role === 'admin') {
        $status = 'active'; // Admin langsung aktif
    } else { // pelaku_ikm
        $status = 'pending'; // Pelaku IKM perlu persetujuan admin
    }
    
    // Insert user with appropriate status
    $stmt = $conn->prepare("INSERT INTO pengguna (nama, alamat, telpon, username, password, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $nama, $alamat, $telpon, $username, $password, $role, $status);

    if ($stmt->execute()) {
        if ($role === 'pelaku_ikm') {
            echo json_encode(['status' => 'success', 'message' => 'Akun pelaku IKM berhasil ditambahkan dengan status pending. Perlu persetujuan admin untuk aktif.']);
        } else {
            echo json_encode(['status' => 'success', 'message' => 'Data pengguna berhasil ditambahkan']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
?>
