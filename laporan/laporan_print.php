<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan - Dinas Perindustrian dan Perdagangan Kota Sungai Penuh</title>
  <style>
    @page {
      size: A4;
      margin: 2cm;
    }
    body, html {
      font-family: 'Times New Roman', Times, serif;
      margin: 0;
      padding: 0;
      height: 100%;
      font-size: 12pt;
      line-height: 1.5;
    }
    .container {
      width: 21cm;
      margin: 0 auto;
      padding: 20px;
    }
    .kop-surat {
      border-bottom: 3px double #000;
      padding-bottom: 20px;
      margin-bottom: 30px;
      position: relative;
      min-height: 120px;
    }
    .header {
      text-align: center;
      padding-left: 100px;
      padding-right: 100px;
    }
    .header img {
      width: 80px;
      position: absolute;
      left: 0;
      top: 0;
    }
    .header h1 {
      margin: 0;
      font-size: 16pt;
      font-weight: bold;
      text-transform: uppercase;
      padding-top: 10px;
    }
    .header h2 {
      margin: 5px 0;
      font-size: 14pt;
    }
    .header p {
      margin: 3px 0;
      font-size: 11pt;
    }
    .content {
      margin-top: 30px;
    }
    .nomor-surat {
      text-align: center;
      margin: 20px 0;
      text-decoration: underline;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
    }
    table, th, td {
      border: 1px solid #000;
    }
    th {
      background-color: #f0f0f0;
      font-weight: bold;
      text-align: center;
      padding: 10px;
    }
    td {
      padding: 8px;
      text-align: left;
    }
    .signature {
      margin-top: 20px;
      text-align: right;
      float: right;
      width: 250px;
    }
    .signature p {
      margin: 0;
      line-height: 1.5;
    }
    .tanggal {
      margin-top: 15px;
      margin-bottom: 30px;
    }
    .stempel-area {
      height: 100px;
    }
  </style>
  <script>
    window.onload = function() {
      const urlParams = new URLSearchParams(window.location.search);
      const category = urlParams.get('category');
      if (category) {
        filterByCategory(category);
      }
      setTimeout(() => {
        window.print();
      }, 500);
    }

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
  </script>
</head>
<body>
  <div class="container">
    <div class="kop-surat">
      <div class="header">
        <img src="/media_promosi/img/logo.png" alt="Logo">
        <h1>PEMERINTAH KOTA SUNGAI PENUH</h1>
        <h2>DINAS PERINDUSTRIAN DAN PERDAGANGAN</h2>
        <p>Jl. Jend. Ahmad Yani, Kel. Pasar Sungai Penuh, Kecamatan Sungai Penuh, Kota Sungai Penuh, Jambi</p>
        <p>Telepon: (0748) 233008</p>
      </div>
    </div>

    <div class="nomor-surat">
      <h3>LAPORAN DATA PRODUK IKM</h3>
    </div>

    <div class="content">
      <?php
      session_start();
      if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
          header('Location: /media_promosi/halamanLogin.php');
          exit;
      }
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
      ?>
      <table>
        <thead>
          <tr>
            <th width="5%">No</th>
            <th width="12%">Nama Produk</th>
            <th width="8%">Kategori</th>
            <th width="45%">Deskripsi</th>
            <th width="15%">Pelaku IKM</th>
            <th width="15%">Jadwal Kegiatan</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          while ($row = mysqli_fetch_assoc($result)) {
          ?>
            <tr>
              <td><?php echo $no++; ?></td>
              <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
              <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
              <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
              <td><?php echo htmlspecialchars($row['pelaku_ikm']); ?></td>
              <td><?php echo htmlspecialchars($row['jadwal_kegiatan']); ?></td>
            </tr>
          <?php
          }
          ?>
        </tbody>
      </table>
    </div>

    <div class="signature">
      <div class="tanggal">
        Kota Sungai Penuh, <?php echo date('d F Y'); ?>
      </div>
      <p>Kepala Dinas Perindustrian dan</p>
      <p>Perdagangan Kota Sungai Penuh</p>
      <div class="stempel-area"></div>
      <p><strong><u>Safrizal,SP, M.Si</u></strong></p>
      <p>NIP. 197405292000031004</p>
    </div>
  </div>
</body>
</html>