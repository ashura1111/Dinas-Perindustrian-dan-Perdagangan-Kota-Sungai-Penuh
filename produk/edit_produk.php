<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $id_produk = $_POST['id_produk'];
        $foto_produk = null;
        $id_jadwal = !empty($_POST['id_jadwal']) ? $_POST['id_jadwal'] : 6;

        if (isset($_FILES['foto_produk']) && $_FILES['foto_produk']['error'] == 0) {
            // Get and delete old photo
            $stmt = $conn->prepare("SELECT foto_produk FROM produk WHERE id_produk = ?");
            $stmt->bind_param("i", $id_produk);
            $stmt->execute();
            $old_foto = $stmt->get_result()->fetch_assoc()['foto_produk'];
            
            if ($old_foto && file_exists('../' . $old_foto)) {
                unlink('../' . $old_foto);
            }

            // Upload new photo
            $foto_produk = 'uploads/' . time() . '_' . basename($_FILES['foto_produk']['name']);
            if (!move_uploaded_file($_FILES['foto_produk']['tmp_name'], '../' . $foto_produk)) {
                throw new Exception('Gagal mengupload foto');
            }
        }

        if ($foto_produk) {
            $stmt = $conn->prepare("UPDATE produk SET nama_produk=?, id_kategori=?, foto_produk=?, deskripsi=?, id_pelaku=?, id_jadwal=? WHERE id_produk=?");
            $stmt->bind_param("sissiii", 
                $_POST['nama_produk'],
                $_POST['id_kategori'],
                $foto_produk,
                $_POST['deskripsi'],
                $_POST['id_pelaku'],
                $id_jadwal,
                $id_produk
            );
        } else {
            $stmt = $conn->prepare("UPDATE produk SET nama_produk=?, id_kategori=?, deskripsi=?, id_pelaku=?, id_jadwal=? WHERE id_produk=?");
            $stmt->bind_param("sssiii", 
                $_POST['nama_produk'],
                $_POST['id_kategori'],
                $_POST['deskripsi'],
                $_POST['id_pelaku'],
                $id_jadwal,
                $id_produk
            );
        }

        if (!$stmt->execute()) {
            throw new Exception('Gagal memperbarui data: ' . $stmt->error);
        }

        echo json_encode(['status' => 'success', 'message' => 'Produk berhasil diperbarui']);

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>
