<?php
// Lokasi penyimpanan file gambar yang diunggah
$targetDirectory = "uploads/";

// Periksa apakah direktori penyimpanan ada, jika tidak maka buat
if (!file_exists($targetDirectory)) {
    mkdir($targetDirectory, 0777, true);
}

$allowedExtensions = array("jpg", "jpeg", "png", "gif");
$maxFileSize = 5 * 1024 * 1024; // 5 MB per file

if (!empty($_FILES['files']['name'][0])) {
    $totalFiles = count($_FILES['files']['name']);

    // Loop melalui semua file yang diunggah
    for ($i = 0; $i < $totalFiles; $i++) {
        $fileName = basename($_FILES['files']['name'][$i]);
        $targetFile = $targetDirectory . $fileName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $fileSize = $_FILES['files']['size'][$i];
        $tmpName = $_FILES['files']['tmp_name'][$i];

        // Validasi ekstensi gambar dan ukuran file
        if (in_array($fileType, $allowedExtensions) && $fileSize <= $maxFileSize) {
            if (move_uploaded_file($tmpName, $targetFile)) {
                echo "Gambar <b>$fileName</b> berhasil diunggah.<br>";
            } else {
                echo "Gagal mengunggah gambar <b>$fileName</b>.<br>";
            }
        } else {
            echo "Gambar <b>$fileName</b> ditolak (format tidak valid atau ukuran melebihi 5 MB).<br>";
        }
    }
} else {
    echo "Tidak ada file yang diunggah.";
}
?>