<?php
session_start();
require_once '../config/koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Username dan password harus diisi.'
        ]);
        exit;
    }

    // Update query to get all needed user data including status
    $stmt = $conn->prepare("SELECT id_pengguna, username, nama, role, status FROM pengguna WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // Cek status persetujuan untuk pelaku_ikm
        $userStatus = $user['status'];
        
        // Untuk pelaku_ikm, harus memiliki status 'active' untuk bisa login
        if ($user['role'] === 'pelaku_ikm') {
            if ($userStatus === 'pending' || $userStatus === null || $userStatus === '') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Akun Anda sedang menunggu persetujuan admin. Silakan tunggu konfirmasi lebih lanjut.'
                ]);
                exit;
            } elseif ($userStatus === 'rejected') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Akun Anda telah ditolak oleh admin. Silakan hubungi administrator untuk informasi lebih lanjut.'
                ]);
                exit;
            } elseif ($userStatus !== 'active') {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Akun Anda tidak aktif. Silakan hubungi administrator.'
                ]);
                exit;
            }
        }

        $_SESSION['user_id'] = $user['id_pengguna'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            $redirect = '/media_promosi/admin/dashboard.php';
        } elseif ($user['role'] === 'pelaku_ikm') {
            $redirect = '/media_promosi/pelaku_ikm/produk_saya.php';
        } else {
            // Jika ada role lain, bisa tambahkan di sini
            $redirect = '/media_promosi/index.php';
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Login berhasil! Selamat datang ' . $user['nama'],
            'redirect' => $redirect
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Username atau password salah!'
        ]);
    }
    exit;
}
?>