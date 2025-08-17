<?php
require_once 'config/koneksi.php';

echo "<h2>Debugging Login Admin</h2>";

// 1. Cek struktur tabel
echo "<h3>1. Struktur Tabel Pengguna:</h3>";
$result = $conn->query("DESCRIBE pengguna");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value ?? 'NULL') . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// 2. Cek data admin yang ada
echo "<h3>2. Data Admin yang Ada:</h3>";
$result = $conn->query("SELECT id_pengguna, nama, username, role, status FROM pengguna WHERE role = 'admin'");
if ($result) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Nama</th><th>Username</th><th>Role</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id_pengguna']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['role']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . $conn->error;
}

// 3. Cek apakah kolom status ada
echo "<h3>3. Cek Kolom Status:</h3>";
$result = $conn->query("SHOW COLUMNS FROM pengguna LIKE 'status'");
if ($result && $result->num_rows > 0) {
    echo "✅ Kolom status ada";
    $row = $result->fetch_assoc();
    echo "<br>Type: " . $row['Type'];
    echo "<br>Default: " . ($row['Default'] ?? 'NULL');
} else {
    echo "❌ Kolom status tidak ada - perlu menjalankan ALTER TABLE";
}

// 4. Test koneksi database
echo "<h3>4. Status Koneksi Database:</h3>";
if ($conn) {
    echo "✅ Koneksi database berhasil";
} else {
    echo "❌ Koneksi database gagal: " . mysqli_connect_error();
}

$conn->close();
?>
