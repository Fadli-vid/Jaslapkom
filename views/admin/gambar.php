<div class="container">
  <section class="content-header">
    <h1><b>Konfigurasi Gambar Halaman Utama</b></h1>
  </section>

  <section class="content">
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>
    <div style="margin-bottom: 15px;">
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalTambahGambar">Tambah Gambar</button>
      <a class="btn btn-danger" href="<?= e(url('/admin/tampilan')) ?>">Kembali</a>
    </div>

    <div class="box box-solid">
      <div class="box-body table-responsive">
        <table class="table table-bordered table-hover table-striped">
          <?php foreach ($gambarList as $g): ?>
            <tr>
              <td><?= e($g->nama_gambar) ?></td>
              <td class="text-right">
                <form method="post" action="<?= e(url('/admin/gambar/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus gambar ini?')">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $g->id ?>">
                  <button type="submit" class="btn btn-danger btn-xs">Hapus</button>
                </form>
              </td>
            </tr>
            <tr>
              <td colspan="2" class="text-center">
                <img src="<?= e(asset('gambar/halaman_utama/' . $g->nama_gambar)) ?>" style="max-width: 100%; max-height: 294px;" alt="Banner">
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </section>
</div>

<div id="modalTambahGambar" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><button type="button" class="close" data-dismiss="modal">&times;</button><h4 class="modal-title"><b>Tambah Gambar Carousel</b></h4></div>
      <form method="post" action="<?= e(url('/admin/gambar/tambah')) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="form-group">
            <label>Pilih File (JPG / PNG / WEBP, Maks 2 MB)</label>
            <input type="file" name="nama_gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
      </form>
    </div>
  </div>
</div>
