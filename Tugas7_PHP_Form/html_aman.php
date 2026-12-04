<!DOCTYPE html>
<html>
<head>
    <title>HTML Aman</title>
</head>
<body>
    <h2>Form Input Aman</h2>
    <form method="post" action="">
        <label for="input">Masukkan teks:</label><br>
        <input type="text" name="input" id="input"><br><br>

        <label for="email">Masukkan email:</label><br>
        <input type="text" name="email" id="email"><br><br>

        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['input'])) {
            $input = $_POST['input'];
            $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
            echo "<p>Hasil input (aman): " . $input . "</p>";
        }

        if (isset($_POST['email'])) {
            // Memeriksa apakah input adalah email yang valid
            $email = $_POST['email'];
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                // Lanjutkan dengan pengolahan email yang aman
                $emailAman = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
                echo "<p>Email valid: " . $emailAman . "</p>";
            } else {
                // Tangani input yang tidak valid
                echo "<p>Format email tidak valid.</p>";
            }
        }
    }
    ?>
</body>
</html>