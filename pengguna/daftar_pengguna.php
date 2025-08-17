<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
$stmt = $conn->prepare("SELECT id_pengguna, nama, alamat, telpon, username, role, status, created_at FROM pengguna");
$stmt->execute();
$users = $stmt->get_result();

if (!$users) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna - Dinas Perindustrian dan Perdagangan</title>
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
                        Daftar Pengguna
                    </h1>
                    <button id="btnTambah" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Pengguna</span>
                    </button>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-gray-800 to-gray-700">
                                <tr>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Nama</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Alamat</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Telpon</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Username</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Role</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Status</th>
                                    <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php while ($user = $users->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($user['nama']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($user['alamat']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($user['telpon']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($user['role']); ?></td>
                                    <td class="px-6 py-4 text-sm text-center">
                                        <?php 
                                        $status = $user['status'] ?? 'active'; // Default active untuk data lama atau NULL
                                        $statusClass = '';
                                        $statusText = '';
                                        
                                        switch($status) {
                                            case 'active':
                                                $statusClass = 'bg-green-100 text-green-800';
                                                $statusText = 'Aktif';
                                                break;
                                            case 'pending':
                                                $statusClass = 'bg-yellow-100 text-yellow-800';
                                                $statusText = 'Menunggu Persetujuan';
                                                break;
                                            case 'rejected':
                                                $statusClass = 'bg-red-100 text-red-800';
                                                $statusText = 'Ditolak';
                                                break;
                                            default:
                                                $statusClass = 'bg-gray-100 text-gray-800';
                                                $statusText = 'Tidak Diketahui';
                                        }
                                        ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo $statusClass; ?>">
                                            <?php echo $statusText; ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm space-x-2 text-center">
                                        <?php if ($user['role'] === 'pelaku_ikm' && $status === 'pending'): ?>
                                            <button onclick="approveUser(<?php echo $user['id_pengguna']; ?>)" 
                                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md transition duration-200">
                                                <i class="fas fa-check"></i> Setujui
                                            </button>
                                            <button onclick="rejectUser(<?php echo $user['id_pengguna']; ?>)" 
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md transition duration-200">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        <?php endif; ?>
                                        
                                        <button onclick="openEditModal(<?php echo $user['id_pengguna']; ?>)" 
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md transition duration-200">
                                            <i class="fas fa-pen"></i> Edit
                                        </button>
                                        <button onclick="deleteUser(<?php echo $user['id_pengguna']; ?>)" 
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md transition duration-200 delete-btn" 
                                                data-id="<?php echo $user['id_pengguna']; ?>">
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

    <!-- Modal Tambah Pengguna -->
    <div id="modalTambah" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto mt-20 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Tambah Pengguna</h2>
                <button onclick="closeModal('modalTambah')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="userForm" onsubmit="return validateForm()" action="tambah_pengguna.php" method="post">
                <div class="form-group">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700">Nama:</label>
                        <input type="text" id="nama" name="nama" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat:</label>
                        <input type="text" id="alamat" name="alamat" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="telpon" class="block text-sm font-medium text-gray-700">Telpon:</label>
                        <input type="text" id="telpon" name="telpon" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700">Username:</label>
                        <input type="text" id="username" name="username" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password:</label>
                        <input type="password" id="password" name="password" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700">Role:</label>
                    <select id="role" name="role" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih Role</option>
                        <option value="admin">Admin</option>
                        <option value="pelaku_ikm">Pelaku IKM</option>
                    </select>
                </div>
                <div class="modal-footer flex justify-end pt-4">
                    <button type="button" class="btn btn-gray" onclick="closeModal('modalTambah')">Batal</button>
                    <button type="submit" class="btn btn-blue ml-2">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Pengguna -->
    <div id="modalEdit" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50 overflow-y-auto p-4">
        <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto my-8 p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Edit Pengguna</h2>
                <button onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <form id="editForm" action="edit_pengguna.php" method="post">
                <input type="hidden" id="editId" name="id">
                <div class="space-y-4">
                    <div>
                        <label for="editNama" class="block text-sm font-medium text-gray-700">Nama:</label>
                        <input type="text" id="editNama" name="nama" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="editAlamat" class="block text-sm font-medium text-gray-700">Alamat:</label>
                        <input type="text" id="editAlamat" name="alamat" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="editTelpon" class="block text-sm font-medium text-gray-700">Telpon:</label>
                        <input type="text" id="editTelpon" name="telpon" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="editUsername" class="block text-sm font-medium text-gray-700">Username:</label>
                        <input type="text" id="editUsername" name="username" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="editPassword" class="block text-sm font-medium text-gray-700">Password: (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" id="editPassword" name="password" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label for="editRole" class="block text-sm font-medium text-gray-700">Role:</label>
                        <select id="editRole" name="role" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="toggleStatusField()">
                            <option value="admin">Admin</option>
                            <option value="pelaku_ikm">Pelaku IKM</option>
                        </select>
                    </div>
                    <div id="statusField">
                        <label for="editStatus" class="block text-sm font-medium text-gray-700">Status:</label>
                        <select id="editStatus" name="status" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="active">Aktif</option>
                            <option value="pending">Menunggu Persetujuan</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                        <small class="text-gray-500 text-xs mt-1 block">
                            <i class="fas fa-info-circle"></i> Status menentukan apakah pengguna dapat login ke sistem
                        </small>
                    </div>
                </div>
                <div class="modal-footer flex justify-end space-x-2 mt-6">
                    <button type="button" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300" onclick="closeModal('modalEdit')">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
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
            fetch('get_pengguna.php?id=' + id)
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => Promise.reject(err));
                    }
                    return response.json();
                })
                .then(result => {
                    if (result.status === 'success' && result.data) {
                        const data = result.data;
                        // Verify all required fields are present
                        if (!data.id_pengguna || !data.nama || !data.alamat || !data.telpon || !data.username) {
                            throw new Error('Data pengguna tidak lengkap');
                        }
                        
                        // Update form fields
                        document.getElementById('editId').value = data.id_pengguna;
                        document.getElementById('editNama').value = data.nama;
                        document.getElementById('editAlamat').value = data.alamat;
                        document.getElementById('editTelpon').value = data.telpon;
                        document.getElementById('editUsername').value = data.username;
                        document.getElementById('editPassword').value = '';
                        document.getElementById('editRole').value = data.role || 'admin';
                        document.getElementById('editStatus').value = data.status || 'active';
                        
                        // Toggle status field visibility based on role
                        toggleStatusField();
                        
                        // Show modal
                        document.getElementById('modalEdit').style.display = 'block';
                    } else {
                        throw new Error(result.message || 'Gagal mengambil data pengguna');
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

        function toggleStatusField() {
            const role = document.getElementById('editRole').value;
            const statusField = document.getElementById('statusField');
            const statusSelect = document.getElementById('editStatus');
            
            if (role === 'admin') {
                // Untuk admin, status selalu active dan field disembunyikan
                statusSelect.value = 'active';
                statusField.style.display = 'none';
            } else {
                // Untuk pelaku_ikm, tampilkan field status
                statusField.style.display = 'block';
            }
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        };

        // Form submission for adding user
        document.querySelector('#modalTambah form').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('tambah_pengguna.php', {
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

        // Form submission for editing user
        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!validateEditForm()) {
                return;
            }

            // Check if role is pelaku_ikm and status is being changed
            const role = document.getElementById('editRole').value;
            const status = document.getElementById('editStatus').value;
            
            if (role === 'pelaku_ikm' && (status === 'rejected' || status === 'active')) {
                let confirmMessage = '';
                if (status === 'active') {
                    confirmMessage = 'Anda akan mengaktifkan akun pelaku IKM ini. Mereka akan dapat login ke sistem. Lanjutkan?';
                } else if (status === 'rejected') {
                    confirmMessage = 'Anda akan menolak akun pelaku IKM ini. Mereka tidak akan dapat login ke sistem. Lanjutkan?';
                }
                
                Swal.fire({
                    title: 'Konfirmasi Perubahan Status',
                    text: confirmMessage,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: status === 'active' ? '#10b981' : '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Lanjutkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitEditForm();
                    }
                });
            } else {
                submitEditForm();
            }
        });

        function submitEditForm() {
            const form = document.getElementById('editForm');
            fetch('edit_pengguna.php', {
                method: 'POST',
                body: new FormData(form)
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
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Terjadi kesalahan saat menyimpan data', 'error');
            });
        }

        // Function to handle delete confirmation
        function deleteUser(id) {
            const row = document.querySelector(`button[data-id="${id}"]`).closest('tr');
            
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
                    fetch('hapus_pengguna.php?id=' + id)
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(err => Promise.reject(err));
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.status === 'success') {
                                // Animate row removal
                                row.style.transition = 'all 0.3s';
                                row.style.opacity = '0';
                                row.style.transform = 'translateX(20px)';
                                
                                setTimeout(() => {
                                    row.remove();
                                }, 300);

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: data.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                            } else {
                                throw new Error(data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: error.message || 'Terjadi kesalahan saat menghapus data'
                            });
                        });
                }
            });
        }

        // Replace existing delete button handler with this
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.onclick = function(e) {
                e.preventDefault();
                deleteUser(this.dataset.id);
            }
        });

        function validateForm() {
            const nama = document.getElementById('nama').value;
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const telpon = document.getElementById('telpon').value;

            if (nama.length < 3 || nama.length > 50) {
                Swal.fire('Error', 'Nama harus antara 3-50 karakter', 'error');
                return false;
            }

            if (!/^[a-zA-Z0-9_]{3,20}$/.test(username)) {
                Swal.fire('Error', 'Username harus antara 3-20 karakter dan hanya boleh mengandung huruf, angka, dan underscore', 'error');
                return false;
            }

            if (password && password.length < 8) {
                Swal.fire('Error', 'Password minimal 8 karakter', 'error');
                return false;
            }

            if (!/^[0-9]{10,13}$/.test(telpon)) {
                Swal.fire('Error', 'Format nomor telepon tidak valid', 'error');
                return false;
            }

            return true;
        }

        function validateEditForm() {
            const nama = document.getElementById('editNama').value;
            const username = document.getElementById('editUsername').value;
            const password = document.getElementById('editPassword').value;
            const telpon = document.getElementById('editTelpon').value;

            if (nama.length < 3 || nama.length > 50) {
                Swal.fire('Error', 'Nama harus antara 3-50 karakter', 'error');
                return false;
            }

            if (!/^[a-zA-Z0-9_]{3,20}$/.test(username)) {
                Swal.fire('Error', 'Username harus antara 3-20 karakter dan hanya boleh mengandung huruf, angka, dan underscore', 'error');
                return false;
            }

            if (password && password.length < 8) {
                Swal.fire('Error', 'Password minimal 8 karakter', 'error');
                return false;
            }

            if (!/^[0-9]{10,13}$/.test(telpon)) {
                Swal.fire('Error', 'Format nomor telepon tidak valid', 'error');
                return false;
            }

            return true;
        }

        // Function to approve user
        function approveUser(id) {
            Swal.fire({
                title: 'Setujui Akun?',
                text: "Akun pengguna akan diaktifkan dan dapat login",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', id);
                    formData.append('action', 'approve');

                    fetch('update_status_pengguna.php', {
                        method: 'POST',
                        body: formData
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
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error', 'Terjadi kesalahan saat menyetujui akun', 'error');
                    });
                }
            });
        }

        // Function to reject user
        function rejectUser(id) {
            Swal.fire({
                title: 'Tolak Akun?',
                text: "Akun pengguna akan ditolak dan tidak dapat login",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', id);
                    formData.append('action', 'reject');

                    fetch('update_status_pengguna.php', {
                        method: 'POST',
                        body: formData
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
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error', 'Terjadi kesalahan saat menolak akun', 'error');
                    });
                }
            });
        }
    </script>
</body>
</html>