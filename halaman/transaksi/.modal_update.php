<div id="update" class="modal fade" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times</button>
                      <h4 class="modal-title"><b>Update Transaksi</b></h4>
                  </div>
                  <form id="form_update">
                    <div class="modal-body" id="modal-update">
                      <div class="form-group">
                        <label class="control-label" for="status">Status</label>
                        <input type="hidden" id="invoice" name="invoice">
                        <select name="status" class="form-control" id="status" required>
                          <option value="Menunggu">Menunggu</option>
                          <option value="Pemeriksaan Awal">Pemeriksaan Awal</option>
                          <option value="Proses Pengerjaan">Proses Pengerjaan</option>
                          <option value="Dikirim">Dikirim</option>
                          <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                          <option value="Selesai">Selesai</option>
                        </select>
                      </div>
                      <div class="form-group">
                        <label class="control-label" for="biaya">Biaya</label>
                         <input type="text" name="biaya" class="form-control" id="biaya" required>
                      </div>
                      <div class="form-group">
                        <label class="control-label" for="biaya_tambah">Biaya Tambahan</label>
                        <input type="text" name="biaya_tambah" class="form-control" id="biaya_tambah" value="0" required>
                        <div id="total_biaya_info" style="margin-top:5px;font-weight:bold;"></div>
                      </div>
                      <div class="form-group">
                        <label class="control-label" for="keterangan">Keterangan</label>
                        <textarea name="keterangan" class="form-control" id="keterangan" required></textarea>
                      </div>
                      <div class="form-group">
                        <label class="control-label" for="estimasi">Estimasi Pengerjaan</label>
                        <select name="estimasi" class="form-control" id="estimasi" required>
                          <option value="">-- Pilih Estimasi --</option>
                          <option value="1 Hari">1 Hari</option>
                          <option value="2 Hari">2 Hari</option>
                          <option value="3 Hari">3 Hari</option>
                          <option value="4 Hari">4 Hari</option>
                          <option value="5 Hari">5 Hari</option>
                          <option value="6 Hari">6 Hari</option>
                          <option value="7 Hari">7 Hari</option>
                        </select>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <input type="submit" class="btn btn-success" name="update" value="update">
                    </div>

                  </form>
                    <script type="text/javascript">
                      $(document).on("click", "#update_transaksi", function() {
                          var invoice = $(this).data('invoice');
                          var status = $(this).data('status');
                          var biaya = $(this).data('biaya');
                          var biaya_tambah = $(this).data('biaya_tambah') || 0;
                          var keterangan = $(this).data('keterangan');
                          var estimasi = $(this).data('estimasi');
                          $("#modal-update #invoice").val(invoice);
                          $("#modal-update #status").val(status);
                          $("#modal-update #biaya").val(biaya);
                          $("#modal-update #biaya_tambah").val(biaya_tambah);
                          $("#modal-update #keterangan").val(keterangan);
                          $("#modal-update #estimasi").val(estimasi);
                          updateTotalBiaya();
                      })

                      function updateTotalBiaya() {
                        var biaya = parseInt($("#modal-update #biaya").val().replace(/[^0-9]/g,'')) || 0;
                        var biaya_tambah = parseInt($("#modal-update #biaya_tambah").val().replace(/[^0-9]/g,'')) || 0;
                        var total = biaya + biaya_tambah;
                        if (biaya_tambah > 0) {
                          $("#total_biaya_info").html("Total Biaya: Rp. " + total.toLocaleString('id-ID'));
                        } else {
                          $("#total_biaya_info").html("");
                        }
                      }

                      $(document).on("input", "#modal-update #biaya, #modal-update #biaya_tambah", function() {
                        updateTotalBiaya();
                      });

                      $(document).ready(function(e){
                        updateTotalBiaya();
                        $("#form_update").on("submit", (function(e){
                            e.preventDefault();
                            $.ajax({
                              url : '../../model/transaksi_update.php',
                              type : 'POST',
                              data : new FormData(this),
                              contentType : false,
                              cache : false,
                              processData : false,
                              success : function(msg) {
                                $('.table').html(msg);
                              }
                            });

                        }));
                      })
                    </script>
                </div>
              </div>
              

</div>