<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<?php include "config.php"; ?>

<div class="content-wrapper p-4">

<h2 class="mb-4"><i class="fa fa-chart-line"></i> Dashboard</h2>

<div class="row">

    <div class="col-md-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>
                    <?php 
                    $p=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM produk"))['total'];
                    echo $p;
                    ?>
                </h3>
                <p>Total Produk</p>
            </div>
            <div class="icon"><i class="fa fa-box"></i></div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>
                    <?php 
                    $pg=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM pelanggan"))['total'];
                    echo $pg;
                    ?>
                </h3>
                <p>Total Pelanggan</p>
            </div>
            <div class="icon"><i class="fa fa-users"></i></div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>
                    <?php 
                    $t=mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_harga) as total FROM penjualan"))['total'];
                    echo "Rp " . number_format($t);
                    ?>
                </h3>
                <p>Total Pendapatan</p>
            </div>
            <div class="icon"><i class="fa fa-coins"></i></div>
        </div>
    </div>

</div>


<!-- Chart -->
<div class="card">
    <div class="card-header">
        <h5><i class="fa fa-chart-pie"></i> Grafik Penjualan</h5>
    </div>
    <div class="card-body">
        <canvas id="penjualanChart"></canvas>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
<?php
$data=mysqli_query($conn,"SELECT tanggal, total_harga FROM penjualan ORDER BY tanggal ASC");
$label=[]; $jumlah=[];
while($r=mysqli_fetch_assoc($data)){
    $label[]=$r['tanggal'];
    $jumlah[]=$r['total_harga'];
}
?>

new Chart(document.getElementById('penjualanChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($label) ?>,
        datasets: [{
            label: 'Penjualan (Rp)',
            data: <?= json_encode($jumlah) ?>,
            borderColor: "red",
            borderWidth: 2
        }]
    }
});
</script>

<?php include "footer.php"; ?>
