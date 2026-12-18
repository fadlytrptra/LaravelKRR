//#region Document get element by id

let add_button = document.getElementById("add_button");
let cargo_ready = document.getElementById("cargo_ready");
let cargo_readySuratPesanan = document.getElementById("cargo_readySuratPesanan"); //prettier-ignore
let customer = document.getElementById("customer");
let delete_button = document.getElementById("delete_button");
let destination_port = document.getElementById("destination_port");
let div_detailSuratPesanan = document.getElementById("div_detailSuratPesanan");
let div_tabelSuratPesanan = document.getElementById("div_tabelSuratPesanan");
let edit_button = document.getElementById("edit_button");
let form_suratPesanan = document.getElementById("form_suratPesanan");
let general_specificationButton = document.getElementById("general_specificationButton"); //prettier-ignore
let general_specificationProformaInvoice = document.getElementById("general_specificationProformaInvoice"); //prettier-ignore
let general_specificationSuratPesanan = document.getElementById("general_specificationSuratPesanan"); //prettier-ignore
let hapus_button = document.getElementById("hapus_button");
let harga_satuan = document.getElementById("harga_satuan");
let isi_button = document.getElementById("isi_button");
let jenis_barang = document.getElementById("jenis_barang");
let jenis_harga = document.getElementById("jenis_harga");
let kelompok = document.getElementById("kelompok");
let kelompok_utama = document.getElementById("kelompok_utama");
let keterangan_barang = document.getElementById("keterangan_barang");
let ket_qty = document.getElementById("ket_qty");
let kode_barang = document.getElementById("kode_barang");
let kode_hs = document.getElementById("kode_hs");
let lihat_spButton = document.getElementById("lihat_spButton");
let list_view = $("#list_view").DataTable();
let lunas = document.getElementById("lunas");
let mata_uang = document.getElementById("mata_uang");
let methodForm = document.getElementById("methodForm");
let nama_barang = document.getElementById("nama_barang");
let nomor_urutCetak = document.getElementById("nomor_urutCetak");
let no_pi = document.getElementById("no_pi");
let no_po = document.getElementById("no_po");
let no_spSelect = document.getElementById("no_spSelect");
let no_spText = document.getElementById("no_spText");
let payment_terms = document.getElementById("payment_terms");
let ppn = document.getElementById("ppn");
let proses = 0;
let qty_pesan = document.getElementById("qty_pesan");
let remarks_packing = document.getElementById("remarks_packing");
let remarks_price = document.getElementById("remarks_price");
let remarks_note = document.getElementById("remarks_note");
let remarks_quantity = document.getElementById("remarks_quantity");
let rencana_kirim = document.getElementById("rencana_kirim");
let saldo_awal = document.getElementById("saldo_awal");
let sales = document.getElementById("sales");
let satuan_gudangPrimer = document.getElementById("satuan_gudangPrimer");
let satuan_gudangSekunder = document.getElementById("satuan_gudangSekunder");
let satuan_gudangTritier = document.getElementById("satuan_gudangTritier");
let satuan_jual = document.getElementById("satuan_jual");
// let satuan_jualPI = document.getElementById("satuan_jualPI");
let size_code = document.getElementById("size_code");
let sub_kelompok = document.getElementById("sub_kelompok");
let table_listView = document.getElementById("list_view");
let terkirim = document.getElementById("terkirim");
let tgl_pesan = document.getElementById("tgl_pesan");
let tgl_po = document.getElementById("tgl_po");
let update_button = document.getElementById("update_button");
let dokumentasiInput = document.getElementById("dokumentasi");
let dokumentasiList = document.getElementById("dokumentasiList");
let dokumentasiLamaList = document.getElementById("dokumentasiLamaList");
let dokumentasiProduksiInput = document.getElementById("dokumentasiProduksi");
let dokumentasiProduksiList = document.getElementById("dokumentasiProduksiList");
let dokumentasiProduksiLamaList = document.getElementById("dokumentasiProduksiLamaList");
var cekSP;
const submit_button = document.getElementById("submit_button");
const statusSPInput = document.getElementById("statusSP");


//#endregion

//#region Load Form

rencana_kirim.valueAsDate = new Date();
// tgl_pesan.valueAsDate = new Date();
// tgl_po.valueAsDate = new Date();
// Get the month, day, and year from the tgl_pesan
// let month = (rencana_kirim.valueAsDate.getMonth() + 1)
//     .toString()
//     .padStart(2, "0"); // Adding 1 because getMonth() is zero-based
// let day = rencana_kirim.valueAsDate.getDate().toString().padStart(2, "0");
// let year = rencana_kirim.valueAsDate.getFullYear();
// let formattedDate = month + "-" + day + "-" + year;
cargo_readySuratPesanan.value = formatDate(rencana_kirim.valueAsDate);
tgl_pesan.focus();
lihat_spButton.style.display = "none";
for (let i = 0; i < itemsArray.length; i++) {
    funcInsertRow(itemsArray[i], false);
}

// Tampilkan dokumentasi lama Sales
if (typeof dokumentasiLamaArray !== "undefined" && dokumentasiLamaArray.length > 0) {
    tampilkanDokumentasiLama(
        dokumentasiLamaArray,
        dokumentasiLamaList,
        "sales"
    );
}

// Tampilkan dokumentasi lama Produksi
if (
    typeof dokumentasiProduksiLamaArray !== "undefined" &&
    dokumentasiProduksiLamaArray.length > 0
) {
    tampilkanDokumentasiLama(
        dokumentasiProduksiLamaArray,
        dokumentasiProduksiLamaList,
        "produksi"
    );
}
nomor_urutCetak.value =
    Math.max(...list_view.rows().column(0).data().toArray().map(Number)) + 1;
// console.log(list_view.rows().column(0).data());
// disableInputs();

//#endregion

//#region Set Input Filter

setInputFilter(
    document.getElementById("qty_pesan"),
    function (value) {
        return /^-?\d*$/.test(value);
    },
    "Harus diisi dengan angka!",
);

setInputFilter(
    document.getElementById("harga_satuan"),
    function (value) {
        return /^-?\d*[.]?\d*$/.test(value);
    },
    "Must be a floating (real) number",
);

setInputFilter(
    document.getElementById("nomor_urutCetak"),
    function (value) {
        return /^-?\d*$/.test(value);
    },
    "Harus diisi dengan angka!",
);

//#endregion

//#region Add Event Listener

isi_button.addEventListener("click", async function (event) {
    event.preventDefault();
    if (no_spText.value.trim() !== "") {
        let no_spData = no_spText.value.replace(/\//g, ".");
        var cekSP = await cek_No_SP(no_spData); // Wait for the result of the async function
    }

    // console.log(checkInputs());
    if (checkInputs()) {
        alert('Dilarang menggunakan "|"!');
        return; //Pengecekan karakter "|" pada beberapa kolom isian untuk proses data
    }

    if (list_view.length < 0) {
        alert("Surat pesanan harus berisi barang yang dipesan!");
        kelompok_utama.focus();
        return;
    }
    // console.log(checkInputs(inputIds));

    if (proses == 0) {
        //proses isi
        enableInputs();
        hapus_button.innerHTML = "Batal";
        edit_button.style.display = "none";
        this.innerHTML = "Proses";
        tgl_pesan.focus();
        mata_uang.selectedIndex = 3;
        billing.selectedIndex = 10;
        ppn.selectedIndex = 1;
        proses = 1;
    } else if (proses == 1) {
        // console.log(cekSP);
        if (cekSP >= 1) {
            // console.log("nomor sp sudah ada!");
            alert(
                "NOMER SP SUDAH PERNAH ADA.. , KLIK JENIS SURAT PESANANNYA LAGI",
            );
            no_spText.focus();
            return;
        } else {
            funcDatatablesIntoInput();
            form_suratPesanan.submit(); //Untuk Store// Perform the action when cekSP === 0
        }
    } else if (proses == 2) {
        if (cekSP >= 1) {
            let no_spData = no_spText.value.replace(/\//g, ".");
            methodForm.value = "PUT";
            form_suratPesanan.action = "/SuratPesananEkspor/" + no_spData;
            funcDatatablesIntoInput();
            form_suratPesanan.submit(); //Untuk Update
        } else {
            alert("NOMER SP TIDAK DITEMUKAN");
            no_spText.focus();
            return;
        }
    } else if (proses == 3) {
        if (cekSP >= 1) {
            let no_spData = no_spText.value.replace(/\//g, ".");
            methodForm.value = "DELETE";
            form_suratPesanan.action = "/SuratPesananEkspor/" + no_spData;
            form_suratPesanan.submit(); //Untuk Destroy
        } else {
            alert("NOMER SP TIDAK DITEMUKAN");
            no_spText.focus();
            return;
        }
    }
});

// SAVE: StatusSP = 1
edit_button.addEventListener("click", async function (event) {
    event.preventDefault();

    if (checkInputs()) return;
    statusSPInput.value = "1";

    const result = await Swal.fire({
        title: "Simpan Penyesuaian?",
        text: "Status SP akan menjadi SAVED.",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Ya, Save",
        cancelButtonText: "Batal"
    });

    if (result.isConfirmed) {
        await prosesPenyesuaianSP();
    }
});


// SUBMIT: StatusSP = 2
submit_button.addEventListener("click", async function (event) {
    event.preventDefault();

    if (checkInputs()) return;

    statusSPInput.value = "2";

    const result = await Swal.fire({
        title: "Submit Surat Pesanan?",
        text: "Status SP akan berubah menjadi SUBMITTED.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, Submit",
        cancelButtonText: "Batal"
    });

    if (result.isConfirmed) {
        await prosesPenyesuaianSP();
    }
});


// PROSES SAVE / SUBMIT MENGGUNAKAN AJAX
async function prosesPenyesuaianSP() {
    try {
        edit_button.disabled = true;
        submit_button.disabled = true;

        // Masukkan data DataTable ke hidden input
        funcDatatablesIntoInput();

        const formData = new FormData(form_suratPesanan);

        const response = await fetch(form_suratPesanan.action, {
            method: "POST",
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            },
            body: formData
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Gagal memproses Surat Pesanan.");
        }

        await Swal.fire({
            icon: "success",
            title: "Berhasil",
            text: data.message
        });

        window.location.reload();

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "Gagal",
            text: error.message || "Terjadi kesalahan saat memproses data."
        });

    } finally {
        edit_button.disabled = false;
        submit_button.disabled = false;
    }
}
hapus_button.addEventListener("click", function (event) {
    event.preventDefault();
    if (proses == 0) {
        enableInputs();
        hapus_button.innerHTML = "Batal";
        isi_button.innerHTML = "Proses";
        edit_button.style.display = "none";
        lihat_spButton.focus();
        proses = 3; //proses hapus
    } else {
        disableInputs();
        clearDetailBarang();
        clearHeader();
        list_view.clear().draw();
        this.innerHTML = "Hapus";
        isi_button.innerHTML = "Isi";
        edit_button.style.display = "block";
        isi_button.focus();
        no_spSelect.style.display = "none";
        no_spText.style.display = "inline-block";
        proses = 0; //proses belum ada
    }
});

no_spSelect.addEventListener("change", function () {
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
            const enterEvent = new KeyboardEvent("keypress", { key: "Enter" });
            no_spText.dispatchEvent(enterEvent);
        }
    }
});

no_spText.addEventListener("keypress", function (event) {
    if (event.key === "Enter") {
        event.preventDefault();
        if (proses !== 1 && no_spText.value.trim() !== "") {
            var no_spData = no_spText.value.replace(/\//g, ".");
            fetch("/SuratPesananEkspor/" + no_spData + "/edit")
                .then((response) => response.json())
                .then((data) => {
                    console.log("DATA:", data);
                    console.log("DATA[2] DOKUMENTASI:", data[2]);
                    console.log("JUMLAH DOKUMENTASI:", data[2] ? data[2].length : 0);
                    console.log("ELEMENT DOKUMENTASI LAMA:", dokumentasiLamaList);
                    tgl_pesan.value = data[0][0].Tgl_Pesan.substr(0, 10);
                    no_po.value = data[0][0].NO_PO;
                    no_pi.value = data[0][0].NO_PI;
                    let keteranganSplit = data[0][0].Ket.split(" | ");
                    cargo_ready.value = keteranganSplit[0] ?? "";
                    payment_terms.value = keteranganSplit[1] ?? "";
                    remarks_quantity.value = keteranganSplit[2] ?? "";
                    remarks_packing.value = keteranganSplit[3] ?? "";
                    remarks_price.value = keteranganSplit[4] ?? "";
                    destination_port.value = keteranganSplit[5] ?? "";
                    remarks_note.value = keteranganSplit[6] ?? "";
                    mata_uang.selectedIndex = 0;
                    // Bersihkan penanda hapus dari SP sebelumnya.
                    form_suratPesanan.querySelectorAll(
                        'input[name="hapusDokumentasi[]"], input[name="hapusDokumentasiProduksi[]"]'
                    ).forEach(input => input.remove());
                    // Bersihkan tampilan dokumentasi lama dan baru
                    dokumentasiLamaList.innerHTML = "";
                    dokumentasiList.innerHTML = "";

                    dokumentasiProduksiLamaList.innerHTML = "";
                    dokumentasiProduksiList.innerHTML = "";

                    // Reset file yang sebelumnya dipilih
                    dokumentasiInput.value = "";
                    dokumentasiProduksiInput.value = "";

                    // Dokumentasi Sales dari response data[2]
                    if (data[2] && data[2].length > 0) {
                        tampilkanDokumentasiLama(
                            data[2],
                            dokumentasiLamaList,
                            "sales"
                        );
                    }

                    // Dokumentasi Produksi dari response data[3]
                    if (data[3] && data[3].length > 0) {
                        tampilkanDokumentasiLama(
                            data[3],
                            dokumentasiProduksiLamaList,
                            "produksi"
                        );
                    }
                    for (let i = 0; i < mata_uang.length - 1; i++) {
                        mata_uang.selectedIndex += 1;
                        if (mata_uang.value === data[0][0].IDMataUang) {
                            break;
                        }
                    }
                    customer.selectedIndex = 0;
                    for (let i = 0; i < customer.length - 1; i++) {
                        customer.selectedIndex += 1;
                        if (customer.value === data[0][0].IDCust) {
                            break;
                        }
                    }
                    sales.selectedIndex = 0;
                    for (let i = 0; i < sales.length - 1; i++) {
                        sales.selectedIndex += 1;
                        if (sales.value === data[0][0].IDSales) {
                            break;
                        }
                    }
                    billing.selectedIndex = 0;
                    for (let i = 0; i < billing.length - 1; i++) {
                        billing.selectedIndex += 1;
                        if (billing.value === data[0][0].IDBill) {
                            break;
                        }
                    }
                    jenis_harga.selectedIndex = 0;
                    for (let i = 0; i < jenis_harga.length - 1; i++) {
                        jenis_harga.selectedIndex += 1;
                        if (jenis_harga.value === data[0][0].JenisHargaBarang) {
                            break;
                        }
                    }
                    for (let i = 0; i < data[1].length; i++) {
                        let uraianPesananArray =
                            data[1][i].UraianPesanan.split(" | ");
                        console.log(data[1][i].UraianPesanan.split(" | ")[0]);
                        const arraydata = [
                            data[1][i].NamaBarang,
                            data[1][i].NamaJnsBrg,
                            formatangka(parseFloat(data[1][i].HargaSatuan)),
                            formatangka(parseFloat(data[1][i].Qty)),
                            data[1][i].Satuan,
                            data[1][i].UraianPesanan.split(" | ")[0],
                            data[1][i].UraianPesanan.split(" | ")[1],
                            data[1][i].UraianPesanan.split(" | ")[2],
                            data[1][i].TglRencanaKirim.substr(0, 10),
                            data[1][i].PPN,
                            data[1][i].IDJnsBarang,
                            data[1][i].KodeBarang,
                            data[1][i].IDBarang,
                            data[1][i].IDPesanan,
                            data[1][i].UraianPesanan.split(" | ")[3],
                        ];
                        // Insert array into a new row
                        funcInsertRow(arraydata);
                    }
                });
            tgl_pesan.focus();
            if (proses == 3) {
                isi_button.focus();
            }
            if (proses == 1) {
                no_po.focus();
            }
        }
    }
});

no_spText.addEventListener("keyup", function () {
    no_pi.value = no_spText.value;
});

general_specificationButton.addEventListener("click", function (event) {
    event.preventDefault();
    general_specificationSuratPesanan.value =
        general_specificationProformaInvoice.value;
});

rencana_kirim.addEventListener("change", function () {
    // Get the month, day, and year from the tgl_pesan
    // month = (rencana_kirim.valueAsDate.getMonth() + 1)
    //     .toString()
    //     .padStart(2, "0"); // Adding 1 because getMonth() is zero-based
    // day = rencana_kirim.valueAsDate.getDate().toString().padStart(2, "0");
    // year = rencana_kirim.valueAsDate.getFullYear();
    // formattedDate = month + "-" + day + "-" + year;
    cargo_readySuratPesanan.value = formatDate(this.valueAsDate);
});

add_button.addEventListener("click", function (event) {
    event.preventDefault();
    if (kode_barang.value == "") {
        alert("Tidak Ada Barang yang Ditambahkan!");
        kelompok_utama.focus();
        return;
    }
    if (parseFloat(qty_pesan.value) < 0 || qty_pesan.value == "") {
        alert("Koreksi jumlah barang!");
        qty_pesan.focus();
        return;
    }
    if (jenis_barang.selectedIndex === -1 || jenis_barang.selectedIndex === 0) {
        alert("Pilih jenis barang!");
        jenis_barang.focus();
        return;
    }
    if (harga_satuan.value < 0 || harga_satuan.value == "") {
        alert("Harga satuan harap diisi");
        harga_satuan.focus();
        return;
    }
    if (terkirim.value !== "") {
        alert("Untuk order baru, kolom terkirim tidak bisa terisi");
    }
    const arraydata = [
        nomor_urutCetak.value,
        nama_barang.options[nama_barang.selectedIndex].text,
        jenis_barang.options[jenis_barang.selectedIndex].text,
        formatangka(parseFloat(harga_satuan.value)),
        formatangka(parseInt(qty_pesan.value)),
        satuan_jual.options[satuan_jual.selectedIndex].text,
        // satuan_jualPI.options[satuan_jualPI.selectedIndex].text,
        general_specificationProformaInvoice.value,
        general_specificationSuratPesanan.value,
        keterangan_barang.value,
        size_code.value,
        rencana_kirim.value,
        ppn.value,
        jenis_barang.value,
        kode_barang.value,
        nama_barang.value,
        "",
        cargo_readySuratPesanan.value,
        "",
        kode_hs.value,
        "0.00",
        ket_qty.value,
    ];
    funcInsertRow(arraydata);
    clearDetailBarang();
    let confirmation = confirm("Apakah ingin menambah barang?");

    if (confirmation) {
        kelompok_utama.focus();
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
        console.log(rowData);
        // Update the values in the rowData array
        rowData[0] = nomor_urutCetak.value;
        rowData[1] = nama_barang.options[nama_barang.selectedIndex].text;
        rowData[2] = jenis_barang.options[jenis_barang.selectedIndex].text;
        rowData[3] = formatangka(parseFloat(harga_satuan.value));
        rowData[4] = formatangka(parseInt(qty_pesan.value));
        rowData[5] = satuan_jual.options[satuan_jual.selectedIndex].text;
        // rowData[6] = satuan_jualPI.options[satuan_jualPI.selectedIndex].text;
        rowData[6] = general_specificationProformaInvoice.value;
        rowData[7] = general_specificationSuratPesanan.value;
        rowData[8] = keterangan_barang.value;
        rowData[9] = size_code.value;
        rowData[10] = rencana_kirim.value;
        rowData[11] = ppn.value;
        rowData[12] = jenis_barang.value;
        rowData[13] = kode_barang.value;
        rowData[14] = nama_barang.value;
        rowData[16] = cargo_readySuratPesanan.value;
        rowData[17] = lunas.value;
        rowData[18] = kode_hs.value;
        rowData[19] = terkirim.value;
        rowData[20] = ket_qty.value;
        // Update the data in the DataTable
        table.row(selectedRow).data(rowData).draw();
        // remove highlight from selected row
        selectedRow.toggleClass("selected");
        // clear input fields
        // Update the table display
        $("#list_view").DataTable().draw();
        clearDetailBarang();
    }
});

delete_button.addEventListener("click", function (event) {
    event.preventDefault();
    proses = 2; //karena ini penyesuaian
    let selectedRow = $("#list_view tbody tr.selected");
    console.log(selectedRow.find("td").eq(16).text());
    let table = $("#list_view").DataTable();
    if (proses == 1) {
        if (selectedRow.length > 0) {
            let rowIndex = table.row(selectedRow).index();

            // Remove the selected row from the DataTable
            table.row(selectedRow).remove().draw();
            alert("Data sudah terhapus dari tabel!");
        } else {
            alert("Tidak ada data yang dihapus");
        }
    } else if (proses == 2) {
        if (selectedRow.length > 0) {
            if (selectedRow.find("td").eq(15).text() !== "") {
                // console.log(input[7].value);
                let confirmation = confirm(
                    "Anda yakin akan menghapus data ini dari server?",
                );

                if (confirmation) {
                    fetch(
                        "/deleteDetailBarangEksport/" +
                            selectedRow.find("td").eq(15).text(),
                    )
                        .then((response) => response.json())
                        .then((data) => {
                            alert(data);
                        });
                    table.row(selectedRow).remove().draw();
                } else {
                    return;
                }
            } else {
                table.row(selectedRow).remove().draw();
                alert("Data sudah terhapus dari tabel!");
            }
        } else {
            alert("Tidak ada data yang dihapus");
        }
    }
    clearDetailBarang();
});

lihat_spButton.addEventListener("click", function (event) {
    event.preventDefault();
    // console.log(proses);
    if (proses <= 1) {
        return;
    } else if (proses > 1) {
        if (no_spSelect.style.display == "inline-block") {
            no_spSelect.style.display = "none";
            no_spText.style.display = "inline-block";
            no_spText.focus();
        } else if (no_spSelect.style.display == "none") {
            no_spSelect.style.display = "inline-block";
            no_spText.style.display = "none";
            no_spSelect.focus();
        }
    }
});

kelompok_utama.addEventListener("change", function () {
    if (this.selectedIndex !== 0) {
        this.setCustomValidity("Tekan Enter!");
        this.reportValidity();
    }
});

kelompok_utama.addEventListener("keypress", function (event) {
    // console.log(event.key);
    if (event.key == "Enter") {
        event.preventDefault();
        if (this.selectedIndex !== 0) {
            fetch("/options/spekspor/kelompok/" + this.value)
                .then((response) => response.json())
                .then((data) => {
                    // console.log(data);
                    kelompok.innerHTML =
                        "<option disabled selected value>-- Pilih Kelompok --</option>";
                    data.forEach((option) => {
                        let optionTag = document.createElement("option");
                        optionTag.value = option.IdKelompok;
                        optionTag.text = option.NamaKelompok.trim();
                        kelompok.appendChild(optionTag);
                    });
                    kelompok.focus();
                });
        }
    }
    // console.log(this.value);
});

kelompok.addEventListener("change", function () {
    if (this.selectedIndex !== 0) {
        this.setCustomValidity("Tekan Enter!");
        this.reportValidity();
    }
});

kelompok.addEventListener("keypress", function (event) {
    // console.log(event.key);
    if (event.key == "Enter") {
        event.preventDefault();
        if (this.selectedIndex !== 0) {
            fetch("/options/spekspor/subKelompok/" + this.value)
                .then((response) => response.json())
                .then((data) => {
                    // console.log(data);
                    sub_kelompok.innerHTML =
                        "<option disabled selected value>-- Pilih Sub Kelompok --</option>";
                    data.forEach((option) => {
                        let optionTag = document.createElement("option");
                        optionTag.value = option.IDCorak;
                        optionTag.text = option.Corak;
                        sub_kelompok.appendChild(optionTag);
                    });
                    sub_kelompok.focus();
                });
        }
    }
});

sub_kelompok.addEventListener("change", function () {
    if (this.selectedIndex !== 0) {
        this.setCustomValidity("Tekan Enter!");
        this.reportValidity();
    }
});

sub_kelompok.addEventListener("keypress", function (event) {
    // console.log(event.key);
    if (event.key == "Enter") {
        event.preventDefault();
        if (this.selectedIndex !== 0) {
            fetch("/options/spekspor/namaBarang/" + this.value)
                .then((response) => response.json())
                .then((data) => {
                    // console.log(data);
                    nama_barang.innerHTML =
                        "<option disabled selected value>-- Pilih Nama Barang --</option>";
                    data.forEach((option) => {
                        let optionTag = document.createElement("option");
                        optionTag.value = option.IDBarang;
                        optionTag.text =
                            option.KodeBarang + " | " + option.NamaBarang;
                        nama_barang.appendChild(optionTag);
                    });
                    nama_barang.focus();
                });
        }
    }
});

nama_barang.addEventListener("change", function () {
    if (this.selectedIndex !== 0) {
        this.setCustomValidity("Tekan Enter!");
        this.reportValidity();
    }
});

nama_barang.addEventListener("keypress", function (event) {
    // console.log(event.key);
    if (event.key == "Enter") {
        event.preventDefault();
        if (this.selectedIndex !== 0) {
            IsiSatuanInv(this.value);
        }
        jenis_barang.focus();
    }
});

kode_barang.addEventListener("keypress", function (event) {
    if (event.key == "Enter") {
        event.preventDefault();
        if (this.value == "") {
            this.setCustomValidity("Tidak boleh kosong!");
            this.reportValidity();
        } else {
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
            fetch("/options/spekspor/kodeBarang/" + this.value.trim())
                .then((response) => response.json())
                .then((data) => {
                    console.log(data, data.length);
                    for (let i = 0; i < kelompok_utama.options.length; i++) {
                        const option = kelompok_utama.options[i];
                        if (option.value === data[0].IdKelompokUtama) {
                            option.selected = true;
                            break;
                        }
                    }
                    kelompok.innerHTML = "";
                    sub_kelompok.innerHTML = "";
                    nama_barang.innerHTML = "";

                    //add option kelompok sampai nama barang
                    let optionKelompok = document.createElement("option");
                    optionKelompok.value = data[0].IdKelompok;
                    optionKelompok.text = data[0].NamaKelompok;
                    kelompok.appendChild(optionKelompok);
                    let optionSubKelompok = document.createElement("option");
                    optionSubKelompok.value = data[0].IdSubkelompok;
                    optionSubKelompok.text = data[0].NamaSubKelompok;
                    sub_kelompok.appendChild(optionSubKelompok);
                    let optionNamaBarang = document.createElement("option");
                    optionNamaBarang.value = data[0].IdType;
                    optionNamaBarang.text = data[0].NamaType;
                    nama_barang.appendChild(optionNamaBarang);

                    IsiSatuanInv(nama_barang.value);
                    jenis_barang.focus();
                });
        }
    }
});

jenis_barang.addEventListener("change", function () {
    if (this.selectedIndex !== 0) {
        this.setCustomValidity("Tekan Enter!");
        this.reportValidity();
    }
});

//#endregion

//#region function-function

function enterToTab(event) {
    const target = event.target;
    const keyCode = event.keyCode || event.which;

    if (keyCode === 13) {
        event.preventDefault();
        const inputs = Array.from(
            document.querySelectorAll("input, select, textarea"),
        );
        const currentIndex = inputs.indexOf(target);

        if (currentIndex !== -1) {
            const nextIndex = currentIndex + 1;
            if (nextIndex < inputs.length) {
                inputs[nextIndex].focus();
            } else {
                // If we reached the last input field, you can also choose to focus on the first one instead
                inputs[0].focus();
            }
        }
    }
}

function disableInputs() {
    const disabledDivs = document.querySelectorAll(".toggle-group");

    disabledDivs.forEach((disabledDiv) => {
        const inputs = disabledDiv.querySelectorAll("input, select, textarea");

        inputs.forEach((input) => {
            input.disabled = true;
        });

        disabledDiv.classList.add("disabled");
    });
}

function enableInputs() {
    const disabledDivs = document.querySelectorAll(".toggle-group");

    disabledDivs.forEach((disabledDiv) => {
        const inputs = disabledDiv.querySelectorAll("input, select, textarea");

        inputs.forEach((input) => {
            input.disabled = false;
        });

        disabledDiv.classList.remove("disabled");
    });
}

async function cek_No_SP(no_sp) {
    try {
        const response = await fetch("/cekNoSPEkspor/" + no_sp);
        const data = await response.json();
        // console.log(data[0].Jumlah);
        if (data[0].Jumlah >= 1) {
            return 1;
        } else {
            return 0;
        }
    } catch (error) {
        console.error("Error fetching data:", error);
        return -1; // Handle any error case appropriately
    }
}

function containsPipe(inputString) {
    return inputString.includes("|");
}

function checkInputs() {
    let hasInvalidInput = false;
    let inputIds = [
        "payment_terms",
        "cargo_ready",
        "remarks_packing",
        "remarks_price",
        "remarks_note",
        "remarks_quantity",
    ];
    inputIds.forEach((inputId) => {
        const inputValue = document.getElementById(inputId).value;
        if (containsPipe(inputValue)) {
            hasInvalidInput = true;
            alert(`Invalid input: "${inputValue}" contains the "|" character.`);
            document.getElementById(inputId).focus();
        }
    });
    if (hasInvalidInput) {
        return true;
    } else {
        return false;
    }
}

function IsiSatuanInv(idtype) {
    fetch("/options/spekspor/isiSatuan/" + idtype)
        .then((response) => response.json())
        .then((data) => {
            // console.log(data);
            kode_barang.value = data[0].KodeBarang;
            satuan_gudangPrimer.value = data[0].satPrimer.trim();
            satuan_gudangSekunder.value = data[0].satSekunder.trim();
            satuan_gudangTritier.value = data[0].nama_satuan.trim();
            satuan_jual.selectedIndex = 0;
            if (
                kelompok_utama.value == "0406" ||
                kelompok_utama.value == "0405" ||
                kelompok_utama.value == "0700"
            ) {
                for (let i = 0; i < satuan_jual.length - 1; i++) {
                    satuan_jual.selectedIndex += 1;
                    if (
                        satuan_jual.options[satuan_jual.selectedIndex].text ===
                        satuan_gudangSekunder.value
                    ) {
                        break;
                    }
                }
            } else {
                for (let i = 0; i < satuan_jual.length - 1; i++) {
                    satuan_jual.selectedIndex += 1;
                    if (
                        satuan_jual.options[satuan_jual.selectedIndex].text ===
                        satuan_gudangPrimer.value
                    ) {
                        break;
                    }
                }
            }
        });
}


function funcInsertRow(array, showDuplicateAlert = true) {
    console.log("INSERT ROW:", array);

    const table = $("#list_view").DataTable();
    const tbody = $("#list_view tbody");

    // =====================================================
    // VALIDASI FORMAT DATA
    // =====================================================

    if (!Array.isArray(array) || array.length < 21) {
        console.error("Format data barang tidak sesuai:", array);
        return false;
    }

    // Susunan kolom:
    // 0  = Nomor Urut
    // 1  = Nama Barang
    // 2  = Jenis Barang
    // 3  = Harga Satuan
    // 4  = Qty
    // 5  = Satuan
    // 6  = General Specification PI
    // 7  = General Specification SP
    // 8  = Keterangan Barang
    // 9  = Size Code
    // 10 = Rencana Kirim
    // 11 = PPN
    // 12 = ID Jenis Barang
    // 13 = Kode Barang
    // 14 = ID Type
    // 15 = ID Pesanan
    // 16 = Cargo Ready
    // 17 = Lunas
    // 18 = Kode HS
    // 19 = TerKirim
    // 20 = Keterangan Quantity

    const kodeBarangBaru = String(array[13] ?? "").trim();

    if (kodeBarangBaru === "") {
        console.error("Kode Barang kosong:", array);
        return false;
    }

    // =====================================================
    // CEK DUPLIKAT KODE BARANG
    // =====================================================

    const dataTable = table.rows().data().toArray();

    const isDataInTable = dataTable.some(function (row) {
        const kodeBarangLama = String(row[13] ?? "").trim();

        return kodeBarangLama === kodeBarangBaru;
    });

    if (isDataInTable) {
        console.warn("Barang sudah ada di tabel:", kodeBarangBaru);

        if (showDuplicateAlert) {
            alert("Data barang sudah ada!");
            table_listView.focus();
        }

        return false;
    }

    // =====================================================
    // TAMBAHKAN DATA KE DATATABLE
    // =====================================================

    table.row.add(array).draw(false);

    // =====================================================
    // EVENT KLIK BARIS
    // Daftarkan satu handler saja agar tidak bertumpuk
    // =====================================================

    tbody
        .off("click.funcInsertRow", "tr")
        .on("click.funcInsertRow", "tr", function () {

            const selectedRow = table.row(this);
            const selectedData = selectedRow.data();

            if (!selectedData) {
                return;
            }

            // Hapus selected dari baris sebelumnya
            tbody.find("tr.selected").removeClass("selected");

            // Pilih baris yang diklik
            $(this).addClass("selected");

            const row = selectedData;

            console.log("DATA BARIS DIPILIH:", row);

            // =================================================
            // ISI DATA FORM
            // =================================================

            nomor_urutCetak.value = row[0] ?? "";

            nama_barang.value = row[14] ?? "";

            harga_satuan.value = parseFloat(
                String(row[3] ?? "0").replace(/,/g, "")
            ) || 0;

            qty_pesan.value = parseFloat(
                String(row[4] ?? "0").replace(/,/g, "")
            ) || 0;

            // =================================================
            // SATUAN
            // =================================================

            const satuanText = String(row[5] ?? "").trim();

            const satuanIndex = Array.from(satuan_jual.options)
                .findIndex(function (option) {
                    return option.text.trim() === satuanText;
                });

            satuan_jual.selectedIndex =
                satuanIndex >= 0 ? satuanIndex : 0;

            // =================================================
            // GENERAL SPECIFICATION
            // =================================================

            general_specificationProformaInvoice.value = row[6] ?? "";

            general_specificationSuratPesanan.value = row[7] ?? "";

            keterangan_barang.value = row[8] ?? "";

            size_code.value = row[9] ?? "";

            rencana_kirim.value = row[10] ?? "";

            // =================================================
            // PPN
            // =================================================

            const ppnValue = String(row[11] ?? "").trim();

            const ppnIndex = Array.from(ppn.options)
                .findIndex(function (option) {
                    return (
                        option.text.trim() === ppnValue ||
                        option.value.trim() === ppnValue
                    );
                });

            ppn.selectedIndex = ppnIndex >= 0 ? ppnIndex : 0;

            // =================================================
            // JENIS BARANG
            // =================================================

            jenis_barang.value = row[12] ?? "";

            // =================================================
            // NAMA BARANG
            // Hindari option yang sama ditambahkan berulang
            // =================================================

            const idBarang = String(row[14] ?? "");

            const namaBarangText = String(row[1] ?? "");

            let optionNamaBarang = Array.from(nama_barang.options)
                .find(function (option) {
                    return String(option.value) === idBarang;
                });

            if (!optionNamaBarang) {
                optionNamaBarang = document.createElement("option");

                optionNamaBarang.value = idBarang;
                optionNamaBarang.text = namaBarangText;

                nama_barang.appendChild(optionNamaBarang);
            }

            nama_barang.value = idBarang;

            // =================================================
            // KODE BARANG
            // =================================================

            kode_barang.value = row[13] ?? "";

            // =================================================
            // TAMPILKAN DATA BARANG
            // =================================================

            funcDisplayDataBrg(row[14]);

            // =================================================
            // DATA TAMBAHAN
            // =================================================

            cargo_readySuratPesanan.value = row[16] ?? "";

            lunas.value = row[17] ?? "";

            kode_hs.value = row[18] ?? "";

            terkirim.value = row[19] ?? "";

            ket_qty.value = row[20] ?? "";

        });

    return true;
}

function funcDisplayDataBrg(idtype) {
    // console.log(kodeBarangParameter);
    fetch("/displaybarangekspor/" + idtype)
        .then((response) => response.json())
        .then((data) => {
            // console.log(data);
            let optionTagKelompok = document.createElement("option");
            let optionTagSubKelompok = document.createElement("option");
            const optionKelompokUtama = kelompok_utama.options;

            for (let i = 0; i < optionKelompokUtama.length; i++) {
                const option = optionKelompokUtama[i];
                if (option.value === data[0].IdKelompokUtama) {
                    option.selected = true;
                    break;
                }
            }
            //disable dulu karena ndak
            // kelompok.disabled = true;
            // sub_kelompok.disabled = true;
            // nama_barang.disabled = true;
            //ngisi optionnya hehe
            optionTagKelompok.value = data[0].IdKelompok;
            optionTagKelompok.text = data[0].NamaKelompok;
            optionTagSubKelompok.value = data[0].IdSubkelompok;
            optionTagSubKelompok.text = data[0].NamaSubKelompok;
            kelompok.appendChild(optionTagKelompok);
            sub_kelompok.appendChild(optionTagSubKelompok);
            //ngisi sisanya hehe
            satuan_gudangPrimer.value = data[0].satPrimer.trim();
            satuan_gudangSekunder.value = data[0].satSekunder.trim();
            satuan_gudangTritier.value = data[0].nama_satuan.trim();
        });
}

function formatangka(objek) {
    // console.log(objek); // Output the provided number for debugging purposes

    // Check if the number has decimal places
    if (Number.isInteger(objek)) {
        return objek.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    } else {
        let parts = objek.toFixed(4).split(".");
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        return parts.join(".").replace(/\.?0+$/, "");
    }
}

function clearDetailBarang() {
    kelompok_utama.selectedIndex = 0;
    kelompok.innerHTML = "";
    sub_kelompok.innerHTML = "";
    nama_barang.innerHTML = "";
    kode_barang.value = "";
    jenis_barang.selectedIndex = 0;
    qty_pesan.value = "";
    harga_satuan.value = "";
    general_specificationProformaInvoice.value = "";
    general_specificationSuratPesanan.value = "";
    keterangan_barang.value = "";
    size_code.value = "";
    ppn.selectedIndex = 1;
    satuan_jual.selectedIndex = 0;
    // satuan_jualPI.selectedIndex = 0;
    satuan_gudangPrimer.value = "";
    satuan_gudangSekunder.value = "";
    satuan_gudangTritier.value = "";
    rencana_kirim.valueAsDate = new Date();
    cargo_readySuratPesanan.value = formatDate(rencana_kirim.valueAsDate);
    lunas.value = "";
    kode_hs.value = "";
    terkirim.value = "";
    nomor_urutCetak.value =
        Math.max(...list_view.rows().column(0).data().toArray().map(Number)) +
        1;
    ket_qty.value = "";
}

function clearHeader() {
    tgl_pesan.valueAsDate = new Date();
    no_spSelect.selectedIndex = 0;
    no_spText.value = "";
    no_pi.value = "";
    no_po.value = "";
    tgl_po.valueAsDate = new Date();
    jenis_harga.selectedIndex = 0;
    mata_uang.selectedIndex = 0;
    customer.selectedIndex = 0;
    sales.selectedIndex = 0;
    billing.selectedIndex = 0;
    cargo_ready.value = "";
    destination_port.value = "";
    payment_terms.value = "";
    remarks_quantity.value = "";
    remarks_packing.value = "";
    remarks_price.value = "";
    remarks_note.value = "";
}

function funcDatatablesIntoInput() {
    let dataArray = [];
    let value = "";

    dataArray = list_view.data().toArray();

    for (let i = 0; i < dataArray.length; i++) {
        let row = dataArray[i];

        for (let j = 0; j < dataArray[i].length; j++) {
            value = "";

            if (j === 3 || j === 4) {
                value = row[j].replace(/,/g, "").trim().replace(/\s+/g, " ");
            } else {
                value = row[j].trim().replace(/[^\S\r\n]+/g, " ");
            }

            let hiddenInput = document.createElement("input");

            hiddenInput.type = "hidden";
            hiddenInput.name = "barang" + j + "[]";
            hiddenInput.multiple = true;
            hiddenInput.value = value;

            form_suratPesanan.appendChild(hiddenInput);
        }
    }
}

function formatDate(date) {
    var day = date.getDate();
    var month = date.toLocaleString("id-ID", { month: "long" });
    var year = date.getFullYear();
    return day + " " + month + " " + year;
}

//#region Dokumentasi Sales dan Produksi

// Menampilkan dokumentasi baru yang dipilih
function tampilkanDokumentasi(input, list) {
    if (!input || !list) {
        return;
    }

    // Hapus preview file baru sebelumnya
    list.querySelectorAll(".dokumentasi-baru").forEach(function (element) {
        element.remove();
    });

    Array.from(input.files).forEach(function (file, index) {
        const item = document.createElement("div");
        item.className = "dokumentasi-item dokumentasi-baru";

        const info = document.createElement("div");
        info.className = "dokumentasi-info";

        const icon = document.createElement("img");
        icon.className = "dokumentasi-icon";

        if (file.type.startsWith("image/")) {
            icon.src = URL.createObjectURL(file);
        } else {
            icon.src =
                "data:image/svg+xml;charset=UTF-8," +
                encodeURIComponent(`
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="35"
                         height="35">
                        <rect width="35" height="35" fill="#f1f1f1"/>
                        <text x="17.5"
                              y="22"
                              text-anchor="middle"
                              font-size="12">
                            PDF
                        </text>
                    </svg>
                `);
        }

        const textWrapper = document.createElement("div");

        const name = document.createElement("span");
        name.className = "dokumentasi-name";
        name.textContent = file.name;
        name.title = file.name;

        const size = document.createElement("span");
        size.className = "dokumentasi-size";
        size.textContent = formatUkuranFile(file.size);

        textWrapper.appendChild(name);
        textWrapper.appendChild(size);

        info.appendChild(icon);
        info.appendChild(textWrapper);

        const deleteButton = document.createElement("button");
        deleteButton.type = "button";
        deleteButton.className = "dokumentasi-delete";
        deleteButton.textContent = "Hapus";

        // Hapus file berdasarkan input yang sesuai
        deleteButton.addEventListener("click", function () {
            const dataTransfer = new DataTransfer();

            Array.from(input.files).forEach(function (fileItem, i) {
                if (i !== index) {
                    dataTransfer.items.add(fileItem);
                }
            });

            input.files = dataTransfer.files;

            tampilkanDokumentasi(input, list);
        });

        item.appendChild(info);
        item.appendChild(deleteButton);

        list.appendChild(item);
    });
}

// Konversi Base64 menjadi Blob URL untuk gambar dan PDF
function buatObjectUrlDokumentasi(base64, mime) {
    const cleanBase64 = String(base64)
        .replace(/^data:[^;]+;base64,/i, "")
        .replace(/\s/g, "");

    const binary = window.atob(cleanBase64);
    const bytes = new Uint8Array(binary.length);

    for (let i = 0; i < binary.length; i++) {
        bytes[i] = binary.charCodeAt(i);
    }

    const blob = new Blob([bytes], {
        type: mime
    });

    return URL.createObjectURL(blob);
}


// Menampilkan dokumentasi lama dari database
function tampilkanDokumentasiLama(dokumentasiArray, list, jenis) {
    if (!list || !Array.isArray(dokumentasiArray)) {
        return;
    }

    list.innerHTML = "";

    dokumentasiArray.forEach(function (base64, index) {
        if (!base64) {
            return;
        }

        let mime = "application/octet-stream";

        // Deteksi MIME dari Data URL jika tersedia
        const mimeHeader = String(base64).match(
            /^data:(image\/jpeg|image\/png|image\/gif|image\/webp|application\/pdf);base64,/i
        );

        if (mimeHeader) {
            mime = mimeHeader[1].toLowerCase();

        } else {
            // Deteksi MIME dari signature Base64
            const cleanBase64 = String(base64)
                .replace(/\s/g, "");

            if (cleanBase64.startsWith("/9j/")) {
                mime = "image/jpeg";
            } else if (cleanBase64.startsWith("iVBORw0KGgo")) {
                mime = "image/png";
            } else if (cleanBase64.startsWith("R0lGOD")) {
                mime = "image/gif";
            } else if (cleanBase64.startsWith("UklGR")) {
                mime = "image/webp";
            } else if (cleanBase64.startsWith("JVBER")) {
                mime = "application/pdf";
            }
        }

        const item = document.createElement("div");
        item.className = "dokumentasi-item dokumentasi-lama";

        const preview = document.createElement("div");
        preview.className = "dokumentasi-preview";

        try {
            const fileUrl = buatObjectUrlDokumentasi(base64, mime);

            if (mime.startsWith("image/")) {

                const img = document.createElement("img");

                img.src = fileUrl;
                img.style.width = "80px";
                img.style.height = "80px";
                img.style.objectFit = "cover";
                img.style.cursor = "pointer";

                // Klik gambar untuk membuka gambar ukuran asli
                const imageLink = document.createElement("a");

                imageLink.href = fileUrl;
                imageLink.target = "_blank";
                imageLink.rel = "noopener noreferrer";

                imageLink.appendChild(img);
                preview.appendChild(imageLink);

            } else if (mime === "application/pdf") {

                const pdfLink = document.createElement("a");

                pdfLink.href = fileUrl;
                pdfLink.target = "_blank";
                pdfLink.rel = "noopener noreferrer";
                pdfLink.textContent = "Lihat PDF";

                preview.appendChild(pdfLink);

            } else {
                preview.textContent = "Format file tidak dikenali.";
            }

        } catch (error) {
            console.error(
                "GAGAL MEMBUKA DOKUMENTASI:",
                index + 1,
                error
            );

            preview.textContent = "File tidak dapat dibuka.";
        }

        const name = document.createElement("div");

        name.textContent = "Dokumentasi " + (index + 1);
        name.className = "dokumentasi-name";

        item.appendChild(preview);
        item.appendChild(name);

        // Tombol hapus dokumentasi lama
        const deleteButton = document.createElement("button");

        deleteButton.type = "button";
        deleteButton.className = "dokumentasi-delete";
        deleteButton.textContent = "Hapus";

        deleteButton.addEventListener("click", async function () {

            const result = await Swal.fire({
                title: "Hapus Dokumentasi?",
                text: "Dokumentasi ini akan dihapus ketika penyesuaian disimpan.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Ya, Hapus",
                cancelButtonText: "Batal"
            });

            if (!result.isConfirmed) {
                return;
            }

            // Tandai dokumentasi lama yang akan dihapus
            const hiddenInput = document.createElement("input");

            hiddenInput.type = "hidden";

            hiddenInput.name = jenis === "produksi"
                ? "hapusDokumentasiProduksi[]"
                : "hapusDokumentasi[]";

            hiddenInput.value = index;

            form_suratPesanan.appendChild(hiddenInput);

            // Hilangkan dokumentasi dari tampilan
            item.remove();
        });

        item.appendChild(deleteButton);
        list.appendChild(item);
    });
}

function formatUkuranFile(bytes) {
    if (bytes < 1024) {
        return bytes + " Bytes";
    }

    if (bytes < 1024 * 1024) {
        return (bytes / 1024).toFixed(2) + " KB";
    }

    return (bytes / (1024 * 1024)).toFixed(2) + " MB";
}


// Event listener dokumentasi Sales
if (dokumentasiInput) {
    dokumentasiInput.addEventListener("change", function () {
        tampilkanDokumentasi(
            dokumentasiInput,
            dokumentasiList
        );
    });
}


// Event listener dokumentasi Produksi
if (dokumentasiProduksiInput) {
    dokumentasiProduksiInput.addEventListener("change", function () {
        tampilkanDokumentasi(
            dokumentasiProduksiInput,
            dokumentasiProduksiList
        );
    });
}

//#endregion
