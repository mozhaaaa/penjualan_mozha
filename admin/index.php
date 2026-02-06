<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="alert alert-info text-center">
        <h4 style="margin-bottom:0px;"><b>Selamat Datang!</b> di Sistem Informasi Penjualan</h4>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h4>Dashboard</h4>
        </div>

        <div class="panel-body">
            <div class="row">

                <!-- Jumlah User -->
                <div class="col-md-3">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-user"></i>
                                <span class="pull-right">
                                    <?php
                                    $user = mysqli_query($koneksi,"SELECT * FROM user");
                                    echo mysqli_num_rows($user);
                                    ?>
                                </span>
                            </h1>
                            Jumlah User
                        </div>
                    </div>
                </div>

                <!-- Jumlah Barang -->
                <div class="col-md-3">
                    <div class="panel panel-warning">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-th-large"></i>
                                <span class="pull-right">
                                    <?php
                                    $barang = mysqli_query($koneksi,"SELECT * FROM barang");
                                    echo mysqli_num_rows($barang);
                                    ?>
                                </span>
                            </h1>
                            Jumlah Barang
                        </div>
                    </div>
                </div>

                <!-- Jumlah Penjualan -->
                <div class="col-md-3">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-shopping-cart"></i>
                                <span class="pull-right">
                                    <?php
                                    $penjualan = mysqli_query($koneksi,"SELECT * FROM penjualan");
                                    echo mysqli_num_rows($penjualan);
                                    ?>
                                </span>
                            </h1>
                            Jumlah Penjualan
                        </div>
                    </div>
                </div>

                <!-- Total Penjualan -->
                <div class="col-md-3">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-stats"></i>
                                <span class="pull-right">
                                    <?php
                                    $total_penjualan = mysqli_query($koneksi,"SELECT SUM(total_harga) AS total FROM penjualan");
                                    $total = mysqli_fetch_assoc($total_penjualan);
                                    echo "Rp. " . number_format($total['total']);
                                    ?>
                                </span>
                            </h1>
                            Total Pendapatan
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Riwayat Penjualan -->
    <div class="panel">
        <div class="panel-heading">
            <h4>Riwayat Penjualan Terakhir</h4>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>Id Jual</th>
                    <th>Tanggal</th>
                    <th>User</th>
                    <th>Barang</th>
                    <th>Total</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "
                    SELECT 
                        penjualan.id_jual, 
                        penjualan.tgl_jual, 
                        penjualan.total_harga,
                        user.user_nama,
                        barang.nama_barang
                    FROM penjualan
                    JOIN user ON penjualan.user_id = user.user_id
                    JOIN barang ON penjualan.id_barang = barang.id_barang
                    ORDER BY penjualan.id_jual DESC
                    LIMIT 10
                ");

                while ($d = mysqli_fetch_assoc($data)) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $d['id_jual']; ?></td>
                        <td><?= $d['tgl_jual']; ?></td>
                        <td><?= $d['user_nama']; ?></td>
                        <td><?= $d['nama_barang']; ?></td>
                        <td>Rp. <?= number_format($d['total_harga']); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>
