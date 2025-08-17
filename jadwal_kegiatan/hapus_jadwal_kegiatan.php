<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id_jadwal = $_GET['id'];

    // Check if jadwal has related products
    $check = $conn->prepare("SELECT COUNT(*) as count FROM produk WHERE id_jadwal = ?");
    $check->bind_param("i", $id_jadwal);
    $check->execute();
    $result = $check->get_result();
    $count = $result->fetch_assoc()['count'];

    if ($count > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Jadwal tidak dapat dihapus karena masih memiliki produk terkait'
        ]);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM jadwal_kegiatan WHERE id_jadwal = ?");
    $stmt->bind_param("i", $id_jadwal);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Jadwal kegiatan berhasil dihapus']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
    exit;
}
?>