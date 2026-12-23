<?php
session_start();
include 'koneksi.php';
include 'csrf.php';

$id = (int)($_POST['id'] ?? 0);
$query = "SELECT * FROM anggota WHERE id=? ORDER BY id DESC";
$sql = $db1->prepare($query);
$sql->bind_param('i', $id);
$sql->execute();
$res1 = $sql->get_result();

$h = [];
while ($row = $res1->fetch_assoc()) {
    $h['id'] = $row['id'];
    $h['nama'] = $row['nama'];
    $h['jenis_kelamin'] = $row['jenis_kelamin'];
    $h['alamat'] = $row['alamat'];
    $h['no_telp'] = $row['no_telp'];
}

header('Content-Type: application/json');
echo json_encode($h);

$db1->close();
