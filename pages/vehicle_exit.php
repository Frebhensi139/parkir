<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Fitur ini untuk petugas dan admin
if ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses.');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: parked_vehicles.php');
    exit();
}

$id_parkir = (int)$_GET['id'];

// Ambil data transaksi dan tarif
$sql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.pemilik, k.warna, a.nama_area, tr.tarif_per_jam
        FROM tb_transaksi t
        JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
        JOIN tb_area_parkir a ON t.id_area = a.id_area
        JOIN tb_tarif tr ON k.jenis_kendaraan = tr.jenis_kendaraan
        WHERE t.id_parkir = ? AND t.status = 'masuk'";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id_parkir);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: parked_vehicles.php?status=error&message=Data parkir tidak ditemukan atau sudah keluar.');
    exit();
}

$data = $result->fetch_assoc();

// Hitung Durasi dan Biaya
$waktu_masuk = new DateTime($data['waktu_masuk']);
$waktu_sekarang = new DateTime();
$interval = $waktu_masuk->diff($waktu_sekarang);

// Hitung total jam (bulatkan ke atas)
$durasi_jam = $interval->h + ($interval->days * 24);
if ($interval->i > 0 || $interval->s > 0) {
    $durasi_jam += 1; // Minimal 1 jam
}
if ($durasi_jam == 0) $durasi_jam = 1;

$total_biaya = $durasi_jam * $data['tarif_per_jam'];

require_once '../includes/header.php';
?>

<main>
    <div class="form-container">
        <h2>Konfirmasi Kendaraan Keluar</h2>
        
        <div class="info-box">
            <table class="info-table">
                <tr>
                    <td>Plat Nomor</td>
                    <td>: <strong><?php echo htmlspecialchars($data['plat_nomor']); ?></strong></td>
                </tr>
                <tr>
                    <td>Pemilik</td>
                    <td>: <?php echo htmlspecialchars($data['pemilik']); ?></td>
                </tr>
                <tr>
                    <td>Jenis / Warna</td>
                    <td>: <?php echo ucfirst($data['jenis_kendaraan']); ?> / <?php echo htmlspecialchars($data['warna']); ?></td>
                </tr>
                <tr>
                    <td>Area Parkir</td>
                    <td>: <?php echo htmlspecialchars($data['nama_area']); ?></td>
                </tr>
                <tr>
                    <td>Waktu Masuk</td>
                    <td>: <?php echo date('d/m/Y H:i:s', strtotime($data['waktu_masuk'])); ?></td>
                </tr>
                <tr>
                    <td>Waktu Keluar</td>
                    <td>: <?php echo $waktu_sekarang->format('d/m/Y H:i:s'); ?></td>
                </tr>
                <tr>
                    <td>Durasi Parkir</td>
                    <td>: <?php echo $durasi_jam; ?> Jam</td>
                </tr>
                <tr class="total-row">
                    <td>Total Biaya</td>
                    <td>: <strong>Rp <?php echo number_format($total_biaya, 0, ',', '.'); ?></strong></td>
                </tr>
            </table>
        </div>

        <form action="../actions/vehicle_exit_process.php" method="POST">
            <input type="hidden" name="id_parkir" value="<?php echo $id_parkir; ?>">
            <input type="hidden" name="durasi_jam" value="<?php echo $durasi_jam; ?>">
            <input type="hidden" name="biaya_total" value="<?php echo $total_biaya; ?>">
            
            <button type="submit" class="btn btn-success">Proses Pembayaran & Keluar</button>
        </form>
        
        <div class="back-link">
            <a href="parked_vehicles.php">Batal</a>
        </div>
    </div>
</main>

<style>
.info-box {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: 1px solid #eee;
}
.info-table {
    width: 100%;
}
.info-table td {
    padding: 8px 0;
}
.total-row td {
    border-top: 2px solid #ddd;
    padding-top: 15px;
    font-size: 1.2em;
}
.btn-success {
    background-color: #28a745;
    width: 100%;
}
.btn-success:hover {
    background-color: #218838;
}
</style>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
