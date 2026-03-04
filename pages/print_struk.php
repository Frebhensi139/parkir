<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if (!isset($_GET['id'])) {
    die("ID Transaksi tidak ditemukan.");
}

$id_parkir = (int)$_GET['id'];

// Ambil data lengkap transaksi
$sql = "SELECT t.*, k.plat_nomor, k.jenis_kendaraan, k.pemilik, k.warna, a.nama_area, u.nama_lengkap as petugas
        FROM tb_transaksi t
        JOIN tb_kendaraan k ON t.id_kendaraan = k.id_kendaraan
        JOIN tb_area_parkir a ON t.id_area = a.id_area
        JOIN tb_user u ON t.id_user_petugas = u.id_user
        WHERE t.id_parkir = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id_parkir);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Data transaksi tidak ditemukan.");
}

$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Parkir - <?php echo $data['plat_nomor']; ?></title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: 0 auto;
            padding: 20px;
            font-size: 14px;
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            margin-bottom: 10px;
            padding-bottom: 10px;
        }
        .content table {
            width: 100%;
        }
        .content table td {
            padding: 2px 0;
        }
        .footer {
            text-align: center;
            border-top: 1px dashed #000;
            margin-top: 10px;
            padding-top: 10px;
            font-size: 12px;
        }
        .total {
            font-weight: bold;
            font-size: 16px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()">Cetak Struk</button>
        <button onclick="window.history.back()">Kembali</button>
    </div>

    <div class="header">
        <h2>STRUK PARKIR</h2>
        <p>Aplikasi Parkir Modern<br>Jl. Raya Parkir No. 123</p>
    </div>

    <div class="content">
        <table>
            <tr>
                <td>No. Tiket</td>
                <td>: #<?php echo str_pad($data['id_parkir'], 5, '0', STR_PAD_LEFT); ?></td>
            </tr>
            <tr>
                <td>Plat Nomor</td>
                <td>: <strong><?php echo $data['plat_nomor']; ?></strong></td>
            </tr>
            <tr>
                <td>Jenis</td>
                <td>: <?php echo ucfirst($data['jenis_kendaraan']); ?></td>
            </tr>
            <tr>
                <td>Warna</td>
                <td>: <?php echo htmlspecialchars($data['warna']); ?></td>
            </tr>
            <tr>
                <td>Area</td>
                <td>: <?php echo htmlspecialchars($data['nama_area']); ?></td>
            </tr>
            <tr>
                <td>Masuk</td>
                <td>: <?php echo date('d/m/y H:i', strtotime($data['waktu_masuk'])); ?></td>
            </tr>
            <?php if ($data['status'] == 'keluar'): ?>
            <tr>
                <td>Keluar</td>
                <td>: <?php echo date('d/m/y H:i', strtotime($data['waktu_keluar'])); ?></td>
            </tr>
            <tr>
                <td>Durasi</td>
                <td>: <?php echo $data['durasi_jam']; ?> Jam</td>
            </tr>
            <tr class="total">
                <td>TOTAL</td>
                <td>: Rp <?php echo number_format($data['biaya_total'], 0, ',', '.'); ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>

    <div class="footer">
        <p>Petugas: <?php echo htmlspecialchars($data['petugas']); ?></p>
        <p>Terima Kasih Atas Kunjungan Anda<br>Simpan struk ini dengan baik</p>
    </div>

    <script>
        // Otomatis buka dialog print saat halaman dimuat
        window.onload = function() {
            // window.print();
        };
    </script>
</body>
</html>
<?php
$conn->close();
?>
