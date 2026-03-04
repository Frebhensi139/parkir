<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses ke halaman ini.');
    exit();
}

require_once '../includes/header.php';

$result = $conn->query("SELECT id_user, nama_lengkap, username, role, status_aktif FROM tb_user ORDER BY nama_lengkap ASC");

?>

<main>
    <div class="container-fluid">
        <h2 class="list-title">Kelola Pengguna</h2>

        <?php
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
            $message = htmlspecialchars($_GET['message']);
            echo "<div class='message {$status}'>{$message}</div>";
        }
        ?>

        <a href="user_form.php" class="btn btn-primary mb-3">Tambah Pengguna Baru</a>

        <?php
        if(isset($_POST['export_csv'])){
            // Bersihkan output buffer
            ob_clean();

            // Set header agar browser tahu ini file CSV
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=user_export.csv');

            $sql = "SELECT * FROM tb_user";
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


        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo ucfirst(htmlspecialchars($row['role'])); ?></td>
                                <td><?php echo $row['status_aktif'] ? 'Aktif' : 'Tidak Aktif'; ?></td>
                                <td class="action-links">
                                    <a href="user_form.php?id=<?php echo $row['id_user']; ?>" class="btn-edit">Edit</a>
                                    <?php if ($_SESSION['user_id'] != $row['id_user']): // Admin tidak bisa menghapus dirinya sendiri ?>
                                        <a href="../actions/delete_user_process.php?id=<?php echo $row['id_user']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">Hapus</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Belum ada data pengguna.</td>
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
