<ul style="list-style: none; padding: 0;">
    <li style="margin-bottom: 15px;"><a href="../index.php" style="color: white; text-decoration: none;">Home</a></li>
<?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'tpk'): ?>
    <li style="margin-bottom: 15px;">
        <a href="search_global.php" style="color: white; text-decoration: none;">🔍 Pencarian Terpadu</a>
    </li>
    <!-- Menu Admin Lainnya -->
<?php endif; ?>
    <?php if ($_SESSION['role'] == 'admin'): ?>

        <li style="margin-bottom: 15px;"><a href="unduh_data.php" style="color: white; text-decoration: none;"> Filter & Unduh Data</a></li>
        <li style="margin-bottom: 15px;"><a href="cetak_laporan.php" style="color: white; text-decoration: none;">Cetak Laporan PDF</a></li>
        <li style="margin-bottom: 15px;">
        <a href="kelola_user.php" style="color: white; text-decoration: none;"> Kelola User</a>
    </li>

    <?php elseif ($_SESSION['role'] == 'plkb'): ?>
        <li style="margin-bottom: 15px;"><a href="dashboard.php" style="color: white; text-decoration: none;">Dashboard Monitoring</a></li>
        <li style="margin-bottom: 15px;"><a href="verifikasi_semua.php" style="color: white; text-decoration: none;"> Verifikasi Data TPK</a></li>

    <?php elseif ($_SESSION['role'] == 'tpk'): ?>
        <li style="margin-bottom: 15px;"><a href="dashboard.php" style="color: white; text-decoration: none;">Dashboard Kader</a></li>
        <li style="margin-bottom: 15px;"><a href="input_catin.php" style="color: white; text-decoration: none;"> Input Catin</a></li>
        <li style="margin-bottom: 15px;"><a href="input_bumil.php" style="color: white; text-decoration: none;"> Input Bumil</a></li>
        <li style="margin-bottom: 15px;"><a href="input_balita.php" style="color: white; text-decoration: none;"> Input Balita</a></li>
        <li style="margin-bottom: 15px;"><a href="input_pasca_salin.php" style="color: white; text-decoration: none;"> Input Pasca Salin</a></li>
    <?php endif; ?>
    <hr style="border: 0.5px solid #4f5b69; margin: 20px 0;">


<li style="margin-bottom: 15px;">
    <a href="../profil.php" style="color: white; text-decoration: none;">Profil Saya</a>
</li>

<li><a href="../logout.php" onclick="return confirm('Yakin ingin keluar?')" style="color: #e74c3c; text-decoration: none; font-weight: bold;">🚪 Logout</a></li>

    <hr style="border: 0.5px solid #4f5b69; margin: 20px 0;">
    
   
</ul>