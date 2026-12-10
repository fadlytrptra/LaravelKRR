$(document).ready(function () {

    // =====================================================
    // DEFAULT TANGGAL
    // =====================================================

    const today = $('#tblListACCSuratMohon').attr('data-today');

    $('#filterTanggalAwal').val(today);
    $('#filterTanggalAkhir').val(today);


    // =====================================================
    // VALIDASI TANGGAL
    // =====================================================

    function validasiTanggal() {

        const awal = $('#filterTanggalAwal').val();
        const akhir = $('#filterTanggalAkhir').val();

        if (awal && akhir && awal > akhir) {

            Swal.fire({
                icon: 'warning',
                title: 'Tanggal Tidak Valid',
                text: 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.'
            });

            return false;
        }

        return true;
    }


    // =====================================================
    // DATATABLES CUSTOM FILTER TANGGAL
    // =====================================================

    $.fn.dataTable.ext.search.push(function (
        settings,
        data,
        dataIndex
    ) {

        // Hanya berlaku untuk tabel List ACC Surat Mohon
        if (settings.nTable.id !== 'tblListACCSuratMohon') {
            return true;
        }

        const tanggalAwal = $('#filterTanggalAwal').val();
        const tanggalAkhir = $('#filterTanggalAkhir').val();

        if (tanggalAwal && tanggalAkhir && tanggalAwal > tanggalAkhir) {
            return false;
        }

        const row = settings.aoData[dataIndex].nTr;

        const tanggal = $(row).attr('data-tanggal');

        if (!tanggal) {
            return true;
        }

        if (tanggalAwal && tanggal < tanggalAwal) {
            return false;
        }

        if (tanggalAkhir && tanggal > tanggalAkhir) {
            return false;
        }

        return true;

    });


    // =====================================================
    // INISIALISASI DATATABLES
    // =====================================================

    const tableSuratMohon = $('#tblListACCSuratMohon').DataTable({

        processing: false,
        serverSide: false,

        pageLength: 10,

        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, 'Semua']
        ],

        searching: true,
        ordering: true,
        paging: true,
        info: true,
        autoWidth: false,

        order: [
            [3, 'desc']
        ],

        columnDefs: [
            {
                targets: [0, 8],
                orderable: false,
                searchable: false
            }
        ],

        language: {

            search: 'Cari:',

            searchPlaceholder: 'Cari surat permohonan...',

            lengthMenu: 'Tampilkan _MENU_ data',

            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',

            infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',

            infoFiltered: '(disaring dari _MAX_ total data)',

            zeroRecords: 'Data tidak ditemukan',

            emptyTable: 'Tidak ada surat permohonan yang menunggu ACC.',

            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Selanjutnya',
                previous: 'Sebelumnya'
            }
        },

        dom:
            '<"row mb-3"' +
                '<"col-md-6"l>' +
                '<"col-md-6"f>' +
            '>' +
            'rt' +
            '<"row mt-3"' +
                '<"col-md-5"i>' +
                '<"col-md-7"p>' +
            '>',

        drawCallback: function () {

            const api = this.api();

            // Nomor urut mengikuti halaman aktif
            api.rows({
                page: 'current',
                order: 'applied',
                search: 'applied'
            }).nodes().each(function (row, index) {

                $(row).find('.nomor-urut').text(
                    api.page.info().start + index + 1
                );

            });

        }

    });


    // =====================================================
    // EVENT FILTER TANGGAL AWAL
    // =====================================================

    $('#filterTanggalAwal').on('change', function () {

        if (!validasiTanggal()) {
            return;
        }

        tableSuratMohon.draw();

    });


    // =====================================================
    // EVENT FILTER TANGGAL AKHIR
    // =====================================================

    $('#filterTanggalAkhir').on('change', function () {

        if (!validasiTanggal()) {
            return;
        }

        tableSuratMohon.draw();

    });


    // =====================================================
    // RESET FILTER
    // =====================================================

    $('#btnResetFilter').on('click', function () {

        $('#filterTanggalAwal').val(today);
        $('#filterTanggalAkhir').val(today);

        // Reset pencarian DataTables
        tableSuratMohon.search('').draw();

        // Kosongkan input pencarian
        $('.dataTables_filter input').val('');

        // Terapkan kembali filter tanggal hari ini
        tableSuratMohon.draw();

    });


    // =====================================================
    // SIMPAN INSTANCE DATATABLES
    // =====================================================

    window.tableSuratMohonACC = tableSuratMohon;


    // =====================================================
    // LANJUTKAN EVENT ACC, DETAIL, BATAL, CETAK,
    // DAN KEMBALI YANG SUDAH ADA DI BAWAH INI
    // =====================================================



    // =====================================================
    // KONFIRMASI ACC SURAT
    // =====================================================

    $(document).on('submit', '.form-acc', function (e) {

        e.preventDefault();

        const form = this;
        const tombol = $(form).find('.btn-submit-acc');

        if (tombol.prop('disabled')) {
            return;
        }

        Swal.fire({
            icon: 'question',
            title: 'ACC Surat Permohonan?',
            html: `
                <div style="text-align:center;">
                    <p>
                        Apakah Anda yakin ingin menyetujui
                        surat permohonan ini?
                    </p>

                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-check"></i> Ya, ACC',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            reverseButtons: true

        }).then((result) => {

            if (result.isConfirmed) {

                tombol.prop('disabled', true);

                tombol.html(`
                    <span class="spinner-border spinner-border-sm"></span>
                    Proses
                `);

                // Kirim form ke controller store()
                form.submit();

            }

        });

    });

    // =====================================================
    // DETAIL SURAT MELALUI HYPERLINK KODE SURAT
    // MENGGUNAKAN TEMPLATE PRINT SURAT MOHON
    // =====================================================

    $('#tblListACCSuratMohon').on(
        'click',
        '.link-kode-surat',
        function (e) {

            e.preventDefault();

            const id = $(this).data('id');

            if (!id) {
                console.error('ID Surat Mohon tidak ditemukan.');
                return;
            }

            const tabel = $('#tblListACCSuratMohon');

            // URL SuratMohonController@show
            const baseShowUrl = tabel.data('show-url');

            const url = `${baseShowUrl}/${encodeURIComponent(id)}`;

            const modalElement = document.getElementById('modalDetailSurat');

            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

            const detailContent = document.getElementById('detailSuratContent');

            // =================================================
            // TAMPILKAN LOADING
            // =================================================

            detailContent.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary"></div>
                    <p class="mt-2">
                        Memuat Surat Permohonan...
                    </p>
                </div>
            `;

            modal.show();

            // =================================================
            // AMBIL TEMPLATE SURAT MELALUI AJAX
            // SAMA SEPERTI HALAMAN LIST SURAT MOHON
            // =================================================

            fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })

            .then(response => {
                if (!response.ok) {
                    throw new Error(
                        'Gagal mengambil template Surat Permohonan.'
                    );
                }
                return response.text();
            })

            .then(html => {
                // TAMPILKAN HTML SURAT ASLI
                detailContent.innerHTML = html;
            })

            .catch(error => {

                console.error('DETAIL SURAT ERROR:', error);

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
    // ESCAPE HTML
    // =====================================================

    function escapeHtml(text) {

        return $('<div>')
            .text(text)
            .html();

    }

    // =====================================================
    // KONFIRMASI BATAL SURAT MOHON
    // STATUS 2 -> 4
    // =====================================================

    $(document).on('submit', '.form-batal', function (e) {

        e.preventDefault();

        const form = this;

        const tombol = $(form).find('.btn-submit-batal');

        if (tombol.prop('disabled')) {
            return;
        }

        Swal.fire({

            icon: 'warning',

            title: 'Batalkan Surat Permohonan?',

            html: `
                <div style="text-align:center;">
                    <p>
                        Apakah Anda yakin ingin membatalkan
                        surat permohonan ini?
                    </p>

                </div>
            `,

            showCancelButton: true,

            confirmButtonText: '<i class="fas fa-ban"></i> Ya, Batalkan',

            cancelButtonText: 'Tidak',

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            reverseButtons: true

        }).then((result) => {

            if (result.isConfirmed) {

                tombol.prop('disabled', true);

                tombol.html(`
                    <span class="spinner-border spinner-border-sm"></span>
                    Proses
                `);

                // Kirim form ke controller batal()
                form.submit();

            }

        });

    });

    // =====================================================
    // CETAK SURAT MOHON
    // HANYA MENCETAK KERTAS SURAT
    // =====================================================

    document.addEventListener('click', function (e) {

        const btnCetak = e.target.closest('#btnCetakSuratMohon');

        if (!btnCetak) {
            return;
        }

        e.preventDefault();

        // CONTAINER MODAL HALAMAN LIST ACC
        const container = document.getElementById('detailSuratContent');

        if (!container) {
            console.error('Container detailSuratContent tidak ditemukan.');
            return;
        }

        // AMBIL KERTAS SURAT
        const paper = container.querySelector('.surat-paper');

        if (!paper) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Cetak',
                text: 'Template Surat Permohonan tidak ditemukan.'
            });
            return;
        }

        // AMBIL SELURUH STYLE DARI TEMPLATE SURAT
        const styles = Array.from(
            container.querySelectorAll('style')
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

                    body {
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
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

                    button,
                    .btn,
                    .no-print {
                        display: none !important;
                    }

                </style>

            </head>

            <body>

                ${paper.outerHTML}

            </body>
            </html>
        `);

        printDocument.close();

        // =================================================
        // TUNGGU GAMBAR SELESAI DIMUAT
        // =================================================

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

        }).catch(error => {

            console.error('PRINT SURAT ERROR:', error);

            iframe.remove();

        });

    });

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
