<?php
/**
 * File: edit_alumni.php
 * Form dan script untuk mengubah data (UPDATE)
 */
include 'koneksi.php';

// --- BAGIAN 1: Menyimpan Perubahan (UPDATE) ---
if (isset($_POST['submit'])) {
    
    $id_alumni_update = mysqli_real_escape_string($koneksi, $_POST['id_alumni']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $tahun = mysqli_real_escape_string($koneksi, $_POST['tahun_lulus']);
    $jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $pekerjaan = mysqli_real_escape_string($koneksi, $_POST['pekerjaan_saat_ini']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['nomor_telepon']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    $sql_update = "UPDATE alumni SET 
                Nama_Lengkap = '$nama', 
                Tahun_Lulus = '$tahun', 
                Jurusan = '$jurusan', 
                Pekerjaan_Saat_Ini = '$pekerjaan', 
                Nomor_Telepon = '$telepon', 
                Email = '$email', 
                Alamat = '$alamat' 
                WHERE Id_Alumni = $id_alumni_update";

    if (mysqli_query($koneksi, $sql_update)) {
        // Redirect ke index.php dengan status sukses
        header("Location: index.php?status=update_sukses");
    } else {
        header("Location: index.php?status=update_gagal&error=" . urlencode(mysqli_error($koneksi)));
    }
    
    mysqli_close($koneksi);
    exit();
} 

// --- BAGIAN 2: Mengambil Data Lama untuk Ditampilkan ---
if (isset($_GET['id'])) {
    $id_alumni = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    $sql_get = "SELECT * FROM alumni WHERE Id_Alumni = $id_alumni";
    $result_get = mysqli_query($koneksi, $sql_get);
    
    if (mysqli_num_rows($result_get) > 0) {
        $data = mysqli_fetch_assoc($result_get);
    } else {
        die("Data alumni tidak ditemukan.");
    }
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>✏️ Edit Data Alumni</h2>
    
    <form action="edit_alumni.php" method="POST" onsubmit="return validateForm()">
        
        <input type="hidden" name="id_alumni" value="<?php echo htmlspecialchars($data['Id_Alumni']); ?>">

        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap *</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required value="<?php echo htmlspecialchars($data['Nama_Lengkap']); ?>">
            <span class="error-message" id="error_nama">Nama Lengkap wajib diisi.</span>
        </div>
        
        <div class="form-group">
            <label for="tahun_lulus">Tahun Lulus (Contoh: 2024) *</label>
            <input type="number" id="tahun_lulus" name="tahun_lulus" required min="1900" max="2100" value="<?php echo htmlspecialchars($data['Tahun_Lulus']); ?>">
            <span class="error-message" id="error_tahun">Tahun Lulus wajib diisi dan harus 4 digit.</span>
        </div>

        <div class="form-group">
            <label for="jurusan">Jurusan/Program Studi *</label>
            <input type="text" id="jurusan" name="jurusan" required value="<?php echo htmlspecialchars($data['Jurusan']); ?>">
            <span class="error-message" id="error_jurusan">Jurusan wajib diisi.</span>
        </div>

        <div class="form-group">
            <label for="pekerjaan_saat_ini">Pekerjaan Saat Ini</label>
            <input type="text" id="pekerjaan_saat_ini" name="pekerjaan_saat_ini" value="<?php echo htmlspecialchars($data['Pekerjaan_Saat_Ini']); ?>">
        </div>

        <div class="form-group">
            <label for="nomor_telepon">Nomor Telepon</label>
            <input type="text" id="nomor_telepon" name="nomor_telepon" value="<?php echo htmlspecialchars($data['Nomor_Telepon']); ?>">
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($data['Email']); ?>">
            <span class="error-message" id="error_email">Email wajib diisi dan format harus valid.</span>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Domisili Saat Ini</label>
            <textarea id="alamat" name="alamat" rows="4"><?php echo htmlspecialchars($data['Alamat']); ?></textarea>
        </div>

        <div class="form-group">
            <input type="submit" name="submit" class="btn-submit" value="Perbarui Data Alumni">
            <a href="index.php" style="margin-left: 10px; color: #ccc;">Batal</a>
        </div>
    </form>
    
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

</div>

</body>
</html>