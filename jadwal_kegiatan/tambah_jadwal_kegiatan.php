<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $judul = $_POST['judul'];
        $penyelenggara = $_POST['penyelenggara'];
        $waktu_mulai = $_POST['waktu_mulai'];
        $waktu_berakhir = $_POST['waktu_berakhir'];

        $stmt = $conn->prepare("INSERT INTO jadwal_kegiatan (judul, penyelenggara, waktu_mulai, waktu_berakhir) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $penyelenggara, $waktu_mulai, $waktu_berakhir);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Jadwal kegiatan berhasil ditambahkan']);
        } else {
            throw new Exception($stmt->error);
        }
        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}
$conn->close();
?>
