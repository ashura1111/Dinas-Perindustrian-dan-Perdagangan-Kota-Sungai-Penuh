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
    <title>Daftar Pelaku IKM - Dinas Perindustrian dan Perdagangan</title>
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
            max-height: calc(100vh - 4rem);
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
                        Daftar Pelaku IKM
                    </h1>
                    <button id="btnTambah" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Pelaku IKM</span>
                    </button>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-800 to-gray-700">
                                <tr>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">No</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Nama Kelompok Usaha</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">NIB</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Alamat Usaha</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Telpon</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Status</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php
                                include '../config/koneksi.php';
                                $sql = "SELECT pi.*, p.status, p.username 
                                        FROM pelaku_ikm pi 
                                        LEFT JOIN pengguna p ON pi.nama_kelompok_usaha = p.nama 
                                        WHERE p.role = 'pelaku_ikm' OR p.role IS NULL
                                        ORDER BY pi.created_at DESC";
                                $result = $conn->query($sql);
                                if ($result->num_rows > 0) {
                                    $no = 1;
                                    while($row = $result->fetch_assoc()): 
                                        // Tentukan warna status
                                        $statusColor = '';
                                        $statusText = $row['status'] ?? 'Manual';
                                        switch($statusText) {
                                            case 'active':
                                                $statusColor = 'bg-green-100 text-green-800';
                                                $statusText = 'Aktif';
                                                break;
                                            case 'pending':
                                                $statusColor = 'bg-yellow-100 text-yellow-800';
                                                $statusText = 'Menunggu';
                                                break;
                                            case 'rejected':
                                                $statusColor = 'bg-red-100 text-red-800';
                                                $statusText = 'Ditolak';
                                                break;
                                            default:
                                                $statusColor = 'bg-gray-100 text-gray-800';
                                                $statusText = 'Manual';
                                        }
                                    ?>
                                    <tr class="hover:bg-gray-50 transition duration-150">
                                        <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo $no++; ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['nama_kelompok_usaha']); ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['nib']); ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['alamat_usaha']); ?></td>
                                        <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['telpon']); ?></td>
                                        <td class="px-6 py-4 text-center">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo $statusColor; ?>">
                                                <?php echo $statusText; ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm space-x-2 text-center">
                                            <button onclick="openEditModal(<?php echo $row['id_pelaku']; ?>)" 
                                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md transition duration-200">
                                                <i class="fas fa-pen"></i> Edit
                                            </button>
                                            <button onclick="deleteIKM(<?php echo $row['id_pelaku']; ?>)"
                                                    class="delete-btn bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md transition duration-200"
                                                    data-id="<?php echo $row['id_pelaku']; ?>">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Tambah Pelaku IKM -->
    <div id="modalTambah" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50 overflow-y-auto">
        <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto my-8 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Tambah Pelaku IKM</h2>
                <button onclick="closeModal('modalTambah')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="tambah_pelaku_ikm.php" method="post">
                <div class="form-group">
                    <div>
                        <label for="nama_kelompok_usaha" class="block text-sm font-medium text-gray-700">Nama Kelompok Usaha:</label>
                        <input type="text" id="nama_kelompok_usaha" name="nama_kelompok_usaha" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="nib" class="block text-sm font-medium text-gray-700">NIB:</label>
                        <input type="text" id="nib" name="nib" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="alamat_usaha" class="block text-sm font-medium text-gray-700">Alamat Usaha:</label>
                        <input type="text" id="alamat_usaha" name="alamat_usaha" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="telpon" class="block text-sm font-medium text-gray-700">Telpon:</label>
                        <input type="text" id="telpon" name="telpon" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="modal-footer flex justify-end pt-4">
                    <button type="button" class="btn btn-gray" onclick="closeModal('modalTambah')">Batal</button>
                    <button type="submit" class="btn btn-blue ml-2">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Pelaku IKM -->
    <div id="modalEdit" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50 overflow-y-auto">
        <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto my-8 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Edit Pelaku IKM</h2>
                <button onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form action="edit_pelaku_ikm.php" method="post">
                <input type="hidden" id="editId" name="id_pelaku">
                <div class="form-group">
                    <div>
                        <label for="editNamaKelompokUsaha" class="block text-sm font-medium text-gray-700">Nama Kelompok Usaha:</label>
                        <input type="text" id="editNamaKelompokUsaha" name="nama_kelompok_usaha" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="editNib" class="block text-sm font-medium text-gray-700">NIB:</label>
                        <input type="text" id="editNib" name="nib" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="editAlamatUsaha" class="block text-sm font-medium text-gray-700">Alamat Usaha:</label>
                        <input type="text" id="editAlamatUsaha" name="alamat_usaha" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="editTelpon" class="block text-sm font-medium text-gray-700">Telpon:</label>
                        <input type="text" id="editTelpon" name="telpon" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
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
        document.getElementById('btnTambah').onclick = function() {
            document.getElementById('modalTambah').style.display = 'block';
        };

        function openEditModal(id) {
            fetch('get_pelaku_ikm.php?id=' + id)
                .then(response => response.json())
                .then(result => {
                    if (result.status === 'success' && result.data) {
                        const data = result.data;
                        document.getElementById('editId').value = data.id_pelaku;
                        document.getElementById('editNamaKelompokUsaha').value = data.nama_kelompok_usaha;
                        document.getElementById('editNib').value = data.nib;
                        document.getElementById('editAlamatUsaha').value = data.alamat_usaha;
                        document.getElementById('editTelpon').value = data.telpon;
                        document.getElementById('modalEdit').style.display = 'block';
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Gagal mengambil data'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan saat mengambil data'
                    });
                });
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Function to handle delete confirmation
        function deleteIKM(id) {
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
                    fetch('hapus_pelaku_ikm.php?id=' + id)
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

        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        };

        // Form submission for adding IKM
        document.querySelector('#modalTambah form').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('tambah_pelaku_ikm.php', {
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

        // Form submission for editing IKM
        document.querySelector('#modalEdit form').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('edit_pelaku_ikm.php', {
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

        // Update delete button handler
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.onclick = function(e) {
                e.preventDefault();
                deleteIKM(this.dataset.id);
                return false;
            }
        });
    </script>
</body>
</html>
       