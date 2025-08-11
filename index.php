<?php
    require 'src/koneksi.php';

    $query = "SELECT * FROM beasiswamahasiswa";
    $result = mysqli_query($conn, $query);

    $students = [];

    while($row = mysqli_fetch_assoc($result)){
        $students[] = $row;
    }

    if(empty($students)){
        $nodata = true;
    } else {
        $nodata = false;
    }
    
    $id = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Kelayakan Beasiswa</title>
    <link rel="stylesheet" href="Styles/App.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Program Cek Kelayakan Beasiswa Berbasis Fuzzy</h1>
            <p>Oleh: Muh Bayu Adjie Nugroho / 23533779 / 4A</p>
        </div>

        <div class="hero">
            <div class="hero-left">
                <h2>Daftar Mahasiswa</h2>
            </div>
            <div class="hero-right">
                <a class="button-tambah" href="src/tambah.php">+ Tambah Mahasiswa</a>
                <a class="button-cetak" href="src/cetak.php" target="_blank">Cetak PDF</a>
            </div>
        </div>

        <div class="main">
            <div class="table-wrapper">
                <table cellspacing="0">
                    <thead>
                        <tr>
                            <td>No.</td>
                            <td>Nama Mahasiswa</td>
                            <td>IPK</td>
                            <td>Penghasilan Orang Tua</td>
                            <td>Kelayakan</td>
                            <td>Aksi</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($nodata == false) : ?>
                            <?php foreach($students as $student): ?>
                                <tr>
                                    <td><?= $id += 1; ?></td>
                                    <td><?= $student['nama']; ?></td>
                                    <td><?= $student['ipk']; ?></td>
                                    <td><?= $student['penghasilan']; ?></td>
                                    <td><?= $student['kelayakan']; ?></td>
                                    <td>
                                        <div class="aksi">
                                            <a class="edit" href="src/edit.php?id=<?= $student['id']; ?>">Edit</a>
                                            <a class="delete" href="src/delete.php?id=<?= $student['id']; ?>">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if($nodata == true): ?>
                            <tr>
                                <td class="nodata" colspan="6">Tidak ada data Mahasiswa</td>
                            </tr>
                        <?php endif;?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>