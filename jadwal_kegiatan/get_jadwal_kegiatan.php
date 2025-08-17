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
    
    $stmt = $conn->prepare("SELECT id_jadwal, judul, penyelenggara, waktu_mulai, waktu_berakhir 
                           FROM jadwal_kegiatan WHERE id_jadwal = ?");
    $stmt->bind_param("i", $id_jadwal);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        // Format dates for datetime-local input
        $data['waktu_mulai'] = date('Y-m-d\TH:i', strtotime($data['waktu_mulai']));
        $data['waktu_berakhir'] = date('Y-m-d\TH:i', strtotime($data['waktu_berakhir']));
        echo json_encode($data);
    } else {
        echo json_encode(['error' => 'Data tidak ditemukan']);
    }
    $stmt->close();
    exit;
}
?>
