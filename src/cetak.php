<?php
require_once __DIR__ . '/../vendor/autoload.php';
require 'koneksi.php';

$mpdf = new \Mpdf\Mpdf();

$query = "SELECT * FROM beasiswamahasiswa";
$result = mysqli_query($conn, $query);

$html = '<h1>Daftar Mahasiswa Beasiswa</h1>';
$html .= '<table border="1" cellspacing="0" cellpadding="10">';
$html .= '  <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>IPK</th>
                    <th>Penghasilan</th>
                    <th>Kelayakan</th>
                </tr>
            </thead><tbody>';

$no = 1;
while($row = mysqli_fetch_assoc($result)) {
    $html .= '<tr>';
    $html .= '<td>'.$no++.'</td>';
    $html .= '<td>'.$row['nama'].'</td>';
    $html .= '<td>'.$row['ipk'].'</td>';
    $html .= '<td>'.$row['penghasilan'].'</td>';
    $html .= '<td>'.$row['kelayakan'].'</td>';
    $html .= '</tr>';
}

$html .= '</tbody></table>';

$mpdf->WriteHTML($html);
$mpdf->Output('daftar_mahasiswa.pdf', 'I');
