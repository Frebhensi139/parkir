<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Fitur ini hanya untuk admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses ke halaman ini.');
    exit();
}

require_once '../includes/header.php';

// Ambil semua data tarif
$result = $conn->query("SELECT * FROM tb_tarif ORDER BY jenis_kendaraan ASC");

?>

<main>
    <div class="container-fluid">
        <h2 class="list-title">Kelola Tarif Parkir</h2>

        <?php
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
            $message = htmlspecialchars($_GET['message']);
            echo "<div class='message {$status}'>{$message}</div>";
        }
        ?>

        <a href="tariff_form.php" class="btn btn-primary mb-3">Tambah Tarif Baru</a>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID Tarif</th>
                        <th>Jenis Kendaraan</th>
                        <th>Tarif per Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id_tarif']); ?></td>
                                <td><?php echo ucfirst(htmlspecialchars($row['jenis_kendaraan'])); ?></td>
                                <td>Rp <?php echo number_format($row['tarif_per_jam'], 0, ',', '.'); ?></td>
                                <td class="action-links">
                                    <a href="tariff_form.php?id=<?php echo $row['id_tarif']; ?>" class="btn-edit">Edit</a>
                                    <a href="../actions/delete_tariff_process.php?id=<?php echo $row['id_tarif']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus tarif ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Belum ada data tarif.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
