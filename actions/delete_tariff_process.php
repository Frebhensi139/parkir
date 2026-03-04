<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SESSION['role'] !== 'admin' || !isset($_GET['id'])) {
    header('Location: ../pages/dashboard.php');
    exit();
}

$id_tarif = (int)$_GET['id'];

$sql = "DELETE FROM tb_tarif WHERE id_tarif = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id_tarif);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        header('Location: ../pages/manage_tariffs.php?status=success&message=Tarif berhasil dihapus.');
    } else {
        header('Location: ../pages/manage_tariffs.php?status=error&message=Tarif tidak ditemukan.');
    }
} else {
    header('Location: ../pages/manage_tariffs.php?status=error&message=Gagal menghapus tarif.');
}

$stmt->close();
$conn->close();
exit();
?>
