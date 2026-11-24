<section class="content">
  <div class="container" style="max-width: 650px;">
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>

    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">Pesan Layanan Servis</h3>
      </div>
      <form method="post" action="<?= e(url('/pelanggan/pesan')) ?>" autocomplete="off">
        <?= csrf_field() ?>
        <div class="box-body">
          <div class="form-group">
            <label>Nama Barang</label>
            <select name="nama_barang" class="form-control" required>
              <option value="Laptop">Laptop</option>
              <option value="PC">PC</option>
            </select>
          </div>
          <div class="form-group">
            <label>Keluhan</label>
            <input type="text" name="keluhan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Kelengkapan</label>
            <input type="text" name="kelengkapan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Jenis Layanan</label>
            <select class="form-control" name="jenis_layanan" required>
              <option value="">-- Pilih Jenis Layanan --</option>
              <?php foreach ($serviceList as $svc): ?>
                <option value="<?= (int) $svc->id ?>">
                  <?= e($svc->keterangan) ?> (Rp. <?= number_format((int) $svc->harga_jasa, 0, ',', '.') ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Pilih Sparepart (Opsional)</label>
            <select class="form-control" name="pilih_sparepart">
              <option value="">-- Tanpa Sparepart --</option>
              <?php foreach ($sparepartList as $sp): ?>
                <option value="<?= (int) $sp->id ?>">
                  <?= e($sp->nama) ?> (Rp. <?= number_format((int) $sp->harga, 0, ',', '.') ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Kode Diskon (Opsional)</label>
            <input type="text" name="kode_diskon" class="form-control" placeholder="Masukkan kode diskon jika ada">
          </div>
        </div>
        <div class="box-footer">
          <button type="submit" class="btn btn-primary"><i class="fa fa-send"></i> Kirim Pesanan</button>
          <a href="<?= e(url('/')) ?>" class="btn btn-default">Batal</a>
        </div>
      </form>
    </div>
  </div>
</section>
