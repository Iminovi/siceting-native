<ul>
    <li><a href="dashboard.php">Dashboard</a></li>
    
    <?php if($_SESSION['role'] == 'tpk'): ?>
        <li><a href="input_balita.php">Input Data Balita</a></li>
        <li><a href="input_catin.php">Input Data Catin</a></li>
        <li><a href="input_bumil.php">Input Data Bumil</a></li>
        <li><a href="input_pasca_salin.php">Input Data Pasca Salin</a></li>
    <?php endif; ?>

    <?php if($_SESSION['role'] == 'plkb'): ?>
        <li><a href="verifikasi.php">Verifikasi Data</a></li>
    <?php endif; ?>

    <?php if($_SESSION['role'] == 'admin'): ?>
        <li><a href="unduh_data.php">Unduh Data Catin</a></li>
        <li><a href="cetak_laporan.php">Cetak Laporan</a></li>
        <li><a href="export_excel.php">Ekspor Laporan (Excel)</a></li>
    <?php endif; ?>

    <li><a href="../logout.php">Logout</a></li>
</ul>