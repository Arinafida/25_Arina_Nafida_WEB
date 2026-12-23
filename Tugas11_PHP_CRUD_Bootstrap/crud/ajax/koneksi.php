<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "prakwebdb";

$db1 = new mysqli($host, $user, $pass, $db);

if ($db1->connect_error) {
    die("Koneksi gagal: " . $db1->connect_error);
}
