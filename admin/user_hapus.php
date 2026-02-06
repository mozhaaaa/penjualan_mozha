<?php
include '../koneksi.php';

$id = $_GET['id'];

// Cek apakah user punya transaksi
$cek = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM penjualan WHERE user_id='$id'");
$row = mysqli_fetch_assoc($cek);

if($row['total'] > 0){
    // Jika user punya transaksi, tampilkan peringatan
    echo "<script>
            alert('User ini tidak bisa dihapus karena memiliki transaksi.');
            window.location.href='user.php';
          </script>";
    exit;
}

// Jika user tidak punya transaksi, hapus user
mysqli_query($koneksi, "DELETE FROM user WHERE user_id='$id'");

echo "<script>
        alert('User berhasil dihapus');
        window.location.href='user.php';
      </script>";
?>
