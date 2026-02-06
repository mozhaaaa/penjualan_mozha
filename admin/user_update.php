<?php
include '../koneksi.php';

$id       = $_POST['id'] ?? 0;
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$nama     = $_POST['nama'] ?? '';
$status   = $_POST['status'] ?? 2;

if ($username == '' || $nama == '' ) {
    echo "<script>alert('Field wajib diisi'); window.location.href='user_edit.php?id=$id'</script>";
    exit;
}

// Jika ada password baru
if ($password != '') {
    $pass_hash = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($koneksi, "UPDATE user SET 
        username='$username',
        password='$pass_hash',
        user_nama='$nama'
        WHERE user_id='$id'");
} else { // jika password tidak diganti
    mysqli_query($koneksi, "UPDATE user SET 
        username='$username',
        user_nama='$nama',
        user_status='$status'
        WHERE user_id='$id'");
}

echo "<script>alert('Data Berhasil Diupdate'); window.location.href='user.php'</script>";
?>
