<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan_penjualan.xls");

include "config.php";
?>

<table border="1">
<tr>
<th>Tanggal</th><th>Produk</th><th>Pelanggan</th><th>Jumlah</th><th>Total Harga</th>
</tr>

<?php
$q=mysqli_query($conn,"SELECT penjualan.*, produk.nama_produk, pelanggan.nama_pelanggan 
FROM penjualan 
JOIN produk ON penjualan.id_produk=produk.id_produk
JOIN pelanggan ON penjualan.id_pelanggan=pelanggan.id_pelanggan");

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
