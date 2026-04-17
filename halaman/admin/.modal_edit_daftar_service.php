<!-- Modal Edit Daftar Service -->
<div class="modal fade" id="modalEditDaftarService" tabindex="-1" role="dialog" aria-labelledby="modalEditDaftarServiceLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditDaftarServiceLabel">Edit Daftar Service</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="form_edit_service" action="" method="POST">
        <div class="modal-body" id="modal-edit-service">
          <input type="hidden" id="edit_id" name="id">
          <div class="form-group">
            <label for="edit_keterangan">Keterangan</label>
            <input type="text" class="form-control" id="edit_keterangan" name="keterangan" required>
          </div>
          <div class="form-group">
            <label for="edit_harga_jasa">Harga Jasa</label>
            <input type="number" class="form-control" id="edit_harga_jasa" name="harga_jasa" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <input type="submit" class="btn btn-success" name="edit_service" value="Simpan Perubahan">
        </div>
      </form>
      <script src="../../tampilan/bower_components/jquery/dist/jquery.min.js"></script>
      <script type="text/javascript">
        $(document).on('click', '#edit_daftar_service', function() {
          var id = $(this).data('id');
          var keterangan = $(this).data('keterangan');
          var harga_jasa = $(this).data('harga_jasa');
          $("#modal-edit-service #edit_id").val(id);
          $("#modal-edit-service #edit_keterangan").val(keterangan);
          $("#modal-edit-service #edit_harga_jasa").val(harga_jasa);
        });
        $(document).ready(function(e){
          $("#form_edit_service").on("submit", function(e){
            e.preventDefault();
            $.ajax({
              url : '../../model/daftar_service_edit.php',
              type : 'POST',
              data : new FormData(this),
              contentType : false,
              cache : false,
              processData : false,
              success : function(msg) {
                window.location='?halaman=daftar_service';
              }
            });
          });
        });
      </script>
    </div>
  </div>
</div>
