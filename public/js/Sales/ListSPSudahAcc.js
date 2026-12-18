$(document).ready(function () {
    let tgl_awal = document.getElementById("tgl_awal");
    let tgl_akhir = document.getElementById("tgl_akhir");
    let btn_redisplay = document.getElementById("btn_redisplay");
    let filterJenisSP = document.getElementById("filter_jenis_sp");
    let id = $(this).data("id");
    let counterRev = $(this).data("counter-rev");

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
        // PRIORITAS SEARCH NO SP
        // ABAIKAN FILTER TANGGAL
        // ======================================

        const searchTerm = String(
            settings.oPreviousSearch?.sSearch || ''
        ).trim().toLowerCase();

        // INDEX 0 = NO SP
        const nomorSP = String(
            data[0] || ''
        ).trim().toLowerCase();

        // Jika pencarian cocok dengan nomor SP,
        // jangan periksa tanggal approval.
        if (
            searchTerm !== '' &&
            nomorSP.includes(searchTerm)
        ) {
            return true;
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

                        "Dokumentasi Produksi": row.DokumentasiProduksi ?? "Tidak Ada"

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


    window.printSuratPesanan = function (idSuratPesanan, counterRev, options = {}) {
        console.log("PRINT SP ID:", idSuratPesanan);
        // =================================================
        // RESET DATA
        // =================================================

        $("#nomor_spSpan").text("No.");
        $("#counterRevPrintSP").hide().text("");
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
                idSuratPesanan: idSuratPesanan,
                counterRev: counterRev
            },
            dataType: "json",
            success: function (response) {
                console.log("PRINT SP RESPONSE:", response);

                if (!response.success) {

                    const message =
                        response.message ||
                        "Data Surat Pesanan tidak ditemukan.";

                    if (typeof options.onError === "function") {
                        options.onError(message);
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: message
                        });
                    }

                    return;
                }


                const header = response.header || {};
                const customer = response.customer || {};
                const details = response.details || [];
                const manager = response.manager || null;
                const sales = response.sales || null;
                const direktur = response.direktur || null;

                // =================================================
                // HEADER
                // =================================================

                $("#nomor_spSpan").text(
                    "No. " +
                    (header.IDSuratPesanan || "")
                );

                const counterRev = header.CounterRev;

                if (
                    counterRev !== null &&
                    counterRev !== undefined &&
                    String(counterRev).trim() !== "" &&
                    Number(counterRev) > 0
                ) {
                    $("#counterRevPrintSP")
                        .text("REV-" + String(parseInt(counterRev, 10)).padStart(2, "0"))
                        .show();
                } else {
                    $("#counterRevPrintSP").hide().text("");
                }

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

                // ==========================================
                // KHUSUS SP LOKAL
                // SEMBUNYIKAN GAMBAR DIREKTUR SAJA
                // ==========================================

                const isSPLokalDirektur = String(
                    header.JenisSP || ''
                ).trim().toUpperCase() === 'L';

                const direkturImage = document.getElementById(
                    "direktur_ttdKolom"
                );

                if (direkturImage) {

                    if (isSPLokalDirektur) {

                        // Hilangkan sumber gambar agar tidak muncul broken image
                        direkturImage.removeAttribute("src");

                        // Hilangkan tulisan ALT
                        direkturImage.removeAttribute("alt");

                        // Sembunyikan gambar saja
                        direkturImage.style.setProperty(
                            "display",
                            "none",
                            "important"
                        );

                    } else {

                        // SP Ekspor: kembalikan tampilan normal
                        direkturImage.style.removeProperty("display");

                        direkturImage.setAttribute(
                            "alt",
                            "Tanda Tangan Direktur"
                        );
                    }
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

                // =============================================
                // TUNGGU GAMBAR DAN DATA SELESAI DIMUAT
                // =============================================

                waitForPrintImages(function () {

                    console.log("Semua data siap untuk dicetak.");

                    // =========================================
                    // MODE DOWNLOAD PDF
                    // =========================================

                    if (typeof options.onReady === "function") {

                        options.onReady({
                            header,
                            customer,
                            details,
                            manager,
                            sales,
                            direktur
                        });

                        return;
                    }

                    // =========================================
                    // MODE PRINT BIASA
                    // =========================================

                    document.body.classList.add("print-sp-active");

                    window.print();

                });
            },

            error: function (xhr) {

                console.error(
                    "PRINT SP ERROR:",
                    xhr.status,
                    xhr.responseText
                );

                const message =
                    xhr.responseJSON?.message ||
                    "Gagal mengambil data Surat Pesanan.";

                if (typeof options.onError === "function") {
                    options.onError(message);
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: message
                    });
                }

            }

        });
    };

    function waitForPrintImages(callback) {
        const imageElements = [
            document.getElementById("sales_ttdKolom"),
            document.getElementById("manager_ttdKolom"),
            document.getElementById("direktur_ttdKolom")
        ];

        const images = imageElements.filter(function (img) {
            return img &&
                img.getAttribute("src") &&
                img.style.display !== "none";
        });

        // Tunggu seluruh gambar selesai dimuat
        const imagePromises = images.map(function (img) {

            if (img.complete && img.naturalWidth > 0) {
                return Promise.resolve();
            }

            return new Promise(function (resolve) {

                img.addEventListener("load", resolve, {
                    once: true
                });

                img.addEventListener("error", resolve, {
                    once: true
                });

            });
        });

        // Tunggu font selesai dimuat
        const fontPromise = document.fonts
            ? document.fonts.ready
            : Promise.resolve();

        Promise.all([
            Promise.all(imagePromises),
            fontPromise
        ]).then(function () {

            // Tunggu browser menyelesaikan rendering
            requestAnimationFrame(function () {

                requestAnimationFrame(function () {

                    // Beri waktu tambahan untuk layout dan paint
                    setTimeout(function () {

                        console.log(
                            "PRINT READY: Seluruh data dan elemen siap dicetak."
                        );

                        window.focus();

                        callback();

                    }, 300);

                });

            });

        });

    }

    // =====================================================
    // GENERATE PDF SURAT PESANAN
    // =====================================================


    async function buatPdfCetakSP() {

        if (typeof html2canvas !== "function") {
            throw new Error("Library html2canvas belum dimuat.");
        }

        if (!window.jspdf?.jsPDF) {
            throw new Error("Library jsPDF belum dimuat.");
        }

        const source = document.getElementById("contoh_printDiv");

        if (!source) {
            throw new Error("Konten cetak SP tidak ditemukan.");
        }

        const PDF_WIDTH = 900;

        // =========================================
        // WRAPPER SEMENTARA
        // =========================================

        const wrapper = document.createElement("div");

        const wrapperId =
            "pdf-sp-render-wrapper-" + Date.now();

        wrapper.id = wrapperId;

        wrapper.style.cssText = `
            position: fixed;
            left: 0;
            top: 0;
            width: ${PDF_WIDTH}px;
            height: auto;
            margin: 0;
            padding: 0;
            overflow: visible;
            background: #ffffff;
            z-index: 2147483647;
            opacity: 0;
            pointer-events: none;
        `;

        // =========================================
        // CLONE KONTEN CETAK
        // =========================================

        const clone = source.cloneNode(true);

        clone.classList.add("pdf-sp-render");

        clone.style.setProperty(
            "width",
            PDF_WIDTH + "px",
            "important"
        );

        clone.style.setProperty(
            "max-width",
            PDF_WIDTH + "px",
            "important"
        );

        clone.style.setProperty(
            "margin",
            "0",
            "important"
        );

        clone.style.setProperty(
            "padding",
            "0",
            "important"
        );

        clone.style.setProperty(
            "display",
            "block",
            "important"
        );

        clone.style.setProperty(
            "background",
            "#ffffff",
            "important"
        );

        // PASTIKAN CONTAINER UTAMA TIDAK MEMOTONG KONTEN
        const mainContainer = clone.querySelector(
            ".acs-div-container"
        );

        if (mainContainer) {

            mainContainer.style.setProperty(
                "width",
                PDF_WIDTH + "px",
                "important"
            );

            mainContainer.style.setProperty(
                "height",
                "auto",
                "important"
            );

            mainContainer.style.setProperty(
                "min-height",
                "0",
                "important"
            );

            mainContainer.style.setProperty(
                "overflow",
                "visible",
                "important"
            );

            mainContainer.style.setProperty(
                "border",
                "none",
                "important"
            );

        }

        wrapper.appendChild(clone);

        document.body.appendChild(wrapper);

        try {

            // =========================================
            // TUNGGU SEMUA GAMBAR
            // =========================================

            const images = Array.from(
                clone.querySelectorAll("img")
            );

            await Promise.all(

                images.map(function (img) {

                    if (
                        img.complete &&
                        img.naturalWidth > 0
                    ) {
                        return Promise.resolve();
                    }

                    if (!img.getAttribute("src")) {
                        return Promise.resolve();
                    }

                    return new Promise(function (resolve) {

                        img.addEventListener(
                            "load",
                            resolve,
                            { once: true }
                        );

                        img.addEventListener(
                            "error",
                            resolve,
                            { once: true }
                        );

                    });

                })

            );

            // =========================================
            // TUNGGU FONT DAN LAYOUT
            // =========================================

            if (document.fonts?.ready) {
                await document.fonts.ready;
            }

            await new Promise(function (resolve) {

                requestAnimationFrame(function () {

                    requestAnimationFrame(resolve);

                });

            });

            // =========================================
            // HTML KE CANVAS
            // =========================================

            const canvas = await html2canvas(clone, {

                scale: 2,

                useCORS: true,

                allowTaint: false,

                backgroundColor: "#ffffff",

                logging: false,

                windowWidth: 1200,

                windowHeight: 1800,

                scrollX: 0,

                scrollY: 0,

                x: 0,

                y: 0,

                // Tampilkan wrapper hanya di dokumen
                // hasil clone html2canvas.
                onclone: function (clonedDocument) {

                    const clonedWrapper =
                        clonedDocument.getElementById(wrapperId);

                    if (clonedWrapper) {

                        clonedWrapper.style.opacity = "1";

                        clonedWrapper.style.visibility = "visible";

                    }

                }

            });

            if (!canvas.width || !canvas.height) {

                throw new Error(
                    "Gagal membuat gambar PDF SP."
                );

            }

            console.log("PDF CANVAS:", {
                width: canvas.width,
                height: canvas.height
            });

            // =========================================
            // BUAT PDF A4
            // =========================================

            const { jsPDF } = window.jspdf;

            const pdf = new jsPDF({

                orientation: "portrait",

                unit: "mm",

                format: "a4"

            });

            const pageWidth =
                pdf.internal.pageSize.getWidth();

            const pageHeight =
                pdf.internal.pageSize.getHeight();

            // Margin kiri dan kanan lebih aman.
            const margin = 10;

            const usableWidth =
                pageWidth - (margin * 2);

            const usableHeight =
                pageHeight - (margin * 2);

            // =========================================
            // TINGGI CANVAS PER HALAMAN
            // =========================================

            const pagePixelHeight = Math.floor(

                canvas.width *
                usableHeight /
                usableWidth

            );

            // =========================================
            // MULTI HALAMAN
            // =========================================

            let offsetY = 0;

            let pageIndex = 0;

            while (offsetY < canvas.height) {

                const sliceHeight = Math.min(

                    pagePixelHeight,

                    canvas.height - offsetY

                );

                const pageCanvas =
                    document.createElement("canvas");

                pageCanvas.width = canvas.width;

                pageCanvas.height = sliceHeight;

                const ctx = pageCanvas.getContext("2d");

                if (!ctx) {
                    throw new Error(
                        "Gagal membuat canvas halaman PDF."
                    );
                }

                ctx.fillStyle = "#ffffff";

                ctx.fillRect(
                    0,
                    0,
                    pageCanvas.width,
                    pageCanvas.height
                );

                ctx.drawImage(

                    canvas,

                    0,
                    offsetY,

                    canvas.width,
                    sliceHeight,

                    0,
                    0,

                    canvas.width,
                    sliceHeight

                );

                if (pageIndex > 0) {
                    pdf.addPage();
                }

                const imageData =
                    pageCanvas.toDataURL("image/jpeg", 0.95);

                const imageHeight =
                    sliceHeight * usableWidth / canvas.width;

                pdf.addImage(

                    imageData,

                    "JPEG",

                    margin,

                    margin,

                    usableWidth,

                    imageHeight,

                    undefined,

                    "FAST"

                );

                offsetY += sliceHeight;

                pageIndex++;

            }

            console.log(
                "TOTAL HALAMAN PDF:",
                pageIndex
            );

            return pdf.output("blob");

        } finally {

            // HAPUS WRAPPER SEMENTARA
            wrapper.remove();

        }

    }



    // =====================================================
    // PRINT SP - MODAL
    // =====================================================

    $(document).on("click", ".DetailSP", function (e) {
        e.preventDefault();

        const idSuratPesanan = $(this).data("id");
        const counterRev = $(this).attr("data-counter-rev");

        if (!idSuratPesanan) {
            Swal.fire({
                icon: "warning",
                title: "No SP Tidak Ditemukan",
                text: "Nomor Surat Pesanan tidak ditemukan."
            });

            return;
        }

        console.log("PRINT SP:", idSuratPesanan);
        console.log("COUNTER REV:", counterRev);

        printSuratPesanan(idSuratPesanan, counterRev);
    });

    window.addEventListener("afterprint", function () {
        console.log("PRINT SELESAI / DIBATALKAN");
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

    // =====================================================
    // DOWNLOAD ZIP SP + DOKUMENTASI PRODUKSI
    // =====================================================
    $(document).on("click", ".btnDownloadSP", async function (e) {
        e.preventDefault();

        const btn = $(this);
        const idSP = String(btn.attr("data-id") || "").trim();
        const counterRev = String(btn.attr("data-counter-rev") || "").trim();
        const url = btn.attr("data-url");

        console.log("DOWNLOAD SP CLICK:", {
            idSP,
            counterRev,
            url
        });

        if (btn.prop("disabled")) {
            return;
        }

        if (!idSP || counterRev === "" || !url) {

            Swal.fire({
                icon: "warning",
                title: "Data Tidak Lengkap",
                text: "ID SP, CounterRev, atau URL tidak ditemukan."
            });

            return;
        }

        btn.prop("disabled", true);

        Swal.fire({
            title: "Sedang Download",
            html: "Mohon Tunggu.",
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: function () {
                Swal.showLoading();
            }

        });

        // =========================================
        // FUNGSI ERROR
        // =========================================

        function tampilkanError(message) {

            Swal.fire({
                icon: "error",
                title: "Download Gagal",
                text: message || "Terjadi kesalahan saat download."
            });

            btn.prop("disabled", false);

        }

        // =========================================
        // AMBIL DATA SURAT PESANAN
        // =========================================

        window.printSuratPesanan(

            idSP,

            counterRev,

            {

                onReady: async function () {

                    try {

                        // =================================
                        // GENERATE PDF SP
                        // =================================

                        console.log("GENERATE PDF SP...");

                        const pdfBlob = await buatPdfCetakSP();

                        if (!pdfBlob || pdfBlob.size === 0) {

                            throw new Error(
                                "PDF Surat Pesanan gagal dibuat."
                            );

                        }

                        console.log("PDF BERHASIL:", pdfBlob.size);

                        // =================================
                        // FORM DATA
                        // =================================

                        const formData = new FormData();

                        formData.append(
                            "_token",
                            $('meta[name="csrf-token"]').attr("content")
                        );

                        formData.append(
                            "counterRev",
                            counterRev
                        );

                        formData.append(
                            "sp_pdf",
                            pdfBlob,
                            `SuratPesanan_${idSP}.pdf`
                        );

                        // =================================
                        // KIRIM KE CONTROLLER
                        // =================================

                        console.log("POST DOWNLOAD ZIP:", url);

                        const response = await fetch(url, {

                            method: "POST",

                            headers: {
                                "Accept": "application/zip, application/json",
                                "X-Requested-With": "XMLHttpRequest"
                            },

                            body: formData

                        });

                        // =================================
                        // CEK RESPONSE
                        // =================================

                        if (!response.ok) {

                            const contentType =
                                response.headers.get("content-type") || "";

                            let message =
                                "Gagal menggabungkan PDF dan dokumentasi.";

                            if (contentType.includes("application/json")) {

                                const result = await response.json();

                                message = result.message || message;

                            } else {

                                console.error(
                                    "SERVER ERROR:",
                                    await response.text()
                                );

                            }

                            throw new Error(message);

                        }

                        const contentType =
                            response.headers.get("content-type") || "";

                        if (
                            !contentType.includes("application/zip") &&
                            !contentType.includes("application/x-zip-compressed")
                        ) {

                            const responseText = await response.text();

                            console.error(
                                "RESPONSE BUKAN ZIP:",
                                responseText
                            );

                            throw new Error(
                                "Server tidak mengembalikan file ZIP. Periksa route, autentikasi, dan response Controller."
                            );

                        }

                        // =================================
                        // TERIMA FILE ZIP
                        // =================================

                        const zipBlob = await response.blob();

                        if (zipBlob.size === 0) {
                            throw new Error("File ZIP kosong.");
                        }

                        const safeId = idSP.replace(
                            /[^A-Za-z0-9_-]/g,
                            "_"
                        );

                        const revision = String(
                            Number(counterRev)
                        ).padStart(2, "0");

                        const fileName =
                            `SP_Dokumentasi_${safeId}_REV-${revision}.zip`;

                        // =================================
                        // DOWNLOAD
                        // =================================

                        const blobUrl = URL.createObjectURL(zipBlob);

                        const link = document.createElement("a");

                        link.href = blobUrl;

                        link.download = fileName;

                        document.body.appendChild(link);

                        link.click();

                        link.remove();

                        setTimeout(function () {
                            URL.revokeObjectURL(blobUrl);
                        }, 2000);

                        Swal.fire({

                            icon: "success",

                            title: "Download Berhasil",

                            text: "Dokumentasi telah berhasil diunduh.",

                            timer: 2500,

                            showConfirmButton: false

                        });

                    } catch (error) {

                        console.error(
                            "DOWNLOAD ZIP ERROR:",
                            error
                        );

                        tampilkanError(error.message);

                    } finally {

                        btn.prop("disabled", false);

                    }

                },

                onError: function (message) {

                    tampilkanError(message);

                }

            }

        );

    });
});

