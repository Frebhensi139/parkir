<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../includes/logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/parked_vehicles.php');
    exit();
}

$id_parkir = (int)$_POST['id_parkir'];
$durasi_jam = (int)$_POST['durasi_jam'];
$biaya_total = (float)$_POST['biaya_total'];
$id_user = $_SESSION['user_id'];

// 1. Ambil data transaksi untuk mendapatkan ID Area
$stmt = $conn->prepare("SELECT id_area, id_kendaraan FROM tb_transaksi WHERE id_parkir = ? AND status = 'masuk'");
$stmt->bind_param('i', $id_parkir);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: ../pages/parked_vehicles.php?status=error&message=Data tidak ditemukan atau sudah diproses.');
    exit();
}

$data = $result->fetch_assoc();
$id_area = $data['id_area'];
$id_kendaraan = $data['id_kendaraan'];
$stmt->close();

// 2. Mulai Transaksi
$conn->begin_transaction();

try {
    // A. Update status transaksi menjadi 'keluar'
    $upd_t = $conn->prepare("UPDATE tb_transaksi SET waktu_keluar = NOW(), durasi_jam = ?, biaya_total = ?, status = 'keluar' WHERE id_parkir = ?");
    $upd_t->bind_param('idi', $durasi_jam, $biaya_total, $id_parkir);
    $upd_t->execute();
    $upd_t->close();

    // B. Update kapasitas area (terisi berkurang 1)
    $conn->query("UPDATE tb_area_parkir SET terisi = terisi - 1 WHERE id_area = $id_area");

    // C. Ambil plat nomor untuk log
    $k_stmt = $conn->prepare("SELECT plat_nomor FROM tb_kendaraan WHERE id_kendaraan = ?");
    $k_stmt->bind_param('i', $id_kendaraan);
    $k_stmt->execute();
    $plat_nomor = $k_stmt->get_result()->fetch_assoc()['plat_nomor'];
    $k_stmt->close();

    // D. Catat Log
    write_log($conn, $id_user, "Memproses kendaraan keluar: $plat_nomor. Biaya: Rp " . number_format($biaya_total, 0, ',', '.'));

    $conn->commit();
    header("Location: ../pages/parked_vehicles.php?status=success&message=Kendaraan $plat_nomor berhasil diproses keluar. Total biaya: Rp " . number_format($biaya_total, 0, ',', '.'));
} catch (Exception $e) {
    $conn->rollback();
    header('Location: ../pages/parked_vehicles.php?status=error&message=Terjadi kesalahan sistem: ' . $e->getMessage());
}

$conn->close();
exit();
?>
