<div class="u-container">
  <div class="u-page-head">
    <div>
      <div class="u-breadcrumb"><a href="<?= e(url('/admin')) ?>">Dashboard</a> / Data Admin</div>
      <h1 class="u-page-title">Data Admin</h1>
      <p class="u-page-subtitle">Kelola akun administrator yang memiliki akses penuh ke pengaturan sistem.</p>
    </div>
    <div class="u-section-actions">
      <button type="button" class="u-btn u-btn-primary" data-modal-open="modalTambahAdmin">+ Tambah Admin</button>
    </div>
  </div>

  <?php require BASE_PATH . '/views/partials/user_flash.php'; ?>

  <div class="u-panel" style="margin-bottom:44px;">
    <div class="p-toolbar">
      <h2 class="u-panel-title" style="font-size:22px;">Daftar Administrator</h2>
      <div class="p-search-box">
        <input type="search" class="p-search-input" placeholder="Cari nama atau username..." data-table-search="tblAdmin">
      </div>
    </div>

    <div class="p-table-wrap">
      <table id="tblAdmin" class="p-table">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Password</th>
            <th style="width:160px;">Pilihan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($adminList as $row): ?>
            <tr>
              <td><b><?= e($row->nama) ?></b></td>
              <td><?= e($row->username) ?></td>
              <td><span style="color:var(--u-muted);">••••••••</span></td>
              <td>
                <div class="p-actions">
                  <button type="button" class="p-btn-sm p-btn-primary btn-edit-admin"
                    data-modal-open="modalEditAdmin"
                    data-id="<?= (int) $row->id ?>"
                    data-nama="<?= e($row->nama) ?>"
                    data-username="<?= e($row->username) ?>">Edit</button>
                  <form method="post" action="<?= e(url('/admin/users/hapus')) ?>" style="display:inline;" onsubmit="return confirm('Yakin hapus admin ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $row->id ?>">
                    <button type="submit" class="p-btn-sm p-btn-danger">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Tambah Admin -->
<div id="modalTambahAdmin" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Tambah Admin</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/admin/users/tambah')) ?>">
      <?= csrf_field() ?>
      <div class="p-modal-body">
        <div class="u-form-group"><label class="u-form-label">Nama</label><input type="text" name="nama" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">Username</label><input type="text" name="username" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">Password</label><input type="password" name="password" class="u-form-control" required></div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Admin -->
<div id="modalEditAdmin" class="p-modal-backdrop" role="dialog" aria-modal="true">
  <div class="p-modal">
    <div class="p-modal-head">
      <h3>Edit Admin</h3>
      <button type="button" class="p-modal-close" data-modal-close>&times;</button>
    </div>
    <form method="post" action="<?= e(url('/admin/users/edit')) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="edit_adm_id">
      <div class="p-modal-body">
        <div class="u-form-group"><label class="u-form-label">Nama</label><input type="text" name="nama" id="edit_adm_nama" class="u-form-control" required></div>
        <div class="u-form-group"><label class="u-form-label">Username</label><input type="text" name="username" id="edit_adm_user" class="u-form-control" required></div>
        <div class="u-form-group">
          <label class="u-form-label">Password Baru</label>
          <input type="password" name="password" class="u-form-control" placeholder="Masukkan password baru">
          <span class="u-form-hint">Kosongkan jika tidak ingin mengubah password.</span>
        </div>
      </div>
      <div class="p-modal-foot">
        <button type="button" class="u-btn u-btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="u-btn u-btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('click', function(e) {
  var btn = e.target.closest('.btn-edit-admin');
  if (!btn) return;
  document.getElementById('edit_adm_id').value = btn.getAttribute('data-id') || '';
  document.getElementById('edit_adm_nama').value = btn.getAttribute('data-nama') || '';
  document.getElementById('edit_adm_user').value = btn.getAttribute('data-username') || '';
});
</script>
