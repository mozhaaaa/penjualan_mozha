<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data User</h4>
        </div>
        <div class="panel-body">
            <a href="user_tambah.php" class="btn btn-sm btn-info pull-right">Tambah</a>
            <br><br>
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">NO</th>
                    <th>Username</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th width="25%">OPSI</th>
                </tr>
                <?php
                $data = mysqli_query($koneksi, "SELECT * FROM user");
                $no = 1;
                while ($d = mysqli_fetch_array($data)) {
                    // Tentukan teks status
                    $status_text = ($d['user_status'] == 1) ? "Admin" : "Kasir";
                ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($d['username']); ?></td>
                        <td><?php echo htmlspecialchars($d['user_nama']); ?></td>
                        <td><?php echo $status_text; ?></td>
                        <td>
                            <a href="user_edit.php?id=<?php echo $d['user_id']; ?>" class="btn btn-sm btn-info">Edit</a>
                            <a href="user_hapus.php?id=<?php echo $d['user_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus user ini?');">Hapus</a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </table>
        </div>
    </div>
</div>
