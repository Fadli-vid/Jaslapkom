<?php 
include "../../model/m_daftar_service.php";

$daftarService = new DaftarService($connection);
if(@$_GET['act'] == ''){
 ?>
<!-- /.pembatas  -->
<div class="container">
<!-- /.mulai Section atas  -->
<section class="content-header">
        <h1>
          <b>Data Daftar Service</b> 
        </h1>
</section>
<!-- /.akhir section atas  -->

<!-- /.awal content  -->
<section class="content">
        <div class="row">
          <div class="col-lg-12">
<!-- /.button tambah  -->
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahDaftarService">Tambah Daftar Service</button>
             <button type="button" class="btn btn-danger" onclick="history.back(-1)">
            Kembali
            </button> 
<!-- /.button tambah  -->
            <br>
            <br>
<!-- /.awal table  -->
              <div class="table-responsive">
              <table class="table table-bordered table-hover table-striped">
                <tr>
                  <th>Keterangan</th>
                  <th>Harga Jasa</th>
                  <th>Pilihan</th>
                </tr>
<!-- /.php menampilkan data  -->              
                <?php 
                  $tampil= $daftarService->tampil();
                  while($data = $tampil->fetch_object()){
                   ?>
                <tr>
                  <td><?=$data->keterangan; ?></td>
                  <td>Rp. <?=number_format($data->harga_jasa,0,".","."),',00' ?></td>
                  <td>
<!-- /.tombol edit data  -->
                    <a id="edit_daftar_service" data-toggle="modal" data-target="#modalEditDaftarService"
                      data-id="<?=$data->id; ?>"
                      data-keterangan="<?=$data->keterangan; ?>"
                      data-harga_jasa="<?=$data->harga_jasa; ?>">
                    <button class="btn btn-info btn-xs">Edit</button>
                    </a>
<!-- /.tombol edit data  -->
                    <a href="?halaman=daftar_service&act=del&id=<?=$data->id; ?>" onclick="return confirm('Apakah anda yakin ?')">
                    <button class="btn btn-danger btn-xs">Hapus</button>
                    </a>
                  </td>
                </tr>
                <?php } ?>
<!-- /.php menampilkan data  -->
              </table>
            </div>

             <?php 
                  include '.modal_edit_daftar_service.php';
                  include '.modal_tambah_daftar_service.php';
            ?>
<!-- /.form modal tambah admin  -->         
<!-- /.form modal tambah admin  --> 
<!-- /.form modal edit  -->
<!-- /.form modal edit  --> 
          </div>
        </div>
<!-- /.akhir table  -->
</section>
<!-- /. akhir untuk section  -->
</div>
 <?php 
}else if(@$_GET['act']=='del') {
  $daftarService->hapus($_GET['id']);
  header("location: ?halaman=daftar_service");
}
