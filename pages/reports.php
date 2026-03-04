<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Fitur ini untuk Admin dan Owner
if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'owner') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses ke laporan.');
    exit();
}

require_once '../includes/header.php';

// 1. Statistik Ringkasan
$stats = $conn->query("SELECT 
    COUNT(id_parkir) as total_transaksi,
    SUM(CASE WHEN status = 'keluar' THEN biaya_total ELSE 0 END) as total_pendapatan,
    SUM(CASE WHEN DATE(waktu_masuk) = CURDATE() THEN 1 ELSE 0 END) as kendaraan_hari_ini,
    SUM(CASE WHEN DATE(waktu_keluar) = CURDATE() THEN biaya_total ELSE 0 END) as pendapatan_hari_ini
    FROM tb_transaksi")->fetch_assoc();

// 2. Pendapatan per Jenis Kendaraan
$income_by_type = $conn->query("SELECT k.jenis_kendaraan, SUM(t.biaya_total) as total 
    FROM tb_transaksi t 
    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan 
    WHERE t.status = 'keluar' 
    GROUP BY k.jenis_kendaraan");

// 3. 10 Transaksi Terakhir
$recent_transactions = $conn->query("SELECT t.*, k.plat_nomor, k.jenis_kendaraan 
    FROM tb_transaksi t 
    JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan 
    ORDER BY t.waktu_masuk DESC LIMIT 10");

?>

<main>
    <div class="container-fluid">
        <h2 class="list-title">Laporan & Statistik Parkir</h2>

        <!-- Dashboard Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Rp <?php echo number_format($stats['pendapatan_hari_ini'], 0, ',', '.'); ?></h3>
                <p>Pendapatan Hari Ini</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['kendaraan_hari_ini']; ?></h3>
                <p>Kendaraan Hari Ini</p>
            </div>
            <div class="stat-card">
                <h3>Rp <?php echo number_format($stats['total_pendapatan'], 0, ',', '.'); ?></h3>
                <p>Total Pendapatan</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['total_transaksi']; ?></h3>
                <p>Total Transaksi</p>
            </div>
        </div>

        <div class="report-sections">
            <!-- Pendapatan per Jenis -->
            <div class="report-box">
                <h4>Pendapatan per Jenis Kendaraan</h4>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Jenis Kendaraan</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $income_by_type->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo ucfirst($row['jenis_kendaraan']); ?></td>
                            <td>Rp <?php echo number_format($row['total'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Transaksi Terakhir -->
            <div class="report-box">
                <h4>10 Transaksi Terakhir</h4>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Plat Nomor</th>
                            <th>Status</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $recent_transactions->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('d/m H:i', strtotime($row['waktu_masuk'])); ?></td>
                            <td><?php echo $row['plat_nomor']; ?></td>
                            <td><span class="status-badge <?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                            <td>Rp <?php echo number_format(isset($row['biaya_total']) ? $row['biaya_total'] : 0, 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="back-link">
            <a href="dashboard.php">Kembali ke Dashboard</a>
        </div>
    </div>
    
</main>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}
.stat-card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    text-align: center;
    border-top: 4px solid #007bff;
}
.stat-card h3 {
    margin: 0;
    font-size: 24px;
    color: #333;
}
.stat-card p {
    margin: 5px 0 0;
    color: #666;
    font-size: 14px;
}
.report-sections {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 30px;
}
.report-box {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.status-badge {
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 12px;
    color: #fff;
}
.status-badge.masuk { background: #ffc107; color: #000; }
.status-badge.keluar { background: #28a745; }
</style>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
