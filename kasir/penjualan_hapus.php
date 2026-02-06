<?php
include '../koneksi.php';

$id_jual = $_GET['id'];

// Ambil penjualan
$penjualan = mysqli_query($koneksi,"SELECT p.total_harga, b.harga_jual, p.id_barang
                                   FROM penjualan p
                                   JOIN barang b ON p.id_barang = b.id_barang
                                   WHERE p.id_jual='$id_jual'");

while($p = mysqli_fetch_assoc($penjualan)){
    // Hitung jumlah barang yang dijual
    $jumlah_jual = $p['total_harga'] / $p['harga_jual'];

    // Kembalikan stok
    mysqli_query($koneksi,"UPDATE barang SET stok = stok + $jumlah_jual WHERE id_barang='{$p['id_barang']}'");
}

// Hapus penjualan
mysqli_query($koneksi,"DELETE FROM penjualan WHERE id_jual='$id_jual'");

header("location:penjualan.php");
