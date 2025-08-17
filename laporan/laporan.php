<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Dinas Perindustrian dan Perdagangan Kota Sungai Penuh</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
    <script>
        function filterByCategory(category) {
            const rows = document.querySelectorAll('tbody tr');
            let visibleRowCount = 0;
            
            rows.forEach(row => {
                const categoryCell = row.children[2]; // Index 2 is the category column
                const numberCell = row.children[0]; // Index 0 is the number column
                
                if (category === '' || categoryCell.textContent.trim() === category) {
                    row.style.display = '';
                    visibleRowCount++;
                    numberCell.textContent = visibleRowCount; // Update row number
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function printReport() {
            const selectedCategory = document.getElementById('categoryFilter').value;
            const printUrl = 'laporan_print.php' + (selectedCategory ? '?category=' + encodeURIComponent(selectedCategory) : '');
            window.location.href = printUrl;
        }
    </script>
</head>
<body class="min-h-screen bg-gray-50">
    <?php
    session_start();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header('Location: /media_promosi/halamanLogin.php');
        exit;
    }
    ?>
    <?php include '../templates/header.php'; ?>
    
    <div class="flex min-h-screen">
        <?php include '../templates/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center space-x-4">
                        <h1 class="text-3xl font-bold text-gray-800 bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
                            Laporan Keseluruhan Data
                        </h1>
                        <div class="relative">
                            <select id="categoryFilter" onchange="filterByCategory(this.value)" class="appearance-none bg-white border border-gray-300 rounded-lg py-2 pl-3 pr-10 text-sm leading-5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Semua Kategori</option>
                                <?php
                                $categoryQuery = "SELECT DISTINCT nama_kategori FROM kategori_produk ORDER BY nama_kategori";
                                $categoryResult = mysqli_query($conn, $categoryQuery);
                                while ($category = mysqli_fetch_assoc($categoryResult)) {
                                    echo '<option value="' . htmlspecialchars($category['nama_kategori']) . '">' . htmlspecialchars($category['nama_kategori']) . '</option>';
                                }
                                ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i class="fas fa-filter"></i>
                            </div>
                        </div>
                    </div>
                    <button onclick="printReport()" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg no-print">
                        <i class="fas fa-print"></i>
                        <span>Cetak Laporan</span>
                    </button>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-800 to-gray-700">
                                <tr>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">No</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Nama Produk</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Kategori Produk</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Deskripsi</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Pelaku IKM</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Jadwal Kegiatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php
                                include '../config/koneksi.php';
                                $query = "SELECT 
                                    p.nama_produk, 
                                    k.nama_kategori, 
                                    p.deskripsi,
                                    pi.nama_kelompok_usaha AS pelaku_ikm, 
                                    jk.judul AS jadwal_kegiatan
                                    FROM produk p
                                    JOIN kategori_produk k ON p.id_kategori = k.id_kategori
                                    JOIN pelaku_ikm pi ON p.id_pelaku = pi.id_pelaku
                                    JOIN jadwal_kegiatan jk ON p.id_jadwal = jk.id_jadwal
                                    ORDER BY p.id_produk DESC";
                                $result = mysqli_query($conn, $query);
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center w-[5%]"><?php echo $no++; ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center w-[12%]"><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center w-[8%]"><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-left w-[45%]"><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center w-[15%]"><?php echo htmlspecialchars($row['pelaku_ikm']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center w-[15%]"><?php echo htmlspecialchars($row['jadwal_kegiatan']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php include '../templates/footer.php'; ?>
</body>
</html>