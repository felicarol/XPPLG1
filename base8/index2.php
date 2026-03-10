<?php include 'sistim.php' ; ?><html>
    <head>
        <title> Kalkulator Luas Lingkaran </title>
    </head>
    <body>
        <h1>Jari = <?= cek_data("Jari"); ?></h1>
        <h1>Luas = <?= Luas_Lingkaran("Jari"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>Jari</label>
            <input type="number" name="Jari">
            <br>
            <h1><input type="submit" value="jumlahkan"></h1>

    </body>
</html>