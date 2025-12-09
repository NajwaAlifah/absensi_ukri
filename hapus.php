<?php
include 'koneksi.php';

// Pastikan ID dikirim
if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan');window.location='index.php';</script>";
    exit();
}

$id = $_GET['id'];

// 1. Ambil nama file foto dari tabel absensi_ukri
$query_pilih = "SELECT bukti_foto FROM absensi_ukri WHERE id = ?";
$stmt_pilih = $koneksi->prepare($query_pilih);
$stmt_pilih->bind_param("i", $id);
$stmt_pilih->execute();
$result_pilih = $stmt_pilih->get_result();
$data = $result_pilih->fetch_assoc();

if (!$data) {
    echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
    exit();
}

// 2. Hapus file fisik jika ada
if ($data['bukti_foto'] != "" && file_exists("gambar/" . $data['bukti_foto'])) {
    unlink("gambar/" . $data['bukti_foto']);
}

$stmt_pilih->close();

// 3. Hapus record dari database
$query_hapus = "DELETE FROM absensi_ukri WHERE id = ?";
$stmt_hapus = $koneksi->prepare($query_hapus);
$stmt_hapus->bind_param("i", $id);

if ($stmt_hapus->execute()) {
    echo "<script>alert('Data berhasil dihapus!');window.location='index.php';</script>";
} else {
    die("Gagal menghapus data: " . $stmt_hapus->error);
}

$stmt_hapus->close();
?>
