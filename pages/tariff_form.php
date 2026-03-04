<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Fitur ini hanya untuk admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses ke halaman ini.');
    exit();
}

// Inisialisasi variabel
$tariff = ['id_tarif' => '', 'jenis_kendaraan' => 'motor', 'tarif_per_jam' => ''];
$form_action = '../actions/tariff_process.php';
$page_title = 'Tambah Tarif Baru';

// Cek apakah ini mode edit
if (isset($_GET['id'])) {
    $id_tarif = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM tb_tarif WHERE id_tarif = ?");
    $stmt->bind_param('i', $id_tarif);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $tariff = $result->fetch_assoc();
        $page_title = 'Edit Tarif';
    } else {
        header('Location: manage_tariffs.php?status=error&message=Tarif tidak ditemukan.');
        exit();
    }
    $stmt->close();
}

require_once '../includes/header.php';
?>

<main>
    <div class="form-container">
        <h2><?php echo $page_title; ?></h2>

        <form action="<?php echo $form_action; ?>" method="POST">
            <input type="hidden" name="id_tarif" value="<?php echo htmlspecialchars($tariff['id_tarif']); ?>">

            <div class="input-group">
                <label for="jenis_kendaraan">Jenis Kendaraan</label>
                <select id="jenis_kendaraan" name="jenis_kendaraan" required>
                    <option value="motor" <?php echo ($tariff['jenis_kendaraan'] == 'motor') ? 'selected' : ''; ?>>Motor</option>
                    <option value="mobil" <?php echo ($tariff['jenis_kendaraan'] == 'mobil') ? 'selected' : ''; ?>>Mobil</option>
                    <option value="lainnya" <?php echo ($tariff['jenis_kendaraan'] == 'lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                </select>
            </div>

            <div class="input-group">
                <label for="tarif_per_jam">Tarif per Jam (Rp)</label>
                <input type="number" id="tarif_per_jam" name="tarif_per_jam" value="<?php echo htmlspecialchars($tariff['tarif_per_jam']); ?>" required min="0" step="100">
            </div>

            <button type="submit" class="btn">Simpan Data</button>
        </form>
        <div class="back-link">
            <a href="manage_tariffs.php">Kembali ke Daftar Tarif</a>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
