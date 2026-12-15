//#region variabel

let table = null;
let selected = [];
let checkboxAll = document.getElementById('checkbox_all');
let formSubmitSelected = document.getElementById('form_submitSelected');
let buttonSubmitSelected = document.getElementById('button_submitSelected');
let buttonBatal = document.getElementById('btn_batal');
let formBatalSelected = document.getElementById('form_batalSelected');

//#endregion


//#region function

function initDataTable() {
    table = $('#table_SP').DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100],
            [10, 25, 50, 100]
        ]
    });

}


function getSelectedSP() {
    selected = [];
    if (!table) {
        return selected;
    }

    table
        .$('input.checkbox_sp:checked')
        .each(function () {
            selected.push($(this).val());

        });

    return selected;
}


function pilihSemua(checked) {
    if (!table) {
        return;
    }

    table
        .$('input.checkbox_sp')
        .prop('checked', checked);

}


function updateCheckboxAll() {
    if (!table) {
        return;
    }

    let total = table
        .rows()
        .nodes()
        .to$()
        .find('.checkbox_sp')
        .length;

    let checked = table
        .rows()
        .nodes()
        .to$()
        .find('.checkbox_sp:checked')
        .length;

    if (checkboxAll) {
        checkboxAll.checked =
            total > 0 && total === checked;

    }

}


function createHiddenInput() {
    $('#selectedSPContainer').empty();
    $.each(selected, function (index, idSP) {
        $('<input>')
            .attr({
                type: 'hidden',
                name: 'nomorSPs[]',
                value: idSP
            })
            .appendTo('#selectedSPContainer');

    });

}


function resetForm() {
    // Uncheck semua checkbox SP
    $('.checkbox_sp').prop('checked', false);

    // Uncheck checkbox Pilih Semua
    $('#checkbox_all').prop('checked', false);

    // Kosongkan hidden input
    $('#selectedSPContainer').empty();

    // Reset array selected
    selected = [];

    // Aktifkan kembali tombol Setujui
    if (buttonSubmitSelected) {
        buttonSubmitSelected.disabled = false;
        buttonSubmitSelected.innerHTML =
            '<span>&#x2713;</span> Setujui Surat Pesanan yang Dipilih';
    }
}


function prosesSetujui() {

    getSelectedSP();

    // Validasi
    if (selected.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Data',
            text: 'Silakan pilih Surat Pesanan terlebih dahulu.'
        });

        return;

    }

    // Buat hidden input
    createHiddenInput();


    // Konfirmasi
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi ACC',
        text:
            'Apakah Anda yakin ingin menyetujui ' +
            selected.length +
            ' Surat Pesanan yang dipilih?',
        showCancelButton: true,
        confirmButtonText: 'Ya, Setujui',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then(function (result) {
        if (result.isConfirmed) {
            // Disable tombol
            if (buttonSubmitSelected) {
                buttonSubmitSelected.disabled = true;
                buttonSubmitSelected.innerHTML =
                    '<span class="spinner-border spinner-border-sm"></span> Memproses...';
            }
            // Submit form
            formSubmitSelected.submit();
        }
    });
}


function formatTanggalPrint(tanggal) {
    if (!tanggal) {
        return "";
    }

    const date = new Date(tanggal);

    if (isNaN(date.getTime())) {
        return tanggal;
    }

    const dd = String(
        date.getDate()
    ).padStart(2, "0");

    const mm = String(
        date.getMonth() + 1
    ).padStart(2, "0");

    const yyyy = date.getFullYear();

    return `${dd}/${mm}/${yyyy}`;
}

function expSetText(id, value) {
    const element = document.getElementById(id);

    if (element) {
        element.textContent = value ?? "";
    }
}

function expEscape(value) {
    return String(value ?? "").replace(/[&<>"']/g, function (char) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        }[char];
    });
}

function expFormatText(value) {
    return expEscape(value).replace(/\r\n|\r|\n/g, "<br>");
}

function expFormatInteger(value) {
    const number = Number(value) || 0;

    return number.toLocaleString("id-ID", {
        maximumFractionDigits: 2
    });
}

function expFormatHargaSatuan(value) {
    if (value === null || value === undefined || value === "") {
        return "";
    }

    const number = Number(value);

    if (!Number.isFinite(number)) {
        return value;
    }

    return number.toLocaleString("en-US", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function expFormatDate(value) {
    if (!value) {
        return "";
    }

    const date = new Date(value);

    if (isNaN(date.getTime())) {
        return value;
    }

    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");
    const year = date.getFullYear();

    return `${month}-${day}-${year}`;
}

// ======================================================
// OPEN MODAL SP EKSPOR DIREKTUR
// ======================================================


function hapusPanelDokumentasi() {
    $("#modalPrintSP, #modalPrintSPEkspor")
        .find(".view-dokumentasi-panel")
        .remove();
}


function openModalPrintSPEkspor(
    idSuratPesanan,
    onReady = null,
    onError = null,
    options = {}
) {

    hapusPanelDokumentasi();
    $("#counterRevDirekturEkspor")
    .hide()
    .text("");
    // RESET HEADER
    const resetIds = [
        "exp_no_spKolom",
        "exp_no_piKolom",
        "exp_no_poKolom",
        "exp_tgl_pesanKolom",
        "exp_nama_customerKolom",
        "exp_alamat_kantorKolom",
        "exp_destination_kolom",
        "exp_remarks_quantityKolom",
        "exp_remarks_packingKolom",
        "exp_remarks_priceKolom",
        "exp_destination_portKolom",
        "exp_cargo_readyKolom",
        "exp_manager_namaKolom",
        "exp_tgl_acc_managerKolom"
    ];

    resetIds.forEach(id => expSetText(id, ""));

    // RESET SALES
    $("#exp_nama_penerimaOrderKolom").val("");

    $("#exp_sales_ttdKolom")
        .hide()
        .attr("src", "");

    // RESET MANAGER
    $("#exp_manager_ttdKolom")
        .hide()
        .attr("src", "");

    $("#exp_item_conditionKolom").hide();

    // RESET TABEL
    $("#table_sp_ekspor_body").html(`
        <tr>
            <td colspan="6" style="text-align:center;">
                Loading...
            </td>
        </tr>
    `);

    // REQUEST
    const params = new URLSearchParams({
        idSuratPesanan: String(idSuratPesanan)
    });

    const url =
        `/SuratPesananDirektur/PrintSPEkspor?${params.toString()}`;

    console.log("REQUEST SP EKSPOR DIREKTUR:", url);

    fetch(url)
        .then(async response => {

            const rawResponse = await response.text();

            if (!response.ok) {
                throw new Error(
                    `HTTP ${response.status}: ${rawResponse}`
                );
            }

            if (!rawResponse.trim()) {
                throw new Error("Respons server kosong.");
            }

            return JSON.parse(rawResponse);
        })
        .then(data => {

            console.log("DATA SP EKSPOR DIREKTUR:", data);

            if (!data.success) {
                throw new Error(
                    data.message || "Gagal mengambil data SP Ekspor."
                );
            }

            const header = data.header;
            const details = data.details || [];
            const sales = data.sales;
            const manager = data.manager;

            // ==========================================
            // COUNTER REVISI SP EKSPOR
            // ==========================================

            setCounterRevDirektur(
                "#counterRevDirekturEkspor",
                header.CounterRev
            );

            // ==================================================
            // HEADER
            // ==================================================

            expSetText(
                "exp_no_spKolom",
                "No. " + (header.IDSuratPesanan || "")
            );

            expSetText("exp_no_piKolom", header.NO_PI || "");
            expSetText("exp_no_poKolom", header.NO_PO || "");

            expSetText(
                "exp_tgl_pesanKolom",
                expFormatDate(header.Tgl_Pesan)
            );

            expSetText(
                "exp_nama_customerKolom",
                header.NamaCust || ""
            );

            expSetText(
                "exp_alamat_kantorKolom",
                header.Alamat || ""
            );


            // ==================================================
            // TABEL DETAIL
            // ==================================================

            let html = "";
            let grandTotalBarang = 0;
            let satuanJmlOrder = "";

            if (details.length === 0) {

                html = `
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Tidak ada detail barang
                        </td>
                    </tr>
                `;

            } else {

                details.forEach((item, index) => {

                    const qty = Number(item.JmlOrder) || 0;

                    grandTotalBarang += qty;

                    satuanJmlOrder = item.Satuan === "LBR"
                        ? "PCS"
                        : (item.Satuan || "");

                    const uraian = String(item.UraianPesanan || "");

                    if (uraian.includes(" | ")) {

                        const uraianArray = uraian
                            .replace(/\r\n/g, "\n")
                            .split(" | ");

                        const ketQty =
                            uraianArray.length > 6 &&
                            uraianArray[6] !== ""
                                ? "(" + expEscape(uraianArray[6]) + ")"
                                : "";

                        expSetText(
                            "exp_cargo_readyKolom",
                            uraianArray[4] || ""
                        );

                        html += `
                            <tr>
                                <td>
                                    ${expFormatText(uraianArray[5] || "")}
                                </td>

                                <td>
                                    ${expFormatText(uraianArray[1] || "")}
                                </td>

                                <td>
                                    ${expFormatText(uraianArray[3] || "")}
                                    <br><br>
                                    ${expFormatText(uraianArray[2] || "")}
                                </td>

                                <td style="text-align:center;">
                                    ${expFormatInteger(qty)}
                                    ${expEscape(satuanJmlOrder)}
                                    ${ketQty ? "<br>" + ketQty : ""}
                                </td>

                                <td style="text-align:center;">
                                    ${expEscape(item.KodeBarang || "")}
                                </td>

                                <td style="text-align:center;">
                                    ${Number(item.HargaSatuan || 0).toLocaleString('en-US', {
                                        minimumFractionDigits: 5,
                                        maximumFractionDigits: 5
                                    })}
                                </td>
                            </tr>
                        `;

                    } else {

                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>No Data</td>
                                <td>No Data</td>

                                <td style="text-align:center;">
                                    ${expFormatInteger(qty)}
                                    ${expEscape(satuanJmlOrder)}
                                </td>

                                <td style="text-align:center;">
                                    ${expEscape(item.KodeBarang || "")}
                                </td>

                                <td style="text-align:center; white-space:nowrap;">
                                    ${expFormatHargaSatuan(item.HargaSatuan)}
                                </td>
                            </tr>
                        `;
                    }
                });
            }

            // GRAND TOTAL
            if (details.length > 0) {

                html += `
                    <tr>
                        <td></td>
                        <td></td>

                        <td style="text-align:center;">
                            <b>Grand Total</b>
                        </td>

                        <td style="text-align:center;">
                            <b>
                                ${expFormatInteger(grandTotalBarang)}
                                ${expEscape(satuanJmlOrder)}
                            </b>
                        </td>

                        <td></td>
                        <td></td>
                    </tr>
                `;
            }

            $("#table_sp_ekspor_body").html(html);


            // ==================================================
            // REMARKS
            // ==================================================

            const keterangan = String(header.Ket || "");

            if (keterangan.includes(" | ")) {

                const ketArray = keterangan
                    .replace(/\r\n/g, "\n")
                    .split(" | ");

                expSetText(
                    "exp_remarks_quantityKolom",
                    ketArray[2] || ""
                );

                expSetText(
                    "exp_remarks_packingKolom",
                    ketArray[3] || ""
                );

                expSetText(
                    "exp_remarks_priceKolom",
                    ketArray[4] || ""
                );

                expSetText(
                    "exp_destination_portKolom",
                    ketArray[5] || ""
                );

                expSetText(
                    "exp_destination_kolom",
                    ketArray[5] || ""
                );

            } else {

                expSetText("exp_remarks_quantityKolom", "No Data");
                expSetText("exp_remarks_packingKolom", "No Data");
                expSetText("exp_remarks_priceKolom", "No Data");
                expSetText("exp_cargo_readyKolom", "No Data");
                expSetText("exp_destination_portKolom", "No Data");
                expSetText("exp_destination_kolom", "No Data");
            }


            // ==================================================
            // TANDA TANGAN SALES / PENERIMA ORDER
            // ==================================================

            $("#exp_nama_penerimaOrderKolom").val(
                header.NamaSales || ""
            );

            if (sales && sales.FotoTtd) {

                $("#exp_sales_ttdKolom")
                    .attr("src", sales.FotoTtd)
                    .show();
            }


            // ==================================================
            // TANDA TANGAN MANAGER
            // ACC MANAGER + TGL ACC MANAGER
            // ==================================================

            expSetText(
                "exp_manager_namaKolom",
                manager?.NamaUser || ""
            );

            // expSetText(
            //     "exp_tgl_acc_managerKolom",
            //     header.TglAccManager
            //         ? "ACC: " + expFormatDate(header.TglAccManager)
            //         : ""
            // );

            if (manager && manager.FotoTtd) {

                $("#exp_manager_ttdKolom")
                    .attr("src", manager.FotoTtd)
                    .show();
            }


            // ==================================================
            // CONDITION
            // ==================================================

            const jenisBarang = String(
                details[0]?.IDJnsBrg || ""
            ).trim();

            if (["BBE", "WBE", "WBN", "BBN"].includes(jenisBarang)) {
                $("#exp_item_conditionKolom").show();
            } else {
                $("#exp_item_conditionKolom").hide();
            }

           if (options.showModal !== false) {
                $("#modalPrintSPEkspor").modal("show");
            }

            if (typeof onReady === "function") {
                onReady("#modalPrintSPEkspor");
            }

        })
        .catch(error => {

            console.error(
                "PRINT SP EKSPOR DIREKTUR ERROR:",
                error
            );

            $("#modalPrintSPEkspor").modal("hide");

            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: error.message
            });

            if (typeof onError === "function") {
                onError(error);
            }
        });
}

function setCounterRevDirektur(selector, value) {
    const $element = $(selector);

    $element.hide().text("");

    if (
        value === null ||
        value === undefined ||
        String(value).trim() === ""
    ) {
        return;
    }

    const nomorRev = Number(value);

    if (!Number.isInteger(nomorRev) || nomorRev <= 0) {
        return;
    }

    $element
        .text("REV-" + String(nomorRev).padStart(2, "0"))
        .show();
}

window.openModalPrintSP = function (idSuratPesanan, onReady = null, onError = null, options = {}) {
    hapusPanelDokumentasi();
    // RESET COUNTER REVISI SP LOKAL
    $("#counterRevDirekturLokal")
        .hide()
        .text("");

    console.log(
        "PRINT SP DIREKTUR ID:",
        idSuratPesanan
    );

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
    $("#keterangan_kolom").text("");
    $("#nama_salesKolom").text("");
    $("#sales_ttdKolom").hide().attr("src", "");
    $("#manager_ttdKolom").hide();
    $("#manager_ttdKolom").attr("src", "");
    $("#manager_namaKolom").text("________________________");
    $("#table_sp_print_body").html(`
        <tr>
            <td colspan="4"
                style="text-align:center;">
                Loading
            </td>
        </tr>
    `);

    // $("#modalPrintSP").modal("show");

    $.ajax({
        url: "/SuratPesananDirektur/PrintSP",
        type: "GET",
        data: {
            idSuratPesanan:
                idSuratPesanan
        },
        dataType: "json",
        success: function (response) {
            console.log(
                "PRINT SP DIREKTUR RESPONSE:",
                response
            );


            if (!response.success) {
                $("#modalPrintSP").modal("hide");
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text:
                        response.message ||
                        "Data Surat Pesanan tidak ditemukan."
                });

                return;
            }

            const header = response.header;

            if (
                String(header.JenisSP || "").trim().toUpperCase() === "E"
            ) {
                openModalPrintSPEkspor(
                    idSuratPesanan,
                    onReady,
                    onError,
                    options
                );

                return;
            }

            setCounterRevDirektur(
                "#counterRevDirekturLokal",
                header.CounterRev
            );


            // ==================================================
            // LANJUTKAN TEMPLATE LOKAL
            // ==================================================

            const customer = response.customer;
            const details = response.details || [];
            const manager = response.manager;
            const sales = response.sales;


            $("#nomor_spSpan").text(
                "No. " +
                (
                    header.IDSuratPesanan ||
                    ""
                )
            );

            $("#no_poKolom").text(
                header.NO_PO || ""
            );

            $("#tgl_poKolom").text(
                formatTanggalPrint(
                    header.Tgl_PO
                )
            );

            $("#tgl_pesanKolom").text(
                formatTanggalPrint(
                    header.Tgl_Pesan
                )
            );

            $("#nama_customerKolom").text(
                customer?.NamaCust ||
                header.NamaCust ||
                ""
            );

            $("#alamat_kantorKolom").text(
                customer?.Alamat || ""
            );

            $("#alamat_kirimKolom").text(
                customer?.AlamatKirim || ""
            );

            $("#jenis_bayarKolom").text(
                header.NamaPembayaran ||
                ""
            );

            $("#syarat_bayarKolom").text(
                header.SyaratBayar ||
                ""
            );

            $("#keterangan_kolom").text(
                header.Ket ||
                ""
            );

            $("#nama_salesKolom").text(
                header.NamaSales ||
                ""
            );

            if (sales && sales.FotoTtd) {

                $("#sales_ttdKolom")
                    .attr("src", sales.FotoTtd)
                    .show();

            } else {

                $("#sales_ttdKolom")
                    .hide()
                    .attr("src", "");
            }


            // =================================================
            // Tanda Tangan Manager
            // =================================================

            if (manager && manager.NamaUser) {
                $("#manager_namaKolom")
                    .text(manager.NamaUser);
            } else {
                $("#manager_namaKolom")
                    .text("________________________");
            }


            if (manager && manager.FotoTtd) {
                $("#manager_ttdKolom")
                    .attr(
                        "src",
                        manager.FotoTtd
                    )
                    .show();

            } else {
                $("#manager_ttdKolom")
                    .hide()
                    .attr(
                        "src",
                        ""
                    );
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
                details.forEach(
                    function (item, index) {
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>
                                    <b>${item.JnsBarang ?? ""}</b><br>
                                    ${item.NamaType ?? ""}
                                </td>
                                <td>${item.KodeBarang ?? ""}</td>
                                <td>${item.JmlOrder ?? ""}
                                    ${item.Satuan || ""}
                                </td>
                                <td style="text-align:left;">
                                    ${Number(item.HargaSatuan || 0).toLocaleString('en-US', {
                                        minimumFractionDigits: 5,
                                        maximumFractionDigits: 5
                                    })}
                                </td>
                            </tr>
                        `;
                    }
                );
            }


            $("#table_sp_print_body")
                .html(html);

            if (details.length > 0) {
                const tanggal = new Date(details[0].TglRencanaKirim);
                const bulan = String(tanggal.getMonth() + 1).padStart(2, "0");
                const hari = String(tanggal.getDate()).padStart(2, "0");
                const tahun = tanggal.getFullYear();

                $("#rencana_kirimKolom").text(
                    `${bulan}-${hari}-${tahun}`
                );
            }
            // Tampilkan modal jika diperlukan
            if (options.showModal !== false) {
                $("#modalPrintSP").modal("show");
            }

            // Callback setelah seluruh template selesai diisi
            if (typeof onReady === "function") {
                onReady("#modalPrintSP");
            }
        },
        


        error: function (xhr) {

            console.error(
                "PRINT SP DIREKTUR ERROR:",
                xhr.status,
                xhr.responseText
            );

            $("#modalPrintSP").modal("hide");

            const error = new Error(
                "Gagal mengambil data Surat Pesanan."
            );

            Swal.fire({
                icon: "error",
                title: "Error",
                text: error.message
            });

            if (typeof onError === "function") {
                onError(error);
            }
        }
    });
};

function createHiddenInputBatal() {
    $('#selectedBatalContainer').empty();
    $.each(selected, function (index, idSP) {
        $('<input>')
            .attr({
                type: 'hidden',
                name: 'nomorSPs[]',
                value: idSP
            })
            .appendTo('#selectedBatalContainer');
    });
}

function prosesBatal(e) {

    // WAJIB cegah submit bawaan browser
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    getSelectedSP();

    // Tidak ada SP yang dipilih
    if (selected.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Tidak Ada Data',
            text: 'Silakan pilih Surat Pesanan terlebih dahulu.'
        });

        return false;
    }

    // Buat hidden input
    createHiddenInputBatal();

    Swal.fire({
        icon: 'warning',
        title: 'Konfirmasi Pembatalan',
        text:
            'Apakah Anda yakin ingin membatalkan ' +
            selected.length +
            ' Surat Pesanan yang dipilih?',
        showCancelButton: true,
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Tidak',
        reverseButtons: true,
        allowOutsideClick: false
    }).then(function (result) {

        if (result.isConfirmed) {

            // Disable tombol
            if (buttonBatal) {
                buttonBatal.disabled = true;

                buttonBatal.innerHTML =
                    '<span class="spinner-border spinner-border-sm"></span> Memproses...';
            }

            HTMLFormElement.prototype.submit.call(
                formBatalSelected
            );
        }
    });

    return false;
}

function setCounterRevDirektur(selector, value) {
    const $element = $(selector);

    // Reset
    $element.hide().text("");

    // NULL atau kosong tidak menampilkan REV
    if (
        value === null ||
        value === undefined ||
        String(value).trim() === ""
    ) {
        return;
    }

    const nomorRev = parseInt(value, 10);

    if (isNaN(nomorRev) || nomorRev <= 0) {
        return;
    }

    $element
        .text("REV" + String(nomorRev).padStart(2, "0"))
        .show();
}


//#endregion


//#region addEventListener

$(document).ready(function () {

    // =====================================================
    // INIT DATATABLE
    // =====================================================

    initDataTable();


    // =====================================================
    // PILIH SEMUA
    // =====================================================

    if (checkboxAll) {
        checkboxAll.addEventListener(
            'change',
            function () {

                pilihSemua(
                    this.checked
                );
            }
        );
    }


    // =====================================================
    // CHECKBOX INDIVIDUAL
    // =====================================================

    $(document).on(
        'change',
        '.checkbox_sp',
        function () {

            updateCheckboxAll();

        }
    );


    // =====================================================
    // SUBMIT SETUJUI
    // =====================================================

    if (formSubmitSelected) {
        formSubmitSelected.addEventListener(
            'submit',
            function (e) {

                e.preventDefault();

                prosesSetujui();

            }
        );
    }

    // Pilih batal
    if (buttonBatal) {
        buttonBatal.addEventListener(
            'click',
            function (e) {

                prosesBatal(e);

            }
        );
    }

    // =====================================================
    // DETAIL SP
    // =====================================================

    
    $(document).off("click", ".btn-view-dokumentasi").on("click", ".btn-view-dokumentasi", function (e) {
        e.preventDefault();

        const button = $(this);

        const idSuratPesanan = String(
            button.attr("data-id") || ""
        ).trim();

        if (!idSuratPesanan || button.data("loading")) {
            return;
        }

        button.data("loading", true);

        hapusPanelDokumentasi();

        // Ambil dokumentasi
        $.ajax({
            url: "/SuratPesananDirektur/viewDokumentasi/" +
                encodeURIComponent(idSuratPesanan),

            type: "GET",
            dataType: "json",

            success: function (response) {

                const files =
                    response.success &&
                    Array.isArray(response.files)
                        ? response.files
                        : [];

                // Buka preview SP
                window.openModalPrintSP(
                    idSuratPesanan,

                    function (modalSelector) {

                        // Tampilkan dokumentasi jika tersedia
                        if (files.length > 0) {
                            renderDokumentasi(
                                files,
                                modalSelector
                            );
                        }

                        button.data("loading", false);
                    },

                    function (error) {

                        console.error("VIEW SP ERROR:", error);

                        button.data("loading", false);
                    }
                );
            },

            error: function (xhr) {

                // Jika dokumentasi tidak ada,
                // tetap buka preview SP
                if (xhr.status === 404) {

                    window.openModalPrintSP(
                        idSuratPesanan,
                        function () {
                            button.data("loading", false);
                        },
                        function () {
                            button.data("loading", false);
                        }
                    );

                    return;
                }

                console.error(
                    "VIEW DOKUMENTASI DIREKTUR ERROR:",
                    xhr.responseText
                );

                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text: xhr.responseJSON?.message ||
                        "Gagal mengambil dokumentasi."
                });

                button.data("loading", false);
            }
        });
    });


    $(document).on('click', '#btnClosePrintSP, #btnTutupPrintSP',function () {
        $('#modalPrintSP').modal('hide');
    });

    $(document).on('click', '#modalPrintSP', function (e) {
        if (e.target === this) {
            $('#modalPrintSP').modal('hide');
        }
    });

    // =====================================================
    // TUTUP MODAL SP EKSPOR
    // =====================================================

    $(document).on(
        "click",
        "#btnClosePrintSPEkspor, #btnTutupPrintSPEkspor",
        function (e) {
            e.preventDefault();
            e.stopPropagation();

            $("#modalPrintSPEkspor").modal("hide");
        }
    );


    function renderDokumentasi(files, modalSelector) {

        const $modalBody = $(`${modalSelector} .modal-body`);

        // Bersihkan dokumentasi sebelumnya
        $modalBody.find(".view-dokumentasi-panel").remove();

        if (!Array.isArray(files) || files.length === 0) {
            return;
        }

        // Buat panel dokumentasi
        const $panel = $("<div>", {
            class: "view-dokumentasi-panel"
        });

        // Judul
        const $title = $("<div>", {
            class: "view-dokumentasi-title"
        }).text("Dokumentasi Surat Pesanan");

        $panel.append($title);

        // Tampilkan seluruh file
        files.forEach(function (file, index) {

            if (!file || !file.data || !file.mime) {
                return;
            }

            const mime = String(file.mime).toLowerCase();

            const $item = $("<div>", {
                class: "view-dokumentasi-item"
            });

            // PDF
            if (mime === "application/pdf") {

                const $iframe = $("<iframe>", {
                    title: `Dokumentasi ${index + 1}`,
                    loading: "lazy"
                });

                $iframe.attr("src", file.data);

                $item.append($iframe);

            }

            // GAMBAR
            else if (mime.startsWith("image/")) {

                const $image = $("<img>", {
                    alt: `Dokumentasi ${index + 1}`,
                    loading: "lazy"
                });

                $image.attr("src", file.data);

                $item.append($image);

            } else {
                return;
            }

            $panel.append($item);
        });

        // Pastikan ada file yang berhasil ditampilkan
        if ($panel.find(".view-dokumentasi-item").length === 0) {
            return;
        }

        // Tambahkan di bawah template cetak SP
        $modalBody.append($panel);

        // Scroll ke posisi paling atas
        $modalBody.scrollTop(0);
    }

    $(document).off("click", ".btn-download-sp-dokumentasi");

    $(document).on(
        "click",
        ".btn-download-sp-dokumentasi",
        function (e) {

            e.preventDefault();

            const button = $(this);

            const idSuratPesanan = String(
                button.attr("data-id") || ""
            ).trim();

            const downloadUrl = button.attr("data-download-url");

            if (!idSuratPesanan || !downloadUrl) {
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text: "Nomor SP tidak ditemukan."
                });

                return;
            }

            if (button.data("loading")) return;

            button.data("loading", true);
            button.prop("disabled", true);

            // Buka template SP sesuai JenisSP
            window.openModalPrintSP(
                idSuratPesanan,

                async function (modalSelector) {

                    try {

                        // 1. Buat PDF SP
                        const pdfBlob = await buatPdfCetakSP(
                            modalSelector
                        );

                        // 2. Siapkan FormData
                        const formData = new FormData();

                        formData.append(
                            "_token",
                            $('meta[name="csrf-token"]').attr("content")
                        );

                        formData.append(
                            "idSuratPesanan",
                            idSuratPesanan
                        );

                        formData.append(
                            "spPdf",
                            pdfBlob,
                            "SuratPesanan.pdf"
                        );

                        // 3. Kirim ke Controller Direktur
                        const response = await fetch(downloadUrl, {
                            method: "POST",
                            headers: {
                                "Accept": "application/json",
                                "X-Requested-With": "XMLHttpRequest"
                            },
                            body: formData
                        });

                        if (!response.ok) {

                            let message = "Gagal mengunduh SP.";

                            try {
                                const result = await response.json();

                                message =
                                    result.message ||
                                    result.error ||
                                    message;

                            } catch (error) {}

                            throw new Error(message);
                        }

                        // 4. Terima ZIP
                        const blob = await response.blob();

                        const objectUrl = URL.createObjectURL(blob);

                        const safeId = idSuratPesanan.replace(
                            /[^A-Za-z0-9_-]/g,
                            "_"
                        );

                        const link = document.createElement("a");

                        link.href = objectUrl;

                        link.download =
                            `SP_Dokumentasi_${safeId}.zip`;

                        document.body.appendChild(link);

                        link.click();

                        link.remove();

                        setTimeout(() => {
                            URL.revokeObjectURL(objectUrl);
                        }, 1000);

                        Swal.fire({
                            icon: "success",
                            title: "Download Berhasil",
                            text: "SP dan dokumentasi berhasil diunduh."
                        });

                    } catch (error) {

                        console.error(
                            "DOWNLOAD SP DIREKTUR ERROR:",
                            error
                        );

                        Swal.fire({
                            icon: "error",
                            title: "Download Gagal",
                            text: error.message
                        });

                    } finally {

                        button.prop("disabled", false);
                        button.data("loading", false);

                    }
                },

                function (error) {

                    console.error(
                        "GAGAL MEMBUKA SP DIREKTUR:",
                        error
                    );

                    button.prop("disabled", false);
                    button.data("loading", false);
                },

                {
                    showModal: false
                }
            );
        }
    );



    $("#modalPrintSP, #modalPrintSPEkspor").off("hidden.bs.modal.viewDokumentasi").on("hidden.bs.modal.viewDokumentasi", function () {
        // Hapus dokumentasi ketika modal ditutup
        $(this)
            .find(".view-dokumentasi-panel")
            .remove();

    });


});

//#endregion
