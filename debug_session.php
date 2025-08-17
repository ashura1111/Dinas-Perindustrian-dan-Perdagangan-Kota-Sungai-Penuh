<?php
session_start();
echo "<h1>Debug Session Info</h1>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session data:\n";
print_r($_SESSION);

if (isset($_SESSION['role'])) {
    echo "\nUser is logged in with role: " . $_SESSION['role'] . "\n";
    echo "This will trigger redirect\n";
} else {
    echo "\nNo user logged in, login page should be shown\n";
}
echo "</pre>";

echo "<br><a href='halamanLogin.php'>Go to Login Page</a>";
echo "<br><a href='index.php'>Go to Index Page</a>";
echo "<br><a href='test.php'>Test PHP</a>";
?>
