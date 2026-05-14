<?php

include "koneksi.php";

$id = $_POST['id'];
$tanggal = $_POST['tanggal'];
$kategori = $_POST['kategori'];
$keterangan = $_POST['keterangan'];
$jumlah = $_POST['jumlah'];

$query = "UPDATE pengeluaran SET
            tanggal='$tanggal',
            kategori='$kategori',
            keterangan='$keterangan',
            jumlah='$jumlah'
          WHERE id='$id'";

if (mysqli_query($conn, $query)) {

    echo "Data berhasil diubah";

} else {

    echo "Gagal mengubah data: " . mysqli_error($conn);

}

?>