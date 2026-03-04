<?php
if(isset($_POST['export_sql'])) {
    $conn = new mysqli("localhost", "root", "", "area_parkir");
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $backup_file = "user_export.sql";
    $sql = "SELECT * FROM tb_user";
    $result = $conn->query($sql);

    $content = "";
    while($row = $result->fetch_assoc()) {
        $values = array_map(function($val) use ($conn) {
            return "'" . $conn->real_escape_string($val) . "'";
        }, $row);
        $content .= "INSERT INTO tb_user VALUES(" . implode(",", $values) . ");\n";
    }

    file_put_contents($backup_file, $content);

    header("Content-Disposition: attachment; filename=$backup_file");
    header("Content-Type: application/sql");
    readfile($backup_file);
    exit;
}
?>
<form method="post">
    <button type="submit" name="export_sql">Export ke SQL</button>
</form>
