<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $tahun = mysqli_real_escape_string($koneksi, $_POST['tahun_lulus']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $pekerjaan = mysqli_real_escape_string($koneksi, $_POST['pekerjaan_saat_ini']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $sql = "INSERT INTO alumni 
            (Nama_Lengkap, Tahun_Lulus, Jurusan, Pekerjaan_Saat_Ini, Nomor_Telepon, Email, Alamat) 
            VALUES 
            ('$nama', '$tahun', '$jurusan', '$pekerjaan', '$telepon', '$email', '$alamat')";

    if (mysqli_query($koneksi, $sql)) {
        // Redirect ke index.php dengan status sukses
        header("Location: index.php?status=tambah_sukses");
    } else {
        // Redirect ke index.php dengan status gagal
        header("Location: index.php?status=tambah_gagal&error=" . urlencode(mysqli_error($koneksi)));
    }
    
    mysqli_close($koneksi);
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>➕ Tambah Data Alumni</h2>

    <form action="tambah_alumni.php" method="POST" onsubmit="return validateForm()">
        
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap *</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required>
            <span class="error-message" id="error_nama">Nama Lengkap wajib diisi.</span>
        </div>
        
        <div class="form-group">
            <label for="tahun_lulus">Tahun Lulus (Contoh: 2024) *</label>
            <input type="number" id="tahun_lulus" name="tahun_lulus" required min="1900" max="2100">
            <span class="error-message" id="error_tahun">Tahun Lulus wajib diisi dan harus 4 digit.</span>
        </div>

        <div class="form-group">
            <label for="jurusan">Jurusan/Program Studi *</label>
            <input type="text" id="jurusan" name="jurusan" required>
            <span class="error-message" id="error_jurusan">Jurusan wajib diisi.</span>
        </div>

        <div class="form-group">
            <label for="pekerjaan_saat_ini">Pekerjaan Saat Ini</label>
            <input type="text" id="pekerjaan_saat_ini" name="pekerjaan_saat_ini">
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor Telepon</label>
            <input type="text" id="nomor_telepon" name="nomor_telepon">
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required>
            <span class="error-message" id="error_email">Email wajib diisi dan format harus valid.</span>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Domisili Saat Ini</label>
            <textarea id="alamat" name="alamat" rows="4"></textarea>
        </div>

        <div class="form-group">
            <input type="submit" name="submit" class="btn-submit" value="Simpan Data Alumni">
            <a href="index.php" style="margin-left: 10px; color: #ccc;">Batal</a>
        </div>
    </form>
</div>

<script>
    function validateForm() {
        let isValid = true; 
        
        const nama = document.getElementById('nama_lengkap');
        const tahun = document.getElementById('tahun_lulus');
        const jurusan = document.getElementById('jurusan');
        const email = document.getElementById('email');

        const error_nama = document.getElementById('error_nama');
        const error_tahun = document.getElementById('error_tahun');
        const error_jurusan = document.getElementById('error_jurusan');
        const error_email = document.getElementById('error_email');
        
        error_nama.style.display = 'none';
        error_tahun.style.display = 'none';
        error_jurusan.style.display = 'none';
        error_email.style.display = 'none';

        if (nama.value.trim() === "") {
            error_nama.style.display = 'block';
            isValid = false;
        }

        if (tahun.value.trim() === "" || tahun.value.length !== 4 || parseInt(tahun.value) < 1900 || parseInt(tahun.value) > 2100) {
            error_tahun.textContent = 'Tahun Lulus harus 4 digit dan rentang tahun yang valid.';
            error_tahun.style.display = 'block';
            isValid = false;
        }

        if (jurusan.value.trim() === "") {
            error_jurusan.style.display = 'block';
            isValid = false;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email.value.trim() === "") {
            error_email.textContent = 'Email wajib diisi.';
            error_email.style.display = 'block';
            isValid = false;
        } else if (!emailRegex.test(email.value)) {
            error_email.textContent = 'Format Email tidak valid.';
            error_email.style.display = 'block';
            isValid = false;
        }
        
        return isValid;
    }
</script>

</body>
</html>