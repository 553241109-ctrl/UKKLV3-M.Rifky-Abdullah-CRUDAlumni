<?php
/**
 * File: index.php
 * Halaman utama untuk menampilkan semua data (READ)
 */

// Pastikan koneksi dimuat
include 'koneksi.php';

// Cek apakah koneksi berhasil
if (!$koneksi) {
    die("Koneksi ke database gagal.");
}

// -----------------------------------------------------
// *** KODE TAMBAHAN UNTUK PENCARIAN DIMULAI DI SINI ***
// -----------------------------------------------------

// 1. Inisialisasi variabel pencarian
$keyword = "";
$where_clause = "";

if (isset($_GET['cari']) && !empty(trim($_GET['cari']))) {
    // Ambil keyword dan lakukan sanitasi
    $keyword = mysqli_real_escape_string($koneksi, trim($_GET['cari']));
    
    // 2. Buat klausa WHERE: Mencari di Nama Lengkap, Jurusan, atau Email
    $where_clause = " WHERE 
        Nama_Lengkap LIKE '%$keyword%' OR 
        Jurusan LIKE '%$keyword%' OR 
        Email LIKE '%$keyword%'";
}

// -----------------------------------------------------
// *** KODE TAMBAHAN UNTUK PENCARIAN BERAKHIR DI SINI ***
// -----------------------------------------------------

// Query untuk mengambil semua data alumni (kini termasuk klausa WHERE jika ada keyword)
$sql_select = "SELECT Id_Alumni, Nama_Lengkap, Tahun_Lulus, Jurusan, Pekerjaan_Saat_Ini, Email 
               FROM alumni" . $where_clause . " ORDER BY Id_Alumni DESC";
               
// Jalankan query
$result = mysqli_query($koneksi, $sql_select);

// Fungsi untuk menampilkan pesan status dari URL
function displayStatusMessage() {
    if (isset($_GET['status'])) {
        $status = $_GET['status'];
        if ($status == 'tambah_sukses') {
            echo '<div class="alert-success">✅ Data alumni berhasil ditambahkan!</div>';
        } elseif ($status == 'update_sukses') {
            echo '<div class="alert-success">✅ Data alumni berhasil diperbarui!</div>';
        } elseif ($status == 'hapus_sukses') {
            echo '<div class="alert-success">✅ Data alumni berhasil dihapus!</div>';
        } elseif (strpos($status, 'gagal') !== false) {
            $error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : 'Terjadi kesalahan.';
            echo '<div class="alert-danger">❌ Operasi gagal. Error: ' . $error . '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alumni | Aplikasi Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📋 DATA ALUMNI TELKOM LAMPUNG</h2>

    <?php displayStatusMessage(); ?>

    <div class="toolbar">
        <div>
            <form method="GET" action="index.php" style="display: flex; align-items: center;">
                <label for="cari">Pencarian:</label>
                <input type="text" id="cari" name="cari" placeholder="Cari data..." 
                       value="<?php echo htmlspecialchars($keyword); ?>"
                       style="padding: 5px; border-radius: 4px; background: #2c2c2c; border: 1px solid #333; color: white; margin-right: 10px;">
                <button type="submit" class="btn-submit" style="padding: 5px 10px;">Cari</button>
                <?php if (!empty($keyword)): ?>
                    <a href="index.php" style="margin-left: 10px; color: #007bff; text-decoration: none;">Reset</a>
                <?php endif; ?>
            </form>
        </div>
        <a href="tambah_alumni.php" class="btn-tambah">TAMBAH DATA</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Tahun Lulus</th>
                <th>Jurusan</th>
                <th>Pekerjaan Saat Ini</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            // Pastikan $result adalah objek yang valid
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['Nama_Lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['Tahun_Lulus']); ?></td>
                        <td><?php echo htmlspecialchars($row['Jurusan']); ?></td>
                        <td><?php echo htmlspecialchars($row['Pekerjaan_Saat_Ini']); ?></td>
                        <td><?php echo htmlspecialchars($row['Email']); ?></td>
                        <td class="action-links">
                            <a href="edit_alumni.php?id=<?php echo $row['Id_Alumni']; ?>" title="Edit">✏️</a>
                            <a href="hapus_alumni.php?id=<?php echo $row['Id_Alumni']; ?>" title="Hapus" onclick="return confirm('Yakin ingin menghapus data <?php echo htmlspecialchars($row['Nama_Lengkap']); ?>?')">🗑️</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>Tidak ditemukan data alumni.</td></tr>";
            }
            mysqli_close($koneksi); // Tutup koneksi
            ?>
        </tbody>
    </table>
</div>

</body>
</html>