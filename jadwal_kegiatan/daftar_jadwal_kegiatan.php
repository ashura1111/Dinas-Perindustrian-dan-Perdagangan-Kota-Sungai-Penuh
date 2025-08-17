<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
$query = "SELECT * FROM jadwal_kegiatan ORDER BY created_at DESC";
$jadwal = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Jadwal Kegiatan - Dinas Perindustrian dan Perdagangan</title>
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
            Daftar Jadwal Kegiatan
          </h1>
          <button id="btnTambah" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center space-x-2 shadow-md hover:shadow-lg">
            <i class="fas fa-plus"></i>
            <span>Tambah Jadwal Kegiatan</span>
          </button>
        </div>
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gradient-to-r from-gray-800 to-gray-700">
                <tr>
                  <th class="px-6 py-4 text-white text-sm font-semibold uppercase">No</th>
                  <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Judul</th>
                  <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Penyelenggara</th>
                  <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Waktu Mulai</th>
                  <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Waktu Berakhir</th>
                  <th class="px-6 py-4 text-white text-sm font-semibold uppercase">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <?php 
                if (mysqli_num_rows($jadwal) > 0):
                    $no = 1;
                    while($row = mysqli_fetch_assoc($jadwal)): 
                ?>
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo $no++; ?></td>
                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['judul']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-800 text-center"><?php echo htmlspecialchars($row['penyelenggara']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-800 text-center">
                        <?php echo date('d-m-Y H:i', strtotime($row['waktu_mulai'])); ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-800 text-center">
                        <?php echo date('d-m-Y H:i', strtotime($row['waktu_berakhir'])); ?>
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2 text-center">
                        <button onclick="openEditModal(<?php echo $row['id_jadwal']; ?>)" 
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-md transition duration-200">
                            <i class="fas fa-pen"></i> Edit
                        </button>
                        <button onclick="deleteJadwal(<?php echo $row['id_jadwal']; ?>)" 
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md transition duration-200"
                                data-id="<?php echo $row['id_jadwal']; ?>">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
                <?php 
                    endwhile;
                endif; 
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
  </div>
  <?php include '../templates/footer.php'; ?>

  <!-- Modal Tambah Jadwal Kegiatan -->
  <div id="modalTambah" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto mt-20 p-6">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Jadwal Kegiatan</h2>
        <button onclick="closeModal('modalTambah')" class="text-gray-400 hover:text-gray-600">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      <form id="formTambah" class="space-y-4">
        <div class="form-group space-y-4">
          <div>
            <label for="judul" class="block text-sm font-medium text-gray-700">Judul:</label>
            <input type="text" id="judul" name="judul" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="penyelenggara" class="block text-sm font-medium text-gray-700">Penyelenggara:</label>
            <input type="text" id="penyelenggara" name="penyelenggara" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="waktu_mulai" class="block text-sm font-medium text-gray-700">Waktu Mulai:</label>
            <input type="datetime-local" id="waktu_mulai" name="waktu_mulai" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="waktu_berakhir" class="block text-sm font-medium text-gray-700">Waktu Berakhir:</label>
            <input type="datetime-local" id="waktu_berakhir" name="waktu_berakhir" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
        </div>
        <div class="flex justify-end space-x-2 pt-4">
          <button type="button" onclick="closeModal('modalTambah')" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Batal</button>
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Edit Jadwal Kegiatan -->
  <div id="modalEdit" class="modal fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="modal-content bg-white rounded-xl shadow-xl w-full max-w-xl mx-auto mt-20 p-6">
      <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Jadwal Kegiatan</h2>
        <button onclick="closeModal('modalEdit')" class="text-gray-400 hover:text-gray-600">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>
      <form action="edit_jadwal_kegiatan.php" method="post">
        <input type="hidden" id="editId" name="id_jadwal">
        <div class="form-group">
          <div>
            <label for="editJudul" class="block text-sm font-medium text-gray-700">Judul:</label>
            <input type="text" id="editJudul" name="judul" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="editPenyelenggara" class="block text-sm font-medium text-gray-700">Penyelenggara:</label>
            <input type="text" id="editPenyelenggara" name="penyelenggara" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="editWaktuMulai" class="block text-sm font-medium text-gray-700">Waktu Mulai:</label>
            <input type="datetime-local" id="editWaktuMulai" name="waktu_mulai" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label for="editWaktuBerakhir" class="block text-sm font-medium text-gray-700">Waktu Berakhir:</label>
            <input type="datetime-local" id="editWaktuBerakhir" name="waktu_berakhir" required class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>
        </div>
        <div class="modal-footer flex justify-end pt-4">
          <button type="button" class="btn btn-gray" onclick="closeModal('modalEdit')">Batal</button>
          <button type="submit" class="btn btn-blue ml-2">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.getElementById('btnTambah').onclick = function() {
      document.getElementById('modalTambah').style.display = 'block';
    };

    function openEditModal(id) {
      fetch(`get_jadwal_kegiatan.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
          document.getElementById('editId').value = data.id_jadwal;
          document.getElementById('editJudul').value = data.judul;
          document.getElementById('editPenyelenggara').value = data.penyelenggara;
          // Convert MySQL datetime to input datetime-local format
          const waktuMulai = data.waktu_mulai.replace(' ', 'T');
          const waktuBerakhir = data.waktu_berakhir.replace(' ', 'T');
          document.getElementById('editWaktuMulai').value = waktuMulai;
          document.getElementById('editWaktuBerakhir').value = waktuBerakhir;
          document.getElementById('modalEdit').style.display = 'block';
        });
    }

    function closeModal(modalId) {
      document.getElementById(modalId).style.display = 'none';
    }

    function confirmDelete(id) {
      if (confirm('Apakah Anda yakin ingin menghapus jadwal kegiatan ini?')) {
        window.location.href = `hapus_jadwal_kegiatan.php?id=${id}`;
      }
    }

    window.onclick = function(event) {
      if (event.target.className === 'modal') {
        event.target.style.display = 'none';
      }
    };

    // Form submission for adding event
    document.querySelector('#modalTambah form').addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('tambah_jadwal_kegiatan.php', {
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

    // Form submission for editing event
    document.querySelector('#modalEdit form').addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('edit_jadwal_kegiatan.php', {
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
    function deleteJadwal(id) {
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
                fetch('hapus_jadwal_kegiatan.php?id=' + id)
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
            deleteJadwal(this.dataset.id);
            return false;
        }
    });
  </script>
</body>
</html>
