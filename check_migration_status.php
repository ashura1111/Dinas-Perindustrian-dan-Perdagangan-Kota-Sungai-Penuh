<?php
include 'config/koneksi.php';

// Cek berapa pelaku IKM yang ada
$stmt_pelaku = $conn->prepare("SELECT COUNT(*) as count FROM pelaku_ikm");
$stmt_pelaku->execute();
$total_pelaku = $stmt_pelaku->get_result()->fetch_assoc()['count'];

// Cek berapa pengguna pelaku IKM yang ada
$stmt_pengguna = $conn->prepare("SELECT COUNT(*) as count FROM pengguna WHERE role = 'pelaku_ikm'");
$stmt_pengguna->execute();
$total_pengguna_ikm = $stmt_pengguna->get_result()->fetch_assoc()['count'];

// Cek detail pelaku IKM dan status pengguna mereka
$stmt_detail = $conn->prepare("
    SELECT 
        p.id_pelaku,
        p.nama_kelompok_usaha,
        p.alamat_usaha,
        p.telpon,
        CASE 
            WHEN u.id_pengguna IS NOT NULL THEN 'Sudah menjadi pengguna'
            ELSE 'Belum menjadi pengguna'
        END as status_pengguna,
        u.username,
        u.status as status_akun
    FROM pelaku_ikm p 
    LEFT JOIN pengguna u ON p.nama_kelompok_usaha = u.nama AND u.role = 'pelaku_ikm'
    ORDER BY p.id_pelaku
");
$stmt_detail->execute();
$detail_data = $stmt_detail->get_result();

echo "<h2>Status Migrasi Pelaku IKM ke Pengguna</h2>";
echo "<p><strong>Total Pelaku IKM:</strong> $total_pelaku</p>";
echo "<p><strong>Total Pengguna Pelaku IKM:</strong> $total_pengguna_ikm</p>";
echo "<p><strong>Belum migrasi:</strong> " . ($total_pelaku - $total_pengguna_ikm) . "</p>";

echo "<table border='1' style='border-collapse: collapse; width: 100%; margin-top: 20px;'>";
echo "<tr style='background-color: #f2f2f2;'>";
echo "<th style='padding: 10px;'>ID</th>";
echo "<th style='padding: 10px;'>Nama Kelompok Usaha</th>";
echo "<th style='padding: 10px;'>Alamat</th>";
echo "<th style='padding: 10px;'>Telepon</th>";
echo "<th style='padding: 10px;'>Status Pengguna</th>";
echo "<th style='padding: 10px;'>Username</th>";
echo "<th style='padding: 10px;'>Status Akun</th>";
echo "</tr>";

while ($row = $detail_data->fetch_assoc()) {
    $bg_color = $row['status_pengguna'] == 'Sudah menjadi pengguna' ? '#e8f5e8' : '#ffe8e8';
    echo "<tr style='background-color: $bg_color;'>";
    echo "<td style='padding: 8px;'>" . $row['id_pelaku'] . "</td>";
    echo "<td style='padding: 8px;'>" . htmlspecialchars($row['nama_kelompok_usaha']) . "</td>";
    echo "<td style='padding: 8px;'>" . htmlspecialchars($row['alamat_usaha']) . "</td>";
    echo "<td style='padding: 8px;'>" . htmlspecialchars($row['telpon']) . "</td>";
    echo "<td style='padding: 8px;'><strong>" . $row['status_pengguna'] . "</strong></td>";
    echo "<td style='padding: 8px;'>" . ($row['username'] ? htmlspecialchars($row['username']) : '-') . "</td>";
    echo "<td style='padding: 8px;'>" . ($row['status_akun'] ? htmlspecialchars($row['status_akun']) : '-') . "</td>";
    echo "</tr>";
}

echo "</table>";
?>
