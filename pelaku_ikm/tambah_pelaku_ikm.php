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
        // Validate inputs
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
            $stmt = $conn->prepare("SELECT id_pelaku FROM pelaku_ikm WHERE nib = ?");
            $stmt->bind_param("s", $_POST['nib']);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                throw new Exception('NIB sudah terdaftar');
            }
        }

        // Insert data (tanpa nama_penanggung_jawab)
        $stmt = $conn->prepare("INSERT INTO pelaku_ikm (nama_kelompok_usaha, nib, alamat_usaha, telpon) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", 
            $_POST['nama_kelompok_usaha'],
            $_POST['nib'],
            $_POST['alamat_usaha'],
            $_POST['telpon']
        );

        if (!$stmt->execute()) {
            throw new Exception('Gagal menyimpan data: ' . $stmt->error);
        }

        echo json_encode(['status' => 'success', 'message' => 'Data pelaku IKM berhasil ditambahkan']);

    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}
?>
?>
