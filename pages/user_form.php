<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php?status=error&message=Anda tidak memiliki akses ke halaman ini.');
    exit();
}

$user = ['id_user' => '', 'nama_lengkap' => '', 'username' => '', 'role' => 'petugas', 'status_aktif' => 1];
$form_action = '../actions/user_process.php';
$page_title = 'Tambah Pengguna Baru';
$password_required = 'required';

if (isset($_GET['id'])) {
    $id_user = $_GET['id'];
    $stmt = $conn->prepare("SELECT id_user, nama_lengkap, username, role, status_aktif FROM tb_user WHERE id_user = ?");
    $stmt->bind_param('i', $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $page_title = 'Edit Pengguna';
        $password_required = ''; // Password tidak wajib diisi saat edit
    } else {
        header('Location: manage_users.php?status=error&message=Pengguna tidak ditemukan.');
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
            <input type="hidden" name="id_user" value="<?php echo htmlspecialchars($user['id_user']); ?>">

            <div class="input-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
            </div>

            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" <?php echo $password_required; ?>>
                <?php if (!$password_required): ?>
                    <small>Kosongkan jika tidak ingin mengubah password.</small>
                <?php endif; ?>
            </div>

            <div class="input-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                    <option value="petugas" <?php echo ($user['role'] == 'petugas') ? 'selected' : ''; ?>>Petugas</option>
                    <option value="owner" <?php echo ($user['role'] == 'owner') ? 'selected' : ''; ?>>Owner</option>
                </select>
            </div>

            <div class="input-group">
                <label for="status_aktif">Status</label>
                <select id="status_aktif" name="status_aktif" required>
                    <option value="1" <?php echo ($user['status_aktif'] == 1) ? 'selected' : ''; ?>>Aktif</option>
                    <option value="0" <?php echo ($user['status_aktif'] == 0) ? 'selected' : ''; ?>>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" class="btn">Simpan Pengguna</button>
        </form>
        <div class="back-link">
            <a href="manage_users.php">Kembali ke Daftar Pengguna</a>
        </div>
    </div>
</main>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
