<?php
include '../koneksi.php';

$id_jual = $_POST['id_jual'];
$tgl_jual = $_POST['tgl_jual'];
$user_id = $_POST['user_id'];
$id_barang = $_POST['id_barang'];
$jumlah = $_POST['jumlah'];
$harga = $_POST['harga'];
$total = $_POST['total'];

// Ambil id_jual yang akan diupdate
// Hapus semua penjualan lama
mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_jual='$id_jual'");

// Insert penjualan baru tanpa memasukkan id_jual
for($i=0; $i<count($id_barang); $i++){
    // Cek stok
    $cek_stok = mysqli_query($koneksi, "SELECT stok FROM barang WHERE id_barang='{$id_barang[$i]}'");
    $stok = mysqli_fetch_assoc($cek_stok)['stok'];

    if($stok < $jumlah[$i]){
        die("Stok barang tidak cukup untuk item ke ".($i+1));
    }

    // Kurangi stok
    mysqli_query($koneksi, "UPDATE barang SET stok=stok-{$jumlah[$i]} WHERE id_barang='{$id_barang[$i]}'");

    // Hitung total per item
    $total_item = $harga[$i] * $jumlah[$i];

    // Insert penjualan baru, biarkan id_jual auto_increment
    mysqli_query($koneksi, "INSERT INTO penjualan (tgl_jual, id_barang, total_harga, user_id) 
        VALUES ('$tgl_jual','{$id_barang[$i]}','$total_item','$user_id')");
}

header("location:penjualan.php");
