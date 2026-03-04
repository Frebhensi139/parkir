<?php
if(isset($_POST['export_csv'])){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=user_export.csv');

    $conn = new mysqli("localhost", "root", "", "area_parkir");

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM tb_user"; // pastikan nama tabel benar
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
