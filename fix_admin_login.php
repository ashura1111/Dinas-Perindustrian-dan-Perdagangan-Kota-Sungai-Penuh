<?php
require_once 'config/koneksi.php';

echo "<h2>Memperbaiki Database untuk Login Admin</h2>";

// 1. Cek apakah kolom status ada
$result = $conn->query("SHOW COLUMNS FROM pengguna LIKE 'status'");
if ($result && $result->num_rows > 0) {
    echo "✅ Kolom status sudah ada<br>";
} else {
    echo "⚠️ Kolom status belum ada, menambahkan...<br>";
    
    // Tambahkan kolom status
    $sql = "ALTER TABLE pengguna ADD COLUMN status ENUM('active', 'pending', 'rejected') NOT NULL DEFAULT 'active'";
    if ($conn->query($sql)) {
        echo "✅ Kolom status berhasil ditambahkan<br>";
    } else {
        echo "❌ Error menambahkan kolom status: " . $conn->error . "<br>";
    }
}

// 2. Update semua admin untuk memastikan mereka active
echo "<br>🔧 Mengupdate status admin...<br>";
$sql = "UPDATE pengguna SET status = 'active' WHERE role = 'admin'";
if ($conn->query($sql)) {
    $affected = $conn->affected_rows;
    echo "✅ Status admin updated: $affected record(s) affected<br>";
} else {
    echo "❌ Error updating admin status: " . $conn->error . "<br>";
}

// 3. Tampilkan semua admin setelah update
echo "<br><h3>Data Admin Setelah Update:</h3>";
$result = $conn->query("SELECT id_pengguna, nama, username, password, role, status FROM pengguna WHERE role = 'admin'");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Username</th><th>Password</th><th>Role</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id_pengguna']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['password']) . "</td>";
        echo "<td>" . htmlspecialchars($row['role']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    if ($result->num_rows == 0) {
        echo "<br>⚠️ Tidak ada admin yang ditemukan. Membuat admin default...<br>";
        
        // Buat admin default
        $sql = "INSERT INTO pengguna (nama, alamat, telpon, username, password, role, status) 
                VALUES ('Administrator', 'Alamat Admin', '081234567890', 'admin', 'admin123', 'admin', 'active')";
        
        if ($conn->query($sql)) {
            echo "✅ Admin default berhasil dibuat<br>";
            echo "Username: admin<br>";
            echo "Password: admin123<br>";
        } else {
            echo "❌ Error membuat admin default: " . $conn->error . "<br>";
        }
    }
} else {
    echo "Error: " . $conn->error;
}

echo "<br><h3>✅ Perbaikan Selesai!</h3>";
echo "Sekarang admin seharusnya dapat login normal.<br>";

$conn->close();
?>
