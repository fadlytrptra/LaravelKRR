$(document).ready(function () {
    let tgl_awal = document.getElementById("tgl_awal");
    let tgl_akhir = document.getElementById("tgl_akhir");
    let btn_redisplay = document.getElementById("btn_redisplay");
    let filterJenisSP = document.getElementById("filter_jenis_sp");

    // DEFAULT TANGGAL HARI INI
    tgl_awal.valueAsDate = new Date();
    tgl_akhir.valueAsDate = new Date();


    // ==========================================
    // DATATABLE
    // ==========================================

    let table = $('#table_SP').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 10,

        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "Semua"]
        ],

        order: [
            [7, 'desc']
        ],

        columnDefs: [

            {
                // KOLOM YANG DITAMPILKAN
                targets: [0, 1, 2, 3, 4, 5, 6, 7, 8],
                className: 'text-center'
            },

            {
                targets: [9, 10, 11],
                visible: false,
                searchable: true
            }

        ]

    });


    // ==========================================
    // FILTER JENIS SP + TANGGAL APPROVAL
    // ==========================================

    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        if (settings.nTable.id !== 'table_SP') {
            return true;
        }

        // ======================================
        // FILTER JENIS SP
        // ======================================

        const filterJenis = (
            filterJenisSP.value || ''
        ).trim().toUpperCase();

        // INDEX 9 = JenisSP
        const jenisData = (
            data[9] || ''
        ).trim().toUpperCase();

        if (
            filterJenis !== '' &&
            jenisData !== filterJenis
        ) {
            return false;
        }

        // ======================================
        // FILTER TANGGAL
        // ======================================

        const tanggalMulai = tgl_awal.value;
        const tanggalAkhir = tgl_akhir.value;

        if (!tanggalMulai && !tanggalAkhir) {
            return true;
        }

        // ======================================
        // IDENTIFIKASI DATA LAMA
        // ======================================

        const statusSP = String(
            data[10] || ''
        ).trim();

        const isDataLama = statusSP === '__NULL__';

        let waktuApproval = '';

        if (isDataLama) {

            // ==================================
            // DATA LAMA
            // Gunakan Tgl_Pesan
            // INDEX 11
            // ==================================

            waktuApproval = data[11];

        } else {

            // ==================================
            // DATA BARU
            // Gunakan tanggal approval
            // ==================================

            const waktuAccManager = data[5];
            const waktuAccDirektur = data[7];

            const direkturText = String(
                waktuAccDirektur || ''
            ).trim().toLowerCase();

            waktuApproval = waktuAccDirektur;

            // Jika Direktur kosong atau tidak perlu ACC,
            // gunakan tanggal ACC Manager.
            if (
                !direkturText ||
                direkturText === '-' ||
                direkturText.includes('tidak perlu acc')
            ) {
                waktuApproval = waktuAccManager;
            }
        }

        // ======================================
        // PARSING TANGGAL
        // Format MM/DD/YYYY
        // ======================================

        waktuApproval = String(
            waktuApproval || ''
        ).trim();

        if (!waktuApproval || waktuApproval === '-') {
            return false;
        }

        const tanggalText = waktuApproval.split(' ')[0];

        const tanggalParts = tanggalText.split('/');

        if (tanggalParts.length !== 3) {
            return false;
        }

        const tanggalData =
            tanggalParts[2] + '-' +
            tanggalParts[0].padStart(2, '0') + '-' +
            tanggalParts[1].padStart(2, '0');

        // ======================================
        // FILTER TANGGAL AWAL
        // ======================================

        if (
            tanggalMulai &&
            tanggalData < tanggalMulai
        ) {
            return false;
        }

        // ======================================
        // FILTER TANGGAL AKHIR
        // ======================================

        if (
            tanggalAkhir &&
            tanggalData > tanggalAkhir
        ) {
            return false;
        }

        return true;

    });


    // ==========================================
    // FILTER PERTAMA KALI HALAMAN DIBUKA
    // ==========================================

    table.draw();


    // ==========================================
    // FILTER JENIS SP LANGSUNG BERUBAH
    // ==========================================

    $("#filter_jenis_sp").on("change", function () {
        table.draw();
    });


    // ==========================================
    // REDISPLAY
    // ==========================================

    btn_redisplay.addEventListener(
        "click",
        function (event) {

            event.preventDefault();

            if (
                tgl_awal.value &&
                tgl_akhir.value &&
                tgl_awal.value > tgl_akhir.value
            ) {

                Swal.fire({

                    icon: 'warning',

                    title: 'Tanggal Tidak Valid',

                    text: 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir.'

                });

                return;
            }

            table.draw();

        }
    );


    $("#btnExportExcel").on("click", function () {
        let exportUrl = $(this).data("url");

        let requestData = {
            _token: $('meta[name="csrf-token"]').attr("content"),
            jenisStore: "exportToExcel",

            // Filter tanggal ACC Direktur
            tgl_awal: $("#tgl_awal").val(),
            tgl_akhir: $("#tgl_akhir").val()
        };

        $.ajax({
            url: exportUrl,
            method: "POST",
            data: requestData,
            success: function (response) {

                console.log("TYPE:", typeof response);
                console.log("RESPONSE:", response);

                let rows = response.data ?? response;

                if (!Array.isArray(rows)) {
                    alert("Format response tidak valid");
                    console.error(
                        "Response bukan array:",
                        rows
                    );

                    return;
                }

                if (rows.length === 0) {

                    alert(
                        "Tidak ada data SP yang sesuai dengan filter."
                    );

                    return;
                }

                // ==========================================
                // DATA UNTUK EXCEL
                // ==========================================
                let dataToExport = rows.map(function (row) {

                    const isDataLama = row.StatusSP === null;

                    const jenisSP = String(
                        row.JenisSP || ''
                    ).trim().toUpperCase();

                    const accDirekturKosong =
                        String(row.AccDirektur ?? '').trim() === '' &&
                        String(row.TglAccDirektur ?? '').trim() === '';

                    const tidakPerluAccDirektur =
                        jenisSP === 'L' || accDirekturKosong;

                    return {

                        "No SP": row.IDSuratPesanan ?? "",

                        "Nama Customer": row.NamaCust ?? "",

                        "Kode Barang": row.KodeBarang ?? "",

                        "Nama Barang": row.NamaBarang ?? "",

                        // MANAGER
                        "User Acc Manager": row.NamaAccManager ?? "-",

                        "Tgl & Jam Approve Manager":
                            row.TglAccManager
                                ? moment(row.TglAccManager)
                                    .format("DD-MM-YYYY HH:mm:ss")
                                : "-",

                        // DIREKTUR
                        "User Acc Direktur":
                            tidakPerluAccDirektur
                                ? "Tidak Perlu Acc"
                                : isDataLama
                                    ? "By Sistem"
                                    : (row.NamaAccDirektur ?? "-"),

                        "Tgl & Jam Approve Direktur":
                            tidakPerluAccDirektur
                                ? "Tidak Perlu Acc"
                                : row.TglAccDirektur
                                    ? moment(row.TglAccDirektur)
                                        .format("DD-MM-YYYY HH:mm:ss")
                                    : "-",

                        "Dokumentasi": row.Dokumentasi ?? "Tidak Ada"

                    };

                });

                // ==========================================
                // WORKSHEET
                // ==========================================

                let ws = XLSX.utils.json_to_sheet(
                    dataToExport
                );

                // ==========================================
                // LEBAR KOLOM
                // ==========================================

                ws["!cols"] = [
                    { wch: 15 }, // No SP
                    { wch: 30 }, // Nama Customer
                    { wch: 20 }, // Kode Barang
                    { wch: 40 }, // Nama Barang
                    { wch: 25 }, // User Acc Manager
                    { wch: 25 }, // Tgl Approve Manager
                    { wch: 25 }, // User Acc Direktur
                    { wch: 25 }, // Tgl Approve Direktur
                    { wch: 18 }  // Dokumentasi
                ];

                // ==========================================
                // WORKBOOK
                // ==========================================

                let wb = XLSX.utils.book_new();

                // ==========================================
                // NAMA SHEET & FILE
                // ==========================================

                let now = moment().format(
                    "DD-MM-YYYY_HH-mm-ss"
                );

                let sheetName =
                    `SP_Sudah_ACC_${now}`.substring(0, 31);

                let fileName =
                    `SP_Sudah_ACC_${now}.xlsx`;

                XLSX.utils.book_append_sheet(
                    wb,
                    ws,
                    sheetName
                );

                // ==========================================
                // DOWNLOAD
                // ==========================================

                XLSX.writeFile(
                    wb,
                    fileName
                );

            },

            error: function (xhr) {

                console.error(
                    "Export Excel Error:",
                    xhr.responseText
                );

                let message =
                    "Gagal mengambil data untuk export Excel.";

                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {
                    message = xhr.responseJSON.message;
                }

                alert(message);
            }

        });

    });

    function formatTanggalPrint(tanggal) {
        if (!tanggal) {
            return "";
        }

        const date = new Date(tanggal);

        if (isNaN(date.getTime())) {
            return tanggal;
        }

        const mm = String(date.getMonth() + 1).padStart(2, "0");
        const dd = String(date.getDate()).padStart(2, "0");
        const yyyy = date.getFullYear();

        return `${mm}-${dd}-${yyyy}`;
    }


    window.printSuratPesanan = function (idSuratPesanan) {
        console.log("PRINT SP ID:", idSuratPesanan);
        // =================================================
        // RESET DATA
        // =================================================

        $("#nomor_spSpan").text("No.");
        $("#no_poKolom").text("");
        $("#tgl_poKolom").text("");
        $("#tgl_pesanKolom").text("");
        $("#nama_customerKolom").text("");
        $("#alamat_kantorKolom").text("");
        $("#alamat_kirimKolom").text("");
        $("#jenis_bayarKolom").text("");
        $("#syarat_bayarKolom").text("");
        $("#rencana_kirimKolom").text("");
        $("#keterangan_kolom").html("");
        $("#nama_salesKolom").text("");

        // RESET TANDA TANGAN
        $("#sales_ttdKolom")
            .hide()
            .attr("src", "");

        $("#manager_ttdKolom")
            .hide()
            .attr("src", "");

        $("#manager_namaKolom")
            .text("_______________________");

        $("#direktur_ttdKolom")
            .addClass("ttd-element-hidden")
            .attr("src", "");

        $("#direktur_namaKolom")
            .addClass("ttd-element-hidden")
            .text("");

        $("#direktur_garisKolom").show();


        // RESET DETAIL
        $("#table_sp_print_body").html(`
            <tr>
                <td colspan="4" style="text-align:center;">
                    Loading...
                </td>
            </tr>
        `);


        // =================================================
        // AMBIL DATA
        // =================================================

        $.ajax({

            url: "/ListSPSudahAcc/PrintSP",

            type: "GET",

            data: {
                idSuratPesanan: idSuratPesanan
            },

            dataType: "json",

            success: function (response) {

                console.log("PRINT SP RESPONSE:", response);


                if (!response.success) {

                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text:
                            response.message ||
                            "Data Surat Pesanan tidak ditemukan."
                    });

                    return;
                }


                const header =
                    response.header || {};

                const customer =
                    response.customer || {};

                const details =
                    response.details || [];

                const manager =
                    response.manager || null;

                const sales =
                    response.sales || null;

                const direktur =
                    response.direktur || null;


                // =================================================
                // HEADER
                // =================================================

                $("#nomor_spSpan").text(
                    "No. " +
                    (header.IDSuratPesanan || "")
                );

                $("#no_poKolom").text(
                    header.NO_PO || ""
                );

                $("#tgl_poKolom").text(
                    formatTanggalPrint(header.Tgl_PO)
                );

                $("#tgl_pesanKolom").text(
                    formatTanggalPrint(header.Tgl_Pesan)
                );


                // =================================================
                // CUSTOMER
                // =================================================

                $("#nama_customerKolom").text(
                    customer.NamaCust ||
                    header.NamaCust ||
                    ""
                );

                $("#alamat_kantorKolom").text(
                    customer.Alamat || ""
                );

                $("#alamat_kirimKolom").text(
                    customer.AlamatKirim || ""
                );


                // =================================================
                // PEMBAYARAN
                // =================================================

                $("#jenis_bayarKolom").text(
                    header.NamaPembayaran || ""
                );

                $("#syarat_bayarKolom").text(
                    header.SyaratBayar
                        ? header.SyaratBayar + " Hari"
                        : ""
                );

                $("#keterangan_kolom").html(
                    (header.Ket || "")
                        .replace(/\r\n/g, "<br>")
                        .replace(/\n/g, "<br>")
                );


                // =================================================
                // SALES
                // =================================================

                $("#nama_salesKolom").text(header.NamaSales || "");

                if (sales && sales.FotoTtd) {
                    $("#sales_ttdKolom")
                        .attr("src", sales.FotoTtd)
                        .show();
                }


                // =================================================
                // MANAGER
                // =================================================
                if (manager && manager.NamaUser) {
                    $("#manager_namaKolom")
                        .text(manager.NamaUser);
                }

                if (manager && manager.FotoTtd) {

                    $("#manager_ttdKolom")
                        .attr("src", manager.FotoTtd)
                        .show();

                }


                // =================================================
                // DIREKTUR
                // =================================================

                const adaAccDirektur =
                    header.AccDirektur !== null &&
                    header.AccDirektur !== undefined &&
                    String(header.AccDirektur).trim() !== '' &&

                    header.TglAccDirektur !== null &&
                    header.TglAccDirektur !== undefined &&
                    String(header.TglAccDirektur).trim() !== '';

                if (adaAccDirektur) {

                    // Sembunyikan garis kosong
                    $("#direktur_garisKolom").hide();

                    // Tampilkan nama Direktur
                    if (direktur && direktur.NamaUser) {
                        $("#direktur_namaKolom")
                            .text(direktur.NamaUser)
                            .removeClass("ttd-element-hidden")
                            .show();
                    }

                    // Tampilkan tanda tangan Direktur
                    if (direktur && direktur.FotoTtd) {
                        $("#direktur_ttdKolom")
                            .attr("src", direktur.FotoTtd)
                            .removeClass("ttd-element-hidden")
                            .show();
                    }

                } else {

                    // Belum ACC Direktur: hanya tampilkan garis
                    $("#direktur_ttdKolom")
                        .addClass("ttd-element-hidden")
                        .attr("src", "");

                    $("#direktur_namaKolom")
                        .addClass("ttd-element-hidden")
                        .text("");

                    $("#direktur_garisKolom").show();
                }


                // =================================================
                // DETAIL BARANG
                // =================================================

                let html = "";

                if (details.length === 0) {
                    html = `
                        <tr>
                            <td colspan="4"
                                style="text-align:center;">
                                Tidak ada detail barang
                            </td>
                        </tr>
                    `;

                } else {
                    details.forEach(function (item, index) {
                        let jumlah = "";

                        if (item.JmlOrder !== null && item.JmlOrder !== undefined) {
                            jumlah = numeral(item.JmlOrder)
                                .format("0,0.00");
                        }

                        html += `
                            <tr>
                                <td style="text-align:center;">
                                    ${index + 1}
                                </td>

                                <td>
                                    <b>
                                        ${item.JnsBarang || ""}
                                    </b>
                                    <br>
                                    ${item.NamaType || ""}
                                </td>

                                <td style="text-align:center;">
                                    ${item.KodeBarang || ""}
                                </td>

                                <td style="text-align:center;">
                                    ${jumlah}
                                    ${item.Satuan || ""}
                                </td>

                            </tr>
                        `;
                    });
                }

                $("#table_sp_print_body")
                    .html(html);


                // =================================================
                // RENCANA KIRIM
                // =================================================

                if (details.length > 0) {

                    $("#rencana_kirimKolom").text(
                        formatTanggalPrint(
                            details[0].TglRencanaKirim
                        )
                    );

                }


                // =================================================
                // AKTIFKAN PRINT MODE
                // =================================================

                document.body.classList.add(
                    "print-sp-active"
                );


                // =================================================
                // TUNGGU SEMUA GAMBAR TANDA TANGAN
                // =================================================

                waitForPrintImages(function () {

                    console.log(
                        "Data dan tanda tangan siap. Print."
                    );

                    window.print();

                });

            },

            error: function (xhr) {

                console.error(
                    "PRINT SP ERROR:",
                    xhr.status,
                    xhr.responseText
                );

                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Gagal mengambil data Surat Pesanan."
                });

            }

        });
    };

    function waitForPrintImages(callback) {
        const images = [
            document.getElementById("sales_ttdKolom"),
            document.getElementById("manager_ttdKolom"),
            document.getElementById("direktur_ttdKolom")
        ].filter(function (img) {

            return img &&
                img.src &&
                img.style.display !== "none";

        });


        if (images.length === 0) {
            setTimeout(callback, 100);
            return;
        }


        let remaining = images.length;

        function done() {
            remaining--;
            if (remaining <= 0) {
                setTimeout(callback, 150);
            }
        }


        images.forEach(function (img) {
            if (img.complete) {
                done();

            } else {
                img.addEventListener(
                    "load",
                    done,
                    { once: true }
                );

                img.addEventListener(
                    "error",
                    done,
                    { once: true }
                );
            }
        });
    }


    // =====================================================
    // PRINT SP - MODAL
    // =====================================================

    $(document).on("click", ".DetailSP", function (e) {
        e.preventDefault();

        const idSuratPesanan = $(this).data("id");

        if (!idSuratPesanan) {
            Swal.fire({
                icon: "warning",
                title: "No SP Tidak Ditemukan",
                text: "Nomor Surat Pesanan tidak ditemukan."
            });

            return;
        }

        printSuratPesanan(idSuratPesanan);
    });

    window.addEventListener("afterprint", function () {
        document.body.classList.remove("print-sp-active");
    });

    // =====================================================
    // BATAL SURAT PESANAN
    // =====================================================

    $(document).on("click", ".btnBatalSP", function (e) {
        e.preventDefault();

        const idSP = $(this).data("id");

        if (!idSP) {
            Swal.fire({
                icon: "warning",
                title: "No SP Tidak Ditemukan",
                text: "Nomor Surat Pesanan tidak ditemukan."
            });

            return;
        }

        Swal.fire({
            icon: "warning",
            title: `Batalkan Surat Pesanan ${idSP}?`,
            html: `
                <div style="text-align:center;">
                    <span style="color:red;">
                        Surat Pesanan yang dibatalkan akan dikembalikan ke ACC Manager.
                    </span>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: "Ya, Batalkan SP",
            cancelButtonText: "Tidak",
            confirmButtonColor: "#d33",
            cancelButtonColor: "#6c757d"
        }).then((result) => {

            if (!result.isConfirmed) {
                return;
            }

            Swal.fire({
                title: "Memproses...",
                text: "Sedang membatalkan Surat Pesanan.",
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "/ListSPSudahAcc/BatalSP",
                type: "POST",

                data: {
                    _token: $('meta[name="csrf-token"]').attr("content"),
                    idSuratPesanan: idSP
                },

                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil",
                            text: response.message,
                            confirmButtonText: "OK"
                        }).then(() => {

                            // SP sudah tidak lagi masuk daftar SP Sudah ACC
                            location.reload();

                        });

                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Gagal",
                            text: response.message || "SP gagal dibatalkan."
                        });

                    }

                },

                error: function (xhr) {
                    let message = "Terjadi kesalahan saat membatalkan SP.";

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    console.error("BATAL SP ERROR:", xhr.responseText);

                    Swal.fire({
                        icon: "error",
                        title: "Gagal",
                        text: message
                    });

                }
            });
        });
    });
});

