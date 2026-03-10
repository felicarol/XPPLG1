<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){
        return $_GET[$data];

    }else{
        return "data belum ada";

    }
}



?>



<html>

    <head>
        <title> USK Pass Test </title>
        <style>
            .bapak{
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .nama, .nilai, .lulus{
                display: flex;
                gap: 5px;
                padding: 5px

            }
        </style>
    </head>
    
    <body>

    <!--  siapkan dua input -->
      <!-- input nama sm input nilai -->
       <!-- KKTP = lapanpuluh keatas -->
        <!-- menggunakan ungction,parameter,return,isset -->

        <h1><?php echo cek_data('nama'); ?></h1>
        <h1><?php 
        if(cek_data('nilai') == "data belum ada"){
            echo "data belum ada";
        }
        else if (cek_data('nilai') >= 80){
            if (cek_data('nilai') > 100){
                echo "ANEHH! nilai anda adalah ";
                echo cek_data('nilai');
            }else{
            echo "LULUS! Nilai anda adalah ";
            echo cek_data('nilai');
            }
        } else{
            echo "TIDAK LULUS! Nilai anda adalah ";
            echo cek_data('nilai');
        }
        ?></h1>
        <hr>
        <form action="" method="get">
            <div clas="bapak">
                <div class="nama">
                    <label> Nama Lengkap </label>
                    <input type="text" name="nama">
                </div>
                <br>
                <div class="nilai">
                    <label> Nilai </label>
                    <input type="number" name="nilai">
                </div>
                <br>
                <div class="lulus">
                    <input type="submit" value="cek lulus">
                </div>
            </div>


    </body>

</html>