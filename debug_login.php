<?php
// File untuk debugging login admin
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config/koneksi.php';

echo "<h2>Debug Login Process</h2>";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h3>1. Input Data:</h3>";
    echo "Username: " . htmlspecialchars($username) . "<br>";
    echo "Password: " . htmlspecialchars($password) . "<br>";
    
    if (empty($username) || empty($password)) {
        echo "<div style='color: red;'>❌ Username atau password kosong</div>";
        exit;
    }
    
    echo "<h3>2. Database Query:</h3>";
    
    // Query untuk debug
    $stmt = $conn->prepare("SELECT id_pengguna, username, nama, role, status FROM pengguna WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    echo "Query: SELECT id_pengguna, username, nama, role, status FROM pengguna WHERE username = '$username' AND password = '$password'<br>";
    echo "Result count: " . $result->num_rows . "<br>";
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        echo "<h3>3. User Data Found:</h3>";
        echo "<pre>" . print_r($user, true) . "</pre>";
        
        $userStatus = $user['status'] ?? 'active';
        echo "Detected Status: " . htmlspecialchars($userStatus) . "<br>";
        
        if ($user['role'] === 'admin') {
            echo "<h3>4. Admin Login:</h3>";
            echo "✅ User adalah admin, setting session...<br>";
            
            $_SESSION['user_id'] = $user['id_pengguna'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            
            echo "Session data set:<br>";
            echo "- user_id: " . $_SESSION['user_id'] . "<br>";
            echo "- username: " . $_SESSION['username'] . "<br>";
            echo "- nama: " . $_SESSION['nama'] . "<br>";
            echo "- role: " . $_SESSION['role'] . "<br>";
            
            echo "<br>✅ <strong>LOGIN BERHASIL!</strong><br>";
            echo "Redirect ke: <a href='/media_promosi/admin/dashboard.php'>/media_promosi/admin/dashboard.php</a><br>";
            
        } else if ($user['role'] === 'pelaku_ikm') {
            echo "<h3>4. Pelaku IKM Login Check:</h3>";
            if ($userStatus !== 'active') {
                echo "❌ Pelaku IKM tidak active (status: $userStatus)<br>";
            } else {
                echo "✅ Pelaku IKM active, login berhasil<br>";
            }
        }
        
    } else {
        echo "<h3>3. User Not Found:</h3>";
        echo "❌ Username atau password salah<br>";
        
        // Cek apakah user ada tapi password salah
        $stmt2 = $conn->prepare("SELECT username, password FROM pengguna WHERE username = ?");
        $stmt2->bind_param("s", $username);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        
        if ($result2->num_rows > 0) {
            $userData = $result2->fetch_assoc();
            echo "Username ditemukan, tapi password tidak cocok<br>";
            echo "Password di database: " . htmlspecialchars($userData['password']) . "<br>";
        } else {
            echo "Username tidak ditemukan di database<br>";
        }
    }
    
} else {
    // Tampilkan form
    ?>
    <form method="POST">
        <div style="margin-bottom: 10px;">
            <label>Username:</label><br>
            <input type="text" name="username" value="admin" style="padding: 5px; width: 200px;">
        </div>
        <div style="margin-bottom: 10px;">
            <label>Password:</label><br>
            <input type="text" name="password" value="admin123" style="padding: 5px; width: 200px;">
        </div>
        <button type="submit" style="padding: 10px 20px; background: #007cba; color: white; border: none;">Test Login</button>
    </form>
    
    <h3>Current Session Data:</h3>
    <pre><?php print_r($_SESSION); ?></pre>
    <?php
}

$conn->close();
?>
