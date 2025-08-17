<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
$categories = $conn->query("SELECT id_kategori, nama_kategori FROM kategori_produk");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kategori Produk - Dinas Perindustrian dan Perdagangan</title>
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
                        Daftar Kategori Produk
                    </h1>
                    <button id="btnTambah" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Kategori</span>
                    </button>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-800 to-gray-700">
                                <tr>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Nama Kategori</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php while ($category = $categories->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($category['nama_kategori']); ?></td>
                                    <td class="px-6 py-4 text-sm space-x-2 text-center">
                                        <button onclick="openEditModal(<?php echo $category['id_kategori']; ?>)" 
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md transition duration-200">
                                            <i class="fas fa-pen"></i> Edit
                                        </button>
                                        <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md transition duration-200 delete-btn" 
                                                data-id="<?php echo $category['id_kategori']; ?>">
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

    <!-- Modal Tambah Kategori -->
    <div id="modalTambah" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto mt-20 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Tambah Kategori</h2>
                <button onclick="closeModal('modalTambah')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="tambah_kategori.php" method="post">
                <div class="mb-4">
                    <label for="nama_kategori" class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori:</label>
                    <input type="text" id="nama_kategori" name="nama_kategori" required 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('modalTambah')" 
                            class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition duration-200">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div id="modalEdit" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto mt-20 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Edit Kategori</h2>
                <button onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="edit_kategori.php" method="post">
                <input type="hidden" id="editId" name="id">
                <div class="mb-4">
                    <label for="editNamaKategori" class="block text-sm font-medium text-gray-700 mb-2">Nama Kategori:</label>
                    <input type="text" id="editNamaKategori" name="nama_kategori" required 
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('modalEdit')" 
                            class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition duration-200">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php include '../templates/footer.php'; ?>

    <script>
        document.getElementById('btnTambah').onclick = function() {
            document.getElementById('modalTambah').style.display = 'block';
        };

        function openEditModal(id) {
            fetch('get_kategori.php?id=' + id)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(result => {
                    if (result.status === 'success' && result.data) {
                        const data = result.data;
                        if (!data.id_kategori || !data.nama_kategori) {
                            throw new Error('Data kategori tidak lengkap');
                        }
                        
                        document.getElementById('editId').value = data.id_kategori;
                        document.getElementById('editNamaKategori').value = data.nama_kategori;
                        document.getElementById('modalEdit').style.display = 'block';
                    } else {
                        throw new Error(result.message || 'Gagal mengambil data kategori');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message || 'Terjadi kesalahan saat mengambil data'
                    });
                });
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        };

        // Form submission for adding category
        document.querySelector('#modalTambah form').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('tambah_kategori.php', {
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

        // Form submission for editing category
        document.querySelector('#modalEdit form').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('edit_kategori.php', {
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

        // Function to delete category with confirmation
        function deleteCategory(id) {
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
                    fetch('hapus_kategori.php?id=' + id)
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
            button.onclick = function() {
                deleteCategory(this.dataset.id);
                return false;
            }
        });
    </script>
</body>
</html>
