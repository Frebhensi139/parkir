<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';
require_once '../includes/logger.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/vehicle_entry.php');
    exit();
}

$plat_nomor = strtoupper(trim($_POST['plat_nomor']));
$pemilik = trim($_POST['pemilik']);
$warna = trim($_POST['warna']);
$jenis_kendaraan = $_POST['jenis_kendaraan'];
$id_area = (int)$_POST['id_area'];
$id_user = $_SESSION['user_id'];

// 1. Validasi input
if (empty($plat_nomor) || empty($pemilik) || empty($warna) || empty($jenis_kendaraan) || empty($id_area)) {
    header('Location: ../pages/vehicle_entry.php?status=error&message=Semua field wajib diisi.');
    exit();
}

// 2. Cek apakah kendaraan sudah ada di dalam (status masih 'masuk')
$check_sql = "SELECT id_parkir FROM tb_transaksi WHERE plat_nomor_manual = ? AND status = 'masuk'";
// Catatan: Saya akan menambahkan kolom plat_nomor_manual di tb_transaksi jika belum ada, 
// atau menggunakan relasi ke tb_kendaraan. Untuk kemudahan tugas ini, kita gunakan input manual.
// Mari kita sesuaikan querynya untuk mengecek plat nomor.

$stmt = $conn->prepare("SELECT t.id_parkir FROM tb_transaksi t 
                        JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan 
                        WHERE k.plat_nomor = ? AND t.status = 'masuk'");
$stmt->bind_param('s', $plat_nomor);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    header('Location: ../pages/vehicle_entry.php?status=error&message=Kendaraan dengan plat nomor ini sudah ada di dalam area parkir.');
    exit();
}
$stmt->close();

// 3. Cek kapasitas area lagi (untuk menghindari race condition)
$area_stmt = $conn->prepare("SELECT kapasitas, terisi FROM tb_area_parkir WHERE id_area = ?");
$area_stmt->bind_param('i', $id_area);
$area_stmt->execute();
$area_data = $area_stmt->get_result()->fetch_assoc();
if ($area_data['terisi'] >= $area_data['kapasitas']) {
    header('Location: ../pages/vehicle_entry.php?status=error&message=Maaf, area parkir ini sudah penuh.');
    exit();
}
$area_stmt->close();

// 4. Mulai Transaksi Database
$conn->begin_transaction();

try {
    // A. Cek/Simpan data kendaraan ke tb_kendaraan
    $k_stmt = $conn->prepare("SELECT id_kendaraan FROM tb_kendaraan WHERE plat_nomor = ?");
    $k_stmt->bind_param('s', $plat_nomor);
    $k_stmt->execute();
    $k_result = $k_stmt->get_result();
    
    if ($k_result->num_rows > 0) {
        $id_kendaraan = $k_result->fetch_assoc()['id_kendaraan'];
        // Update data kendaraan jika sudah ada (opsional, tapi bagus untuk sinkronisasi)
        $upd_k = $conn->prepare("UPDATE tb_kendaraan SET pemilik = ?, warna = ?, jenis_kendaraan = ? WHERE id_kendaraan = ?");
        $upd_k->bind_param('sssi', $pemilik, $warna, $jenis_kendaraan, $id_kendaraan);
        $upd_k->execute();
        $upd_k->close();
    } else {
        $ins_k = $conn->prepare("INSERT INTO tb_kendaraan (plat_nomor, jenis_kendaraan, pemilik, warna) VALUES (?, ?, ?, ?)");
        $ins_k->bind_param('ssss', $plat_nomor, $jenis_kendaraan, $pemilik, $warna);
        $ins_k->execute();
        $id_kendaraan = $conn->insert_id;
        $ins_k->close();
    }
    $k_stmt->close();

    // B. Simpan transaksi masuk
    $t_stmt = $conn->prepare("INSERT INTO tb_transaksi (id_kendaraan, id_area, waktu_masuk, status, id_user_petugas) VALUES (?, ?, NOW(), 'masuk', ?)");
    $t_stmt->bind_param('iii', $id_kendaraan, $id_area, $id_user);
    $t_stmt->execute();
    $id_parkir = $conn->insert_id;
    $t_stmt->close();

    // C. Update jumlah terisi di area parkir
    $conn->query("UPDATE tb_area_parkir SET terisi = terisi + 1 WHERE id_area = $id_area");

    // D. Catat Log
    write_log($conn, $id_user, "Mencatat kendaraan masuk: $plat_nomor di area ID $id_area");

    $conn->commit();
    header("Location: ../pages/parked_vehicles.php?status=success&message=Kendaraan $plat_nomor berhasil dicatat masuk.");
} catch (Exception $e) {
    $conn->rollback();
    header('Location: ../pages/vehicle_entry.php?status=error&message=Terjadi kesalahan sistem: ' . $e->getMessage());
}

$conn->close();
exit();
?>
