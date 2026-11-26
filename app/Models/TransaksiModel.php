<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Model data Transaksi servis (`transaksi`) dengan 4 status baku.
 */
final class TransaksiModel extends BaseModel
{
    public const STATUS_MENUNGGU = 'Menunggu';
    public const STATUS_DIKERJAKAN = 'Dikerjakan';
    public const STATUS_SIAP_DIAMBIL = 'Selesai (Menunggu Diambil)';
    public const STATUS_DITERIMA = 'Selesai (Diterima)';

    /** @var list<string> */
    public const ACTIVE_STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIKERJAKAN,
        self::STATUS_SIAP_DIAMBIL,
    ];

    /** @var list<string> */
    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIKERJAKAN,
        self::STATUS_SIAP_DIAMBIL,
        self::STATUS_DITERIMA,
    ];

    protected string $table = 'transaksi';
    protected string $primaryKey = 'invoice';

    /**
     * @return list<object>
     */
    public function getAktif(?string $status = null): array
    {
        $sql = "SELECT * FROM `transaksi`
                WHERE (`nama_pengambil` = '' OR `nama_pengambil` IS NULL)
                  AND `status` != :status_diterima";
        $params = ['status_diterima' => self::STATUS_DITERIMA];

        if ($status !== null && in_array($status, self::ACTIVE_STATUSES, true)) {
            $sql .= ' AND `status` = :status_filter';
            $params['status_filter'] = $status;
        }

        $sql .= ' ORDER BY `tanggal_masuk` DESC, `invoice` DESC';
        return $this->fetchAll($sql, $params);
    }

    /**
     * @return list<object>
     */
    public function getSelesai(): array
    {
        return $this->fetchAll(
            "SELECT * FROM `transaksi`
             WHERE (`nama_pengambil` != '' AND `nama_pengambil` IS NOT NULL)
                OR `status` = :status_diterima
             ORDER BY `tanggal_selesai` DESC, `invoice` DESC",
            ['status_diterima' => self::STATUS_DITERIMA]
        );
    }

    /**
     * @return list<object>
     */
    public function getByDateRange(string $startDate, string $endDate): array
    {
        return $this->getFiltered(null, $startDate, $endDate);
    }

    /**
     * Filter laporan & transaksi berdasarkan status dan/atau rentang tanggal masuk.
     *
     * @return list<object>
     */
    public function getFiltered(?string $status = null, ?string $startDate = null, ?string $endDate = null): array
    {
        $conditions = [];
        $params = [];

        if ($status !== null && $status !== '' && in_array($status, self::STATUSES, true)) {
            $conditions[] = '`status` = :status';
            $params['status'] = $status;
        }

        if ($startDate !== null && $startDate !== '' && $endDate !== null && $endDate !== '') {
            $conditions[] = '`tanggal_masuk` BETWEEN :start AND :end';
            $params['start'] = $startDate;
            $params['end'] = $endDate;
        }

        $sql = 'SELECT * FROM `transaksi`';
        if (!empty($conditions)) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY `tanggal_masuk` DESC, `invoice` DESC';

        return $this->fetchAll($sql, $params);
    }

    /**
     * Ringkasan KPI jumlah transaksi per status baku dan omzet bulan berjalan.
     *
     * @return array{
     *   menunggu: int,
     *   dikerjakan: int,
     *   siap_diambil: int,
     *   diterima: int,
     *   total_aktif: int,
     *   omzet_selesai: int,
     *   omzet_bulan_ini: int
     * }
     */
    public function getSummaryStats(): array
    {
        $counts = [
            self::STATUS_MENUNGGU => 0,
            self::STATUS_DIKERJAKAN => 0,
            self::STATUS_SIAP_DIAMBIL => 0,
            self::STATUS_DITERIMA => 0,
        ];

        $rows = $this->fetchAll('SELECT `status`, COUNT(*) AS total FROM `transaksi` GROUP BY `status`');
        foreach ($rows as $row) {
            $st = (string) ($row->status ?? '');
            if (array_key_exists($st, $counts)) {
                $counts[$st] = (int) $row->total;
            }
        }

        $omzetSelesaiRow = $this->fetchOne(
            'SELECT COALESCE(SUM(`biaya`), 0) AS total FROM `transaksi` WHERE `status` = :st',
            ['st' => self::STATUS_DITERIMA]
        );
        $omzetBulanRow = $this->fetchOne(
            'SELECT COALESCE(SUM(`biaya`), 0) AS total FROM `transaksi`
             WHERE `status` = :st
               AND YEAR(`tanggal_masuk`) = YEAR(CURDATE())
               AND MONTH(`tanggal_masuk`) = MONTH(CURDATE())',
            ['st' => self::STATUS_DITERIMA]
        );

        return [
            'menunggu' => $counts[self::STATUS_MENUNGGU],
            'dikerjakan' => $counts[self::STATUS_DIKERJAKAN],
            'siap_diambil' => $counts[self::STATUS_SIAP_DIAMBIL],
            'diterima' => $counts[self::STATUS_DITERIMA],
            'total_aktif' => $counts[self::STATUS_MENUNGGU] + $counts[self::STATUS_DIKERJAKAN] + $counts[self::STATUS_SIAP_DIAMBIL],
            'omzet_selesai' => (int) ($omzetSelesaiRow->total ?? 0),
            'omzet_bulan_ini' => (int) ($omzetBulanRow->total ?? 0),
        ];
    }

    /**
     * Mengambil detail transaksi lengkap beserta nama layanan & sparepart dari katalog.
     */
    public function findDetailWithCatalog(string $invoice): ?object
    {
        return $this->fetchOne(
            'SELECT t.*,
                    ds.`keterangan` AS `nama_layanan`,
                    ds.`harga_jasa` AS `harga_layanan`,
                    d.`nama` AS `nama_sparepart`,
                    d.`harga` AS `harga_sparepart`
             FROM `transaksi` t
             LEFT JOIN `daftar_service` ds ON ds.`id` = t.`jenis_layanan`
             LEFT JOIN `daftar` d ON d.`id` = t.`jenis_sparepart`
             WHERE t.`invoice` = :invoice
             LIMIT 1',
            ['invoice' => $invoice]
        );
    }

    public function countByInvoicePrefix(string $prefix): int
    {
        $row = $this->fetchOne(
            'SELECT COUNT(*) AS total FROM `transaksi` WHERE `invoice` LIKE :prefix',
            ['prefix' => $prefix . '%']
        );
        return $row !== null ? (int) $row->total : 0;
    }

    /**
     * @param array{
     *   invoice: string,
     *   id_pelanggan?: string|null,
     *   nama_barang: string,
     *   estimasi: string,
     *   nama_pemilik: string,
     *   alamat: string,
     *   no_hp: string,
     *   keluhan: string,
     *   kelengkapan: string,
     *   keterangan: string,
     *   status: string,
     *   biaya: int,
     *   jenis_layanan?: int|null,
     *   jenis_sparepart?: int|null,
     *   biaya_tambah?: int
     * } $data
     */
    public function create(array $data): bool
    {
        $jenisLayanan = isset($data['jenis_layanan']) && (int) $data['jenis_layanan'] > 0
            ? (int) $data['jenis_layanan']
            : null;
        $jenisSparepart = isset($data['jenis_sparepart']) && (int) $data['jenis_sparepart'] > 0
            ? (int) $data['jenis_sparepart']
            : null;

        return $this->execute(
            "INSERT INTO `transaksi` (
                `invoice`, `id_pelanggan`, `tanggal_masuk`, `nama_barang`, `estimasi`,
                `nama_pemilik`, `alamat`, `no_hp`, `keluhan`, `kelengkapan`,
                `keterangan`, `status`, `biaya`, `tanggal_selesai`, `nama_pengambil`,
                `jenis_layanan`, `jenis_sparepart`, `biaya_tambah`
            ) VALUES (
                :invoice, :id_pelanggan, CURDATE(), :nama_barang, :estimasi,
                :nama_pemilik, :alamat, :no_hp, :keluhan, :kelengkapan,
                :keterangan, :status, :biaya, '0000-00-00', '',
                :jenis_layanan, :jenis_sparepart, :biaya_tambah
            )",
            [
                'invoice' => $data['invoice'],
                'id_pelanggan' => $data['id_pelanggan'] ?? null,
                'nama_barang' => $data['nama_barang'],
                'estimasi' => $data['estimasi'],
                'nama_pemilik' => $data['nama_pemilik'],
                'alamat' => $data['alamat'],
                'no_hp' => $data['no_hp'],
                'keluhan' => $data['keluhan'],
                'kelengkapan' => $data['kelengkapan'],
                'keterangan' => $data['keterangan'],
                'status' => $data['status'],
                'biaya' => (int) $data['biaya'],
                'jenis_layanan' => $jenisLayanan,
                'jenis_sparepart' => $jenisSparepart,
                'biaya_tambah' => (int) ($data['biaya_tambah'] ?? 0),
            ]
        );
    }

    public function updateProgress(
        string $invoice,
        string $status,
        int $biaya,
        int $biayaTambah,
        string $keterangan,
        string $estimasi
    ): bool {
        return $this->execute(
            'UPDATE `transaksi`
             SET `status` = :status,
                 `biaya` = :biaya,
                 `biaya_tambah` = :biaya_tambah,
                 `keterangan` = :keterangan,
                 `estimasi` = :estimasi
             WHERE `invoice` = :invoice',
            [
                'invoice' => $invoice,
                'status' => $status,
                'biaya' => $biaya,
                'biaya_tambah' => $biayaTambah,
                'keterangan' => $keterangan,
                'estimasi' => $estimasi,
            ]
        );
    }

    public function markTaken(string $invoice, string $namaPengambil): bool
    {
        return $this->execute(
            "UPDATE `transaksi`
             SET `tanggal_selesai` = CURDATE(),
                 `nama_pengambil` = :nama_pengambil,
                 `status` = :status_diterima
             WHERE `invoice` = :invoice",
            [
                'invoice' => $invoice,
                'nama_pengambil' => $namaPengambil,
                'status_diterima' => self::STATUS_DITERIMA,
            ]
        );
    }
}
