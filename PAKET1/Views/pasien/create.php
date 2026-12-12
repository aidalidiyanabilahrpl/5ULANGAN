<style>
.form-wrap { background:#eef2f7; padding:20px; display:flex; justify-content:center; font-family:Arial, sans-serif; }
.form-card { background:white; width:100%; max-width:600px; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.08); box-sizing:border-box; }
.form-card h2 { color:#0a6a7a; margin-top:0; margin-bottom:20px; }
.form-card label { font-weight:bold; font-size:14px; display:block; margin-bottom:5px; color:#333; }
.form-card input, .form-card select, .form-card textarea { width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; margin-bottom:15px; box-sizing:border-box; font-size:14px; font-family:Arial; }
.form-card small { color:#666; display:block; margin-top:-10px; margin-bottom:15px; font-size:12px; }
.btn-simpan { background:#1a7a4a; color:white; padding:10px 18px; border:none; border-radius:5px; cursor:pointer; font-size:14px; }
.btn-kembali { background:#6c757d; color:white; padding:10px 18px; text-decoration:none; border-radius:5px; font-size:14px; display:inline-block; margin-left:8px; }
</style>

<?php if(!empty($_SESSION['pesan'])): ?>
<div style="background:#f8d7da; padding:10px; border-radius:5px; margin-bottom:10px; text-align:center; font-family:Arial;">
<?= $_SESSION['pesan']; unset($_SESSION['pesan']); ?>
</div>
<?php endif; ?>

<div class="form-wrap">
<div class="form-card">

<h2>Tambah Data Pasien</h2>

<form method="POST" enctype="multipart/form-data" action="index.php?action=store">

    <label>Nama Pasien</label>
    <input type="text" name="namapasien" required>

    <label>Username</label>
    <input type="text" name="username" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <label>Usia</label>
    <input type="number" name="usia" required>

    <label>Alergi</label>
    <input type="text" name="alergi" placeholder="Contoh: Mual, Gatal, Bengkak, Sesak Napas" required>

    <label>Jenis Kelamin</label>
    <select name="jeniskelamin" required>
        <option value="">-- Pilih Jenis Kelamin --</option>
        <option>Laki-laki</option>
        <option>Perempuan</option>
    </select>

    <label>Alamat</label>
    <textarea name="alamat" rows="3"></textarea>

    <label>Nomor HP</label>
    <input type="text" name="nohp">

    <label>Foto Pasien</label>
    <input type="file" name="foto" required>
    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

    <button type="submit" name="simpan" class="btn-simpan">Simpan Pasien</button>
    <a href="index.php" class="btn-kembali">Kembali</a>

</form>
</div>
</div>