<?php 
require_once('koneksi/+koneksi.php');
require_once('model/database.php');
include('model/m_status.php');
$connection = new Database($host, $user, $pass, $database);
$status= new Status($connection);
?>
<?php 
$tampil= $status->cek(@$_GET['invoice']);
$lastData = null; // Tambahkan variabel untuk menyimpan data terakhir
while($data = $tampil->fetch_object()){
    $lastData = $data; // Simpan data terakhir
?>
 <section class="content">
  <div class="container">
      <div class="row">
  <div class="col">
      <!-- Default box -->
      <div class="box box-solid box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">Informasi Status Barang</h3>
        </div>
        <div class="box-body">
          <div class="table-responsive">
              <h2><b>No. Invoice</b></h2>
              <h4><?=$data->invoice; ?></h4>
              <h2><b>Status</b></h2>
              <h4><?=$data->status; ?></h4>
              <h2><b>Nama Pelanggan</b></h2>
              <h4><?=$data->nama_pemilik; ?></h4>
              <h2><b>Harga Total</b></h2>
              <h4><?="Rp. "    ?>
                <?=number_format($data->biaya,0,".",".");
                  ?></h4>
              <h2><b>Nama Pengambil</b></h2>
              <h4>
                <?php
                  if (!empty($data->nama_pengambil)) {
                    echo htmlspecialchars($data->nama_pengambil);
                  } else {
                    echo "<span style='color:#888;'>-</span>";
                  }
                ?>
              </h4>
              <!-- Tambahkan tombol Bayar dan Cetak di sini -->
              <div style="text-align: center; margin: 25px 0;">
                  <button id="btnBayar" 
                    style="padding: 15px 40px; font-size: 18px; background: #28a745; color: #fff; border: none; border-radius: 8px; cursor: pointer;"
                    <?= strtolower($data->status) == 'selesai' ? 'disabled' : '' ?>>
                      Bayar
                  </button>
                  <button id="btnCetak"
                    style="padding: 15px 40px; font-size: 18px; background: #007bff; color: #fff; border: none; border-radius: 8px; cursor: pointer; margin-left: 10px;">
                      Cetak
                  </button>
              </div>
            </div>
          </div>
        </div>
        <!-- /.box-body -->
       
        <!-- /.box-footer-->
  </div>
   <div class="col">
          <div class="box box-solid box-primary collapsed-box">
            <div class="box-header with-border">
              <h3 class="box-title">Identitas Barang</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i>
                </button>
              </div>
              <!-- /.box-tools -->
            </div>
            <!-- /.box-header -->
            <div class="box-body">
            <div class="table-responsive">
              <table>
                <tr>
                  <td><h4><b>Nama Barang &nbsp;</b></h4></td>
                  <td><h4> : <?=$data->nama_barang; ?></h4></td>
                </tr>
                <tr>
                  <td><h4><b>Keluhan &nbsp;</b></h4></td>
                  <td><h4> : <?=$data->keluhan; ?></h4></td>
                </tr>
                <tr>
                  <td><h4><b>Kelengkapan &nbsp;</b></h4></td>
                  <td><h4> : <?=$data->kelengkapan; ?></h4></td>
                </tr>
                <tr>
                  <td><h4><b>keterangan &nbsp;</b></h4></td>
                  <td><h4> : <?=$data->keterangan; ?></h4></td>
                </tr>
<?php
// Ambil detail jenis layanan
$nama_layanan = "-";
$harga_layanan = 0;
if (!empty($data->jenis_layanan)) {
    $q_layanan = $connection->conn->query("SELECT keterangan, harga_jasa FROM daftar_service WHERE id='".$data->jenis_layanan."'");
    if ($q_layanan && $row_layanan = $q_layanan->fetch_assoc()) {
        $nama_layanan = $row_layanan['keterangan'];
        $harga_layanan = $row_layanan['harga_jasa'];
    }
}
// Ambil detail jenis sparepart
$nama_sparepart = "-";
$harga_sparepart = 0;
if (!empty($data->jenis_sparepart)) {
    $q_sparepart = $connection->conn->query("SELECT nama, harga FROM daftar WHERE id='".$data->jenis_sparepart."'");
    if ($q_sparepart && $row_sparepart = $q_sparepart->fetch_assoc()) {
        $nama_sparepart = $row_sparepart['nama'];
        $harga_sparepart = $row_sparepart['harga'];
    }
}
?>
                <tr>
                  <td><h4><b>Jenis Layanan &nbsp;</b></h4></td>
                  <td><h4> : <?=$nama_layanan;?> <?php if($harga_layanan){ echo '(Rp. '.number_format($harga_layanan,0,".",".").')'; } ?></h4></td>
                </tr>
                <tr>
                  <td><h4><b>Jenis Sparepart &nbsp;</b></h4></td>
                  <td><h4> : <?=$nama_sparepart;?> <?php if($harga_sparepart){ echo '(Rp. '.number_format($harga_sparepart,0,".",".").')'; } ?></h4></td>
                </tr>
                <tr>
                  <td><h4><b>Biaya Tambahan &nbsp;</b></h4></td>
                  <td><h4> : <?= isset($data->biaya_tambah) && $data->biaya_tambah > 0 ? "Rp. ".number_format($data->biaya_tambah,0,".",".") : "-"; ?></h4></td>
                </tr>
              </table>
            <?php } ?>         
            </div>
          </div>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>

  </div>
  </div>
</section>

<!-- Tombol Bayar di bawah halaman -->
<!-- <div style="position: fixed; bottom: 20px; left: 0; width: 100%; text-align: center; z-index: 1000;">
    <button id="btnBayar" style="padding: 15px 40px; font-size: 18px; background: #28a745; color: #fff; border: none; border-radius: 8px; cursor: pointer;">
        Bayar
    </button>
</div> -->

<!-- Modal untuk menampilkan kode pembayaran -->
<div id="modalBayar" style="display:none; position:fixed; z-index:2000; left:0; top:0; width:100vw; height:100vh; background:rgba(0,0,0,0.5); align-items:center; justify-content:center;">
    <div style="background:#fff; padding:30px; border-radius:12px; text-align:center; position:relative;">
        <span id="closeModal" style="position:absolute; top:10px; right:20px; font-size:24px; cursor:pointer;">&times;</span>
        <h2>Pembayaran Melalui QRIS</h2>
        <img src="gambar/qr/code.png" alt="Kode Pembayaran" style="max-width:300px; width:100%; margin:20px 0;">
        <h4>
            <?php
            // Gunakan $lastData untuk menampilkan biaya pada modal
            if ($lastData && isset($lastData->biaya)) {
                echo "Rp. " . number_format($lastData->biaya, 0, ".", ".");
            } else {
                echo "-";
            }
            ?>
        </h4>
        <p>Silakan scan kode untuk melakukan pembayaran.</p>
    </div>
</div>

<script>
document.getElementById('btnBayar').onclick = function() {
    document.getElementById('modalBayar').style.display = 'flex';
};
document.getElementById('closeModal').onclick = function() {
    document.getElementById('modalBayar').style.display = 'none';
};
window.onclick = function(event) {
    var modal = document.getElementById('modalBayar');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

// Cetak status barang dan identitas barang
document.getElementById('btnCetak').onclick = function() {
    // Ambil kedua elemen box: status barang & identitas barang
    var boxStatus = document.querySelector('.box.box-solid.box-primary:not(.collapsed-box)');
    var boxIdentitas = document.querySelector('.box.box-solid.box-primary.collapsed-box');
    var printWindow = window.open('', '', 'height=900,width=900');
    printWindow.document.write('<html><head><title>Cetak Status & Identitas Barang</title>');
    printWindow.document.write('<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">');
    printWindow.document.write('<style>body{padding:30px;} h2,h3,h4{margin:10px 0;} button{display:none;} </style>');
    printWindow.document.write('</head><body >');
    if (boxStatus) printWindow.document.write(boxStatus.outerHTML);
    if (boxIdentitas) printWindow.document.write(boxIdentitas.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.focus();
    setTimeout(function(){ printWindow.print(); printWindow.close(); }, 500);
};
</script>
