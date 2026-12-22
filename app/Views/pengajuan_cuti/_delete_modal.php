<!-- Modal Konfirmasi Hapus Pengajuan Cuti -->
<div class="modal fade no-print" id="modalHapusCuti" tabindex="-1" aria-labelledby="modalHapusCutiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form id="formHapusCuti" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold" id="modalHapusCutiLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Konfirmasi Hapus Surat Cuti
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Apakah Anda yakin ingin menghapus surat permintaan cuti berikut?</p>
                    <div class="bg-light border rounded p-3 small mb-3">
                        <div><strong>Pemohon:</strong> <span id="hapusNamaPegawai">-</span></div>
                        <div><strong>Jenis Cuti:</strong> <span id="hapusJenisCuti">-</span></div>
                        <div><strong>Durasi:</strong> <span id="hapusDurasiCuti">-</span></div>
                    </div>
                    <div id="hapusQuotaNotice" class="alert alert-info small mb-0 d-none">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Pengajuan ini sebelumnya memotong jatah cuti tahunan sebanyak <strong><span id="hapusQuotaHari">0</span> hari</strong>. Kuota cuti akan <strong>otomatis dikembalikan</strong> ke saldo pegawai.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger fw-bold">
                        <i class="bi bi-trash-fill me-1"></i> Ya, Hapus Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formHapus   = document.getElementById('formHapusCuti');
    const elNama      = document.getElementById('hapusNamaPegawai');
    const elJenis     = document.getElementById('hapusJenisCuti');
    const elDurasi    = document.getElementById('hapusDurasiCuti');
    const elNotice    = document.getElementById('hapusQuotaNotice');
    const elQuotaHari = document.getElementById('hapusQuotaHari');
    const baseDelete  = '<?= base_url('pengajuan-cuti/delete') ?>';

    document.querySelectorAll('.btn-hapus-cuti').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id     = this.getAttribute('data-id');
            const nama   = this.getAttribute('data-nama');
            const jenis  = this.getAttribute('data-jenis');
            const durasi = this.getAttribute('data-durasi');
            const potong = parseInt(this.getAttribute('data-potong') || '0', 10);

            formHapus.setAttribute('action', baseDelete + '/' + id);
            elNama.textContent   = nama;
            elJenis.textContent  = jenis;
            elDurasi.textContent = durasi;

            if (potong > 0) {
                elQuotaHari.textContent = potong;
                elNotice.classList.remove('d-none');
            } else {
                elNotice.classList.add('d-none');
            }
        });
    });
});
</script>
