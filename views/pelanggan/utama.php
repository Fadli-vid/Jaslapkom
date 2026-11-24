<?php

declare(strict_types=1);

$telepon = preg_replace('/\D/', '', (string) ($profil->telepon ?? ''));
if (str_starts_with($telepon, '0')) {
    $telepon = '62' . substr($telepon, 1);
}
?>
<?php if (!empty($gambarList)): ?>
<section>
  <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
      <?php foreach ($gambarList as $idx => $g): ?>
        <li data-target="#carousel-example-generic" data-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>"></li>
      <?php endforeach; ?>
    </ol>
    <div class="carousel-inner">
      <?php foreach ($gambarList as $idx => $g): ?>
        <div class="item <?= $idx === 0 ? 'active' : '' ?>">
          <img class="carousel-image" src="<?= e(asset('gambar/halaman_utama/' . $g->nama_gambar)) ?>" alt="Slide <?= $idx + 1 ?>">
        </div>
      <?php endforeach; ?>
    </div>
    <a class="left carousel-control" href="#carousel-example-generic" data-slide="prev">
      <span class="fa fa-angle-left"></span>
    </a>
    <a class="right carousel-control" href="#carousel-example-generic" data-slide="next">
      <span class="fa fa-angle-right"></span>
    </a>
  </div>
</section>
<?php endif; ?>

<section class="content">
  <div class="container">
    <?php require BASE_PATH . '/views/partials/flash.php'; ?>
    <div class="row">
      <div class="col-md-6">
        <div class="box box-solid">
          <div class="box-body">
            <h3 class="text-center"><b>Cek Status Servis</b></h3>
            <form method="post" action="<?= e(url('/status')) ?>">
              <?= csrf_field() ?>
              <div class="form-group">
                <label for="invoice">Masukkan No. Invoice pada nota transaksi Anda</label>
                <input type="text" id="invoice" name="invoice" class="form-control" placeholder="Contoh: INV-20250623-1" required>
              </div>
              <button type="submit" class="btn btn-info"><i class="fa fa-search"></i> Cek Status</button>
            </form>
            <hr>
            <div class="text-center" style="display:flex; flex-direction:column; gap:10px; max-width:360px; margin:0 auto;">
              <?php if (empty($isGuest)): ?>
                <a href="<?= e(url('/pelanggan/pesanan')) ?>" class="btn btn-primary btn-lg">
                  <i class="fa fa-list"></i> Lihat Pesanan Saya
                </a>
                <a href="<?= e(url('/pelanggan/pesan')) ?>" class="btn btn-success btn-lg">
                  <i class="fa fa-plus"></i> Pesan Service
                </a>
              <?php else: ?>
                <a href="<?= e(url('/auth/user')) ?>" class="btn btn-primary btn-lg">
                  <i class="fa fa-sign-in"></i> Login untuk Pesan Service
                </a>
              <?php endif; ?>
              <?php if ($telepon !== ''): ?>
                <a href="https://wa.me/<?= e($telepon) ?>?text=Halo%20saya%20ingin%20bertanya%20tentang%20servis" target="_blank" class="btn btn-success btn-lg">
                  <i class="fa fa-whatsapp"></i> Hubungi Kami
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="box box-solid">
          <div class="box-body">
            <h3 class="text-center"><b>Informasi Estimasi Biaya Service</b></h3>
            <div style="max-height: 260px; overflow-y: auto;">
              <?php foreach ($serviceList as $svc): ?>
                <div class="panel panel-default" style="margin-bottom: 8px;">
                  <div class="panel-body">
                    <b><?= e($svc->keterangan) ?></b><br>
                    <span class="text-muted">Rp. <?= number_format((int) $svc->harga_jasa, 0, ',', '.') ?>,00</span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <p class="text-muted" style="margin-top:8px;"><b>* Harga dapat berubah sesuai kondisi perangkat</b></p>
          </div>
        </div>

        <div class="box box-solid">
          <div class="box-body">
            <h3 class="text-center"><b>Informasi Estimasi Biaya Sparepart</b></h3>
            <div style="max-height: 260px; overflow-y: auto;">
              <?php foreach ($sparepartList as $sp): ?>
                <div class="panel panel-default" style="margin-bottom: 8px;">
                  <div class="panel-body">
                    <b><?= e($sp->nama) ?></b><br>
                    <span class="text-muted">Rp. <?= number_format((int) $sp->harga, 0, ',', '.') ?>,00</span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <p class="text-muted" style="margin-top:8px;"><b>* Harga dapat berubah sewaktu-waktu</b></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
