<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "config.php"; ?>

<div class="content-wrapper p-4">

<h2>Laporan Penjualan</h2>

<form method="GET" class="mb-3">
    <label>Dari:</label>
    <input type="date" name="d1" required>
    <label>hingga:</label>
    <input type="date" name="d2" required>
    <button class="btn btn-primary">Filter</button>
</form>

<table class="table table-bordered">
<tr class="bg-dark text-white">
<th>Tanggal</th><th>Produk</th><th>Pelanggan</th><th>Jumlah</th><th>Total Harga</th>
</tr>

<?php
if(isset($_GET['d1'])){
$d1=$_GET['d1']; $d2=$_GET['d2'];
$q=mysqli_query($conn,"SELECT penjualan.*, produk.nama_produk, pelanggan.nama_pelanggan 
FROM penjualan 
JOIN produk ON penjualan.id_produk=produk.id_produk
JOIN pelanggan ON penjualan.id_pelanggan=pelanggan.id_pelanggan
WHERE tanggal BETWEEN '$d1' AND '$d2'");
} else {
$q=mysqli_query($conn,"SELECT penjualan.*, produk.nama_produk, pelanggan.nama_pelanggan 
FROM penjualan 
JOIN produk ON penjualan.id_produk=produk.id_produk
JOIN pelanggan ON penjualan.id_pelanggan=pelanggan.id_pelanggan");
}

while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $r['tanggal'] ?></td>
<td><?= $r['nama_produk'] ?></td>
<td><?= $r['nama_pelanggan'] ?></td>
<td><?= $r['jumlah'] ?></td>
<td>Rp <?= number_format($r['total_harga']) ?></td>
</tr>
<?php } ?>

</table>

<a href="export.php" class="btn btn-success"><i class="fa fa-file-excel"></i> Export ke Excel</a>

</div>

<?php include "footer.php"; ?>
