<?php
    $hostname = "localhost";
    $username = "root";
    $pass = "";
    $db_name = "cek_beasiswa";

    $conn = new mysqli($hostname, $username, $pass, $db_name);

    if($conn->connect_error){
        $message = 'Koneksi Gagal: ' . $conn->connect_error;
    } else {
        $message = 'Koneksi Berhasil';
    }

    echo "<script>console.log(". json_encode($message) . ")</script>"
?>