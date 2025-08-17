<?php
session_start();
session_destroy();
echo "Session cleared!<br>";
echo "<a href='index.php'>Go to Index</a><br>";
echo "<a href='halamanLogin.php'>Go to Login</a>";
?>
