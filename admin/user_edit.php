<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'] ?? 0;

$data = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id='$id'");
$d = mysqli_fetch_array($data);
?>

<div class="container">
    <br><br><br>
    <div class="col-md-5 col-md-offset-3">
        <div class="panel">
            <div class="panel-heading">
                <h4>Edit User</h4>
            </div>
            <div class="panel-body">
                <form method="post" action="user_update.php">
                    <input type="hidden" name="id" value="<?= $d['user_id']; ?>">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= $d['username']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Password (kosongkan jika tidak ingin diubah)</label>
                        <input type="password" name="password" class="form-control" placeholder="Password baru">
                    </div>

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= $d['user_nama']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="1" <?= $d['user_status']==1 ? "selected" : ""; ?>>Admin</option>
                            <option value="2" <?= $d['user_status']==2 ? "selected" : ""; ?>>Kasir</option>
                        </select>
                    </div>

                    <br>
                    <input type="submit" class="btn btn-primary" value="Simpan">
                    <a href="user.php" class="btn btn-default">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
