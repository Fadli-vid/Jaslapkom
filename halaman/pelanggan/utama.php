<?php 
include "model/m_gambar.php";
include('model/m_status.php');
include('model/m_daftar.php');
include('model/m_daftar_service.php');
$connection = new Database($host, $user, $pass, $database);
$status= new Status($connection);
$gambar = new Gambar($connection);
$daftar = new Daftar($connection);
$daftarService = new DaftarService($connection);

// Ambil nomor telepon dari database
$telepon = '';
$qTelepon = $connection->conn->query("SELECT telepon FROM tulisan LIMIT 1");
if ($qTelepon && $row = $qTelepon->fetch_assoc()) {
  $telepon = preg_replace('/[^0-9]/', '', $row['telepon']); // hanya angka
  if (substr($telepon, 0, 1) == '0') {
    $telepon = '62' . substr($telepon, 1); // ubah 08xxx jadi 628xxx
  }
}
 ?>
 <section>
      <div class="row">
        <div >
          <div>
            <div>
              <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                  <li data-target="#carousel-example-generic" data-slide-to="0" class="active"></li>
                  <li data-target="#carousel-example-generic" data-slide-to="1" class=""></li>
                  <li data-target="#carousel-example-generic" data-slide-to="2" class=""></li>
                </ol>
                <div class="carousel-inner">
              <?php 
                $tampil= $gambar->tampil();
                $data = $tampil->fetch_object()
              ?>
                  <div class="item active">
                    <img class="carousel-image" src="gambar/halaman_utama/<?=$data->nama_gambar; ?>" alt="First slide">
                  </div>
              <?php
                while($data = $tampil->fetch_object()){
               ?>
                  <div class="item">
                    <img class="carousel-image" src="gambar/halaman_utama/<?=$data->nama_gambar; ?>" alt="First slide">
                  </div>
               <?php } ?>
                </div>
                <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
                  <span class="fa fa-angle-left"></span>
                </a>
                <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
                  <span class="fa fa-angle-right"></span>
                </a>
              </div>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
    </section>

  <section class="content">
    <div class="container">
      <div class="row">
        <!-- left column -->
        <div class="col-md-6">
          <!-- general form elements -->
          <div class="box box-solid">
            <div class="box-body">
            
                <h3 align="center"><b>Cek Status</b></h3>
              
            </div>
            <form method="post" target="blank">
            <div class="form-group">
              <div class="row">
                <div class="col-xs-2">
                </div>
                <div class="col-xs-8">
                  <div class="form-group">
                    <textarea name="input_cek" class="form-control" rows="2" placeholder="Ketik Disini ..." required=""></textarea>
                    <p align="left"><b>Masukkan no kode yang tertera pada nota transaksi anda</b></p>
                  </div>

                  <div class="box-footer">
                     <button name="cek" class="btn btn-info pull-left">Cek</button>
                 </div>

                 <?php
                  if (isset($_POST['cek']))
                  {
                    $input_cek= $_POST['input_cek'];
                    $tampil= $status->cek($input_cek);
                    $cek = mysqli_num_rows($tampil);
                    if ($cek > 0) {
                    echo "<meta http-equiv='refresh' content='1; url=index.php?halaman=status&invoice=$input_cek'>";
                    }
                    else{
                   echo"<meta http-equiv='refresh' content='1; url=index.php?halaman=halaman_404'>";
                    }
                  }
                 ?>
                </div>
                
              </div>
              </div>
            </form>
            <div style="margin-top: 50px;">
              <div class="row" style="justify-content:center; display:flex;">
                <div class="col-xs-12 col-sm-6" style="display:flex; flex-direction:column; align-items:center; gap:10px;">
                  <a href="halaman/pelanggan/pemesanan.php" class="btn btn-primary btn-lg" style="width:100%;max-width:350px;">
                    <i class="fa fa-list"></i> Lihat Pesanan Saya
                  </a>
                  <!-- Tambahkan tombol Pesan Service -->
                  <a href="halaman/pelanggan/pelanggan_pesan.php" class="btn btn-success btn-lg" style="width:100%;max-width:350px; margin-top:10px;">
                    <i class="fa fa-plus"></i> Pesan Service
                  </a>
                  <a href="https://wa.me/<?=$telepon?>?text=Hallo%20ka%20aku%20mau%20tanya%20tentang%20service%20bisa%20%3F" target="_blank" class="btn btn-success btn-lg" style="width:100%;max-width:350px;">
                    <i class="fa fa-whatsapp"></i> Hubungi Kami
                  </a>
                </div>
              </div>
            </div>
          </div>



        </div>


        <div class="col-md-6">
          <!-- general form elements -->
          <div class="box box-solid">
            <div class="box-body">
                <h3 align="center"><b>Informasi Estimasi Biaya Service</b></h3>
            </div>
            <div style="max-height: 300px; overflow-y: auto; padding: 10px;">
              <?php 
              $tampil= $daftarService->tampil();
              while($data = $tampil->fetch_object()){
              ?>
                <div class="panel panel-default" style="margin-bottom: 10px;">
                  <div class="panel-body">
                    <b><?= htmlspecialchars($data->keterangan); ?></b><br>
                    <span class="text-muted">Rp. <?=number_format($data->harga_jasa,0,",",".") . ',00' ?></span>
                  </div>
                </div>
              <?php } ?>
              <div class="form-group">
              </div>
            </div>
          </div>
          <p align="left"><b>Harga Dapat Berubah </b></p>
          <!-- Pindahkan panel sparepart ke bawah panel service -->
          <div class="box box-solid" style="margin-top:20px;">
            <div class="box-body">
                <h3 align="center"><b>Informasi Estimasi Biaya Sparepart</b></h3>
            </div>
            <div style="max-height: 300px; overflow-y: auto; padding: 10px;">
              <?php 
              $tampil= $daftar->tampil();
              while($data = $tampil->fetch_object()){
              ?>
                <div class="panel panel-default" style="margin-bottom: 10px;">
                  <div class="panel-body">
                    <b><?= htmlspecialchars($data->nama); ?></b><br>
                    <span class="text-muted">Rp. <?=number_format($data->harga,0,",",".") . ',00' ?></span>
                  </div>
                </div>
              <?php } ?>
              <div class="form-group">
              </div>
            </div>
          </div>
          <p align="left"><b>Harga Dapat Berubah </b></p>
        </div>
        <!--/.col (right) -->
      </div>
      </div>
    </section>