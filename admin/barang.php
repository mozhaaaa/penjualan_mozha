<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Barang</h4>
        </div>
        <div class="panel-body">
            <a href="barang_tambah.php" class="btn btn-sm btn-info pull-right">Tambah</a>
            <br><br>
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">NO</th>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th width="25%">OPSI</th>
                </tr>
                <?php
                $data = mysqli_query($koneksi, "SELECT * FROM barang");
                $no = 1;
                while ($d = mysqli_fetch_array($data)) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($d['id_barang']); ?></td>
                        <td><?= htmlspecialchars($d['nama_barang']); ?></td>
                        <td>Rp. <?= number_format($d['harga_beli']); ?></td>
                        <td>Rp. <?= number_format($d['harga_jual']); ?></td>
                        <td><?= $d['stok']; ?></td>
                        <td>
                            <a href="barang_edit.php?id=<?= $d['id_barang']; ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="barang_hapus.php?id=<?= $d['id_barang']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus barang ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
