<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
// Koneksi XAMPP lokal
try {
    $db = new PDO('mysql:host=localhost;dbname=tanicost;charset=utf8mb4','root','',[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    exit('Periksa layanan MySQL, akun koneksi di index.php dan impor tanicost.sql.');
}
function aman($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp '.number_format($n,0,',','.'); }
function selesai($pesan) {
    $_SESSION['pesan']=$pesan;
    header('Location: index.php',true,303);
    exit;
}
$_SESSION['token'] = $_SESSION['token'] ?? bin2hex(random_bytes(32));
$kategoriList=['Benih','Pupuk','Pestisida','Tenaga kerja','Sewa alat','Irigasi','Transportasi','Lainnya'];
$hari=date('Y-m-d');
$data=['id'=>0,'tanggal'=>$hari,'kategori'=>'','uraian'=>'','nominal'=>''];
$pesan=$_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!hash_equals($_SESSION['token'],$_POST['token']??'')) exit('Sesi berakhir. Muat ulang halaman.');
    // Hapus memakai ID dari tombol baris yang ditekan.
    if (isset($_POST['hapus'])) {
        $q=$db->prepare('DELETE FROM biaya_operasional WHERE id=?');
        $q->execute([(int)$_POST['hapus']]);
        selesai($q->rowCount()?'Pengeluaran dihapus.':'Data sudah tidak tersedia.');
    }
    $id=(int)($_POST['id']??0);
    $tanggal=$_POST['tanggal']??'';
    $kategori=$_POST['kategori']??'';
    $uraian=trim($_POST['uraian']??'');
    $nominal=$_POST['nominal']??'';
    $data=compact('id','tanggal','kategori','uraian','nominal');
    $tgl=DateTime::createFromFormat('!Y-m-d',$tanggal);
    if (!$tgl || $tgl->format('Y-m-d')!==$tanggal || $tanggal<'1000-01-01' || $tanggal>$hari) {
        $pesan='Gunakan tanggal yang valid sampai hari ini.';
    } elseif (!in_array($kategori,$kategoriList,true) || $uraian==='' || preg_match_all('/./us',$uraian)>100) {
        $pesan='Pilih kategori dan isi uraian maksimal 100 karakter.';
    } elseif (!preg_match('/^[1-9][0-9]{0,11}$/D',$nominal)) {
        $pesan='Masukkan nominal positif maksimal 12 digit tanpa tanda pemisah.';
    } elseif ($id>0) {
        // Ubah
        $q=$db->prepare('UPDATE biaya_operasional SET tanggal=?,kategori=?,uraian=?,nominal=? WHERE id=?');
        $q->execute([$tanggal,$kategori,$uraian,$nominal,$id]);
        selesai($q->rowCount()?'Perubahan disimpan.':'Tidak ada data yang berubah.');
    } else {
        // Tambah
        $q=$db->prepare('INSERT INTO biaya_operasional (tanggal,kategori,uraian,nominal) VALUES (?,?,?,?)');
        $q->execute([$tanggal,$kategori,$uraian,$nominal]);
        selesai('Pengeluaran ditambahkan.');
    }
} elseif (isset($_GET['edit'])) {
    $q=$db->prepare('SELECT * FROM biaya_operasional WHERE id=?');
    $q->execute([(int)$_GET['edit']]);
    $data=$q->fetch();
    if (!$data) selesai('Catatan tidak ditemukan.');
}
// Tampilkan data dan hitung total
$rows=$db->query('SELECT * FROM biaya_operasional ORDER BY tanggal DESC,id DESC')->fetchAll();
$total=array_sum(array_column($rows,'nominal'));
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>TaniCost • Biaya operasional pertanian</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header><div class="bar"><strong>🌱 TaniCost</strong><span>Dasbor Admin</span></div></header>
<main>
<h1>Biaya operasional pertanian</h1>
<?php if ($pesan): ?><p role="status"><?=aman($pesan)?></p><?php endif ?>
<form method="post" action="index.php">
<input type="hidden" name="token" value="<?=$_SESSION['token']?>">
<input type="hidden" name="id" value="<?=$data['id']?>">
<section>
<h2><?=$data['id']?'Edit pengeluaran':'Tambah pengeluaran'?></h2>
<div class="fields">
<label>Tanggal<input type="date" name="tanggal" min="1000-01-01" max="<?=$hari?>" value="<?=aman($data['tanggal'])?>" required></label>
<label>Kategori<select name="kategori" required><option value="">Pilih kategori</option>
<?php foreach ($kategoriList as $k): ?>
<option <?=$data['kategori']===$k?'selected':''?>><?=aman($k)?></option>
<?php endforeach ?>
</select></label>
<label>Uraian<input name="uraian" maxlength="100" placeholder="Contoh: Sewa traktor" value="<?=aman($data['uraian'])?>" required></label>
<label>Nominal (Rp)<input name="nominal" type="number" min="1" max="999999999999" step="1" placeholder="450000" value="<?=aman($data['nominal'])?>" required></label>
</div>
<button type="submit"><?=$data['id']?'Simpan perubahan':'+ Simpan biaya'?></button>
<a href="index.php"><?=$data['id']?'Batal edit':'Kosongkan'?></a>
</section>
<section>
<div class="bar"><h2>Riwayat pengeluaran</h2><span><?=count($rows)?> catatan</span></div>
<div class="scroll"><table>
<thead><tr><th>Tanggal</th><th>Kategori</th><th>Uraian</th><th>Nominal</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($rows as $r): ?>
<tr>
<td><?=date('d-m-Y',strtotime($r['tanggal']))?></td>
<td><span><?=aman($r['kategori'])?></span></td>
<td><?=aman($r['uraian'])?></td>
<td><?=rupiah($r['nominal'])?></td>
<td><a href="?edit=<?=$r['id']?>">Edit</a>
<button class="hapus" type="submit" formnovalidate name="hapus" value="<?=$r['id']?>" onclick="return confirm('Hapus pengeluaran ini?')">Hapus</button></td>
</tr>
<?php endforeach ?>
<?php if (!$rows): ?><tr><td colspan="5">Belum ada pengeluaran.</td></tr><?php endif ?>
</tbody></table></div>
<div class="bar total">Total biaya semua periode <strong><?=rupiah($total)?></strong></div>
</section>
</form>
</main></body></html>
