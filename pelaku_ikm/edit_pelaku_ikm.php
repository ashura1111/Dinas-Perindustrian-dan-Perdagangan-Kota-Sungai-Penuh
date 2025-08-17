<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: /media_promosi/halamanLogin.php');
    exit;
}

include '../config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id_pelaku = filter_var($_POST['id_pelaku'], FILTER_VALIDATE_INT);
        if (!$id_pelaku) {
            throw new Exception('ID tidak valid');
        }

        // Validate required fields
        $required_fields = ['nama_kelompok_usaha', 'alamat_usaha', 'telpon'];
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                throw new Exception("Field $field harus diisi");
            }
        }

        // Handle NIB - allow empty or numeric values
        $_POST['nib'] = trim($_POST['nib']);
        if (!empty($_POST['nib']) && !ctype_digit($_POST['nib'])) {
            throw new Exception('NIB harus berupa angka');
        }

        // Check NIB duplicate only if NIB is not empty
        if (!empty($_POST['nib'])) {
            $stmt = $conn->prepare("SELECT id_pelaku FROM pelaku_ikm WHERE nib = ? AND id_pelaku != ?");
            $stmt->bind_param("si", $_POST['nib'], $id_pelaku);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                throw new Exception('NIB sudah terdaftar');
            }
        }

        // Update data
        $stmt = $conn->prepare("UPDATE pelaku_ikm SET nama_kelompok_usaha=?, nib=?, alamat_usaha=?, telpon=? WHERE id_pelaku=?");
        $stmt->bind_param("ssssi", 
            $_POST['nama_kelompok_usaha'],
            $_POST['nib'],
            $_POST['alamat_usaha'],
            $_POST['telpon'],
            $id_pelaku
        );

        if (!$stmt->execute()) {
            throw new Exception('Gagal memperbarui data: ' . $stmt->error);
        }

        echo json_encode(['status' => 'success', 'message' => 'Data pelaku IKM berhasil diperbarui']);

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>
