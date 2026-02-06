<?php
include '../koneksi.php';

$dari   = isset($_GET['dari']) ? $_GET['dari'] : '';
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : '';

$where = "";
if ($dari != '' && $sampai != '') {
    // Filter berdasarkan rentang tanggal
    $where = "WHERE DATE(penjualan.tgl_jual) BETWEEN '$dari' AND '$sampai'";
} else {
    // Tampilkan semua data jika tidak ada filter tanggal
    $where = "";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <style>
        /* Tambahan style agar tabel cetak rapi */
        @media print {
            body {
                margin: 20px;
                font-size: 12px;
            }
            table {
                border-collapse: collapse !important;
                width: 100%;
            }
            th, td {
                border: 1px solid #000 !important;
                padding: 8px !important;
                text-align: left;
            }
            th {
                background-color: #eee;
            }
        }
    </style>
</head>

<body onload="window.print()">

<div class="container">

    <div class="text-center">
        <h3><b>LAPORAN PENJUALAN</b></h3>
        <p>
            Periode : 
            <?php
            if ($dari != '' && $sampai != '') {
                echo "<b>$dari</b> s/d <b>$sampai</b>";
            } else {
                echo "<b>Semua Data</b>";
            }
            ?>
        </p>
        <hr>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Petugas</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        $total = 0;

        $query = "
            SELECT 
                penjualan.id_jual,
                penjualan.tgl_jual,
                penjualan.total_harga,
                user.user_nama
            FROM penjualan
            JOIN user ON penjualan.user_id = user.user_id
            $where
            ORDER BY penjualan.tgl_jual ASC
        ";

        $data = mysqli_query($koneksi, $query);

        while($d = mysqli_fetch_assoc($data)) {
            $total += $d['total_harga'];
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($d['id_jual']); ?></td>
            <td><?= htmlspecialchars($d['tgl_jual']); ?></td>
            <td><?= htmlspecialchars($d['user_nama']); ?></td>
            <td>Rp. <?= number_format($d['total_harga']); ?></td>
        </tr>
        <?php } ?>

        <tr>
            <th colspan="4" class="text-right">Total Penjualan</th>
            <th>Rp. <?= number_format($total); ?></th>
        </tr>
        </tbody>
    </table>

    <br><br>

    <div class="text-right">
        <p>
            <?= date('d-m-Y'); ?><br>
            Mengetahui,
        </p>
        <br><br>
        <p>______________________</p>
    </div>

</div>

</body>
</html>
