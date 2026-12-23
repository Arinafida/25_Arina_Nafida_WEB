<?php

$koneksi = mysqli_connect('localhost','root','','prakwebdb');

if (!$koneksi){
    echo "koneksi Gagal: ". mysqli_connect_error();
    die("koneksi Gagal: ". mysqli_connect_error());
}else{
    echo "koneksi Berhasil <br>";
}