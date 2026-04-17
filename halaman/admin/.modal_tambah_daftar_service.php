<!-- Modal Tambah Daftar Service -->
<div class="modal fade" id="modalTambahDaftarService" tabindex="-1" role="dialog" aria-labelledby="modalTambahDaftarServiceLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTambahDaftarServiceLabel">Tambah Daftar Service</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label for="keterangan">Keterangan</label>
            <input type="text" class="form-control" id="keterangan" name="keterangan" required>
          </div>
          <div class="form-group">
            <label for="harga_jasa">Harga Jasa</label>
            <input type="number" class="form-control" id="harga_jasa" name="harga_jasa" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="reset" class="btn btn-danger">Reset</button>
          <input type="submit" class="btn btn-success" name="tambah_service" value="Simpan">
        </div>
      </form>
      <?php
      if(@$_POST['tambah_service']){
        $keterangan = $connection->conn->real_escape_string($_POST['keterangan']);
        $harga_jasa = $connection->conn->real_escape_string($_POST['harga_jasa']);
        $daftarService->tambah($keterangan, $harga_jasa);
        echo "<script>window.location='?halaman=daftar_service';</script>";
      }
      ?>
    </div>
  </div>
</div>
