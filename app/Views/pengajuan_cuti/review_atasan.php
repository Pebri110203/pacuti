<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-11">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="<?= base_url('pengajuan-cuti') ?>" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
            <span class="badge bg-warning text-dark px-3 py-2 fs-6">
                <i class="bi bi-person-check-fill me-1"></i> Verifikasi Akhir: Atasan Langsung (Kasubbag)
            </span>
        </div>

        <div class="card card-ma p-4 p-md-5 form-lampiran mb-5">

            <!-- Header Lampiran -->
            <div class="text-start mb-3" style="font-size: 0.72rem; line-height: 1.25;">
                <div>LAMPIRAN II</div>
                <div>SURAT EDARAN SEKRETARIS MAHKAMAH AGUNG</div>
                <div>NOMOR 13 TAHUN 2019</div>
            </div>

            <div class="text-center mb-4">
                <h5 class="fw-bold mb-1 text-uppercase text-decoration-underline">FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</h5>
                <div class="small text-muted">ID Pengajuan: #<?= esc($pengajuan['id']) ?> | Tanggal: <?= date('d/m/Y', strtotime($pengajuan['created_at'])) ?></div>
            </div>

            <form action="<?= base_url('pengajuan-cuti/proses-pertimbangan/' . $pengajuan['id']) ?>" method="POST">
                <?= csrf_field() ?>

                <!-- I. DATA PEGAWAI (Readonly) -->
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

                <!-- II. JENIS CUTI YANG DIAMBIL (Readonly) -->
                <div class="form-romawi-title mb-2">II. JENIS CUTI YANG DIAMBIL</div>
                <div class="table-responsive mb-4">
                    <table class="table-form-bordered">
                        <tbody>
                            <tr>
                                <td style="width: 50%;" class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Tahunan') ? 'bg-success-subtle fw-bold' : '' ?>">
                                    <?= ($pengajuan['jenis_cuti'] === 'Cuti Tahunan') ? '☑' : '☐' ?> 1. Cuti Tahunan
                                </td>
                                <td style="width: 50%;" class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Besar') ? 'bg-success-subtle fw-bold' : '' ?>">
                                    <?= ($pengajuan['jenis_cuti'] === 'Cuti Besar') ? '☑' : '☐' ?> 2. Cuti Besar
                                </td>
                            </tr>
                            <tr>
                                <td class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Sakit') ? 'bg-success-subtle fw-bold' : '' ?>">
                                    <?= ($pengajuan['jenis_cuti'] === 'Cuti Sakit') ? '☑' : '☐' ?> 3. Cuti Sakit
                                </td>
                                <td class="<?= ($pengajuan['jenis_cuti'] === 'Cuti Melahirkan') ? 'bg-success-subtle fw-bold' : '' ?>">
                                    <?= ($pengajuan['jenis_cuti'] === 'Cuti Melahirkan') ? '☑' : '☐' ?> 4. Cuti Melahirkan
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
                                        Kebijakan: <?= !empty($settings['cuti_bersama_potong_tahunan']) ? 'Memotong Cuti Tahunan' : 'Tidak Memotong Cuti Tahunan' ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- III. ALASAN CUTI (Readonly) -->
                <div class="form-romawi-title mb-2">III. ALASAN CUTI</div>
                <div class="p-3 border mb-4 bg-light">
                    <?= nl2br(esc($pengajuan['alasan_cuti'])) ?>
                    <?php if ($pengajuan['jenis_cuti'] === 'Cuti Sakit'): ?>
                        <div class="mt-2 pt-2 border-top small">
                            <?php if (!empty($pengajuan['keterangan_medis'])): ?>
                                <div><strong>Keterangan Medis:</strong> <?= nl2br(esc($pengajuan['keterangan_medis'])) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($pengajuan['lampiran_surat_dokter'])): ?>
                                <div class="mt-1">
                                    <strong>Surat Keterangan Dokter:</strong>
                                    <a href="<?= base_url('pengajuan-cuti/lampiran/' . $pengajuan['id']) ?>" target="_blank" class="btn btn-sm btn-outline-danger py-0 px-2 ms-1">
                                        <i class="bi bi-file-earmark-medical me-1"></i> Lihat Lampiran
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- IV. LAMANYA CUTI (Readonly) -->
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

                <!-- V. CATATAN CUTI (Readonly + Kolom Paraf Petugas Cuti) -->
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

                <!-- VI. ALAMAT SELAMA MENJALANKAN CUTI (Readonly) -->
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
                                    <div class="small fw-bold text-muted">Telepon:</div>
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

                <!-- VII. PERTIMBANGAN ATASAN LANGSUNG (FORM AKTIF TAHAP 2) -->
                <div class="form-romawi-title mb-2 bg-warning-subtle text-dark border-warning">
                    <i class="bi bi-pencil-fill me-1"></i> VII. PERTIMBANGAN ATASAN LANGSUNG (Silakan Diisi)
                </div>
                <div class="card border-warning mb-4">
                    <div class="card-body p-3">
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Status Pertimbangan Atasan:</label>
                                <div class="d-flex flex-wrap gap-4 py-2 px-3 bg-light rounded border">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_atasan_langsung" id="statDisetujui" value="Disetujui" <?= ($pengajuan['status_atasan_langsung'] === 'Disetujui' || $pengajuan['status_atasan_langsung'] === 'Menunggu') ? 'checked' : '' ?> required>
                                        <label class="form-check-label text-success fw-bold" for="statDisetujui">
                                            <i class="bi bi-check-circle me-1"></i> DISETUJUI
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_atasan_langsung" id="statPerubahan" value="Perubahan" <?= ($pengajuan['status_atasan_langsung'] === 'Perubahan') ? 'checked' : '' ?>>
                                        <label class="form-check-label text-primary fw-bold" for="statPerubahan">
                                            <i class="bi bi-pencil-square me-1"></i> PERUBAHAN
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_atasan_langsung" id="statDitangguhkan" value="Ditangguhkan" <?= ($pengajuan['status_atasan_langsung'] === 'Ditangguhkan') ? 'checked' : '' ?>>
                                        <label class="form-check-label text-secondary fw-bold" for="statDitangguhkan">
                                            <i class="bi bi-pause-circle me-1"></i> DITANGGUHKAN
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_atasan_langsung" id="statTolak" value="Tidak Disetujui" <?= ($pengajuan['status_atasan_langsung'] === 'Tidak Disetujui') ? 'checked' : '' ?>>
                                        <label class="form-check-label text-danger fw-bold" for="statTolak">
                                            <i class="bi bi-x-circle me-1"></i> TIDAK DISETUJUI
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Nomor Surat (Opsional):</label>
                                <input type="text" name="nomor_surat" class="form-control" placeholder="Isi nomor surat jika sudah tersedia (opsional)..." value="<?= esc(old('nomor_surat', $suggestedNomorSurat ?? ($pengajuan['nomor_surat'] ?? ''))) ?>">
                                <?php if (empty($pengajuan['nomor_surat']) && !empty($suggestedNomorSurat)): ?>
                                    <div class="form-text text-muted">Saran nomor surat otomatis terisi sesuai urutan tahun berjalan; Anda dapat mengubah atau mengosongkannya.</div>
                                <?php endif; ?>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Catatan / Alasan Pertimbangan:</label>
                                <textarea name="catatan_atasan_langsung" class="form-control" rows="3" placeholder="Tuliskan catatan pertimbangan (Wajib diisi jika Perubahan, Ditangguhkan, atau Tidak Disetujui)..."><?= esc(old('catatan_atasan_langsung', $pengajuan['catatan_atasan_langsung'] ?? '')) ?></textarea>
                                <div class="form-text text-muted">Jika disetujui untuk Cuti Tahunan (atau Cuti Bersama saat mode potong aktif), saldo cuti tahunan pegawai akan langsung disesuaikan dan pengajuan dinyatakan selesai.</div>
                            </div>
                        </div>

                        <div class="text-end pt-3 border-top">
                            <div class="small text-muted mb-4">Atasan Langsung,</div>
                            <div class="fw-bold text-decoration-underline"><?= esc($atasan['nama'] ?? session()->get('active_nama')) ?></div>
                            <div class="small">NIP. <?= esc($atasan['nip'] ?? session()->get('active_nip')) ?></div>
                            <div class="small text-muted"><?= esc($atasan['jabatan'] ?? '') ?></div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="<?= base_url('pengajuan-cuti') ?>" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-success px-4 fw-bold">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Verifikasi &amp; Selesaikan Pengajuan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
