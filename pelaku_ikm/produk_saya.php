<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pelaku_ikm') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}
include '../config/koneksi.php';

// Ambil data pengguna
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT id_pengguna, nama FROM pengguna WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$id_pengguna = $user['id_pengguna'];

// Cek apakah pelaku_ikm sudah punya data di pelaku_ikm, jika belum, buat otomatis
$stmt = $conn->prepare("SELECT id_pelaku FROM pelaku_ikm WHERE nama_kelompok_usaha = ?");
$stmt->bind_param("s", $user['nama']);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    $id_pelaku = $row['id_pelaku'];
} else {
    // Buat data pelaku_ikm minimal (tanpa nama_penanggung_jawab)
    $stmt_insert = $conn->prepare("INSERT INTO pelaku_ikm (nama_kelompok_usaha, nib, alamat_usaha, telpon) VALUES (?, '', '', '')");
    $stmt_insert->bind_param("s", $user['nama']);
    $stmt_insert->execute();
    $id_pelaku = $stmt_insert->insert_id;
    $stmt_insert->close();
}
$stmt->close();

// Ambil produk milik pelaku_ikm ini
$stmt = $conn->prepare("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori_produk k ON p.id_kategori = k.id_kategori WHERE p.id_pelaku = ?");
$stmt->bind_param("i", $id_pelaku);
$stmt->execute();
$produk_saya = $stmt->get_result();

// Ambil kategori untuk form tambah produk
$kategori = $conn->query("SELECT id_kategori, nama_kategori FROM kategori_produk");

// Ambil jadwal untuk form tambah produk
$jadwal = $conn->query("SELECT id_jadwal, judul FROM jadwal_kegiatan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk Saya - Pelaku IKM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 min-h-screen font-sans">
    <?php include '../templates/header.php'; ?>
    <div class="container mx-auto py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-blue-700">Produk Saya</h1>
           
        </div>
        <div class="mb-8">
            <button id="btnTambah" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition">Tambah Produk</button>
        </div>
        <div class="bg-white rounded shadow p-4">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Nama Produk</th>
                        <th class="px-4 py-2 text-left">Kategori</th>
                        <th class="px-4 py-2 text-left">Deskripsi</th>
                        <th class="px-4 py-2 text-left">Foto</th>
                        <th class="px-4 py-2 text-left">Jadwal</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($produk_saya->num_rows > 0): ?>
                        <?php while ($p = $produk_saya->fetch_assoc()): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2"><?php echo htmlspecialchars($p['nama_produk']); ?></td>
                            <td class="px-4 py-2"><?php echo htmlspecialchars($p['nama_kategori']); ?></td>
                            <td class="px-4 py-2">
                                <div class="max-w-xs truncate" title="<?php echo htmlspecialchars($p['deskripsi']); ?>">
                                    <?php echo htmlspecialchars(substr($p['deskripsi'], 0, 50)); ?>
                                    <?php echo strlen($p['deskripsi']) > 50 ? '...' : ''; ?>
                                </div>
                            </td>
                            <td class="px-4 py-2">
                                <?php if ($p['foto_produk']): ?>
                                    <img src="/media_promosi/<?php echo $p['foto_produk']; ?>" alt="foto" class="w-16 h-16 object-cover rounded shadow">
                                <?php else: ?>
                                    <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                        <span class="text-gray-500 text-xs">No Image</span>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2">
                                <?php
                                if ($p['id_jadwal'] && $p['id_jadwal'] > 0 && $p['id_jadwal'] != 6) {
                                    $stmt_jadwal = $conn->prepare("SELECT judul FROM jadwal_kegiatan WHERE id_jadwal = ?");
                                    $stmt_jadwal->bind_param("i", $p['id_jadwal']);
                                    $stmt_jadwal->execute();
                                    $jadwal_row = $stmt_jadwal->get_result()->fetch_assoc();
                                    echo htmlspecialchars($jadwal_row['judul'] ?? '-');
                                    $stmt_jadwal->close();
                                } else {
                                    echo '<span class="text-gray-500 italic">Tidak ada jadwal</span>';
                                }
                                ?>
                            </td>
                            <td class="px-4 py-2">
                                <div class="flex space-x-2">
                                    <button onclick="editProduct(<?php echo $p['id_produk']; ?>)" 
                                            class="text-yellow-600 hover:text-yellow-800 text-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button onclick="deleteProduct(<?php echo $p['id_produk']; ?>)" 
                                            class="text-red-600 hover:text-red-800 text-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-box-open text-4xl mb-2"></i>
                                    <p>Belum ada produk yang ditambahkan</p>
                                    <p class="text-sm">Klik tombol "Tambah Produk" untuk menambah produk pertama Anda</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit Produk -->
    <div id="modalEdit" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
            <button onclick="closeEditModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            <h2 class="text-xl font-bold mb-4 text-blue-700 text-center">Edit Produk</h2>
            <form id="formEditProduk" enctype="multipart/form-data">
                <input type="hidden" name="id_produk" id="editIdProduk">
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_produk" id="editNamaProduk" required class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none">
                </div>
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Kategori <span class="text-red-500">*</span></label>
                    <select name="id_kategori" id="editIdKategori" required class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none">
                        <option value="">Pilih Kategori</option>
                        <?php 
                        // Reset pointer kategori
                        mysqli_data_seek($kategori, 0);
                        while ($k = $kategori->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $k['id_kategori']; ?>"><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="deskripsi" id="editDeskripsi" required class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Foto Produk</label>
                    <input type="file" name="foto_produk" accept="image/*" class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none">
                    <small class="text-gray-500">Format: JPG, PNG, GIF. Maksimal 5MB. Kosongkan jika tidak ingin mengubah foto.</small>
                    <div id="currentPhoto" class="mt-2"></div>
                </div>
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Jadwal Kegiatan</label>
                    <select name="id_jadwal" id="editIdJadwal" class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none">
                        <option value="6">-- Kosongkan Jadwal --</option>
                        <?php 
                        // Reset pointer jadwal
                        mysqli_data_seek($jadwal, 0);
                        while ($j = $jadwal->fetch_assoc()): 
                            if ($j['id_jadwal'] != 6): // Jangan tampilkan jadwal default di opsi
                        ?>
                            <option value="<?php echo $j['id_jadwal']; ?>"><?php echo htmlspecialchars($j['judul']); ?></option>
                        <?php 
                            endif;
                        endwhile; 
                        ?>
                    </select>
                </div>
                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 rounded mr-2">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Produk -->
    <div id="modalTambah" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
            <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
            <h2 class="text-xl font-bold mb-4 text-blue-700 text-center">Tambah Produk</h2>
            <form id="formTambahProduk" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Nama Produk <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_produk" required class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none">
                </div>
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Kategori <span class="text-red-500">*</span></label>
                    <select name="id_kategori" required class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none">
                        <option value="">Pilih Kategori</option>
                        <?php 
                        // Reset pointer kategori
                        mysqli_data_seek($kategori, 0);
                        while ($k = $kategori->fetch_assoc()): 
                        ?>
                            <option value="<?php echo $k['id_kategori']; ?>"><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Deskripsi <span class="text-red-500">*</span></label>
                    <textarea name="deskripsi" required class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Foto Produk <span class="text-red-500">*</span></label>
                    <input type="file" name="foto_produk" accept="image/*" required class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none">
                    <small class="text-gray-500">Format: JPG, PNG, GIF. Maksimal 5MB</small>
                </div>
                <div class="mb-3">
                    <label class="block mb-1 font-medium">Jadwal Kegiatan</label>
                    <select name="id_jadwal" class="w-full border px-3 py-2 rounded focus:border-blue-500 focus:outline-none">
                        <option value="6">-- Kosongkan Jadwal --</option>
                        <?php 
                        // Reset pointer jadwal
                        mysqli_data_seek($jadwal, 0);
                        while ($j = $jadwal->fetch_assoc()): 
                            if ($j['id_jadwal'] != 6): // Jangan tampilkan jadwal default di opsi
                        ?>
                            <option value="<?php echo $j['id_jadwal']; ?>"><?php echo htmlspecialchars($j['judul']); ?></option>
                        <?php 
                            endif;
                        endwhile; 
                        ?>
                    </select>
                </div>
                <input type="hidden" name="id_pelaku" value="<?php echo $id_pelaku; ?>">
                <div class="flex justify-end mt-4">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded mr-2">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('btnTambah').onclick = function() {
            document.getElementById('modalTambah').classList.remove('hidden');
        };
        
        function closeModal() {
            document.getElementById('modalTambah').classList.add('hidden');
            // Reset form
            document.getElementById('formTambahProduk').reset();
            // Reset validation styling
            document.querySelectorAll('.border-red-500').forEach(el => {
                el.classList.remove('border-red-500');
            });
        }
        
        function closeEditModal() {
            document.getElementById('modalEdit').classList.add('hidden');
            // Reset form
            document.getElementById('formEditProduk').reset();
            // Reset validation styling
            document.querySelectorAll('.border-red-500').forEach(el => {
                el.classList.remove('border-red-500');
            });
        }
        
        function editProduct(id) {
            // Fetch product data
            fetch(`/media_promosi/pelaku_ikm/get_produk_pelaku.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        const product = data.data;
                        document.getElementById('editIdProduk').value = product.id_produk;
                        document.getElementById('editNamaProduk').value = product.nama_produk;
                        document.getElementById('editIdKategori').value = product.id_kategori;
                        document.getElementById('editDeskripsi').value = product.deskripsi;
                        document.getElementById('editIdJadwal').value = product.id_jadwal;
                        
                        // Show current photo
                        const currentPhoto = document.getElementById('currentPhoto');
                        if (product.foto_produk) {
                            currentPhoto.innerHTML = `
                                <div class="mt-2">
                                    <p class="text-sm text-gray-600 mb-1">Foto saat ini:</p>
                                    <img src="/media_promosi/${product.foto_produk}" alt="Current photo" class="w-20 h-20 object-cover rounded border">
                                </div>
                            `;
                        } else {
                            currentPhoto.innerHTML = '<p class="text-sm text-gray-500">Tidak ada foto</p>';
                        }
                        
                        document.getElementById('modalEdit').classList.remove('hidden');
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire('Error', 'Terjadi kesalahan saat mengambil data produk', 'error');
                });
        }
        
        function deleteProduct(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data produk yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/media_promosi/pelaku_ikm/hapus_produk_pelaku_ikm.php?id=${id}`, {
                        method: 'DELETE'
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
                            Swal.fire('Error', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error', 'Terjadi kesalahan saat menghapus produk', 'error');
                    });
                }
            });
        }
        
        document.getElementById('formTambahProduk').onsubmit = function(e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);
            
            // Validasi form di sisi client (jadwal kegiatan tidak wajib)
            const requiredFields = ['nama_produk', 'id_kategori', 'deskripsi'];
            let isValid = true;
            
            requiredFields.forEach(field => {
                const input = form.querySelector(`[name="${field}"]`);
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('border-red-500');
                } else {
                    input.classList.remove('border-red-500');
                }
            });
            
            const fileInput = form.querySelector('[name="foto_produk"]');
            if (!fileInput.files[0]) {
                isValid = false;
                fileInput.classList.add('border-red-500');
            } else {
                fileInput.classList.remove('border-red-500');
            }
            
            if (!isValid) {
                Swal.fire('Peringatan', 'Mohon lengkapi semua field yang diperlukan', 'warning');
                return;
            }
            
            // Tampilkan loading
            Swal.fire({
                title: 'Sedang menyimpan...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('/media_promosi/pelaku_ikm/tambah_produk_pelaku.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                Swal.close();
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        closeModal();
                        // Reload halaman untuk menampilkan produk baru
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Gagal', 'Terjadi kesalahan saat mengirim data', 'error');
            });
        };
        
        document.getElementById('formEditProduk').onsubmit = function(e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);
            
            // Validasi form di sisi client (jadwal kegiatan tidak wajib untuk edit)
            const requiredFields = ['nama_produk', 'id_kategori', 'deskripsi'];
            let isValid = true;
            
            requiredFields.forEach(field => {
                const input = form.querySelector(`[name="${field}"]`);
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('border-red-500');
                } else {
                    input.classList.remove('border-red-500');
                }
            });
            
            if (!isValid) {
                Swal.fire('Peringatan', 'Mohon lengkapi semua field yang diperlukan', 'warning');
                return;
            }
            
            // Tampilkan loading
            Swal.fire({
                title: 'Sedang menyimpan...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            fetch('/media_promosi/pelaku_ikm/edit_produk_pelaku_ikm.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                Swal.close();
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        closeEditModal();
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Gagal', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Gagal', 'Terjadi kesalahan saat mengirim data', 'error');
            });
        };
        
        // Close modal when clicking outside
        document.getElementById('modalTambah').onclick = function(e) {
            if (e.target === this) closeModal();
        };
        
        document.getElementById('modalEdit').onclick = function(e) {
            if (e.target === this) closeEditModal();
        };
    </script>
</body>
</html>
