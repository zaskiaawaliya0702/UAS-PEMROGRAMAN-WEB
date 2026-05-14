<?php
include "koneksi.php";

$query = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM pengeluaran");

$data = mysqli_fetch_assoc($query);

$total = $data['total'];

if ($total == null) {
    $total = 0;
}

echo "Total Expense: Rp " . number_format($total, 0, ',', '.');
?>