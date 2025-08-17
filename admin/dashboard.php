<?php
session_start();

// Strict session checks
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin' || !isset($_SESSION['csrf_token'])) {
    header('Location: ../halamanLogin.php');
    exit;
}

// Ensure all session variables exist
$nama = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Admin';

include '../config/koneksi.php';

// Use prepared statements
$queries = [
    'pengguna' => $conn->prepare("SELECT COUNT(*) as count FROM pengguna"),
    'kategori' => $conn->prepare("SELECT COUNT(*) as count FROM kategori_produk"),
    'produk' => $conn->prepare("SELECT COUNT(*) as count FROM produk"),
    'pelaku' => $conn->prepare("SELECT COUNT(*) as count FROM pelaku_ikm"),
    'jadwal' => $conn->prepare("SELECT COUNT(*) as count FROM jadwal_kegiatan")
];

$counts = [];
foreach ($queries as $key => $stmt) {
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $counts[$key] = $result ? $result->fetch_assoc()['count'] : 0;
    } else {
        $counts[$key] = 0;
    }
}

?>

<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Dashboard - Dinas Perindustrian dan Perdagangan
  </title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
  <style>
   body {
     font-family: 'Poppins', sans-serif;
     background: #f8fafc;
   }
   .dashboard-card {
     transition: all 0.3s ease;
   }
   .dashboard-card:hover {
     transform: translateY(-5px);
   }
   .icon-wrapper {
     padding: 0.75rem;
     border-radius: 9999px;
   }
   body, html {
     height: 100%;
   }
   .content {
     min-height: calc(100vh - 4rem); /* Adjust based on header and footer height */
   }
   @media (max-width: 768px) {
     .content {
       margin-top: 4rem; /* Adjust for fixed header */
     }
   }
  </style>
 </head>
 <body class="min-h-screen bg-gray-50">
  <?php include '../templates/header.php'; ?>
  <div class="flex min-h-screen">
   <?php include '../templates/sidebar.php'; ?>
   <main class="flex-1 p-8">
    <div class="max-w-7xl mx-auto">
     <h1 class="text-4xl font-bold text-gray-800 mb-8 bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
      Selamat Datang, <?php echo htmlspecialchars($nama); ?>!
     </h1>

     <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="dashboard-card bg-white rounded-xl shadow-md hover:shadow-xl p-6 border border-gray-100">
       <div class="flex items-center space-x-4">
        <div class="icon-wrapper bg-blue-100">
         <i class="fas fa-users text-2xl text-blue-500"></i>
        </div>
        <div class="flex-1">
         <h2 class="text-xl font-bold text-gray-800 mb-1">Pengguna</h2>
         <p class="text-gray-500 text-sm">Total: <?php echo $counts['pengguna']; ?></p>
        </div>
       </div>
      </div>
      <div class="dashboard-card bg-white rounded-xl shadow-md hover:shadow-xl p-6 border border-gray-100">
       <div class="flex items-center space-x-4">
        <div class="icon-wrapper bg-green-100">
         <i class="fas fa-tags text-2xl text-green-500"></i>
        </div>
        <div class="flex-1">
         <h2 class="text-xl font-bold text-gray-800 mb-1">Kategori Produk</h2>
         <p class="text-gray-500 text-sm">Total: <?php echo $counts['kategori']; ?></p>
        </div>
       </div>
      </div>
      <div class="dashboard-card bg-white rounded-xl shadow-md hover:shadow-xl p-6 border border-gray-100">
       <div class="flex items-center space-x-4">
        <div class="icon-wrapper bg-yellow-100">
         <i class="fas fa-box-open text-2xl text-yellow-500"></i>
        </div>
        <div class="flex-1">
         <h2 class="text-xl font-bold text-gray-800 mb-1">Produk</h2>
         <p class="text-gray-500 text-sm">Total: <?php echo $counts['produk']; ?></p>
        </div>
       </div>
      </div>
      <div class="dashboard-card bg-white rounded-xl shadow-md hover:shadow-xl p-6 border border-gray-100">
       <div class="flex items-center space-x-4">
        <div class="icon-wrapper bg-red-100">
         <i class="fas fa-industry text-2xl text-red-500"></i>
        </div>
        <div class="flex-1">
         <h2 class="text-xl font-bold text-gray-800 mb-1">Pelaku IKM</h2>
         <p class="text-gray-500 text-sm">Total: <?php echo $counts['pelaku']; ?></p>
        </div>
       </div>
      </div>
      <div class="dashboard-card bg-white rounded-xl shadow-md hover:shadow-xl p-6 border border-gray-100">
       <div class="flex items-center space-x-4">
        <div class="icon-wrapper bg-purple-100">
         <i class="fas fa-calendar-alt text-2xl text-purple-500"></i>
        </div>
        <div class="flex-1">
         <h2 class="text-xl font-bold text-gray-800 mb-1">Jadwal Kegiatan</h2>
         <p class="text-gray-500 text-sm">Total: <?php echo $counts['jadwal']; ?></p>
        </div>
       </div>
      </div>
     </div>
    </div>
   </main>
  </div>
  <?php include '../templates/footer.php'; ?>
 </body>
</html>