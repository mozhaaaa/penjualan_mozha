<!DOCTYPE html>
<html>
<head>
	<title>Invoice Penjualan</title>
	<link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
	<script type="text/javascript" src="../assets/js/jquery.js"></script>
	<script type="text/javascript" src="../assets/js/bootstrap.js"></script>
</head>
<body>
<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}

include '../koneksi.php';

$id_jual = $_GET['id'];

// Ambil data penjualan + barang + user
$penjualan = mysqli_query($koneksi, "
    SELECT p.*, b.nama_barang, b.harga_jual, u.username
    FROM penjualan p
    JOIN barang b ON p.id_barang = b.id_barang
    JOIN user u ON p.user_id = u.user_id
    WHERE p.id_jual='$id_jual'
");
?>

<div class="container">
    <div class="col-md-10 col-md-offset-1">
        <center><h2>Penjualan</h2></center>
        <a href="penjualan_invoice_cetak.php?id=<?php echo $id_jual; ?>" target="_blank" class="btn btn-primary pull-right">
            <i class="glyphicon glyphicon-print"></i> Cetak
        </a>
        <br><br>

        <table class="table">
            <?php
            $total_grand = 0;
            $row = mysqli_fetch_assoc($penjualan);
            ?>
            <tr>
                <th width="20%">No. Invoice</th>
                <th>:</th>
                <th>INV-<?php echo $row['id_jual']; ?></th>
            </tr>
            <tr>
                <th width="20%">Tanggal Jual</th>
                <th>:</th>
                <th><?php echo $row['tgl_jual']; ?></th>
            </tr>
            <tr>
                <th>Kasir</th>
                <th>:</th>
                <th><?php echo $row['username']; ?></th>
            </tr>
        </table>

        <h4 class="text-center">Detail Barang</h4>
        <table class="table table-bordered table-striped">
            <tr>
                <th>Nama Barang</th>
                <th>Harga (Rp)</th>
                <th>Jumlah</th>
                <th>Total (Rp)</th>
            </tr>
            <?php
            // reset pointer
            mysqli_data_seek($penjualan, 0);
            while ($p = mysqli_fetch_assoc($penjualan)) {
                $jumlah = $p['total_harga'] / $p['harga_jual']; // hitung jumlah
                $total_grand += $p['total_harga'];
            ?>
            <tr>
                <td><?php echo $p['nama_barang']; ?></td>
                <td><?php echo "Rp ".number_format($p['harga_jual']); ?></td>
                <td><?php echo $jumlah; ?></td>
                <td><?php echo "Rp ".number_format($p['total_harga']); ?></td>
            </tr>
            <?php } ?>
            <tr>
                <th colspan="3" class="text-right">Grand Total</th>
                <th><?php echo "Rp ".number_format($total_grand); ?></th>
            </tr>
        </table>

        <p><center><i>"Terima Kasih Atas Kepercayaan Anda"</i></center></p>
    </div>
</div>
</body>
</html>
