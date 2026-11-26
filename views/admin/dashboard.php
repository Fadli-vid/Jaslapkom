<?php

declare(strict_types=1);

use App\Core\Auth;

$stats = $stats ?? [
    'menunggu' => 0,
    'dikerjakan' => 0,
    'siap_diambil' => 0,
    'diterima' => 0,
    'omzet_bulan_ini' => 0,
];
?>
<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb">Portal Admin / Dashboard</div>
      <h1 class="u-page-title">Welcome <?= e(Auth::name(Auth::ROLE_ADMIN, 'Admin')) ?></h1>
      <p class="u-page-subtitle">Ringkasan operasional dan pengaturan sistem Pelayanan Servis Elektronik.</p>
    </div>
  </div>

  <!-- Ringkasan KPI 4 Status Baku -->
  <section class="p-kpi-grid">
    <div class="p-kpi-card p-kpi-card--warn">
      <span class="p-kpi-label">Menunggu (Reservasi)</span>
      <span class="p-kpi-value"><?= (int) $stats['menunggu'] ?></span>
      <span class="p-kpi-sub">Pesanan baru menunggu diproses</span>
    </div>
    <div class="p-kpi-card p-kpi-card--info">
      <span class="p-kpi-label">Dikerjakan</span>
      <span class="p-kpi-value"><?= (int) $stats['dikerjakan'] ?></span>
      <span class="p-kpi-sub">Sedang dalam penanganan teknisi</span>
    </div>
    <div class="p-kpi-card p-kpi-card--ok">
      <span class="p-kpi-label">Selesai (Menunggu Diambil)</span>
      <span class="p-kpi-value"><?= (int) $stats['siap_diambil'] ?></span>
      <span class="p-kpi-sub">Siap diambil oleh pelanggan</span>
    </div>
    <div class="p-kpi-card p-kpi-card--done">
      <span class="p-kpi-label">Selesai (Diterima)</span>
      <span class="p-kpi-value"><?= (int) $stats['diterima'] ?></span>
      <span class="p-kpi-sub">Omzet bulan ini: Rp<?= number_format((int) $stats['omzet_bulan_ini'], 0, ',', '.') ?></span>
    </div>
  </section>

  <!-- Menu Utama Admin -->
  <section class="p-menu-grid">
    <a href="<?= e(url('/admin/users')) ?>" class="p-menu-card">
      <div class="p-menu-icon p-menu-icon--blue" aria-hidden="true">
        <i class="ri-shield-user-line"></i>
      </div>
      <div>
        <h3>Pengaturan Admin</h3>
        <p>Kelola akun administrator sistem dan keamanan akses.</p>
      </div>
    </a>

    <a href="<?= e(url('/admin/staff')) ?>" class="p-menu-card">
      <div class="p-menu-icon p-menu-icon--teal" aria-hidden="true">
        <i class="ri-team-line"></i>
      </div>
      <div>
        <h3>Pengaturan Staff</h3>
        <p>Kelola akun teknisi dan staff operasional transaksi.</p>
      </div>
    </a>

    <a href="<?= e(url('/admin/tampilan')) ?>" class="p-menu-card">
      <div class="p-menu-icon p-menu-icon--indigo" aria-hidden="true">
        <i class="ri-palette-line"></i>
      </div>
      <div>
        <h3>Pengaturan Tampilan &amp; Sistem</h3>
        <p>Profil toko, katalog jasa &amp; sparepart, banner 11:3, promo, dan subdomain.</p>
      </div>
    </a>

    <a href="<?= e(url('/admin/laporan')) ?>" class="p-menu-card">
      <div class="p-menu-icon p-menu-icon--amber" aria-hidden="true">
        <i class="ri-file-chart-line"></i>
      </div>
      <div>
        <h3>Laporan Bulanan</h3>
        <p>Pantau seluruh invoice, filter per status baku, cetak &amp; export Excel.</p>
      </div>
    </a>
  </section>
</div>
