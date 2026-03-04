<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Fitur ini untuk petugas dan admin
if ($_SESSION['role'] !== 'petugas' && $_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses.');
    exit();
}

require_once '../includes/header.php';

// Ambil data area parkir yang masih memiliki kapasitas
$areas = $conn->query("SELECT * FROM tb_area_parkir WHERE terisi < kapasitas");

// Ambil data tarif
$tariffs = $conn->query("SELECT * FROM tb_tarif");
?>

<main>
    <div class="form-container">
        <h2>Input Kendaraan Masuk</h2>

        <?php
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
            $message = htmlspecialchars($_GET['message']);
            echo "<div class='message {$status}'>{$message}</div>";
        }
        ?>

        <form action="../actions/vehicle_entry_process.php" method="POST">
            <div class="input-group">
                <label for="plat_nomor">Plat Nomor</label>
                <input type="text" id="plat_nomor" name="plat_nomor" placeholder="Contoh: B 1234 ABC" required style="text-transform: uppercase;">
            </div>

            <div class="input-group">
                <label for="pemilik">Nama Pemilik</label>
                <input type="text" id="pemilik" name="pemilik" placeholder="Nama Pemilik Kendaraan" required>
            </div>

            <div class="input-group">
                <label for="warna">Warna Kendaraan</label>
                <input type="text" id="warna" name="warna" placeholder="Contoh: Hitam, Putih, Merah" required>
            </div>

            <div class="input-group">
                <label for="jenis_kendaraan">Jenis Kendaraan</label>
                <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                    <option value="">-- Pilih Jenis --</option>
                    <?php while($t = $tariffs->fetch_assoc()): ?>
                        <option value="<?php echo $t['jenis_kendaraan']; ?>"><?php echo ucfirst($t['jenis_kendaraan']); ?> (Rp <?php echo number_format($t['tarif_per_jam'], 0, ',', '.'); ?>/jam)</option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="input-group">
                <label for="id_area">Area Parkir</label>
                <select id="id_area" name="id_area" required>
                    <option value="">-- Pilih Area --</option>
                    <?php while($a = $areas->fetch_assoc()): ?>
                        <option value="<?php echo $a['id_area']; ?>"><?php echo htmlspecialchars($a['nama_area']); ?> (Sisa: <?php echo $a['kapasitas'] - $a['terisi']; ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn">Catat Kendaraan Masuk</button>
        </form>
        
        <div class="back-link">
            <a href="dashboard.php">Kembali ke Dashboard</a>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
