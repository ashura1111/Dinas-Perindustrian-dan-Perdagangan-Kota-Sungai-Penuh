<?php
session_start();
header('Content-Type: application/json');

// Cek apakah user adalah admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Akses ditolak. Hanya admin yang dapat melakukan aksi ini.'
    ]);
    exit;
}

require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $action = $_POST['action'] ?? '';

    if (empty($id) || empty($action)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data tidak lengkap.'
        ]);
        exit;
    }

    // Validasi action
    if (!in_array($action, ['approve', 'reject'])) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Aksi tidak valid.'
        ]);
        exit;
    }

    // Tentukan status baru
    $newStatus = ($action === 'approve') ? 'active' : 'rejected';
    $actionText = ($action === 'approve') ? 'disetujui' : 'ditolak';

    try {
        // Update status pengguna
        $stmt = $conn->prepare("UPDATE pengguna SET status = ? WHERE id_pengguna = ? AND role = 'pelaku_ikm'");
        $stmt->bind_param("si", $newStatus, $id);

        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                echo json_encode([
                    'status' => 'success',
                    'message' => "Akun pelaku IKM berhasil {$actionText}."
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Pengguna tidak ditemukan atau bukan pelaku IKM.'
                ]);
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal mengupdate status: ' . $stmt->error
            ]);
        }

        $stmt->close();
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
        ]);
    }

    $conn->close();
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Metode tidak diizinkan.'
    ]);
}
?>
