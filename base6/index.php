<?php include 'db.php' ?>
<html>
    <head>
        <title>ambil data dari db</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Daftar Guru kesayangan</h1>
        <a href="tambah.php">Tambah Guru</a>
        <table border=1>
            <tr>
                <th>No</th>
                <th>Nama Guru</th>
                <th>Mata Pelajaran</th>
                <th>Hari</th>
            </tr>
        <?php
        // query = permintaan, kita minta data ke db 
        $data = mysqli_query(
            $db,
            "SELECT * FROM jadwal"
        );

        //cara mengambil data sesuai kolom
        foreach ($data as $item){
            ?>
        <tr>
            <td><?= $item['no'] ?></td>
            <td><?= $item['nama_guru'] ?></td>
            <td><?= $item['mata_pelajaran'] ?></td>
            <td><?= $item['hari'] ?></td>
        </tr>
            <?php
        }
        ?>
        </table>

        <hr>
        <h1>Daftar Teman kesayangan</h1>
        <a href="tambah_teman.php">Tambah Teman</a>
        <!-- buat sama seperti diatas tapi yang diambil cuman nama -->
    </body>
</html>