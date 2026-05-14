<?php
include "koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM pengeluaran ORDER BY id DESC");

$no = 1;

while ($data = mysqli_fetch_assoc($query)) {

    echo "
    <tr>

        <td>$no</td>

        <td>{$data['tanggal']}</td>

        <td>{$data['kategori']}</td>

        <td>{$data['keterangan']}</td>

        <td>Rp " . number_format($data['jumlah'], 0, ',', '.') . "</td>

        <td>

            <button onclick=\"editData(
                '{$data['id']}',
                '{$data['tanggal']}',
                '{$data['kategori']}',
                '{$data['keterangan']}',
                '{$data['jumlah']}'
            )\">Edit</button>

            <button onclick=\"hapusData('{$data['id']}')\">Hapus</button>

        </td>

    </tr>
    ";

    $no++;
}
?>