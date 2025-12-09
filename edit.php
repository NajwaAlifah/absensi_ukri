<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // --- MENGAMBIL DATA DENGAN AMAN ---
    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id); // "i" karena ID adalah Integer
    $stmt->execute();
    
    // Mengambil hasil query
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head> <title>Edit absensi mahasiswa</title> </head>
<body>
    <h1>Edit absensi mahasiswa</h1>
    <form method="POST" action="proses_edit.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
        <label>nama_mahasiswa</label><br>
        <input type="text" name="nama_mahasiswa" value="<?php echo $data['nama_mahasiswa']; ?>" required><br><br>
        <label>nama_mahasiswa</label><br>
        <input type="number" name="npm" value="<?php echo $data['npm']; ?>" required><br><br>
        <label>npm</label><br>
        <label>kelas</label><br>
        <input type="text" name="kelas" value="<?php echo $data['kelas']; ?>" required><br><br>
        <label>status_kehadiran</label><br>
        <input type="radio" name="status_kehadiran" value="Hadir" 
    <?php if($data['status_kehadiran'] == "Hadir") echo "checked"; ?>> Hadir <br>

<input type="radio" name="status_kehadiran" value="Izin" 
    <?php if($data['status_kehadiran'] == "Izin") echo "checked"; ?>> Izin <br>

<input type="radio" name="status_kehadiran" value="Sakit" 
    <?php if($data['status_kehadiran'] == "Sakit") echo "checked"; ?>> Sakit <br><br>
        <label>bukti_foto Saat Ini</label><br>
        <img src="/<?php echo $data['bukti_foto']; ?>" style="width: 120px;"><br><br>
        <label>Ganti Gambar</label><br>
        <input type="file" name="bukti_foto"><br><br>
        <button type="submit">Update mahasiswa</button>
    </form>
</body>
</html>
