<?php
include '../koneksi.php';
include 'header.php';

// Ambil semua barang untuk select option
$barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");

// Ambil user (kasir)
$users = mysqli_query($koneksi, "SELECT * FROM user ORDER BY username ASC");
?>

<div class="container">
  <div class="panel">
    <div class="panel-heading">
      <h4>Tambah Penjualan</h4>
    </div>
    <div class="panel-body">
      <form action="penjualan_aksi.php" method="POST">
        <div class="form-group">
          <label>Tanggal Jual</label>
          <input type="date" name="tgl_jual" class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>

        <div class="form-group">
          <label>Kasir</label>
          <select name="user_id" class="form-control" required>
            <option value="">-- Pilih Kasir --</option>
            <?php while($u = mysqli_fetch_assoc($users)) { ?>
              <option value="<?= $u['user_id'] ?>"><?= htmlspecialchars($u['username']); ?></option>
            <?php } ?>
          </select>
        </div>

        <hr>
        <h4>Detail Barang</h4>
        <table class="table table-bordered" id="detail_barang">
          <tr>
            <th>Barang</th>
            <th>Harga (Rp)</th>
            <th>Jumlah</th>
            <th>Total (Rp)</th>
            <th><button type="button" class="btn btn-sm btn-success" id="tambah_barang">+</button></th>
          </tr>
          <tr class="baris_barang">
            <td>
              <select name="id_barang[]" class="form-control barang" required>
                <option value="">-- Pilih Barang --</option>
                <?php 
                  mysqli_data_seek($barang, 0); // reset pointer
                  while($b = mysqli_fetch_assoc($barang)) { ?>
                  <option value="<?= $b['id_barang']; ?>" data-harga="<?= $b['harga_jual']; ?>"><?= htmlspecialchars($b['nama_barang']); ?></option>
                <?php } ?>
              </select>
            </td>
            <td><input type="text" name="harga[]" class="form-control harga" readonly></td>
            <td><input type="number" name="jumlah[]" class="form-control jumlah" min="1" value="1" required></td>
            <td><input type="text" name="total[]" class="form-control total" readonly></td>
            <td><button type="button" class="btn btn-sm btn-danger hapus">x</button></td>
          </tr>
        </table>

        <div class="form-group">
          <label>Grand Total</label>
          <input type="text" name="grand_total" id="grand_total" class="form-control" readonly>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Penjualan</button>
        <a href="penjualan.php" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>

<script src="../assets/js/jquery.js"></script>
<script>
$(document).ready(function(){
    // Tambah baris barang
    $('#tambah_barang').click(function(){
        var newRow = $('.baris_barang:first').clone();
        newRow.find('input').val('');
        newRow.find('select').val('');
        $('#detail_barang').append(newRow);
    });

    // Hapus baris
    $(document).on('click', '.hapus', function(){
        if($('#detail_barang .baris_barang').length > 1){
            $(this).closest('tr').remove();
            hitungGrandTotal();
        }
    });

    // Update harga dan total per barang
    $(document).on('change', '.barang', function(){
        var harga = $(this).find(':selected').data('harga');
        $(this).closest('tr').find('.harga').val(harga);
        var jumlah = $(this).closest('tr').find('.jumlah').val();
        $(this).closest('tr').find('.total').val(harga*jumlah);
        hitungGrandTotal();
    });

    $(document).on('input', '.jumlah', function(){
        var jumlah = $(this).val();
        var harga = $(this).closest('tr').find('.harga').val();
        $(this).closest('tr').find('.total').val(jumlah*harga);
        hitungGrandTotal();
    });

    function hitungGrandTotal(){
        var grand = 0;
        $('.total').each(function(){
            grand += parseFloat($(this).val()) || 0;
        });
        $('#grand_total').val(grand);
    }
});
</script>
