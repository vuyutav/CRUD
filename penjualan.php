<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "config.php"; ?>

<div class="content-wrapper p-4">

<h2>Transaksi Penjualan</h2>
<a href="?add" class="btn btn-primary mb-3"><i class="fa fa-plus"></i> Transaksi Baru</a>

<?php 
if(isset($_POST['save'])){
    $produk=$_POST['produk'];
    $pelanggan=$_POST['pelanggan'];
    $jumlah=$_POST['jumlah'];

    $harga=mysqli_fetch_assoc(mysqli_query($conn,"SELECT harga FROM produk WHERE id_produk='$produk'"))['harga'];
    $total=$harga*$jumlah;

    mysqli_query($conn,"INSERT INTO penjualan VALUES(NULL,'$produk','$pelanggan',NOW(),'$jumlah','$total')");
    echo "<div class='alert alert-success'>Transaksi berhasil!</div>";
}

if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM penjualan WHERE id_penjualan='$_GET[delete]'");
    echo "<div class='alert alert-danger'>Transaksi dihapus.</div>";
}

if(isset($_GET['add'])){
?>

<form method="post">
<label>Produk</label>
<select name="produk" class="form-control">
<?php 
$q=mysqli_query($conn,"SELECT * FROM produk");
while($r=mysqli_fetch_assoc($q)){echo "<option value='$r[id_produk]'>$r[nama_produk]</option>";} ?>
</select><br>

<label>Pelanggan</label>
<select name="pelanggan" class="form-control">
<?php 
$q=mysqli_query($conn,"SELECT * FROM pelanggan");
while($r=mysqli_fetch_assoc($q)){echo "<option value='$r[id_pelanggan]'>$r[nama_pelanggan]</option>";} ?>
</select><br>

<label>Jumlah</label>
<input type="number" name="jumlah" class="form-control"><br>

<button name="save" class="btn btn-success">Simpan</button>
</form>

<?php } else { ?>

<table id="penjualanTable" class="table table-bordered">
<thead>
<tr class="bg-dark text-white">
<th>Produk</th>
<th>Pelanggan</th>
<th>Jumlah</th>
<th>Total Harga</th>
<th>Tanggal</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php
$q=mysqli_query($conn,"SELECT penjualan.*, produk.nama_produk, pelanggan.nama_pelanggan FROM penjualan 
JOIN produk ON penjualan.id_produk=produk.id_produk
JOIN pelanggan ON penjualan.id_pelanggan=pelanggan.id_pelanggan");
while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $r['nama_produk'] ?></td>
<td><?= $r['nama_pelanggan'] ?></td>
<td><?= $r['jumlah'] ?></td>
<td>Rp <?= number_format($r['total_harga']) ?></td>
<td><?= $r['tanggal'] ?></td>
<td><a href="?delete=<?= $r['id_penjualan'] ?>" class="btn btn-danger btn-sm delete-btn"><i class="fa fa-trash"></i></a></td>
</tr>
<?php } ?>
</tbody>
</table>


<?php } ?>

</div>

<?php include "footer.php"; ?>
