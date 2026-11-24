<section class="content">
  <div class="container">
    <div class="error-page" style="margin-top: 40px;">
      <h2 class="headline text-yellow"> 404</h2>
      <div class="error-content">
        <h3><i class="fa fa-warning text-yellow"></i> Data tidak ditemukan.</h3>
        <p>Kode invoice <?= isset($invoice) ? '<b>' . e($invoice) . '</b> ' : '' ?>tidak ditemukan. Silakan periksa kembali nomor nota Anda atau kembali ke <a href="<?= e(url('/')) ?>">halaman utama</a>.</p>
      </div>
    </div>
  </div>
</section>
