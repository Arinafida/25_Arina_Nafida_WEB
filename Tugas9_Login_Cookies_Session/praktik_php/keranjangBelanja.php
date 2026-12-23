<html>
    <head>
    </head>
    <body>
        <h2> Keranjang Belanja </h2>

        <?php
            $beliNovel = $_COOKIE['beliNovel'] ?? 0;
            $beliBuku  = $_COOKIE['beliBuku'] ?? 0;

            echo "Jumlah Novel:" . $beliNovel . "<br>";
            echo "Jumlah Buku :" . $beliBuku;
        ?>
    </body>
</html>
