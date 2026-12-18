let button_submitAll = document.getElementById("button_submitAll");
let form_submitAll = document.getElementById("form_submitAll");
let button_submitSelected = document.getElementById("button_submitSelected");
let form_submitSelected = document.getElementById("form_submitSelected");
let checkbox_all = document.getElementById("checkbox_all");
let btn_edit = document.getElementById("btn_edit");
let btn_hapus = document.getElementById("btn_hapus");
// let tgl_pesan = document.getElementById("tgl_pesan");
let array_nomorSP = [];
// let table_SP = $('#table_SP').DataTable();
// let table_SP = $("#table_SP").DataTable({
//     destroy: true,
//     // columnDefs: [{ targets: [5, 6, 7], visible: false }],
// });

// tgl_pesan.valueAsDate = new Date();

$(document).ready(function () {
    // Hapus DataTables yang sudah ada sebelumnya jika ada
    if ($.fn.DataTable.isDataTable("#table_SP")) {
        $("#table_SP").DataTable().destroy(); // Menghancurkan instance DataTable yang ada
    }

    // Inisialisasi DataTable baru
    $("#table_SP").DataTable({
        paging: true,
        scrollY: "500px", // Tentukan tinggi scroll vertikal
        scrollCollapse: true, // Collapse scroll saat data kurang dari tinggi yang ditentukan
        searching: true,
        info: true,
        ordering: false, // Optional: nonaktifkan pengurutan
        pageLength: 10,
        lengthMenu: [
            [10, 20, 50, 100],
            [10, 20, 50, 100]
        ],
    });

    btn_hapus.addEventListener("click", function (event) {
        event.preventDefault();

        // Ambil checkbox yang dipilih
        const checkboxes = document.querySelectorAll(
            '#table_SP tbody input[name="selected[]"]:checked'
        );

        if (checkboxes.length !== 1) {
            Swal.fire({
                icon: "warning",
                title: "Warning!",
                text: "Pilih 1 Surat Pesanan.",
                showConfirmButton: true,
            });
            return;
        }

        // Ambil Nomor SP langsung dari value checkbox
        const no_spValue = String(checkboxes[0].value || "").trim();

        if (!no_spValue) {
            Swal.fire({
                icon: "error",
                title: "Error!",
                text: "Nomor Surat Pesanan tidak ditemukan.",
            });
            return;
        }

        Swal.fire({
            title: "Apakah anda yakin membatalkan?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya",
            cancelButtonText: "Tidak",
        }).then((result) => {

            if (result.isConfirmed) {
                $.ajax({
                    url: "/SuratPesananManager",
                    type: "DELETE",
                    data: {
                        _token: csrfToken,
                        no_spValue: no_spValue,
                    },

                    success: function (response) {
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: response.message,
                            showConfirmButton: true,
                        }).then(() => {
                            location.reload();
                        });
                    },

                    error: function (xhr) {
                        console.error(xhr.responseText);

                        let message = "Terjadi kesalahan saat memproses permintaan.";

                        if (xhr.responseJSON?.error) {
                            message = xhr.responseJSON.error;
                        } else if (xhr.responseJSON?.message) {
                            message = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: message,
                            showConfirmButton: true,
                        });
                    },
                });
            }
        });
    });

    btn_edit.addEventListener("click", async function (event) {
        event.preventDefault();
        if (rowDataArray.length == 1) {
            funcClearHeaderPesanan();
            funcClearInputBarang();
            list_view.clear().draw();
            $("#createSPModal").modal("show");
            createSPModalLabel.innerHTML = "Edit Surat Pesanan";
            lbl_sp.style.display = "block";
            no_spText.style.display = "block";
            lbl_lunas.style.display = "block";
            lbl_informasi.style.display = "block";
            lunas.style.display = "block";
            informasi_tambahan.style.display = "block";

            let no_spValue = rowDataArray[0].nomorSP;

            $.ajax({
                url: "SuratPesananManager/Copy?no_sp=" + no_spValue,
                type: "GET",
                success: function (response) {
                    console.log(response);
                    console.log(response.length > 0);

                    tgl_pesan.value = formatDate(response[0].Tgl_Pesan);
                    jenis_sp.value = response[0].IDJnsSuratPesanan;
                    no_spText.value = response[0].IDSuratPesanan;
                    list_customer.value = response[0].IDCust;
                    no_po.value = response[0].NO_PO;
                    tgl_po.value = formatDate(response[0].Tgl_PO);
                    no_pi.value = response[0].NO_PI;
                    list_sales.value = response[0].IDSales;
                    mata_uang.value = response[0].IDMataUang;
                    jenis_bayar.value = response[0].IDPembayaran;
                    syarat_bayar.value = response[0].SyaratBayar;
                    keterangan.value = response[0].Ket;
                    if (response[0].JnsFakturPjk == "0") {
                        faktur_pjkBiasa.value = response[0].JnsFakturPjk;
                    } else {
                        faktur_pjkSederhana.value = response[0].JnsFakturPjk;
                    }

                    $.ajax({
                        url:
                            "SuratPesananManager/CopyDetails?no_sp=" +
                            no_spValue,
                        type: "GET",
                        success: function (data) {
                            console.log(data);

                            // Initialize arrayTabel
                            var arrayTabel = [];

                            // Iterate over data array using forEach and push formatted data to arrayTabel
                            data.data.forEach(function (item) {
                                arrayTabel.push([
                                    item.NamaBarang,
                                    item.IDBarang,
                                    item.HargaSatuan,
                                    item.Qty,
                                    "",
                                    item.Satuan,
                                    formatDate(item.TglRencanaKirim),
                                    item.Lunas,
                                    item.PPN,
                                    item.BERAT_KARUNG3,
                                    item.INDEX_KARUNG,
                                    item.HARGA_KARUNG,
                                    item.BERAT_INNER3,
                                    item.INDEX_INNER,
                                    item.HARGA_INNER,
                                    item.BERAT_LAMI3,
                                    item.INDEX_LAMI,
                                    item.HARGA_LAMI,
                                    item.BERAT_OPP3 ?? ".00",
                                    item.INDEX_OPP ?? ".00",
                                    item.HARGA_OPP ?? ".00",
                                    item.BERAT_KERTAS3,
                                    item.INDEX_KERTAS,
                                    item.HARGA_KERTAS,
                                    item.HARGA_LAIN2,
                                    item.BERAT_TOTAL3,
                                    item.HARGA_TOTAL,
                                    item.BERAT_KARUNG,
                                    item.BERAT_INNER,
                                    item.BERAT_LAMI,
                                    item.BERAT_OPP ?? ".00",
                                    item.BERAT_CONDUCTIVE,
                                    item.BERAT_TOTAL,
                                    item.IDJnsBarang,
                                    item.IDPesanan,
                                    item.UraianPesanan,
                                ]);
                            });

                            for (
                                let index = 0;
                                index < arrayTabel.length;
                                index++
                            ) {
                                funcInsertRow(arrayTabel[index]);
                            }
                        },
                        error: function (xhr, status, error) {
                            var err = eval("(" + xhr.responseText + ")");
                            alert(err.Message);
                        },
                    });

                    // if (response.length > 0) {
                    // } else {
                    //     Swal.fire({
                    //         icon: "error",
                    //         title: "Kesalahan!",
                    //         text: "Gagal mengambil data!",
                    //         showConfirmButton: true,
                    //     }).then(() => {
                    //         $("#createSPModal").modal("hide");
                    //     });
                    // }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: "error",
                        title: "Kesalahan!",
                        text: "Terjadi kesalahan.",
                        showConfirmButton: true,
                    });
                },
            });
        } else {
            Swal.fire({
                icon: "warning",
                title: "Warning!",
                text: "Pilih 1 Surat Pesanan",
                showConfirmButton: true,
            });
        }
    });

    let add_button = document.getElementById("add_button");
    let berat_indexInner = document.getElementById("berat_indexInner");
    let berat_indexKarung = document.getElementById("berat_indexKarung");
    let berat_indexKertas = document.getElementById("berat_indexKertas");
    let berat_indexLami = document.getElementById("berat_indexLami");
    let berat_indexOpp = document.getElementById("berat_indexOpp");
    let berat_inner = document.getElementById("berat_inner");
    let berat_innerMeter = document.getElementById("berat_innerMeter");
    let berat_karung = document.getElementById("berat_karung");
    let berat_karungMeter = document.getElementById("berat_karungMeter");
    let berat_kertas = document.getElementById("berat_kertas");
    let berat_kertasMeter = document.getElementById("berat_kertasMeter");
    let berat_lami = document.getElementById("berat_lami");
    let berat_lamiMeter = document.getElementById("berat_lamiMeter");
    let berat_opp = document.getElementById("berat_opp");
    let berat_oppMeter = document.getElementById("berat_oppMeter");
    let div_beratStandardMeter = document.getElementById("div_beratStandardMeter"); //prettier-ignore
    let berat_standardTotal = document.getElementById("berat_standardTotal");
    let berat_standardTotalMeter = document.getElementById("berat_standardTotalMeter"); //prettier-ignore
    let csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    let biaya_lain = document.getElementById("biaya_lain");
    let delete_button = document.getElementById("delete_button");
    let div_beratStandard = document.getElementById("div_beratStandard");
    let div_detailSuratPesanan = document.getElementById("div_detailSuratPesanan"); //prettier-ignore
    let div_headerSuratPesanan = document.getElementById("div_headerSuratPesanan"); //prettier-ignore
    let div_tabelSuratPesanan = document.getElementById("div_tabelSuratPesanan"); //prettier-ignore
    let edit_button = document.getElementById("edit_button");
    let enter_kodeBarang = document.getElementById("enter_kodeBarang");
    let faktur_pjkBiasa = document.getElementById("faktur_pjkBiasa");
    let faktur_pjkSederhana = document.getElementById("faktur_pjkSederhana");
    let form_suratPesanan = document.getElementById("form_suratPesanan");
    let hapus_button = document.getElementById("hapus_button");
    let harga_satuan = document.getElementById("harga_satuan");
    let index_inner = document.getElementById("index_inner");
    let index_karung = document.getElementById("index_karung");
    let index_kertas = document.getElementById("index_kertas");
    let index_lami = document.getElementById("index_lami");
    let index_opp = document.getElementById("index_opp");
    let isi_button = document.getElementById("isi_button");
    let jenis_bayar = document.getElementById("jenis_bayar");
    let jenis_brg = document.getElementById("jenis_brg");
    let jenis_sp = document.getElementById("jenis_sp");
    let kategori = document.getElementById("kategori");
    let kategori_utama = document.getElementById("kategori_utama");
    let keterangan = document.getElementById("keterangan");
    let kode_barang = document.getElementById("kode_barang");
    let kodeStJual;
    let kodeStPrim;
    let kodeStSek;
    let kodeStTri;
    let trigger = 0;
    let div_saldoInventory = document.getElementById("div_saldoInventory");
    let list_customer = document.getElementById("list_customer");
    let list_noSP = document.getElementById("list_noSP");
    let list_sales = document.getElementById("list_sales");
    let table_saldoInventory = $("#table_saldoInventory").DataTable();
    let list_view = $("#list_view").DataTable();
    let table_listView = document.getElementById("list_view");
    let mata_uang = document.getElementById("mata_uang");
    let nama_barang = document.getElementById("nama_barang");
    let no_pi = document.getElementById("no_pi");
    let no_po = document.getElementById("no_po");
    let no_spSelect = document.getElementById("no_spSelect");
    let no_spText = document.getElementById("no_spText");
    let ppn = document.getElementById("ppn");
    let proses = 0;
    let qty_pesan = document.getElementById("qty_pesan");
    let rencana_kirim = document.getElementById("rencana_kirim");
    let satuan_jual = document.getElementById("satuan_jual");
    let satuan_primer = document.getElementById("satuan_primer");
    let satuan_sekunder = document.getElementById("satuan_sekunder");
    let satuan_tritier = document.getElementById("satuan_tritier");
    let sub_kategori = document.getElementById("sub_kategori");
    let syarat_bayar = document.getElementById("syarat_bayar");
    let tgl_pesan = document.getElementById("tgl_pesan");
    let tgl_po = document.getElementById("tgl_po");
    let total_cost = document.getElementById("total_cost");
    let update_button = document.getElementById("update_button");
    let createSPModal = document.getElementById("createSPModal");
    let btn_tambahModal = document.getElementById("btn_tambahModal");
    let lbl_lunas = document.getElementById("lbl_lunas");
    let lbl_informasi = document.getElementById("lbl_informasi");
    let lunas = document.getElementById("lunas");
    let informasi_tambahan = document.getElementById("informasi_tambahan");

    edit_button.style.display = "none";

    //#endregion

    //#region Load Form

    setInputFilter(
        document.getElementById("qty_pesan"),
        function (value) {
            return /^-?\d*[.]?\d*$/.test(value);
        },
        "Must be a floating (real) number"
    );
    setInputFilter(
        document.getElementById("harga_satuan"),
        function (value) {
            return /^-?\d*[.]?\d*$/.test(value);
        },
        "Must be a floating (real) number"
    );
    setInputFilter(
        document.getElementById("syarat_bayar"),
        function (value) {
            return /^-?\d*$/.test(value);
        },
        "Harus diisi dengan angka!"
    );
    setInputFilter(
        document.getElementById("kode_barang"),
        function (value) {
            return /^-?\d*$/.test(value);
        },
        "Harus diisi dengan angka!"
    );
    tgl_pesan.valueAsDate = new Date();
    tgl_po.valueAsDate = new Date();
    rencana_kirim.valueAsDate = new Date();
    isi_button.focus();
    div_headerSuratPesanan.classList.toggle("disabled");
    div_tabelSuratPesanan.classList.toggle("disabled");
    div_detailSuratPesanan.classList.toggle("disabled");
    div_beratStandard.classList.toggle("disabled");
    div_saldoInventory.classList.toggle("disabled");

    //#endregion

    //#region Funtion

    function formatangka(objek) {
        // console.log(objek); // Output the provided number for debugging purposes

        // Check if the number has decimal places
        if (Number.isInteger(objek)) {
            return objek.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        } else {
            let parts = objek.toFixed(3).split(".");
            parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            return parts.join(".").replace(/\.?0+$/, "");
        }
    }
    function formatTanggalPrint(tanggal) {
        if (!tanggal) {
            return "";
        }

        const date = new Date(tanggal);

        if (isNaN(date.getTime())) {
            return tanggal;
        }

        const dd = String(date.getDate()).padStart(2, "0");
        const mm = String(date.getMonth() + 1).padStart(2, "0");
        const yyyy = date.getFullYear();

        return `${dd}/${mm}/${yyyy}`;
    }

    // ======================================================
    // FUNGSI TEMPLATE SURAT PESANAN EKSPOR
    // ======================================================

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
        const number = parseInt(value, 10) || 0;

        return number.toLocaleString("id-ID");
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
        if (!value) return "";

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
    // OPEN MODAL SP EKSPOR
    // ======================================================

    function hapusPanelDokumentasi() {
        $("#modalPrintSP")
            .find(".view-dokumentasi-panel")
            .remove();

        $("#modalPrintSPEkspor")
            .find(".view-dokumentasi-panel")
            .remove();
    }

    function openModalPrintSPEkspor(idSuratPesanan, onReady = null, onError = null, options = {}) {
        bersihkanHighlightRevisi("#modalPrintSPEkspor");
        hapusPanelDokumentasi();
        // Reset data sebelumnya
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
            "exp_cargo_readyKolom"
        ];

        resetIds.forEach(id => expSetText(id, ""));

        $("#exp_nama_penerimaOrderKolom").val("");
        $("#exp_sales_ttdKolom").attr("src", "").hide();

        $("#exp_item_conditionKolom").hide();

        $("#table_sp_ekspor_body").html(`
            <tr>
                <td colspan="5" style="text-align:center;">
                    Loading...
                </td>
            </tr>
        `);

        // Jangan ubah format nomor SP.
            const params = new URLSearchParams({
                idSuratPesanan: String(idSuratPesanan),
                counterRev: String(options.counterRev ?? "")
            });

            const url = `/SuratPesananManager/PrintSPEkspor?${params.toString()}`;
            console.log("REQUEST SP EKSPOR:", url);

            fetch(url).then(response => {
                if (!response.ok) {
                    throw new Error("Gagal mengambil data Surat Pesanan Ekspor.");
                }

                return response.json();
            })
            .then(data => {

                if (!Array.isArray(data) || data.length === 0) {
                    throw new Error("Data Surat Pesanan Ekspor tidak ditemukan.");
                }

                const header = data[0];

                // ==================================================
                // HEADER
                // ==================================================

                expSetText("exp_no_spKolom", "No. " + (header.NO_SP || ""));
                // KETERANGAN REVISI EKSPOR
                tampilkanCounterRev("#exp_counterRevKolom", header.CounterRev);
                expSetText("exp_no_piKolom", header.NO_PI || "");
                expSetText("exp_no_poKolom", header.NO_PO || "");

                expSetText(
                    "exp_tgl_pesanKolom",
                    expFormatDate(header.TGL_SP)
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
                // DETAIL BARANG
                // ==================================================

                let html = "";
                let grandTotalBarang = 0;
                let satuanJmlOrder = "";

                data.forEach((item, index) => {

                    const qty = parseInt(item.JmlOrder, 10) || 0;

                    grandTotalBarang += qty;

                    satuanJmlOrder = item.Satuan == "LBR"
                        ? "PCS"
                        : (item.Satuan || "");

                    const uraian = String(item.UraianPesanan || "");

                    if (uraian.includes(" | ")) {

                        const uraianArray = uraian
                            .replace(/\r\n/g, "\n")
                            .split(" | ");

                        const ketQty =
                            uraianArray.length > 6 && uraianArray[6] !== ""
                                ? "(" + expEscape(uraianArray[6]) + ")"
                                : "";

                        // Cargo Ready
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

                                <td style="text-align:center; white-space:nowrap;">
                                    ${expFormatHargaSatuan(item.HargaSatuan)}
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


                // GRAND TOTAL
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

                $("#table_sp_ekspor_body").html(html);


                // ==================================================
                // KETERANGAN / REMARKS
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
                // PENERIMA ORDER DAN TANDA TANGAN SALES
                // ==================================================

                $("#exp_nama_penerimaOrderKolom").val(
                    header.NamaSales || ""
                );

                $("#exp_sales_ttdKolom")
                    .attr("src", "")
                    .hide();

                if (header.FotoTtdSales) {
                    $("#exp_sales_ttdKolom")
                        .attr("src", header.FotoTtdSales)
                        .show();
                }


                // ==================================================
                // CONDITION
                // ==================================================

                const jenisBarang = String(header.IDJnsBrg || "").trim();

                if (["BBE", "WBE", "WBN", "BBN"].includes(jenisBarang)) {
                    $("#exp_item_conditionKolom").show();
                } else {
                    $("#exp_item_conditionKolom").hide();
                }

                terapkanHighlightEkspor(
                    idSuratPesanan,
                    data,
                    header.CounterRev
                );

                // Tampilkan modal setelah seluruh data SP selesai diisi
                if (options.showModal !== false) {
                    $("#modalPrintSPEkspor").modal("show");
                }

                // Beritahu pemanggil bahwa template SP sudah siap
                if (typeof onReady === "function") {
                    onReady("#modalPrintSPEkspor");
                }

            })
            .catch(error => {
                console.error("PRINT SP EKSPOR ERROR:", error);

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

    window.openModalPrintSP = function (idSuratPesanan, onReady = null, onError = null, options = {}) {
        bersihkanHighlightRevisi("#modalPrintSP");
        hapusPanelDokumentasi();
        console.log("PRINT SP ID:", idSuratPesanan);

        // Reset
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
        $("#sales_ttdKolom")
            .attr("src", "")
            .hide();

        $("#nama_salesKolom").text("");

        $("#table_sp_print_body").html(`
            <tr>
                <td colspan="4" style="text-align:center;">
                    Loading
                </td>
            </tr>
        `);

       // $("#modalPrintSP").modal("show");


        $.ajax({
            url: "/SuratPesananManager/PrintSP",
            type: "GET",
            data: {
                idSuratPesanan: idSuratPesanan,
                counterRev: options.counterRev ?? null
            },
            dataType: "json",
            success: function (response) {

                console.log("PRINT SP RESPONSE:", response);

                if (!response.success) {
                    $("#modalPrintSP").modal("hide");

                    const error = new Error(response.message || "Data Surat Pesanan tidak ditemukan.");
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: error.message
                    });

                    if (typeof onError === "function") {
                        onError(error);
                    }

                    return;
                }


                const header = response.header;

                // ==================================================
                // CEK JENIS SURAT PESANAN
                // ==================================================
                if (String(header.JenisSP || "").trim().toUpperCase() === "E") {
                    openModalPrintSPEkspor(
                        idSuratPesanan,
                        onReady,
                        onError,
                        options
                    );
                    return;
                }



                // ==================================================
                // LANJUTKAN TEMPLATE LOKAL
                // ==================================================

                // $("#modalPrintSP").modal("show");

                const customer = response.customer;
                const details = response.details || [];
                const sales = response.sales;


                // =================================================
                // HEADER
                // =================================================
                $("#nomor_spSpan").text("No. " + (header.IDSuratPesanan || ""));
                // KETERANGAN REVISI LOKAL
                tampilkanCounterRev("#counterRevKolom", header.CounterRev);
                $("#no_poKolom").text(header.NO_PO || "");
                $("#tgl_poKolom").text(formatTanggalPrint(header.Tgl_PO));
                $("#tgl_pesanKolom").text(formatTanggalPrint(header.Tgl_Pesan));
                $("#nama_customerKolom").text(customer?.NamaCust || header.NamaCust || "");
                $("#alamat_kantorKolom").text(customer?.Alamat || "");
                $("#alamat_kirimKolom").text(customer?.AlamatKirim || "");
                $("#jenis_bayarKolom").text(header.NamaPembayaran || "");
                $("#syarat_bayarKolom").text(header.SyaratBayar || "");
                $("#keterangan_kolom").text(header.Ket || "");

                // =====================================================
                // SALES
                // =====================================================
                $("#nama_salesKolom").text(header.NamaSales || "");
                $("#sales_ttdKolom")
                    .attr("src", "")
                    .hide();

                if (sales && sales.FotoTtd) {
                    $("#sales_ttdKolom")
                        .attr("src", sales.FotoTtd)
                        .show();
                }


                // =================================================
                // DETAIL BARANG
                // =================================================
                let html = "";

                if (details.length === 0) {
                    html = `
                        <tr>
                            <td colspan="4" style="text-align:center;">
                                Tidak ada detail barang
                            </td>
                        </tr>
                    `;
                } else {
                    details.forEach(function (item, index) {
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
                    });
                }

                $("#table_sp_print_body").html(html);

                // =================================================
                // RENCANA KIRIM
                // =================================================
                if (details.length > 0 && details[0].TglRencanaKirim) {
                    const tanggal = new Date(details[0].TglRencanaKirim);
                    const bulan = String(tanggal.getMonth() + 1).padStart(2, "0");
                    const hari = String(tanggal.getDate()).padStart(2, "0");
                    const tahun = tanggal.getFullYear();

                    $("#rencana_kirimKolom").text(
                        `${bulan}-${hari}-${tahun}`
                    );
                } else {
                    $("#rencana_kirimKolom").text("");
                }

                terapkanHighlightLokal(
                    idSuratPesanan,
                    response,
                    header.CounterRev
                );

                // Modal tetap dibuka meskipun detail kosong
                if (options.showModal !== false) {
                    $("#modalPrintSP").modal("show");
                }

                // Jalankan callback setelah SP selesai dimuat
                if (typeof onReady === "function") {
                    onReady("#modalPrintSP");
                }

            },

            error: function (xhr) {

                console.error(
                    "PRINT SP ERROR:",
                    xhr.status,
                    xhr.responseText
                );

                $("#modalPrintSP").modal("hide");

                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Gagal mengambil data Surat Pesanan."
                });
            }
        });
    };

    function tampilkanCounterRev(selector, counterRev) {
        const $element = $(selector);

        // Reset tampilan sebelumnya
        $element.hide().text("");

        // NULL atau kosong tidak menampilkan revisi
        if (
            counterRev === null ||
            counterRev === undefined ||
            String(counterRev).trim() === ""
        ) {
            return;
        }

        const nomorRevisi = parseInt(counterRev, 10);

        if (isNaN(nomorRevisi) || nomorRevisi <= 0) {
            return;
        }

        $element
            .text("REV-" + String(nomorRevisi).padStart(2, "0"))
            .show();
    }

    //#endregion

    //#region enter-enter

    no_po.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            tgl_po.focus();
        }
    });

    tgl_po.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            no_pi.focus();
        }
    });

    no_pi.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            list_sales.focus();
        }
    });

    mata_uang.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            jenis_bayar.focus();
        }
    });

    syarat_bayar.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            faktur_pjkBiasa.focus();
        }
    });

    faktur_pjkBiasa.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            keterangan.focus();
        }
    });

    faktur_pjkSederhana.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            keterangan.focus();
        }
    });

    berat_karungMeter.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_innerMeter.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                berat_innerMeter.selectionStart = 0;
            });
            berat_innerMeter.focus();
        }
    });

    berat_innerMeter.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_lamiMeter.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                berat_lamiMeter.selectionStart = 0;
            });
            berat_lamiMeter.focus();
        }
    });

    berat_lamiMeter.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_oppMeter.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                berat_oppMeter.selectionStart = 0;
            });
            berat_oppMeter.focus();
        }
    });

    berat_oppMeter.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_kertasMeter.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                berat_kertasMeter.selectionStart = 0;
            });
            berat_kertasMeter.focus();
        }
    });

    berat_kertasMeter.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            add_button.focus();
        }
    });

    qty_pesan.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            harga_satuan.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                harga_satuan.selectionStart = 0;
            });
            harga_satuan.focus();
        }
    });

    harga_satuan.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            satuan_jual.focus();
        }
    });

    satuan_jual.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            rencana_kirim.focus();
        }
    });

    rencana_kirim.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_karung.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                berat_karung.selectionStart = 0;
            });
            berat_karung.focus();
        }
    });

    berat_karung.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_inner.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                berat_inner.selectionStart = 0;
            });
            berat_inner.focus();
        }
    });

    berat_inner.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_lami.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                berat_lami.selectionStart = 0;
            });
            berat_lami.focus();
        }
    });

    berat_lami.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_opp.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                berat_opp.selectionStart = 0;
            });
            berat_opp.focus();
        }
    });

    berat_opp.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_kertas.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                berat_kertas.selectionStart = 0;
            });
            berat_kertas.focus();
        }
    });

    berat_kertas.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            index_karung.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                index_karung.selectionStart = 0;
            });
            index_karung.focus();
        }
    });

    index_karung.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            index_inner.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                index_inner.selectionStart = 0;
            });
            index_inner.focus();
        }
    });

    index_inner.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            index_lami.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                index_lami.selectionStart = 0;
            });
            index_lami.focus();
        }
    });

    index_lami.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            index_kertas.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                index_kertas.selectionStart = 0;
            });
            index_kertas.focus();
        }
    });

    index_kertas.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            biaya_lain.addEventListener("focus", function (event) {
                // Set the cursor position to the start of the value
                biaya_lain.selectionStart = 0;
            });
            biaya_lain.focus();
        }
    });

    berat_indexKarung.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_indexInner.focus();
        }
    });

    berat_indexInner.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_indexLami.focus();
        }
    });

    berat_indexLami.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_indexKertas.focus();
        }
    });

    berat_indexKertas.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            biaya_lain.focus();
        }
    });

    biaya_lain.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            add_button.focus();
        }
    });

    tgl_pesan.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            jenis_sp.focus();
        }
    });

    tgl_po.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            no_pi.focus();
        }
    });

    jenis_sp.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            list_customer.focus();
        }
    });

    list_customer.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            no_po.focus();
        }
    });

    list_sales.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            mata_uang.focus();
        }
    });

    jenis_bayar.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            syarat_bayar.focus();
        }
    });

    // $.ajaxSetup({
    //     beforeSend: function () {
    //         // Show the loading screen before the AJAX request
    //         $("#loading-screen").css("display", "flex");
    //     },
    //     complete: function () {
    //         // Hide the loading screen after the AJAX request completes
    //         $("#loading-screen").css("display", "none");
    //     },
    // });

    //#endregion

    //#region Add Event Listener

    // isi_button.addEventListener("click", function (event) {
    //     // console.log(proses);
    //     event.preventDefault();
    //     console.log(proses);

    //     if (proses == 0) {
    //         edit_button.style.display = "block";
    //         div_tabelSuratPesanan.classList.toggle("disabled");
    //         div_detailSuratPesanan.classList.toggle("disabled");
    //         div_beratStandard.classList.toggle("disabled");
    //         div_saldoInventory.classList.toggle("disabled");
    //         div_headerSuratPesanan.classList.toggle("disabled");
    //         // enableElements();
    //         proses = 1;
    //         this.innerHTML = "Proses";
    //         edit_button.innerHTML = "Batal";
    //         hapus_button.style.display = "none";
    //         mata_uang.value = "IDR";
    //         jenis_sp.selectedIndex = 1;
    //         tgl_pesan.focus();
    //         list_noSP.disabled = true;
    //     } else if (proses == 1) {
    //         //isi
    //         funcDatatablesIntoInput();
    //         form_suratPesanan.submit();
    //         div_tabelSuratPesanan.classList.toggle("disabled");
    //         div_detailSuratPesanan.classList.toggle("disabled");
    //         div_beratStandard.classList.toggle("disabled");
    //         div_saldoInventory.classList.toggle("disabled");
    //         div_headerSuratPesanan.classList.toggle("disabled");
    //         // disableElements();
    //         proses = 0;
    //         this.innerHTML = "Isi";
    //         edit_button.innerHTML = "Koreksi";
    //         hapus_button.style.display = "block";
    //     } else if (proses == 2) {
    //         //edit
    //         funcDatatablesIntoInput();
    //         form_suratPesanan.action = "/SuratPesanan/" + no_spText.value + "/up";
    //         form_suratPesanan.submit();

    //         funcClearHeaderPesanan();
    //         funcClearInputBarang();
    //         // const table = document.getElementById("list_view");
    //         // for (let i = 1; i < table.rows.length; i++) {
    //         //     table.deleteRow(i);
    //         // }
    //         list_view.clear().draw();
    //         div_headerSuratPesanan.classList.toggle("disabled");
    //         div_tabelSuratPesanan.classList.toggle("disabled");
    //         div_detailSuratPesanan.classList.toggle("disabled");
    //         div_beratStandard.classList.toggle("disabled");
    //         div_saldoInventory.classList.toggle("disabled");
    //         // disableElements();
    //         proses = 0;
    //         edit_button.innerHTML = "Koreksi";
    //         this.innerHTML = "Isi";
    //         hapus_button.style.display = "block";
    //     } else if (proses == 3) {
    //         //delete
    //         form_suratPesanan.action = "/SuratPesanan/" + no_spText.value;
    //         form_suratPesanan.submit();
    //         list_view.clear().draw();
    //         div_headerSuratPesanan.classList.toggle("disabled");
    //         div_tabelSuratPesanan.classList.toggle("disabled");
    //         div_detailSuratPesanan.classList.toggle("disabled");
    //         div_beratStandard.classList.toggle("disabled");
    //         div_saldoInventory.classList.toggle("disabled");
    //         // disableElements();
    //         proses = 0;
    //         edit_button.innerHTML = "Koreksi";
    //         this.innerHTML = "Isi";
    //         hapus_button.style.display = "block";
    //     }

    // });

    edit_button.style.display = "block";
    div_tabelSuratPesanan.classList.toggle("disabled");
    div_detailSuratPesanan.classList.toggle("disabled");
    div_beratStandard.classList.toggle("disabled");
    div_saldoInventory.classList.toggle("disabled");
    div_headerSuratPesanan.classList.toggle("disabled");
    // enableElements();
    proses = 1;
    this.innerHTML = "Proses";
    edit_button.innerHTML = "Tutup";
    hapus_button.style.display = "none";
    mata_uang.value = "IDR";
    jenis_sp.selectedIndex = 1;
    list_noSP.disabled = true;

    createSPModal.addEventListener("shown.bs.modal", function (event) {
        setTimeout(() => {
            tgl_pesan.focus();
        }, 300);
    });

    let lbl_sp = document.getElementById("lbl_sp");
    let createSPModalLabel = document.getElementById("createSPModalLabel");

    if ($("#headerCard")[0].innerHTML !== "Surat Pesanan Belum ACC Manager") {
        btn_tambahModal.addEventListener("click", function (event) {
            event.preventDefault();
            funcClearHeaderPesanan();
            funcClearInputBarang();
            list_view.clear().draw();
            mata_uang.value = "IDR";
            jenis_sp.selectedIndex = 1;
            lbl_sp.style.display = "none";
            no_spText.style.display = "none";
            lbl_lunas.style.display = "none";
            lbl_informasi.style.display = "none";
            lunas.style.display = "none";
            informasi_tambahan.style.display = "none";
            createSPModalLabel.innerHTML = "Tambah Surat Pesanan";
            $("#createSPModal").modal("show");
        });
    }

    function formatDate(dateString) {
        if (!dateString || typeof dateString !== "string") {
            return ""; // atau bisa juga return null, tergantung kebutuhan
        }

        // Memecah datetime menjadi tanggal saja (ambil bagian tanggal sebelum spasi)
        let datePart = dateString.split(" ")[0];
        return datePart;
    }

    let arrayTabel = [];

    $(document).on("click", "#btn_copy", function (event) {
        arrayTabel = [];
        event.preventDefault();
        funcClearHeaderPesanan();
        funcClearInputBarang();
        list_view.clear().draw();

        $("#createSPModal").modal("show");
        createSPModalLabel.innerHTML = "Salin Surat Pesanan";
        lbl_sp.style.display = "block";
        no_spText.style.display = "block";
        lbl_lunas.style.display = "none";
        lbl_informasi.style.display = "none";
        lunas.style.display = "none";
        informasi_tambahan.style.display = "none";

        let no_spValue = $(this).data("nosp");

        $.ajax({
            url: "SuratPesanan/Copy?no_sp=" + no_spValue,
            type: "GET",
            success: function (response) {
                // console.log(response);
                tgl_pesan.value = formatDate(response[0].Tgl_Pesan);
                jenis_sp.value = response[0].IDJnsSuratPesanan;
                no_spText.value = response[0].IDSuratPesanan;
                list_customer.value = response[0].IDCust;
                no_po.value = response[0].NO_PO;
                tgl_po.value = formatDate(response[0].Tgl_PO);
                no_pi.value = response[0].NO_PI;
                list_sales.value = response[0].IDSales;
                mata_uang.value = response[0].IDMataUang;
                jenis_bayar.value = response[0].IDPembayaran;
                syarat_bayar.value = response[0].SyaratBayar;
                keterangan.value = response[0].Ket;
                if (response[0].JnsFakturPjk == "0") {
                    faktur_pjkBiasa.value = response[0].JnsFakturPjk;
                } else {
                    faktur_pjkSederhana.value = response[0].JnsFakturPjk;
                }

                $.ajax({
                    url: "SuratPesanan/CopyDetails?no_sp=" + no_spValue,
                    type: "GET",
                    success: function (data) {
                        // console.log(data.data[0]);

                        // Initialize arrayTabel
                        // var arrayTabel = [];

                        // Iterate over data array using forEach and push formatted data to arrayTabel
                        data.data.forEach(function (item) {
                            arrayTabel.push([
                                item.namabarang,
                                item.IDBarang,
                                item.HargaSatuan,
                                item.Qty,
                                item.Satuan,
                                formatDate(item.TglRencanaKirim),
                                item.Lunas,
                                item.PPN,
                                item.BERAT_KARUNG3,
                                item.INDEX_KARUNG,
                                item.HARGA_KARUNG,
                                item.BERAT_INNER3,
                                item.INDEX_INNER,
                                item.HARGA_INNER,
                                item.BERAT_LAMI3,
                                item.INDEX_LAMI,
                                item.HARGA_LAMI,
                                item.BERAT_OPP3,
                                item.INDEX_OPP,
                                item.HARGA_OPP,
                                item.BERAT_KERTAS3,
                                item.INDEX_KERTAS,
                                item.HARGA_KERTAS,
                                item.HARGA_LAIN2,
                                item.BERAT_TOTAL3,
                                item.HARGA_TOTAL,
                                item.BERAT_KARUNG,
                                item.BERAT_INNER,
                                item.BERAT_LAMI,
                                item.BERAT_OPP,
                                item.BERAT_CONDUCTIVE,
                                item.BERAT_TOTAL,
                                item.IDJnsBarang,
                                item.IDPesanan,
                                item.Informasi,
                            ]);
                        });

                        for (
                            let index = 0;
                            index < arrayTabel.length;
                            index++
                        ) {
                            funcInsertRow(arrayTabel[index]);
                        }
                    },
                    error: function (xhr, status, error) {
                        var err = eval("(" + xhr.responseText + ")");
                        alert(err.Message);
                    },
                });
            },
            error: function (xhr) {
                Swal.fire({
                    icon: "error",
                    title: "Kesalahan!",
                    text: "Terjadi kesalahan.",
                    showConfirmButton: true,
                });
            },
        });
    });

    $(document).on("click", "#btn_penyesuaian", function (event) {
        event.preventDefault();
        funcClearHeaderPesanan();
        funcClearInputBarang();
        list_view.clear().draw();
        $("#createSPModal").modal("show");
        createSPModalLabel.innerHTML = "Penyesuaian Surat Pesanan";
        lbl_sp.style.display = "block";
        no_spText.style.display = "block";
        lbl_lunas.style.display = "block";
        lbl_informasi.style.display = "block";
        lunas.style.display = "block";
        informasi_tambahan.style.display = "block";

        let no_spValue = $(this).data("nosp");

        $.ajax({
            url: "SuratPesanan/Copy?no_sp=" + no_spValue,
            type: "GET",
            success: function (response) {
                console.log(response);
                console.log(response.length > 0);

                if (response.length > 0) {
                    tgl_pesan.value = formatDate(response[0].Tgl_Pesan);
                    jenis_sp.value = response[0].IDJnsSuratPesanan;
                    no_spText.value = response[0].IDSuratPesanan;
                    list_customer.value = response[0].IDCust;
                    no_po.value = response[0].NO_PO;
                    tgl_po.value = formatDate(response[0].Tgl_PO);
                    no_pi.value = response[0].NO_PI;
                    list_sales.value = response[0].IDSales;
                    mata_uang.value = response[0].IDMataUang;
                    jenis_bayar.value = response[0].IDPembayaran;
                    syarat_bayar.value = response[0].SyaratBayar;
                    keterangan.value = response[0].Ket;
                    if (response[0].JnsFakturPjk == "0") {
                        faktur_pjkBiasa.value = response[0].JnsFakturPjk;
                    } else {
                        faktur_pjkSederhana.value = response[0].JnsFakturPjk;
                    }

                    $.ajax({
                        url: "SuratPesanan/CopyDetails?no_sp=" + no_spValue,
                        type: "GET",
                        success: function (data) {
                            console.log(data.data[0]);

                            // Initialize arrayTabel
                            var arrayTabel = [];

                            // Iterate over data array using forEach and push formatted data to arrayTabel
                            data.data.forEach(function (item) {
                                arrayTabel.push([
                                    item.namabarang,
                                    item.IDBarang,
                                    item.HargaSatuan,
                                    item.Qty,
                                    item.Satuan,
                                    formatDate(item.TglRencanaKirim),
                                    item.Lunas,
                                    item.PPN,
                                    item.BERAT_KARUNG3,
                                    item.INDEX_KARUNG,
                                    item.HARGA_KARUNG,
                                    item.BERAT_INNER3,
                                    item.INDEX_INNER,
                                    item.HARGA_INNER,
                                    item.BERAT_LAMI3,
                                    item.INDEX_LAMI,
                                    item.HARGA_LAMI,
                                    item.BERAT_OPP3,
                                    item.INDEX_OPP,
                                    item.HARGA_OPP,
                                    item.BERAT_KERTAS3,
                                    item.INDEX_KERTAS,
                                    item.HARGA_KERTAS,
                                    item.HARGA_LAIN2,
                                    item.BERAT_TOTAL3,
                                    item.HARGA_TOTAL,
                                    item.BERAT_KARUNG,
                                    item.BERAT_INNER,
                                    item.BERAT_LAMI,
                                    item.BERAT_OPP,
                                    item.BERAT_CONDUCTIVE,
                                    item.BERAT_TOTAL,
                                    item.IDJnsBarang,
                                    item.IDPesanan,
                                    item.Informasi,
                                ]);
                            });

                            for (
                                let index = 0;
                                index < arrayTabel.length;
                                index++
                            ) {
                                funcInsertRow(arrayTabel[index]);
                            }
                        },
                        error: function (xhr, status, error) {
                            var err = eval("(" + xhr.responseText + ")");
                            alert(err.Message);
                        },
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Kesalahan!",
                        text: "Gagal mengambil data!",
                        showConfirmButton: true,
                    }).then(() => {
                        $("#createSPModal").modal("hide");
                    });
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: "error",
                    title: "Kesalahan!",
                    text: "Terjadi kesalahan.",
                    showConfirmButton: true,
                });
            },
        });
    });

    isi_button.addEventListener("click", function (event) {
        event.preventDefault();
        if (createSPModalLabel.innerHTML == "Tambah Surat Pesanan") {
            funcDatatablesIntoInput();
            // Ambil form data menggunakan FormData
            var formData = new FormData(form_suratPesanan);

            $.ajax({
                url: "SuratPesanan",
                type: "POST",
                data: formData,
                processData: false, // Jangan proses data karena FormData sudah ter-serialize
                contentType: false, // Biarkan jQuery menentukan content type
                headers: {
                    "X-CSRF-TOKEN": csrfToken, // Kirim token CSRF secara manual
                },
                success: function (response) {
                    console.log(response);

                    if (response.message) {
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: response.message,
                            showConfirmButton: true,
                        }).then(() => {
                            funcClearHeaderPesanan();
                            funcClearInputBarang();
                            list_view.clear().draw();
                            removeHiddenInputsWithoutToken();
                            // Lakukan tindakan setelah sukses
                        });
                    } else if (response.error) {
                        Swal.fire({
                            icon: "info",
                            title: "Info!",
                            text: response.error,
                            showConfirmButton: false,
                        }).then(() => {
                            removeHiddenInputsWithoutToken();
                        });
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: "Something went wrong.",
                        showConfirmButton: true,
                    }).then(() => {
                        removeHiddenInputsWithoutToken();
                    });
                },
            });
        } else if (
            createSPModalLabel.innerHTML == "Penyesuaian Surat Pesanan"
        ) {
            funcDatatablesIntoInput();
            // Ambil form data menggunakan FormData
            var formData = new FormData(form_suratPesanan);

            $.ajax({
                // url: "/SuratPesanan/" + no_spText.value + "/up",
                url: "/penyesuaiansp/koreksi",
                type: "POST",
                data: formData,
                processData: false, // Jangan proses data karena FormData sudah ter-serialize
                contentType: false, // Biarkan jQuery menentukan content type
                headers: {
                    "X-CSRF-TOKEN": csrfToken, // Kirim token CSRF secara manual
                },
                success: function (response) {
                    console.log(response);

                    if (response.message) {
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: response.message,
                            showConfirmButton: true,
                        }).then(() => {
                            funcClearHeaderPesanan();
                            funcClearInputBarang();
                            list_view.clear().draw();
                            removeHiddenInputsWithoutToken();
                            // Lakukan tindakan setelah sukses
                        });
                    } else if (response.error) {
                        Swal.fire({
                            icon: "info",
                            title: "Info!",
                            text: response.error,
                            showConfirmButton: false,
                        }).then(() => {
                            removeHiddenInputsWithoutToken();
                        });
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: "Something went wrong.",
                        showConfirmButton: true,
                    }).then(() => {
                        removeHiddenInputsWithoutToken();
                    });
                },
            });
        } else if (createSPModalLabel.innerHTML == "Salin Surat Pesanan") {
            funcDatatablesIntoInput();
            // Ambil form data menggunakan FormData
            var formData = new FormData(form_suratPesanan);
            console.log(formData);

            $.ajax({
                url: "SuratPesanan",
                type: "POST",
                data: formData,
                processData: false, // Jangan proses data karena FormData sudah ter-serialize
                contentType: false, // Biarkan jQuery menentukan content type
                headers: {
                    "X-CSRF-TOKEN": csrfToken, // Kirim token CSRF secara manual
                },
                success: function (response) {
                    console.log(response);

                    if (response.message) {
                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: response.message,
                            showConfirmButton: true,
                        }).then(() => {
                            funcClearHeaderPesanan();
                            funcClearInputBarang();
                            list_view.clear().draw();
                            removeHiddenInputsWithoutToken();
                            // Lakukan tindakan setelah sukses
                        });
                    } else if (response.error) {
                        Swal.fire({
                            icon: "info",
                            title: "Info!",
                            text: response.error,
                            showConfirmButton: false,
                        }).then(() => {
                            removeHiddenInputsWithoutToken();
                        });
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: "Something went wrong.",
                        showConfirmButton: true,
                    }).then(() => {
                        removeHiddenInputsWithoutToken();
                    });
                },
            });
        } else if (createSPModalLabel.innerHTML.trim() === "Edit Surat Pesanan") {
            // Bersihkan hidden input lama agar tidak duplikat
            removeHiddenInputsWithoutToken();

            // Ambil seluruh data detail dari DataTable
            funcDatatablesIntoInput();

            const formData = new FormData(form_suratPesanan);

            // Penanda bahwa update berasal dari ACC Manager
            formData.set("statusSP", "2");
            formData.set("fromAccManager", "1");

            // Pertahankan nomor SP lama
            formData.set("no_spText", no_spText.value.trim());

            $.ajax({
                url: "/penyesuaiansp/koreksi",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,

                headers: {
                    "X-CSRF-TOKEN": csrfToken
                },

                success: function (response) {

                    console.log("UPDATE SP RESPONSE:", response);

                    if (response.success) {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil!",
                            text: response.message
                        }).then(() => {
                            removeHiddenInputsWithoutToken();
                            $("#createSPModal").modal("hide");
                            location.reload();
                        });

                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Gagal!",
                            text: response.message || "Gagal memperbarui Surat Pesanan."
                        });
                    }
                },

                error: function (xhr) {
                    console.error("UPDATE SP ERROR:", {
                        status: xhr.status,
                        response: xhr.responseText
                    });

                    Swal.fire({
                        icon: "error",
                        title: "Gagal!",
                        text: xhr.responseJSON?.message ||
                            "Gagal memperbarui Surat Pesanan."
                    });
                }
            });

        } else {
            Swal.fire({
                icon: "error",
                title: "Error!",
                text: "Something went wrong.",
                showConfirmButton: true,
            }).then(() => {
                removeHiddenInputsWithoutToken();
            });
        }
    });

    // isi_button.addEventListener("click", function (event) {
    //     event.preventDefault();
    //     funcDatatablesIntoInput();
    //     form_suratPesanan.submit();
    //     div_tabelSuratPesanan.classList.toggle("disabled");
    //     div_detailSuratPesanan.classList.toggle("disabled");
    //     div_beratStandard.classList.toggle("disabled");
    //     div_saldoInventory.classList.toggle("disabled");
    //     div_headerSuratPesanan.classList.toggle("disabled");
    //     // disableElements();
    //     proses = 0;
    //     // this.innerHTML = "Isi";
    //     // edit_button.innerHTML = "Koreksi";
    //     // hapus_button.style.display = "block";
    // });

    edit_button.addEventListener("click", function (event) {
        event.preventDefault();
        if (proses == 0) {
            // enableElements();
            div_headerSuratPesanan.classList.toggle("disabled");
            proses = 2;
            this.innerHTML = "Batal";
            isi_button.innerHTML = "Proses";
            hapus_button.style.display = "none";
            no_spSelect.disabled = false;
            mata_uang.value = "IDR";
            list_noSP.disabled = false;

            //harus isi Nomor SP dulu!
            no_spText.focus();
            no_spText.readOnly = false;
            funcHeaderDisabled(true);
        } else {
            // no_spSelect.style.display = "none";
            // no_spText.style.display = "block";
            // no_spText.readOnly = true;
            // no_spSelect.disabled = true;
            funcClearHeaderPesanan();
            funcClearInputBarang();
            // funcHeaderDisabled(false);
            list_view.clear().draw();
            $("#createSPModal").modal("hide");
            // div_headerSuratPesanan.classList.toggle("disabled");
            // div_tabelSuratPesanan.classList.toggle("disabled");
            // div_tabelSuratPesanan.classList.add("disabled");
            // div_detailSuratPesanan.classList.add("disabled");
            // div_beratStandard.classList.add("disabled");
            // div_saldoInventory.classList.add("disabled");
            // disableElements();
            proses = 1;
            // this.innerHTML = "Koreksi";
            // isi_button.innerHTML = "Isi";
            // hapus_button.style.display = "none";
            // edit_button.style.display = "none";
            // jenis_brg.selectedIndex = 0;
        }
    });

    hapus_button.addEventListener("click", function (event) {
        event.preventDefault();
        if (proses == 0) {
            no_spSelect.disabled = false;
            list_noSP.disabled = false;
            div_headerSuratPesanan.classList.toggle("disabled");
            div_tabelSuratPesanan.classList.toggle("disabled");
            div_detailSuratPesanan.classList.toggle("disabled");
            div_beratStandard.classList.toggle("disabled");
            div_saldoInventory.classList.toggle("disabled");
            no_spText.readOnly = false;
            no_spText.focus();
            funcHeaderDisabled(true);
            // enableElements();
            proses = 3;
            isi_button.innerHTML = "Proses";
            edit_button.innerHTML = "Batal";
            this.style.display = "none";
        }
    });

    jenis_brg.addEventListener("change", function () {
        if (ppn.value === "EXCLUDE") {
            return;
        }
        kode_barang.readOnly = false;
        kode_barang.focus();
        enter_kodeBarang.style.display = "block";
        satuan_primer.value = "";
        satuan_sekunder.value = "";
        satuan_tritier.value = "";
        satuan_jual.selectedIndex = "0";
        kategori_utama.selectedIndex = "0";
        kategori.innerHTML = "";
        sub_kategori.innerHTML = "";
        nama_barang.innerHTML = "";
    });

    kategori_utama.addEventListener("change", function () {
        // Code to retrieve options for the second select input based on the selected value of the first select input
        let kategoriUtama = this.value; // Use the value of the first select input as the firstValue variable
        enter_kodeBarang.style.display = "none";
        kategori.disabled = false;
        sub_kategori.disabled = false;
        nama_barang.disabled = false;
        kategori.focus();
        fetch("/options/kategori/" + kategoriUtama)
            .then((response) => response.json())
            .then((options) => {
                console.log(options);
                kategori.innerHTML =
                    "<option disabled selected value>-- Pilih Kategori --</option>";
                options.forEach((option) => {
                    let optionTag = document.createElement("option");
                    optionTag.value = option.no_kategori;
                    optionTag.text = option.nama_kategori;
                    kategori.appendChild(optionTag);
                });
                sub_kategori.innerHTML =
                    "<option disabled selected value>-- Pilih Sub Kategori --</option>";
                nama_barang.innerHTML =
                    "<option disabled selected value>-- Pilih Nama Barang --</option>";
                satuan_jual.disabled = false;
                // fetch("/listsatuan/")
                //     .then((response) => response.json())
                //     .then((options) => {
                //         satuan_jual.innerHTML =
                //             "<option selected value>-- Pilih Satuan Jual --</option>";
                //         options.forEach((option) => {
                //             let optionTag = document.createElement("option");
                //             optionTag.value = option.No_satuan;
                //             optionTag.text = option.Nama_satuan;
                //             satuan_jual.appendChild(optionTag);
                //             satuan_jual.selectedIndex = 0;
                //         });
                //     });
                // funcClearInputBarang();
            });
    });

    kategori.addEventListener("change", function () {
        // Code to retrieve options for the second select input based on the selected value of the first select input
        let kategori = this.value; // Use the value of the first select input as the firstValue variable
        sub_kategori.focus();
        fetch("/options/subKategori/" + kategori)
            .then((response) => response.json())
            .then((options) => {
                sub_kategori.innerHTML =
                    "<option disabled selected value>-- Pilih Sub Kategori --</option>";
                options.forEach((option) => {
                    let optionTag = document.createElement("option");
                    optionTag.value = option.no_sub_kategori;
                    optionTag.text = option.nama_sub_kategori;
                    sub_kategori.appendChild(optionTag);
                });
            });
    });

    sub_kategori.addEventListener("change", function () {
        // Code to retrieve options for the second select input based on the selected value of the first select input
        let subKategori = this.value; // Use the value of the first select input as the firstValue variable
        nama_barang.focus();
        if (
            jenis_sp.options[jenis_sp.selectedIndex].text.trim() !== "SP EXPORT"
        ) {
            fetch("/options/namaBarang/" + subKategori)
                .then((response) => response.json())
                .then((options) => {
                    console.log(options);
                    nama_barang.innerHTML =
                        "<option disabled selected value>-- Pilih Nama Barang --</option>";
                    options.forEach((option) => {
                        let optionTag = document.createElement("option");
                        optionTag.value = option.KD_BRG;
                        optionTag.text = option.NAMA_BRG;
                        nama_barang.appendChild(optionTag);
                    });
                });
        } else if (
            jenis_sp.options[jenis_sp.selectedIndex].text.trim() == "SP EXPORT"
        ) {
            fetch("/options/namaBarangExport/" + subKategori)
                .then((response) => response.json())
                .then((options) => {
                    console.log(options);
                    nama_barang.innerHTML =
                        "<option disabled selected value>-- Pilih Nama Barang --</option>";
                    options.forEach((option) => {
                        let optionTag = document.createElement("option");
                        optionTag.value = option.KD_BRG;
                        optionTag.text = option.NAMA_BRG;
                        nama_barang.appendChild(optionTag);
                    });
                });
        }
    });

    nama_barang.addEventListener("change", function () {
        let namaBarang = this.value;
        kode_barang.value = namaBarang;
        qty_pesan.focus();
        qty_pesan.addEventListener("focus", function (event) {
            // Set the cursor position to the start of the value
            qty_pesan.selectionStart = 0;
        });
        ppn.value = "EXCLUDE";
        // ppn.readOnly = true;
        document.getElementById("kode_barang").readOnly = true;

        //Isi Satuan INV
        fetch("/satuan/" + namaBarang)
            .then((response) => response.json())
            .then((data) => {
                console.log(data[0]);
                satuan_primer.value =
                    data[0].SatPrimer.trim() +
                    " (Primer)               -" +
                    data[0].ST_PRIM;
                satuan_sekunder.value =
                    data[0].SatSekunder.trim() +
                    " (Sekunder)               -" +
                    data[0].ST_SEK;
                satuan_tritier.value =
                    data[0].Nama_satuan.trim() +
                    " (Tritier)               -" +
                    data[0].ST_TRI;
                kodeStPrim = satuan_primer.value.split("-").pop();
                kodeStSek = satuan_sekunder.value.split("-").pop();
                kodeStTri = satuan_tritier.value.split("-").pop();
                // kodeStJual = data[0].NO_SATUAN_UMUM + ' - ' + data[0].SatUmum;
                // console.log(kodeStJual);
                const options = satuan_jual.options;
                for (let i = 0; i < options.length; i++) {
                    const option = options[i];
                    // console.log(option);
                    if (option.value === data[0].NO_SATUAN_UMUM) {
                        option.selected = true;
                        break;
                    }
                }
                document.getElementById("satuan_primer").readOnly = true;
                document.getElementById("satuan_sekunder").readOnly = true;
                document.getElementById("satuan_tritier").readOnly = true;
            });
        // console.log(kategoriUtama.value);

        //Jika kategori utama berasal dari KRR-Hasil Produksi, isi Berat Standard
        funcBeratStandard(namaBarang);
        funcKolomBeratStandard();
    });

    kode_barang.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            let kodeBarang9digit;
            kodeBarang9digit = document.getElementById("kode_barang");
            // console.log(kodeBarang9digit.value);
            // alert('Kode barang dienter');
            if (kodeBarang9digit.value.length < 9) {
                // alert("kode barang tidak sesuai");
                kodeBarang9digit.value = kode_barang.value.padStart(9, "0");
                // console.log(kodeBarang9digit.value);
            }
            kode_barang.value = kodeBarang9digit.value;
            fetch("/satuan1/" + kode_barang.value)
                .then((response) => response.json())
                .then((data) => {
                    // console.log(data[0]);
                    const optionKategoriUtama = kategori_utama.options;
                    for (let i = 0; i < optionKategoriUtama.length; i++) {
                        const option = optionKategoriUtama[i];
                        if (option.value === data[0].no_kat_utama) {
                            option.selected = true;
                            break;
                        }
                    }
                    kategori.innerHTML = "";
                    sub_kategori.innerHTML = "";
                    nama_barang.innerHTML = "";
                    //add option kategori sampai nama barang
                    let optionKategori = document.createElement("option");
                    optionKategori.value = data[0].no_kategori;
                    optionKategori.text = data[0].nama_kategori;
                    kategori.appendChild(optionKategori);
                    let optionSubKategori = document.createElement("option");
                    optionSubKategori.value = data[0].no_sub_kategori;
                    optionSubKategori.text = data[0].nama_sub_kategori;
                    sub_kategori.appendChild(optionSubKategori);
                    let optionNamaBarang = document.createElement("option");
                    optionNamaBarang.value = data[0].KodeBarang;
                    optionNamaBarang.text = data[0].NAMA_BRG;
                    nama_barang.appendChild(optionNamaBarang);
                    //Isi data satuan
                    const optionSatuanJual = satuan_jual.options;
                    for (let i = 0; i < optionSatuanJual.length; i++) {
                        const option = optionSatuanJual[i];
                        // console.log(option);
                        if (option.value === data[0].NO_SATUAN_UMUM) {
                            option.selected = true;
                            break;
                        }
                    }
                    ppn.value = "EXCLUDE";
                    // ppn.readOnly = true;
                    rencana_kirim.valueAsDate = new Date();
                    satuan_primer.value = data[0].SatPrimer;
                    satuan_sekunder.value = data[0].SatSekunder;
                    satuan_tritier.value = data[0].Nama_satuan;
                    funcBeratStandard(kode_barang.value);
                    funcKolomBeratStandard();
                    funcTampilInv(kode_barang.value);
                });
            qty_pesan.focus();
        }
    });

    list_noSP.addEventListener("click", function (event) {
        event.preventDefault();
        no_spSelect.style.display = "block";
        no_spSelect.focus();
        no_spText.style.display = "none";
    });

    no_spSelect.addEventListener("change", function () {
        // console.log(this.selectedIndex);
        if (this.selectedIndex !== 0) {
            this.setCustomValidity("Tekan Enter!");
            this.reportValidity();
        }
    });

    no_spSelect.addEventListener("keypress", function (event) {
        if (event.key == "Enter") {
            event.preventDefault();
            if (this.selectedIndex !== 0) {
                no_spText.value = this.value;
                this.disabled = true;
                const enterEvent = new KeyboardEvent("keypress", {
                    key: "Enter",
                });
                no_spText.dispatchEvent(enterEvent);
            }
        }
    });

    no_spText.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            // console.log(no_spText.value);
            // alert('Kode barang dienter');
            fetch("/editSP/" + no_spText.value)
                .then((response) => response.json())
                .then((data) => {
                    // console.log(data);
                    for (let key in data[0][0]) {
                        if (
                            (data[0][0].hasOwnProperty(key) &&
                                data[0][0][key] === null) ||
                            (data[0][0].hasOwnProperty(key) &&
                                data[0][0][key] === "null")
                        ) {
                            data[0][0][key] = "";
                        }
                    }
                    funcHeaderDisabled(false);
                    no_spText.readOnly = true;

                    // console.log(data[0][0].Tgl_Pesan.substr(0, 10));
                    tgl_pesan.value = data[0][0].Tgl_Pesan.substr(0, 10);
                    const optionJenisSp = jenis_sp.options;
                    for (let i = 0; i < optionJenisSp.length; i++) {
                        const option = optionJenisSp[i];
                        if (option.value === data[0][0].IDJnsSuratPesanan) {
                            option.selected = true;
                            break;
                        }
                    }
                    const optionCustomer = list_customer.options;
                    for (let i = 0; i < optionCustomer.length; i++) {
                        const option = optionCustomer[i];
                        if (option.value === data[0][0].IDCust) {
                            option.selected = true;
                            break;
                        }
                    }
                    no_po.value = data[0][0].NO_PO;
                    tgl_po.value = data[0][0].Tgl_PO.substr(0, 10);
                    no_pi.value = data[0][0].NO_PI;
                    const optionSales = list_sales.options;
                    for (let i = 0; i < optionSales.length; i++) {
                        const option = optionSales[i];
                        if (option.value === data[0][0].IDSales) {
                            option.selected = true;
                            break;
                        }
                    }
                    mata_uang.value = data[0][0].IDMataUang;
                    const optionJenisBayar = jenis_bayar.options;
                    for (let i = 0; i < optionJenisBayar.length; i++) {
                        const option = optionJenisBayar[i];
                        if (option.value === data[0][0].IDPembayaran) {
                            option.selected = true;
                            break;
                        }
                    }
                    syarat_bayar.value = data[0][0].SyaratBayar;
                    let JnsFakturPjk = data[0][0].JnsFakturPjk;
                    if (JnsFakturPjk == 0) {
                        faktur_pjkBiasa.checked = true;
                    } else {
                        faktur_pjkSederhana.checked = true;
                    }
                    keterangan.value = data[0][0].Ket;

                    for (let i = 0; i < data[1].length; i++) {
                        const arraydata = [
                            data[1][i].NamaBarang,
                            data[1][i].IDBarang,
                            formatangka(parseFloat(data[1][i].HargaSatuan)),
                            formatangka(parseFloat(data[1][i].Qty)),
                            data[1][i].Satuan,
                            data[1][i].TglRencanaKirim.substr(0, 10),
                            data[1][i].PPN,
                            formatangka(parseFloat(data[1][i].BERAT_KARUNG3)),
                            formatangka(parseFloat(data[1][i].INDEX_KARUNG)),
                            formatangka(parseFloat(data[1][i].HARGA_KARUNG)),
                            formatangka(parseFloat(data[1][i].BERAT_INNER3)),
                            formatangka(parseFloat(data[1][i].INDEX_INNER)),
                            formatangka(parseFloat(data[1][i].HARGA_INNER)),
                            formatangka(parseFloat(data[1][i].BERAT_LAMI3)),
                            formatangka(parseFloat(data[1][i].INDEX_LAMI)),
                            formatangka(parseFloat(data[1][i].HARGA_LAMI)),
                            formatangka(parseFloat(data[1][i].BERAT_OPP3)),
                            formatangka(parseFloat(data[1][i].INDEX_OPP)),
                            formatangka(parseFloat(data[1][i].HARGA_OPP)),
                            formatangka(parseFloat(data[1][i].BERAT_KERTAS3)),
                            formatangka(parseFloat(data[1][i].INDEX_KERTAS)),
                            formatangka(parseFloat(data[1][i].HARGA_KERTAS)),
                            formatangka(parseFloat(data[1][i].HARGA_LAIN2)),
                            formatangka(parseFloat(data[1][i].BERAT_TOTAL3)),
                            formatangka(parseFloat(data[1][i].HARGA_TOTAL)),
                            formatangka(parseFloat(data[1][i].BERAT_KARUNG)),
                            formatangka(parseFloat(data[1][i].BERAT_INNER)),
                            formatangka(parseFloat(data[1][i].BERAT_LAMI)),
                            formatangka(parseFloat(data[1][i].BERAT_OPP)),
                            formatangka(
                                parseFloat(data[1][i].BERAT_CONDUCTIVE)
                            ),
                            formatangka(parseFloat(data[1][i].BERAT_TOTAL)),
                            data[1][i].IDJnsBarang,
                            data[1][i].IDPesanan,
                        ];
                        // Insert array into a new row
                        funcInsertRow(arraydata);
                    }
                });

            tgl_pesan.focus();
            div_tabelSuratPesanan.classList.toggle("disabled");
            div_detailSuratPesanan.classList.toggle("disabled");
            div_beratStandard.classList.toggle("disabled");
            div_saldoInventory.classList.toggle("disabled");
            if (proses == 3) {
                isi_button.focus();
            }
        }
    });

    satuan_jual.addEventListener("change", function () {
        funcTampilBeratStandardKGM();
    });

    add_button.addEventListener("click", function (event) {
        event.preventDefault();
        if (kode_barang.value === "") {
            alert("Tidak ada barang yang dimasukan");
            return;
        } else if (
            jenis_brg.selectedIndex === -1 ||
            jenis_brg.selectedIndex === 0
        ) {
            alert("Pilih jenis barang!");
            jenis_brg.focus();
            return;
        } else if (total_cost.value <= 0) {
            alert("Berat standard harap diisi!");
            berat_karung.focus();
            return;
        } else if (qty_pesan.value <= 0) {
            alert("Quantity pesan harap diisi!");
            qty_pesan.focus();
            return;
        } else if (harga_satuan.value < 0 || harga_satuan.value == "") {
            alert("Harga satuan harap diisi");
            harga_satuan.focus();
            return;
        }
        const arraydata = [
            nama_barang.options[nama_barang.selectedIndex].text,
            kode_barang.value,
            formatangka(parseFloat(harga_satuan.value)),
            formatangka(parseFloat(qty_pesan.value)),
            "",
            satuan_jual.options[satuan_jual.selectedIndex].text,
            rencana_kirim.value,
            "",
            ppn.value,
            formatangka(parseFloat(berat_karung.value)),
            formatangka(parseFloat(index_karung.value)),
            formatangka(parseFloat(berat_indexKarung.value)),
            formatangka(parseFloat(berat_inner.value)),
            formatangka(parseFloat(index_inner.value)),
            formatangka(parseFloat(berat_indexInner.value)),
            formatangka(parseFloat(berat_lami.value)),
            formatangka(parseFloat(index_lami.value)),
            formatangka(parseFloat(berat_indexLami.value)),
            formatangka(parseFloat(berat_opp.value)),
            formatangka(parseFloat(index_opp.value)),
            formatangka(parseFloat(berat_indexOpp.value)),
            formatangka(parseFloat(berat_kertas.value)),
            formatangka(parseFloat(index_kertas.value)),
            formatangka(parseFloat(berat_indexKertas.value)),
            formatangka(parseFloat(biaya_lain.value)),
            formatangka(parseFloat(berat_standardTotal.value)),
            formatangka(parseFloat(total_cost.value)),
            formatangka(parseFloat(berat_karungMeter.value)),
            formatangka(parseFloat(berat_innerMeter.value)),
            formatangka(parseFloat(berat_lamiMeter.value)),
            formatangka(parseFloat(berat_oppMeter.value)),
            formatangka(parseFloat(berat_kertasMeter.value)),
            formatangka(parseFloat(berat_standardTotalMeter.value)),
            jenis_brg.value,
            "",
            "",
        ];
        // Insert array into a new row
        funcInsertRow(arraydata);
        funcClearInputBarang();
        jenis_brg.selectedIndex = 0;
        kategori_utama.selectedIndex = 0;
        kategori.innerHTML = "";
        kategori.disabled = false;
        sub_kategori.innerHTML = "";
        sub_kategori.disabled = false;
        nama_barang.innerHTML = "";
        nama_barang.disabled = false;
        enter_kodeBarang.style.display = "none";
        qty_pesan.value = "";
        harga_satuan.value = "";
        // jenisBarang.focus();
        let confirmation = confirm("Apakah ingin menambah barang?");

        if (confirmation) {
            jenis_brg.focus();
        } else {
            isi_button.focus();
        }
    });

    update_button.addEventListener("click", function (event) {
        event.preventDefault();
        let selectedRow = $("#list_view tbody tr.selected");

        if (selectedRow.length > 0) {
            let table = $("#list_view").DataTable();
            let rowData = table.row(selectedRow).data();

            // Update the values in the rowData array
            rowData[0] = nama_barang.options[nama_barang.selectedIndex].text;
            rowData[1] = kode_barang.value;
            rowData[2] = numeral(parseFloat(harga_satuan.value)).format("0.00000"); //prettier-ignore
            rowData[3] = numeral(parseFloat(qty_pesan.value)).format("0.00"); // Adjust format as needed
            rowData[4] = "";
            rowData[5] = satuan_jual.options[satuan_jual.selectedIndex].text;
            rowData[6] = rencana_kirim.value;
            rowData[7] = lunas.value;
            rowData[8] = "EXCLUDE";
            rowData[9] = numeral(parseFloat(berat_karung.value)).format("0.00");
            rowData[10] = numeral(parseFloat(index_karung.value)).format(
                "0.00"
            );
            rowData[11] = numeral(parseFloat(berat_indexKarung.value)).format("0.00"); //prettier-ignore
            rowData[12] = numeral(parseFloat(berat_inner.value)).format("0.00");
            rowData[13] = numeral(parseFloat(index_inner.value)).format("0.00");
            rowData[14] = numeral(parseFloat(berat_indexInner.value)).format("0.00"); //prettier-ignore
            rowData[15] = numeral(parseFloat(berat_lami.value)).format("0.00");
            rowData[16] = numeral(parseFloat(index_lami.value)).format("0.00");
            rowData[17] = numeral(parseFloat(berat_indexLami.value)).format("0.00"); //prettier-ignore
            rowData[18] = numeral(parseFloat(berat_opp.value)).format("0.00");
            rowData[19] = numeral(parseFloat(index_opp.value)).format("0.00");
            rowData[20] = numeral(parseFloat(berat_indexOpp.value)).format("0.00"); //prettier-ignore
            rowData[21] = numeral(parseFloat(berat_kertas.value)).format("0.00"); //prettier-ignore
            rowData[22] = numeral(parseFloat(index_kertas.value)).format("0.00"); //prettier-ignore
            rowData[23] = numeral(parseFloat(berat_indexKertas.value)).format("0.00"); //prettier-ignore
            rowData[24] = numeral(parseFloat(biaya_lain.value)).format("0.00");
            rowData[25] = numeral(parseFloat(berat_standardTotal.value)).format("0.00"); //prettier-ignore
            rowData[26] = numeral(parseFloat(total_cost.value)).format("0.00");
            rowData[27] = numeral(
                !isNaN(parseFloat(berat_karungMeter.value))
                    ? parseFloat(berat_karungMeter.value)
                    : 0
            ).format("0.00");
            rowData[28] = numeral(
                !isNaN(parseFloat(berat_innerMeter.value))
                    ? parseFloat(berat_innerMeter.value)
                    : 0
            ).format("0.00");
            rowData[29] = numeral(
                !isNaN(parseFloat(berat_lamiMeter.value))
                    ? parseFloat(berat_lamiMeter.value)
                    : 0
            ).format("0.00");
            rowData[30] = numeral(
                !isNaN(parseFloat(berat_oppMeter.value))
                    ? parseFloat(berat_oppMeter.value)
                    : 0
            ).format("0.00");
            rowData[31] = numeral(
                !isNaN(parseFloat(berat_kertasMeter.value))
                    ? parseFloat(berat_kertasMeter.value)
                    : 0
            ).format("0.00");
            rowData[32] = numeral(
                !isNaN(parseFloat(berat_standardTotalMeter.value))
                    ? parseFloat(berat_standardTotalMeter.value)
                    : 0
            ).format("0.00");
            rowData[33] = jenis_brg.value;
            rowData[35] = informasi_tambahan.value;
            console.log(rowData);

            // Update the data in the DataTable
            table.row(selectedRow).data(rowData).draw();
            // remove highlight from selected row
            selectedRow.toggleClass("selected");
            // clear input fields
            funcClearInputBarang();
            jenis_brg.selectedIndex = 0;
            kategori_utama.selectedIndex = 0;
            kategori.innerHTML = "";
            kategori.disabled = false;
            sub_kategori.innerHTML = "";
            sub_kategori.disabled = false;
            nama_barang.innerHTML = "";
            nama_barang.disabled = false;
            enter_kodeBarang.style.display = "none";
            qty_pesan.value = "";
            harga_satuan.value = "";
            jenis_brg.focus();
            // Update the table display
            $("#list_view").DataTable().draw();
            div_beratStandardMeter.style.visibility = "hidden";
            div_beratStandardMeter.disabled = false;
        }
    });

    delete_button.addEventListener("click", function (event) {
        event.preventDefault();
        let selectedRow = $("#list_view tbody tr.selected");
        console.log(selectedRow.find("td").eq(28).text() !== "");
        let table = $("#list_view").DataTable();
        if (
            createSPModalLabel.innerHTML == "Tambah Surat Pesanan" ||
            createSPModalLabel.innerHTML == "Salin Surat Pesanan"
        ) {
            if (selectedRow.length > 0) {
                let rowIndex = table.row(selectedRow).index();

                // Remove the selected row from the DataTable
                table.row(selectedRow).remove().draw();
                alert("Data sudah terhapus dari tabel!");
            } else {
                alert("Tidak ada data yang dihapus");
            }
        } else if (
            createSPModalLabel.innerHTML == "Penyesuaian Surat Pesanan"
        ) {
            if (selectedRow.length > 0) {
                if (selectedRow.find("td").eq(29).text() !== "") {
                    // console.log(input[7].value);
                    fetch(
                        "/deletedetail/" + selectedRow.find("td").eq(29).text()
                    )
                        .then((response) => response.json())
                        .then((data) => {
                            alert(data);
                        });
                    table.row(selectedRow).remove().draw();
                } else {
                    table.row(selectedRow).remove().draw();
                }
                alert("Data sudah terhapus dari tabel!");
            } else {
                alert("Tidak ada data yang dihapus");
            }
        } else if (createSPModalLabel.innerHTML == "Edit Surat Pesanan") {
            if (selectedRow.length > 0) {

                let idPesanan = selectedRow.find("td").eq(29).text().trim();

                if (idPesanan !== "") {

                    fetch("/deletedetail/" + encodeURIComponent(idPesanan))
                        .then(response => {
                            if (!response.ok) {
                                throw new Error("Gagal menghapus detail.");
                            }
                            return response.json();
                        })
                        .then(data => {
                            console.log("DELETE DETAIL:", data);
                        })
                        .catch(error => {
                            console.error(error);
                        });
                }

                table.row(selectedRow).remove().draw();

                alert("Data sudah terhapus dari tabel!");

            } else {
                alert("Tidak ada data yang dihapus");
            }
        }
        funcClearInputBarang();
        jenis_brg.selectedIndex = 0;
        kategori_utama.selectedIndex = 0;
        kategori.innerHTML = "";
        kategori.disabled = false;
        sub_kategori.innerHTML = "";
        sub_kategori.disabled = false;
        nama_barang.innerHTML = "";
        nama_barang.disabled = false;
        enter_kodeBarang.style.display = "none";
        qty_pesan.value = "";
        harga_satuan.value = "";
        jenis_brg.focus();
        div_beratStandardMeter.style.visibility = "hidden";
        div_beratStandardMeter.disabled = false;
    });

    jenis_brg.addEventListener("change", function () {
        if (ppn.value === "EXCLUDE") {
            return;
        }
        kode_barang.readOnly = false;
        kode_barang.focus();
        enter_kodeBarang.style.display = "block";
        satuan_primer.value = "";
        satuan_sekunder.value = "";
        satuan_tritier.value = "";
        satuan_jual.selectedIndex = "0";
        kategori_utama.selectedIndex = "0";
        kategori.innerHTML = "";
        sub_kategori.innerHTML = "";
        nama_barang.innerHTML = "";
    });

    //#endregion

    //#region Function

    function funcClearHeaderPesanan() {
        tgl_pesan.valueAsDate = new Date();
        jenis_sp.selectedIndex = 0;
        no_spText.value = "";
        no_spSelect.selectedIndex = 0;
        list_sales.selectedIndex = 0;
        list_customer.selectedIndex = 0;
        no_po.value = "";
        tgl_po.valueAsDate = new Date();
        no_pi.value = "";
        mata_uang.value = "";
        jenis_bayar.selectedIndex = 0;
        syarat_bayar.value = "";
        faktur_pjkBiasa.checked = true;
        keterangan.value = "";
    }

    function funcClearInputBarang() {
        jenis_brg.selectedIndex = 0;
        kategori_utama.selectedIndex = 0;
        kategori.innerHTML = "";
        sub_kategori.innerHTML = "";
        nama_barang.innerHTML = "";
        satuan_jual.selectedIndex = 0;
        qty_pesan.value = "";
        harga_satuan.value = "";
        rencana_kirim.valueAsDate = new Date();
        ppn.value = "";
        satuan_primer.value = "";
        satuan_sekunder.value = "";
        satuan_tritier.value = "";
        kode_barang.readOnly = true;
        kode_barang.value = "";
        berat_karung.value = "";
        berat_karung.readOnly = true;
        berat_inner.value = "";
        berat_inner.readOnly = true;
        berat_lami.value = "";
        berat_lami.readOnly = true;
        berat_opp.value = "";
        berat_opp.readOnly = true;
        berat_kertas.value = "";
        berat_kertas.readOnly = true;
        index_karung.value = "";
        index_karung.readOnly = true;
        index_inner.value = "";
        index_inner.readOnly = true;
        index_lami.value = "";
        index_lami.readOnly = true;
        index_opp.value = "";
        index_opp.readOnly = true;
        index_kertas.value = "";
        index_kertas.readOnly = true;
        berat_indexKarung.value = "";
        berat_indexKarung.readOnly = true;
        berat_indexInner.value = "";
        berat_indexInner.readOnly = true;
        berat_indexLami.value = "";
        berat_indexLami.readOnly = true;
        berat_indexOpp.value = "";
        berat_indexOpp.readOnly = true;
        berat_indexKertas.value = "";
        berat_indexKertas.readOnly = true;
        biaya_lain.value = "";
        biaya_lain.readOnly = true;
        total_cost.value = "";
        berat_standardTotal.value = "";
        berat_innerMeter.value = "";
        berat_karungMeter.value = "";
        berat_kertasMeter.value = "";
        berat_lamiMeter.value = "";
        berat_oppMeter.value = "";
        table_saldoInventory.clear().draw();
        div_beratStandardMeter.style.visibility = "hidden";
        lunas.value = "";
        informasi_tambahan.value = "";
    }

    function funcHeaderDisabled(bool) {
        tgl_pesan.readOnly = bool;
        jenis_sp.disabled = bool;
        list_customer.disabled = bool;
        no_po.readOnly = bool;
        no_pi.readOnly = bool;
        tgl_po.readOnly = bool;
        list_sales.disabled = bool;
        mata_uang.readOnly = bool;
        jenis_bayar.disabled = bool;
        syarat_bayar.readOnly = bool;
        keterangan.readOnly = bool;
        faktur_pjkBiasa.disabled = bool;
        faktur_pjkSederhana.disabled = bool;
    }

    function funcInsertRow(array) {
        // console.log(array);

        let isDataInTable = false;
        const table = $("#list_view").DataTable();
        // console.log(table.rows.length);
        if (table.data().length > 0) {
            table.rows().every(function () {
                const rowData = this.data();
                const columnValue = rowData[1]; // Assuming you want to compare the second column

                // Compare the column value with your desired value
                if (columnValue === kode_barang.value) {
                    // Perform your desired action here
                    isDataInTable = true;
                }
            });
        }
        // table.clear();
        if (isDataInTable) {
            alert("Data barang sudah ada");
            table_listView.focus();
        } else {
            table.row.add(array);
            table.draw();
            $("#list_view tbody").off("click", "tr");
            $("#list_view tbody").on("click", "tr", function () {
                let checkSelectedRows = $("#list_view tbody tr.selected");

                if (checkSelectedRows.length > 0) {
                    // Remove "selected" class from previously selected rows
                    checkSelectedRows.removeClass("selected");
                }
                $(this).toggleClass("selected");
                let selectedRows = table.rows(".selected").data().toArray();
                // console.log(selectedRows);
                qty_pesan.value = parseFloat(
                    selectedRows[0][3].replace(/,/g, "")
                );
                harga_satuan.value = parseFloat(
                    selectedRows[0][2].replace(/,/g, "")
                );
                ppn.value = selectedRows[0][7];
                satuan_jual.selectedIndex = 0;
                for (let i = 0; i < satuan_jual.length; i++) {
                    // console.log(satuanJual.selectedIndex);
                    satuan_jual.selectedIndex += 1;
                    if (
                        satuan_jual.options[satuan_jual.selectedIndex].text ===
                        selectedRows[0][5].trim()
                    ) {
                        break;
                    }
                }
                jenis_brg.value = selectedRows[0][33];
                rencana_kirim.value = selectedRows[0][6];
                let optionNamaBarang = document.createElement("option");
                optionNamaBarang.value = selectedRows[0][1];
                optionNamaBarang.text = selectedRows[0][0];
                nama_barang.appendChild(optionNamaBarang);
                kode_barang.value = selectedRows[0][1];
                kode_barang.readOnly = false;
                berat_karung.readOnly = false;
                berat_inner.readOnly = false;
                berat_lami.readOnly = false;
                berat_opp.readOnly = false;
                berat_kertas.readOnly = false;
                index_karung.readOnly = false;
                index_inner.readOnly = false;
                index_lami.readOnly = false;
                index_opp.readOnly = false;
                index_kertas.readOnly = false;
                biaya_lain.readOnly = false;
                lunas.value = selectedRows[0][7];
                ppn.value = selectedRows[0][8];
                berat_karung.value = parseFloat(
                    selectedRows[0][9].replace(/,/g, "")
                );
                index_karung.value = parseFloat(
                    selectedRows[0][10].replace(/,/g, "")
                );
                berat_indexKarung.value = parseFloat(
                    selectedRows[0][11].replace(/,/g, "")
                );
                berat_inner.value = parseFloat(
                    selectedRows[0][12].replace(/,/g, "")
                );
                index_inner.value = parseFloat(
                    selectedRows[0][13].replace(/,/g, "")
                );
                berat_indexInner.value = parseFloat(
                    selectedRows[0][14].replace(/,/g, "")
                );
                berat_lami.value = parseFloat(
                    selectedRows[0][15].replace(/,/g, "")
                );
                index_lami.value = parseFloat(
                    selectedRows[0][16].replace(/,/g, "")
                );
                berat_indexLami.value = parseFloat(
                    selectedRows[0][17].replace(/,/g, "")
                );
                berat_opp.value = parseFloat(
                    selectedRows[0][18].replace(/,/g, "")
                );
                index_opp.value = parseFloat(
                    selectedRows[0][19].replace(/,/g, "")
                );
                berat_indexOpp.value = parseFloat(
                    selectedRows[0][20].replace(/,/g, "")
                );
                berat_kertas.value = parseFloat(
                    selectedRows[0][21].replace(/,/g, "")
                );
                index_kertas.value = parseFloat(
                    selectedRows[0][22].replace(/,/g, "")
                );
                berat_indexKertas.value = parseFloat(
                    selectedRows[0][23].replace(/,/g, "")
                );
                biaya_lain.value = parseFloat(
                    selectedRows[0][24].replace(/,/g, "")
                );
                berat_standardTotal.value = parseFloat(
                    selectedRows[0][25].replace(/,/g, "")
                );
                total_cost.value = parseFloat(
                    selectedRows[0][26].replace(/,/g, "")
                );
                berat_karungMeter.value = parseFloat(
                    selectedRows[0][27].replace(/,/g, "")
                );
                berat_innerMeter.value = parseFloat(
                    selectedRows[0][28].replace(/,/g, "")
                );
                berat_lamiMeter.value = parseFloat(
                    selectedRows[0][29].replace(/,/g, "")
                );
                berat_oppMeter.value = parseFloat(
                    selectedRows[0][30].replace(/,/g, "")
                );
                berat_kertasMeter.value = parseFloat(
                    selectedRows[0][31].replace(/,/g, "")
                );
                berat_standardTotalMeter.value = parseFloat(
                    selectedRows[0][32].replace(/,/g, "")
                );
                informasi_tambahan.value = selectedRows[0][35];
                funcDisplayDataBrg(selectedRows[0][1]);
                funcTampilInv(selectedRows[0][1]);
                funcKolomBeratStandard();
            });
        }
    }

    function funcDisplayDataBrg(kodeBarangParameter) {
        fetch("/displaybarang/" + kodeBarangParameter)
            .then(response => {
                if (!response.ok) {
                    throw new Error("Gagal mengambil data barang.");
                }

                return response.json();
            })
            .then(data => {

                if (!Array.isArray(data) || !data[0]) {
                    console.warn(
                        "Data barang tidak ditemukan:",
                        kodeBarangParameter
                    );
                    return;
                }

                const barang = data[0];

                let optionTagKategori = document.createElement("option");
                let optionTagSubKategori = document.createElement("option");

                const optionKategoriUtama = kategori_utama.options;

                for (let i = 0; i < optionKategoriUtama.length; i++) {

                    const option = optionKategoriUtama[i];

                    if (
                        String(option.value) ===
                        String(barang.IdKelompokUtama)
                    ) {
                        option.selected = true;
                        break;
                    }
                }

                optionTagKategori.value = barang.IdKelompok;
                optionTagKategori.text = barang.NamaKelompok;

                optionTagSubKategori.value = barang.IdCorak;
                optionTagSubKategori.text = barang.Corak;

                kategori.appendChild(optionTagKategori);
                sub_kategori.appendChild(optionTagSubKategori);

                satuan_primer.value = barang.SatuanPrimer;
                satuan_sekunder.value = barang.SatuanSekunder;
                satuan_tritier.value = barang.SatuanTritier;

                funcTampilBeratStandardKGM();

            })
            .catch(error => {
                console.error("DISPLAY BARANG ERROR:", error);
            });
    }

    function funcBeratStandard(namaBarang) {
        // console.log("kategori utama: " + kategoriUtama.value);
        // console.log('kode barang: ' + namaBarang);
        fetch("/beratstandard/" + namaBarang)
            .then((response) => response.json())
            .then((data) => {
                div_beratStandard.style.display = "flex";
                console.log(data);
                //ambil data dari database masuk ke input text
                if (Array.isArray(data) && data.length === 0) {
                    alert("Data berat standard kosong, hubungi EDP.");
                } else {
                    berat_karung.value = data[0].BERAT_KARUNG3;
                    berat_inner.value = data[0].BERAT_INNER3;
                    berat_lami.value = data[0].BERAT_LAMI3;
                    berat_opp.value = data[0].BERAT_OPP3;
                    berat_karungMeter.value = data[0].BERAT_KARUNG2;
                    berat_innerMeter.value = data[0].BERAT_INNER2;
                    berat_lamiMeter.value = data[0].BERAT_LAMI2;
                    berat_oppMeter.value = data[0].BERAT_OPP2;
                    berat_kertasMeter.value = data[0].BERAT_CONDUCTIVE2;
                    berat_standardTotalMeter.value = data[0].BERAT_TOTAL2;
                    berat_kertas.value = data[0].BERAT_KERTAS3;
                    berat_standardTotal.value = data[0].BERAT_TOTAL3;
                }
                berat_karung.readOnly = false;
                berat_inner.readOnly = false;
                berat_lami.readOnly = false;
                berat_opp.readOnly = false;
                berat_kertas.readOnly = false;
                index_karung.readOnly = false;
                index_inner.readOnly = false;
                index_lami.readOnly = false;
                index_opp.readOnly = false;
                index_kertas.readOnly = false;
                biaya_lain.readOnly = false;
                index_karung.value = 0;
                index_inner.value = 0;
                index_lami.value = 0;
                index_opp.value = 0;
                index_kertas.value = 0;
                biaya_lain.value = 0;
                berat_indexInner.value = 0;
                berat_indexKarung.value = 0;
                berat_indexLami.value = 0;
                berat_indexOpp.value = 0;
                berat_indexKertas.value = 0;
                total_cost.value = 0;
            });
    }

    function funcKolomBeratStandard() {
        [
            berat_karung,
            berat_inner,
            berat_kertas,
            berat_lami,
            berat_opp,
            index_karung,
            index_inner,
            index_kertas,
            index_lami,
            index_opp,
            biaya_lain,
            berat_karungMeter,
            berat_innerMeter,
            berat_lamiMeter,
            berat_oppMeter,
            berat_kertasMeter,
        ].forEach(function (element) {
            element.addEventListener("input", function () {
                // console.log(trigger == 0);
                berat_indexKarung.value = (
                    parseFloat(berat_karung.value) *
                    parseFloat(index_karung.value)
                ).toFixed(2);

                berat_indexInner.value = (
                    parseFloat(berat_inner.value) *
                    parseFloat(index_inner.value)
                ).toFixed(2);

                berat_indexLami.value = (
                    parseFloat(berat_lami.value) * parseFloat(index_lami.value)
                ).toFixed(2);

                berat_indexOpp.value = (
                    parseFloat(berat_opp.value) * parseFloat(index_opp.value)
                ).toFixed(2);

                berat_indexKertas.value = (
                    parseFloat(berat_kertas.value) *
                    parseFloat(index_kertas.value)
                ).toFixed(2);

                berat_standardTotal.value = (
                    parseFloat(berat_karung.value) +
                    parseFloat(berat_inner.value) +
                    parseFloat(berat_lami.value) +
                    parseFloat(berat_opp.value) +
                    parseFloat(berat_kertas.value)
                ).toFixed(2);

                total_cost.value = (
                    parseFloat(biaya_lain.value) +
                    parseFloat(berat_indexKarung.value) +
                    parseFloat(berat_indexInner.value) +
                    parseFloat(berat_indexKertas.value) +
                    parseFloat(berat_indexLami.value) +
                    parseFloat(berat_indexOpp.value)
                ).toFixed(2);

                berat_standardTotalMeter.value = (
                    parseFloat(berat_karungMeter.value) +
                    parseFloat(berat_innerMeter.value) +
                    parseFloat(berat_lamiMeter.value) +
                    parseFloat(berat_oppMeter.value) +
                    parseFloat(berat_kertasMeter.value)
                ).toFixed(2);

                if (trigger == 0) {
                    berat_karungMeter.value = parseFloat(
                        berat_karung.value
                    ).toFixed(2);
                    berat_innerMeter.value = parseFloat(
                        berat_inner.value
                    ).toFixed(2);
                    berat_lamiMeter.value = parseFloat(
                        berat_lami.value
                    ).toFixed(2);
                    berat_oppMeter.value = parseFloat(berat_opp.value).toFixed(
                        2
                    );
                    berat_kertasMeter.value = parseFloat(
                        berat_kertas.value
                    ).toFixed(2);
                    berat_standardTotalMeter.value = (
                        parseFloat(berat_karungMeter.value) +
                        parseFloat(berat_innerMeter.value) +
                        parseFloat(berat_lamiMeter.value) +
                        parseFloat(berat_oppMeter.value) +
                        parseFloat(berat_kertasMeter.value)
                    ).toFixed(2);
                }
            });
        });
    }

    function funcTampilInv(kodeBarang) {
        fetch("/saldoinventory/" + kodeBarang)
            .then((response) => response.json())
            .then((data) => {
                // console.log(data);
                const rows = data.map((item) => {
                    return [
                        item.NamaDivisi.trim(),
                        item.SaldoTritier.trim(),
                        item.satTertier.trim(),
                        item.SaldoSekunder.trim(),
                        item.satSekunder.trim(),
                        item.SaldoPrimer.trim(),
                        item.satPrimer.trim(),
                        item.NamaObjek.trim(),
                        item.NamaKelompokUtama.trim(),
                        item.NamaKelompok.trim(),
                        item.NamaSubKelompok.trim(),
                    ];
                });
                // const table = $("#table_saldoInventory").DataTable();
                table_saldoInventory.clear();
                table_saldoInventory.rows.add(rows);
                table_saldoInventory.draw();
            });
    }

    function funcDatatablesIntoInput() {
        let dataArray = [];
        dataArray = list_view.data().toArray();
        console.log(dataArray);
        // Create a hidden input element
        for (let i = 0; i < dataArray.length; i++) {
            let row = dataArray[i];
            for (let j = 0; j < dataArray[i].length; j++) {
                console.log(row[j]);
                let hiddenInput = document.createElement("input");
                hiddenInput.type = "hidden";
                hiddenInput.name = "barang" + j + "[]"; // Set the name attribute as desired
                hiddenInput.multiple = true;
                if (row[j] !== null && row[j] !== undefined) {
                    if (row[j].includes(",")) {
                        hiddenInput.value = row[j].replace(/,/g, "");
                    } else {
                        hiddenInput.value = row[j];
                    }
                } else {
                    hiddenInput.value = ""; // Set a default value when row[j] is null or undefined
                }

                // Append the hidden input to the document body or any other element
                form_suratPesanan.appendChild(hiddenInput);
            }
        }
    }

    function removeHiddenInputsWithoutToken() {
        // Select all hidden input elements
        const hiddenInputs = document
            .getElementById("form_suratPesanan")
            .querySelectorAll('input[type="hidden"]');

        hiddenInputs.forEach((input) => {
            // Check if the input does not have the name '_token'
            if (input.name !== "_token") {
                console.log(input.name + " is deleted");

                input.remove(); // Remove the input element
            }
        });
    }

    function funcTampilBeratStandardKGM() {
        if (
            satuan_jual.options[satuan_jual.selectedIndex].text !==
            satuan_sekunder.value.trim()
        ) {
            div_beratStandardMeter.style.visibility = "visible";
            trigger = 1;
        } else if (
            satuan_jual.options[satuan_jual.selectedIndex].text ==
            satuan_sekunder.value.trim()
        ) {
            div_beratStandardMeter.style.visibility = "hidden";
            trigger = 0;
        }
    }
});

checkbox_all.addEventListener("change", function () {
    const checkboxes = document.querySelectorAll(
        '#table_SP input[type="checkbox"][name="selected[]"]'
    );
    checkedRows = []; // Reset checkedRows when selecting/deselecting all

    checkboxes.forEach(function (checkbox) {
        // Set status checkbox berdasarkan checkbox_all
        checkbox.checked = checkbox_all.checked;

        if (checkbox.checked) {
            // Dapatkan data dari baris yang terhubung dengan checkbox
            let row = $(checkbox).closest("tr"); // Baris terkait checkbox
            let rowData = {
                nomorSP: checkbox.value,
                namaCustomer: row.children("td").eq(1).text(),
                namaSales: row.children("td").eq(2).text(),
                tanggalPesan: row.children("td").eq(5).text(),
            };

            // Push data baris ke array checkedRows
            checkedRows.push(rowData);
        }
    });
    console.log(row);
});

// button_submitAll.addEventListener("click", function (event) {
//     event.preventDefault();
//     let table = document.getElementById("table_SP"); // select the table element by its ID
//     let rows = table.getElementsByTagName("tr"); // get all table rows

//     for (let i = 1; i < rows.length; i++) {
//         let cells = rows[i].innerText; // get all table cells (columns) in each row
//         let nomorSP = cells.split("\t")[0]; // get the value of the "Nomor SP" column
//         // array_nomorSP.push(nomorSP);
//         let input = document.createElement("input"); // create a new input element
//         input.type = "hidden"; // set the input type to 'hidden'
//         input.name = "nomorSPs[]"; // set the input name to 'nomorSPs[]'
//         input.value = nomorSP; // set the input value to the current nomorSP value
//         form_submitAll.appendChild(input); // append the input element to the form
//     }
//     // console.log(form_submitAll);
//     form_submitAll.submit();
// });


button_submitSelected.addEventListener("click", function (event) {
    event.preventDefault();

    // Ambil semua checkbox yang dipilih
    const checkboxes = document.querySelectorAll(
        '#table_SP tbody input[name="selected[]"]:checked'
    );

    // Validasi pilihan
    if (checkboxes.length === 0) {
        Swal.fire({
            icon: "warning",
            title: "Peringatan!",
            text: "Pilih minimal 1 Surat Pesanan yang akan disetujui."
        });
        return;
    }

    // Hapus hidden input nomorSPs[] sebelumnya
    form_submitSelected.querySelectorAll(
        'input[name="nomorSPs[]"]'
    ).forEach(input => input.remove());

    // Masukkan nomor SP ke dalam form
    checkboxes.forEach(function (checkbox) {
        const input = document.createElement("input");

        input.type = "hidden";
        input.name = "nomorSPs[]";
        input.value = checkbox.value;

        form_submitSelected.appendChild(input);
    });

    // Debug data yang akan dikirim
    console.log(
        "NOMOR SP YANG DISETUJUI:",
        Array.from(checkboxes).map(cb => cb.value)
    );

    // Submit form
    HTMLFormElement.prototype.submit.call(form_submitSelected);
});

let rowDataPertama;
let rowDataArray = [];

$("#table_SP tbody").off("change", 'input[name="selected[]"]');
$("#table_SP tbody").on("change", 'input[name="selected[]"]', function () {
    let checkbox = this; // Simpan referensi ke checkbox yang berubah status
    let row = $(checkbox).closest("tr"); // Dapatkan baris terkait checkbox

    if (checkbox.checked) {
        // Hanya perbolehkan satu checkbox tercentang
        $('input[name="selected[]"]');
        // .not(checkbox).prop("checked", false);

        // Ambil data dari baris
        rowDataPertama = {
            nomorSP: checkbox.value,
            namaCustomer: row.children("td").eq(1).text(),
            namaSales: row.children("td").eq(2).text(),
            tanggalPesan: row.children("td").eq(5).text(),
        };

        // Tambahkan data baris terpilih ke array hanya jika belum ada
        if (
            !rowDataArray.some(
                (data) => data.nomorSP === rowDataPertama.nomorSP
            )
        ) {
            rowDataArray.push(rowDataPertama);
        }

        // Tampilkan data di console dan elemen form
        console.log(rowDataArray);
        console.log(rowDataPertama, checkbox);

        // Isi input form dengan data terpilih
        // rincianPembayaran.value = rowDataPertama.ID_Penagihan;
        // nilaiRincian.value = rowDataPertama.Nilai_Lunas;
        // idKodePerkiraan.value = rowDataPertama.KodePerkiraan;
    } else {
        // Jika checkbox tidak tercentang, hapus data dari array berdasarkan nomorSP
        let nomorSP = checkbox.value; // Ambil nomorSP dari baris yang terkait
        rowDataArray = rowDataArray.filter((row) => row.nomorSP !== nomorSP);

        // rincianPembayaran.value = "";
        // nilaiRincian.value = "";
        // idKodePerkiraan.value = "";

        // Tampilkan data di console setelah dihapus
        console.log(rowDataArray);
    }

    // Menampilkan rowDataArray di console
    console.log(rowDataArray);
});


$(document).on("click", ".DetailSP", function () {
    const idSuratPesanan = $(this).data("id");
    openModalPrintSP(idSuratPesanan);
});

$("#btnPrintSP").on("click", function () {

    const printContent = document.getElementById("contoh_printDiv").innerHTML;
    const printWindow = window.open("", "_blank");

    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>

            <meta charset="UTF-8">

            <title>Surat Pesanan</title>

            <link rel="stylesheet"
                  href="{{ asset('css/cetakSP.css') }}">

            <link rel="stylesheet"
                  href="{{ asset('css/cetak-sppdf.css') }}">

            <style>
                body {
                    margin: 0;
                    padding: 10px;
                    background: white;
                }

                #sales_ttdKolom,
                #manager_ttdKolom,
                #direktur_ttdKolom {
                    display: block !important;
                    width: 200px !important;
                    height: 95px !important;
                    max-width: 200px !important;
                    max-height: 95px !important;
                    object-fit: contain !important;
                }

                #sales_ttdKolom {
                    transform: translate(15px, -25px) !important;
                }

                #manager_ttdKolom {
                    transform: translate(-3px, -40px) !important;
                }

                #direktur_ttdKolom {
                    transform: none !important;
                }

                .sales-ttd-wrapper,
                .manager-ttd-wrapper,
                .direktur-ttd-wrapper {
                    width: 100%;
                    height: 90px;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: flex-end;
                    position: relative;
                }

                #nama_salesKolom,
                #manager_namaKolom,
                #direktur_namaKolom {
                    display: block !important;
                    text-align: center;
                    text-decoration: underline;
                    white-space: nowrap;
                    font-weight: bold;
                }

                @media print {

                    body {
                        padding: 0;
                    }

                    #sales_ttdKolom,
                    #manager_ttdKolom,
                    #direktur_ttdKolom {
                        display: block !important;
                        visibility: visible !important;
                    }

                }

            </style>
        </head>

        <body>
            <div id="print-area">
                ${printContent}
            </div>

            <script>
                window.onload = function () {
                    window.print();

                    window.onafterprint = function () {
                        window.close();
                    };
                };
            <\/script>

        </body>
        </html>
    `);

    printWindow.document.close();
});

$(document).on("click", "#btnClosePrintSP", function () {
    $("#modalPrintSP").modal("hide");
});

$(document).on("click", "#btnTutupPrintSP", function () {
    $("#modalPrintSP").modal("hide");
});

// ======================================================
// PRINT SURAT PESANAN EKSPOR
// ======================================================

$(document).on("click", "#btnPrintSPEkspor", function () {

    const printContent = document.getElementById(
        "contoh_printDivEkspor"
    ).outerHTML;

    const printWindow = window.open("", "_blank");

    if (!printWindow) {
        Swal.fire({
            icon: "warning",
            title: "Popup diblokir",
            text: "Izinkan popup pada browser untuk mencetak Surat Pesanan."
        });

        return;
    }

    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">

            <title>Surat Pesanan Ekspor</title>

            <link rel="stylesheet"
                href="{{ asset('css/cetakSPEksporModal.css') }}">

            <style>
                body {
                    margin: 0;
                    padding: 10px;
                    background: white;
                }
            </style>
        </head>

        <body>

            ${printContent}

            <script>
                window.onload = function () {

                    window.onafterprint = function () {
                        window.close();
                    };

                    window.focus();
                    window.print();
                };
            <\/script>

        </body>
        </html>
    `);

    printWindow.document.close();
});





async function renderPdfDocument(url, container) {

    const pdfjs = window.pdfjsLib;

    if (!pdfjs) {
        throw new Error("Library PDF.js belum berhasil dimuat.");
    }

    pdfjs.GlobalWorkerOptions.workerSrc = window.pdfJsWorkerSrc;

    const loadingTask = pdfjs.getDocument({
        url: url,
        withCredentials: true
    });

    const pdf = await loadingTask.promise;

    const containerWidth = Math.max(
        container.clientWidth - 20,
        280
    );

    // Batasi resolusi agar penggunaan memori Android tidak berlebihan.
    const outputScale = Math.min(
        window.devicePixelRatio || 1,
        2
    );

    for (
        let pageNumber = 1;
        pageNumber <= pdf.numPages;
        pageNumber++
    ) {

        const page = await pdf.getPage(pageNumber);

        const originalViewport = page.getViewport({
            scale: 1
        });

        const scale = containerWidth / originalViewport.width;

        const viewport = page.getViewport({
            scale: scale
        });

        const canvas = document.createElement("canvas");
        const context = canvas.getContext("2d");

        canvas.width = Math.ceil(viewport.width * outputScale);
        canvas.height = Math.ceil(viewport.height * outputScale);

        canvas.style.display = "block";
        canvas.style.width = "100%";
        canvas.style.height = "auto";
        canvas.style.maxWidth = "100%";
        canvas.style.marginBottom = "12px";
        canvas.style.background = "#ffffff";

        container.appendChild(canvas);

        await page.render({
            canvasContext: context,
            viewport: viewport,
            transform: outputScale !== 1
                ? [
                    outputScale,
                    0,
                    0,
                    outputScale,
                    0,
                    0
                ]
                : null
        }).promise;
    }
}


// ==========================================
// RENDER DOKUMENTASI SALES DAN PRODUKSI
// ==========================================

function renderDokumentasi(
    filesSales,
    filesProduksi,
    modalSelector
) {

    const $modalBody = $(`${modalSelector} .modal-body`);

    // Hapus panel dokumentasi sebelumnya
    $modalBody.find(".view-dokumentasi-panel").remove();

    filesSales = Array.isArray(filesSales)
        ? filesSales
        : [];

    filesProduksi = Array.isArray(filesProduksi)
        ? filesProduksi
        : [];

    // ==========================================
    // PANEL UTAMA
    // ==========================================

    const $panel = $("<div>", {
        class: "view-dokumentasi-panel"
    });

    $panel.css({
        marginTop: "25px",
        padding: "15px",
        background: "#f5f5f5",
        borderRadius: "6px"
    });

    const $title = $("<h5>", {
        text: "Dokumentasi Surat Pesanan"
    });

    $panel.append($title);

    // Panel harus dimasukkan dahulu agar ukuran PDF viewer dapat dihitung.
    $modalBody.append($panel);

    // ==========================================
    // FUNGSI RENDER KELOMPOK
    // ==========================================

    function renderKelompokDokumentasi(judul, files) {

        const $group = $("<div>");

        $group.css({
            marginTop: "25px",
            padding: "15px",
            background: "#ffffff",
            border: "1px solid #dddddd",
            borderRadius: "5px"
        });

        const $groupTitle = $("<h6>", {
            text: judul
        });

        $groupTitle.css({
            fontSize: "17px",
            fontWeight: "bold",
            marginBottom: "15px",
            color: "#222"
        });

        $group.append($groupTitle);

        // ======================================
        // KOSONG
        // ======================================

        if (files.length === 0) {

            const $empty = $("<div>", {
                class: "view-dokumentasi-empty",
                text: "Tidak ada " + judul + "."
            });

            $group.append($empty);

            $panel.append($group);

            return;
        }

        // ======================================
        // LOOP FILE
        // ======================================

        files.forEach(function (file, index) {

            if (!file || !file.mime) {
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
                if (!file.url) {
                    return;
                }

                const $viewer = $("<div>", {
                    class: "pdfjs-viewer"
                });

                $viewer.css({
                    width: "100%",
                    maxHeight: "80vh",
                    overflowY: "auto",
                    overflowX: "hidden",
                    background: "#dddddd",
                    padding: "10px",
                    boxSizing: "border-box"
                });

                $item.append($viewer);

                $group.append($item);

                renderPdfDocument(
                    file.url,
                    $viewer[0]
                ).catch(function (error) {

                    console.error(
                        "GAGAL MERENDER PDF:",
                        error
                    );

                    $viewer.empty().append(
                        $("<div>", {
                            class: "alert alert-danger",
                            text: "Dokumentasi PDF gagal ditampilkan."
                        })
                    );

                });

            }

            // ==================================
            // GAMBAR
            // ==================================

            else if (mime.startsWith("image/")) {
                if (!file.data) {
                    return;
                }

                const $image = $("<img>", {
                    alt: file.nama || judul + " " + (index + 1),
                    loading: "lazy"
                });

                $image.attr("src", file.data);

                $image.css({
                    width: "100%",
                    height: "auto",
                    objectFit: "contain"
                });

                $item.append($image);

                $group.append($item);
            }

        });

        $panel.append($group);
    }

    // ==========================================
    // TAMPILKAN DOKUMENTASI SALES
    // ==========================================

    renderKelompokDokumentasi(
        "Dokumentasi Sales",
        filesSales
    );

    // ==========================================
    // TAMPILKAN DOKUMENTASI PRODUKSI
    // ==========================================

    renderKelompokDokumentasi(
        "Dokumentasi Produksi",
        filesProduksi
    );

    $modalBody.scrollTop(0);
}

    // ======================================================
    // GLOBAL FUNCTION COUNTER REV
    // ======================================================

    function formatLabelCounterRev(counterRev) {

        const rev = parseInt(counterRev, 10);

        if (rev === 0) {
            return "REV-00";
        }

        return "REV-" + String(rev).padStart(2, "0");
    }


    function isiDropdownCounterRev(
        revisions,
        selectedRev,
        idSuratPesanan
    ) {

        const selectors = [
            "#selectCounterRevPrintSP",
            "#selectCounterRevPrintSPEkspor"
        ];

        selectors.forEach(function (selector) {

            const $select = $(selector);

            $select.empty();

            revisions.forEach(function (item) {

                const counterRev = Number(item.CounterRev);

                $select.append(
                    $("<option>", {
                        value: counterRev,
                        text: formatLabelCounterRev(counterRev)
                    })
                );

            });

            $select
                .val(String(selectedRev))
                .attr("data-id-sp", idSuratPesanan)
                .prop("disabled", false);

        });
    }

    // ======================================================
    // HIGHLIGHT PERUBAHAN ANTAR REVISI
    // ======================================================

    function pasangStyleHighlightRevisi() {

        if (document.getElementById("spRevisionDiffStyle")) {
            return;
        }

        $("head").append(`
            <style id="spRevisionDiffStyle">

                .sp-diff-changed {
                    background-color: #ffee00 !important;
                    box-shadow: inset 0 0 0 1px #ffffff !important;
                }

                #table_sp_print_body tr.sp-diff-added td,
                #table_sp_ekspor_body tr.sp-diff-added td {
                    background-color: #d4edda !important;
                    box-shadow: inset 0 0 0 1px #28a745 !important;
                }

                #table_sp_print_body tr.sp-diff-removed td,
                #table_sp_ekspor_body tr.sp-diff-removed td {
                    background-color: #f8d7da !important;
                    color: #721c24 !important;
                    text-decoration: line-through;
                }

                .sp-diff-legend {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: center;
                    gap: 14px;
                    padding: 7px 12px;
                    margin-bottom: 12px;
                    background: #ffffff;
                    border: 1px solid #dee2e6;
                    border-radius: 4px;
                    font-size: 12px;
                }

                .sp-diff-legend-item {
                    display: inline-flex;
                    align-items: center;
                    gap: 5px;
                }

                .sp-diff-swatch {
                    display: inline-block;
                    width: 15px;
                    height: 15px;
                    border: 1px solid rgba(0,0,0,.15);
                    border-radius: 3px;
                }

                .sp-diff-swatch.changed {
                    background: #fff3cd;
                }

                .sp-diff-swatch.added {
                    background: #d4edda;
                }

                .sp-diff-swatch.removed {
                    background: #f8d7da;
                }

                @media print {
                    .sp-diff-legend {
                        display: none !important;
                    }
                }

            </style>
        `);
    }


    function bersihkanHighlightRevisi(modalSelector) {
        const $modal = $(modalSelector);

        $modal.find(".sp-diff-changed, .sp-diff-added, .sp-diff-removed")
            .removeClass("sp-diff-changed sp-diff-added sp-diff-removed")
            .removeAttr("title");

        $modal.find("tr.sp-diff-removed").remove();
        $modal.find(".sp-diff-legend").remove();
    }


    function tampilkanLegendaHighlight(modalSelector) {

        pasangStyleHighlightRevisi();

        const $body = $(modalSelector).find(".modal-body").first();

        if ($body.find(".sp-diff-legend").length) {
            return;
        }

        // $body.prepend(`
        //     <div class="sp-diff-legend">

        //         <span class="sp-diff-legend-item">
        //             <span class="sp-diff-swatch changed"></span>
        //             Berubah
        //         </span>

        //         <span class="sp-diff-legend-item">
        //             <span class="sp-diff-swatch added"></span>
        //             Ditambahkan
        //         </span>

        //         <span class="sp-diff-legend-item">
        //             <span class="sp-diff-swatch removed"></span>
        //             Dihapus
        //         </span>

        //         <span style="color:#666;">
        //             Dibandingkan dengan revisi sebelumnya
        //         </span>

        //     </div>
        // `);
    }


    function normalisasiNilaiDiff(value, field) {

        if (value === null || value === undefined) {
            return "";
        }

        const numericFields = [
            "JmlOrder",
            "HargaSatuan",
            "SyaratBayar"
        ];

        if (numericFields.includes(field)) {

            const number = Number(
                String(value).replace(/,/g, "").trim()
            );

            if (Number.isFinite(number)) {
                return String(number);
            }
        }

        const dateFields = [
            "Tgl_Pesan",
            "Tgl_PO",
            "TglRencanaKirim",
            "TGL_SP"
        ];

        const text = String(value)
            .replace(/\s+/g, " ")
            .trim();

        if (dateFields.includes(field)) {

            const match = text.match(/^(\d{4}-\d{2}-\d{2})/);

            if (match) {
                return match[1];
            }
        }

        return text.toLowerCase();
    }


    function nilaiBerubahDiff(currentValue, previousValue, field) {

        return normalisasiNilaiDiff(currentValue, field) !==
            normalisasiNilaiDiff(previousValue, field);
    }


    function buatPerbandinganDetail(
        currentRows,
        previousRows,
        keyFields,
        compareFields
    ) {

        const previousMap = new Map();

        function buatKey(item, index) {

            const parts = keyFields.map(function (field) {
                return String(item[field] ?? "").trim().toUpperCase();
            });

            const kosong = parts.every(function (value) {
                return value === "";
            });

            return kosong
                ? "__ROW_" + index
                : parts.join("||");
        }

        // Kelompokkan Detail versi sebelumnya.
        previousRows.forEach(function (item, index) {

            const key = buatKey(item, index);

            if (!previousMap.has(key)) {
                previousMap.set(key, []);
            }

            previousMap.get(key).push(item);

        });

        // Bandingkan Detail versi sekarang.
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

                return nilaiBerubahDiff(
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

        // Detail yang tersisa di versi lama berarti sudah dihapus.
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
    // PERBANDINGAN REVISI SP LOKAL
    // ======================================================

    function terapkanHighlightLokal(
        idSuratPesanan,
        currentResponse,
        counterRev
    ) {

        const rev = Number(counterRev || 0);

        bersihkanHighlightRevisi("#modalPrintSP");

        if (rev <= 0) {
            return;
        }

        tampilkanLegendaHighlight("#modalPrintSP");

        // Ambil versi tepat sebelumnya.
        $.ajax({

            url: "/SuratPesananManager/PrintSP",

            type: "GET",

            data: {
                idSuratPesanan: idSuratPesanan,
                counterRev: rev - 1
            },

            dataType: "json"

        }).done(function (previousResponse) {

            if (
                !previousResponse ||
                !previousResponse.success ||
                !previousResponse.header
            ) {
                console.warn("Data revisi sebelumnya tidak ditemukan.");
                return;
            }

            const currentHeader = currentResponse.header;
            const previousHeader = previousResponse.header;

            // ==============================================
            // PERBANDINGAN HEADER
            // ==============================================

            const headerFields = [
                ["#no_poKolom", "NO_PO"],
                ["#tgl_poKolom", "Tgl_PO"],
                ["#tgl_pesanKolom", "Tgl_Pesan"],
                ["#nama_customerKolom", "IDCust"],
                ["#jenis_bayarKolom", "IDPembayaran"],
                ["#syarat_bayarKolom", "SyaratBayar"],
                ["#keterangan_kolom", "Ket"],
                ["#nama_salesKolom", "IDSales"]
            ];

            headerFields.forEach(function (item) {

                tandaiHeaderBerubah(
                    item[0],
                    currentHeader[item[1]],
                    previousHeader[item[1]],
                    item[1]
                );

            });

            // ==============================================
            // PERBANDINGAN TANGGAL RENCANA KIRIM
            // ==============================================

            const currentDetails = currentResponse.details || [];
            const previousDetails = previousResponse.details || [];

            tandaiHeaderBerubah(
                "#rencana_kirimKolom",
                currentDetails[0]?.TglRencanaKirim,
                previousDetails[0]?.TglRencanaKirim,
                "TglRencanaKirim"
            );

            // ==============================================
            // PERBANDINGAN DETAIL
            // ==============================================

            const comparison = buatPerbandinganDetail(

                currentDetails,

                previousDetails,

                ["KodeBarang", "JnsBarang"],

                [
                    "JnsBarang",
                    "NamaType",
                    "JmlOrder",
                    "Satuan",
                    "HargaSatuan",
                    "TglRencanaKirim"
                ]

            );

            const $tbody = $("#table_sp_print_body");

            const $rows = $tbody.children("tr");

            comparison.current.forEach(function (diff, index) {

                const $row = $rows.eq(index);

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

                // Kolom TYPE BARANG
                if (
                    changed.includes("JnsBarang") ||
                    changed.includes("NamaType")
                ) {
                    $row.children("td").eq(1)
                        .addClass("sp-diff-changed");
                }

                // Kolom QUANTITY
                if (
                    changed.includes("JmlOrder") ||
                    changed.includes("Satuan")
                ) {
                    $row.children("td").eq(3)
                        .addClass("sp-diff-changed");
                }

                // Kolom HARGA SATUAN
                if (changed.includes("HargaSatuan")) {
                    $row.children("td").eq(4)
                        .addClass("sp-diff-changed");
                }

                if (changed.includes("TglRencanaKirim")) {
                    $row
                        .addClass("sp-diff-changed")
                        .attr(
                            "title",
                            "Tanggal rencana kirim berubah."
                        );
                }

            });

            // ==============================================
            // TAMPILKAN DETAIL YANG DIHAPUS
            // ==============================================

            if (comparison.removed.length > 0) {

                let removedHtml = "";

                comparison.removed.forEach(function (item) {

                    removedHtml += `
                        <tr class="sp-diff-removed"
                            title="Detail ini ada pada revisi sebelumnya, tetapi sudah dihapus.">

                            <td>-</td>

                            <td>
                                <b>${escapeDiffHtml(item.JnsBarang)}</b><br>
                                ${escapeDiffHtml(item.NamaType)}
                            </td>

                            <td>${escapeDiffHtml(item.KodeBarang)}</td>

                            <td>
                                ${escapeDiffHtml(item.JmlOrder)}
                                ${escapeDiffHtml(item.Satuan)}
                            </td>

                            <td style="text-align:left;">
                                ${formatHargaDiff(item.HargaSatuan)}
                            </td>

                        </tr>
                    `;

                });

                $tbody.append(removedHtml);
            }

        }).fail(function (xhr) {

            console.error(
                "GAGAL MEMBANDINGKAN REVISI LOKAL:",
                xhr.responseText
            );

        });
    }

    // ======================================================
    // PERBANDINGAN REVISI SP EKSPOR
    // ======================================================
    function terapkanHighlightEkspor(
        idSuratPesanan,
        currentData,
        counterRev
    ) {
        const rev = Number(counterRev || 0);

        bersihkanHighlightRevisi("#modalPrintSPEkspor");

        if (rev <= 0) {
            return;
        }

        // Pastikan data revisi sekarang berupa array.
        if (!Array.isArray(currentData) || currentData.length === 0) {
            console.warn("Data revisi sekarang kosong.");
            return;
        }

        const currentHeader = currentData[0];
        const currentDetails = currentData;

        tampilkanLegendaHighlight("#modalPrintSPEkspor");

        $.ajax({
            url: "/SuratPesananManager/PrintSPEkspor",
            type: "GET",
            dataType: "json",
            data: {
                idSuratPesanan: idSuratPesanan,
                counterRev: rev - 1
            }
        }).done(function (previousData) {

            console.log("REVISI SEKARANG:", currentData);
            console.log("REVISI SEBELUMNYA:", previousData);

            // Respons endpoint berupa array, bukan object.
            if (!Array.isArray(previousData) || previousData.length === 0) {
                console.warn("Data revisi sebelumnya tidak ditemukan.");
                return;
            }

            const previousHeader = previousData[0];
            const previousDetails = previousData;

            // ==================================================
            // BANDINGKAN HEADER
            // ==================================================

            const headerFields = [
                ["#exp_no_piKolom", "NO_PI"],
                ["#exp_no_poKolom", "NO_PO"],
                ["#exp_tgl_pesanKolom", "TGL_SP"],
                ["#exp_nama_customerKolom", "NamaCust"],
                ["#exp_alamat_kantorKolom", "Alamat"],
                ["#exp_nama_penerimaOrderKolom", "NamaSales"]
            ];

            headerFields.forEach(function (item) {
                tandaiHeaderBerubah(
                    item[0],
                    currentHeader[item[1]],
                    previousHeader[item[1]],
                    item[1]
                );
            });

            // ==================================================
            // BANDINGKAN REMARKS
            // ==================================================

            function pecahKeterangan(value) {
                return String(value || "")
                    .replace(/\r\n/g, "\n")
                    .split(" | ");
            }

            const currentKet = pecahKeterangan(currentHeader.Ket);
            const previousKet = pecahKeterangan(previousHeader.Ket);

            [
                ["#exp_remarks_quantityKolom", 2],
                ["#exp_remarks_packingKolom", 3],
                ["#exp_remarks_priceKolom", 4],
                ["#exp_destination_portKolom", 5]
            ].forEach(function (item) {
                tandaiHeaderBerubah(
                    item[0],
                    currentKet[item[1]] || "",
                    previousKet[item[1]] || "",
                    "Ket"
                );
            });

            // ==================================================
            // BANDINGKAN CARGO READY
            // ==================================================

            function ambilCargoReady(rows) {
                const item = rows.length
                    ? rows[rows.length - 1]
                    : null;

                const uraian = String(item?.UraianPesanan || "")
                    .replace(/\r\n/g, "\n")
                    .split(" | ");

                return uraian[4] || "";
            }

            tandaiHeaderBerubah(
                "#exp_cargo_readyKolom",
                ambilCargoReady(currentDetails),
                ambilCargoReady(previousDetails),
                "UraianPesanan"
            );

            // ==================================================
            // BANDINGKAN DETAIL BARANG
            // ==================================================

            const comparison = buatPerbandinganDetail(
                currentDetails,
                previousDetails,
                ["KodeBarang", "IDJnsBrg"],
                [
                    "UraianPesanan",
                    "JmlOrder",
                    "Satuan",
                    "HargaSatuan",
                    "KodeBarang",
                    "IDJnsBrg"
                ]
            );

            const $tbody = $("#table_sp_ekspor_body");

            const $rows = $tbody
                .children("tr")
                .not(".sp-diff-removed")
                .slice(0, currentDetails.length);

            comparison.current.forEach(function (diff, index) {

                const $row = $rows.eq(index);

                if (!$row.length) {
                    return;
                }

                // Barang baru.
                if (diff.status === "added") {
                    $row.addClass("sp-diff-added");
                    return;
                }

                if (diff.status !== "changed") {
                    return;
                }

                const changed = diff.changedFields;

                // Nama / jenis barang.
                if (
                    changed.includes("UraianPesanan") ||
                    changed.includes("IDJnsBrg")
                ) {
                    $row.children("td")
                        .slice(0, 3)
                        .addClass("sp-diff-changed");
                }

                // Quantity dan satuan.
                if (
                    changed.includes("JmlOrder") ||
                    changed.includes("Satuan")
                ) {
                    $row.children("td")
                        .eq(3)
                        .addClass("sp-diff-changed");
                }

                // Kode barang.
                if (changed.includes("KodeBarang")) {
                    $row.children("td")
                        .eq(4)
                        .addClass("sp-diff-changed");
                }

                // Harga satuan.
                if (changed.includes("HargaSatuan")) {
                    $row.children("td")
                        .eq(5)
                        .addClass("sp-diff-changed");
                }
            });

            // ==================================================
            // TAMPILKAN DETAIL YANG DIHAPUS
            // ==================================================

            if (comparison.removed.length > 0) {

                let removedHtml = "";

                comparison.removed.forEach(function (item) {

                    const uraian = String(item.UraianPesanan || "")
                        .replace(/\r\n/g, "\n")
                        .split(" | ");

                    const qty = parseInt(item.JmlOrder, 10) || 0;

                    const satuan = item.Satuan === "LBR"
                        ? "PCS"
                        : (item.Satuan || "");

                    removedHtml += `
                        <tr class="sp-diff-removed"
                            title="Detail ini ada pada revisi sebelumnya, tetapi sudah dihapus.">

                            <td>${expFormatText(uraian[5] || "-")}</td>

                            <td>${expFormatText(uraian[1] || "")}</td>

                            <td>
                                ${expFormatText(uraian[3] || "")}
                                <br><br>
                                ${expFormatText(uraian[2] || "")}
                            </td>

                            <td style="text-align:center;">
                                ${expFormatInteger(qty)}
                                ${expEscape(satuan)}
                            </td>

                            <td style="text-align:center;">
                                ${expEscape(item.KodeBarang || "")}
                            </td>

                            <td style="text-align:center;">
                                ${expFormatHargaSatuan(item.HargaSatuan)}
                            </td>
                        </tr>
                    `;
                });

                $tbody.children("tr").last().before(removedHtml);
            }

            console.log("PERBANDINGAN REVISI EKSPOR:", comparison);

        }).fail(function (xhr) {

            console.error(
                "GAGAL MEMBANDINGKAN REVISI EKSPOR:",
                xhr.responseText
            );

        });
    }



    function tandaiHeaderBerubah(selector, currentValue, previousValue, field) {

        const $element = $(selector);

        $element
            .removeClass("sp-diff-changed")
            .removeAttr("title");

        if (nilaiBerubahDiff(currentValue, previousValue, field)) {

            $element
                .addClass("sp-diff-changed")
                .attr(
                    "title",
                    "Nilai berubah dibandingkan revisi sebelumnya."
                );
        }
    }


    function escapeDiffHtml(value) {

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


    function formatHargaDiff(value) {

        return Number(value || 0).toLocaleString("en-US", {
            minimumFractionDigits: 5,
            maximumFractionDigits: 5
        });
    }

// ======================================================
// VIEW SP + DROPDOWN COUNTER REV + DOKUMENTASI
// ======================================================

function muatDokumentasiVersi(
    idSuratPesanan,
    counterRev,
    dokumentasiPath,
    modalSelector
) {

    const dokumentasiUrl = new URL(
        dokumentasiPath,
        window.location.href
    );

    dokumentasiUrl.searchParams.set(
        "id",
        idSuratPesanan
    );

    dokumentasiUrl.searchParams.set(
        "counterRev",
        String(counterRev)
    );

    return $.ajax({

        url: dokumentasiUrl.toString(),
        type: "GET",
        dataType: "text",

        headers: {
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest"
        }

    }).done(function (rawResponse) {

        let response;

        try {

            response = JSON.parse(
                String(rawResponse)
                    .replace(/^\uFEFF/, "")
                    .trim()
            );

        } catch (error) {

            console.error("DOKUMENTASI RESPONSE ERROR:", error);

            Swal.fire({
                icon: "error",
                title: "Respons Tidak Valid",
                text: "Data dokumentasi bukan JSON yang valid."
            });

            return;
        }

        if (!response.success) {

            Swal.fire({
                icon: "error",
                title: "Gagal Memuat Dokumentasi",
                text: response.message ||
                    "Gagal mengambil dokumentasi."
            });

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
            "DOKUMENTASI ERROR:",
            xhr.responseText
        );

        Swal.fire({
            icon: "error",
            title: "Gagal Memuat Dokumentasi",
            text: xhr.responseJSON?.message ||
                "Request dokumentasi gagal."
        });

    });
}


// ======================================================
// KLIK HYPERLINK NOMOR SP
// ======================================================

$(document)
    .off("click", ".btn-view-dokumentasi")
    .on("click", ".btn-view-dokumentasi", function (e) {

        e.preventDefault();

        const link = $(this);

        const idSuratPesanan = String(
            link.attr("data-id") || ""
        ).trim();

        const dokumentasiPath = String(
            link.attr("data-dokumentasi-url") || ""
        ).trim();

        if (!idSuratPesanan || !dokumentasiPath) {

            Swal.fire({
                icon: "error",
                title: "Data Tidak Lengkap",
                text: "Nomor SP atau URL dokumentasi tidak ditemukan."
            });

            return;
        }

        if (link.data("loading")) {
            return;
        }

        link.data("loading", true);

        // ==================================================
        // AMBIL DAFTAR REVISI
        // ==================================================

        $.ajax({

            url: "/SuratPesananManager/Revisi",

            type: "GET",

            data: {
                no_sp: idSuratPesanan
            },

            dataType: "json",

            success: function (response) {

                if (!response.success) {

                    Swal.fire({
                        icon: "error",
                        title: "Gagal",
                        text: response.message ||
                            "Gagal mengambil riwayat revisi SP."
                    });

                    link.data("loading", false);

                    return;
                }

                const revisions = response.revisions || [];

                if (revisions.length === 0) {

                    Swal.fire({
                        icon: "warning",
                        title: "Riwayat Revisi Kosong",
                        text: "Riwayat versi Surat Pesanan tidak ditemukan."
                    });

                    link.data("loading", false);

                    return;
                }

                // ==================================================
                // PILIH REVISI TERBARU SEBAGAI DEFAULT
                // ==================================================

                const latestCounterRev = Number(
                    response.latestCounterRev
                );

                const counterRevTersimpan = link.attr(
                    "data-counter-rev"
                );

                const counterRev = counterRevTersimpan !== undefined
                    ? Number(counterRevTersimpan)
                    : latestCounterRev;

                const revisiValid = revisions.some(function (item) {
                    return Number(item.CounterRev) === counterRev;
                });

                const counterRevAktif = revisiValid
                    ? counterRev
                    : latestCounterRev;

                // ==================================================
                // ISI DROPDOWN LOKAL DAN EKSPOR
                // ==================================================

                isiDropdownCounterRev(
                    revisions,
                    counterRevAktif,
                    idSuratPesanan
                );

                // ==================================================
                // LOAD PREVIEW BERDASARKAN COUNTER REV
                // ==================================================

                link.attr(
                    "data-counter-rev",
                    counterRevAktif
                );

                window.openModalPrintSP(

                    idSuratPesanan,

                    function (modalSelector) {

                        muatDokumentasiVersi(
                            idSuratPesanan,
                            counterRevAktif,
                            dokumentasiPath,
                            modalSelector
                        ).always(function () {

                            link.data("loading", false);

                        });

                    },

                    function () {

                        link.data("loading", false);

                    },

                    {
                        counterRev: counterRevAktif
                    }

                );

            },

            error: function (xhr) {

                console.error(
                    "RIWAYAT REVISI ERROR:",
                    xhr.responseText
                );

                Swal.fire({
                    icon: "error",
                    title: "Gagal Mengambil Revisi",
                    text: xhr.responseJSON?.message ||
                        "Riwayat revisi SP tidak dapat dimuat."
                });

                link.data("loading", false);

            }

        });

    });


// ======================================================
// GANTI VERSI SP MELALUI DROPDOWN
// ======================================================

$(document)
    .off(
        "change",
        "#selectCounterRevPrintSP, #selectCounterRevPrintSPEkspor"
    )
    .on(
        "change",
        "#selectCounterRevPrintSP, #selectCounterRevPrintSPEkspor",
        function () {

            const $select = $(this);

            const idSuratPesanan = String(
                $select.attr("data-id-sp") || ""
            ).trim();

            const counterRev = String(
                $select.val() || ""
            ).trim();

            if (!idSuratPesanan || counterRev === "") {
                return;
            }

            const link = $(".btn-view-dokumentasi").filter(function () {

                return String(
                    $(this).attr("data-id") || ""
                ).trim() === idSuratPesanan;

            }).first();

            if (link.length === 0) {
                return;
            }

            if (link.data("loading")) {
                return;
            }

            // Simpan versi yang dipilih.
            link.attr(
                "data-counter-rev",
                counterRev
            );

            // Muat ulang preview menggunakan versi terpilih.
            link.trigger("click");

        }
    );

async function buatPdfCetakSP(modalSelector) {
    if (typeof html2canvas !== "function") {
        throw new Error("Library html2canvas belum dimuat.");
    }

    if (!window.jspdf?.jsPDF) {
        throw new Error("Library jsPDF belum dimuat.");
    }

    const isExport = modalSelector === "#modalPrintSPEkspor";
    const modalId = modalSelector.replace("#", "");
    const previewId = isExport ? "contoh_printDivEkspor" : "contoh_printDiv";
    const originalPreview = document.querySelector(`${modalSelector} #${previewId}`);

    if (!originalPreview) {
        throw new Error("Template Surat Pesanan tidak ditemukan.");
    }

    // ==========================================
    // UKURAN ASLI TEMPLATE
    // JANGAN PAKSA MENJADI 200mm
    // ==========================================

    const mainContainer = originalPreview.querySelector(
        isExport
            ? ".exp-cetak-sppdf-container"
            : ".cetak-sppdf-container"
    );

    if (!mainContainer) {
        throw new Error("Container cetak SP tidak ditemukan.");
    }

    const styleWidth = parseFloat(getComputedStyle(mainContainer).width);
    const documentWidth = Math.max(styleWidth || 0, isExport ? 900 : 1000);

    if (document.fonts?.ready) {
        await document.fonts.ready;
    }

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

    clone.style.setProperty("display", "block", "important")
    clone.style.setProperty("width", `${documentWidth}px`, "important")
    clone.style.setProperty("min-width", `${documentWidth}px`, "important")
    clone.style.setProperty("max-width", `${documentWidth}px`, "important")
    clone.style.setProperty("height", "auto", "important")
    clone.style.setProperty("margin", "0", "important")
    clone.style.setProperty("padding", "0", "important")
    clone.style.setProperty("overflow", "visible", "important")


    // Salin nilai input
    const sourceInputs = originalPreview.querySelectorAll("input, textarea, select");
    const targetInputs = clone.querySelectorAll("input, textarea, select");

    sourceInputs.forEach((source, index) => {
        const target = targetInputs[index];
        if (!target) return;

        if (source.type === "checkbox" || source.type === "radio") {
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

    // Pertahankan gambar tanda tangan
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

        const rect = clone.getBoundingClientRect();
        const captureWidth = Math.ceil(Math.max(
            documentWidth,
            clone.scrollWidth,
            clone.offsetWidth,
            mainContainer.scrollWidth
        ));

        const captureHeight = Math.ceil(Math.max(
            clone.scrollHeight,
            clone.offsetHeight
        ));

        if (!captureWidth || !captureHeight) {
            throw new Error("Ukuran template tidak valid.");
        }

        console.log("DIMENSI TEMPLATE:", {
            width: captureWidth,
            height: captureHeight,
            left: rect.left,
            right: rect.right,
            documentType: isExport ? "Ekspor" : "Lokal"
        });

        // ==========================================
        // RENDER DENGAN HTML2CANVAS LANGSUNG
        // ==========================================

        const canvas = await html2canvas(clone, {
            scale: 2,
            width: captureWidth,
            height: captureHeight,
            x: 0,
            y: 0,
            windowWidth: Math.max(1400, captureWidth + 100),
            windowHeight: Math.max(captureHeight + 100, window.innerHeight),
            scrollX: 0,
            scrollY: 0,
            useCORS: true,
            allowTaint: false,
            backgroundColor: "#ffffff",
            logging: true,

            onclone: function (clonedDocument) {
                const clonedStaging = clonedDocument.getElementById("sp-pdf-staging");

                if (clonedStaging) {
                    clonedStaging.style.setProperty("opacity", "1", "important");
                    clonedStaging.style.setProperty("visibility", "visible", "important");
                    clonedStaging.style.setProperty("left", "0px", "important");
                    clonedStaging.style.setProperty("top", "0px", "important");
                    clonedStaging.style.setProperty("z-index", "999999", "important");
                }

                const clonedPreview = clonedDocument.querySelector(`#sp-pdf-staging #${previewId}`);

                if (clonedPreview) {
                    clonedPreview.style.setProperty("transform", "none", "important");
                    clonedPreview.style.setProperty("width", `${documentWidth}px`, "important");
                }
            }
        });

        if (!canvas || !canvas.width || !canvas.height) {
            throw new Error("Canvas Surat Pesanan gagal dibuat.");
        }

        console.log("HASIL CANVAS:", {
            width: canvas.width,
            height: canvas.height
        });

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

        // Hitung rasio agar seluruh canvas masuk
        const ratio = Math.min(
            availableWidth / canvas.width,
            availableHeight / canvas.height
        );

        const pdfWidth = canvas.width * ratio;
        const pdfHeight = canvas.height * ratio;
        const x = (pageWidth - pdfWidth) / 2;
        const y = margin;

        // ==========================================
        // MASUKKAN SELURUH GAMBAR KE PDF
        // ==========================================

        const imageData = canvas.toDataURL("image/jpeg", 0.98);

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

        console.log("PDF FINAL:", {
            orientation: "portrait",
            pdfWidth,
            pdfHeight,
            x,
            y
        });

        return pdf.output("blob");

    } finally {
        staging.remove();
    }
}

// ======================================================
// DOWNLOAD SP PDF + DOKUMENTASI
// ======================================================

$(document).off("click", ".btn-download-sp-dokumentasi");

$(document).on("click", ".btn-download-sp-dokumentasi",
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

        window.openModalPrintSP(
            idSuratPesanan,
            async function (modalSelector) {
                try {

                    // 1. Buat PDF dari modal SP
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

                    // 3. Kirim PDF ke Controller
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

                    // 4. Download ZIP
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
                        text: "Dokumentasi berhasil diunduh."
                    });

                } catch (error) {

                    console.error("DOWNLOAD SP ERROR:", error);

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
                console.error("GAGAL MEMUAT SP:", error);
                button.prop("disabled", false);
                button.data("loading", false);
            },
            {
                showModal: false
            }
        );
    }
);


$("#modalPrintSP, #modalPrintSPEkspor").on("hidden.bs.modal", function () {
    $(this)
        .find(".view-dokumentasi-panel")
        .remove();
});

// TUTUP MODAL EKSPOR
$(document).on("click", "#btnClosePrintSPEkspor, #btnTutupPrintSPEkspor", function () {
        $("#modalPrintSPEkspor").modal("hide");
    }
);
