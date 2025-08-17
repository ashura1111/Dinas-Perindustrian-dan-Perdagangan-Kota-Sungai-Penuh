<?php
// Script untuk menambahkan pengguna existing yang role pelaku_ikm ke tabel pelaku_ikm
// Jalankan sekali saja untuk data yang sudah ada

include 'config/koneksi.php';

// Ambil semua pengguna dengan role pelaku_ikm yang belum ada di tabel pelaku_ikm
$sql = "SELECT p.id_pengguna, p.nama, p.alamat, p.telpon 
        FROM pengguna p 
        LEFT JOIN pelaku_ikm pi ON p.nama = pi.nama_kelompok_usaha 
        WHERE p.role = 'pelaku_ikm' 
        AND pi.id_pelaku IS NULL";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h3>Migrating existing users to pelaku_ikm table...</h3>";
    
    $count = 0;
    while($row = $result->fetch_assoc()) {
        // Insert ke tabel pelaku_ikm
        $stmt = $conn->prepare("INSERT INTO pelaku_ikm (nama_kelompok_usaha, nib, alamat_usaha, telpon) VALUES (?, '', ?, ?)");
        $stmt->bind_param("sss", $row['nama'], $row['alamat'], $row['telpon']);
        
        if ($stmt->execute()) {
            echo "✓ Berhasil menambahkan: " . htmlspecialchars($row['nama']) . "<br>";
            $count++;
        } else {
            echo "✗ Gagal menambahkan: " . htmlspecialchars($row['nama']) . " - Error: " . $stmt->error . "<br>";
        }
        $stmt->close();
    }
    
    echo "<br><strong>Total data yang berhasil dimigasi: {$count}</strong>";
} else {
    echo "Tidak ada data pengguna yang perlu dimigasi.";
}

$conn->close();
?>
