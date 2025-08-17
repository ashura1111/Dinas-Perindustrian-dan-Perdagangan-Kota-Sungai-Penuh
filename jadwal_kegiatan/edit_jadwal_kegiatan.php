<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_jadwal = $_POST['id_jadwal'];
    $judul = $_POST['judul'];
    $penyelenggara = $_POST['penyelenggara'];
    $waktu_mulai = $_POST['waktu_mulai'];
    $waktu_berakhir = $_POST['waktu_berakhir'];

    $stmt = $conn->prepare("UPDATE jadwal_kegiatan SET judul=?, penyelenggara=?, waktu_mulai=?, waktu_berakhir=? WHERE id_jadwal=?");
    $stmt->bind_param("ssssi", $judul, $penyelenggara, $waktu_mulai, $waktu_berakhir, $id_jadwal);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Jadwal kegiatan berhasil diperbarui']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
    }
    $stmt->close();
    exit;
}
?>
