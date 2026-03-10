<?php
include 'connect.php';
$data = mysqli_query(
    $db,
    "SELECT * FROM jadwal"
);

 //tipe data list 1 dimensi
 $jadwal = [
    "b ing",
    "bk",
    "sejarah",
    "pplg",
    "mandarin",
    "semua kecuali hitugan"
 ];
 //lis multi dimensional
 $buah =[
    ["kiwi","melon","anggur ijo"],
    ["leci","pear","manggis"]
 ];

echo $buah[0][0];
echo "<br>";
echo $buah[0][1];
echo "<br>";
echo $buah[0][2];
echo "<br>";
for ($a = 0; $a <= 2; $a++){
    echo $a;
    echo "<br>";
}
?>

<html>
    <head>
        <title>mengambil data dari database </title>
    </head>
    <body>
    </body>
</html>
