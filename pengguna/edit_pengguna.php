<?php
session_start();
include '../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
        exit;
    }

    $id = (int)$_POST['id'];
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $telpon = trim($_POST['telpon']);
    $username = trim($_POST['username']);
    $password = !empty($_POST['password']) ? trim($_POST['password']) : null;
    $role = $_POST['role'] ?? 'admin';
    $status = $_POST['status'] ?? 'active';

    // Basic validation
    if (empty($nama) || empty($alamat) || empty($telpon) || empty($username)) {
        echo json_encode(['status' => 'error', 'message' => 'Semua field harus diisi']);
        exit;
    }

    // Validasi format telepon (maksimal 15 digit)
    if (!preg_match('/^[0-9]{1,15}$/', $telpon)) {
        echo json_encode(['status' => 'error', 'message' => 'Format nomor telepon tidak valid (hanya angka, maksimal 15 digit)']);
        exit;
    }

    // Validasi role
    if (!in_array($role, ['admin', 'pelaku_ikm'])) {
        echo json_encode(['status' => 'error', 'message' => 'Role tidak valid']);
        exit;
    }

    // Validasi status
    if (!in_array($status, ['active', 'pending', 'rejected'])) {
        echo json_encode(['status' => 'error', 'message' => 'Status tidak valid']);
        exit;
    }

    // Pastikan admin selalu memiliki status active
    if ($role === 'admin') {
        $status = 'active';
    }

    try {
        // Check if user exists
        $stmt = $conn->prepare("SELECT id_pengguna FROM pengguna WHERE id_pengguna = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            throw new Exception('Pengguna tidak ditemukan');
        }

        // Check username uniqueness
        $stmt = $conn->prepare("SELECT id_pengguna FROM pengguna WHERE username = ? AND id_pengguna != ?");
        $stmt->bind_param("si", $username, $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception('Username sudah digunakan');
        }

        // Update user data
        if ($password !== null) {
            $sql = "UPDATE pengguna SET nama=?, alamat=?, telpon=?, username=?, password=?, role=?, status=? WHERE id_pengguna=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssi", $nama, $alamat, $telpon, $username, $password, $role, $status, $id);
        } else {
            $sql = "UPDATE pengguna SET nama=?, alamat=?, telpon=?, username=?, role=?, status=? WHERE id_pengguna=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssi", $nama, $alamat, $telpon, $username, $role, $status, $id);
        }

        if (!$stmt->execute()) {
            throw new Exception('Gagal memperbarui data');
        }

        if ($stmt->affected_rows === 0) {
            throw new Exception('Tidak ada perubahan data');
        }

        // Pesan berhasil dengan informasi status
        $message = 'Data pengguna berhasil diperbarui';
        if ($role === 'pelaku_ikm') {
            if ($status === 'active') {
                $message .= '. Akun pelaku IKM telah diaktifkan dan dapat login.';
            } elseif ($status === 'pending') {
                $message .= '. Akun pelaku IKM menunggu persetujuan.';
            } elseif ($status === 'rejected') {
                $message .= '. Akun pelaku IKM telah ditolak dan tidak dapat login.';
            }
        }

        echo json_encode([
            'status' => 'success',
            'message' => $message
        ]);

    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        $conn->close();
    }
}
?>
