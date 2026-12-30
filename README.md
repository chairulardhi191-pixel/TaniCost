# TaniCost — Sistem Informasi Pengelolaan Biaya Operasional Pertanian
Admin mencatat satu pengeluaran per baris. Nominal adalah biaya penuh dalam rupiah.
Satu tabel biaya_operasional menyimpan id (kunci utama otomatis), tanggal, kategori, uraian dan nominal.
Total dihitung ulang dari seluruh baris. Kategori tersedia di $kategoriList dalam index.php.

## XAMPP lokal (PHP 8 dan PDO MySQL)
1. Ekstrak ke C:\xampp\htdocs\TaniCost sehingga index.php langsung berada di folder itu.
2. Jalankan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin/ lalu pilih Import di tingkat server. Impor tanicost.sql sekali.
4. Koneksi lokal memakai root tanpa sandi. Jika berbeda, sesuaikan di index.php.
5. Buka http://localhost/TaniCost/ dengan JavaScript aktif untuk konfirmasi hapus.
Demo lokal tanpa login. Jangan unggah sandi pribadi ke GitHub.

## Uji CRUD
Empat contoh berjumlah Rp1.020.000. Tambahkan Irigasi, uraian "Bahan bakar pompa", nominal 80000.
Periksa tabel dan total Rp1.100.000. Klik Edit, ubah menjadi 100000 lalu simpan perubahan.
Total menjadi Rp1.120.000. Hapus catatan tersebut dan konfirmasi. Total kembali Rp1.020.000.
