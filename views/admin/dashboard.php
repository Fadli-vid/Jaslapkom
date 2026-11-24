<?php

declare(strict_types=1);

use App\Core\Auth;
?>
<div class="container">
  <section class="content-header text-center">
    <h1>Welcome <?= e(Auth::name(Auth::ROLE_ADMIN, 'Admin')) ?></h1>
    <p class="lead"><b>Pelayanan Servis Elektronik</b></p>
  </section>

  <section class="content">
    <div class="row">
      <div class="col-md-4">
        <div class="box box-solid box-primary">
          <div class="box-body text-center">
            <a href="<?= e(url('/admin/users')) ?>">
              <img src="<?= e(asset('gambar/pengaturan_admin.png')) ?>" height="100" width="100" alt="Admin">
            </a>
          </div>
          <div class="box-header text-center">Pengaturan Admin</div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="box box-solid box-primary">
          <div class="box-body text-center">
            <a href="<?= e(url('/admin/staff')) ?>">
              <img src="<?= e(asset('gambar/pengaturan_staff.png')) ?>" height="100" width="120" alt="Staff">
            </a>
          </div>
          <div class="box-header text-center">Pengaturan Staff</div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="box box-solid box-primary">
          <div class="box-body text-center">
            <a href="<?= e(url('/admin/tampilan')) ?>">
              <img src="<?= e(asset('gambar/pengaturan_tampilan.png')) ?>" height="100" width="100" alt="Tampilan">
            </a>
          </div>
          <div class="box-header text-center">Pengaturan Tampilan</div>
        </div>
      </div>

      <div class="col-md-4 col-md-offset-4">
        <div class="box box-solid box-primary">
          <div class="box-body text-center">
            <a href="<?= e(url('/admin/laporan')) ?>">
              <img src="<?= e(asset('gambar/laporan.png')) ?>" height="100" width="120" alt="Laporan">
            </a>
          </div>
          <div class="box-header text-center">Laporan Bulanan</div>
        </div>
      </div>
    </div>
  </section>
</div>
