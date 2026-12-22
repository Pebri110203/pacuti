<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Cetak Formulir Permintaan dan Pemberian Cuti') ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #e9ecea;
            font-family: 'Times New Roman', Times, serif;
            color: #000000;
            font-size: 8.5pt;
            line-height: 1.18;
        }

        .print-toolbar {
            position: fixed;
            top: 16px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 9999;
        }

        .no-print,
        .no-print-back {
            border: none;
            padding: 10px 18px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.18);
            text-decoration: none;
            color: #ffffff;
        }

        .no-print {
            background: #155724;
        }

        .no-print-back {
            background: #5c636a;
        }

        .print-page {
            width: 210mm;
            min-height: 297mm;
            margin: 16px auto;
            padding: 7mm 12mm;
            background: #ffffff;
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.14);
        }

        .header-lampiran {
            text-align: left;
            font-size: 7pt;
            line-height: 1.15;
            margin-bottom: 3px;
        }

        .tujuan-surat {
            text-align: right;
            font-size: 8.5pt;
            margin-bottom: 4px;
            line-height: 1.2;
        }

        .judul-formulir {
            text-align: center;
            font-weight: bold;
            font-size: 10.5pt;
            text-decoration: underline;
            margin-bottom: 2px;
            letter-spacing: 0.4px;
        }

        .nomor-surat {
            text-align: center;
            font-weight: bold;
            font-size: 8.8pt;
            margin-bottom: 5px;
        }

        .romawi-header {
            font-weight: bold;
            font-size: 8.5pt;
            margin-top: 4px;
            margin-bottom: 2px;
        }

        table.tbl-cuti {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
            table-layout: fixed;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        table.tbl-cuti th,
        table.tbl-cuti td {
            border: 1px solid #000000;
            padding: 2.5px 5px;
            font-size: 8pt;
            line-height: 1.18;
            vertical-align: middle;
            word-wrap: break-word;
        }

        table.tbl-cuti th {
            text-align: center;
            font-weight: bold;
            background-color: #f5f5f5;
        }

        .paraf-cell {
            text-align: center;
            vertical-align: bottom !important;
            padding: 3px 5px !important;
        }

        .paraf-label {
            font-size: 7.2pt;
            color: #444444;
            border-top: 1px dotted #666666;
            padding-top: 2px;
        }

        .ttd-cell {
            text-align: center;
            vertical-align: top !important;
            padding: 3px 5px !important;
        }

        .ttd-space {
            height: 26px;
        }

        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .checked-box { font-weight: bold; font-size: 8.5pt; font-family: monospace; }

        @media print {
            html, body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 210mm;
                height: auto;
            }

            .print-toolbar,
            .no-print,
            .no-print-back {
                display: none !important;
            }

            .print-page {
                width: 210mm;
                min-height: 0;
                height: auto;
                margin: 0 !important;
                padding: 7mm 12mm !important;
                box-shadow: none !important;
                page-break-after: avoid;
                break-after: avoid;
            }
        }
    </style>
</head>
<body>

    <div class="print-toolbar no-print">
        <a href="<?= base_url('pengajuan-cuti/show/' . $pengajuan['id']) ?>" class="no-print-back">Kembali</a>
        <button type="button" onclick="window.print()" class="no-print">&#128424; Cetak / Simpan PDF</button>
    </div>

    <div class="print-page">
        <!-- Header Format SE Sekma 13/2019 (Kecil & Rata Kiri) -->
        <div class="header-lampiran">
            LAMPIRAN II<br>
            SURAT EDARAN SEKRETARIS MAHKAMAH AGUNG<br>
            NOMOR 13 TAHUN 2019
        </div>

        <div class="tujuan-surat">
            <div>Pontianak, <?= tanggal_indonesia($pengajuan['created_at']) ?></div>
            <div style="margin-top: 2px;">
                Kepada Yth. Ketua Pengadilan Tinggi Pontianak<br>
                di - Pontianak
            </div>
        </div>

        <div class="judul-formulir">
            FORMULIR PERMINTAAN DAN PEMBERIAN CUTI
        </div>
        <div class="nomor-surat">
            NOMOR: <?= !empty($pengajuan['nomor_surat']) ? esc($pengajuan['nomor_surat']) : '......................................................' ?>
        </div>

        <!-- I. DATA PEGAWAI -->
        <div class="romawi-header">I. DATA PEGAWAI</div>
        <table class="tbl-cuti">
            <tr>
                <td style="width: 16%;" class="fw-bold">Nama</td>
                <td style="width: 34%;"><?= esc($pengajuan['nama_pegawai']) ?></td>
                <td style="width: 16%;" class="fw-bold">NIP</td>
                <td style="width: 34%;"><?= esc($pengajuan['nip_pegawai']) ?></td>
            </tr>
            <tr>
                <td class="fw-bold">Jabatan</td>
                <td><?= esc($pengajuan['jabatan_pegawai']) ?></td>
                <td class="fw-bold">Masa Kerja</td>
                <td><?= esc($pengajuan['masa_kerja_pegawai']) ?></td>
            </tr>
            <tr>
                <td class="fw-bold">Golongan / Ruang</td>
                <td><?= esc($pengajuan['golongan_pegawai']) ?></td>
                <td class="fw-bold">Unit Kerja</td>
                <td><?= esc($pengajuan['unit_kerja_pegawai']) ?></td>
            </tr>
        </table>

        <!-- II. JENIS CUTI YANG DIAMBIL -->
        <div class="romawi-header">II. JENIS CUTI YANG DIAMBIL</div>
        <table class="tbl-cuti">
            <tr>
                <td style="width: 50%;">
                    <span class="checked-box"><?= ($pengajuan['jenis_cuti'] === 'Cuti Tahunan') ? '[v]' : '[ ]' ?></span> 1. Cuti Tahunan
                </td>
                <td style="width: 50%;">
                    <span class="checked-box"><?= ($pengajuan['jenis_cuti'] === 'Cuti Besar') ? '[v]' : '[ ]' ?></span> 2. Cuti Besar
                </td>
            </tr>
            <tr>
                <td>
                    <span class="checked-box"><?= ($pengajuan['jenis_cuti'] === 'Cuti Sakit') ? '[v]' : '[ ]' ?></span> 3. Cuti Sakit
                </td>
                <td>
                    <span class="checked-box"><?= ($pengajuan['jenis_cuti'] === 'Cuti Melahirkan') ? '[v]' : '[ ]' ?></span> 4. Cuti Melahirkan
                </td>
            </tr>
            <tr>
                <td>
                    <span class="checked-box"><?= ($pengajuan['jenis_cuti'] === 'Cuti Karena Alasan Penting') ? '[v]' : '[ ]' ?></span> 5. Cuti Karena Alasan Penting
                </td>
                <td>
                    <span class="checked-box"><?= ($pengajuan['jenis_cuti'] === 'Cuti Bersama') ? '[v]' : '[ ]' ?></span> 6. Cuti Bersama
                </td>
            </tr>
            <tr>
                <td>
                    <span class="checked-box"><?= ($pengajuan['jenis_cuti'] === 'Cuti Di Luar Tanggungan Negara') ? '[v]' : '[ ]' ?></span> 7. Cuti Di Luar Tanggungan Negara
                </td>
                <td style="font-size: 8pt; color: #333;">
                    <?php if ($pengajuan['jenis_cuti'] === 'Cuti Bersama'): ?>
                        <?php
                            $potongBersama = ($pengajuan['kebijakan_cuti_bersama_potong'] ?? null) !== null
                                ? !empty($pengajuan['kebijakan_cuti_bersama_potong'])
                                : (!empty($pengajuan['memotong_cuti_tahunan']) || ($pengajuan['status_akhir'] === 'Diajukan' && !empty($settings['cuti_bersama_potong_tahunan'])));
                        ?>
                        Kebijakan: <?= $potongBersama ? 'Memotong Cuti Tahunan' : 'Tidak Memotong Cuti Tahunan' ?>
                    <?php elseif ($pengajuan['jenis_cuti'] === 'Cuti Di Luar Tanggungan Negara'): ?>
                        Catatan: Tercatat Khusus Riwayat CLTN
                    <?php else: ?>
                        &nbsp;
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <!-- III. ALASAN CUTI -->
        <div class="romawi-header">III. ALASAN CUTI</div>
        <table class="tbl-cuti">
            <tr>
                <td style="padding: 5px 6px;">
                    <?= nl2br(esc($pengajuan['alasan_cuti'])) ?>
                    <?php if ($pengajuan['jenis_cuti'] === 'Cuti Sakit'): ?>
                        <?php if (!empty($pengajuan['keterangan_medis'])): ?>
                            <div style="margin-top: 4px; font-size: 8.3pt;">
                                <strong>Keterangan Medis:</strong> <?= nl2br(esc($pengajuan['keterangan_medis'])) ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($pengajuan['lampiran_surat_dokter'])): ?>
                            <div style="margin-top: 2px; font-size: 8.3pt;">
                                <strong>Lampiran:</strong> Surat Keterangan Dokter (Terlampir)
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <!-- IV. LAMANYA CUTI -->
        <div class="romawi-header">IV. LAMANYA CUTI</div>
        <table class="tbl-cuti">
            <tr>
                <td style="width: 15%;" class="fw-bold">Selama</td>
                <td style="width: 35%;"><?= esc($pengajuan['lama_cuti']) ?> <?= esc($pengajuan['satuan_lama_cuti']) ?></td>
                <td style="width: 18%;" class="fw-bold">Mulai Tanggal</td>
                <td style="width: 32%;">
                    <?= date('d-m-Y', strtotime($pengajuan['tanggal_mulai'])) ?> s/d <?= date('d-m-Y', strtotime($pengajuan['tanggal_selesai'])) ?>
                </td>
            </tr>
        </table>

        <!-- V. CATATAN CUTI -->
        <?php
            $durasiTeks = esc($pengajuan['lama_cuti'] . ' ' . $pengajuan['satuan_lama_cuti']);
            $jenis      = $pengajuan['jenis_cuti'];
        ?>
        <div class="romawi-header">V. CATATAN CUTI</div>
        <table class="tbl-cuti">
            <thead>
                <tr>
                    <th colspan="3" style="width: 42%;">1. CUTI TAHUNAN</th>
                    <th style="width: 30%; text-align: left; padding-left: 6px;">2. CUTI BESAR</th>
                    <th style="width: 12%;" class="text-center"><?= ($jenis === 'Cuti Besar') ? $durasiTeks : '-' ?></th>
                    <th style="width: 16%;" class="text-center">Paraf</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="width: 10%;">Tahun</th>
                    <th style="width: 11%;">Sisa</th>
                    <th style="width: 21%;">Keterangan</th>
                    <td>3. CUTI SAKIT</td>
                    <td class="text-center"><?= ($jenis === 'Cuti Sakit') ? $durasiTeks : '-' ?></td>
                    <td rowspan="6" class="paraf-cell">
                        <div class="paraf-label">Petugas Cuti</div>
                    </td>
                </tr>
                <tr>
                    <td class="text-center">N-2</td>
                    <td class="text-center"><?= (int) $pengajuan['sisa_n_2'] ?> Hari</td>
                    <td>Sisa Cuti</td>
                    <td>4. CUTI MELAHIRKAN</td>
                    <td class="text-center"><?= ($jenis === 'Cuti Melahirkan') ? $durasiTeks : '-' ?></td>
                </tr>
                <tr>
                    <td class="text-center">N-1</td>
                    <td class="text-center"><?= (int) $pengajuan['sisa_n_1'] ?> Hari</td>
                    <td>Sisa Cuti</td>
                    <td>5. CUTI KARENA ALASAN PENTING</td>
                    <td class="text-center"><?= ($jenis === 'Cuti Karena Alasan Penting') ? $durasiTeks : '-' ?></td>
                </tr>
                <tr>
                    <td class="text-center">N</td>
                    <td class="text-center"><?= (int) $pengajuan['sisa_n'] ?> Hari</td>
                    <td>Tahun Berjalan</td>
                    <td>6. CUTI BERSAMA</td>
                    <td class="text-center"><?= ($jenis === 'Cuti Bersama') ? $durasiTeks : '-' ?></td>
                </tr>
                <tr>
                    <td class="text-center fw-bold">TOTAL</td>
                    <td class="text-center fw-bold"><?= (int) $pengajuan['catatan_cuti_tahunan_sisa'] ?> Hari</td>
                    <td>Saldo Saat Pengajuan</td>
                    <td>7. CUTI DI LUAR TANGGUNGAN NEGARA</td>
                    <td class="text-center"><?= ($jenis === 'Cuti Di Luar Tanggungan Negara') ? $durasiTeks : '-' ?></td>
                </tr>
                <tr>
                    <td colspan="5" style="font-size: 8.3pt;">
                        <strong>Keterangan Lainnya:</strong> <?= !empty($pengajuan['keterangan_cuti_lainnya']) ? esc($pengajuan['keterangan_cuti_lainnya']) : '-' ?>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- VI. ALAMAT SELAMA MENJALANKAN CUTI -->
        <div class="romawi-header">VI. ALAMAT SELAMA MENJALANKAN CUTI</div>
        <table class="tbl-cuti">
            <tr>
                <td style="width: 58%; vertical-align: top;">
                    <?= nl2br(esc($pengajuan['alamat_selama_cuti'])) ?>
                    <div style="margin-top: 4px;">
                        <strong>TELP:</strong> <?= esc($pengajuan['nomor_telepon']) ?>
                    </div>
                </td>
                <td style="width: 42%;" class="ttd-cell">
                    Pontianak, <?= tanggal_indonesia($pengajuan['created_at']) ?><br>
                    Hormat saya,
                    <div class="ttd-space"></div>
                    <strong><u><?= esc($pengajuan['nama_pegawai']) ?></u></strong><br>
                    NIP. <?= esc($pengajuan['nip_pegawai']) ?>
                </td>
            </tr>
        </table>

        <?php
            $ketuaJabatan = $ketua['jabatan'] ?? 'Ketua Pengadilan Tinggi Pontianak';
            $ketuaNama    = $ketua['nama'] ?? '-';
            $ketuaNip     = $ketua['nip'] ?? '-';
        ?>

        <!-- VII. PERTIMBANGAN ATASAN LANGSUNG -->
        <?php $statAtasan = $pengajuan['status_atasan_langsung'] ?? 'Menunggu'; ?>
        <div class="romawi-header">VII. PERTIMBANGAN ATASAN LANGSUNG**</div>
        <table class="tbl-cuti">
            <tr>
                <th style="width: 25%;">DISETUJUI</th>
                <th style="width: 25%;">PERUBAHAN</th>
                <th style="width: 25%;">DITANGGUHKAN</th>
                <th style="width: 25%;">TIDAK DISETUJUI</th>
            </tr>
            <tr class="text-center">
                <td class="checked-box"><?= ($statAtasan === 'Disetujui') ? '[v]' : '&nbsp;' ?></td>
                <td class="checked-box"><?= ($statAtasan === 'Perubahan') ? '[v]' : '&nbsp;' ?></td>
                <td class="checked-box"><?= ($statAtasan === 'Ditangguhkan') ? '[v]' : '&nbsp;' ?></td>
                <td class="checked-box"><?= ($statAtasan === 'Tidak Disetujui') ? '[v]' : '&nbsp;' ?></td>
            </tr>
            <tr>
                <td colspan="3" style="vertical-align: top;">
                    <strong>Catatan:</strong><br>
                    <?= !empty($pengajuan['catatan_atasan_langsung']) ? nl2br(esc($pengajuan['catatan_atasan_langsung'])) : '-' ?>
                </td>
                <td class="ttd-cell">
                    <?= !empty($pengajuan['jabatan_atasan']) ? esc($pengajuan['jabatan_atasan']) . ',' : 'Atasan Langsung,' ?>
                    <div class="ttd-space"></div>
                    <strong><u><?= esc($pengajuan['nama_atasan'] ?? '-') ?></u></strong><br>
                    NIP. <?= esc($pengajuan['nip_atasan'] ?? '-') ?>
                </td>
            </tr>
        </table>

        <!-- VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI -->
        <div class="romawi-header">VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI</div>
        <table class="tbl-cuti">
            <tr>
                <th style="width: 25%;">DISETUJUI</th>
                <th style="width: 25%;">PERUBAHAN</th>
                <th style="width: 25%;">DITANGGUHKAN</th>
                <th style="width: 25%;">TIDAK DISETUJUI</th>
            </tr>
            <tr class="text-center">
                <td class="checked-box">&nbsp;</td>
                <td class="checked-box">&nbsp;</td>
                <td class="checked-box">&nbsp;</td>
                <td class="checked-box">&nbsp;</td>
            </tr>
            <tr>
                <td colspan="3" style="vertical-align: top;">
                    <strong>Catatan:</strong><br>
                    -
                </td>
                <td class="ttd-cell">
                    <?= esc($ketuaJabatan) ?>,
                    <div class="ttd-space"></div>
                    <strong><u><?= esc($ketuaNama) ?></u></strong><br>
                    NIP. <?= esc($ketuaNip) ?>
                </td>
            </tr>
        </table>
    </div>

    <script>
        (function () {
            const page = document.querySelector('.print-page');
            if (!page) return;

            function fitToSinglePage() {
                page.style.zoom = '';
                // 296mm pada 96dpi ~ 1118px; sisakan margin aman agar tidak pernah meluber ke halaman 2
                const maxHeightPx = 1095;
                const actualHeight = page.scrollHeight;
                if (actualHeight > maxHeightPx) {
                    const ratio = Math.max(0.7, Math.min(1, (maxHeightPx / actualHeight) * 0.985));
                    page.style.zoom = ratio.toFixed(4);
                }
            }

            window.addEventListener('beforeprint', fitToSinglePage);
            window.addEventListener('afterprint', function () {
                page.style.zoom = '';
            });
        })();
    </script>

</body>
</html>
