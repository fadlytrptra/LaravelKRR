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

function expParseUraianEkspor(value) {

        const parts = String(value ?? "")
            .replace(/\r\n?/g, "\n")
            .split(/\s*\|\s*/)
            .map(item => item.trim());

        // Deteksi tanggal dalam berbagai format.
        const bulan =
            "januari|februari|maret|april|mei|juni|juli|agustus|september|oktober|november|desember|january|february|march|may|june|july|august|september|october|november|december";

        const dateRegex = new RegExp(
            `^(?:\\d{1,2}\\s+(?:${bulan})\\s+\\d{4}|\\d{4}-\\d{1,2}-\\d{1,2}|\\d{1,2}[/-]\\d{1,2}[/-]\\d{2,4})$`,
            "i"
        );

        // Cargo Ready dicari berdasarkan format tanggal,
        // bukan berdasarkan posisi indeks.
        const cargoReady = parts.find(item =>
            dateRegex.test(item)
        ) || "";

        // Keluarkan tanggal dari Size / Code.
        const sizeCode = [
            parts[3],
            parts[2]
        ]
            .filter(item => item && item !== cargoReady)
            .join("\n\n");

        return {
            general: parts[1] || "",
            sizeCode: sizeCode,
            cargoReady: cargoReady,
            qtyNote: parts[6] || ""
        };
    }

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

    if (
        options.counterRev !== undefined &&
        options.counterRev !== null &&
        options.counterRev !== ""
    ) {
        params.set("counterRev", String(options.counterRev));
    }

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

                let cargoReadyValue = "";
                details.forEach((item, index) => {

                    const qty = Number(item.JmlOrder) || 0;

                    grandTotalBarang += qty;

                    satuanJmlOrder = item.Satuan === "LBR"
                        ? "PCS"
                        : (item.Satuan || "");

                    const uraian = String(item.UraianPesanan || "");

                    const parsed = window.expParseUraianEkspor(
                        item.UraianPesanan
                    );

                    if (uraian.includes("|")) {

                        // Ambil Cargo Ready berdasarkan tanggal.
                        if (parsed.cargoReady) {
                            cargoReadyValue = parsed.cargoReady;
                        }

                        const ketQty = parsed.qtyNote
                            ? "(" + expEscape(parsed.qtyNote) + ")"
                            : "";

                        html += `
                            <tr>

                                <td>
                                    ${index + 1}
                                </td>

                                <td>
                                    ${expFormatText(parsed.general)}
                                </td>

                                <td>
                                    ${expFormatText(parsed.sizeCode)}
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
                                    ${Number(item.HargaSatuan || 0).toLocaleString("en-US", {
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

                                <td style="text-align:center;">
                                    ${expFormatHargaSatuan(item.HargaSatuan)}
                                </td>
                            </tr>
                        `;
                    }

                });
                expSetText(
                    "exp_cargo_readyKolom",
                    cargoReadyValue
                );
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
                onReady("#modalPrintSPEkspor", data);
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
        .text("REV-" + String(nomorRev).padStart(2, "0"))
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

    // ======================================================
// HYPERLINK NOMOR SP EKSPOR
// ======================================================

$(document)
    .off("click", ".btn-view-dokumentasi")
    .on("click", ".btn-view-dokumentasi", function (e) {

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

        bersihkanHighlightRevisiDirekturEkspor();

        // ==================================================
        // AMBIL RIWAYAT REVISI
        // ==================================================

        $.ajax({

            url: "/SuratPesananDirektur/Revisi",

            type: "GET",

            data: {
                no_sp: idSuratPesanan
            },

            dataType: "json"

        }).done(function (response) {

            if (!response.success) {

                throw new Error(
                    response.message ||
                    "Riwayat revisi SP tidak ditemukan."
                );
            }

            const revisions = Array.isArray(response.revisions)
                ? response.revisions
                : [];

            if (revisions.length === 0) {

                throw new Error(
                    "Riwayat revisi SP tidak ditemukan."
                );
            }

            // ==================================================
            // VERSI TERBARU
            // ==================================================

            const latestCounterRev = Number(
                response.latestCounterRev
            );

            // Default selalu revisi terbaru ketika hyperlink dibuka.
            const selectedRev = latestCounterRev;

            // ==================================================
            // ISI DROPDOWN
            // ==================================================

            isiDropdownRevisiDirekturEkspor(
                revisions,
                selectedRev,
                idSuratPesanan
            );

            // ==================================================
            // BUKA MODAL SP EKSPOR
            // ==================================================

            openModalPrintSPEkspor(

                idSuratPesanan,

                function (modalSelector, currentData) {

                    // Highlight perbedaan revisi.
                    terapkanHighlightRevisiDirekturEkspor(
                        idSuratPesanan,
                        currentData,
                        selectedRev
                    );

                    // Dokumentasi mengikuti CounterRev terpilih.
                    muatDokumentasiVersiDirekturEkspor(
                        idSuratPesanan,
                        selectedRev,
                        modalSelector
                    ).always(function () {

                        button.data("loading", false);

                    });

                },

                function (error) {

                    console.error(
                        "GAGAL MEMBUKA SP EKSPOR DIREKTUR:",
                        error
                    );

                    button.data("loading", false);

                },

                {
                    counterRev: selectedRev,
                    showModal: true
                }

            );

        }).fail(function (xhr) {

            console.error(
                "GAGAL MENGAMBIL RIWAYAT REVISI DIREKTUR:",
                xhr.responseText
            );

            Swal.fire({
                icon: "error",
                title: "Gagal Mengambil Revisi",
                text: xhr.responseJSON?.message ||
                    "Riwayat revisi SP tidak dapat dimuat."
            });

            button.data("loading", false);

        });

    });


// ======================================================
// GANTI VERSI MELALUI DROPDOWN
// ======================================================

$(document)
    .off("change", "#selectCounterRevDirekturEkspor")
    .on("change", "#selectCounterRevDirekturEkspor", function () {

        const $select = $(this);

        const idSuratPesanan = String(
            $select.attr("data-id-sp") || ""
        ).trim();

        const counterRev = Number($select.val());

        if (!idSuratPesanan || !Number.isInteger(counterRev)) {
            return;
        }

        if ($select.data("loading")) {
            return;
        }

        $select.data("loading", true);
        $select.prop("disabled", true);

        // Bersihkan highlight dan dokumentasi versi sebelumnya.
        hapusPanelDokumentasi();
        bersihkanHighlightRevisiDirekturEkspor();

        openModalPrintSPEkspor(

            idSuratPesanan,

            function (modalSelector, currentData) {

                // Bandingkan dengan revisi sebelumnya.
                terapkanHighlightRevisiDirekturEkspor(
                    idSuratPesanan,
                    currentData,
                    counterRev
                );

                // Muat dokumentasi versi yang dipilih.
                muatDokumentasiVersiDirekturEkspor(
                    idSuratPesanan,
                    counterRev,
                    modalSelector
                ).always(function () {

                    $select.data("loading", false);
                    $select.prop("disabled", false);

                });

            },

            function (error) {

                console.error(
                    "GAGAL MEMUAT VERSI SP EKSPOR:",
                    error
                );

                $select.data("loading", false);
                $select.prop("disabled", false);

            },

            {
                counterRev: counterRev,
                showModal: true
            }

        );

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


    function renderDokumentasi(
        filesSales,
        filesProduksi,
        modalSelector
    ) {

        const $modalBody = $(`${modalSelector} .modal-body`);

        // Bersihkan dokumentasi sebelumnya
        $modalBody.find(".view-dokumentasi-panel").remove();

        filesSales = Array.isArray(filesSales)
            ? filesSales
            : [];

        filesProduksi = Array.isArray(filesProduksi)
            ? filesProduksi
            : [];

        if (
            filesSales.length === 0 &&
            filesProduksi.length === 0
        ) {
            return;
        }

        // Panel utama
        const $panel = $("<div>", {
            class: "view-dokumentasi-panel"
        });

        const $title = $("<div>", {
            class: "view-dokumentasi-title"
        }).text("Dokumentasi Surat Pesanan");

        $panel.append($title);

        // ==========================================
        // FUNGSI RENDER PER KELOMPOK
        // ==========================================

        function renderKelompokDokumentasi(judul, files) {

            const $group = $("<div>");

            $group.css({
                marginTop: "20px",
                padding: "15px",
                background: "#ffffff",
                border: "1px solid #dddddd",
                borderRadius: "5px"
            });

            const $heading = $("<h5>", {
                text: judul
            });

            $heading.css({
                fontWeight: "bold",
                marginBottom: "15px"
            });

            $group.append($heading);

            if (files.length === 0) {

                $group.append(
                    $("<div>", {
                        text: "Tidak ada " + judul + "."
                    }).css({
                        textAlign: "center",
                        padding: "20px",
                        color: "#777"
                    })
                );

                $panel.append($group);

                return;
            }

            files.forEach(function (file, index) {

                if (!file || !file.data || !file.mime) {
                    return;
                }

                const mime = String(file.mime).toLowerCase();

                const $item = $("<div>", {
                    class: "view-dokumentasi-item"
                });

                $item.css({
                    width: "100%",
                    marginTop: "15px"
                });

                // ==================================
                // PDF
                // ==================================

                if (mime === "application/pdf") {

                    const $iframe = $("<iframe>", {
                        title: file.nama || judul + " " + (index + 1),
                        loading: "lazy"
                    });

                    $iframe.attr("src", file.data);

                    $iframe.css({
                        width: "100%",
                        height: "650px",
                        border: "1px solid #ddd",
                        display: "block"
                    });

                    $item.append($iframe);

                }

                // ==================================
                // GAMBAR
                // ==================================

                else if (mime.startsWith("image/")) {

                    const $image = $("<img>", {
                        alt: file.nama || judul + " " + (index + 1),
                        loading: "lazy"
                    });

                    $image.attr("src", file.data);

                    $image.css({
                        display: "block",
                        maxWidth: "100%",
                        maxHeight: "650px",
                        width: "auto",
                        height: "auto",
                        objectFit: "contain"
                    });

                    $item.append($image);

                } else {
                    return;
                }

                $group.append($item);
            });

            $panel.append($group);
        }

        // ==========================================
        // DOKUMENTASI SALES
        // ==========================================

        renderKelompokDokumentasi(
            "Dokumentasi Sales",
            filesSales
        );

        // ==========================================
        // DOKUMENTASI PRODUKSI
        // ==========================================

        renderKelompokDokumentasi(
            "Dokumentasi Produksi",
            filesProduksi
        );

        $modalBody.append($panel);

        $modalBody.scrollTop(0);
    }

    // ======================================================
    // REVISI SP EKSPOR DIREKTUR
    // ======================================================

    function escapeHtmlRevisiDirektur(value) {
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


    // ======================================================
    // DROPDOWN REVISI
    // ======================================================

    function isiDropdownRevisiDirekturEkspor(
        revisions,
        selectedRev,
        idSuratPesanan
    ) {
        const $select = $("#selectCounterRevDirekturEkspor");

        if (!$select.length) {
            console.error("Dropdown #selectCounterRevDirekturEkspor tidak ditemukan.");
            return;
        }

        $select.empty();

        revisions.forEach(function (item) {

            const rev = Number(item.CounterRev);

            const label = rev === 0
                ? "Awal"
                : "REV-" + String(rev).padStart(2, "0");

            $select.append(
                $("<option>", {
                    value: String(rev),
                    text: label
                })
            );
        });

        $select
            .val(String(selectedRev))
            .attr("data-id-sp", idSuratPesanan)
            .prop("disabled", false);
    }


    // ======================================================
    // NORMALISASI NILAI PERBANDINGAN
    // ======================================================

    function normalisasiNilaiRevisiDirektur(value, field) {

        if (value === null || value === undefined) {
            return "";
        }

        const numericFields = [
            "JmlOrder",
            "HargaSatuan"
        ];

        if (numericFields.includes(field)) {

            const number = Number(
                String(value).replace(/,/g, "").trim()
            );

            if (Number.isFinite(number)) {
                return String(number);
            }
        }

        const text = String(value)
            .replace(/\s+/g, " ")
            .trim();

        if (field === "Tgl_Pesan") {
            const match = text.match(/^(\d{4}-\d{2}-\d{2})/);

            if (match) {
                return match[1];
            }
        }

        return text.toLowerCase();
    }


    function nilaiBerubahRevisiDirektur(
        currentValue,
        previousValue,
        field
    ) {
        return normalisasiNilaiRevisiDirektur(
            currentValue,
            field
        ) !== normalisasiNilaiRevisiDirektur(
            previousValue,
            field
        );
    }


    // ======================================================
    // PERBANDINGAN DETAIL
    // ======================================================

    function buatPerbandinganDetailDirekturEkspor(
        currentRows,
        previousRows,
        keyFields,
        compareFields
    ) {

        const previousMap = new Map();

        function buatKey(item, index) {

            const parts = keyFields.map(function (field) {
                return String(item[field] ?? "")
                    .trim()
                    .toUpperCase();
            });

            const semuaKosong = parts.every(function (value) {
                return value === "";
            });

            return semuaKosong
                ? "__ROW_" + index
                : parts.join("||");
        }

        // Kelompokkan detail revisi sebelumnya.
        previousRows.forEach(function (item, index) {

            const key = buatKey(item, index);

            if (!previousMap.has(key)) {
                previousMap.set(key, []);
            }

            previousMap.get(key).push(item);
        });

        // Bandingkan detail revisi sekarang.
        const currentDiff = currentRows.map(function (item, index) {

            const key = buatKey(item, index);
            const group = previousMap.get(key);

            const previousItem = group && group.length
                ? group.shift()
                : null;

            if (!previousItem) {
                return {
                    item: item,
                    status: "added",
                    changedFields: []
                };
            }

            const changedFields = compareFields.filter(function (field) {

                return nilaiBerubahRevisiDirektur(
                    item[field],
                    previousItem[field],
                    field
                );
            });

            return {
                item: item,
                previousItem: previousItem,
                status: changedFields.length > 0
                    ? "changed"
                    : "same",
                changedFields: changedFields
            };
        });

        // Detail yang tersisa pada revisi sebelumnya berarti dihapus.
        const removedRows = [];

        previousMap.forEach(function (items) {

            items.forEach(function (item) {
                removedRows.push(item);
            });
        });

        return {
            current: currentDiff,
            removed: removedRows
        };
    }


    // ======================================================
    // STYLE HIGHLIGHT
    // ======================================================

    function pasangStyleRevisiDirekturEkspor() {

        if (document.getElementById("revisiDirekturEksporStyle")) {
            return;
        }

        $("head").append(`
            <style id="revisiDirekturEksporStyle">

                #modalPrintSPEkspor .sp-diff-changed {
                    background-color: #ffee00 !important;
                    box-shadow: inset 0 0 0 1px #ffffff !important;
                }

                #table_sp_ekspor_body tr.sp-diff-added td {
                    background-color: #d4edda !important;
                    box-shadow: inset 0 0 0 1px #28a745 !important;
                }

                #table_sp_ekspor_body tr.sp-diff-removed td {
                    background-color: #f8d7da !important;
                    color: #721c24 !important;
                    text-decoration: line-through;
                }

            </style>
        `);
    }


    // ======================================================
    // BERSIHKAN HIGHLIGHT
    // ======================================================

    function bersihkanHighlightRevisiDirekturEkspor() {

        $("#modalPrintSPEkspor")
            .find(".sp-diff-changed, .sp-diff-added, .sp-diff-removed")
            .removeClass(
                "sp-diff-changed sp-diff-added sp-diff-removed"
            )
            .removeAttr("title");

        $("#table_sp_ekspor_body")
            .children("tr.sp-diff-removed")
            .remove();
    }


    // ======================================================
    // HIGHLIGHT HEADER
    // ======================================================

    function tandaiHeaderRevisiDirekturEkspor(
        selector,
        currentValue,
        previousValue,
        field
    ) {

        const $element = $(selector);

        $element
            .removeClass("sp-diff-changed")
            .removeAttr("title");

        if (
            nilaiBerubahRevisiDirektur(
                currentValue,
                previousValue,
                field
            )
        ) {

            $element
                .addClass("sp-diff-changed")
                .attr(
                    "title",
                    "Nilai berubah dibandingkan revisi sebelumnya."
                );
        }
    }


    // ======================================================
    // HIGHLIGHT DETAIL YANG DIHAPUS
    // ======================================================

    function buatRowDetailDihapusEkspor(item) {

        const uraian = String(item.UraianPesanan || "")
            .replace(/\r\n/g, "\n")
            .split(" | ");

        const satuan = item.Satuan === "LBR"
            ? "PCS"
            : (item.Satuan || "");

        return `
            <tr class="sp-diff-removed"
                title="Detail ini terdapat pada revisi sebelumnya tetapi sudah dihapus.">

                <td>
                    ${escapeHtmlRevisiDirektur(uraian[5] || "-")}
                </td>

                <td>
                    ${escapeHtmlRevisiDirektur(uraian[1] || "-")}
                </td>

                <td>
                    ${escapeHtmlRevisiDirektur(uraian[3] || "-")}
                    <br><br>
                    ${escapeHtmlRevisiDirektur(uraian[2] || "-")}
                </td>

                <td style="text-align:center;">
                    ${expFormatInteger(item.JmlOrder)}
                    ${escapeHtmlRevisiDirektur(satuan)}
                </td>

                <td style="text-align:center;">
                    ${escapeHtmlRevisiDirektur(item.KodeBarang || "")}
                </td>

                <td style="text-align:center;">
                    ${Number(item.HargaSatuan || 0).toLocaleString("en-US", {
                        minimumFractionDigits: 5,
                        maximumFractionDigits: 5
                    })}
                </td>

            </tr>
        `;
    }


    // ======================================================
    // TERAPKAN PERBANDINGAN REVISI EKSPOR
    // ======================================================

    function terapkanHighlightRevisiDirekturEkspor(
        idSuratPesanan,
        currentData,
        counterRev
    ) {

        const rev = Number(counterRev || 0);

        bersihkanHighlightRevisiDirekturEkspor();

        if (rev <= 0) {
            return;
        }

        pasangStyleRevisiDirekturEkspor();

        // Ambil tepat satu revisi sebelumnya.
        $.ajax({

            url: "/SuratPesananDirektur/PrintSPEkspor",

            type: "GET",

            data: {
                idSuratPesanan: idSuratPesanan,
                counterRev: rev - 1
            },

            dataType: "json"

        }).done(function (previousData) {

            if (
                !previousData ||
                !previousData.success ||
                !previousData.header
            ) {

                console.warn(
                    "Data revisi Ekspor sebelumnya tidak ditemukan."
                );

                return;
            }

            const currentHeader = currentData.header;
            const previousHeader = previousData.header;

            const currentDetails = currentData.details || [];
            const previousDetails = previousData.details || [];

            // ==================================================
            // PERBANDINGAN HEADER
            // ==================================================

            const headerFields = [

                ["#exp_no_piKolom", "NO_PI"],

                ["#exp_no_poKolom", "NO_PO"],

                ["#exp_tgl_pesanKolom", "Tgl_Pesan"],

                ["#exp_nama_customerKolom", "NamaCust"],

                ["#exp_alamat_kantorKolom", "Alamat"],

                ["#exp_nama_penerimaOrderKolom", "NamaSales"]

            ];

            headerFields.forEach(function (field) {

                tandaiHeaderRevisiDirekturEkspor(
                    field[0],
                    currentHeader[field[1]],
                    previousHeader[field[1]],
                    field[1]
                );
            });


            // ==================================================
            // PERBANDINGAN REMARKS
            // ==================================================

            function pecahRemarks(value) {

                return String(value || "")
                    .replace(/\r\n/g, "\n")
                    .split(" | ");
            }

            const currentKet = pecahRemarks(currentHeader.Ket);
            const previousKet = pecahRemarks(previousHeader.Ket);

            const remarksFields = [

                ["#exp_remarks_quantityKolom", 2],

                ["#exp_remarks_packingKolom", 3],

                ["#exp_remarks_priceKolom", 4],

                ["#exp_destination_portKolom", 5],

                ["#exp_destination_kolom", 5]

            ];

            remarksFields.forEach(function (field) {

                tandaiHeaderRevisiDirekturEkspor(
                    field[0],
                    currentKet[field[1]] || "",
                    previousKet[field[1]] || "",
                    "Ket"
                );
            });


            // ==================================================
            // PERBANDINGAN CARGO READY
            // ==================================================

            function ambilCargoReady(details) {

                const item = details.length
                    ? details[details.length - 1]
                    : null;

                const uraian = String(item?.UraianPesanan || "")
                    .replace(/\r\n/g, "\n")
                    .split(" | ");

                return window.expParseUraianEkspor(
                    item?.UraianPesanan
                ).cargoReady;
            }

            tandaiHeaderRevisiDirekturEkspor(
                "#exp_cargo_readyKolom",
                ambilCargoReady(currentDetails),
                ambilCargoReady(previousDetails),
                "UraianPesanan"
            );


            const currentForCompare = currentDetails.map(item => {

                const parsed = window.expParseUraianEkspor(
                    item.UraianPesanan
                );

                return {
                    ...item,
                    __GeneralSpec: parsed.general,
                    __SizeCode: parsed.sizeCode
                };
            });

            const previousForCompare = previousDetails.map(item => {

                const parsed = window.expParseUraianEkspor(
                    item.UraianPesanan
                );

                return {
                    ...item,
                    __GeneralSpec: parsed.general,
                    __SizeCode: parsed.sizeCode
                };
            });

            const comparison = buatPerbandinganDetailDirekturEkspor(

                currentForCompare,

                previousForCompare,

                ["KodeBarang", "IDJnsBrg"],

                [
                    "__GeneralSpec",
                    "__SizeCode",
                    "JmlOrder",
                    "Satuan",
                    "HargaSatuan",
                    "KodeBarang",
                    "IDJnsBrg"
                ]

            );

            const $tbody = $("#table_sp_ekspor_body");

            // Ambil hanya baris detail, tidak termasuk Grand Total.
            const $rows = $tbody
                .children("tr")
                .not(".sp-diff-removed")
                .slice(0, currentDetails.length);


            comparison.current.forEach(function (diff, index) {

                const $row = $rows.eq(index);

                if (!$row.length) {
                    return;
                }

                // Detail baru.
                if (diff.status === "added") {

                    $row
                        .addClass("sp-diff-added")
                        .attr(
                            "title",
                            "Detail ini ditambahkan pada revisi ini."
                        );

                    return;
                }

                if (diff.status !== "changed") {
                    return;
                }

                const changed = diff.changedFields;

                // General Specification.
                if (
                    changed.includes("__GeneralSpec") ||
                    changed.includes("IDJnsBrg")
                ) {

                    $row.children("td").eq(1)
                        .addClass("sp-diff-changed");
                }

                // Size / Code.
                if (changed.includes("__SizeCode")) {

                    $row.children("td").eq(2)
                        .addClass("sp-diff-changed");
                }

                // Quantity dan satuan.
                if (
                    changed.includes("JmlOrder") ||
                    changed.includes("Satuan")
                ) {

                    $row.children("td").eq(3)
                        .addClass("sp-diff-changed");
                }

                // Kode barang.
                if (changed.includes("KodeBarang")) {

                    $row.children("td").eq(4)
                        .addClass("sp-diff-changed");
                }

                // Harga satuan.
                if (changed.includes("HargaSatuan")) {

                    $row.children("td").eq(5)
                        .addClass("sp-diff-changed");
                }

            });


            // ==================================================
            // TAMPILKAN DETAIL YANG DIHAPUS
            // ==================================================

            if (comparison.removed.length > 0) {

                let removedHtml = "";

                comparison.removed.forEach(function (item) {

                    removedHtml += buatRowDetailDihapusEkspor(item);

                });

                // Baris yang dihapus diletakkan sebelum Grand Total.
                const $grandTotal = $tbody.children("tr").filter(function () {

                    return $(this).text()
                        .toLowerCase()
                        .includes("grand total");

                }).first();

                if ($grandTotal.length) {
                    $grandTotal.before(removedHtml);
                } else {
                    $tbody.append(removedHtml);
                }
            }

        }).fail(function (xhr) {

            console.error(
                "GAGAL MEMBANDINGKAN REVISI EKSPOR DIREKTUR:",
                xhr.responseText
            );

        });
    }


    // ======================================================
    // MUAT DOKUMENTASI BERDASARKAN COUNTER REV
    // ======================================================

    function muatDokumentasiVersiDirekturEkspor(
        idSuratPesanan,
        counterRev,
        modalSelector
    ) {

        return $.ajax({

            url: "/SuratPesananDirektur/viewDokumentasi/" +
                encodeURIComponent(idSuratPesanan),

            type: "GET",

            data: {
                counterRev: counterRev
            },

            dataType: "json"

        }).done(function (response) {

            if (!response.success) {

                console.error(
                    "DOKUMENTASI REVISI GAGAL:",
                    response.message
                );

                renderDokumentasi([], [], modalSelector);

                return;
            }

            const filesSales = Array.isArray(response.filesSales)
                ? response.filesSales
                : [];

            const filesProduksi = Array.isArray(response.filesProduksi)
                ? response.filesProduksi
                : [];

            renderDokumentasi(
                filesSales,
                filesProduksi,
                modalSelector
            );

        }).fail(function (xhr) {

            console.error(
                "DOKUMENTASI REVISI DIREKTUR ERROR:",
                xhr.responseText
            );

        });
    }

    // ======================================================
    // BUAT PDF SURAT PESANAN LOKAL DAN EKSPOR
    // ======================================================

    async function buatPdfCetakSP(modalSelector) {

        if (typeof html2canvas !== "function") {
            throw new Error("Library html2canvas belum dimuat.");
        }

        if (!window.jspdf?.jsPDF) {
            throw new Error("Library jsPDF belum dimuat.");
        }

        const isExport = modalSelector === "#modalPrintSPEkspor";

        const modalId = modalSelector.replace("#", "");

        const previewId = isExport
            ? "contoh_printDivEkspor"
            : "contoh_printDiv";

        const originalPreview = document.querySelector(
            `${modalSelector} #${previewId}`
        );

        if (!originalPreview) {
            throw new Error("Template Surat Pesanan tidak ditemukan.");
        }

        // ==========================================
        // UKURAN TEMPLATE
        // ==========================================

        const mainContainer = originalPreview.querySelector(
            isExport
                ? ".exp-cetak-sppdf-container"
                : ".cetak-sppdf-container"
        );

        if (!mainContainer) {
            throw new Error("Container cetak SP tidak ditemukan.");
        }

        const styleWidth = parseFloat(
            getComputedStyle(mainContainer).width
        );

        const documentWidth = Math.max(
            styleWidth || 0,
            isExport ? 900 : 1000
        );

        if (document.fonts?.ready) {
            await document.fonts.ready;
        }

        // ==========================================
        // BUAT STAGING
        // ==========================================

        const staging = document.createElement("div");

        staging.id = "sp-pdf-staging";

        staging.style.cssText = `
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: ${documentWidth}px !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
            opacity: 0 !important;
            pointer-events: none !important;
            z-index: -9999 !important;
            background: white !important;
        `;

        const scope = document.createElement("div");

        scope.id = modalId;

        scope.style.cssText = `
            position: relative !important;
            width: ${documentWidth}px !important;
            min-width: ${documentWidth}px !important;
            max-width: ${documentWidth}px !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
            background: white !important;
        `;

        const clone = originalPreview.cloneNode(true);

        clone.style.removeProperty("transform");
        clone.style.removeProperty("transform-origin");
        clone.style.removeProperty("margin-bottom");

        clone.style.setProperty("display", "block", "important");
        clone.style.setProperty("width", `${documentWidth}px`, "important");
        clone.style.setProperty("min-width", `${documentWidth}px`, "important");
        clone.style.setProperty("max-width", `${documentWidth}px`, "important");
        clone.style.setProperty("height", "auto", "important");
        clone.style.setProperty("margin", "0", "important");
        clone.style.setProperty("padding", "0", "important");
        clone.style.setProperty("overflow", "visible", "important");

        // ==========================================
        // SALIN NILAI INPUT
        // ==========================================

        const sourceInputs = originalPreview.querySelectorAll(
            "input, textarea, select"
        );

        const targetInputs = clone.querySelectorAll(
            "input, textarea, select"
        );

        sourceInputs.forEach((source, index) => {

            const target = targetInputs[index];

            if (!target) return;

            if (
                source.type === "checkbox" ||
                source.type === "radio"
            ) {
                target.checked = source.checked;

            } else if (source.tagName === "SELECT") {

                target.value = source.value;

            } else {

                target.value = source.value;
                target.setAttribute("value", source.value);

                if (source.tagName === "TEXTAREA") {
                    target.textContent = source.value;
                }
            }
        });

        // ==========================================
        // SALIN GAMBAR TANDA TANGAN
        // ==========================================

        const sourceImages = originalPreview.querySelectorAll("img");
        const targetImages = clone.querySelectorAll("img");

        sourceImages.forEach((source, index) => {

            if (targetImages[index] && source.src) {
                targetImages[index].src = source.src;
            }
        });

        scope.appendChild(clone);
        staging.appendChild(scope);
        document.body.appendChild(staging);

        try {

            // Tunggu seluruh gambar selesai dimuat
            await Promise.all(
                Array.from(clone.querySelectorAll("img")).map(img => {

                    if (img.decode) {
                        return img.decode().catch(() => {});
                    }

                    return Promise.resolve();
                })
            );

            await new Promise(resolve => {
                requestAnimationFrame(() => {
                    requestAnimationFrame(resolve);
                });
            });

            // ==========================================
            // UKUR DIMENSI TEMPLATE
            // ==========================================

            const captureWidth = Math.ceil(
                Math.max(
                    documentWidth,
                    clone.scrollWidth,
                    clone.offsetWidth,
                    mainContainer.scrollWidth
                )
            );

            const captureHeight = Math.ceil(
                Math.max(
                    clone.scrollHeight,
                    clone.offsetHeight
                )
            );

            if (!captureWidth || !captureHeight) {
                throw new Error("Ukuran template tidak valid.");
            }

            // ==========================================
            // RENDER HTML2CANVAS
            // ==========================================

            const canvas = await html2canvas(clone, {

                scale: 2,

                width: captureWidth,
                height: captureHeight,

                x: 0,
                y: 0,

                windowWidth: Math.max(
                    1400,
                    captureWidth + 100
                ),

                windowHeight: Math.max(
                    captureHeight + 100,
                    window.innerHeight
                ),

                scrollX: 0,
                scrollY: 0,

                useCORS: true,
                allowTaint: false,

                backgroundColor: "#ffffff",
                logging: true,

                onclone: function (clonedDocument) {

                    const clonedStaging =
                        clonedDocument.getElementById(
                            "sp-pdf-staging"
                        );

                    if (clonedStaging) {

                        clonedStaging.style.setProperty(
                            "opacity",
                            "1",
                            "important"
                        );

                        clonedStaging.style.setProperty(
                            "visibility",
                            "visible",
                            "important"
                        );

                        clonedStaging.style.setProperty(
                            "left",
                            "0px",
                            "important"
                        );

                        clonedStaging.style.setProperty(
                            "top",
                            "0px",
                            "important"
                        );

                        clonedStaging.style.setProperty(
                            "z-index",
                            "999999",
                            "important"
                        );
                    }

                    const clonedPreview =
                        clonedDocument.querySelector(
                            `#sp-pdf-staging #${previewId}`
                        );

                    if (clonedPreview) {

                        clonedPreview.style.setProperty(
                            "transform",
                            "none",
                            "important"
                        );

                        clonedPreview.style.setProperty(
                            "width",
                            `${documentWidth}px`,
                            "important"
                        );
                    }
                }
            });

            if (!canvas || !canvas.width || !canvas.height) {
                throw new Error(
                    "Canvas Surat Pesanan gagal dibuat."
                );
            }

            // ==========================================
            // BUAT PDF A4
            // ==========================================

            const { jsPDF } = window.jspdf;

            const pdf = new jsPDF({
                orientation: "portrait",
                unit: "mm",
                format: "a4",
                compress: true
            });

            const pageWidth = 210;
            const pageHeight = 297;
            const margin = 8;

            const availableWidth = pageWidth - (margin * 2);
            const availableHeight = pageHeight - (margin * 2);

            const ratio = Math.min(
                availableWidth / canvas.width,
                availableHeight / canvas.height
            );

            const pdfWidth = canvas.width * ratio;
            const pdfHeight = canvas.height * ratio;

            const x = (pageWidth - pdfWidth) / 2;
            const y = margin;

            const imageData = canvas.toDataURL(
                "image/jpeg",
                0.98
            );

            pdf.addImage(
                imageData,
                "JPEG",
                x,
                y,
                pdfWidth,
                pdfHeight,
                undefined,
                "FAST"
            );

            console.log("PDF SURAT PESANAN BERHASIL DIBUAT:", {
                jenis: isExport ? "Ekspor" : "Lokal",
                width: pdfWidth,
                height: pdfHeight
            });

            return pdf.output("blob");

        } finally {

            // Hapus staging setelah PDF selesai
            staging.remove();
        }
    }

    $(document).off("click", ".btn-download-sp-dokumentasi");

    $(document).on("click", ".btn-download-sp-dokumentasi", function (e) {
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
