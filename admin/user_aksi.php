<?php
include '../koneksi.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$nama     = $_POST['nama'] ?? '';
$status   = $_POST['status'] ?? 2; 

if ($username == '' || $password == '' || $nama == '' ) {
    echo "<script>alert('Semua field wajib diisi'); window.location.href='user_tambah.php'</script>";
    exit;
}

$pass_hash = password_hash($password, PASSWORD_DEFAULT);

mysqli_query($koneksi, "INSERT INTO user (username, password, user_nama, user_status)
VALUES ('$username','$pass_hash','$nama','$status')");

echo "<script>alert('Data Tersimpan'); window.location.href='user.php'</script>";
?>
