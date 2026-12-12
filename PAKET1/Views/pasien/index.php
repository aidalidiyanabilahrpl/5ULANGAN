<!DOCTYPE html>
<html>
<head>
<title>Klinik Aida</title>
<style>
body { font-family: Arial; margin: 30px; background: #f4f6f8; }
h1 { color: #1a7a4a; margin: 0; }
p { color: #555; }
a.tambah { background: #1a7a4a; color: white; padding: 8px 14px; text-decoration: none; border-radius: 6px; display: inline-block; margin: 10px 0; }
table { width: 100%; border-collapse: collapse; background: white; }
th { background: #1a7a4a; color: white; padding: 10px; text-align: left; }
td { padding: 10px; border-bottom: 1px solid #ddd; }
tr:nth-child(even) { background: #f9f9f9; }
.btn { padding: 6px 12px; border-radius: 5px; color: white !important; text-decoration: none; font-size: 14px; border: none; cursor: pointer; display: inline-block; margin-right: 5px; font-family: Arial; }
.btn-detail { background: #0d6efd; }
.btn-edit { background: #ffc107; }
.btn-hapus { background: #dc3545; }
</style>
</head>
<body>

<h1>Klinik Aida</h1>
<p>Aplikasi Pengelolaan Data Pasien</p>

<?php if(!empty($_SESSION['pesan'])): ?>
<p style="background:#d4edda; padding:10px; border-radius:5px;"><?= $_SESSION['pesan']; unset($_SESSION['pesan']); ?></p>
<?php endif; ?>

<a class="tambah" href="index.php?action=create">+ Tambah Pasien</a>

<h2>Daftar Pasien</h2>

<table>
<tr>
<th>No</th>
<th>Foto</th>
<th>Nama Pasien</th>
<th>Username</th>
<th>Usia</th>
<th>Alergi</th>
<th>Jenis Kelamin</th>
<th>Alamat</th>
<th>No. HP</th>
<th>Aksi</th>
</tr>

<?php if (!empty($dataPasien)): ?>
<?php $no = 1; foreach ($dataPasien as $p): ?>
<tr>
<td><?= $no++ ?></td>
<td><?php if(!empty($p['foto'])): ?><img src="assets/images/pasien/<?= $p['foto'] ?>" width="50"><?php else: ?>-<?php endif; ?></td>
<td><?= $p['namapasien'] ?></td>
<td><?= $p['username'] ?></td>
<td><?= $p['usia'] ?></td>
<td><?= $p['alergi'] ?></td>
<td><?= $p['jeniskelamin'] ?></td>
<td><?= $p['alamat'] ?></td>
<td><?= $p['nohp'] ?></td>
<td>
<a class="btn btn-detail" href="index.php?action=show&id=<?= $p['idpasien'] ?>">Detail</a>
<a class="btn btn-edit" href="index.php?action=edit&id=<?= $p['idpasien'] ?>">Edit</a>
<form method="POST" action="index.php?action=delete&id=<?= $p['idpasien'] ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus?')">
<button type="submit" class="btn btn-hapus">Hapus</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="10" style="text-align:center;">Belum ada data pasien.</td></tr>
<?php endif; ?>
</table>

</body>
</html>