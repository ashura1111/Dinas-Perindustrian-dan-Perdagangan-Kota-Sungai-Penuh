<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - Dinas Perindustrian dan Perdagangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
        }
        .modal-content {
            animation: modalFadeIn 0.3s;
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .modal {
            padding: 1rem;
        }
        .modal-content {
            animation: modalFadeIn 0.3s;
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
        }
        .modal-content::-webkit-scrollbar {
            width: 8px;
        }
        .modal-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }
        .modal-content::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        .modal-content::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <?php include '../templates/header.php'; ?>
    
    <div class="flex min-h-screen">
        <?php include '../templates/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-3xl font-bold text-gray-800 bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
                        Daftar Produk
                    </h1>
                    <button id="btnTambah" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Produk</span>
                    </button>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-800 to-gray-700">
                                <tr>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Nama Produk</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Kategori Produk</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Foto Produk</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Deskripsi</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Pelaku IKM</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Jadwal Kegiatan</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php
                                include '../config/koneksi.php';
                                $query = "SELECT p.id_produk, p.nama_produk, k.nama_kategori, p.foto_produk, 
                                               p.deskripsi, pi.nama_kelompok_usaha, jk.judul as jadwal_kegiatan 
                                        FROM produk p 
                                        JOIN kategori_produk k ON p.id_kategori = k.id_kategori 
                                        JOIN pelaku_ikm pi ON p.id_pelaku = pi.id_pelaku 
                                        JOIN jadwal_kegiatan jk ON p.id_jadwal = jk.id_jadwal";
                                $result = mysqli_query($conn, $query);
                                while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center">
                                        <img src="../<?php echo htmlspecialchars($row['foto_produk']); ?>" alt="Foto Produk" 
                                             class="w-16 h-16 object-cover rounded-lg mx-auto">
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['nama_kelompok_usaha']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['jadwal_kegiatan']); ?></td>
                                    <td class="px-6 py-4 text-sm space-x-2 text-center">
                                        <button onclick="openEditModal(<?php echo $row['id_produk']; ?>)" 
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md transition duration-200">
                                            <i class="fas fa-pen"></i> Edit
                                        </button>
                                        <button onclick="deleteProduct(<?php echo $row['id_produk']; ?>)" 
                                                class="delete-btn bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md transition duration-200"
                                                data-id="<?php echo $row['id_produk']; ?>">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Tambah Produk -->
    <div id="modalTambah" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50 overflow-y-auto">
        <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto my-8 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Tambah Produk</h2>
                <button onclick="closeModal('modalTambah')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="tambah_produk.php" method="post" enctype="multipart/form-data" class="space-y-4">
                <div class="form-group">
                    <div>
                        <label for="nama_produk" class="block text-sm font-medium text-gray-700">Nama Produk:</label>
                        <input type="text" id="nama_produk" name="nama_produk" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="kategori_produk" class="block text-sm font-medium text-gray-700">Kategori Produk:</label>
                        <select id="kategori_produk" name="id_kategori" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <?php
                            $kategori_result = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori_produk");
                            while ($kategori = mysqli_fetch_assoc($kategori_result)) {
                                echo "<option value='{$kategori['id_kategori']}'>{$kategori['nama_kategori']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="pelaku_ikm_id" class="block text-sm font-medium text-gray-700">Pelaku IKM:</label>
                        <select id="pelaku_ikm_id" name="id_pelaku" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <?php
                            $pelaku_result = mysqli_query($conn, "SELECT id_pelaku, nama_kelompok_usaha FROM pelaku_ikm");
                            while ($pelaku_ikm = mysqli_fetch_assoc($pelaku_result)) {
                                echo "<option value='{$pelaku_ikm['id_pelaku']}'>{$pelaku_ikm['nama_kelompok_usaha']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="jadwal_kegiatan_id" class="block text-sm font-medium text-gray-700">Jadwal Kegiatan:</label>
                        <select id="jadwal_kegiatan_id" name="id_jadwal" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="6">-- Kosongkan Jadwal --</option>
                            <?php
                            $jadwal_result = mysqli_query($conn, "SELECT id_jadwal, judul FROM jadwal_kegiatan WHERE id_jadwal != 6");
                            while ($jadwal_kegiatan = mysqli_fetch_assoc($jadwal_result)) {
                                echo "<option value='{$jadwal_kegiatan['id_jadwal']}'>{$jadwal_kegiatan['judul']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="foto_produk" class="block text-sm font-medium text-gray-700">Foto Produk:</label>
                        <input type="file" id="foto_produk" name="foto_produk" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi:</label>
                    <textarea id="deskripsi" name="deskripsi" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="modal-footer flex justify-end pt-4">
                    <button type="button" class="btn btn-gray" onclick="closeModal('modalTambah')">Batal</button>
                    <button type="submit" class="btn btn-blue ml-2">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Produk -->
    <div id="modalEdit" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50 overflow-y-auto p-4">
        <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto my-8 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Edit Produk</h2>
                <button onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="edit_produk.php" method="post" enctype="multipart/form-data">
                <input type="hidden" id="editId" name="id_produk">
                <div class="form-group">
                    <div>
                        <label for="editNamaProduk" class="block text-sm font-medium text-gray-700">Nama Produk:</label>
                        <input type="text" id="editNamaProduk" name="nama_produk" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="editKategoriProduk" class="block text-sm font-medium text-gray-700">Kategori Produk:</label>
                        <select id="editKategoriProduk" name="id_kategori" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <?php
                            $kategori_result = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori_produk");
                            while ($kategori = mysqli_fetch_assoc($kategori_result)) {
                                echo "<option value='{$kategori['id_kategori']}'>{$kategori['nama_kategori']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="editPelakuIkmId" class="block text-sm font-medium text-gray-700">Pelaku IKM:</label>
                        <select id="editPelakuIkmId" name="id_pelaku" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <?php
                            $pelaku_result = mysqli_query($conn, "SELECT id_pelaku, nama_kelompok_usaha FROM pelaku_ikm");
                            while ($pelaku_ikm = mysqli_fetch_assoc($pelaku_result)) {
                                echo "<option value='{$pelaku_ikm['id_pelaku']}'>{$pelaku_ikm['nama_kelompok_usaha']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="editJadwalKegiatanId" class="block text-sm font-medium text-gray-700">Jadwal Kegiatan:</label>
                        <select id="editJadwalKegiatanId" name="id_jadwal" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="6">-- Kosongkan Jadwal --</option>
                            <?php
                            $jadwal_result = mysqli_query($conn, "SELECT id_jadwal, judul FROM jadwal_kegiatan WHERE id_jadwal != 6");
                            while ($jadwal_kegiatan = mysqli_fetch_assoc($jadwal_result)) {
                                echo "<option value='{$jadwal_kegiatan['id_jadwal']}'>{$jadwal_kegiatan['judul']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div>
                        <label for="editFotoProduk" class="block text-sm font-medium text-gray-700">Foto Produk:</label>
                        <input type="file" id="editFotoProduk" name="foto_produk" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label for="editDeskripsi" class="block text-sm font-medium text-gray-700">Deskripsi:</label>
                    <textarea id="editDeskripsi" name="deskripsi" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="modal-footer flex justify-end pt-4">
                    <button type="button" class="btn btn-gray" onclick="closeModal('modalEdit')">Batal</button>
                    <button type="submit" class="btn btn-blue ml-2">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <?php include '../templates/footer.php'; ?>

    <script>
        // Update JavaScript functions
        document.getElementById('btnTambah').onclick = function() {
            document.querySelector('#modalTambah').classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        };

        function openEditModal(id) {
            fetch(`get_produk.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('editId').value = data.id_produk;
                    document.getElementById('editNamaProduk').value = data.nama_produk;
                    document.getElementById('editKategoriProduk').value = data.id_kategori;
                    document.getElementById('editPelakuIkmId').value = data.id_pelaku;
                    document.getElementById('editJadwalKegiatanId').value = data.id_jadwal;
                    document.getElementById('editDeskripsi').value = data.deskripsi;
                    document.querySelector('#modalEdit').classList.remove('hidden');
                });
        }

        function closeModal(modalId) {
            document.querySelector(`#${modalId}`).classList.add('hidden');
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                closeModal(event.target.id);
            }
        };

        // Form submission for adding product
        document.querySelector('#modalTambah form').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('tambah_produk.php', {
                method: 'POST',
                body: new FormData(this)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: data.message
                    });
                }
            });
        });

        // Form submission for editing product
        document.querySelector('#modalEdit form').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('edit_produk.php', {
                method: 'POST',
                body: new FormData(this)
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: data.message
                    });
                }
            });
        });

        // Function to handle delete confirmation
        function deleteProduct(id) {
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('hapus_produk.php?id=' + id)
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: data.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: data.message
                                });
                            }
                        });
                }
            });
        }

        // Update delete button handler
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.onclick = function(e) {
                e.preventDefault();
                deleteProduct(this.dataset.id);
                return false;
            }
        });
    </script>
</body>
</html>
