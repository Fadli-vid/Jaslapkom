<?php include_once "../../model/m_daftar_service.php"; ?>
<?php include_once "../../model/m_daftar.php"; ?>
<div id="tambah" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><b>Tambah Transksi</b></h4>
      </div>
      <form action="" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label class="control-label" for="nama_barang">Nama Barang</label>
            <select name="nama_barang" class="form-control" id="nama_barang" required>
              <option value="Laptop">Laptop</option>
              <option value="PC">PC</option>
            </select>
          </div>
          <div class="form-group">
            <label class="control-label" for="pilih_pelanggan">Pilih Pelanggan</label>
            <select class="form-control select2" name="pilih_pelanggan" style="width: 100%;">
              <?php  
                $tampil= $pelanggan->tampil();
                while($data = $tampil->fetch_object()){
                  echo '<option value="'.$data->id_pelanggan.'">'.$data->id_pelanggan.' | '.$data->nama.'</option>';
                }
              ?>
            </select>
          </div>
          <div class="form-group">
            <label class="control-label" for="keluhan">Keluhan</label>
            <input type="text" name="keluhan" class="form-control" id="keluhan" required>
          </div>
          <div class="form-group">
            <label class="control-label" for="kelengkapan">Kelengkapan</label>
            <input type="text" name="kelengkapan" class="form-control" id="kelengkapan" required>
          </div>
          <div class="form-group">
            <label class="control-label" for="keterangan">Keterangan</label>
            <input type="text" name="keterangan" class="form-control" id="keterangan" required>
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
          <div class="form-group">
            <label class="control-label" for="jenis_layanan">Jenis Layanan</label>
            <select class="form-control" name="jenis_layanan" id="jenis_layanan" required>
              <option value="">-- Pilih Jenis Layanan --</option>
              <?php  
                $daftarService = new DaftarService($connection);
                $tampil= $daftarService->tampil();
                while($data = $tampil->fetch_object()){
                  echo '<option value="'.$data->id.'">'.$data->keterangan.' (Rp. '.number_format($data->harga_jasa,0,",",".").')</option>';
                }
              ?>
            </select>
          </div>
          <div class="form-group">
            <label class="control-label" for="pilih_sparepart">Pilih Sparepart</label>
            <select class="form-control" name="pilih_sparepart" id="pilih_sparepart">
              <option value="">-- Pilih Sparepart --</option>
              <?php  
                $daftar = new Daftar($connection);
                $tampil_sparepart = $daftar->tampil();
                while($data = $tampil_sparepart->fetch_object()){
                  echo '<option value="'.$data->id.'">'.$data->nama.' (Rp. '.number_format($data->harga,0,",",".").')</option>';
                }
              ?>
            </select>
          </div>
          <div class="form-group">
            <label class="control-label" for="biaya_tambahan">Biaya Tambahan</label>
            <input type="number" name="biaya_tambahan" class="form-control" id="biaya_tambahan" value="0" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="reset" class="btn btn-danger">Reset</button>
          <input type="submit" class="btn btn-success" name="tambah" value="Simpan">
        </div>
      </form>
      <?php   
      if(@$_POST['tambah']){
        $tanggal = date("Ymd");
        $q = $connection->conn->query("SELECT COUNT(*) as total FROM transaksi WHERE LEFT(invoice, 12) = 'INV-".$tanggal."'");
        $row = $q ? $q->fetch_assoc() : ["total" => 0];
        $urutan = $row["total"] + 1;
        $invoice = "INV-" . $tanggal . "-" . $urutan;
        $no_transaksi = $invoice;
        $nama_barang = $connection->conn->real_escape_string($_POST['nama_barang']);

        // Ambil data pelanggan berdasarkan id yang dipilih
        $id_pelanggan = $connection->conn->real_escape_string($_POST['pilih_pelanggan']);
        $q_pelanggan = $connection->conn->query("SELECT * FROM pelanggan WHERE id_pelanggan='$id_pelanggan'");
        $data_pelanggan = $q_pelanggan ? $q_pelanggan->fetch_assoc() : null;
        if ($data_pelanggan) {
          $no_pelanggan = $data_pelanggan['id_pelanggan'];
          $nama_pemilik = $data_pelanggan['nama'];
          $alamat = $data_pelanggan['alamat'];
          $no_hp = $data_pelanggan['no_hp'];
        } else {
          $no_pelanggan = '';
          $nama_pemilik = '';
          $alamat = '';
          $no_hp = '';
        }

        $keluhan = $connection->conn->real_escape_string($_POST['keluhan']);
        $kelengkapan = $connection->conn->real_escape_string($_POST['kelengkapan']);
        $keterangan = $connection->conn->real_escape_string($_POST['keterangan']);
        $estimasi = $connection->conn->real_escape_string($_POST['estimasi']);
        $status = "Pemeriksaan Awal";
        $jenis_layanan = $connection->conn->real_escape_string($_POST['jenis_layanan']);
        $jenis_sparepart = $connection->conn->real_escape_string($_POST['pilih_sparepart']);

        // Ambil harga layanan
        $harga_layanan = 0;
        if ($jenis_layanan != "") {
          $q_layanan = $connection->conn->query("SELECT harga_jasa FROM daftar_service WHERE id='$jenis_layanan'");
          if ($q_layanan && $row_layanan = $q_layanan->fetch_assoc()) {
            $harga_layanan = (int)$row_layanan['harga_jasa'];
          }
        }

        // Ambil harga sparepart
        $harga_sparepart = 0;
        if ($jenis_sparepart != "") {
          $q_sparepart = $connection->conn->query("SELECT harga FROM daftar WHERE id='$jenis_sparepart'");
          if ($q_sparepart && $row_sparepart = $q_sparepart->fetch_assoc()) {
            $harga_sparepart = (int)$row_sparepart['harga'];
          }
        }

        // Hitung total biaya layanan + sparepart
        $biaya = $harga_layanan + $harga_sparepart;
        // Tambahkan biaya tambahan dari input user
        $biaya_tambahan = isset($_POST['biaya_tambahan']) ? (int)$_POST['biaya_tambahan'] : 0;
        $biaya += $biaya_tambahan;

        $transaksi->tambah(
          $invoice, $nama_barang, $nama_pemilik, $alamat, $no_hp, $keluhan, $kelengkapan,
          $keterangan, $estimasi, $status, $biaya, $jenis_layanan, $jenis_sparepart, $biaya_tambahan
        );
        $riwayat->tambah($no_pelanggan, $no_transaksi);
        echo"<script>window.location='?halaman=transaksi';</script>";
      }
      ?>
    </div>
  </div>
</div>