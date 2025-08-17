<?php
// Script untuk menambahkan jadwal default jika belum ada
include '../config/koneksi.php';

// Cek apakah sudah ada record dengan id_jadwal = 6
$check = $conn->prepare("SELECT COUNT(*) as count FROM jadwal_kegiatan WHERE id_jadwal = 6");
$check->execute();
$result = $check->get_result()->fetch_assoc();

if ($result['count'] == 0) {
    // Insert record default
    $stmt = $conn->prepare("INSERT INTO jadwal_kegiatan (id_jadwal, judul, penyelenggara, waktu_mulai, waktu_berakhir) VALUES (6, 'Tidak Ada Jadwal', 'Sistem', '1970-01-01 00:00:00', '1970-01-01 00:00:00')");
    
    if ($stmt->execute()) {
        echo "Record default berhasil ditambahkan.\n";
    } else {
        echo "Gagal menambahkan record default: " . $stmt->error . "\n";
    }
} else {
    echo "Record default sudah ada.\n";
}

$conn->close();
?>
