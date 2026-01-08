<?php
include 'koneksi.php';
session_start();

// Keamanan: Hanya admin yang bisa export
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit;
}

// Header untuk memberi tahu browser bahwa ini adalah file Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Penjualan_FootVibe.xls");

?>
<center>
    <h2>LAPORAN PENJUALAN FOOTVIBE</h2>
</center>

<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
            <th>Total Bayar</th>
            <th>Metode</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        $history = mysqli_query($conn, "SELECT transaksi.*, produk.nama, produk.harga FROM transaksi JOIN produk ON transaksi.id_produk = produk.id ORDER BY tanggal_transaksi DESC");
        while($h = mysqli_fetch_assoc($history)): 
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $h['tanggal_transaksi'] ?></td>
            <td><?= $h['nama'] ?></td>
            <td><?= $h['jumlah'] ?></td>
            <td><?= $h['harga'] ?></td>
            <td><?= $h['total_bayar'] ?></td>
            <td><?= $h['metode_pembayaran'] ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>