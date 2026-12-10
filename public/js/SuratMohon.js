document.addEventListener('DOMContentLoaded', function () {
    let btnTambah = document.getElementById('btnTambahSuratMohon');
    let modalElement = document.getElementById('modalTambahSuratMohon');
    let tabel = $('#tblSuratMohon');
    let modalDetailElement = document.getElementById('modalDetailSuratMohon');
    let modalDetail = modalDetailElement ? bootstrap.Modal.getOrCreateInstance(modalDetailElement) : null;
    let detailContent = document.getElementById('detailSuratMohonContent');
    let baseShowUrl = tabel.data('show-url');
    let modalKirimElement = document.getElementById('modalKirimSuratMohon');
    let modalKirim = $('#modalKirimSuratMohon');
    let managerKirimSelect = $('#managerKirim');
    let formKirim = document.getElementById('formKirimSuratMohon');
    let managerKirimError = document.getElementById('managerKirimError');
    let kodeSuratKirim = document.getElementById('kodeSuratKirim');

    // =====================================================
    // DATATABLE SURAT MOHON
    // =====================================================
    const tableSuratMohon = tabel.DataTable({
        processing: true,
        serverSide: false,
        searching: true,
        paging: true,
        info: true,
        ordering: false,
        autoWidth: false,

        ajax: {
            url: tabel.data('url'),
            type: 'GET',

            data: function (d) {
                d.tanggal_awal = $('#filterTanggalAwal').val();
                d.tanggal_akhir = $('#filterTanggalAkhir').val();
                d.status = $('#filterJenisSuratMohon').val();
            },

            dataSrc: 'data',

            error: function (xhr, error, thrown) {
                console.error('AJAX Surat Mohon Error:', xhr.status);
                console.error('Response:', xhr.responseText);
                console.error('Error:', thrown);
            }
        },

        columns: [
            {
                data: null,
                className: 'text-center',
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            {
                data: 'KodeSuratMohon',
                defaultContent: '-',
                render: function (data, type, row) {
                    if (type !== 'display') {
                        return data || '';
                    }

                    if (!data) {
                        return '-';
                    }

                    return `
                        <a href="javascript:void(0)"
                        class="link-detail-surat-mohon"
                        data-id="${row.IdSuratMohon}"
                        title="Klik untuk melihat detail surat">
                            ${data}
                        </a>
                    `;
                }
            },
            {
                data: 'Tanggal',
                defaultContent: '-'
            },
            {
                data: 'Bagian',
                defaultContent: '-'
            },
            {
                data: 'Jabatan',
                defaultContent: '-'
            },
            {
                data: 'UraianPermohonan',
                defaultContent: '-'
            },
            {
                data: 'AlasanPermohonan',
                defaultContent: '-'
            },
            {
                data: 'NamaStatus',
                className: 'text-center',
                defaultContent: '-',

                render: function (data, type, row) {
                    if (type !== 'display') {
                        return data || '';
                    }

                    const status = String(data || '').trim().toUpperCase();
                    const warna = {
                        'SAVED': 'bg-primary text-white',
                        'SUBMIT': 'bg-warning text-dark',
                        'ACC': 'bg-success',
                        'BATAL': 'bg-danger'
                    };

                    const badgeClass = warna[status] || 'bg-dark';
                    return `
                        <span class="badge ${badgeClass}">
                            ${status || '-'}
                        </span>
                    `;
                }
            },
            // =====================================================
            // AKSI
            // =====================================================

            {
                data: null,
                className: 'text-center',
                orderable: false,
                searchable: false,

                render: function (data, type, row) {

                    const id = row.IdSuratMohon;
                    const status = Number(row.StatusACC);

                    // KIRIM hanya aktif ketika SAVED
                    const kirimDisabled = status !== 1 ? 'disabled' : '';

                    // BATAL tidak aktif jika sudah BATAL
                    const batalDisabled = status === 4 ? 'disabled' : '';

                    return `
                        <div class="d-flex justify-content-center flex-wrap gap-1">
                            <!-- KIRIM -->
                            <button
                                type="button"
                                class="btn btn-success btn-sm btn-kirim-surat-mohon"
                                data-id="${id}"
                                data-kode="${row.KodeSuratMohon || ''}"
                                ${kirimDisabled}
                                title="${kirimDisabled ? 'Hanya dapat mengirim surat berstatus SAVED' : 'Kirim surat'}">
                                <i class="fas fa-paper-plane"></i>
                                Kirim
                            </button>

                            <!-- BATAL -->
                            <button
                                type="button"
                                class="btn btn-warning btn-sm btn-batal-surat-mohon"
                                data-id="${id}"
                                data-kode="${row.KodeSuratMohon || ''}"
                                ${batalDisabled}
                                title="Batalkan surat">
                                <i class="fas fa-ban"></i>
                                Batal
                            </button>

                            <!-- DELETE -->
                            <button
                                type="button"
                                class="btn btn-danger btn-sm btn-delete-surat-mohon"
                                data-id="${id}"
                                data-kode="${row.KodeSuratMohon || ''}"
                                title="Hapus surat">
                                <i class="fas fa-trash"></i>
                                Delete
                            </button>

                        </div>
                    `;
                }
            }
        ],

        columnDefs: [
            { targets: 0, width: '4%' },
            { targets: 1, width: '6%' },
            { targets: 2, width: '7%' },
            { targets: 3, width: '8%' },
            { targets: 4, width: '8%' },
            { targets: 5, width: '21%' },
            { targets: 6, width: '21%' },
            { targets: 7, width: '9%' },
            { targets: 8, width: '16%' }
        ],

        language: {
            processing: 'Memuat data...',
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada Surat Permohonan',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Selanjutnya',
                previous: 'Sebelumnya'
            }
        }
    });

    $('#filterTanggalAwal').on('change', function () {
        tableSuratMohon.ajax.reload();
    });

    $('#filterTanggalAkhir').on('change', function () {
        tableSuratMohon.ajax.reload();
    });

    $('#filterJenisSuratMohon').on('change', function () {
        tableSuratMohon.ajax.reload();
    });


    if (btnTambah && modalElement) {
        btnTambah.addEventListener('click', function () {
            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
            modal.show();
        });
    }

    const managerSelect = $('#manager');
    const modalTambah = $('#modalTambahSuratMohon');
    function initSelectManager() {
        if (managerSelect.length && !managerSelect.hasClass('select2-hidden-accessible')) {
            managerSelect.select2({
                placeholder: '-- Cari Nama atau Nomor User --',
                allowClear: true,
                width: '100%',
                dropdownParent: modalTambah,
                language: {
                    noResults: function () {
                        return 'User tidak ditemukan';
                    },
                    searching: function () {
                        return 'Mencari user...';
                    }
                }
            });
        }
    }

    if (modalTambah.length) {
        modalTambah.on('shown.bs.modal', function () {
            initSelectManager();
        });
    }

    const formTambah = modalElement ? modalElement.querySelector('form') : null;
    const managerError = document.getElementById('managerError');

    if (formTambah) {
        // Simpan aksi dari tombol yang diklik
        const tombolSubmit = formTambah.querySelectorAll(
            'button[type="submit"][name="aksi"]'
        );

        tombolSubmit.forEach(function (button) {
            button.addEventListener('click', function () {
                formTambah.dataset.aksi = this.value;
            });
        });


        formTambah.addEventListener('submit', function (e) {
            const aksi = e.submitter
                ? e.submitter.value
                : formTambah.dataset.aksi;

            // Jika aksi tidak diketahui, jangan kirim form
            if (!['save', 'submit'].includes(aksi)) {
                e.preventDefault();
                console.error('Aksi Surat Mohon tidak ditemukan.');
                return;
            }

            // HILANGKAN ERROR SEBELUM VALIDASI
            if (managerError) {
                managerError.classList.add('d-none');
            }

            managerSelect
                .next('.select2-container')
                .find('.select2-selection')
                .css('border-color', '#ced4da');


            // ========
            // SAVE
            // ========

            if (aksi === 'save') {
                return;
            }

            // ========
            // SUBMIT
            // ========

            if (aksi === 'submit') {
                const manager = managerSelect.val();
                if (!manager) {
                    e.preventDefault();
                    if (managerError) {
                        managerError.classList.remove('d-none');
                    }

                    managerSelect
                        .next('.select2-container')
                        .find('.select2-selection')
                        .css('border-color', '#dc3545');


                    // BUKA DROPDOWN SELECT2
                    if (managerSelect.hasClass('select2-hidden-accessible')) {
                        managerSelect.select2('open');
                    } else {
                        managerSelect.trigger('focus');
                    }
                    return;
                }
            }
        });
    }

    managerSelect.on('change', function () {
        if ($(this).val()) {
            if (managerError) {
                managerError.classList.add('d-none');
            }

            managerSelect
                .next('.select2-container')
                .find('.select2-selection')
                .css('border-color', '#ced4da');
        }
    });

    $('#tblSuratMohon').on(
        'click',
        '.link-detail-surat-mohon',
        function (e) {
            e.preventDefault();

            if (!modalDetail || !detailContent) {
                return;
            }

            const id = $(this).data('id');

            // TAMPILKAN LOADING
            detailContent.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary"></div>
                    <p class="mt-2">
                        Memuat Surat Permohonan...
                    </p>
                </div>
            `;

            modalDetail.show();

            // AMBIL TEMPLATE SURAT MELALUI AJAX
            fetch(
                `${baseShowUrl}/${encodeURIComponent(id)}`,
                {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                }
            )
            .then(response => {
                if (!response.ok) {
                    throw new Error(
                        'Gagal mengambil detail Surat Permohonan.'
                    );
                }

                return response.text();
            })
            .then(html => {
                detailContent.innerHTML = html;
            })
            .catch(error => {
                console.error(error);

                detailContent.innerHTML = `
                    <div class="alert alert-danger">
                        Gagal menampilkan Surat Permohonan.
                        Silakan coba kembali.
                    </div>
                `;
            });
        }
    );


    // =====================================================
    // CETAK SURAT MOHON
    // HANYA KERTAS SURAT
    // =====================================================

    document.addEventListener('click', function (e) {
        const btnCetak = e.target.closest('#btnCetakSuratMohon');

        if (!btnCetak) {
            return;
        }

        const paper = document.querySelector('#detailSuratMohonContent .surat-paper');

        if (!paper) {
            alert('Template Surat Permohonan tidak ditemukan!');
            return;
        }

        const styles = Array.from(
            document.querySelectorAll(
                '#detailSuratMohonContent style'
            )
        ).map(style => style.outerHTML).join('\n');


        // =================================================
        // BUAT IFRAME PRINT
        // =================================================
        const iframe = document.createElement('iframe');
        iframe.style.position = 'fixed';
        iframe.style.width = '1px';
        iframe.style.height = '1px';
        iframe.style.left = '-10000px';
        iframe.style.top = '0';
        iframe.style.border = '0';

        document.body.appendChild(iframe);

        const printDocument = iframe.contentWindow.document;
        printDocument.open();
        printDocument.write(`
            <!DOCTYPE html>
            <html>

            <head>
                <meta charset="UTF-8">
                <title>Cetak Surat Permohonan</title>
                ${styles}
                <style>
                    @page {
                        size: A4 portrait;
                        margin: 8mm;
                    }

                    html, body {
                        margin: 0;
                        padding: 0;
                        width: 100%;
                        height: auto;
                        background: white;
                    }

                    .surat-paper {
                        width: 194mm !important;
                        min-height: 281mm !important;
                        margin: 0 auto !important;
                        padding: 0 !important;
                        box-shadow: none !important;
                        background: white !important;
                        position: relative !important;
                        left: auto !important;
                        top: auto !important;
                    }

                    .surat-frame {
                        min-height: 273mm !important;
                        break-inside: avoid !important;
                        page-break-inside: avoid !important;
                    }

                </style>
            </head>

            <body>
                ${paper.outerHTML}
            </body>

            </html>

        `);

        printDocument.close();

        const images = Array.from(printDocument.images);

        Promise.all(
            images.map(img => {
                if (img.complete) {
                    return Promise.resolve();
                }

                return new Promise(resolve => {
                    img.onload = resolve;
                    img.onerror = resolve;
                });
            })

        ).then(() => {
            const printWindow = iframe.contentWindow;
            printWindow.onafterprint = function () {
                iframe.remove();
            };

            printWindow.focus();
            printWindow.print();
        });
    });

    function initSelectManagerKirim() {
        if (managerKirimSelect.length && !managerKirimSelect.hasClass('select2-hidden-accessible')) {
            managerKirimSelect.select2({
                placeholder: '-- Cari Nomor User atau Nama User --',
                allowClear: true,
                width: '100%',
                dropdownParent: modalKirim,
                language: {
                    noResults: function () {
                        return 'User tidak ditemukan';
                    },
                    searching: function () {
                        return 'Mencari user...';
                    }
                }
            });
        }
    }

    if (modalKirim.length) {
        modalKirim.on('shown.bs.modal', function () {
            initSelectManagerKirim();
        });
    }

    // =====================================================
    // BUKA MODAL KIRIM
    // HANYA STATUS SAVED
    // =====================================================

    $('#tblSuratMohon').on('click', '.btn-kirim-surat-mohon', function () {
            const id = $(this).data('id');
            const kode = $(this).data('kode');
            const status = Number($(this).closest('tr').find('td').eq(7).text());

            // Pemeriksaan tambahan menggunakan status dari tombol.
            if ($(this).is(':disabled')) {
                return;
            }

            // SET ACTION FORM
            formKirim.action = `${baseShowUrl}/${encodeURIComponent(id)}/kirim`;
            // TAMPILKAN KODE SURAT
            kodeSuratKirim.value = kode || '-';
            // RESET MANAGER
            managerKirimSelect.val(null).trigger('change');
            managerKirimError.classList.add('d-none');
            // TAMPILKAN MODAL
            bootstrap.Modal.getOrCreateInstance(modalKirimElement).show();
        }
    );


    // =====================================================
    // VALIDASI FORM KIRIM
    // =====================================================

    if (formKirim) {
        formKirim.addEventListener('submit', function (e) {
            const manager = managerKirimSelect.val();
            if (!manager) {
                e.preventDefault();
                managerKirimError.classList.remove('d-none');
                managerKirimSelect
                    .next('.select2-container')
                    .find('.select2-selection')
                    .css('border-color', '#dc3545');

                if (managerKirimSelect.hasClass('select2-hidden-accessible')) {
                    managerKirimSelect.select2('open');
                }
                return;
            }
            managerKirimError.classList.add('d-none');
        });

    }

    managerKirimSelect.on('change', function () {
        if ($(this).val()) {
            managerKirimError.classList.add('d-none');
            managerKirimSelect
                .next('.select2-container')
                .find('.select2-selection')
                .css('border-color', '#ced4da');
        }

    });

    // =====================================================
    // HELPER SUBMIT FORM PATCH / DELETE
    // =====================================================

    function submitLaravelMethodForm(url, method) {
        const csrfToken = document.querySelector('#modalTambahSuratMohon input[name="_token"]')?.value;

        if (!csrfToken) {
            alert('Token keamanan tidak ditemukan. Silakan refresh halaman.');
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        form.style.display = 'none';
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = csrfToken;
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = method;
        form.appendChild(tokenInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }


    // =====================================================
    // KONFIRMASI AKSI
    // =====================================================
    async function konfirmasiAksi(title, text, confirmText) {
        if (typeof Swal !== 'undefined') {
            const result = await Swal.fire({
                icon: 'warning',
                title: title,
                text: text,
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmText,
                cancelButtonText: 'Tidak',
                reverseButtons: true
            });

            return result.isConfirmed;
        }

        return window.confirm(`${title}\n${text}`);
    }


    // =====================================================
    // BATAL SURAT MOHON
    // STATUS MENJADI 4
    // =====================================================

    $('#tblSuratMohon').on('click', '.btn-batal-surat-mohon', async function () {
            const id = $(this).data('id');
            const kode = $(this).data('kode');

            if ($(this).is(':disabled')) {
                return;
            }

            const confirmed = await konfirmasiAksi(
                `Batalkan Surat ${kode}?`,
                'Status Surat Permohonan akan berubah menjadi BATAL.',
                'Ya, Batalkan'
            );

            if (!confirmed) {
                return;
            }

            submitLaravelMethodForm(
                `${baseShowUrl}/${encodeURIComponent(id)}/batal`,
                'PATCH'
            );

        }
    );

    // =====================================================
    // SOFT DELETE SURAT MOHON
    // STATUS MENJADI 4
    // TANPA RELOAD HALAMAN
    // =====================================================

    $('#tblSuratMohon').on('click', '.btn-delete-surat-mohon', async function () {
            const tombol = $(this);
            const id = tombol.data('id');
            const kode = tombol.data('kode');

            // CEGAH DOUBLE CLICK
            if (tombol.prop('disabled')) {
                return;
            }

            // =================================================
            // KONFIRMASI DELETE
            // =================================================

            const confirmed = await konfirmasiAksi(
                `Hapus Surat ${kode}?`,
                'Surat Permohonan akan dihapus. Yakin ingin menghapus data?',
                'Ya, Hapus'
            );

            if (!confirmed) {
                return;
            }

            // =================================================
            // AMBIL CSRF TOKEN
            // =================================================

            const csrfToken = document.querySelector('meta[name="csrf-token"]') ?.getAttribute('content') ||
                document.querySelector('#modalTambahSuratMohon input[name="_token"]')?.value;

            if (!csrfToken) {
                alert('Token keamanan tidak ditemukan. Silakan refresh halaman.');
                return;
            }

            // =================================================
            // DISABLE TOMBOL
            // =================================================

            const htmlTombolAwal = tombol.html();

            tombol
                .prop('disabled', true)
                .html(`
                    <span class="spinner-border spinner-border-sm"></span>
                    Menghapus...
                `);


            // =================================================
            // REQUEST SOFT DELETE
            // =================================================

            $.ajax({
                url: `${baseShowUrl}/${encodeURIComponent(id)}`,
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: csrfToken,
                    _method: 'DELETE'
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },

                // =============================================
                // BERHASIL
                // =============================================
                success: function (response) {
                    if (!response.success) {
                        alert(response.message || 'Gagal menghapus Surat Permohonan.');
                        tombol.prop('disabled', false).html(htmlTombolAwal);
                        return;
                    }

                    tableSuratMohon.ajax.reload(null, false);

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1800,
                            showConfirmButton: false
                        });

                    } else {
                        alert(response.message);
                    }
                },

                // =============================================
                // GAGAL
                // =============================================

                error: function (xhr) {
                    console.error('SOFT DELETE ERROR:', xhr.responseText);

                    const pesan = xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus Surat Permohonan.';
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: pesan
                        });

                    } else {
                        alert(pesan);
                    }

                    tombol.prop('disabled', false).html(htmlTombolAwal);
                }
            });
        }
    );

    // =====================================================
    // TOMBOL KEMBALI DETAIL SURAT
    // =====================================================

    $(document).on('click', '#btnKembaliSuratMohon', function (e) {
        e.preventDefault();

        const modalElement = document.getElementById('modalDetailSurat');

        // Jika dibuka dari halaman List ACC
        if (modalElement) {
            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
            modal.hide();
            return;
        }

        // Jika dibuka dari halaman Surat Mohon biasa
        window.location.href = $(this).data('fallback-url');

    });
});
