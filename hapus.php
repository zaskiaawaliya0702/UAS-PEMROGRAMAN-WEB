<?php
include "koneksi.php";

$id = $_GET['id'];

$query = "DELETE FROM pengeluaran WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    echo "Data berhasil dihapus";
} else {
    echo "Gagal menghapus data";
}
?>