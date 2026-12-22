<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-11">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
            <a href="<?= base_url('pengajuan-cuti') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('pengajuan-cuti/cetak/' . $pengajuan['id']) ?>" target="_blank" class="btn btn-dark">
                    <i class="bi bi-printer me-1"></i> Cetak Formulir
                </a>
                <?php if (!empty($canEdit)): ?>
                    <a href="<?= base_url('pengajuan-cuti/edit/' . $pengajuan['id']) ?>" class="btn btn-outline-primary">
                        <i class="bi bi-pencil-square me-1"></i> Edit
                    </a>
                <?php endif; ?>
                <?php if (!empty($canDelete)): ?>
                    <button type="button"
                        class="btn btn-outline-danger btn-hapus-cuti"
                        data-bs-toggle="modal"
                        data-bs-target="#modalHapusCuti"
                        data-id="<?= (int) $pengajuan['id'] ?>"
                        data-nama="<?= esc($pengajuan['nama_pegawai']) ?>"
                        data-jenis="<?= esc($pengajuan['jenis_cuti']) ?>"
                        data-durasi="<?= esc($pengajuan['lama_cuti'] . ' ' . $pengajuan['satuan_lama_cuti']) ?>"
                        data-potong="<?= (int) ($pengajuan['potong_total'] ?? 0) ?>">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                <?php endif; ?>
                <?php if (!empty($canVerify)): ?>
                    <a href="<?= base_url('pengajuan-cuti/pertimbangan/' . $pengajuan['id']) ?>" class="btn btn-primary">
                        <i class="bi bi-check2-square me-1"></i> Verifikasi Atasan
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card card-ma p-4 p-md-5 form-lampiran mb-5">

            <!-- Kop Surat Resmi Pengadilan Tinggi Pontianak (Centered) -->
            <div class="text-center mb-2">
                <div class="fw-bold fs-5 text-uppercase" style="letter-spacing: 0.5px;">PENGADILAN TINGGI PONTIANAK</div>
                <div class="fw-bold text-success text-uppercase" style="font-size: 0.95rem;">PELAYANAN &amp; ADMINISTRASI CUTI</div>
                <div class="small text-muted">Jl. Jenderal Ahmad Yani No. 12, Pontianak, Kalimantan Barat 78124 | Laman: www.pt-pontianak.go.id</div>
                <hr style="border-top: 2px solid #000; border-bottom: 1px solid #000; height: 3px; margin: 8px 0 6px 0;">
            </div>
            <!-- Header Lampiran II (Kecil & Rata Kiri) -->
            <div class="text-start mb-3" style="font-size: 0.72rem; line-height: 1.25;">
                <div>LAMPIRAN II</div>
                <div>SURAT EDARAN SEKRETARIS MAHKAMAH AGUNG</div>
                <div>NOMOR 13 TAHUN 2019</div>
            </div>
            <div class="text-end mb-4">
                <div>Pontianak, <?= tanggal_indonesia($pengajuan['created_at']) ?></div>
                <div class="mt-2">
                    Kepada Yth. Ketua Pengadilan Tinggi Pontianak<br>
                    di - Pontianak
                </div>
            </div>

            <div class="text-center mb-4">
                <h5 class="fw-bold mb-1 text-uppercase text-decoration-underline">FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</h5>
                <div class="small text-muted">
                    Status Berkas: <strong class="text-dark"><?= esc($pengajuan['status_akhir']) ?></strong>
                    <?php if (!empty($pengajuan['nomor_surat'])): ?>
                        | Nomor Surat: <strong class="text-dark"><?= esc($pengajuan['nomor_surat']) ?></strong>
                    <?php endif; ?>
                </div>
                <?php if ($pengajuan['jenis_cuti'] === 'Cuti Di Luar Tanggungan Negara'): ?>
                    <span class="badge bg-dark mt-2">Tercatat Khusus pada Riwayat CLTN Pegawai (<?= count($riwayatCltn) ?> Riwayat CLTN)</span>
                <?php endif; ?>
            </div>

            <!-- I. DATA PEGAWAI -->
            <div class="form-romawi-title mb-2">I. DATA PEGAWAI</div>
            <div class="table-responsive mb-4">
                <table class="table-form-bordered">
                    <tbody>
                        <tr>
                            <td style="width: 18%;" class="fw-bold bg-light">Nama</td>
                            <td style="width: 32%;"><?= esc($pengajuan['nama_pegawai']) ?></td>
                            <td style="width: 18%;" class="fw-bold bg-light">NIP</td>
                            <td style="width: 32%;"><?= esc($pengajuan['nip_pegawai']) ?></td>
                        </tr>
                        <tr>
                            <td class="fw-bold bg-light">Jabatan</td>
                            <td><?= esc($pengajuan['jabatan_pegawai']) ?></td>
                            <td class="fw-bold bg-light">Masa Kerja</td>
                            <td><?= esc($pengajuan['masa_kerja_pegawai']) ?></td>
                        </tr>
                        <tr>
                            <td class="fw-bold bg-light">Golongan / Ruang</td>
                            <td><?= esc($pengajuan['golongan_pegawai']) ?></td>
                            <td class="fw-bold bg-light">Unit Kerja</td>
                            <td><?= esc($pengajuan['unit_kerja_pegawai']) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- II. JENIS CUTI YANG DIAMBIL -->
            <div class="form-romawi-title mb-2">II. JENIS CUTI YANG DIAMBIL</div>
            <div class="table-responsive mb-4">
                <table class="table-form-bordered">
                    <tbody>
                        <tr>
                            <td style="width: 50%;" class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Tahunan') ? 'bg-success-subtle fw-bold' : '' ?>">
                                <?= ($pengajuan['jenis_cuti'] === 'Cuti Tahunan') ? '&#9745;' : '&#9744;' ?> 1. Cuti Tahunan
                            </td>
                            <td style="width: 50%;" class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Besar') ? 'bg-success-subtle fw-bold' : '' ?>">
                                <?= ($pengajuan['jenis_cuti'] === 'Cuti Besar') ? '&#9745;' : '&#9744;' ?> 2. Cuti Besar
                            </td>
                        </tr>
                        <tr>
                            <td class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Sakit') ? 'bg-success-subtle fw-bold' : '' ?>">
                                <?= ($pengajuan['jenis_cuti'] === 'Cuti Sakit') ? '&#9745;' : '&#9744;' ?> 3. Cuti Sakit
                            </td>
                            <td class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Melahirkan') ? 'bg-success-subtle fw-bold' : '' ?>">
                                <?= ($pengajuan['jenis_cuti'] === 'Cuti Melahirkan') ? '&#9745;' : '&#9744;' ?> 4. Cuti Melahirkan
                            </td>
                        </tr>
                        <tr>
                            <td class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Karena Alasan Penting') ? 'bg-success-subtle fw-bold' : '' ?>">
                                <?= ($pengajuan['jenis_cuti'] === 'Cuti Karena Alasan Penting') ? '&#9745;' : '&#9744;' ?> 5. Cuti Karena Alasan Penting
                            </td>
                            <td class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Bersama') ? 'bg-success-subtle fw-bold' : '' ?>">
                                <?= ($pengajuan['jenis_cuti'] === 'Cuti Bersama') ? '&#9745;' : '&#9744;' ?> 6. Cuti Bersama
                            </td>
                        </tr>
                        <tr>
                            <td class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Di Luar Tanggungan Negara') ? 'bg-success-subtle fw-bold' : '' ?>">
                                <?= ($pengajuan['jenis_cuti'] === 'Cuti Di Luar Tanggungan Negara') ? '&#9745;' : '&#9744;' ?> 7. Cuti Di Luar Tanggungan Negara
                            </td>
                            <td class="small text-muted">
                                <?php if ($pengajuan['jenis_cuti'] === 'Cuti Bersama'): ?>
                                    <?php
                                        $potongBersama = ($pengajuan['kebijakan_cuti_bersama_potong'] ?? null) !== null
                                            ? !empty($pengajuan['kebijakan_cuti_bersama_potong'])
                                            : (!empty($pengajuan['memotong_cuti_tahunan']) || !empty($settings['cuti_bersama_potong_tahunan']));
                                    ?>
                                    Kebijakan: <?= $potongBersama ? 'Memotong Cuti Tahunan' : 'Tidak Memotong Cuti Tahunan' ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- III. ALASAN CUTI -->
            <div class="form-romawi-title mb-2">III. ALASAN CUTI</div>
            <div class="p-3 border mb-4 bg-light">
                <?= nl2br(esc($pengajuan['alasan_cuti'])) ?>

                <?php if ($pengajuan['jenis_cuti'] === 'Cuti Sakit'): ?>
                    <div class="mt-3 pt-2 border-top small">
                        <?php if (!empty($pengajuan['keterangan_medis'])): ?>
                            <div><strong>Keterangan Medis:</strong> <?= nl2br(esc($pengajuan['keterangan_medis'])) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($pengajuan['lampiran_surat_dokter'])): ?>
                            <div class="mt-1">
                                <strong>Surat Keterangan Dokter:</strong>
                                <a href="<?= base_url('pengajuan-cuti/lampiran/' . $pengajuan['id']) ?>" target="_blank" class="btn btn-sm btn-outline-danger py-0 px-2 ms-1 no-print">
                                    <i class="bi bi-file-earmark-medical me-1"></i> Lihat Lampiran
                                </a>
                                <span class="d-none d-print-inline">Terlampir</span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- IV. LAMANYA CUTI -->
            <div class="form-romawi-title mb-2">IV. LAMANYA CUTI</div>
            <div class="table-responsive mb-4">
                <table class="table-form-bordered">
                    <tbody>
                        <tr>
                            <td style="width: 20%;" class="fw-bold bg-light">Selama</td>
                            <td style="width: 30%;" class="fw-bold text-success fs-6">
                                <?= esc($pengajuan['lama_cuti']) ?> <?= esc($pengajuan['satuan_lama_cuti']) ?>
                            </td>
                            <td style="width: 20%;" class="fw-bold bg-light">Mulai s/d Selesai</td>
                            <td style="width: 30%;">
                                <?= date('d F Y', strtotime($pengajuan['tanggal_mulai'])) ?> s/d <?= date('d F Y', strtotime($pengajuan['tanggal_selesai'])) ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- V. CATATAN CUTI (Dengan Kolom Paraf Petugas Cuti) -->
            <?php
                $durasiTeks = esc($pengajuan['lama_cuti'] . ' ' . $pengajuan['satuan_lama_cuti']);
                $jenis      = $pengajuan['jenis_cuti'];
            ?>
            <div class="form-romawi-title mb-2">V. CATATAN CUTI</div>
            <div class="table-responsive mb-4">
                <table class="table-form-bordered">
                    <thead>
                        <tr>
                            <th colspan="3" style="width: 42%;">1. CUTI TAHUNAN</th>
                            <th style="width: 30%; text-align: left;">2. CUTI BESAR</th>
                            <th style="width: 12%;" class="text-center"><?= ($jenis === 'Cuti Besar') ? $durasiTeks : '-' ?></th>
                            <th style="width: 16%;" class="text-center">Paraf<br><span class="fw-normal small">(Petugas Cuti)</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th style="width: 10%;">Tahun</th>
                            <th style="width: 11%;">Sisa</th>
                            <th style="width: 21%;">Keterangan</th>
                            <td class="fw-bold">3. CUTI SAKIT</td>
                            <td class="text-center"><?= ($jenis === 'Cuti Sakit') ? $durasiTeks : '-' ?></td>
                            <td rowspan="6" class="text-center align-bottom bg-white" style="min-width: 110px; height: 145px;">
                                <div class="small text-muted border-top pt-1 mt-5" style="font-size: 0.72rem;">
                                    Petugas Cuti
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center">N-2</td>
                            <td class="text-center fw-bold"><?= (int) $pengajuan['sisa_n_2'] ?> Hari</td>
                            <td class="small text-muted">Sisa cuti 2 thn lalu</td>
                            <td class="fw-bold">4. CUTI MELAHIRKAN</td>
                            <td class="text-center"><?= ($jenis === 'Cuti Melahirkan') ? $durasiTeks : '-' ?></td>
                        </tr>
                        <tr>
                            <td class="text-center">N-1</td>
                            <td class="text-center fw-bold"><?= (int) $pengajuan['sisa_n_1'] ?> Hari</td>
                            <td class="small text-muted">Sisa cuti 1 thn lalu</td>
                            <td class="fw-bold">5. CUTI ALASAN PENTING</td>
                            <td class="text-center"><?= ($jenis === 'Cuti Karena Alasan Penting') ? $durasiTeks : '-' ?></td>
                        </tr>
                        <tr>
                            <td class="text-center">N</td>
                            <td class="text-center fw-bold"><?= (int) $pengajuan['sisa_n'] ?> Hari</td>
                            <td class="small text-muted">Tahun Berjalan</td>
                            <td class="fw-bold">6. CUTI BERSAMA</td>
                            <td class="text-center"><?= ($jenis === 'Cuti Bersama') ? $durasiTeks : '-' ?></td>
                        </tr>
                        <tr class="table-light">
                            <td class="text-center fw-bold">TOTAL SALDO</td>
                            <td class="text-center fw-bold text-success"><?= (int) $pengajuan['catatan_cuti_tahunan_sisa'] ?> Hari</td>
                            <td class="small">Tersedia saat pengajuan</td>
                            <td class="fw-bold">7. CUTI DI LUAR TANGGUNGAN NEGARA</td>
                            <td class="text-center"><?= ($jenis === 'Cuti Di Luar Tanggungan Negara') ? $durasiTeks : '-' ?></td>
                        </tr>
                        <tr>
                            <td colspan="5" class="small">
                                <strong>Keterangan Lainnya:</strong> <?= !empty($pengajuan['keterangan_cuti_lainnya']) ? esc($pengajuan['keterangan_cuti_lainnya']) : '-' ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- VI. ALAMAT SELAMA MENJALANKAN CUTI -->
            <div class="form-romawi-title mb-2">VI. ALAMAT SELAMA MENJALANKAN CUTI</div>
            <div class="table-responsive mb-4">
                <table class="table-form-bordered">
                    <tbody>
                        <tr>
                            <td style="width: 60%;" class="align-top">
                                <div class="small fw-bold text-muted">Alamat Lengkap:</div>
                                <div><?= nl2br(esc($pengajuan['alamat_selama_cuti'])) ?></div>
                            </td>
                            <td style="width: 40%;" class="align-top">
                                <div class="small fw-bold text-muted">No. Telepon / HP:</div>
                                <div class="fw-bold mb-3"><?= esc($pengajuan['nomor_telepon']) ?></div>
                                <div class="text-center pt-2 border-top">
                                    <div class="small text-muted mb-3">Hormat saya (Pemohon),</div>
                                    <div class="fw-bold text-decoration-underline"><?= esc($pengajuan['nama_pegawai']) ?></div>
                                    <div class="small">NIP. <?= esc($pengajuan['nip_pegawai']) ?></div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- VII. PERTIMBANGAN ATASAN LANGSUNG -->
            <div class="form-romawi-title mb-2">VII. PERTIMBANGAN ATASAN LANGSUNG</div>
            <div class="table-responsive mb-4">
                <table class="table-form-bordered">
                    <thead>
                        <tr>
                            <th style="width: 25%;" class="<?= ($pengajuan['status_atasan_langsung'] === 'Disetujui') ? 'bg-success text-white' : '' ?>">DISETUJUI</th>
                            <th style="width: 25%;" class="<?= ($pengajuan['status_atasan_langsung'] === 'Perubahan') ? 'bg-info text-dark' : '' ?>">PERUBAHAN</th>
                            <th style="width: 25%;" class="<?= ($pengajuan['status_atasan_langsung'] === 'Ditangguhkan') ? 'bg-secondary text-white' : '' ?>">DITANGGUHKAN</th>
                            <th style="width: 25%;" class="<?= ($pengajuan['status_atasan_langsung'] === 'Tidak Disetujui') ? 'bg-danger text-white' : '' ?>">TIDAK DISETUJUI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center fs-5">
                            <td><?= ($pengajuan['status_atasan_langsung'] === 'Disetujui') ? '&#10004;' : '-' ?></td>
                            <td><?= ($pengajuan['status_atasan_langsung'] === 'Perubahan') ? '&#10004;' : '-' ?></td>
                            <td><?= ($pengajuan['status_atasan_langsung'] === 'Ditangguhkan') ? '&#10004;' : '-' ?></td>
                            <td><?= ($pengajuan['status_atasan_langsung'] === 'Tidak Disetujui') ? '&#10004;' : '-' ?></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="p-3">
                                <div class="small fw-bold text-muted mb-1">Catatan Atasan Langsung:</div>
                                <div class="fst-italic"><?= !empty($pengajuan['catatan_atasan_langsung']) ? esc($pengajuan['catatan_atasan_langsung']) : ($pengajuan['status_atasan_langsung'] === 'Menunggu' ? 'Belum ada catatan.' : 'Disetujui.') ?></div>
                                <div class="small text-muted mt-2">Tanggal: <?= $pengajuan['tanggal_pertimbangan_atasan'] ? date('d/m/Y H:i', strtotime($pengajuan['tanggal_pertimbangan_atasan'])) : 'Menunggu pertimbangan' ?></div>
                            </td>
                            <td class="text-center p-3">
                                <div class="small text-muted mb-4">Atasan Langsung,</div>
                                <div class="fw-bold text-decoration-underline"><?= esc($pengajuan['nama_atasan'] ?? '-') ?></div>
                                <div class="small">NIP. <?= esc($pengajuan['nip_atasan'] ?? '-') ?></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI -->
            <div class="form-romawi-title mb-2">VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI</div>
            <div class="table-responsive mb-4">
                <table class="table-form-bordered">
                    <thead>
                        <tr>
                            <th style="width: 25%;">DISETUJUI</th>
                            <th style="width: 25%;">PERUBAHAN</th>
                            <th style="width: 25%;">DITANGGUHKAN</th>
                            <th style="width: 25%;">TIDAK DISETUJUI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-center fs-5">
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="p-3">
                                <div class="small fw-bold text-muted mb-1">Catatan Pejabat Yang Berwenang:</div>
                                <div class="fst-italic">-</div>
                            </td>
                            <td class="text-center p-3">
                                <div class="small fw-semibold mb-4"><?= esc($pejabat['jabatan'] ?? 'Ketua Pengadilan Tinggi Pontianak') ?></div>
                                <div class="fw-bold text-decoration-underline"><?= esc($pejabat['nama'] ?? '-') ?></div>
                                <div class="small">NIP. <?= esc($pejabat['nip'] ?? '-') ?></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php if (!empty($canDelete)): ?>
    <?= view('pengajuan_cuti/_delete_modal') ?>
<?php endif; ?>

<?= $this->endSection() ?>
