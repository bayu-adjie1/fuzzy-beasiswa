<?php
    require 'koneksi.php';

    $id = $_GET['id'];
    $queryTampil = "SELECT * FROM beasiswamahasiswa WHERE id = $id";

    $resultTampil = mysqli_query($conn, $queryTampil);
    $student = mysqli_fetch_assoc($resultTampil);

    if(isset($_POST['simpan'])){
        $nama = $_POST['nama'];
        $ipk = $_POST['ipk'];
        $penghasilan = $_POST['gaji'];

        $data = [
            'ipk' => floatval($ipk),
            'penghasilan' => intval($penghasilan)
        ];

        $process = proc_open(
            'python ../fuzzy.py',
            [
                0 => ['pipe', 'r'], // stdin
                1 => ['pipe', 'w'], // stdout
                2 => ['pipe', 'w'], // stderr
            ],
            $pipes
        );

        if (is_resource($process)) {
            fwrite($pipes[0], json_encode($data)); // kirim JSON lewat stdin
            fclose($pipes[0]);

            $output = trim(stream_get_contents($pipes[1])); // ambil hasil dan hapus spasi/enter
            // Misal output Python adalah: {"kelayakan": "Layak"}
            $hasil = json_decode($output, true);

            if ($hasil && isset($hasil['kelayakan'])) {
                $kelayakan = $hasil['kelayakan'];
            } else {
                $kelayakan = 'Tidak Diketahui';
            }

            $error = stream_get_contents($pipes[2]);  // ambil error jika ada

            fclose($pipes[1]);
            fclose($pipes[2]);

            $return_value = proc_close($process);

            if ($error) {
                echo "Error: $error";
            } else {
                echo "Output: $output";
            }
        }

        $query = "UPDATE beasiswamahasiswa SET nama = '$nama', ipk = $ipk, penghasilan = $penghasilan, kelayakan = '$kelayakan' WHERE id = $id";
        $result = mysqli_query($conn, $query);

        header("Location: ../index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="../Styles/input.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Data Mahasiswa</h1>
            <p>Edit Data Mahasiswa Dengan Sesuai Dan Jujur.</p>
        </div>

        <div class="main">
            <form method="post" action="">
                <div class="input-box">
                    <label>
                        Nama Mahasiswa
                        <input type="text" name="nama" placeholder="Masukan Nama Mahasiswa" autocomplete="off" required value="<?= $student['nama']; ?>">
                    </label>

                    <label>
                        IPK
                        <input type="text" name="ipk" placeholder="Masukan IPK" autocomplete="off" required value="<?= $student['ipk']; ?>">
                    </label>

                    <label>
                        Penghasilan Orang Tua Perbulan (Rp.)
                        <input type="text" name="gaji" placeholder="Masukan Gaji Orang Tua" autocomplete="off" required value="<?= $student['penghasilan']; ?>">
                    </label>
                </div>
                
                
                <div class="button">
                    <button class="simpan" name="simpan">Simpan</button>
                    <a class="kembali" href="../index.php">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>