/**
 * Script Interaktivitas, Validasi Client-Side, Modal Preview & 5 Event Handling Wajib
 * Aplikasi PPDB Online - SMK PGRI 2 Ponorogo
 *
 * 5 Event Handling Wajib:
 * 1. onclick  -> Tombol Konfirmasi (#btnKonfirmasi), Tombol Kirim di Modal (#btnKirimFinal), Tombol Kembali (#btnKembali)
 * 2. onchange -> Dropdown Pilihan Jurusan (#jurusan) menampilkan info deskripsi jurusan secara dinamis
 * 3. oninput  -> Input Nama Lengkap (#nama_lengkap) memberikan umpan balik real-time
 * 4. onsubmit -> Form Pendaftaran (#formPendaftaran) mencegah pengiriman jika validasi gagal & memicu modal konfirmasi
 * 5. onkeyup  -> Input NISN (#nisn) & Nomor HP (#no_hp) menghitung digit & memperingatkan karakter bukan angka secara real-time
 */

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formPendaftaran');
    if (!form) {
        return;
    }

    // Referensi elemen input formulir
    const inputNama         = document.getElementById('nama_lengkap');
    const inputNisn         = document.getElementById('nisn');
    const inputTempatLahir  = document.getElementById('tempat_lahir');
    const inputTanggalLahir = document.getElementById('tanggal_lahir');
    const radioJenisKelamin = document.querySelectorAll('input[name="jenis_kelamin"]');
    const inputAlamat       = document.getElementById('alamat');
    const inputAsalSekolah  = document.getElementById('asal_sekolah');
    const inputNoHp         = document.getElementById('no_hp');
    const selectJurusan     = document.getElementById('jurusan');

    // Referensi elemen feedback, counter, dan alert
    const formAlert            = document.getElementById('formAlert');
    const feedbackNama         = document.getElementById('feedbackNama');
    const counterNisn          = document.getElementById('counterNisn');
    const feedbackNisn         = document.getElementById('feedbackNisn');
    const feedbackJenisKelamin = document.getElementById('feedbackJenisKelamin');
    const counterNoHp          = document.getElementById('counterNoHp');
    const feedbackNoHp         = document.getElementById('feedbackNoHp');
    const infoJurusan          = document.getElementById('infoJurusan');

    // Referensi tombol dan Modal Bootstrap
    const btnKembali      = document.getElementById('btnKembali');
    const btnKonfirmasi   = document.getElementById('btnKonfirmasi');
    const btnKirimFinal   = document.getElementById('btnKirimFinal');
    const modalElement    = document.getElementById('modalKonfirmasi');
    const modalKonfirmasi = modalElement ? new bootstrap.Modal(modalElement) : null;

    // Flag agar pengiriman form hanya berlangsung setelah pengguna menyetujui di dalam Modal
    let isConfirmedSubmit = false;

    // Data deskripsi jurusan untuk event onchange
    const deskripsiJurusan = {
        RPL: {
            kode: 'RPL',
            nama: 'Rekayasa Perangkat Lunak (RPL)',
            badgeClass: 'bg-primary',
            boxClass: 'jurusan-info-box',
            ringkasan: 'Mempelajari perancangan, pemrograman web & mobile, pengelolaan database MySQL, serta pengujian aplikasi modern.',
            prospek: 'Web Developer, Mobile App Developer, Software Engineer, Database Administrator, QA Engineer.'
        },
        TKJ: {
            kode: 'TKJ',
            nama: 'Teknik Komputer dan Jaringan (TKJ)',
            badgeClass: 'bg-success',
            boxClass: 'jurusan-info-box jurusan-tkj',
            ringkasan: 'Mempelajari perakitan komputer, instalasi jaringan MikroTik/Cisco, administrasi server Linux, fiber optik, dan keamanan jaringan.',
            prospek: 'Network Engineer, System Administrator, IT Support Specialist, Cloud & Security Technician.'
        }
    };

    // =========================================================================
    // HELPER FUNCTIONS
    // =========================================================================

    function getSelectedJenisKelamin() {
        const checked = document.querySelector('input[name="jenis_kelamin"]:checked');
        return checked ? checked.value : '';
    }

    function formatTanggalIndonesia(isoDate) {
        if (!isoDate) {
            return '-';
        }
        const parts = isoDate.split('-');
        if (parts.length !== 3) {
            return isoDate;
        }
        const bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        const year  = parts[0];
        const month = parseInt(parts[1], 10);
        const day   = parseInt(parts[2], 10);
        if (isNaN(month) || month < 1 || month > 12 || isNaN(day)) {
            return isoDate;
        }
        return day + ' ' + bulan[month - 1] + ' ' + year;
    }

    function setFieldState(element, isValid) {
        if (!element) {
            return;
        }
        element.classList.remove('is-valid', 'is-invalid');
        if (isValid === true) {
            element.classList.add('is-valid');
        } else if (isValid === false) {
            element.classList.add('is-invalid');
        }
    }

    function showFormAlert(errorMessages) {
        if (!formAlert) {
            return;
        }
        formAlert.innerHTML = '';

        const header = document.createElement('div');
        header.className = 'fw-bold mb-1 d-flex align-items-center gap-2';
        header.innerHTML = '<i class="bi bi-exclamation-octagon-fill"></i><span>Mohon perbaiki kesalahan berikut sebelum melanjutkan:</span>';
        formAlert.appendChild(header);

        const list = document.createElement('ul');
        list.className = 'mb-0 ps-3 small';
        errorMessages.forEach(function (msg) {
            const li = document.createElement('li');
            li.textContent = msg;
            list.appendChild(li);
        });

        formAlert.appendChild(list);
        formAlert.classList.remove('d-none');
        formAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function hideFormAlert() {
        if (formAlert) {
            formAlert.classList.add('d-none');
            formAlert.innerHTML = '';
        }
    }

    // =========================================================================
    // EVENT 3: oninput -> Validasi & umpan balik real-time Nama Lengkap
    // =========================================================================
    function handleNamaInput() {
        const nilai = inputNama.value.trim();
        const panjang = nilai.length;

        if (panjang === 0) {
            setFieldState(inputNama, false);
            feedbackNama.className = 'live-feedback text-danger';
            feedbackNama.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Nama lengkap wajib diisi.';
            return false;
        }

        if (panjang < 3) {
            setFieldState(inputNama, false);
            feedbackNama.className = 'live-feedback text-warning-emphasis';
            feedbackNama.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Nama terlalu pendek (minimal 3 karakter). Saat ini: ' + panjang + ' karakter.';
            return false;
        }

        if (/[0-9]/.test(nilai)) {
            setFieldState(inputNama, false);
            feedbackNama.className = 'live-feedback text-danger';
            feedbackNama.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Nama lengkap tidak boleh mengandung angka.';
            return false;
        }

        setFieldState(inputNama, true);
        feedbackNama.className = 'live-feedback text-success';
        feedbackNama.textContent = '';

        const icon = document.createElement('i');
        icon.className = 'bi bi-check-circle-fill me-1';
        feedbackNama.appendChild(icon);
        feedbackNama.appendChild(
            document.createTextNode('Nama valid (' + panjang + ' karakter) — Pratinjau: ' + nilai.toUpperCase())
        );
        return true;
    }

    inputNama.addEventListener('input', handleNamaInput);

    // =========================================================================
    // EVENT 5: onkeyup -> Hitung digit real-time & cek karakter non-angka (NISN & No HP)
    // =========================================================================
    function handleNisnKeyup() {
        const nilai = inputNisn.value.trim();
        const panjang = nilai.length;
        const hanyaAngka = /^[0-9]*$/.test(nilai);

        counterNisn.textContent = panjang + '/10 digit';
        counterNisn.className = 'digit-counter-badge';

        if (panjang === 0) {
            setFieldState(inputNisn, false);
            counterNisn.classList.add('counter-invalid');
            feedbackNisn.className = 'live-feedback text-danger';
            feedbackNisn.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>NISN wajib diisi (tepat 10 digit angka).';
            return false;
        }

        if (!hanyaAngka) {
            setFieldState(inputNisn, false);
            counterNisn.classList.add('counter-invalid');
            feedbackNisn.className = 'live-feedback text-danger';
            feedbackNisn.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>NISN hanya boleh berisi angka 0-9! Karakter bukan angka terdeteksi.';
            return false;
        }

        if (panjang < 10) {
            setFieldState(inputNisn, false);
            counterNisn.classList.add('counter-progress');
            feedbackNisn.className = 'live-feedback text-warning-emphasis';
            feedbackNisn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Kurang ' + (10 - panjang) + ' digit lagi (wajib tepat 10 digit angka).';
            return false;
        }

        if (panjang > 10) {
            setFieldState(inputNisn, false);
            counterNisn.classList.add('counter-invalid');
            feedbackNisn.className = 'live-feedback text-danger';
            feedbackNisn.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>NISN melebihi 10 digit.';
            return false;
        }

        setFieldState(inputNisn, true);
        counterNisn.classList.add('counter-valid');
        counterNisn.textContent = '10/10 digit ✓';
        feedbackNisn.className = 'live-feedback text-success';
        feedbackNisn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>NISN valid (tepat 10 digit angka).';
        return true;
    }

    function handleNoHpKeyup() {
        const nilai = inputNoHp.value.trim();
        const panjang = nilai.length;
        const hanyaAngka = /^[0-9]*$/.test(nilai);

        counterNoHp.textContent = panjang + ' digit';
        counterNoHp.className = 'digit-counter-badge';

        if (panjang === 0) {
            setFieldState(inputNoHp, false);
            counterNoHp.classList.add('counter-invalid');
            feedbackNoHp.className = 'live-feedback text-danger';
            feedbackNoHp.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Nomor HP wajib diisi.';
            return false;
        }

        if (!hanyaAngka) {
            setFieldState(inputNoHp, false);
            counterNoHp.classList.add('counter-invalid');
            feedbackNoHp.className = 'live-feedback text-danger';
            feedbackNoHp.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>Nomor HP hanya boleh berisi angka 0-9! Hapus huruf atau simbol.';
            return false;
        }

        if (panjang > 15) {
            setFieldState(inputNoHp, false);
            counterNoHp.classList.add('counter-invalid');
            feedbackNoHp.className = 'live-feedback text-danger';
            feedbackNoHp.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Nomor HP maksimal 15 digit.';
            return false;
        }

        setFieldState(inputNoHp, true);
        counterNoHp.classList.add('counter-valid');
        counterNoHp.textContent = panjang + ' digit ✓';
        feedbackNoHp.className = 'live-feedback text-success';
        feedbackNoHp.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Format nomor HP valid (hanya karakter angka).';
        return true;
    }

    inputNisn.addEventListener('keyup', handleNisnKeyup);
    inputNoHp.addEventListener('keyup', handleNoHpKeyup);

    // =========================================================================
    // EVENT 2: onchange -> Dropdown Pilihan Jurusan menampilkan info jurusan dinamis
    // =========================================================================
    function handleJurusanChange() {
        const kode = selectJurusan.value;
        const detail = deskripsiJurusan[kode];

        if (!detail) {
            infoJurusan.className = 'd-none';
            infoJurusan.innerHTML = '';
            setFieldState(selectJurusan, false);
            return false;
        }

        setFieldState(selectJurusan, true);
        infoJurusan.className = detail.boxClass;
        infoJurusan.innerHTML =
            '<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">' +
                '<strong class="text-dark">' + detail.nama + '</strong>' +
                '<span class="badge ' + detail.badgeClass + ' rounded-pill">Jurusan Dipilih: ' + detail.kode + '</span>' +
            '</div>' +
            '<p class="small text-secondary mb-1">' + detail.ringkasan + '</p>' +
            '<div class="small text-dark"><strong>Prospek Karir:</strong> ' + detail.prospek + '</div>';

        return true;
    }

    selectJurusan.addEventListener('change', handleJurusanChange);

    // Sorot kartu pilihan jenis kelamin saat diubah
    radioJenisKelamin.forEach(function (radio) {
        radio.addEventListener('change', function () {
            document.querySelectorAll('.gender-option').forEach(function (label) {
                label.classList.remove('is-selected');
            });
            const parentLabel = radio.closest('.gender-option');
            if (parentLabel) {
                parentLabel.classList.add('is-selected');
            }
            if (feedbackJenisKelamin) {
                feedbackJenisKelamin.classList.add('d-none');
            }
        });
    });

    // Bersihkan status invalid pada input standar saat diisi
    [inputTempatLahir, inputTanggalLahir, inputAlamat, inputAsalSekolah].forEach(function (el) {
        el.addEventListener('input', function () {
            setFieldState(el, el.value.trim() !== '');
        });
    });

    // =========================================================================
    // VALIDASI LENGKAP FORM & PENGISIAN RINGKASAN MODAL
    // =========================================================================
    function validateAllFields() {
        const errors = [];
        let firstInvalidEl = null;

        function markInvalid(el, message) {
            errors.push(message);
            if (!firstInvalidEl && el) {
                firstInvalidEl = el;
            }
        }

        // 1. Nama Lengkap
        if (!handleNamaInput()) {
            const val = inputNama.value.trim();
            if (val === '') {
                markInvalid(inputNama, 'Nama lengkap wajib diisi.');
            } else if (val.length < 3) {
                markInvalid(inputNama, 'Nama lengkap minimal 3 karakter.');
            } else {
                markInvalid(inputNama, 'Nama lengkap tidak boleh mengandung angka.');
            }
        }

        // 2. NISN (tepat 10 digit angka)
        if (!handleNisnKeyup()) {
            const val = inputNisn.value.trim();
            if (val === '') {
                markInvalid(inputNisn, 'NISN wajib diisi.');
            } else if (!/^[0-9]+$/.test(val)) {
                markInvalid(inputNisn, 'NISN hanya boleh berisi angka 0-9.');
            } else {
                markInvalid(inputNisn, 'NISN wajib berjumlah tepat 10 digit angka.');
            }
        }

        // 3. Tempat Lahir
        if (inputTempatLahir.value.trim() === '') {
            setFieldState(inputTempatLahir, false);
            markInvalid(inputTempatLahir, 'Tempat lahir wajib diisi.');
        } else {
            setFieldState(inputTempatLahir, true);
        }

        // 4. Tanggal Lahir
        if (inputTanggalLahir.value.trim() === '') {
            setFieldState(inputTanggalLahir, false);
            markInvalid(inputTanggalLahir, 'Tanggal lahir wajib diisi.');
        } else {
            setFieldState(inputTanggalLahir, true);
        }

        // 5. Jenis Kelamin
        const jk = getSelectedJenisKelamin();
        if (jk !== 'Laki-laki' && jk !== 'Perempuan') {
            if (feedbackJenisKelamin) {
                feedbackJenisKelamin.classList.remove('d-none');
            }
            markInvalid(radioJenisKelamin[0], 'Jenis kelamin wajib dipilih (Laki-laki atau Perempuan).');
        } else if (feedbackJenisKelamin) {
            feedbackJenisKelamin.classList.add('d-none');
        }

        // 6. Alamat
        if (inputAlamat.value.trim() === '') {
            setFieldState(inputAlamat, false);
            markInvalid(inputAlamat, 'Alamat lengkap wajib diisi.');
        } else {
            setFieldState(inputAlamat, true);
        }

        // 7. Asal Sekolah
        if (inputAsalSekolah.value.trim() === '') {
            setFieldState(inputAsalSekolah, false);
            markInvalid(inputAsalSekolah, 'Asal sekolah wajib diisi.');
        } else {
            setFieldState(inputAsalSekolah, true);
        }

        // 8. Nomor HP (hanya angka)
        if (!handleNoHpKeyup()) {
            const val = inputNoHp.value.trim();
            if (val === '') {
                markInvalid(inputNoHp, 'Nomor HP wajib diisi.');
            } else if (!/^[0-9]+$/.test(val)) {
                markInvalid(inputNoHp, 'Nomor HP hanya boleh berisi karakter angka 0-9.');
            } else {
                markInvalid(inputNoHp, 'Nomor HP maksimal 15 digit angka.');
            }
        }

        // 9. Pilihan Jurusan
        if (selectJurusan.value !== 'RPL' && selectJurusan.value !== 'TKJ') {
            setFieldState(selectJurusan, false);
            markInvalid(selectJurusan, 'Pilihan jurusan wajib dipilih (RPL atau TKJ).');
        } else {
            setFieldState(selectJurusan, true);
        }

        if (errors.length > 0) {
            showFormAlert(errors);
            if (firstInvalidEl && typeof firstInvalidEl.focus === 'function') {
                firstInvalidEl.focus({ preventScroll: true });
            }
            return false;
        }

        hideFormAlert();
        return true;
    }

    function populateAndShowModal() {
        const jurusanDipilih = deskripsiJurusan[selectJurusan.value];

        document.getElementById('previewNama').textContent        = inputNama.value.trim();
        document.getElementById('previewNisn').textContent        = inputNisn.value.trim();
        document.getElementById('previewTtl').textContent         = inputTempatLahir.value.trim() + ', ' + formatTanggalIndonesia(inputTanggalLahir.value.trim());
        document.getElementById('previewJk').textContent          = getSelectedJenisKelamin();
        document.getElementById('previewAlamat').textContent      = inputAlamat.value.trim();
        document.getElementById('previewAsalSekolah').textContent = inputAsalSekolah.value.trim();
        document.getElementById('previewNoHp').textContent        = inputNoHp.value.trim();
        document.getElementById('previewJurusan').textContent     = jurusanDipilih ? jurusanDipilih.nama : selectJurusan.value;

        if (modalKonfirmasi) {
            modalKonfirmasi.show();
        }
    }

    // =========================================================================
    // EVENT 1: onclick -> Tombol Konfirmasi, Tombol Kirim di Modal, & Tombol Kembali
    // =========================================================================
    if (btnKonfirmasi) {
        btnKonfirmasi.addEventListener('click', function () {
            if (validateAllFields()) {
                populateAndShowModal();
            }
        });
    }

    if (btnKirimFinal) {
        btnKirimFinal.addEventListener('click', function () {
            isConfirmedSubmit = true;
            btnKirimFinal.disabled = true;
            btnKirimFinal.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Menyimpan Data...';

            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                if (validateAllFields()) {
                    form.submit();
                } else {
                    isConfirmedSubmit = false;
                    btnKirimFinal.disabled = false;
                    btnKirimFinal.innerHTML = '<i class="bi bi-send-check-fill me-1"></i>Kirim Pendaftaran';
                }
            }
        });
    }

    if (btnKembali) {
        btnKembali.addEventListener('click', function () {
            window.location.href = 'index.php';
        });
    }

    // =========================================================================
    // EVENT 4: onsubmit -> Cegah submit jika validasi gagal & pastikan lewat modal konfirmasi
    // =========================================================================
    form.addEventListener('submit', function (e) {
        if (!validateAllFields()) {
            e.preventDefault();
            isConfirmedSubmit = false;
            if (btnKirimFinal) {
                btnKirimFinal.disabled = false;
                btnKirimFinal.innerHTML = '<i class="bi bi-send-check-fill me-1"></i>Kirim Pendaftaran';
            }
            return;
        }

        // Jika submit dipicu lewat tombol Enter (belum lewat modal), tampilkan modal konfirmasi terlebih dahulu
        if (!isConfirmedSubmit) {
            e.preventDefault();
            populateAndShowModal();
        }
    });

    // =========================================================================
    // INISIALISASI STATUS AWAL (jika ada old input dari PHP atau query ?jurusan=)
    // =========================================================================
    if (inputNama.value.trim() !== '') {
        handleNamaInput();
    }
    if (inputNisn.value.trim() !== '') {
        handleNisnKeyup();
    }
    if (inputNoHp.value.trim() !== '') {
        handleNoHpKeyup();
    }
    if (selectJurusan.value !== '') {
        handleJurusanChange();
    }
});
