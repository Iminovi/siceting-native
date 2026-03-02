<?php
require_once '../vendor/autoload.php'; // Path ke autoload dompdf
use Dompdf\Dompdf;

session_start();
include '../config/koneksi.php';
cek_akses('admin');

if (isset($_POST['cetak'])) {
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
    $kec   = $_POST['kecamatan'];

    // Query sesuai periode dan hanya data VALID (sudah diverifikasi PLKB Gambar 4.23)
    $query = "SELECT * FROM balita WHERE MONTH(tgl_lahir)='$bulan' AND YEAR(tgl_lahir)='$tahun' AND status_verifikasi='Valid'";
    if(!empty($kec)) $query .= " AND kecamatan='$kec'";
    
    $res = mysqli_query($conn, $query);

    // Membuat template HTML untuk PDF
    $html = '
    <h2 style="text-align:center;">LAPORAN PENCEGAHAN STUNTING KOTA TEGAL</h2>
    <p style="text-align:center;">Periode: '.$bulan.'-'.$tahun.'</p>
    <table border="1" width="100%" cellspacing="0" cellpadding="5">
        <thead>
            <tr style="background-color: #eee;">
                <th>No</th>
                <th>Nama Balita</th>
                <th>Tgl Lahir</th>
                <th>Tinggi (cm)</th>
                <th>Kecamatan</th>
            </tr>
        </thead>
        <tbody>';
    
    $no = 1;
    while($row = mysqli_fetch_assoc($res)) {
        $html .= '<tr>
            <td>'.$no++.'</td>
            <td>'.$row['nama_balita'].'</td>
            <td>'.$row['tgl_lahir'].'</td>
            <td>'.$row['tinggi_badan'].'</td>
            <td>'.$row['kecamatan'].'</td>
        </tr>';
    }
    
    $html .= '</tbody></table>';

    // Inisialisasi Dompdf
    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    // Output ke Browser (Mencetak Laporan PDF)
    $dompdf->stream("Laporan_SiCeting_".$bulan."_".$tahun.".pdf", array("Attachment" => 0));
}
?>