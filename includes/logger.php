<?php
/**
 * Fungsi untuk mencatat aktivitas ke database
 * 
 * @param mysqli $conn Koneksi database
 * @param int $user_id ID User yang melakukan aktivitas
 * @param string $activity Deskripsi aktivitas
 * @return bool
 */
function write_log($conn, $user_id, $activity) {
    $sql = "INSERT INTO tb_log_aktivitas (id_user, aktivitas, waktu_aktivitas) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('is', $user_id, $activity);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    return false;
}
?>
