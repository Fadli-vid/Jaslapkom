<div id="edit" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Edit Pelanggan</b></h4>
      </div>
      <form id="form-edit-pelanggan">
        <div class="modal-body" id="modal-edit-pelanggan">
          <div class="form-group">
            <label class="control-label" for="nama">Nama</label>
            <input type="hidden" id="id_pelanggan" name="id_pelanggan">
            <input type="text" name="nama" class="form-control" id="nama" required>
          </div>
          <div class="form-group">
            <label class="control-label" for="alamat">Alamat</label>
            <input type="text" name="alamat" class="form-control" id="alamat" required>
          </div>
          <div class="form-group">
            <label class="control-label" for="no_hp">No HP</label>
            <input type="text" name="no_hp" class="form-control" id="no_hp" required>
          </div>
          <div class="form-group">
            <label class="control-label" for="password">Password</label>
            <input type="text" name="password" class="form-control" id="password" required>
          </div>
        </div>
        <div class="modal-footer">
          <input type="submit" class="btn btn-success" name="edit" value="Simpan">
        </div>
      </form>
      <script src="../../tampilan/bower_components/jquery/dist/jquery.min.js"></script>
      <script type="text/javascript">
        // Autofill modal saat tombol edit diklik
        $('#edit').on('show.bs.modal', function (event) {
          var button = $(event.relatedTarget);
          $('#modal-edit-pelanggan #id_pelanggan').val(button.data('id_pelanggan'));
          $('#modal-edit-pelanggan #nama').val(button.data('nama'));
          $('#modal-edit-pelanggan #alamat').val(button.data('alamat'));
          $('#modal-edit-pelanggan #no_hp').val(button.data('no_hp'));
          $('#modal-edit-pelanggan #password').val(button.data('password'));
        });

        // Submit form edit pelanggan via AJAX
        $(document).ready(function(){
          $("#form-edit-pelanggan").on("submit", function(e){
            e.preventDefault();
            $.ajax({
              url : '../../model/pelanggan_edit.php',
              type : 'POST',
              data : new FormData(this),
              contentType : false,
              cache : false,
              processData : false,
              success : function(msg) {
                window.location.reload();
              }
            });
          });
        });
      </script>
    </div>
  </div>
</div>