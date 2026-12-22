<script>
document.addEventListener('DOMContentLoaded', function () {
    const form              = document.getElementById('<?= esc($formId) ?>');
    const tglMulai          = document.getElementById('tanggalMulai');
    const tglSelesai        = document.getElementById('tanggalSelesai');
    const inputLamaCuti     = document.getElementById('lamaCuti');
    const satuanLama        = document.getElementById('satuanLamaCuti');
    const textareaAlasan    = document.querySelector('textarea[name="alasan_cuti"]');
    const panelSakit        = document.getElementById('panelCutiSakit');
    const inputKetMedis     = document.getElementById('keteranganMedis');
    const inputLampiran     = document.getElementById('lampiranSuratDokter');
    const panelBersama      = document.getElementById('panelCutiBersama');
    const panelCltn         = document.getElementById('panelCltn');
    const infoAturanBox     = document.getElementById('infoAturanJenisCuti');
    const alertBox          = document.getElementById('clientValidationAlert');
    const alertList         = document.getElementById('clientValidationList');
    const jenisRadios       = document.querySelectorAll('input[name="jenis_cuti"]');

    const masaKerjaBulan    = <?= (int) $masaKerjaBulan ?>;
    const totalSisaSaldo    = <?= (int) $saldoTersedia ?>;
    const pendingTahunan    = <?= (int) ($pendingTahunan ?? 0) ?>;
    const saldoEfektif      = Math.max(0, totalSisaSaldo - pendingTahunan);
    const hariLiburSet      = new Set(<?= json_encode(array_values($hariLiburDates ?? []), JSON_HEX_TAG | JSON_HEX_AMP) ?>);
    const bersamaPotong     = <?= !empty($settings['cuti_bersama_potong_tahunan']) ? 'true' : 'false' ?>;
    const cltnMinTahun      = <?= (int) ($settings['cltn_min_masa_kerja_tahun'] ?? 5) ?>;
    const cltnMaxBulan      = <?= (int) ($settings['cltn_max_durasi_bulan'] ?? 36) ?>;
    const hasExistingFile   = <?= !empty($hasExistingLampiran) ? 'true' : 'false' ?>;

    const infoPending = pendingTahunan > 0
        ? ' (saldo ' + totalSisaSaldo + ' hari, ' + pendingTahunan + ' hari antri verifikasi, tersedia ' + saldoEfektif + ' hari)'
        : ' (' + saldoEfektif + ' hari tersedia)';

    const aturanDescriptions = {
        'Cuti Tahunan': 'Hak 12 hari/tahun (dihitung hari kerja di luar Sabtu/Minggu & hari libur nasional). Syarat: Masa kerja minimal 1 tahun & durasi tidak melebihi sisa jatah' + infoPending + '.',
        'Cuti Besar': 'Durasi maksimal 3 bulan. Syarat: Masa kerja pegawai minimal 5 tahun. Tidak memotong jatah cuti tahunan.',
        'Cuti Sakit': 'Durasi disesuaikan dengan kondisi medis. Wajib mengisi keterangan medis dan/atau mengunggah Surat Keterangan Dokter (wajib unggah jika lebih dari 1 hari).',
        'Cuti Melahirkan': 'Durasi maksimal 3 bulan (rentang tanggal tidak boleh melebihi 3 bulan). Tidak memotong jatah cuti tahunan.',
        'Cuti Karena Alasan Penting': 'Durasi maksimal 1 bulan. Wajib mengisi alasan pengajuan cuti secara jelas.',
        'Cuti Bersama': bersamaPotong
            ? 'Mengikuti kebijakan Keppres. Pengaturan sistem saat ini: MEMOTONG jatah Cuti Tahunan (hari kerja)' + infoPending + '.'
            : 'Mengikuti kebijakan Keppres. Pengaturan sistem saat ini: TIDAK MEMOTONG jatah Cuti Tahunan.',
        'Cuti Di Luar Tanggungan Negara': 'Syarat: Masa kerja minimal ' + cltnMinTahun + ' tahun, durasi maksimal ' + cltnMaxBulan + ' bulan. Tidak memotong cuti tahunan dan tercatat khusus pada riwayat pegawai.'
    };

    function getSelectedJenis() {
        const checked = document.querySelector('input[name="jenis_cuti"]:checked');
        return checked ? checked.value : '';
    }

    function isWorkingDayMode() {
        const jenis = getSelectedJenis();
        return jenis === 'Cuti Tahunan' || (jenis === 'Cuti Bersama' && bersamaPotong);
    }

    function updateContextualPanels() {
        const jenis = getSelectedJenis();
        if (infoAturanBox) {
            infoAturanBox.innerHTML = '<i class="bi bi-info-circle-fill me-1"></i> <strong>Ketentuan ' + jenis + ':</strong> ' + (aturanDescriptions[jenis] || '');
        }
        if (panelSakit) {
            panelSakit.classList.toggle('d-none', jenis !== 'Cuti Sakit');
        }
        if (panelBersama) {
            panelBersama.classList.toggle('d-none', jenis !== 'Cuti Bersama');
        }
        if (panelCltn) {
            panelCltn.classList.toggle('d-none', jenis !== 'Cuti Di Luar Tanggungan Negara');
        }
    }

    function formatDateStr(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return y + '-' + m + '-' + d;
    }

    function parseDateStr(dateStr) {
        const parts = dateStr.split('-').map(Number);
        return new Date(parts[0], parts[1] - 1, parts[2]);
    }

    function isHariKerja(dateObj) {
        const day = dateObj.getDay(); // 0 = Minggu, 6 = Sabtu
        if (day === 0 || day === 6) return false;
        return !hariLiburSet.has(formatDateStr(dateObj));
    }

    function addMonthsToDateStr(dateStr, months) {
        const start = parseDateStr(dateStr);
        const day = start.getDate();
        const targetMonthIndex = start.getMonth() + months;
        const targetYear = start.getFullYear() + Math.floor(targetMonthIndex / 12);
        const normalizedMonth = ((targetMonthIndex % 12) + 12) % 12;
        const lastDayOfTargetMonth = new Date(targetYear, normalizedMonth + 1, 0).getDate();
        return new Date(targetYear, normalizedMonth, Math.min(day, lastDayOfTargetMonth));
    }

    function addWorkingDays(startStr, workingDays) {
        const cursor = parseDateStr(startStr);
        let counted = 0;
        let guard = 0;
        while (counted < workingDays && guard < 1500) {
            if (isHariKerja(cursor)) {
                counted++;
                if (counted === workingDays) {
                    return cursor;
                }
            }
            cursor.setDate(cursor.getDate() + 1);
            guard++;
        }
        return cursor;
    }

    function hitungHariKalender() {
        if (!tglMulai.value || !tglSelesai.value) return 0;
        const start = parseDateStr(tglMulai.value);
        const end   = parseDateStr(tglSelesai.value);
        if (isNaN(start) || isNaN(end) || end < start) return 0;
        return Math.round((end - start) / (1000 * 60 * 60 * 24)) + 1;
    }

    function hitungHariKerja() {
        if (!tglMulai.value || !tglSelesai.value) return 0;
        const start = parseDateStr(tglMulai.value);
        const end   = parseDateStr(tglSelesai.value);
        if (isNaN(start) || isNaN(end) || end < start) return 0;
        let count = 0;
        const cursor = new Date(start.getTime());
        while (cursor <= end) {
            if (isHariKerja(cursor)) count++;
            cursor.setDate(cursor.getDate() + 1);
        }
        return count;
    }

    function hitungHariOtomatis() {
        if (satuanLama.value !== 'Hari') return;
        const days = isWorkingDayMode() ? hitungHariKerja() : hitungHariKalender();
        if (days > 0) {
            inputLamaCuti.value = days;
        }
    }

    function hitungTanggalOtomatisDariLama() {
        const lama = parseInt(inputLamaCuti.value, 10);
        if (isNaN(lama) || lama < 1) return;

        if (!tglMulai.value) {
            tglMulai.value = formatDateStr(new Date());
        }

        const satuan = satuanLama.value;
        let endDate;

        if (satuan === 'Hari') {
            if (isWorkingDayMode()) {
                endDate = addWorkingDays(tglMulai.value, lama);
            } else {
                endDate = parseDateStr(tglMulai.value);
                endDate.setDate(endDate.getDate() + (lama - 1));
            }
        } else if (satuan === 'Bulan') {
            endDate = addMonthsToDateStr(tglMulai.value, lama);
        } else {
            endDate = addMonthsToDateStr(tglMulai.value, lama * 12);
        }

        if (endDate && !isNaN(endDate)) {
            tglSelesai.value = formatDateStr(endDate);
        }
    }

    function showErrors(errors) {
        if (!alertBox || !alertList) {
            alert(errors.join('\n'));
            return;
        }
        alertList.innerHTML = '';
        errors.forEach(function (msg) {
            const li = document.createElement('li');
            li.textContent = msg;
            alertList.appendChild(li);
        });
        alertBox.classList.remove('d-none');
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function clearErrors() {
        if (alertBox) {
            alertBox.classList.add('d-none');
        }
    }

    inputLamaCuti.addEventListener('input', hitungTanggalOtomatisDariLama);
    inputLamaCuti.addEventListener('change', hitungTanggalOtomatisDariLama);
    satuanLama.addEventListener('change', hitungTanggalOtomatisDariLama);

    tglMulai.addEventListener('change', function () {
        const lama = parseInt(inputLamaCuti.value, 10);
        if (!isNaN(lama) && lama >= 1) {
            hitungTanggalOtomatisDariLama();
        } else {
            if (tglSelesai.value && tglSelesai.value < tglMulai.value) {
                tglSelesai.value = tglMulai.value;
            }
            hitungHariOtomatis();
        }
    });

    tglSelesai.addEventListener('change', function () {
        if (tglMulai.value && tglSelesai.value && tglSelesai.value < tglMulai.value) {
            tglSelesai.value = tglMulai.value;
        }
        hitungHariOtomatis();
    });

    jenisRadios.forEach(function (r) {
        r.addEventListener('change', function () {
            clearErrors();
            updateContextualPanels();
            hitungHariOtomatis();
        });
    });

    updateContextualPanels();

    form.addEventListener('submit', function (e) {
        clearErrors();
        const errors     = [];
        const jenis      = getSelectedJenis();
        const lama       = parseInt(inputLamaCuti.value, 10) || 0;
        const satuan     = satuanLama.value;
        const alasan     = (textareaAlasan ? textareaAlasan.value : '').trim();
        const ketMedis   = (inputKetMedis ? inputKetMedis.value : '').trim();
        const hasNewFile = inputLampiran && inputLampiran.files && inputLampiran.files.length > 0;
        const hariKal    = hitungHariKalender();
        const hariKerja  = hitungHariKerja();
        const modeKerja  = isWorkingDayMode();

        if (!tglMulai.value || !tglSelesai.value) {
            errors.push('Tanggal mulai dan tanggal selesai cuti wajib diisi.');
        } else if (tglSelesai.value < tglMulai.value) {
            errors.push('Tanggal selesai cuti tidak boleh lebih awal dari tanggal mulai cuti.');
        }

        if (lama < 1) {
            errors.push('Lama cuti harus minimal 1.');
        }

        const startObj = tglMulai.value ? parseDateStr(tglMulai.value) : null;
        const endObj   = tglSelesai.value ? parseDateStr(tglSelesai.value) : null;

        if (startObj && endObj && endObj >= startObj && lama >= 1) {
            if (satuan === 'Hari') {
                if (modeKerja) {
                    if (hariKerja === 0) {
                        errors.push('Rentang tanggal yang dipilih seluruhnya merupakan akhir pekan (Sabtu/Minggu) atau hari libur nasional.');
                    } else if (lama !== hariKerja) {
                        errors.push('Lama cuti (' + lama + ' hari) tidak sesuai dengan jumlah hari kerja pada rentang tanggal (' + hariKerja + ' hari kerja).');
                    }
                } else if (lama !== hariKal) {
                    errors.push('Lama cuti (' + lama + ' hari) tidak sesuai dengan rentang tanggal yang dipilih (' + hariKal + ' hari kalender).');
                }
            } else if (satuan === 'Bulan' && endObj > addMonthsToDateStr(tglMulai.value, lama)) {
                errors.push('Rentang tanggal cuti melebihi durasi yang diajukan (' + lama + ' bulan).');
            } else if (satuan === 'Tahun' && endObj > addMonthsToDateStr(tglMulai.value, lama * 12)) {
                errors.push('Rentang tanggal cuti melebihi durasi yang diajukan (' + lama + ' tahun).');
            }
        }

        if (jenis === 'Cuti Tahunan') {
            if (masaKerjaBulan < 12) {
                errors.push('Masa kerja Anda belum mencapai 1 tahun untuk mengajukan Cuti Tahunan.');
            }
            const hariDiminta = hariKerja > 0 ? Math.max(lama, hariKerja) : lama;
            if (saldoEfektif <= 0) {
                errors.push('Sisa jatah Cuti Tahunan tersedia Anda habis (0 hari).');
            } else if (hariDiminta > saldoEfektif) {
                errors.push('Durasi Cuti Tahunan yang diajukan (' + hariDiminta + ' hari kerja) melebihi sisa jatah tersedia (' + saldoEfektif + ' hari).');
            }
        } else if (jenis === 'Cuti Besar') {
            if (masaKerjaBulan < 60) {
                errors.push('Masa kerja Anda belum mencapai 5 tahun untuk mengajukan Cuti Besar.');
            }
            if (satuan === 'Tahun' || (satuan === 'Bulan' && lama > 3) || (satuan === 'Hari' && lama > 92) || (startObj && endObj && endObj > addMonthsToDateStr(tglMulai.value, 3))) {
                errors.push('Durasi Cuti Besar maksimal adalah 3 bulan.');
            }
        } else if (jenis === 'Cuti Sakit') {
            const adaLampiran = hasNewFile || hasExistingFile;
            if (ketMedis === '' && !adaLampiran) {
                errors.push('Untuk Cuti Sakit, wajib mengisi keterangan medis dan/atau mengunggah Surat Keterangan Dokter.');
            }
            if ((satuan !== 'Hari' || lama > 1 || hariKal > 1) && !adaLampiran) {
                errors.push('Cuti Sakit lebih dari 1 hari wajib melampirkan Surat Keterangan Dokter (PDF/JPG/PNG).');
            }
        } else if (jenis === 'Cuti Melahirkan') {
            if (satuan === 'Tahun' || (satuan === 'Bulan' && lama > 3) || (satuan === 'Hari' && lama > 92) || (startObj && endObj && endObj > addMonthsToDateStr(tglMulai.value, 3))) {
                errors.push('Durasi Cuti Melahirkan maksimal adalah 3 bulan (rentang tanggal tidak boleh melebihi 3 bulan).');
            }
        } else if (jenis === 'Cuti Karena Alasan Penting') {
            if (alasan.length < 5) {
                errors.push('Alasan pengajuan wajib diisi minimal 5 karakter untuk Cuti Karena Alasan Penting.');
            }
            if (satuan === 'Tahun' || (satuan === 'Bulan' && lama > 1) || (satuan === 'Hari' && lama > 31) || (startObj && endObj && endObj > addMonthsToDateStr(tglMulai.value, 1))) {
                errors.push('Durasi Cuti Karena Alasan Penting maksimal adalah 1 bulan.');
            }
        } else if (jenis === 'Cuti Bersama') {
            if (bersamaPotong) {
                const hariDiminta = hariKerja > 0 ? Math.max(lama, hariKerja) : lama;
                if (saldoEfektif <= 0) {
                    errors.push('Kebijakan Cuti Bersama saat ini memotong jatah Cuti Tahunan, namun sisa cuti tahunan tersedia Anda habis (0 hari).');
                } else if (hariDiminta > saldoEfektif) {
                    errors.push('Kebijakan Cuti Bersama saat ini memotong jatah Cuti Tahunan. Durasi (' + hariDiminta + ' hari kerja) melebihi sisa jatah tersedia (' + saldoEfektif + ' hari).');
                }
            }
        } else if (jenis === 'Cuti Di Luar Tanggungan Negara') {
            if (masaKerjaBulan < (cltnMinTahun * 12)) {
                errors.push('Masa kerja Anda belum mencapai ' + cltnMinTahun + ' tahun untuk mengajukan Cuti Di Luar Tanggungan Negara (CLTN).');
            }
            if (alasan.length < 10) {
                errors.push('Alasan pengajuan Cuti Di Luar Tanggungan Negara (CLTN) wajib diisi secara jelas (minimal 10 karakter).');
            }
            if ((satuan === 'Tahun' && (lama * 12) > cltnMaxBulan) || (satuan === 'Bulan' && lama > cltnMaxBulan) || (satuan === 'Hari' && lama > (cltnMaxBulan * 31)) || (startObj && endObj && endObj > addMonthsToDateStr(tglMulai.value, cltnMaxBulan))) {
                errors.push('Durasi Cuti Di Luar Tanggungan Negara (CLTN) maksimal adalah ' + cltnMaxBulan + ' bulan.');
            }
        }

        if (errors.length > 0) {
            e.preventDefault();
            showErrors(errors);
        }
    });
});
</script>
