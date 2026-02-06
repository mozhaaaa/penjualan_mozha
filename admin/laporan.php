<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="text-center">
        <h3><i class="glyphicon glyphicon-stats"></i> LAPORAN PENJUALAN</h3>
        <hr>
    </div>

    <!-- Panel Filter -->
    <div class="panel">
        <div class="panel-heading">
            <h4>Filter Laporan</h4>
        </div>
        <div class="panel-body">
            <form method="get" class="row g-3">
                <div class="col-md-3">
                    <label>Dari Tanggal</label>
                    <input type="date" name="tgl_dari" class="form-control" value="<?= isset($_GET['tgl_dari']) ? $_GET['tgl_dari'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="tgl_sampai" class="form-control" value="<?= isset($_GET['tgl_sampai']) ? $_GET['tgl_sampai'] : '' ?>">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="glyphicon glyphicon-search"></i> Tampilkan
                    </button>
                    <a href="laporan.php?all=true" class="btn btn-success">
                        <i class="glyphicon glyphicon-list-alt"></i> Tampilkan Semua
                    </a>
                </div>
            </form>
        </div>
    </div>

    <?php
    $no = 1;
    $total_hasil = 0;

    // Logika query
    if(isset($_GET['all']) && $_GET['all'] == 'true'){
        // Tampilkan semua data
        $query = mysqli_query($koneksi, "
            SELECT penjualan.id_jual, penjualan.tgl_jual, penjualan.total_harga, user.user_nama
            FROM penjualan
            JOIN user ON penjualan.user_id = user.user_id
            ORDER BY penjualan.tgl_jual ASC
        ");
        $periode = "Semua Data";
    } elseif(isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai'])){
        $dari = $_GET['tgl_dari'];
        $sampai = $_GET['tgl_sampai'];
        $query = mysqli_query($koneksi, "
            SELECT penjualan.id_jual, penjualan.tgl_jual, penjualan.total_harga, user.user_nama
            FROM penjualan
            JOIN user ON penjualan.user_id = user.user_id
            WHERE DATE(penjualan.tgl_jual) BETWEEN '$dari' AND '$sampai'
            ORDER BY penjualan.tgl_jual ASC
        ");
        $periode = "Dari <b>$dari</b> sampai <b>$sampai</b>";
    } else {
        $query = false;
        $periode = "Belum ada filter tanggal";
    }

    if($query):
    ?>

    <!-- Panel Data Laporan -->
    <div class="panel mt-4">
        <div class="panel-heading">
            <h4>Laporan Penjualan <br>
                <small><?= $periode ?></small>
            </h4>
        </div>
        <div class="panel-body">

            <a target="_blank"
               href="cetak_laporan.php<?= (isset($_GET['all']) && $_GET['all']=='true') ? '' : "?dari=$dari&sampai=$sampai" ?>"
               class="btn btn-primary mb-3">
                <i class="glyphicon glyphicon-print"></i> Cetak
            </a>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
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
                        <?php while($d = mysqli_fetch_assoc($query)): 
                            $total_hasil += $d['total_harga'];
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['id_jual'] ?></td>
                            <td><?= $d['tgl_jual'] ?></td>
                            <td><?= $d['user_nama'] ?></td>
                            <td>Rp <?= number_format($d['total_harga']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total Hasil Penjualan</th>
                            <th>Rp <?= number_format($total_hasil); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>

    <?php endif; ?>

</div>
