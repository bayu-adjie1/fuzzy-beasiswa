<?php
    require 'koneksi.php';

    $id = $_GET['id'];
    $query = "DELETE FROM beasiswamahasiswa WHERE id = $id";

    mysqli_query($conn, $query);

    header("Location:../index.php");
    exit();
?>