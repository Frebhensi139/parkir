<?php
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SESSION['role'] !== 'admin' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/dashboard.php');
    exit();
}

// Ambil data dari form
$id_user = $_POST['id_user'];
$nama_lengkap = trim($_POST['nama_lengkap']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$role = $_POST['role'];
$status_aktif = (int)$_POST['status_aktif'];

// Validasi
if (empty($nama_lengkap) || empty($username) || !in_array($role, ['admin', 'petugas', 'owner'])) {
    header('Location: ../pages/manage_users.php?status=error&message=Data tidak lengkap atau tidak valid.');
    exit();
}

if (empty($id_user)) {
    // === INSERT PENGGUNA BARU ===
    if (empty($password)) {
        header('Location: ../pages/user_form.php?status=error&message=Password wajib diisi untuk pengguna baru.');
        exit();
    }

    $sql = "INSERT INTO tb_user (nama_lengkap, username, password, role, status_aktif) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssi', $nama_lengkap, $username, $password, $role, $status_aktif);

    if ($stmt->execute()) {
        require_once '../includes/logger.php';
        write_log($conn, $_SESSION['user_id'], "Menambahkan pengguna baru: $username");
        header('Location: ../pages/manage_users.php?status=success&message=Pengguna baru berhasil ditambahkan.');
    } else {
        header('Location: ../pages/manage_users.php?status=error&message=Gagal menambahkan pengguna (kemungkinan username sudah ada).');
    }
} else {
    // === UPDATE PENGGUNA ===
    if (!empty($password)) {
        // Jika password diisi, update password
        $sql = "UPDATE tb_user SET nama_lengkap = ?, username = ?, password = ?, role = ?, status_aktif = ? WHERE id_user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssii', $nama_lengkap, $username, $password, $role, $status_aktif, $id_user);
    } else {
        // Jika password kosong, jangan update password
        $sql = "UPDATE tb_user SET nama_lengkap = ?, username = ?, role = ?, status_aktif = ? WHERE id_user = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssii', $nama_lengkap, $username, $role, $status_aktif, $id_user);
    }

    if ($stmt->execute()) {
        require_once '../includes/logger.php';
        write_log($conn, $_SESSION['user_id'], "Memperbarui data pengguna: $username");
        header('Location: ../pages/manage_users.php?status=success&message=Data pengguna berhasil diperbarui.');
    } else {
        header('Location: ../pages/manage_users.php?status=error&message=Gagal memperbarui data (kemungkinan username sudah ada).');
    }
}

$stmt->close();
$conn->close();
exit();
?>
