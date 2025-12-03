<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "config.php"; ?>

<div class="content-wrapper p-4">

<h2>Data Pelanggan</h2>
<a href="?add" class="btn btn-primary mb-3"><i class="fa fa-plus"></i> Tambah Pelanggan</a>

<?php 
// CRUD
if(isset($_POST['save'])){
    mysqli_query($conn, "INSERT INTO pelanggan VALUES(NULL,'$_POST[nama]','$_POST[no_hp]')");
    echo "<div class='alert alert-success'>Pelanggan ditambahkan!</div>";
}
if(isset($_POST['update'])){
    mysqli_query($conn, "UPDATE pelanggan SET nama_pelanggan='$_POST[nama]', no_hp='$_POST[no_hp]' WHERE id_pelanggan='$_POST[id]'");
    echo "<div class='alert alert-warning'>Pelanggan diperbarui.</div>";
}
if(isset($_GET['delete'])){
    mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan='$_GET[delete]'");
    echo "<div class='alert alert-danger'>Pelanggan dihapus!</div>";
}

if(isset($_GET['add']) || isset($_GET['edit'])){
    $row=['nama_pelanggan'=>'','no_hp'=>''];
    $btn="save";
    if(isset($_GET['edit'])){
        $d=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pelanggan WHERE id_pelanggan='$_GET[edit]'"));
        $row=$d;
        $btn="update";
    }
?>

<form method="post">
<input type="hidden" name="id" value="<?= $_GET['edit'] ?? '' ?>">
<label>Nama</label>
<input class="form-control" name="nama" value="<?= $row['nama_pelanggan'] ?>"><br>
<label>No HP</label>
<input class="form-control" name="no_hp" value="<?= $row['no_hp'] ?>"><br>
<button name="<?= $btn ?>" class="btn btn-success">Simpan</button>
</form>

<?php } else { ?>

<table id="pelangganTable" class="table table-bordered">
<thead>
<tr class="bg-dark text-white">
    <th>Nama Pelanggan</th>
    <th>No HP</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php 
$q=mysqli_query($conn,"SELECT * FROM pelanggan");
while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $r['nama_pelanggan'] ?></td>
<td><?= $r['no_hp'] ?></td>
<td>
<a href="?edit=<?= $r['id_pelanggan'] ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
<a href="?delete=<?= $r['id_pelanggan'] ?>" class="btn btn-danger btn-sm delete-btn"><i class="fa fa-trash"></i></a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
<?php } ?>
</div>

<?php include "footer.php"; ?>
