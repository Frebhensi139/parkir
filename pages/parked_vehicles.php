<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Fitur ini untuk petugas, admin, dan owner
if ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'owner') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses.');
    exit();
}

require_once '../includes/header.php';

// Ambil data kendaraan yang sedang parkir (status 'masuk')
$sql = "SELECT t.id_parkir, k.plat_nomor, k.jenis_kendaraan, k.pemilik, k.warna, a.nama_area, t.waktu_masuk, u.nama_lengkap as petugas
        FROM tb_transaksi t
        JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
        JOIN tb_area_parkir a ON t.id_area = a.id_area
        JOIN tb_user u ON t.id_user_petugas = u.id_user
        WHERE t.status = 'masuk'
        ORDER BY t.waktu_masuk DESC";
$result = $conn->query($sql);
?>

<main>
    <div class="container-fluid">
        <h2 class="list-title">Daftar Kendaraan Parkir</h2>
        <p>Menampilkan semua kendaraan yang saat ini berada di dalam area parkir.</p>

        <?php
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
            $message = htmlspecialchars($_GET['message']);
            echo "<div class='message {$status}'>{$message}</div>";
        }
        ?>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Waktu Masuk</th>
                        <th>Plat Nomor</th>
                        <th>Pemilik</th>
                        <th>Warna</th>
                        <th>Jenis</th>
                        <th>Area</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['waktu_masuk'])); ?></td>
                                <td><strong><?php echo htmlspecialchars($row['plat_nomor']); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['pemilik']); ?></td>
                                <td><?php echo htmlspecialchars($row['warna']); ?></td>
                                <td><?php echo ucfirst($row['jenis_kendaraan']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_area']); ?></td>
                                <td><?php echo htmlspecialchars($row['petugas']); ?></td>
                                <td class="action-links">
                                    <a href="vehicle_exit.php?id=<?php echo $row['id_parkir']; ?>" class="btn-exit">Proses Keluar</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">Tidak ada kendaraan yang sedang parkir.</td>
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

<style>
.btn-exit {
    background-color: #28a745;
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 14px;
}
.btn-exit:hover {
    background-color: #218838;
}
</style>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
