<!DOCTYPE html>
<html>
<head>
    <title>Multi Upload Gambar AJAX</title>
</head>
<body>
    <form id="upload-form" action="upload_gambar_ajax.php" method="post" enctype="multipart/form-data">
        <input type="file" name="files[]" id="files" accept="image/*" multiple>
        <input type="submit" name="submit" value="Unggah Gambar">
    </form>
    <div id="status"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="upload_gambar.js"></script>
</body>
</html>