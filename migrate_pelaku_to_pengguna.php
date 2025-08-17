<?php
session_start();

// Pastikan hanya admin yang dapat menjalankan script ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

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

$results = [
    'success' => [],
    'errors' => [],
    'already_exists' => []
];

try {
    // Ambil semua pelaku IKM
    $stmt = $conn->prepare("SELECT * FROM pelaku_ikm ORDER BY id_pelaku");
    $stmt->execute();
    $pelaku_ikm_data = $stmt->get_result();
    
    if ($pelaku_ikm_data->num_rows > 0) {
        while ($pelaku = $pelaku_ikm_data->fetch_assoc()) {
            // Cek apakah pelaku IKM ini sudah memiliki akun pengguna
            $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM pengguna WHERE nama = ? AND role = 'pelaku_ikm'");
            $check_stmt->bind_param("s", $pelaku['nama_kelompok_usaha']);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            $exists = $check_result->fetch_assoc()['count'] > 0;
            
            if ($exists) {
                $results['already_exists'][] = $pelaku['nama_kelompok_usaha'];
                continue;
            }
            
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
                $results['success'][] = [
                    'nama' => $pelaku['nama_kelompok_usaha'],
                    'username' => $username,
                    'password' => $password
                ];
            } else {
                $results['errors'][] = [
                    'nama' => $pelaku['nama_kelompok_usaha'],
                    'error' => $conn->error
                ];
            }
        }
    }
    
} catch (Exception $e) {
    $results['errors'][] = [
        'nama' => 'System Error',
        'error' => $e->getMessage()
    ];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migrasi Pelaku IKM ke Pengguna - Dinas Perindustrian dan Perdagangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <?php include 'templates/header.php'; ?>
    
    <div class="flex min-h-screen">
        <?php include 'templates/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Hasil Migrasi Pelaku IKM ke Pengguna</h1>
                    <p class="text-gray-600">Proses migrasi data pelaku IKM menjadi pengguna sistem</p>
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <h2 class="text-lg font-semibold text-green-800">Berhasil Dibuat</h2>
                                <p class="text-3xl font-bold text-green-600"><?php echo count($results['success']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-400 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <h2 class="text-lg font-semibold text-blue-800">Sudah Ada</h2>
                                <p class="text-3xl font-bold text-blue-600"><?php echo count($results['already_exists']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-400 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <h2 class="text-lg font-semibold text-red-800">Error</h2>
                                <p class="text-3xl font-bold text-red-600"><?php echo count($results['errors']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Success Results -->
                <?php if (!empty($results['success'])): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
                    <div class="bg-green-500 text-white px-6 py-4">
                        <h2 class="text-xl font-semibold flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            Akun Pengguna Berhasil Dibuat (<?php echo count($results['success']); ?>)
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pelaku IKM</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Password</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($results['success'] as $index => $user): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $index + 1; ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($user['nama']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono bg-gray-100 rounded px-2 py-1"><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono bg-gray-100 rounded px-2 py-1"><?php echo htmlspecialchars($user['password']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Already Exists -->
                <?php if (!empty($results['already_exists'])): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
                    <div class="bg-blue-500 text-white px-6 py-4">
                        <h2 class="text-xl font-semibold flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            Pelaku IKM yang Sudah Memiliki Akun (<?php echo count($results['already_exists']); ?>)
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <?php foreach ($results['already_exists'] as $nama): ?>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                <p class="text-sm text-blue-800"><?php echo htmlspecialchars($nama); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Errors -->
                <?php if (!empty($results['errors'])): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden mb-6">
                    <div class="bg-red-500 text-white px-6 py-4">
                        <h2 class="text-xl font-semibold flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Error dalam Pembuatan Akun (<?php echo count($results['errors']); ?>)
                        </h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pelaku IKM</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Error</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php foreach ($results['errors'] as $error): ?>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($error['nama']); ?></td>
                                    <td class="px-6 py-4 text-sm text-red-600"><?php echo htmlspecialchars($error['error']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="flex space-x-4">
                    <a href="admin/dashboard.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition duration-200 flex items-center space-x-2">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Dashboard</span>
                    </a>
                    
                    <a href="pengguna/daftar_pengguna.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg transition duration-200 flex items-center space-x-2">
                        <i class="fas fa-users"></i>
                        <span>Lihat Daftar Pengguna</span>
                    </a>
                    
                    <?php if (!empty($results['success'])): ?>
                    <button onclick="printCredentials()" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg transition duration-200 flex items-center space-x-2">
                        <i class="fas fa-print"></i>
                        <span>Cetak Kredensial</span>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <?php include 'templates/footer.php'; ?>

    <script>
        function printCredentials() {
            const printWindow = window.open('', '_blank');
            const credentialsTable = document.querySelector('table').outerHTML;
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Kredensial Akun Pelaku IKM - Dinas Perindustrian dan Perdagangan</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .header { text-align: center; margin-bottom: 30px; }
                        .date { text-align: right; margin-bottom: 20px; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>DINAS PERINDUSTRIAN DAN PERDAGANGAN</h2>
                        <h3>Kredensial Akun Pelaku IKM</h3>
                    </div>
                    <div class="date">
                        Tanggal: ${new Date().toLocaleDateString('id-ID')}
                    </div>
                    ${credentialsTable}
                    <br>
                    <p><strong>Catatan:</strong></p>
                    <ul>
                        <li>Simpan username dan password dengan aman</li>
                        <li>Pelaku IKM dapat login menggunakan kredensial ini</li>
                        <li>Password dapat diubah setelah login pertama kali</li>
                    </ul>
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.print();
        }
    </script>
</body>
</html>
