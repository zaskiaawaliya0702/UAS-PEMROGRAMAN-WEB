<?php
include "koneksi.php";

$tanggal = $_POST['tanggal'];
$kategori = $_POST['kategori'];
$keterangan = $_POST['keterangan'];
$jumlah = $_POST['jumlah'];

$query = "INSERT INTO pengeluaran (tanggal, kategori, keterangan, jumlah)
          VALUES ('$tanggal', '$kategori', '$keterangan', '$jumlah')";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil ditambahkan";
} else {
    echo "Data gagal ditambahkan: " . mysqli_error($conn);
}
?>