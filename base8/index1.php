<?php include 'sistim.php' ; ?><html>
    <head>
        <title> Kalkulator Luas Persegi </title>
    </head>
    <body>
        <h1>Sisi = <?= cek_data("Sisi"); ?></h1>
        <h1>Luas = <?= Luas_Persegi("Sisi"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>Sisi </label>
            <input type="number" name="Sisi">
            <br>
            <h1><input type="submit" value="jumlahkan"></h1>

    </body>
</html>