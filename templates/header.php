<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (isset($_SESSION['username'])) {
    include_once $_SERVER['DOCUMENT_ROOT'].'/media_promosi/config/koneksi.php';
    $username = mysqli_real_escape_string($conn, $_SESSION['username']);
    $query = "SELECT nama FROM pengguna WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    $nama = htmlspecialchars($user['nama'] ?? '', ENT_QUOTES);
}
?>
<header class="bg-white shadow-md">
    <div class="container mx-auto px-4 py-4 flex items-center justify-between">
        <div class="flex items-center">
            <img alt="Logo Dinas Perindustrian dan Perdagangan" class="w-16 h-16 mr-3" src="/media_promosi/img/logo.png"/>
            <h1 class="text-3xl font-bold text-gray-800">
                Dinas Perindustrian dan Perdagangan Kota Sungai Penuh
            </h1>
        </div>
        <nav class="flex space-x-4">
            <?php if (isset($_SESSION['username'])): ?>
                <span class="text-gray-900 flex items-center">
                    <i class="fas fa-user mr-1"></i>
                    <?php echo htmlspecialchars($nama ?: $_SESSION['username']); ?>
                </span>
                <a class="hover:text-blue-500 text-gray-900 flex items-center" href="/media_promosi/auth/logout.php">
                    <i class="fas fa-sign-out-alt mr-1"></i>
                    Keluar
                </a>
            <?php else: ?>
                <a class="hover:text-blue-500 text-gray-900 flex items-center" href="/media_promosi/halamanLogin.php">
                    <i class="fas fa-sign-in-alt mr-1"></i>
                    Masuk
                </a>
            <?php endif; ?>
        </nav>
    </div>
</header>
