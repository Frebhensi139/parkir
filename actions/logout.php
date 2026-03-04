<?php
session_start();

require_once '../config/database.php';
require_once '../includes/logger.php';

if (isset($_SESSION['user_id'])) {
    write_log($conn, $_SESSION['user_id'], "User logout dari sistem");
}

// Hapus semua variabel session
session_unset();

// Hancurkan session
session_destroy();

// Redirect ke halaman login
header('Location: ../public/index.php');
exit();
?>
