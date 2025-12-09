<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>
    <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
        <label>Nama Mahasiswa</label><br>
        <input type="text" name="nama_mahasiswa" required><br><br>
        
        <label>NPM</label><br>
        <input type="text" name="npm" required><br><br>

        <label>Kelas</label><br>
        <input type="text" name="kelas" required><br><br>
        
        <label>Status Kehadiran</label><br>
        <input type="radio" name="status_kehadiran" value="Hadir" required> Hadir<br>
        <input type="radio" name="status_kehadiran" value="Sakit" required> Sakit<br>
        <input type="radio" name="status_kehadiran" value="Izin" required> Izin<br><br>

        <label>Bukti Foto (Selfie/Surat)</label><br>
        <input type="file" name="bukti_foto" required><br><br>
        
        
        <button type="submit">Simpan Absensi</button>
    </form>
</body>
</html>