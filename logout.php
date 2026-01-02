<?php
session_start();
session_destroy();
header("Location: index.php"); // Redirects to the home page after logout
exit();
?>
