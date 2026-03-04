<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SESSION['role'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/dashboard.php');
    exit();
}

$id_tarif = $_POST['id_tarif'];
$jenis_kendaraan = $_POST['jenis_kendaraan'];
$tarif_per_jam = $_POST['tarif_per_jam'];

// Validasi
$allowed_types = ['motor', 'mobil', 'lainnya'];
if (empty($jenis_kendaraan) || !in_array($jenis_kendaraan, $allowed_types) || !is_numeric($tarif_per_jam) || $tarif_per_jam < 0) {
    header('Location: ../pages/manage_tariffs.php?status=error&message=Data yang dimasukkan tidak valid.');
    exit();
}

if (empty($id_tarif)) {
    // INSERT
    $sql = "INSERT INTO tb_tarif (jenis_kendaraan, tarif_per_jam) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sd', $jenis_kendaraan, $tarif_per_jam);
    if ($stmt->execute()) {
        header('Location: ../pages/manage_tariffs.php?status=success&message=Tarif baru berhasil ditambahkan.');
    } else {
        header('Location: ../pages/manage_tariffs.php?status=error&message=Gagal menambahkan tarif.');
    }
} else {
    // UPDATE
    $sql = "UPDATE tb_tarif SET jenis_kendaraan = ?, tarif_per_jam = ? WHERE id_tarif = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sdi', $jenis_kendaraan, $tarif_per_jam, $id_tarif);
    if ($stmt->execute()) {
        header('Location: ../pages/manage_tariffs.php?status=success&message=Data tarif berhasil diperbarui.');
    } else {
        header('Location: ../pages/manage_tariffs.php?status=error&message=Gagal memperbarui data.');
    }
}

$stmt->close();
$conn->close();
exit();
?>
