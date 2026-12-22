<?php

use App\Libraries\AturanCutiService;
use App\Models\PegawaiModel;
use PHPUnit\Framework\TestCase;

final class AturanCutiServiceTest extends TestCase
{
    private AturanCutiService $service;

    protected function setUp(): void
    {
        $pegawaiModel = new class extends PegawaiModel {
            public function __construct()
            {
                // Hindari koneksi DB pada unit test murni
            }
        };

        $this->service = new AturanCutiService($pegawaiModel);
    }

    public function testHitungHariKerjaMelewatiAkhirPekanDanHariLibur(): void
    {
        // 2026-12-18 (Jumat) s/d 2026-12-22 (Selasa): Jumat, Senin, Selasa = 3 hari kerja; kurangi 1 libur (21 Des) = 2 hari kerja
        $hari = $this->service->hitungHariKerja('2026-12-18', '2026-12-22', ['2026-12-21']);
        $this->assertSame(2, $hari);
    }

    public function testTolakCutiTahunanJikaHanyaAkhirPekanAtauLibur(): void
    {
        $pegawai = [
            'tanggal_mulai_kerja' => '2020-01-01',
            'masa_kerja'          => '6 Tahun 0 Bulan',
            'sisa_cuti_n_2'       => 0,
            'sisa_cuti_n_1'       => 0,
            'sisa_cuti_n'         => 12,
        ];

        // 2026-12-19 (Sabtu) s/d 2026-12-20 (Minggu)
        $result = $this->service->validasiPengajuan($pegawai, [
            'jenis_cuti'       => 'Cuti Tahunan',
            'alasan_cuti'      => 'Keperluan keluarga',
            'lama_cuti'        => 2,
            'satuan_lama_cuti' => 'Hari',
            'tanggal_mulai'    => '2026-12-19',
            'tanggal_selesai'  => '2026-12-20',
        ], ['cuti_bersama_potong_tahunan' => 0]);

        $this->assertFalse($result['valid']);
    }

    public function testTerimaCutiTahunanSesuaiHariKerjaDanKuota(): void
    {
        $pegawai = [
            'tanggal_mulai_kerja' => '2020-01-01',
            'masa_kerja'          => '6 Tahun 0 Bulan',
            'sisa_cuti_n_2'       => 2,
            'sisa_cuti_n_1'       => 0,
            'sisa_cuti_n'         => 10,
        ];

        // 2026-12-18 (Jumat) s/d 2026-12-22 (Selasa) dengan libur 21 Des = 2 hari kerja
        $result = $this->service->validasiPengajuan($pegawai, [
            'jenis_cuti'       => 'Cuti Tahunan',
            'alasan_cuti'      => 'Acara keluarga di luar kota',
            'lama_cuti'        => 2,
            'satuan_lama_cuti' => 'Hari',
            'tanggal_mulai'    => '2026-12-18',
            'tanggal_selesai'  => '2026-12-22',
        ], ['cuti_bersama_potong_tahunan' => 0], null, false, ['2026-12-21'], 0, null);

        $this->assertTrue($result['valid']);
        $this->assertTrue($result['memotong_tahunan']);
        $this->assertSame(2, $result['hari_potong']);
    }

    public function testTolakJikaMelebihiSaldoEfektifSetelahPendingQuota(): void
    {
        $pegawai = [
            'tanggal_mulai_kerja' => '2020-01-01',
            'masa_kerja'          => '6 Tahun 0 Bulan',
            'sisa_cuti_n_2'       => 0,
            'sisa_cuti_n_1'       => 0,
            'sisa_cuti_n'         => 5,
        ];

        // Saldo 5, sedang antri 3 -> tersisa efektif 2, minta 3 (14-16 Des 2026 = Sen-Rab = 3 hari kerja) -> harus ditolak
        $result = $this->service->validasiPengajuan($pegawai, [
            'jenis_cuti'       => 'Cuti Tahunan',
            'alasan_cuti'      => 'Keperluan pribadi',
            'lama_cuti'        => 3,
            'satuan_lama_cuti' => 'Hari',
            'tanggal_mulai'    => '2026-12-14',
            'tanggal_selesai'  => '2026-12-16',
        ], ['cuti_bersama_potong_tahunan' => 0], null, false, [], 3, null);

        $this->assertFalse($result['valid']);
    }

    public function testTolakJikaTanggalOverlapDenganPengajuanLain(): void
    {
        $pegawai = [
            'tanggal_mulai_kerja' => '2020-01-01',
            'masa_kerja'          => '6 Tahun 0 Bulan',
            'sisa_cuti_n_2'       => 0,
            'sisa_cuti_n_1'       => 0,
            'sisa_cuti_n'         => 12,
        ];

        $overlap = [
            'jenis_cuti'      => 'Cuti Tahunan',
            'tanggal_mulai'   => '2026-12-14',
            'tanggal_selesai' => '2026-12-16',
            'status_akhir'    => 'Disetujui',
        ];

        $result = $this->service->validasiPengajuan($pegawai, [
            'jenis_cuti'       => 'Cuti Tahunan',
            'alasan_cuti'      => 'Keperluan pribadi',
            'lama_cuti'        => 2,
            'satuan_lama_cuti' => 'Hari',
            'tanggal_mulai'    => '2026-12-15',
            'tanggal_selesai'  => '2026-12-16',
        ], ['cuti_bersama_potong_tahunan' => 0], null, false, [], 0, $overlap);

        $this->assertFalse($result['valid']);
    }

    public function testTolakCutiTahunanJikaSudahAmbilCutiBesarTahunYangSama(): void
    {
        $pegawai = [
            'tanggal_mulai_kerja' => '2018-01-01',
            'masa_kerja'          => '8 Tahun 0 Bulan',
            'sisa_cuti_n_2'       => 0,
            'sisa_cuti_n_1'       => 0,
            'sisa_cuti_n'         => 12,
        ];

        $result = $this->service->validasiPengajuan($pegawai, [
            'jenis_cuti'       => 'Cuti Tahunan',
            'alasan_cuti'      => 'Keperluan pribadi',
            'lama_cuti'        => 2,
            'satuan_lama_cuti' => 'Hari',
            'tanggal_mulai'    => '2026-12-14',
            'tanggal_selesai'  => '2026-12-15',
        ], ['cuti_bersama_potong_tahunan' => 0], null, false, [], 0, null, true);

        $this->assertFalse($result['valid']);
    }
}
