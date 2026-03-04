<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SESSION['role'] !== 'admin' || !isset($_GET['id'])) {
    header('Location: ../pages/dashboard.php');
    exit();
}

$id_user_to_delete = (int)$_GET['id'];
$current_user_id = $_SESSION['user_id'];

// Mencegah admin menghapus dirinya sendiri
if ($id_user_to_delete === $current_user_id) {
    header('Location: ../pages/manage_users.php?status=error&message=Anda tidak dapat menghapus akun Anda sendiri.');
    exit();
}

$sql = "DELETE FROM tb_user WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id_user_to_delete);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        require_once '../includes/logger.php';
        write_log($conn, $current_user_id, "Menghapus pengguna dengan ID: $id_user_to_delete");
        header('Location: ../pages/manage_users.php?status=success&message=Pengguna berhasil dihapus.');
    } else {
        header('Location: ../pages/manage_users.php?status=error&message=Pengguna tidak ditemukan.');
    }
} else {
    header('Location: ../pages/manage_users.php?status=error&message=Gagal menghapus pengguna.');
}

$stmt->close();
$conn->close();
exit();
?>
