<?php
    $thnN      = (int) date('Y');
    $thnN1     = $thnN - 1;
    $thnN2     = $thnN - 2;
    $sisaN2    = (int) ($saldoTampil['n_2'] ?? $pegawai['sisa_cuti_n_2']);
    $sisaN1    = (int) ($saldoTampil['n_1'] ?? $pegawai['sisa_cuti_n_1']);
    $sisaN     = (int) ($saldoTampil['n'] ?? $pegawai['sisa_cuti_n']);
    $totalSisa = $sisaN2 + $sisaN1 + $sisaN;
?>
<div class="form-romawi-title mb-2">
    V. CATATAN CUTI
</div>
<div class="table-responsive mb-4">
    <table class="table-form-bordered">
        <thead>
            <tr>
                <th colspan="3" style="width: 42%;">1. CUTI TAHUNAN</th>
                <th style="width: 30%; text-align: left;">2. CUTI BESAR</th>
                <th style="width: 12%;" class="text-center">-</th>
                <th style="width: 16%;" class="text-center">Paraf<br><span class="fw-normal small">(Petugas Cuti)</span></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th style="width: 11%;">Tahun</th>
                <th style="width: 10%;">Sisa</th>
                <th style="width: 21%;">Keterangan</th>
                <td class="fw-bold">3. CUTI SAKIT</td>
                <td class="text-center">-</td>
                <td rowspan="6" class="text-center align-bottom bg-white" style="min-width: 110px; height: 145px;">
                    <div class="small text-muted border-top pt-1 mt-5" style="font-size: 0.72rem;">
                        Paraf Petugas Cuti
                    </div>
                </td>
            </tr>
            <tr>
                <td class="text-center fw-bold">N-2 (<?= $thnN2 ?>)</td>
                <td class="text-center fw-bold text-primary"><?= $sisaN2 ?> Hari</td>
                <td class="small text-muted">Hak Cuti 2 thn lalu</td>
                <td class="fw-bold">4. CUTI MELAHIRKAN</td>
                <td class="text-center">-</td>
            </tr>
            <tr>
                <td class="text-center fw-bold">N-1 (<?= $thnN1 ?>)</td>
                <td class="text-center fw-bold text-primary"><?= $sisaN1 ?> Hari</td>
                <td class="small text-muted">Hak Cuti 1 thn lalu</td>
                <td class="fw-bold">5. CUTI KARENA ALASAN PENTING</td>
                <td class="text-center">-</td>
            </tr>
            <tr>
                <td class="text-center fw-bold">N (<?= $thnN ?>)</td>
                <td class="text-center fw-bold text-primary"><?= $sisaN ?> Hari</td>
                <td class="small text-muted">Tahun Berjalan</td>
                <td class="fw-bold">6. CUTI BERSAMA</td>
                <td class="text-center">-</td>
            </tr>
            <tr class="table-light">
                <td class="text-center fw-bold bg-light">TOTAL HAK</td>
                <td class="text-center fw-bold bg-success text-white" id="badgeTotalSisa"><?= $totalSisa ?> Hari</td>
                <td class="small fw-semibold">Saldo Tersedia</td>
                <td class="fw-bold">7. CUTI DI LUAR TANGGUNGAN NEGARA</td>
                <td class="text-center">-</td>
            </tr>
            <tr>
                <td colspan="5" class="p-2">
                    <label class="form-label small mb-1 fw-bold">Keterangan Riwayat Cuti Lainnya (Jika ada):</label>
                    <input type="text" name="keterangan_cuti_lainnya" class="form-control form-control-sm" placeholder="Catatan tambahan hak cuti / dasar Keppres Cuti Bersama / riwayat CLTN..." value="<?= esc(old('keterangan_cuti_lainnya', $keteranganLainnyaValue ?? '')) ?>">
                </td>
            </tr>
        </tbody>
    </table>
</div>
