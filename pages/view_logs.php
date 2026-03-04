<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

// Fitur ini hanya untuk admin
if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses ke halaman ini.');
    exit();
}

require_once '../includes/header.php';

// Ambil data log dengan join ke tabel user untuk mendapatkan nama
$sql = "SELECT l.*, u.nama_lengkap, u.username, u.role 
        FROM tb_log_aktivitas l 
        JOIN tb_user u ON l.id_user = u.id_user 
        ORDER BY l.waktu_aktivitas DESC 
        LIMIT 500"; // Batasi 500 log terbaru
$result = $conn->query($sql);

?>

<main>
    <div class="container-fluid">
        <h2 class="list-title">Log Aktivitas Sistem</h2>
        <p>Menampilkan 500 aktivitas terbaru di sistem.</p>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td style="white-space: nowrap;"><?php echo date('d/m/Y H:i:s', strtotime($row['waktu_aktivitas'])); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong><br>
                                    <small>@<?php echo htmlspecialchars($row['username']); ?></small>
                                </td>
                                <td><span class="badge-role <?php echo $row['role']; ?>"><?php echo ucfirst($row['role']); ?></span></td>
                                <td><?php echo htmlspecialchars($row['aktivitas']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Belum ada catatan aktivitas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="back-link">
            <a href="dashboard.php">Kembali ke Dashboard</a>
            <?php
        if(isset($_POST['export_csv'])){
            // Bersihkan output buffer
            ob_clean();

            // Set header agar browser tahu ini file CSV
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=log_aktivitas_export.csv');

            $sql = "SELECT * FROM tb_log_aktivitas";
            $result = $conn->query($sql);

            if(!$result){
                die("Query gagal: " . $conn->error);
            }

            $output = fopen("php://output", "w");

            // tulis header kolom
            $fields = $result->fetch_fields();
            $header = [];
            foreach($fields as $field){
                $header[] = $field->name;
            }
            fputcsv($output, $header);

            // tulis data
            while($row = $result->fetch_assoc()){
                fputcsv($output, $row);
            }

            fclose($output);
            exit;
        }

        ?>
        <form method="post">
            <button type="submit" name="export_csv">Export ke CSV</button>
        </form>
        </div>
    </div>
</main>

<style>
.badge-role {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
    color: #fff;
}
.badge-role.admin { background-color: #dc3545; }
.badge-role.petugas { background-color: #28a745; }
.badge-role.owner { background-color: #007bff; }
</style>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
