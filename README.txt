===========================================================
SISTEM INFORMASI CEGAH STUNTING (SiCeting) - PHP NATIVE
===========================================================

Deskripsi Proyek:
Aplikasi berbasis web untuk pendataan dan intervensi stunting yang 
melibatkan tiga aktor utama: TPK, PLKB, dan Admin. 

Struktur Hak Akses:
1. TPK (Kader) : Input & Edit data Catin, Bumil, Balita, Pasca Salin.
2. PLKB (Penyuluh): Verifikasi validitas data lapangan dari TPK.
3. Admin (Dinas)  : Monitoring Dashboard, Filter Wilayah, & Cetak Laporan.

Cara Instalasi:
1. Copy folder proyek 'kb' ke dalam direktori xampp/htdocs/.
2. Buka phpMyAdmin, buat database baru bernama 'db_siceting'.
3. Import file 'database.sql' (terlampir di bawah) ke database tersebut.
4. Buka browser dan akses: http://localhost/kb/
5. Gunakan akun berikut untuk mencoba:
   - Admin: admin / 123
   - PLKB : kb / 123
   - TPK  : tpk / 123

Teknologi:
- PHP Native 8.x
- MySQL / MariaDB
- CSS Internal & Basic UI
===========================================================