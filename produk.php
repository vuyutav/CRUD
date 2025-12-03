<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "config.php"; ?>

<div class="content-wrapper p-4">

<h2>Data Produk</h2>
<a href="?add" class="btn btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Produk</a>

<?php 
// CREATE
if(isset($_POST['save'])){
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    mysqli_query($conn, "INSERT INTO produk VALUES(NULL, '$nama', '$harga', '$stok')");
    echo "<div class='alert alert-success'>Produk berhasil ditambahkan!</div>";
}

// UPDATE
if(isset($_POST['update'])){
    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];
    mysqli_query($conn, "UPDATE produk SET nama_produk='$nama', harga='$harga', stok='$stok' WHERE id_produk='$id'");
    echo "<div class='alert alert-warning'>Produk berhasil diperbarui!</div>";
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id'");
    echo "<div class='alert alert-danger'>Produk berhasil dihapus!</div>";
}

// FORM TAMBAH / EDIT
if(isset($_GET['add']) || isset($_GET['edit'])){
    
    $row = ['nama_produk'=>'','harga'=>'','stok'=>''];
    $btn = "save";

    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        $result = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'");
        $row = mysqli_fetch_assoc($result);
        $btn = "update";
    }
    ?>
    <form method="post">
        <input type="hidden" name="id" value="<?= $_GET['edit'] ?? '' ?>">
        <label>Nama Produk</label>
        <input type="text" name="nama" class="form-control" value="<?= $row['nama_produk'] ?>"><br>
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="<?= $row['harga'] ?>"><br>
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" value="<?= $row['stok'] ?>"><br>
        <button name="<?= $btn ?>" class="btn btn-success">Simpan</button>
    </form>
<?php
} else {
?>

<table id="produkTable" class="table table-bordered">
<thead>
<tr class="bg-dark text-white">
    <th>Nama Produk</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php 
$q = mysqli_query($conn, "SELECT * FROM produk");
while($r = mysqli_fetch_assoc($q)){ ?>
<tr>
    <td><?= $r['nama_produk'] ?></td>
    <td>Rp <?= number_format($r['harga']) ?></td>
    <td><?= $r['stok'] ?></td>
    <td>
        <a href="?edit=<?= $r['id_produk'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
        <a href="?delete=<?= $r['id_produk'] ?>" class="btn btn-danger btn-sm delete-btn"><i class="fa fa-trash"></i></a>
    </td>
</tr>
<?php } ?>
</tbody>
</table>


<?php } ?>

</div>

<?php include "footer.php"; ?>
