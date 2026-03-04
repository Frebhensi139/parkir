<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Fitur ini untuk petugas, admin, dan owner
if ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'owner') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses.');
    exit();
}

require_once '../includes/header.php';

// Filter pencarian (opsional)
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = "1=1";
if (!empty($search)) {
    $search_safe = $conn->real_escape_string($search);
    $where = "(k.plat_nomor LIKE '%$search_safe%' OR k.pemilik LIKE '%$search_safe%')";
}

// Ambil data semua transaksi
$sql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.pemilik, a.nama_area, u.nama_lengkap as petugas
        FROM tb_transaksi t
        JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
        JOIN tb_area_parkir a ON t.id_area = a.id_area
        JOIN tb_user u ON t.id_user_petugas = u.id_user
        WHERE $where
        ORDER BY t.waktu_masuk DESC 
        LIMIT 100";
$result = $conn->query($sql);
?>

<main>
    <div class="container-fluid">
        <h2 class="list-title">Riwayat Transaksi Parkir</h2>
        <p>Menampilkan 100 transaksi parkir terbaru.</p>

        <div class="search-box mb-3">
            <form action="" method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari Plat Nomor atau Pemilik..." style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <button type="submit" class="btn btn-primary" style="width: auto;">Cari</button>
                <?php if (!empty($search)): ?>
                    <a href="transaction_history.php" class="btn btn-secondary" style="width: auto; text-decoration: none; padding: 10px 15px; border-radius: 5px; display: inline-block;">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Area</th>
                        <th>Status</th>
                        <th>Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d/m/y H:i', strtotime($row['waktu_masuk'])); ?></td>
                                <td><?php echo $row['waktu_keluar'] ? date('d/m/y H:i', strtotime($row['waktu_keluar'])) : '-'; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['plat_nomor']); ?></strong></td>
                                <td><?php echo ucfirst($row['jenis_kendaraan']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_area']); ?></td>
                                <td><span class="status-badge <?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                <td>Rp <?php echo number_format(isset($row['biaya_total']) ? $row['biaya_total'] : 0, 0, ',', '.'); ?></td>
                                <td  class="baca-link">
                                    <a href="print_struk.php?id=<?php echo $row['id_parkir']; ?>" target="_blank" class="btn-print">Cetak Struk</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">Tidak ada data transaksi.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="back-link">
            <a href="dashboard.php">Kembali ke Dashboard</a>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
