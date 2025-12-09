<?php
include 'koneksi.php';

// Ambil semua data dari form
$nama_mahasiswa = $_POST['nama_mahasiswa'];
$npm            = $_POST['npm'];
$kelas          = $_POST['kelas'];
$status_kehadiran = $_POST['status_kehadiran'];

$gambar = $_FILES['bukti_foto']['name'];

// Pastikan file dipilih
if ($gambar != "") {

    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $x = explode('.', $gambar);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];

    $angka_acak = rand(1,999);
    $nama_gambar_baru = $angka_acak . '-' . $gambar;

    if(in_array($ekstensi, $ekstensi_diperbolehkan)) {

        // Pindahkan gambar dengan nama baru
        move_uploaded_file($file_tmp, 'gambar/'.$nama_gambar_baru);

        // Query Insert
        $query = "INSERT INTO absensi_ukri (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto) 
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = $koneksi->prepare($query);
        $stmt->bind_param("sssss", 
            $nama_mahasiswa, 
            $npm, 
            $kelas, 
            $status_kehadiran, 
            $nama_gambar_baru
        );

        if($stmt->execute()){
            echo "<script>alert('Data berhasil ditambah!');window.location='index.php';</script>";
        } else {
            die("Query gagal: " . $stmt->error);
        }

        $stmt->close();

    } else {
        echo "<script>alert('Format gambar harus png/jpg/jpeg!');window.location='tambah.php';</script>";
    }

} else {

    echo "<script>alert('Harus upload gambar!');window.location='tambah.php';</script>";
}
?>
