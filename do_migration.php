<?php
include 'config/koneksi.php';

// Function to generate username from nama kelompok usaha
function generateUsername($nama) {
    // Hapus spasi dan karakter khusus, ubah ke lowercase
    $username = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $nama));
    
    // Batasi panjang username maksimal 20 karakter
    if (strlen($username) > 20) {
        $username = substr($username, 0, 20);
    }
    
    // Minimal 3 karakter
    if (strlen($username) < 3) {
        $username = $username . 'ikm';
    }
    
    return $username;
}

// Function to check if username already exists
function isUsernameExists($conn, $username) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM pengguna WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'] > 0;
}

// Function to generate unique username
function generateUniqueUsername($conn, $nama) {
    $baseUsername = generateUsername($nama);
    $username = $baseUsername;
    $counter = 1;
    
    while (isUsernameExists($conn, $username)) {
        $username = $baseUsername . $counter;
        $counter++;
        
        // Jika masih melebihi 20 karakter, potong base username
        if (strlen($username) > 20) {
            $baseUsername = substr($baseUsername, 0, 17);
            $username = $baseUsername . $counter;
        }
    }
    
    return $username;
}

echo "<h1>Proses Migrasi Pelaku IKM ke Pengguna</h1>";
echo "<p>Memulai proses migrasi...</p>";

$success_count = 0;
$error_count = 0;
$already_exists_count = 0;

try {
    // Ambil semua pelaku IKM yang belum menjadi pengguna
    $stmt = $conn->prepare("
        SELECT p.* 
        FROM pelaku_ikm p 
        LEFT JOIN pengguna u ON p.nama_kelompok_usaha = u.nama AND u.role = 'pelaku_ikm'
        WHERE u.id_pengguna IS NULL
        ORDER BY p.id_pelaku
    ");
    $stmt->execute();
    $pelaku_ikm_data = $stmt->get_result();
    
    if ($pelaku_ikm_data->num_rows > 0) {
        echo "<h3>Membuat akun untuk pelaku IKM yang belum memiliki akun:</h3>";
        echo "<ul>";
        
        while ($pelaku = $pelaku_ikm_data->fetch_assoc()) {
            // Generate username dan password unik
            $username = generateUniqueUsername($conn, $pelaku['nama_kelompok_usaha']);
            $password = $username; // Password sama dengan username untuk kemudahan
            
            // Insert ke tabel pengguna
            $insert_stmt = $conn->prepare("INSERT INTO pengguna (nama, alamat, telpon, username, password, role, status) VALUES (?, ?, ?, ?, ?, 'pelaku_ikm', 'active')");
            $insert_stmt->bind_param("sssss", 
                $pelaku['nama_kelompok_usaha'],
                $pelaku['alamat_usaha'],
                $pelaku['telpon'],
                $username,
                $password
            );
            
            if ($insert_stmt->execute()) {
                echo "<li style='color: green;'>✅ <strong>" . htmlspecialchars($pelaku['nama_kelompok_usaha']) . "</strong> - Username: <code>$username</code>, Password: <code>$password</code></li>";
                $success_count++;
            } else {
                echo "<li style='color: red;'>❌ <strong>" . htmlspecialchars($pelaku['nama_kelompok_usaha']) . "</strong> - Error: " . $conn->error . "</li>";
                $error_count++;
            }
        }
        echo "</ul>";
    } else {
        echo "<p style='color: blue;'>✅ Semua pelaku IKM sudah memiliki akun pengguna!</p>";
    }
    
    // Tampilkan summary
    echo "<hr>";
    echo "<h3>Ringkasan Migrasi:</h3>";
    echo "<p><strong>Berhasil dibuat:</strong> $success_count akun</p>";
    echo "<p><strong>Error:</strong> $error_count akun</p>";
    
    if ($success_count > 0) {
        echo "<p style='color: green; font-weight: bold;'>✅ Migrasi berhasil!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<br><a href='check_migration_status.php' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Cek Status Migrasi</a>";
?>
