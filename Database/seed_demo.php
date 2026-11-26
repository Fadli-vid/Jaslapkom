<?php

declare(strict_types=1);

/**
 * Seeder data dummy portofolio yang idempoten (aman dijalankan berulang kali).
 * Mengisi pelanggan, staff, layanan tambahan ber-icon, serta transaksi & riwayat
 * pada seluruh 4 status baku agar tampilan User, Staff, dan Admin terlihat lengkap.
 */
require_once dirname(__DIR__) . '/bootstrap/app.php';

use App\Core\Database;
use App\Models\TransaksiModel;
use App\Services\AuthService;

$pdo = Database::connection();

$pdo->beginTransaction();
try {
    // 1. Pastikan 2 staff tambahan tersedia (total 4 staff)
    $extraStaffs = [
        ['nama' => 'Dimas Saputra', 'username' => 'dimas_tek', 'password' => 'staff123'],
        ['nama' => 'Raka Pratama', 'username' => 'raka_tek', 'password' => 'staff123'],
    ];
    $chkStaff = $pdo->prepare('SELECT id FROM `id_staff` WHERE `username` = :u LIMIT 1');
    $insStaff = $pdo->prepare('INSERT INTO `id_staff` (`nama`, `username`, `password`) VALUES (:n, :u, :p)');
    foreach ($extraStaffs as $st) {
        $chkStaff->execute(['u' => $st['username']]);
        if ($chkStaff->fetch() === false) {
            $insStaff->execute([
                'n' => $st['nama'],
                'u' => $st['username'],
                'p' => AuthService::hashPassword($st['password']),
            ]);
        }
    }

    // 2. Pastikan daftar pelanggan lengkap (termasuk akun demo 17122003 & nappz)
    $pelangganSeeds = [
        ['17122003', 'Fadli', 'Jl. Pajajaran No. 42, Bogor', '08222222221', '17122003'],
        ['nappz', 'Rizki', 'Jl. Margonda Raya No. 88, Depok', '0888888888', '12345'],
        ['budi_s', 'Budi Santoso', 'Jl. Raya Bogor KM 24, Jakarta Timur', '081234567801', 'demo123'],
        ['siti_r', 'Siti Rahmawati', 'Perum Cibubur Indah Blok C4, Jakarta Timur', '081345678902', 'demo123'],
        ['andi_p', 'Andi Pratama', 'Jl. TB Simatupang No. 19, Jakarta Selatan', '085678901203', 'demo123'],
        ['dewi_l', 'Dewi Lestari', 'Jl. Kalimalang No. 55, Bekasi', '087712345604', 'demo123'],
        ['hendra_w', 'Hendra Wijaya', 'Jl. Ciracas Raya No. 11, Jakarta Timur', '081923456705', 'demo123'],
        ['nadia_p', 'Nadia Putri', 'Jl. Lenteng Agung No. 77, Jakarta Selatan', '082134567806', 'demo123'],
    ];
    $chkPel = $pdo->prepare('SELECT id_pelanggan FROM `pelanggan` WHERE `id_pelanggan` = :id LIMIT 1');
    $insPel = $pdo->prepare(
        'INSERT INTO `pelanggan` (`id_pelanggan`, `nama`, `alamat`, `no_hp`, `password`)
         VALUES (:id, :nama, :alamat, :hp, :pass)'
    );
    foreach ($pelangganSeeds as [$id, $nama, $alamat, $hp, $pass]) {
        $chkPel->execute(['id' => $id]);
        if ($chkPel->fetch() === false) {
            $insPel->execute([
                'id' => $id,
                'nama' => $nama,
                'alamat' => $alamat,
                'hp' => $hp,
                'pass' => AuthService::hashPassword($pass),
            ]);
        }
    }

    // 3. Tambah variasi layanan servis dengan Remix Icon berbeda (idempoten by keterangan)
    $extraServices = [
        [
            'keterangan' => 'Ganti Layar LCD / LED Laptop',
            'icon' => 'ri-tv-2-line',
            'deskripsi' => 'Penggantian panel LCD/LED laptop pecah, bergaris, atau dead pixel menggunakan layar berkualitas dengan pengujian warna dan engsel.',
            'estimasi' => '1–2 hari kerja',
            'harga' => 250000,
        ],
        [
            'keterangan' => 'Ganti Keyboard Laptop',
            'icon' => 'ri-keyboard-box-line',
            'deskripsi' => 'Penggantian keyboard laptop error, tombol macet, atau tidak merespons dengan pemasangan presisi dan uji seluruh tombol.',
            'estimasi' => '1 hari kerja',
            'harga' => 175000,
        ],
        [
            'keterangan' => 'Ganti Baterai & Kalibrasi Daya',
            'icon' => 'ri-battery-2-charge-line',
            'deskripsi' => 'Penggantian baterai drop/kembung disertai pengecekan jalur pengisian dan kalibrasi daya agar ketahanan baterai optimal.',
            'estimasi' => '1 hari kerja',
            'harga' => 125000,
        ],
        [
            'keterangan' => 'Recovery & Backup Data Penting',
            'icon' => 'ri-database-2-line',
            'deskripsi' => 'Pemulihan data dari HDD/SSD bermasalah, partisi korup, atau sistem gagal booting dengan menjaga kerahasiaan data pelanggan.',
            'estimasi' => '2–3 hari kerja',
            'harga' => 300000,
        ],
        [
            'keterangan' => 'Perbaikan Laptop / PC Mati Total',
            'icon' => 'ri-flashlight-line',
            'deskripsi' => 'Diagnosa mendalam motherboard, IC power, dan korsleting jalur daya untuk menghidupkan kembali perangkat yang mati total.',
            'estimasi' => '3–5 hari kerja',
            'harga' => 350000,
        ],
    ];
    $chkSvc = $pdo->prepare('SELECT id FROM `daftar_service` WHERE `keterangan` = :k LIMIT 1');
    $insSvc = $pdo->prepare(
        'INSERT INTO `daftar_service` (`keterangan`, `icon`, `deskripsi`, `estimasi_pengerjaan`, `harga_jasa`, `urutan`)
         VALUES (:k, :icon, :desc, :est, :harga, :urutan)'
    );
    $maxSvcOrder = (int) $pdo->query('SELECT COALESCE(MAX(`urutan`), 0) FROM `daftar_service`')->fetchColumn();
    foreach ($extraServices as $svc) {
        $chkSvc->execute(['k' => $svc['keterangan']]);
        if ($chkSvc->fetch() === false) {
            $maxSvcOrder++;
            $insSvc->execute([
                'k' => $svc['keterangan'],
                'icon' => $svc['icon'],
                'desc' => $svc['deskripsi'],
                'est' => $svc['estimasi'],
                'harga' => $svc['harga'],
                'urutan' => $maxSvcOrder,
            ]);
        }
    }

    // Ambil map ID layanan & sparepart yang ada agar FK selalu valid
    $svcIds = $pdo->query('SELECT id FROM `daftar_service` ORDER BY id ASC')->fetchAll(PDO::FETCH_COLUMN);
    $partIds = $pdo->query("SELECT id FROM `daftar` WHERE TRIM(`nama`) != '-' ORDER BY id ASC")->fetchAll(PDO::FETCH_COLUMN);
    $svcPick = static fn(int $idx): ?int => isset($svcIds[$idx]) ? (int) $svcIds[$idx] : (isset($svcIds[0]) ? (int) $svcIds[0] : null);
    $partPick = static fn(?int $idx): ?int => ($idx !== null && isset($partIds[$idx])) ? (int) $partIds[$idx] : null;

    // Tanggal bulan berjalan agar Omzet Bulan Ini & laporan langsung terisi realistis
    $ym = date('Y-m');
    $today = date('Y-m-d');
    $d = static fn(int $daysAgo): string => date('Y-m-d', strtotime("-{$daysAgo} days"));

    // 4. Seed 18 transaksi realistis di seluruh 4 status baku (termasuk INV-20250623-1 untuk kompatibilitas test)
    //    Akun demo Fadli (17122003) mendapat 6 pesanan aktif (menguji scroll > 5 item di Home) + 4 pesanan selesai (Riwayat)
    $transaksiSeeds = [
        // --- Pesanan Aktif untuk Fadli (17122003): 6 item (scroll internal di Home) ---
        [
            'invoice' => 'INV-20250623-1',
            'id_pelanggan' => '17122003',
            'tanggal_masuk' => '2025-06-23',
            'nama_barang' => 'Laptop',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Fadli',
            'alamat' => 'Jl. Pajajaran No. 42, Bogor',
            'no_hp' => '08222222221',
            'keluhan' => 'Upgrade SSD dan pemasangan kartu grafis eksternal',
            'kelengkapan' => 'Unit Laptop + Charger Original',
            'keterangan' => 'Reservasi online menunggu pengecekan awal teknisi',
            'status' => TransaksiModel::STATUS_MENUNGGU,
            'biaya' => 5100000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => 8,
            'jenis_sparepart' => 21,
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-001',
            'id_pelanggan' => '17122003',
            'tanggal_masuk' => $d(1),
            'nama_barang' => 'Laptop',
            'estimasi' => '1 Hari',
            'nama_pemilik' => 'Fadli',
            'alamat' => 'Jl. Pajajaran No. 42, Bogor',
            'no_hp' => '08222222221',
            'keluhan' => 'Laptop cepat panas saat rendering dan kipas berisik',
            'kelengkapan' => 'Unit Laptop + Tas',
            'keterangan' => 'Sedang proses bongkar cleaning debu & ganti thermal paste',
            'status' => TransaksiModel::STATUS_DIKERJAKAN,
            'biaya' => 225000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => $svcPick(3),
            'jenis_sparepart' => null,
            'biaya_tambah' => 25000,
        ],
        [
            'invoice' => 'INV-DEMO-002',
            'id_pelanggan' => '17122003',
            'tanggal_masuk' => $d(2),
            'nama_barang' => 'PC',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Fadli',
            'alamat' => 'Jl. Pajajaran No. 42, Bogor',
            'no_hp' => '08222222221',
            'keluhan' => 'Install ulang Windows 11 Pro & optimasi driver',
            'kelengkapan' => 'CPU Only',
            'keterangan' => 'Instalasi selesai dan lulus uji stabilitas, siap diambil',
            'status' => TransaksiModel::STATUS_SIAP_DIAMBIL,
            'biaya' => 150000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => $svcPick(0),
            'jenis_sparepart' => null,
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-003',
            'id_pelanggan' => '17122003',
            'tanggal_masuk' => $d(0),
            'nama_barang' => 'Laptop',
            'estimasi' => '1 Hari',
            'nama_pemilik' => 'Fadli',
            'alamat' => 'Jl. Pajajaran No. 42, Bogor',
            'no_hp' => '08222222221',
            'keluhan' => 'Upgrade RAM ke 16GB DDR5 untuk multitasking',
            'kelengkapan' => 'Unit Laptop + Charger',
            'keterangan' => 'Menunggu antrean pemasangan modul RAM',
            'status' => TransaksiModel::STATUS_MENUNGGU,
            'biaya' => 960000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => $svcPick(5),
            'jenis_sparepart' => $partPick(3),
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-004',
            'id_pelanggan' => '17122003',
            'tanggal_masuk' => $d(3),
            'nama_barang' => 'Laptop',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Fadli',
            'alamat' => 'Jl. Pajajaran No. 42, Bogor',
            'no_hp' => '08222222221',
            'keluhan' => 'Beberapa tombol keyboard tidak berfungsi',
            'kelengkapan' => 'Unit Laptop',
            'keterangan' => 'Keyboard baru terpasang, tahap uji fungsi seluruh tombol',
            'status' => TransaksiModel::STATUS_DIKERJAKAN,
            'biaya' => 275000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => $svcPick(8),
            'jenis_sparepart' => null,
            'biaya_tambah' => 100000,
        ],
        [
            'invoice' => 'INV-DEMO-005',
            'id_pelanggan' => '17122003',
            'tanggal_masuk' => $d(4),
            'nama_barang' => 'PC',
            'estimasi' => '1 Hari',
            'nama_pemilik' => 'Fadli',
            'alamat' => 'Jl. Pajajaran No. 42, Bogor',
            'no_hp' => '08222222221',
            'keluhan' => 'Pemasangan SSD 512GB SATA III + migrasi OS',
            'kelengkapan' => 'CPU + Kabel Power',
            'keterangan' => 'Migrasi OS sukses 100%, booting < 10 detik, siap diambil',
            'status' => TransaksiModel::STATUS_SIAP_DIAMBIL,
            'biaya' => 600000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => $svcPick(6),
            'jenis_sparepart' => $partPick(1),
            'biaya_tambah' => 0,
        ],

        // --- Riwayat Selesai (Diterima) untuk Fadli (17122003): 4 item ---
        [
            'invoice' => 'INV-DEMO-006',
            'id_pelanggan' => '17122003',
            'tanggal_masuk' => $d(10),
            'nama_barang' => 'Laptop',
            'estimasi' => '1 Hari',
            'nama_pemilik' => 'Fadli',
            'alamat' => 'Jl. Pajajaran No. 42, Bogor',
            'no_hp' => '08222222221',
            'keluhan' => 'Terkena adware dan browser sering pop-up',
            'kelengkapan' => 'Unit Laptop + Charger',
            'keterangan' => 'Malware dibersihkan tuntas dan startup dioptimasi',
            'status' => TransaksiModel::STATUS_DITERIMA,
            'biaya' => 200000,
            'tanggal_selesai' => $d(9),
            'nama_pengambil' => 'Fadli',
            'jenis_layanan' => $svcPick(1),
            'jenis_sparepart' => null,
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-007',
            'id_pelanggan' => '17122003',
            'tanggal_masuk' => $d(18),
            'nama_barang' => 'Laptop',
            'estimasi' => '1 Hari',
            'nama_pemilik' => 'Fadli',
            'alamat' => 'Jl. Pajajaran No. 42, Bogor',
            'no_hp' => '08222222221',
            'keluhan' => 'Lupa password login Windows',
            'kelengkapan' => 'Unit Laptop',
            'keterangan' => 'Password berhasil direset tanpa kehilangan data',
            'status' => TransaksiModel::STATUS_DITERIMA,
            'biaya' => 75000,
            'tanggal_selesai' => $d(17),
            'nama_pengambil' => 'Fadli',
            'jenis_layanan' => $svcPick(2),
            'jenis_sparepart' => null,
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-008',
            'id_pelanggan' => '17122003',
            'tanggal_masuk' => $d(24),
            'nama_barang' => 'PC',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Fadli',
            'alamat' => 'Jl. Pajajaran No. 42, Bogor',
            'no_hp' => '08222222221',
            'keluhan' => 'Upgrade SSD 256GB untuk PC kerja',
            'kelengkapan' => 'CPU Only',
            'keterangan' => 'Terpasang rapi dan sudah dites CrystalDiskMark',
            'status' => TransaksiModel::STATUS_DITERIMA,
            'biaya' => 400000,
            'tanggal_selesai' => $d(22),
            'nama_pengambil' => 'Fadli',
            'jenis_layanan' => $svcPick(6),
            'jenis_sparepart' => $partPick(0),
            'biaya_tambah' => 0,
        ],

        // --- Transaksi pelanggan lain di berbagai status (memperkaya Dashboard Admin, Staff & Laporan) ---
        [
            'invoice' => 'INV-DEMO-009',
            'id_pelanggan' => 'budi_s',
            'tanggal_masuk' => $d(0),
            'nama_barang' => 'PC',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Budi Santoso',
            'alamat' => 'Jl. Raya Bogor KM 24, Jakarta Timur',
            'no_hp' => '081234567801',
            'keluhan' => 'Upgrade VGA RTX 3050 dan cek PSU',
            'kelengkapan' => 'CPU + Dus VGA',
            'keterangan' => 'Reservasi baru masuk, menunggu pengecekan daya PSU',
            'status' => TransaksiModel::STATUS_MENUNGGU,
            'biaya' => 3050000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => $svcPick(4),
            'jenis_sparepart' => $partPick(6),
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-010',
            'id_pelanggan' => 'siti_r',
            'tanggal_masuk' => $d(1),
            'nama_barang' => 'Laptop',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Siti Rahmawati',
            'alamat' => 'Perum Cibubur Indah Blok C4, Jakarta Timur',
            'no_hp' => '081345678902',
            'keluhan' => 'Layar laptop bergaris vertikal setelah terjatuh',
            'kelengkapan' => 'Unit Laptop + Charger + Tas',
            'keterangan' => 'Sedang pemasangan panel IPS baru 14 inch FHD',
            'status' => TransaksiModel::STATUS_DIKERJAKAN,
            'biaya' => 950000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => $svcPick(7),
            'jenis_sparepart' => null,
            'biaya_tambah' => 700000,
        ],
        [
            'invoice' => 'INV-DEMO-011',
            'id_pelanggan' => 'andi_p',
            'tanggal_masuk' => $d(2),
            'nama_barang' => 'PC',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Andi Pratama',
            'alamat' => 'Jl. TB Simatupang No. 19, Jakarta Selatan',
            'no_hp' => '085678901203',
            'keluhan' => 'Upgrade RAM DDR5 32GB & SSD 1TB untuk editing video',
            'kelengkapan' => 'CPU Only',
            'keterangan' => 'Selesai dirakit dan stress-test 2 jam normal, siap diambil',
            'status' => TransaksiModel::STATUS_SIAP_DIAMBIL,
            'biaya' => 1500000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => $svcPick(5),
            'jenis_sparepart' => $partPick(4),
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-012',
            'id_pelanggan' => 'dewi_l',
            'tanggal_masuk' => $d(5),
            'nama_barang' => 'Laptop',
            'estimasi' => '3 Hari',
            'nama_pemilik' => 'Dewi Lestari',
            'alamat' => 'Jl. Kalimalang No. 55, Bekasi',
            'no_hp' => '087712345604',
            'keluhan' => 'Laptop mati total setelah kena tumpahan air',
            'kelengkapan' => 'Unit Laptop + Charger',
            'keterangan' => 'IC Power diganti dan jalur korosi dibersihkan, menyala normal',
            'status' => TransaksiModel::STATUS_DITERIMA,
            'biaya' => 450000,
            'tanggal_selesai' => $d(2),
            'nama_pengambil' => 'Dewi Lestari',
            'jenis_layanan' => $svcPick(11),
            'jenis_sparepart' => null,
            'biaya_tambah' => 100000,
        ],
        [
            'invoice' => 'INV-DEMO-013',
            'id_pelanggan' => 'hendra_w',
            'tanggal_masuk' => $d(6),
            'nama_barang' => 'PC',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Hendra Wijaya',
            'alamat' => 'Jl. Ciracas Raya No. 11, Jakarta Timur',
            'no_hp' => '081923456705',
            'keluhan' => 'Pemasangan VGA GT 1030 2GB untuk PC kasir dual monitor',
            'kelengkapan' => 'CPU Only',
            'keterangan' => 'Driver NVIDIA terpasang, dual display berjalan lancar',
            'status' => TransaksiModel::STATUS_DITERIMA,
            'biaya' => 1250000,
            'tanggal_selesai' => $d(5),
            'nama_pengambil' => 'Hendra Wijaya',
            'jenis_layanan' => $svcPick(4),
            'jenis_sparepart' => $partPick(8),
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-014',
            'id_pelanggan' => 'nadia_p',
            'tanggal_masuk' => $d(7),
            'nama_barang' => 'Laptop',
            'estimasi' => '1 Hari',
            'nama_pemilik' => 'Nadia Putri',
            'alamat' => 'Jl. Lenteng Agung No. 77, Jakarta Selatan',
            'no_hp' => '082134567806',
            'keluhan' => 'Baterai laptop hanya bertahan 15 menit',
            'kelengkapan' => 'Unit Laptop + Charger',
            'keterangan' => 'Baterai OEM baru terpasang dan dikalibrasi',
            'status' => TransaksiModel::STATUS_DITERIMA,
            'biaya' => 475000,
            'tanggal_selesai' => $d(6),
            'nama_pengambil' => 'Nadia Putri',
            'jenis_layanan' => $svcPick(9),
            'jenis_sparepart' => null,
            'biaya_tambah' => 350000,
        ],
        [
            'invoice' => 'INV-DEMO-015',
            'id_pelanggan' => 'nappz',
            'tanggal_masuk' => $d(3),
            'nama_barang' => 'PC',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Rizki',
            'alamat' => 'Jl. Margonda Raya No. 88, Depok',
            'no_hp' => '0888888888',
            'keluhan' => 'Upgrade SSD 1TB + pembersihan debu casing gaming',
            'kelengkapan' => 'CPU Gaming',
            'keterangan' => 'Sedang proses cloning data dari HDD lama ke SSD baru',
            'status' => TransaksiModel::STATUS_DIKERJAKAN,
            'biaya' => 1100000,
            'tanggal_selesai' => '0000-00-00',
            'nama_pengambil' => '',
            'jenis_layanan' => $svcPick(6),
            'jenis_sparepart' => $partPick(2),
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-016',
            'id_pelanggan' => 'budi_s',
            'tanggal_masuk' => $d(12),
            'nama_barang' => 'Laptop',
            'estimasi' => '3 Hari',
            'nama_pemilik' => 'Budi Santoso',
            'alamat' => 'Jl. Raya Bogor KM 24, Jakarta Timur',
            'no_hp' => '081234567801',
            'keluhan' => 'Harddisk eksternal tidak terbaca, butuh recovery file proyek',
            'kelengkapan' => 'HDD Eksternal 1TB + Kabel USB',
            'keterangan' => '98% data berhasil dipulihkan dan disalin ke media baru',
            'status' => TransaksiModel::STATUS_DITERIMA,
            'biaya' => 300000,
            'tanggal_selesai' => $d(9),
            'nama_pengambil' => 'Budi Santoso',
            'jenis_layanan' => $svcPick(10),
            'jenis_sparepart' => null,
            'biaya_tambah' => 0,
        ],
        [
            'invoice' => 'INV-DEMO-017',
            'id_pelanggan' => 'andi_p',
            'tanggal_masuk' => $d(8),
            'nama_barang' => 'PC',
            'estimasi' => '2 Hari',
            'nama_pemilik' => 'Andi Pratama',
            'alamat' => 'Jl. TB Simatupang No. 19, Jakarta Selatan',
            'no_hp' => '085678901203',
            'keluhan' => 'Upgrade RAM DDR5 48GB untuk mesin virtualisasi',
            'kelengkapan' => 'CPU Workstation',
            'keterangan' => 'Memtest86 lulus 0 error, diserahkan ke pemilik',
            'status' => TransaksiModel::STATUS_DITERIMA,
            'biaya' => 2100000,
            'tanggal_selesai' => $d(7),
            'nama_pengambil' => 'Andi Pratama',
            'jenis_layanan' => $svcPick(5),
            'jenis_sparepart' => $partPick(5),
            'biaya_tambah' => 0,
        ],
    ];

    $insTrx = $pdo->prepare(
        'INSERT INTO `transaksi`
            (`invoice`, `id_pelanggan`, `tanggal_masuk`, `nama_barang`, `estimasi`, `nama_pemilik`,
             `alamat`, `no_hp`, `keluhan`, `kelengkapan`, `keterangan`, `status`, `biaya`,
             `tanggal_selesai`, `nama_pengambil`, `jenis_layanan`, `jenis_sparepart`, `biaya_tambah`)
         VALUES
            (:invoice, :id_pelanggan, :tanggal_masuk, :nama_barang, :estimasi, :nama_pemilik,
             :alamat, :no_hp, :keluhan, :kelengkapan, :keterangan, :status, :biaya,
             :tanggal_selesai, :nama_pengambil, :jenis_layanan, :jenis_sparepart, :biaya_tambah)
         ON DUPLICATE KEY UPDATE
            `id_pelanggan` = VALUES(`id_pelanggan`),
            `status` = VALUES(`status`),
            `biaya` = VALUES(`biaya`),
            `jenis_layanan` = VALUES(`jenis_layanan`),
            `jenis_sparepart` = VALUES(`jenis_sparepart`)'
    );

    $chkRiw = $pdo->prepare('SELECT id_riwayat FROM `riwayat` WHERE `no_transaksi` = :inv LIMIT 1');
    $insRiw = $pdo->prepare('INSERT INTO `riwayat` (`no_pelanggan`, `no_transaksi`) VALUES (:pel, :inv)');

    foreach ($transaksiSeeds as $trx) {
        $insTrx->execute($trx);
        $chkRiw->execute(['inv' => $trx['invoice']]);
        if ($chkRiw->fetch() === false) {
            $insRiw->execute([
                'pel' => $trx['id_pelanggan'],
                'inv' => $trx['invoice'],
            ]);
        }
    }

    $pdo->commit();

    // Tampilkan ringkasan jumlah data di DB
    $counts = [
        'admin' => (int) $pdo->query('SELECT COUNT(*) FROM `id_admin`')->fetchColumn(),
        'staff' => (int) $pdo->query('SELECT COUNT(*) FROM `id_staff`')->fetchColumn(),
        'pelanggan' => (int) $pdo->query('SELECT COUNT(*) FROM `pelanggan`')->fetchColumn(),
        'daftar_service' => (int) $pdo->query('SELECT COUNT(*) FROM `daftar_service`')->fetchColumn(),
        'daftar_sparepart' => (int) $pdo->query("SELECT COUNT(*) FROM `daftar` WHERE TRIM(`nama`) != '-'")->fetchColumn(),
        'gambar_banner' => (int) $pdo->query('SELECT COUNT(*) FROM `gambar`')->fetchColumn(),
        'transaksi_total' => (int) $pdo->query('SELECT COUNT(*) FROM `transaksi`')->fetchColumn(),
        'transaksi_aktif' => (int) $pdo->query("SELECT COUNT(*) FROM `transaksi` WHERE `status` != 'Selesai (Diterima)'")->fetchColumn(),
        'transaksi_selesai' => (int) $pdo->query("SELECT COUNT(*) FROM `transaksi` WHERE `status` = 'Selesai (Diterima)'")->fetchColumn(),
    ];

    echo "DEMO_SEED_OK\n";
    foreach ($counts as $k => $v) {
        echo "  - {$k}: {$v}\n";
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, 'SEED_ERROR: ' . $e->getMessage() . "\n");
    exit(1);
}
