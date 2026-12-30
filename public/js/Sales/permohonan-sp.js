$(document).ready(function () {
    //#region Document get element by id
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
    let berat_kertas = document.getElementById("berat_kertas"); // prettier-ignore
    let berat_kertasMeter = document.getElementById("berat_kertasMeter"); // prettier-ignore
    let berat_lami = document.getElementById("berat_lami"); // prettier-ignore
    let berat_lamiMeter = document.getElementById("berat_lamiMeter"); // prettier-ignore
    let berat_opp = document.getElementById("berat_opp"); // prettier-ignore
    let berat_oppMeter = document.getElementById("berat_oppMeter"); // prettier-ignore
    let div_beratStandardMeter = document.getElementById("div_beratStandardMeter"); // prettier-ignore
    let berat_standardTotal = document.getElementById("berat_standardTotal");
    let berat_standardTotalMeter = document.getElementById("berat_standardTotalMeter"); // prettier-ignore
    let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content"); // prettier-ignore
    let biaya_lain = document.getElementById("biaya_lain");
    let delete_button = document.getElementById("delete_button");
    let div_beratStandard = document.getElementById("div_beratStandard");
    let div_detailSuratPesanan = document.getElementById("div_detailSuratPesanan"); // prettier-ignore
    let div_headerSuratPesanan = document.getElementById("div_headerSuratPesanan"); // prettier-ignore
    let div_tabelSuratPesanan = document.getElementById("div_tabelSuratPesanan"); // prettier-ignore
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
    let ketLunasInfo = document.getElementById("ketLunasInfo");
    let keteranganSKBDN = document.getElementById("keteranganSKBDN");
    let syaratPenyerahanSKBDN = document.getElementById("syaratPenyerahanSKBDN"); //prettier-ignore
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
    let btn_saveSP = document.getElementById("btn_saveSP");
    let btn_submitSP = document.getElementById("btn_submitSP");
    let lbl_lunas = document.getElementById("lbl_lunas");
    let lbl_informasi = document.getElementById("lbl_informasi");
    let lunas = document.getElementById("lunas");
    let informasi_tambahan = document.getElementById("informasi_tambahan");
    let terkirim = document.getElementById("terkirim");
    let jml_terkirim = document.getElementById("jml_terkirim");
    edit_button.style.display = "none";
    let dokumentasiInput = document.getElementById("dokumentasi");
    let dokumentasiList = document.getElementById("dokumentasiList");
    let dokumentasiProduksiInput = document.getElementById("dokumentasiProduksi");
    let dokumentasiProduksiList = document.getElementById("dokumentasiProduksiList");
    let selectedFiles = [];
    let dokumentasiLama = [];
    let selectedFilesProduksi = [];
    let dokumentasiProduksiLama = [];
    let dokumentasiLamaDihapus = [];
    let dokumentasiProduksiLamaDihapus = [];
    let counterRevSumberAktif = null;

    function formatFileSize(bytes) {
        if (bytes < 1024) {
            return bytes + " B";
        }

        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(2) + " KB";
        }

        return (bytes / 1024 / 1024).toFixed(2) + " MB";
    }


    function getTotalSize() {
        return selectedFiles.reduce(
            (total, file) => total + file.size,
            0
        );
    }

    function previewGambar(src, altText) {
        Swal.fire({
            imageUrl: src,
            imageAlt: altText,
            showCloseButton: true,
            showConfirmButton: false,
            allowEscapeKey: true,
            width: "auto",

            didOpen: () => {
                document.addEventListener("keydown", handlePreviewEscape, true);
            },

            willClose: () => {
                document.removeEventListener("keydown", handlePreviewEscape, true);
            }
        });
    }

    function bukaPdfDokumentasi(src) {
        try {
            const match = String(src || "").match(
                /^data:application\/pdf;base64,([\s\S]+)$/i
            );

            if (!match) {
                throw new Error("Format dokumentasi PDF tidak valid.");
            }

            // Bersihkan karakter whitespace pada Base64
            const base64 = match[1].replace(/\s/g, "");

            // Decode Base64
            const binary = atob(base64);

            // Validasi header PDF
            if (!binary.substring(0, 1024).includes("%PDF-")) {
                throw new Error(
                    "Isi dokumentasi bukan PDF yang valid atau datanya rusak."
                );
            }

            // Konversi menjadi Uint8Array
            const bytes = new Uint8Array(binary.length);

            for (let i = 0; i < binary.length; i++) {
                bytes[i] = binary.charCodeAt(i);
            }

            // Buat Blob PDF
            const pdfBlob = new Blob([bytes], { type: "application/pdf" });

            // Buat URL sementara
            const pdfUrl = URL.createObjectURL(pdfBlob);

            // Buka PDF pada tab baru
            const pdfWindow = window.open(pdfUrl, "_blank");

            if (!pdfWindow) {
                URL.revokeObjectURL(pdfUrl);

                throw new Error(
                    "Browser memblokir tab baru. Izinkan pop-up terlebih dahulu."
                );
            }

            // Hapus URL sementara setelah beberapa menit
            setTimeout(function () {
                URL.revokeObjectURL(pdfUrl);
            }, 300000);

        } catch (error) {
            console.error("BUKA DOKUMENTASI PDF ERROR:", error);

            Swal.fire({
                icon: "error",
                title: "Dokumentasi Tidak Bisa Dibuka",
                text: error.message
            });
        }
    }

    function handlePreviewEscape(event) {
        if (event.key === "Escape") {
            event.preventDefault();
            event.stopPropagation();
            event.stopImmediatePropagation();

            Swal.close();
        }
    }


    function renderDokumentasi() {
        dokumentasiList.innerHTML = "";

        // =====================================================
        // DOKUMENTASI LAMA
        // =====================================================
        dokumentasiLama.forEach(function (src, index) {
            // Lewati dokumentasi yang sudah dipilih untuk dihapus
            if (dokumentasiLamaDihapus.includes(index)) {
                return;
            }

            if (!src || !src.startsWith("data:")) {
                return;
            }

            const mimeMatch = src.match(/^data:([^;]+);base64,/);

            if (!mimeMatch) {
                return;
            }

            const mime = mimeMatch[1];
            const item = document.createElement("div");
            item.className = "dokumentasi-item";
            item.dataset.oldFile = "true";
            const info = document.createElement("div");
            info.className = "dokumentasi-info";

            // =====================================
            // PREVIEW DOKUMENTASI LAMA
            // =====================================

            if (mime.startsWith("image/")) {
                const img = document.createElement("img");

                img.className = "dokumentasi-icon dokumentasi-preview";
                img.src = src;
                img.title = "Klik untuk melihat gambar";

                img.addEventListener("click", function () {
                    previewGambar(src, "Dokumentasi " + (index + 1));
                });

                info.appendChild(img);

            } else if (mime === "application/pdf") {
                const pdfIcon = document.createElement("div");
                pdfIcon.className = "dokumentasi-file-icon dokumentasi-preview";
                pdfIcon.innerHTML = "📄";
                pdfIcon.title = "Klik untuk membuka PDF";
                pdfIcon.addEventListener("click", function () {
                    bukaPdfDokumentasi(src);
                });

                info.appendChild(pdfIcon);

            } else {
                const fileIcon = document.createElement("div");
                fileIcon.className = "dokumentasi-file-icon dokumentasi-preview";
                fileIcon.innerHTML = "📎";
                info.appendChild(fileIcon);
            }

            // =====================================
            // NAMA DOKUMENTASI
            // =====================================
            const detail = document.createElement("div");
            const name = document.createElement("div");
            name.className = "dokumentasi-name";
            name.textContent = "Dokumentasi " + (index + 1);
            const size = document.createElement("div");
            size.className = "dokumentasi-size";
            size.textContent = "File lama";
            detail.appendChild(name);
            detail.appendChild(size);
            info.appendChild(detail);
            item.appendChild(info);

            // =====================================
            // TOMBOL HAPUS DOKUMENTASI LAMA
            // =====================================
            const deleteButton = document.createElement("button");
            deleteButton.type = "button";
            deleteButton.className = "dokumentasi-delete";
            deleteButton.innerHTML = "Hapus";

            deleteButton.addEventListener("click", function () {
                Swal.fire({
                    title: "Hapus Dokumentasi?",
                    text: "Dokumentasi ini akan dihapus setelah SP disimpan atau disubmit.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Ya, Hapus",
                    cancelButtonText: "Batal"
                }).then(function (result) {
                    if (!result.isConfirmed) {
                        return;
                    }
                    // Simpan index asli, jangan splice dokumentasiLama
                    if (!dokumentasiLamaDihapus.includes(index)) {
                        dokumentasiLamaDihapus.push(index);
                    }
                    // Refresh tampilan
                    renderDokumentasi();
                });
            });

            item.appendChild(deleteButton);
            dokumentasiList.appendChild(item);
        });


        // =====================================================
        // DOKUMENTASI BARU
        // =====================================================

        selectedFiles.forEach(function (file, index) {
            const item = document.createElement("div");
            item.className = "dokumentasi-item";
            item.dataset.newFile = "true";

            const info = document.createElement("div");
            info.className = "dokumentasi-info";

            // =========================
            // PREVIEW
            // =========================

            if (file.type.startsWith("image/")) {
                const img = document.createElement("img");
                img.className = "dokumentasi-icon dokumentasi-preview";
                img.src = URL.createObjectURL(file);
                img.title = "Klik untuk melihat gambar";
                img.addEventListener("click", function () {
                    previewGambar(
                        img.src,
                        file.name
                    );
                });
                info.appendChild(img);

            } else {

                const pdfIcon = document.createElement("div");
                pdfIcon.className = "dokumentasi-file-icon dokumentasi-preview";
                pdfIcon.innerHTML = "📄";
                pdfIcon.title = "Klik untuk membuka PDF";
                pdfIcon.addEventListener("click", function () {
                    const url = URL.createObjectURL(file);
                    window.open(url, "_blank");
                });

                info.appendChild(pdfIcon);
            }


            // =========================
            // NAMA + UKURAN
            // =========================

            const detail = document.createElement("div");
            const name = document.createElement("div");
            name.className = "dokumentasi-name";
            name.textContent = file.name;
            const size = document.createElement("div");
            size.className = "dokumentasi-size";
            size.textContent = formatFileSize(file.size);

            detail.appendChild(name);
            detail.appendChild(size);
            info.appendChild(detail);


            // =========================
            // TOMBOL DELETE
            // =========================

            const deleteButton = document.createElement("button");
            deleteButton.type = "button";
            deleteButton.className = "dokumentasi-delete";
            deleteButton.innerHTML = "Hapus";

            deleteButton.addEventListener(
                "click",
                function () {
                    selectedFiles.splice(index, 1);
                    updateInputFiles();
                    renderDokumentasi();
                }
            );

            item.appendChild(info);
            item.appendChild(deleteButton);
            dokumentasiList.appendChild(item);

        });
    }

    // ==========================================
    // RENDER DOKUMENTASI PRODUKSI
    // ==========================================

    function renderDokumentasiProduksi() {

        if (!dokumentasiProduksiList) return;

        dokumentasiProduksiList.innerHTML = "";

        // ======================================
        // DOKUMENTASI PRODUKSI LAMA
        // ======================================

        dokumentasiProduksiLama.forEach(function (src, index) {

            // Lewati file lama yang sudah dipilih untuk dihapus
            if (dokumentasiProduksiLamaDihapus.includes(index)) {
                return;
            }

            if (!src || !src.startsWith("data:")) {
                return;
            }

            const mimeMatch = src.match(/^data:([^;]+);base64,/);

            if (!mimeMatch) {
                return;
            }

            const mime = mimeMatch[1];

            const item = document.createElement("div");
            item.className = "dokumentasi-item";

            const info = document.createElement("div");
            info.className = "dokumentasi-info";

            if (mime.startsWith("image/")) {

                const img = document.createElement("img");

                img.className =
                    "dokumentasi-icon dokumentasi-preview";

                img.src = src;

                img.addEventListener("click", function () {

                    previewGambar(
                        src,
                        "Dokumentasi Produksi " + (index + 1)
                    );

                });

                info.appendChild(img);

            } else if (mime === "application/pdf") {

                const pdfIcon = document.createElement("div");

                pdfIcon.className =
                    "dokumentasi-file-icon dokumentasi-preview";

                pdfIcon.innerHTML = "📄";
                pdfIcon.title = "Klik untuk membuka PDF";

                pdfIcon.addEventListener("click", function () {
                    bukaPdfDokumentasi(src);
                });

                info.appendChild(pdfIcon);

            } else {

                const fileIcon = document.createElement("div");

                fileIcon.className = "dokumentasi-file-icon";
                fileIcon.innerHTML = "📎";

                info.appendChild(fileIcon);
            }

            const detail = document.createElement("div");

            const name = document.createElement("div");
            name.className = "dokumentasi-name";
            name.textContent =
                "Dokumentasi Produksi " + (index + 1);

            const size = document.createElement("div");
            size.className = "dokumentasi-size";
            size.textContent = "File lama";

            detail.appendChild(name);
            detail.appendChild(size);

            info.appendChild(detail);
            item.appendChild(info);

            // ======================================
            // TOMBOL HAPUS DOKUMENTASI PRODUKSI LAMA
            // ======================================

            const deleteButton = document.createElement("button");

            deleteButton.type = "button";
            deleteButton.className = "dokumentasi-delete";
            deleteButton.innerHTML = "Hapus";

            deleteButton.addEventListener("click", function () {

                Swal.fire({
                    title: "Hapus Dokumentasi Produksi?",
                    text: "Dokumentasi Produksi ini akan dihapus setelah SP disimpan atau disubmit.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Ya, Hapus",
                    cancelButtonText: "Batal"
                }).then(function (result) {

                    if (!result.isConfirmed) {
                        return;
                    }

                    // Simpan index asli file yang akan dihapus
                    if (!dokumentasiProduksiLamaDihapus.includes(index)) {
                        dokumentasiProduksiLamaDihapus.push(index);
                    }

                    // Refresh tampilan
                    renderDokumentasiProduksi();

                });

            });

            item.appendChild(deleteButton);

            dokumentasiProduksiList.appendChild(item);

        });

        // ======================================
        // DOKUMENTASI PRODUKSI BARU
        // ======================================

        selectedFilesProduksi.forEach(function (file, index) {

            const item = document.createElement("div");
            item.className = "dokumentasi-item";

            const info = document.createElement("div");
            info.className = "dokumentasi-info";

            if (file.type.startsWith("image/")) {

                const img = document.createElement("img");

                img.className =
                    "dokumentasi-icon dokumentasi-preview";

                img.src = URL.createObjectURL(file);

                img.addEventListener("click", function () {

                    previewGambar(
                        img.src,
                        file.name
                    );

                });

                info.appendChild(img);

            } else {

                const pdfIcon = document.createElement("div");

                pdfIcon.className =
                    "dokumentasi-file-icon dokumentasi-preview";

                pdfIcon.innerHTML = "📄";
                pdfIcon.title = "Klik untuk membuka PDF";

                pdfIcon.addEventListener("click", function () {

                    const url = URL.createObjectURL(file);

                    const pdfWindow = window.open(url, "_blank");

                    if (!pdfWindow) {
                        URL.revokeObjectURL(url);

                        Swal.fire({
                            icon: "warning",
                            title: "Popup Diblokir",
                            text: "Izinkan popup browser untuk membuka PDF."
                        });

                        return;
                    }

                    setTimeout(function () {
                        URL.revokeObjectURL(url);
                    }, 300000);

                });

                info.appendChild(pdfIcon);
            }

            // ==================================
            // NAMA DAN UKURAN
            // ==================================

            const detail = document.createElement("div");

            const name = document.createElement("div");
            name.className = "dokumentasi-name";
            name.textContent = file.name;

            const size = document.createElement("div");
            size.className = "dokumentasi-size";
            size.textContent = formatFileSize(file.size);

            detail.appendChild(name);
            detail.appendChild(size);

            info.appendChild(detail);

            // ==================================
            // TOMBOL HAPUS
            // ==================================

            const deleteButton = document.createElement("button");

            deleteButton.type = "button";
            deleteButton.className = "dokumentasi-delete";
            deleteButton.innerHTML = "Hapus";

            deleteButton.addEventListener("click", function () {

                selectedFilesProduksi.splice(index, 1);

                updateInputFilesProduksi();

                renderDokumentasiProduksi();

            });

            item.appendChild(info);
            item.appendChild(deleteButton);

            dokumentasiProduksiList.appendChild(item);

        });
    }


    // =========================
    // UPDATE INPUT FILE
    // =========================
    function updateInputFiles() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(function (file) {
            dataTransfer.items.add(file);
        });

        dokumentasiInput.files = dataTransfer.files;
    }

    function updateInputFilesProduksi() {
        const dataTransfer = new DataTransfer();
        selectedFilesProduksi.forEach(function (file) {
            dataTransfer.items.add(file);
        });

        dokumentasiProduksiInput.files = dataTransfer.files;
    }

    //#endregion

    //#region Load Form

    if (dokumentasiInput) {
        // const dokumentasiList = document.getElementById("dokumentasiList");
        const maxTotalSize = 10 * 1024 * 1024;
        const allowedTypes = [
            "image/jpeg",
            "image/png",
            "image/gif",
            "image/webp",
            "application/pdf"
        ];

        // =========================
        // PILIH FILE
        // =========================

        dokumentasiInput.addEventListener(
            "change",
            function () {
                const newFiles = Array.from(this.files);

                for (const file of newFiles) {
                    if (!allowedTypes.includes(file.type)) {
                        Swal.fire({
                            icon: "error",
                            title: "File tidak valid",
                            text: file.name + " bukan file yang diperbolehkan."
                        });

                        return;
                    }
                }

                // cek file duplikat
                newFiles.forEach(function (newFile) {
                    const duplicate = selectedFiles.some(function (oldFile) {
                        return oldFile.name.toLowerCase() === newFile.name.toLowerCase();
                    });

                    if (duplicate) {
                        Swal.fire({
                            icon: "warning",
                            title: "File sudah ada",
                            text: `"${newFile.name}" sudah ada di dalam list dokumentasi.`,
                            confirmButtonText: "OK"
                        });

                        return;
                    }
                    selectedFiles.push(newFile);
                });


                // =========================
                // CEK TOTAL 10 MB
                // =========================
                const totalSize = getTotalSize();

                if (totalSize > maxTotalSize) {
                    newFiles.forEach(function (newFile) {
                        const index = selectedFiles.findIndex(function (file) {
                            return (
                                file.name === newFile.name &&
                                file.size === newFile.size &&
                                file.lastModified ===
                                    newFile.lastModified
                            );
                        });

                        if (index !== -1) {
                            selectedFiles.splice(index, 1);
                        }
                    });

                    updateInputFiles();
                    renderDokumentasi();

                    Swal.fire({
                        icon: "error",
                        title: "Ukuran terlalu besar",
                        text: "Total seluruh dokumentasi tidak boleh lebih dari 10 MB."
                    });
                    return;
                }

                updateInputFiles();
                renderDokumentasi();

            }
        );
    }

    // ==========================================
    // EVENT DOKUMENTASI PRODUKSI
    // ==========================================

    if (dokumentasiProduksiInput) {

        const maxTotalSizeProduksi = 10 * 1024 * 1024;

        const allowedTypesProduksi = [
            "image/jpeg",
            "image/png",
            "image/gif",
            "image/webp",
            "application/pdf"
        ];

        dokumentasiProduksiInput.addEventListener(
            "change",
            function () {

                const newFiles = Array.from(this.files);

                const addedFiles = [];

                // ==================================
                // VALIDASI TIPE FILE
                // ==================================

                for (const file of newFiles) {

                    if (!allowedTypesProduksi.includes(file.type)) {

                        updateInputFilesProduksi();

                        Swal.fire({
                            icon: "error",
                            title: "File tidak valid",
                            text: file.name +
                                " bukan file yang diperbolehkan."
                        });

                        return;
                    }
                }

                // ==================================
                // CEK DUPLIKAT
                // ==================================

                newFiles.forEach(function (newFile) {

                    const duplicate = selectedFilesProduksi.some(
                        function (oldFile) {
                            return oldFile.name.toLowerCase() ===
                                newFile.name.toLowerCase();
                        }
                    );

                    if (duplicate) {

                        Swal.fire({
                            icon: "warning",
                            title: "File sudah ada",
                            text: '"' + newFile.name +
                                '" sudah ada di Dokumentasi Produksi.'
                        });

                        return;
                    }

                    selectedFilesProduksi.push(newFile);

                    addedFiles.push(newFile);

                });

                // ==================================
                // CEK TOTAL UKURAN 10 MB
                // ==================================

                const totalSize = selectedFilesProduksi.reduce(
                    function (total, file) {
                        return total + file.size;
                    },
                    0
                );

                if (totalSize > maxTotalSizeProduksi) {

                    selectedFilesProduksi =
                        selectedFilesProduksi.filter(function (file) {
                            return !addedFiles.includes(file);
                        });

                    updateInputFilesProduksi();

                    renderDokumentasiProduksi();

                    Swal.fire({
                        icon: "error",
                        title: "Ukuran terlalu besar",
                        text: "Total seluruh Dokumentasi Produksi " +
                            "tidak boleh lebih dari 10 MB."
                    });

                    return;
                }

                updateInputFilesProduksi();

                renderDokumentasiProduksi();

            }
        );
    }

    // FORMAT QTY PESAN
    pasangFormatAngkaIndonesia(qty_pesan, 5);
    pasangFormatAngkaIndonesia(harga_satuan, 5);

    setInputFilter(
        document.getElementById("syarat_bayar"),
        function (value) {
            return /^-?\d*$/.test(value);
        },
        "Harus diisi dengan angka!",
    );
    setInputFilter(
        document.getElementById("kode_barang"),
        function (value) {
            return /^-?\d*$/.test(value);
        },
        "Harus diisi dengan angka!",
    );
    tgl_pesan.valueAsDate = new Date();
    tgl_po.valueAsDate = new Date();
    rencana_kirim.valueAsDate = new Date();
    btn_saveSP.focus();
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
            berat_innerMeter.focus();
            berat_innerMeter.select();
        }
    });

    berat_innerMeter.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_lamiMeter.focus();
            berat_lamiMeter.select();
        }
    });

    berat_lamiMeter.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_oppMeter.focus();
            berat_oppMeter.select();
        }
    });

    berat_oppMeter.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_kertasMeter.focus();
            berat_kertasMeter.select();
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
            harga_satuan.focus();
            harga_satuan.select();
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
            berat_karung.focus();
            berat_karung.select();
        }
    });

    berat_karung.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_inner.focus();
            berat_inner.select();
        }
    });

    berat_inner.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_lami.focus();
            berat_lami.select();
        }
    });

    berat_lami.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_opp.focus();
            berat_opp.select();
        }
    });

    berat_opp.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            berat_kertas.focus();
            berat_kertas.select();
        }
    });

    berat_kertas.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            index_karung.focus();
            index_karung.select();
        }
    });

    index_karung.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            index_inner.focus();
            index_inner.select();
        }
    });

    index_inner.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            index_lami.focus();
            index_lami.select();
        }
    });

    index_lami.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            index_opp.focus();
            index_opp.select();
        }
    });

    index_opp.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            index_kertas.focus();
            index_kertas.select();
        }
    });

    index_kertas.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            biaya_lain.focus();
            biaya_lain.select();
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
            berat_indexOpp.focus();
        }
    });

    berat_indexOpp.addEventListener("keypress", function (event) {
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

    $.ajaxSetup({
        beforeSend: function () {
            // Show the loading screen before the AJAX request
            $("#loading-screen").css("display", "flex");
        },
        complete: function () {
            // Hide the loading screen after the AJAX request completes
            $("#loading-screen").css("display", "none");
        },
    });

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
            dokumentasiLama = [];
            dokumentasiLamaDihapus = [];
            selectedFiles = [];
            updateInputFiles();
            renderDokumentasi();
            // RESET DOKUMENTASI PRODUKSI
            dokumentasiProduksiLama = [];
            dokumentasiProduksiLamaDihapus = [];
            selectedFilesProduksi = [];
            updateInputFilesProduksi();
            renderDokumentasiProduksi();
            mata_uang.value = "IDR";
            jenis_sp.selectedIndex = 1;
            lbl_sp.style.display = "none";
            no_spText.style.display = "none";
            lbl_lunas.style.display = "none";
            lbl_informasi.style.display = "none";
            lunas.style.display = "none";
            informasi_tambahan.style.display = "none";
            createSPModalLabel.innerHTML = "Tambah Surat Pesanan";
            terkirim.style.display = "none";
            jml_terkirim.style.display = "none";
            $("#createSPModal").modal("show");
        });
    }

    function formatDate(dateString) {
        let datePart;

        if (dateString !== null) {
            // Split the date string and get the date part
            datePart = dateString.split(" ")[0];
        } else {
            // If dateString is null, use the current date and format it as yyyy-MM-dd
            const currentDate = new Date();
            datePart = currentDate.toISOString().split("T")[0];
        }

        return datePart; // Returns only the date in yyyy-MM-dd format
    }

    function renderKeteranganLunas(detailRows) {
        if (!ketLunasInfo) return;
        ketLunasInfo.innerHTML = "";

        const dataUnik = new Map();

        (detailRows || []).forEach(function (item) {
            const raw = String(item.KeteranganLunas || "").trim();

            if (!raw || dataUnik.has(raw)) {
                return;
            }

            // NomorUser, YYYY-MM-DD HH:mm Keterangan Lunas

            const match = raw.match(/^([^,]+),\s*(\d{4}-\d{2}-\d{2})\s+(\d{2}:\d{2}(?::\d{2})?)(?:\s*,?\s*(.*))?$/);

            let hasil;

            if (match) {
                const nomorUser = match[1].trim();
                const tanggal = match[2];
                const jam = match[3];
                const catatan = (match[4] || "").replace(/^,\s*/, "").trim();
                const bagianTanggal = tanggal.split("-");
                const tanggalFormatted = bagianTanggal[2] + "/" + bagianTanggal[1] + "/" + bagianTanggal[0] + " " + jam;
                const namaUser = item.NamaUserLunas || nomorUser;
                const bagian = [
                    namaUser,
                    tanggalFormatted,
                    catatan
                ].filter(Boolean);

                hasil = "Ket Lunas: " + bagian.join(", ");

            } else {
                hasil = "Ket Lunas: " +
                    (item.NamaUserLunas || raw);
            }
            dataUnik.set(raw, hasil);
        });

        // ======================================
        // TAMPILKAN SEMUA KETERANGAN LUNAS UNIK
        // ======================================
        dataUnik.forEach(function (teks) {
            const div = document.createElement("div");
            div.textContent = teks;
            ketLunasInfo.appendChild(div);
        });
    }

    let arrayTabel = [];

    $(document).on("click", "#btn_copy", function (event) {
        arrayTabel = [];
        event.preventDefault();
        funcClearHeaderPesanan();
        funcClearInputBarang();
        list_view.clear().draw();
        dokumentasiLama = [];
        selectedFiles = [];
        updateInputFiles();
        renderDokumentasi();
        dokumentasiProduksiLama = [];
        dokumentasiProduksiLamaDihapus = [];
        selectedFilesProduksi = [];
        updateInputFilesProduksi();
        renderDokumentasiProduksi();

        $("#createSPModal").modal("show");
        createSPModalLabel.innerHTML = "Salin Surat Pesanan";
        lbl_sp.style.display = "block";
        no_spText.style.display = "block";
        lbl_lunas.style.display = "none";
        terkirim.style.display = "none";
        jml_terkirim.style.display = "none";
        lbl_informasi.style.display = "none";
        lunas.style.display = "none";
        informasi_tambahan.style.display = "none";

        let no_spValue = $(this).data("nosp");

        $.ajax({
            url: "SuratPesanan/Copy?no_sp=" + no_spValue,
            type: "GET",
            success: function (response) {

            if (!Array.isArray(response) || response.length === 0) {
                Swal.fire({
                    icon: "error",
                    title: "Gagal Copy SP",
                    text: "Data Surat Pesanan sumber tidak ditemukan."
                });
                return;
            }

            const headerCopy = response[0];

            tgl_pesan.value = formatDate(headerCopy.Tgl_Pesan);
            jenis_sp.value = headerCopy.IDJnsSuratPesanan;
            no_spText.value = "";
            list_customer.value = headerCopy.IDCust;
            no_po.value = headerCopy.NO_PO;
            tgl_po.value = formatDate(headerCopy.Tgl_PO);
            no_pi.value = headerCopy.NO_PI;
            list_sales.value = headerCopy.IDSales;
            mata_uang.value = headerCopy.IDMataUang;
            jenis_bayar.value = headerCopy.IDPembayaran;
            syarat_bayar.value = headerCopy.SyaratBayar;
            keterangan.value = headerCopy.Ket;
            keteranganSKBDN.value = headerCopy.KetSKBDN;
            syaratPenyerahanSKBDN.value = headerCopy.SyaratPenyerahanSKBDN;

            if (headerCopy.JnsFakturPjk == "0") {
                faktur_pjkBiasa.value = headerCopy.JnsFakturPjk;
            } else {
                faktur_pjkSederhana.value = headerCopy.JnsFakturPjk;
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
                                item.TerKirim,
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
        if (ketLunasInfo) {
            ketLunasInfo.innerHTML = "";
        }
        dokumentasiLama = [];
        dokumentasiLamaDihapus = [];
        selectedFiles = [];
        updateInputFiles();
        renderDokumentasi();
        // RESET DOKUMENTASI PRODUKSI
        dokumentasiProduksiLama = [];
        selectedFilesProduksi = [];
        dokumentasiProduksiLamaDihapus = [];
        updateInputFilesProduksi();
        renderDokumentasiProduksi();
        funcClearHeaderPesanan();
        funcClearInputBarang();
        list_view.clear().draw();
        $("#createSPModal").modal("show");
        createSPModalLabel.innerHTML = "Penyesuaian Surat Pesanan";
        lbl_sp.style.display = "block";
        terkirim.style.display = "block";
        jml_terkirim.style.display = "block";
        no_spText.style.display = "block";
        lbl_lunas.style.display = "block";
        lbl_informasi.style.display = "block";
        lunas.style.display = "block";
        informasi_tambahan.style.display = "block";

        let no_spValue = $(this).data("nosp");

        const counterRevAttr = $(this).attr("data-counter-rev");

        counterRevSumberAktif =
            counterRevAttr !== undefined && counterRevAttr !== ""
                ? Number(counterRevAttr)
                : null;

        console.log("COUNTER REV SUMBER:", counterRevSumberAktif);

        $.ajax({
            url: "SuratPesanan/Copy?no_sp=" + encodeURIComponent(no_spValue) + "&counter_rev=" +
            encodeURIComponent(counterRevSumberAktif),
            type: "GET",
            success: function (response) {
                console.log("DATA COPY HEADER:", response);

                if (!Array.isArray(response) || response.length === 0) {
                    Swal.fire({
                        icon: "error",
                        title: "Kesalahan!",
                        text: "Gagal mengambil data!",
                        showConfirmButton: true,
                    }).then(() => {
                        $("#createSPModal").modal("hide");
                    });
                    return;
                }

                const headerTerbaru = response[0];

                const counterRev = Number(
                    headerTerbaru.CounterRev ?? 0
                );

                if (counterRev !== counterRevSumberAktif) {
                    Swal.fire({
                        icon: "error",
                        title: "CounterRev Tidak Sesuai",
                        text: "Versi SP yang diambil tidak sesuai dengan versi yang dipilih."
                    });

                    return;
                }
                // ==========================================
                // ISI HEADER
                // ==========================================
                tgl_pesan.value = formatDate(headerTerbaru.Tgl_Pesan);
                jenis_sp.value = headerTerbaru.IDJnsSuratPesanan;
                no_spText.value = headerTerbaru.IDSuratPesanan;
                list_customer.value = headerTerbaru.IDCust;
                no_po.value = headerTerbaru.NO_PO;
                tgl_po.value = formatDate(headerTerbaru.Tgl_PO);
                no_pi.value = headerTerbaru.NO_PI;
                list_sales.value = headerTerbaru.IDSales;
                mata_uang.value = headerTerbaru.IDMataUang;
                jenis_bayar.value = headerTerbaru.IDPembayaran;
                syarat_bayar.value = headerTerbaru.SyaratBayar;
                keterangan.value = headerTerbaru.Ket;
                keteranganSKBDN.value = headerTerbaru.KetSKBDN;
                syaratPenyerahanSKBDN.value =
                    headerTerbaru.SyaratPenyerahanSKBDN;

                // ==========================================
                // DOKUMENTASI LAMA
                // ==========================================
                dokumentasiLama = [];

                if (headerTerbaru.Dokumentasi) {
                    dokumentasiLama = (
                        headerTerbaru.Dokumentasi.match(
                            /data:[^,]+;base64,[A-Za-z0-9+/=\r\n]+/g
                        ) || []
                    );
                }

                renderDokumentasi();

                // ==========================================
                // DOKUMENTASI PRODUKSI
                // ==========================================
                dokumentasiProduksiLama = [];

                if (headerTerbaru.DokumentasiProduksi) {
                    dokumentasiProduksiLama = (
                        headerTerbaru.DokumentasiProduksi.match(
                            /data:[^,]+;base64,[A-Za-z0-9+\/=\r\n]+/g
                        ) || []
                    );
                }

                renderDokumentasiProduksi();

                // ==========================================
                // FAKTUR PAJAK
                // ==========================================
                if (headerTerbaru.JnsFakturPjk == "0") {
                    faktur_pjkBiasa.value = headerTerbaru.JnsFakturPjk;
                } else {
                    faktur_pjkSederhana.value = headerTerbaru.JnsFakturPjk;
                }

                // ==========================================
                // AMBIL DETAIL SESUAI COUNTER REV
                // ==========================================
                $.ajax({
                    url:
                        "SuratPesanan/CopyDetails?no_sp=" +
                        encodeURIComponent(no_spValue) +
                        "&counter_rev=" +
                        counterRev,
                    type: "GET",
                    success: function (data) {

                        console.log("DATA DETAIL:", data);
                        renderKeteranganLunas(data.data || []);

                        var arrayTabel = [];

                        data.data.forEach(function (item) {
                            arrayTabel.push([
                                item.namabarang,
                                item.IDBarang,
                                item.HargaSatuan,
                                item.Qty,
                                item.TerKirim,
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
                                item.Informasi,
                            ]);
                        });

                        for (let index = 0; index < arrayTabel.length; index++) {
                            funcInsertRow(arrayTabel[index]);
                        }
                    },
                    error: function (xhr) {
                        console.error("COPY DETAILS ERROR:", xhr.responseText);

                        Swal.fire({
                            icon: "error",
                            title: "Kesalahan!",
                            text: "Gagal mengambil detail Surat Pesanan.",
                        });
                    },
                });
            },
            error: function (xhr) {
                console.error("COPY HEADER ERROR:", xhr.responseText);

                Swal.fire({
                    icon: "error",
                    title: "Kesalahan!",
                    text: "Terjadi kesalahan mengambil header Surat Pesanan.",
                });
            },
        });
    });

    if (isi_button) {
        isi_button.addEventListener("click", function (event) {
            event.preventDefault();
            if (createSPModalLabel.innerHTML == "Tambah Surat Pesanan") {
                // VALIDASI DOKUMENTASI
                if (dokumentasiInput && dokumentasiInput.files.length > 0) {
                    let totalSize = 0;

                    for (const file of dokumentasiInput.files) {
                        totalSize += file.size;
                    }

                    if (totalSize > 10 * 1024 * 1024) {

                        Swal.fire({
                            icon: "error",
                            title: "Ukuran Dokumentasi Terlalu Besar",
                            text: "Total seluruh dokumentasi maksimal 10 MB."
                        });

                        return;
                    }
                }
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
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    success: function (response) {
                        console.log(response);

                        if (response.message) {
                            Swal.fire({
                            icon: "success",
                            title: "Success!",
                            html: `
                                <div style="display:flex; align-items:center; justify-content:center; gap:10px; margin-top:10px;">
                                    <span style="
                                        font-size:16px;
                                        color:#545454;
                                    ">
                                        ${response.message}
                                    </span>

                                    <button
                                        type="button"
                                        id="btnCopySwal"
                                        style="
                                            border:none;
                                            background:#6c63ff;
                                            color:white;
                                            border-radius:4px;
                                            padding:7px 14px;
                                            cursor:pointer;
                                            font-size:14px;
                                        "
                                    >
                                        Salin No SP
                                    </button>
                                </div>
                            `,

                            didOpen: () => {
                                const btnCopy = document.getElementById("btnCopySwal");

                                btnCopy.addEventListener("click", async function () {
                                    try {
                                        await navigator.clipboard.writeText(
                                            response.id_surat_pesanan
                                        );

                                        this.innerText = "Berhasil Disalin";

                                        setTimeout(() => {
                                            this.innerText = "Salin No SP";
                                        }, 1500);

                                    } catch (error) {
                                        // fallback jika clipboard API tidak tersedia
                                        const textarea = document.createElement("textarea");
                                        textarea.value = response.id_surat_pesanan;

                                        document.body.appendChild(textarea);
                                        textarea.select();
                                        document.execCommand("copy");
                                        textarea.remove();

                                        this.innerText = "Salin No SP";

                                        setTimeout(() => {
                                            this.innerText = "Salin No SP";
                                        }, 1500);
                                    }
                                });
                            }

                        }).then(() => {
                            funcClearHeaderPesanan();
                            funcClearInputBarang();
                            list_view.clear().draw();
                            removeHiddenInputsWithoutToken();
                            $("#createSPModal").modal("hide");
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
                var formData = new FormData(form_suratPesanan);

                console.log("FILE YANG DIKIRIM:");

                for (const [key, value] of formData.entries()) {
                    if (key === "dokumentasi[]") {
                        console.log(
                            value.name,
                            value.size,
                            value.type
                        );
                    }
                }

                for (const [key, value] of formData.entries()) {
                    if (key === "dokumentasi[]") {
                        console.log(
                            key,
                            value.name,
                            value.size,
                            value.type
                        );
                    }
                }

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
                            const noSPHasil = no_spText.value;

                            Swal.fire({
                                icon: "success",
                                title: "Success!",
                                html: `
                                    <div style="
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 10px;
                                        margin-top: 10px;
                                    ">
                                        <span style="
                                            user-select: text !important;
                                            -webkit-user-select: text !important;
                                            cursor: text;
                                            font-size: 16px;
                                            color: #545454;
                                        ">
                                            ${response.message}
                                        </span>

                                        <button
                                            type="button"
                                            id="btnCopySwalPenyesuaian"
                                            style="
                                                border: none;
                                                background: #6c63ff;
                                                color: white;
                                                border-radius: 4px;
                                                padding: 6px 12px;
                                                cursor: pointer;
                                                font-size: 14px;
                                            "
                                        >
                                            Salin No SP
                                        </button>
                                    </div>
                                `,

                                showConfirmButton: true,

                                didOpen: () => {
                                    const btnCopy = document.getElementById("btnCopySwalPenyesuaian");

                                    btnCopy.addEventListener("click", async function (event) {

                                        event.preventDefault();
                                        event.stopPropagation();

                                        const tombol = this;

                                        try {

                                            // Cara utama
                                            if (navigator.clipboard && window.isSecureContext) {

                                                await navigator.clipboard.writeText(noSPHasil);

                                            } else {

                                                // Fallback untuk HTTP seperti krr.local
                                                const textarea = document.createElement("textarea");

                                                textarea.value = noSPHasil;

                                                textarea.style.position = "fixed";
                                                textarea.style.top = "0";
                                                textarea.style.left = "0";
                                                textarea.style.width = "1px";
                                                textarea.style.height = "1px";
                                                textarea.style.padding = "0";
                                                textarea.style.border = "0";
                                                textarea.style.outline = "0";
                                                textarea.style.boxShadow = "none";
                                                textarea.style.background = "transparent";

                                                document.body.appendChild(textarea);

                                                textarea.focus();
                                                textarea.select();
                                                textarea.setSelectionRange(0, textarea.value.length);

                                                const berhasil = document.execCommand("copy");

                                                document.body.removeChild(textarea);

                                                if (!berhasil) {
                                                    throw new Error("document.execCommand copy gagal");
                                                }
                                            }

                                            // Berhasil
                                            tombol.innerText = "No SP berhasil Tersalin";

                                            setTimeout(() => {
                                                tombol.innerText = "Salin No SP";
                                            }, 1500);

                                        } catch (error) {

                                            console.error("Gagal menyalin nomor SP:", error);

                                            Swal.fire({
                                                icon: "error",
                                                title: "Gagal",
                                                text: "Nomor SP tidak dapat disalin."
                                            });
                                        }
                                    });
                                },

                            }).then(() => {

                                funcClearHeaderPesanan();
                                funcClearInputBarang();
                                list_view.clear().draw();
                                removeHiddenInputsWithoutToken();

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
                        console.log("Response Salin SP:", response);

                        if (response.message) {
                            const noSPHasil = response.id_surat_pesanan;

                            Swal.fire({
                                icon: "success",
                                title: "Success!",
                                html: `
                                    <div style="
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 10px;
                                        margin-top: 10px;
                                    ">
                                        <span style="
                                            user-select: text !important;
                                            -webkit-user-select: text !important;
                                            cursor: text;
                                            font-size: 16px;
                                            color: #545454;
                                        ">
                                            ${response.message}
                                        </span>

                                        <button
                                            type="button"
                                            id="btnCopySwalCopy"
                                            style="
                                                border: none;
                                                background: #6c63ff;
                                                color: white;
                                                border-radius: 4px;
                                                padding: 6px 12px;
                                                cursor: pointer;
                                                font-size: 14px;
                                            "
                                        >
                                            Salin No SP
                                        </button>
                                    </div>
                                `,

                                showConfirmButton: true,

                                didOpen: () => {
                                    const btnCopy = document.getElementById("btnCopySwalCopy");

                                    btnCopy.addEventListener("click", async function (event) {
                                        event.preventDefault();
                                        event.stopPropagation();

                                        const tombol = this;

                                        try {
                                            if (navigator.clipboard && window.isSecureContext) {
                                                await navigator.clipboard.writeText(noSPHasil);
                                            } else {
                                                const textarea = document.createElement("textarea");

                                                textarea.value = noSPHasil;
                                                textarea.style.position = "fixed";
                                                textarea.style.top = "0";
                                                textarea.style.left = "0";
                                                textarea.style.width = "1px";
                                                textarea.style.height = "1px";
                                                textarea.style.padding = "0";
                                                textarea.style.border = "0";
                                                textarea.style.outline = "0";
                                                textarea.style.background = "transparent";

                                                document.body.appendChild(textarea);

                                                textarea.focus();
                                                textarea.select();
                                                textarea.setSelectionRange(
                                                    0,
                                                    textarea.value.length
                                                );

                                                const berhasil = document.execCommand("copy");
                                                document.body.removeChild(textarea);

                                                if (!berhasil) {
                                                    throw new Error(
                                                        "document.execCommand copy gagal"
                                                    );
                                                }
                                            }

                                            tombol.innerText = "No SP berhasil Tersalin";

                                            setTimeout(() => {
                                                tombol.innerText = "Salin No SP";
                                            }, 1500);

                                        } catch (error) {
                                            console.error(
                                                "Gagal menyalin nomor SP:",
                                                error
                                            );

                                            Swal.fire({
                                                icon: "error",
                                                title: "Gagal",
                                                text: "Nomor SP tidak dapat disalin.",
                                            });
                                        }
                                    });
                                },

                            }).then(() => {
                                funcClearHeaderPesanan();
                                funcClearInputBarang();
                                list_view.clear().draw();
                                removeHiddenInputsWithoutToken();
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
    }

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
        qty_pesan.select();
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
                                parseFloat(data[1][i].BERAT_CONDUCTIVE),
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
                btn_saveSP.focus();
            }
        }
    });

    satuan_jual.addEventListener("change", function () {
        funcTampilBeratStandardKGM();
    });

    add_button.addEventListener("click", function (event) {
        event.preventDefault();

        const qtyValue = parseAngkaInputID(qty_pesan.value);
        const hargaValue = parseAngkaInputID(harga_satuan.value);

        if (kode_barang.value === "") {
            alert("Tidak ada barang yang dimasukan");
            return;
        }

        if (
            jenis_brg.selectedIndex === -1 ||
            jenis_brg.selectedIndex === 0
        ) {
            alert("Pilih jenis barang!");
            jenis_brg.focus();
            return;
        }

        if (total_cost.value <= 0) {
            alert("Berat standard harap diisi!");
            berat_karung.focus();
            return;
        }

        if (!Number.isFinite(qtyValue) || qtyValue <= 0) {
            alert("Quantity pesan harap diisi dengan angka yang valid!");
            qty_pesan.focus();
            return;
        }

        if (!Number.isFinite(hargaValue) || hargaValue < 0) {
            alert("Harga satuan harap diisi dengan angka yang valid!");
            harga_satuan.focus();
            return;
        }

        const arraydata = [
            nama_barang.options[nama_barang.selectedIndex].text,
            kode_barang.value,

            // Konversi angka Indonesia ke angka tabel
            formatangka(hargaValue),
            formatangka(qtyValue),

            formatangka(parseFloat(0)),
            satuan_jual.options[satuan_jual.selectedIndex].text,
            rencana_kirim.value,
            String(lunas.value || "").trim().toUpperCase(),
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

        // Jangan kosongkan input jika barang duplikat
        const berhasilTambah = funcInsertRow(arraydata);

        if (!berhasilTambah) {
            return;
        }

        funcClearInputBarang();

        jenis_brg.selectedIndex = 0;
        kategori_utama.selectedIndex = 0;
        kategori.innerHTML = "";
        sub_kategori.innerHTML = "";
        nama_barang.innerHTML = "";

        qty_pesan.value = "";
        harga_satuan.value = "";

        let confirmation = confirm("Apakah ingin menambah barang?");

        if (confirmation) {
            jenis_brg.focus();
        } else {
            btn_saveSP.focus();
        }
    });

    update_button.addEventListener("click", function (event) {
        event.preventDefault();
        let selectedRow = $("#list_view tbody tr.selected");

        if (selectedRow.length > 0) {
            let table = $("#list_view").DataTable();
            let rowData = table.row(selectedRow).data();

            const qtyValue = parseAngkaInputID(qty_pesan.value);
            const hargaValue = parseAngkaInputID(harga_satuan.value);

            if (!Number.isFinite(qtyValue) || !Number.isFinite(hargaValue)) {
                alert("Qty Pesan atau Harga Satuan tidak valid!");
                return;
            }

            // Update the values in the rowData array
            rowData[0] = nama_barang.options[nama_barang.selectedIndex].text;
            rowData[1] = kode_barang.value;
            rowData[2] = numeral(hargaValue).format("0.00000");
            rowData[3] = numeral(qtyValue).format("0.00");
            rowData[4] = numeral(terkirim.value).format("0.00");
            rowData[5] = satuan_jual.options[satuan_jual.selectedIndex].text;
            rowData[6] = rencana_kirim.value;
            rowData[7] = String(lunas.value || "").trim().toUpperCase();
            rowData[9] = numeral(parseFloat(berat_karung.value)).format("0.00");
            rowData[10] = numeral(parseFloat(index_karung.value)).format("0.00"); //prettier-ignore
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
                    : 0,
            ).format("0.00");
            rowData[28] = numeral(
                !isNaN(parseFloat(berat_innerMeter.value))
                    ? parseFloat(berat_innerMeter.value)
                    : 0,
            ).format("0.00");
            rowData[29] = numeral(
                !isNaN(parseFloat(berat_lamiMeter.value))
                    ? parseFloat(berat_lamiMeter.value)
                    : 0,
            ).format("0.00");
            rowData[30] = numeral(
                !isNaN(parseFloat(berat_oppMeter.value))
                    ? parseFloat(berat_oppMeter.value)
                    : 0,
            ).format("0.00");
            rowData[31] = numeral(
                !isNaN(parseFloat(berat_kertasMeter.value))
                    ? parseFloat(berat_kertasMeter.value)
                    : 0,
            ).format("0.00");
            rowData[32] = numeral(
                !isNaN(parseFloat(berat_standardTotalMeter.value))
                    ? parseFloat(berat_standardTotalMeter.value)
                    : 0,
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
        console.log(selectedRow.find("td").eq(29).text() !== "");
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
                let idPesanan = selectedRow.find("td").eq(34).text().trim();

                if (idPesanan !== "") {
                    fetch("/deletedetail/" + idPesanan)
                        .then((response) => response.json())
                        .then((data) => {
                            alert(data);

                            // Hanya hapus row jika respons dari server bukan error
                            if (
                                data !==
                                "Data tidak bisa dihapus karena ada DO!"
                            ) {
                                table.row(selectedRow).remove().draw();
                            }
                        })
                        .catch((error) => {
                            alert("Terjadi kesalahan saat menghapus data!");
                            console.error("Error:", error);
                        });
                } else {
                    table.row(selectedRow).remove().draw();
                    alert("Data sudah terhapus dari tabel!");
                }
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

    if (btn_saveSP) {
        btn_saveSP.addEventListener("click", function(event) {
            event.preventDefault();
            simpanSP(1);
        });
    }

    if (btn_submitSP) {
        btn_submitSP.addEventListener("click", function(event) {

            event.preventDefault();

            simpanSP(2);

        });
    }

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
        // div_beratStandardMeter.style.visibility = "hidden";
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
                if (
                    createSPModalLabel.innerHTML == "Salin Surat Pesanan" ||
                    createSPModalLabel.innerHTML == "Tambah Surat Pesanan"
                ) {
                    let checkSelectedRows = $("#list_view tbody tr.selected");

                    if (checkSelectedRows.length > 0) {
                        // Remove "selected" class from previously selected rows
                        checkSelectedRows.removeClass("selected");
                    }
                    $(this).toggleClass("selected");
                    let selectedRows = table.rows(".selected").data().toArray();
                    // console.log(selectedRows);
                    qty_pesan.value = formatAngkaID(
                        parseAngkaTabel(selectedRows[0][3]),
                        5
                    );

                    harga_satuan.value = formatAngkaID(
                        parseAngkaTabel(selectedRows[0][2]),
                        5
                    );
                    ppn.value = selectedRows[0][8];
                    satuan_jual.selectedIndex = 0;
                    for (let i = 0; i < satuan_jual.length; i++) {
                        // console.log(satuanJual.selectedIndex);
                        satuan_jual.selectedIndex += 1;
                        if (
                            satuan_jual.options[satuan_jual.selectedIndex]
                                .text === selectedRows[0][5].trim()
                        ) {
                            break;
                        }
                    }
                    jenis_brg.value = selectedRows[0][33];
                    rencana_kirim.value = selectedRows[0][6];
                    terkirim.value = numeral(selectedRows[0][4]).format("0");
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
                    berat_karung.value = parseFloat(
                        selectedRows[0][9].replace(/,/g, ""),
                    );
                    index_karung.value = parseFloat(
                        selectedRows[0][10].replace(/,/g, ""),
                    );
                    berat_indexKarung.value = parseFloat(
                        selectedRows[0][11].replace(/,/g, ""),
                    );
                    berat_inner.value = parseFloat(
                        selectedRows[0][12].replace(/,/g, ""),
                    );
                    index_inner.value = parseFloat(
                        selectedRows[0][13].replace(/,/g, ""),
                    );
                    berat_indexInner.value = parseFloat(
                        selectedRows[0][14].replace(/,/g, ""),
                    );
                    berat_lami.value = parseFloat(
                        selectedRows[0][15].replace(/,/g, ""),
                    );
                    index_lami.value = parseFloat(
                        selectedRows[0][16].replace(/,/g, ""),
                    );
                    berat_indexLami.value = parseFloat(
                        selectedRows[0][17].replace(/,/g, ""),
                    );
                    berat_opp.value = parseFloat(
                        selectedRows[0][18].replace(/,/g, ""),
                    );
                    index_opp.value = parseFloat(
                        selectedRows[0][19].replace(/,/g, ""),
                    );
                    berat_indexOpp.value = parseFloat(
                        selectedRows[0][20].replace(/,/g, ""),
                    );
                    berat_kertas.value = parseFloat(
                        selectedRows[0][21].replace(/,/g, ""),
                    );
                    index_kertas.value = parseFloat(
                        selectedRows[0][22].replace(/,/g, ""),
                    );
                    berat_indexKertas.value = parseFloat(
                        selectedRows[0][23].replace(/,/g, ""),
                    );
                    biaya_lain.value = parseFloat(
                        selectedRows[0][24].replace(/,/g, ""),
                    );
                    berat_standardTotal.value = parseFloat(
                        selectedRows[0][25].replace(/,/g, ""),
                    );
                    total_cost.value = parseFloat(
                        selectedRows[0][26].replace(/,/g, ""),
                    );
                    berat_karungMeter.value = parseFloat(
                        selectedRows[0][27].replace(/,/g, ""),
                    );
                    berat_innerMeter.value = parseFloat(
                        selectedRows[0][28].replace(/,/g, ""),
                    );
                    berat_lamiMeter.value = parseFloat(
                        selectedRows[0][29].replace(/,/g, ""),
                    );
                    berat_oppMeter.value = parseFloat(
                        selectedRows[0][30].replace(/,/g, ""),
                    );
                    berat_kertasMeter.value = parseFloat(
                        selectedRows[0][31].replace(/,/g, ""),
                    );
                    berat_standardTotalMeter.value = parseFloat(
                        selectedRows[0][32].replace(/,/g, ""),
                    );
                    informasi_tambahan.value = selectedRows[0][35];
                    funcDisplayDataBrg(selectedRows[0][1]);
                    funcTampilInv(selectedRows[0][1]);
                    funcKolomBeratStandard();
                } else {
                    let checkSelectedRows = $("#list_view tbody tr.selected");

                    if (checkSelectedRows.length > 0) {
                        // Remove "selected" class from previously selected rows
                        checkSelectedRows.removeClass("selected");
                    }
                    $(this).toggleClass("selected");
                    let selectedRows = table.rows(".selected").data().toArray();
                    // console.log(selectedRows);
                    qty_pesan.value = formatAngkaID(
                        parseAngkaTabel(selectedRows[0][3]),
                        5
                    );

                    harga_satuan.value = formatAngkaID(
                        parseAngkaTabel(selectedRows[0][2]),
                        5
                    );
                    ppn.value = selectedRows[0][8];
                    satuan_jual.selectedIndex = 0;
                    for (let i = 0; i < satuan_jual.length; i++) {
                        // console.log(satuanJual.selectedIndex);
                        satuan_jual.selectedIndex += 1;
                        if (
                            satuan_jual.options[satuan_jual.selectedIndex]
                                .text === selectedRows[0][5].trim()
                        ) {
                            break;
                        }
                    }
                    jenis_brg.value = selectedRows[0][33];
                    rencana_kirim.value = selectedRows[0][6];
                    terkirim.value = numeral(selectedRows[0][4]).format("0");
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
                    berat_karung.value = parseFloat(
                        selectedRows[0][9].replace(/,/g, ""),
                    );
                    index_karung.value = parseFloat(
                        selectedRows[0][10].replace(/,/g, ""),
                    );
                    berat_indexKarung.value = parseFloat(
                        selectedRows[0][11].replace(/,/g, ""),
                    );
                    berat_inner.value = parseFloat(
                        selectedRows[0][12].replace(/,/g, ""),
                    );
                    index_inner.value = parseFloat(
                        selectedRows[0][13].replace(/,/g, ""),
                    );
                    berat_indexInner.value = parseFloat(
                        selectedRows[0][14].replace(/,/g, ""),
                    );
                    berat_lami.value = parseFloat(
                        selectedRows[0][15].replace(/,/g, ""),
                    );
                    index_lami.value = parseFloat(
                        selectedRows[0][16].replace(/,/g, ""),
                    );
                    berat_indexLami.value = parseFloat(
                        selectedRows[0][17].replace(/,/g, ""),
                    );
                    berat_opp.value = parseFloat(
                        selectedRows[0][18].replace(/,/g, ""),
                    );
                    index_opp.value = parseFloat(
                        selectedRows[0][19].replace(/,/g, ""),
                    );
                    berat_indexOpp.value = parseFloat(
                        selectedRows[0][20].replace(/,/g, ""),
                    );
                    berat_kertas.value = parseFloat(
                        selectedRows[0][21].replace(/,/g, ""),
                    );
                    index_kertas.value = parseFloat(
                        selectedRows[0][22].replace(/,/g, ""),
                    );
                    berat_indexKertas.value = parseFloat(
                        selectedRows[0][23].replace(/,/g, ""),
                    );
                    biaya_lain.value = parseFloat(
                        selectedRows[0][24].replace(/,/g, ""),
                    );
                    berat_standardTotal.value = parseFloat(
                        selectedRows[0][25].replace(/,/g, ""),
                    );
                    total_cost.value = parseFloat(
                        selectedRows[0][26].replace(/,/g, ""),
                    );
                    berat_karungMeter.value = parseFloat(
                        selectedRows[0][27].replace(/,/g, ""),
                    );
                    berat_innerMeter.value = parseFloat(
                        selectedRows[0][28].replace(/,/g, ""),
                    );
                    berat_lamiMeter.value = parseFloat(
                        selectedRows[0][29].replace(/,/g, ""),
                    );
                    berat_oppMeter.value = parseFloat(
                        selectedRows[0][30].replace(/,/g, ""),
                    );
                    berat_kertasMeter.value = parseFloat(
                        selectedRows[0][31].replace(/,/g, ""),
                    );
                    berat_standardTotalMeter.value = parseFloat(
                        selectedRows[0][32].replace(/,/g, ""),
                    );
                    informasi_tambahan.value = selectedRows[0][35];
                    funcDisplayDataBrg(selectedRows[0][1]);
                    funcTampilInv(selectedRows[0][1]);
                    funcKolomBeratStandard();
                }
            });
        }
    }

    function funcDisplayDataBrg(kodeBarangParameter) {
        // console.log(kodeBarangParameter);
        fetch("/displaybarang/" + kodeBarangParameter)
            .then((response) => response.json())
            .then((data) => {
                // console.log(data);
                let optionTagKategori = document.createElement("option");
                let optionTagSubKategori = document.createElement("option");
                const optionKategoriUtama = kategori_utama.options;

                for (let i = 0; i < optionKategoriUtama.length; i++) {
                    const option = optionKategoriUtama[i];
                    if (option.value === data[0].IdKelompokUtama) {
                        option.selected = true;
                        break;
                    }
                }
                //disable dulu karena ndak ada isi optionnya hehe
                // kategori.disabled = true;
                // sub_kategori.disabled = true;
                // nama_barang.disabled = true;
                //ngisi optionnya hehe
                optionTagKategori.value = data[0].IdKelompok;
                optionTagKategori.text = data[0].NamaKelompok;
                optionTagSubKategori.value = data[0].IdCorak;
                optionTagSubKategori.text = data[0].Corak;
                kategori.appendChild(optionTagKategori);
                sub_kategori.appendChild(optionTagSubKategori);
                //ngisi sisanya hehe
                satuan_primer.value = data[0].SatuanPrimer;
                satuan_sekunder.value = data[0].SatuanSekunder;
                satuan_tritier.value = data[0].SatuanTritier;
                funcTampilBeratStandardKGM();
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
                    berat_opp.value = data[0].BERAT_OPP3 ?? 0;
                    berat_karungMeter.value = data[0].BERAT_KARUNG2;
                    berat_innerMeter.value = data[0].BERAT_INNER2;
                    berat_lamiMeter.value = data[0].BERAT_LAMI2;
                    berat_oppMeter.value = data[0].BERAT_OPP2 ?? ".00";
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
                    parseFloat(berat_indexOpp.value) +
                    parseFloat(berat_indexLami.value)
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
                        berat_karung.value,
                    ).toFixed(2);
                    berat_innerMeter.value = parseFloat(
                        berat_inner.value,
                    ).toFixed(2);
                    berat_lamiMeter.value = parseFloat(
                        berat_lami.value,
                    ).toFixed(2);
                    berat_oppMeter.value = parseFloat(berat_opp.value).toFixed(
                        2,
                    );
                    berat_kertasMeter.value = parseFloat(
                        berat_kertas.value,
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

        const dataArray = list_view.rows().data().toArray();

        // Hapus hidden input barang sebelumnya
        form_suratPesanan
            .querySelectorAll('input[type="hidden"][name^="barang"]')
            .forEach(input => input.remove());

        dataArray.forEach((row) => {

            row.forEach((cellValue, index) => {

                const hiddenInput = document.createElement("input");

                hiddenInput.type = "hidden";
                hiddenInput.name = `barang${index}[]`;

                let value = cellValue ?? "";

                if (typeof value === "string" && value.includes(",")) {
                    value = value.replace(/,/g, "");
                }

                hiddenInput.value = value;

                form_suratPesanan.appendChild(hiddenInput);
            });

        });
    }

    function removeHiddenInputsWithoutToken() {
        // Select all hidden input elements
        const hiddenInputs = document
            .getElementById("form_suratPesanan")
            .querySelectorAll('input[type="hidden"]');

        hiddenInputs.forEach((input) => {
            // Check if the input does not have the name '_token'
            if (input.name !== "_token") {
                // console.log(input.name + " is deleted");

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

    $(document).off("click", ".btn-view-dokumentasi").on("click", ".btn-view-dokumentasi", function () {
        const idSuratPesanan = String(
            $(this).data("id") || ""
        ).trim();

        const button = $(this);

        if (!idSuratPesanan) return;

        button.prop("disabled", true);

        $(".view-dokumentasi-panel").remove();

        $.ajax({
            url: "/SuratPesanan/viewDokumentasi/" +
                encodeURIComponent(idSuratPesanan),
            type: "GET",
            dataType: "json",

            success: function (response) {
                if (!response.success || !response.files?.length) {

                    Swal.fire({
                        icon: "error",
                        title: "Gagal",
                        text: response.message ||
                            "Dokumentasi tidak ditemukan."
                    });

                    button.prop("disabled", false);
                    return;
                }

                // Cetak SP sekaligus menentukan jenis Lokal/Ekspor
                openModalPrintSP(
                    idSuratPesanan,

                    // SP selesai dimuat
                    function (modalSelector) {

                        renderDokumentasi(
                            response.files,
                            modalSelector
                        );

                        button.prop("disabled", false);
                    },

                    // Jika gagal
                    function () {
                        button.prop("disabled", false);
                    }
                );
            },

            error: function (xhr) {
                console.error(xhr.responseText);
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text: xhr.responseJSON?.message ||
                        "Gagal mengambil dokumentasi."
                });

                button.prop("disabled", false);
            }
        });
    });

    function simpanSP(statusSP) {

        const selectedRow = $("#list_view tbody tr.selected");

        if (selectedRow.length > 0 && update_button) {
            console.log("AUTO UPDATE DETAIL SEBELUM SAVE/SUBMIT");
            update_button.click();
        }

        const jumlahBarang = list_view.rows().count();

        if (jumlahBarang === 0) {
            Swal.fire({
                icon: "warning",
                title: "Data Barang Belum Ada",
                text: "Silakan tambahkan barang terlebih dahulu."
            });
            return;
        }

        if (jumlahBarang === 0) {
            Swal.fire({
                icon: "warning",
                title: "Data Barang Belum Ada",
                text: "Silakan tambahkan barang terlebih dahulu."
            });
            return;
        }

        // =====================================
        // SIAPKAN DATA FORM
        // =====================================

        function siapkanDataForm() {

            form_suratPesanan
                .querySelectorAll('input[type="hidden"][name^="barang"]')
                .forEach(input => input.remove());

            funcDatatablesIntoInput();

            return new FormData(form_suratPesanan);
        }

        const mode = createSPModalLabel.innerText.trim();
        const noSP = String(no_spText.value || "").trim();

        const modePenyesuaian =
            mode === "Penyesuaian Surat Pesanan";

        // =====================================
        // VALIDASI NOMOR SP PENYESUAIAN
        // =====================================

        if (modePenyesuaian && noSP === "") {
            Swal.fire({
                icon: "error",
                title: "Nomor SP Tidak Ditemukan",
                text: "Penyesuaian harus menggunakan Surat Pesanan yang sedang dibuka."
            });

            return;
        }

        const isPenyesuaian = modePenyesuaian;

        // ==========================================
        // VALIDASI UKURAN DOKUMENTASI
        // ==========================================

        function validasiUkuranFile(input, nama) {

            if (!input) {
                return true;
            }

            const totalSize = Array.from(input.files).reduce(
                (total, file) => total + file.size,
                0
            );

            if (totalSize > 10 * 1024 * 1024) {

                Swal.fire({
                    icon: "error",
                    title: "Ukuran " + nama + " Terlalu Besar",
                    text: "Total seluruh " + nama + " maksimal 10 MB."
                });

                return false;
            }

            return true;
        }

        if (!validasiUkuranFile(
            dokumentasiInput,
            "Dokumentasi"
        )) {
            return;
        }

        if (!validasiUkuranFile(
            dokumentasiProduksiInput,
            "Dokumentasi Produksi"
        )) {
            return;
        }

        const formData = siapkanDataForm();

        formData.set("statusSP", String(statusSP));

        // ==========================================
        // KIRIM COUNTER REV SUMBER PENYESUAIAN
        // ==========================================

        if (isPenyesuaian) {

            if (
                counterRevSumberAktif === null ||
                !Number.isInteger(counterRevSumberAktif)
            ) {
                Swal.fire({
                    icon: "error",
                    title: "CounterRev Tidak Ditemukan",
                    text: "Silakan tutup dan buka kembali Penyesuaian Surat Pesanan."
                });

                return;
            }

            formData.set(
                "counter_rev_source",
                String(counterRevSumberAktif)
            );
        }
        // =====================================
        // TENTUKAN URL DAN PROSES
        // =====================================

        let url;
        let proses;

        if (isPenyesuaian) {
            url = "/SuratPesananDraft/submit";

            proses = Number(statusSP) === 2
                ? "SUBMIT PENYESUAIAN"
                : "SAVE PENYESUAIAN";

            formData.set("no_spText", noSP);

            // =====================================
            // KIRIM INDEX DOKUMENTASI YANG DIHAPUS
            // =====================================
            dokumentasiLamaDihapus.forEach(function (index) {

                formData.append(
                    "dokumentasiLamaHapus[]",
                    String(index)
                );

            });

            // =====================================
            // KIRIM INDEX DOKUMENTASI PRODUKSI YANG DIHAPUS
            // =====================================
            dokumentasiProduksiLamaDihapus.forEach(function (index) {
                formData.append(
                    "dokumentasiProduksiLamaHapus[]",
                    String(index)
                );
            });

        } else {
            // SP BARU
            // BARU MENGGUNAKAN STORE
            url = form_suratPesanan.action;

            proses = Number(statusSP) === 2
                ? "SUBMIT"
                : "SAVE";
        }

        // =====================================
        // KONFIRMASI
        // =====================================

        Swal.fire({
            title: Number(statusSP) === 2
                ? "Submit Surat Pesanan?"
                : "Simpan Surat Pesanan?",

            text: Number(statusSP) === 2
                ? "Surat Pesanan akan langsung dikirim ke proses ACC Manager."
                : "Surat Pesanan akan disimpan sebagai draft.",

            icon: "question",
            showCancelButton: true,
            confirmButtonText: Number(statusSP) === 2
                ? "Ya, Submit"
                : "Ya, Save",
            cancelButtonText: "Batal"
        }).then(function(result) {

            if (!result.isConfirmed) return;

            // =====================================
            // KIRIM DATA
            // =====================================

            const tombol = Number(statusSP) === 2
                ? btn_submitSP
                : btn_saveSP;

            if (tombol) tombol.disabled = true;

            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                headers: {
                    "X-CSRF-TOKEN": csrfToken
                },

                success: function(response) {
                    console.log(proses + " RESPONSE:", response);
                    if (response.success === false) {
                        Swal.fire({
                            icon: "error",
                            title: "Gagal",
                            text: response.message ||
                                "Proses Surat Pesanan gagal."
                        });
                        return;
                    }

                    Swal.fire({
                        icon: "success",
                        title: "Berhasil",
                        text: response.message ||
                            "Surat Pesanan berhasil diproses.",
                        timer: 1500,
                        showConfirmButton: false

                    }).then(function() {
                        $("#createSPModal").modal("hide");
                        $("#table_SP").DataTable().ajax.reload(null, false);
                    });

                },

                error: function(xhr) {
                    console.error(
                        proses + " ERROR:",
                        xhr.responseJSON || xhr.responseText
                    );

                    Swal.fire({
                        icon: "error",
                        title: "Gagal " + proses,
                        text: xhr.responseJSON?.error ||
                            xhr.responseJSON?.message ||
                            "Terjadi kesalahan saat memproses Surat Pesanan."
                    });
                },

                complete: function() {
                    if (tombol) tombol.disabled = false;
                }
            });
        });
    }

    function parseAngkaInputID(value) {
        const cleaned = String(value ?? "").trim().replace(/\./g, "").replace(",", ".");

        if (cleaned === "") {
            return NaN;
        }

        const number = Number(cleaned);
        return Number.isFinite(number) ? number : NaN;
    }

    function parseAngkaTabel(value) {
        const cleaned = String(value ?? "").trim().replace(/,/g, "");
        const number = Number(cleaned);

        return Number.isFinite(number) ? number : NaN;
    }

    function formatAngkaID(value, maxFractionDigits = 5) {
        const number = Number(value);

        if (!Number.isFinite(number)) {
            return "";
        }

        return new Intl.NumberFormat("id-ID", {
            useGrouping: true,
            maximumFractionDigits: maxFractionDigits
        }).format(number);
    }

    function pasangFormatAngkaIndonesia(input, maxFractionDigits = 5) {
        if (!input) return;

        input.setAttribute("inputmode", "decimal");
        input.addEventListener("input", function () {
            const original = this.value;
            const cursor = this.selectionStart ?? original.length;

            const digitBeforeCursor = original.slice(0, cursor).replace(/\D/g, "").length;
            const cleaned = original.replace(/\./g, "").replace(/[^\d,]/g, "");
            const hasDecimal = cleaned.includes(",");
            const parts = cleaned.split(",");

            let integerPart = (parts[0] || "").replace(/\D/g, "");
            let decimalPart = parts.slice(1).join("").replace(/\D/g, "").slice(0, maxFractionDigits);

            integerPart = integerPart.replace(/^0+(?=\d)/, "");

            const formattedInteger = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            this.value = formattedInteger + (hasDecimal ? "," + decimalPart : "");

            let newPosition = 0;
            let digitCount = 0;

            while (newPosition < this.value.length && digitCount < digitBeforeCursor) {
                if (/\d/.test(this.value[newPosition])) {
                    digitCount++;
                }
                newPosition++;
            }

            this.setSelectionRange(newPosition, newPosition);
        });

        input.addEventListener("blur", function () {
            const number = parseAngkaInputID(this.value);

            this.value = Number.isFinite(number)
                ? formatAngkaID(number, maxFractionDigits)
                : "";
        });
    }


    // =====================================================
    // PREVIEW CETAK SURAT PESANAN
    // Modal: previewSPModal
    // =====================================================
    function formatTanggalCetakSP(value, format = "DMY") {

        if (!value) return "";

        const raw = String(value).trim().substring(0, 10);

        const match = raw.match(/^(\d{4})-(\d{2})-(\d{2})$/);

        if (!match) return raw;

        const tahun = match[1];
        const bulan = match[2];
        const hari = match[3];

        if (format === "MDY") {
            return `${bulan}-${hari}-${tahun}`;
        }

        return `${hari}/${bulan}/${tahun}`;
    }


    // =====================================================
    // FORMAT ANGKA CETAK
    // DataTable menggunakan koma sebagai pemisah ribuan.
    // =====================================================

    function formatAngkaCetakSP(value, decimal = 2) {

        const cleaned = String(value ?? "")
            .trim()
            .replace(/,/g, "");

        const number = Number(cleaned);

        if (!Number.isFinite(number)) {
            return "";
        }

        return number.toLocaleString("en-US", {
            minimumFractionDigits: decimal,
            maximumFractionDigits: decimal
        });
    }


    // =====================================================
    // AMBIL NAMA JENIS BARANG
    // =====================================================

    function getJenisBarangCetakSP(idJenis) {

        const option = Array.from(jenis_brg.options).find(function (item) {

            return String(item.value) === String(idJenis);

        });

        return option ? option.text.trim() : "";
    }


    // =====================================================
    // SET TEXT KE ELEMEN PREVIEW
    // =====================================================

    function setTextPreviewSP(id, value) {

        const element = document.getElementById(id);

        if (element) {
            element.textContent = value ?? "";
        }
    }


    // =====================================================
    // RENDER HEADER SURAT PESANAN
    // =====================================================

    function renderHeaderCetakSP(customer, sales) {

        const nomorSP = String(no_spText.value || "").trim();

        setTextPreviewSP(
            "nomor_spSpan",
            "No. " + (nomorSP || "-")
        );

        setTextPreviewSP(
            "tgl_pesanKolom",
            formatTanggalCetakSP(tgl_pesan.value)
        );

        setTextPreviewSP(
            "nama_customerKolom",
            customer.NamaCust || ""
        );

        setTextPreviewSP(
            "alamat_kantorKolom",
            customer.Alamat || ""
        );

        setTextPreviewSP(
            "alamat_kirimKolom",
            customer.AlamatKirim || ""
        );

        setTextPreviewSP(
            "no_poKolom",
            no_po.value || ""
        );

        setTextPreviewSP(
            "tgl_poKolom",
            formatTanggalCetakSP(tgl_po.value)
        );

        // ==========================================
        // PEMBAYARAN
        // ==========================================

        setTextPreviewSP(
            "jenis_bayarKolom",
            jenis_bayar.value
                ? jenis_bayar.options[jenis_bayar.selectedIndex].text.trim()
                : ""
        );

        setTextPreviewSP(
            "syarat_bayarKolom",
            syarat_bayar.value || "0"
        );

        setTextPreviewSP(
            "keterangan_kolom",
            keterangan.value || ""
        );

        // ==========================================
        // SALES DAN TANDA TANGAN
        // ==========================================

        const namaSales =
            sales?.NamaSales ||
            (
                list_sales.selectedIndex >= 0
                    ? list_sales.options[list_sales.selectedIndex].text.trim()
                    : ""
            );

        setTextPreviewSP(
            "previewSPNamaSales",
            namaSales
        );

        const gambarTtd = document.getElementById("previewSPTtdSales");

        if (gambarTtd) {

            gambarTtd.removeAttribute("src");

            if (sales?.FotoTtd) {

                gambarTtd.src = sales.FotoTtd;
                gambarTtd.style.display = "block";

            } else {

                gambarTtd.style.display = "none";
            }
        }
    }


    // =====================================================
    // RENDER DETAIL BARANG DARI DATATABLE list_view
    // =====================================================

    function renderDetailCetakSP() {

        const detailRows = list_view
            .rows()
            .data()
            .toArray();

        const tbody = document.getElementById("table_sp_print_body");

        if (!tbody) {
            console.error("Elemen table_sp_print_body tidak ditemukan.");
            return;
        }

        tbody.innerHTML = "";

        // ==========================================
        // JIKA DETAIL KOSONG
        // ==========================================

        if (detailRows.length === 0) {

            const tr = document.createElement("tr");

            const td = document.createElement("td");

            td.colSpan = 5;
            td.textContent = "Tidak ada detail barang";
            td.style.textAlign = "center";

            tr.appendChild(td);
            tbody.appendChild(tr);

            setTextPreviewSP("rencana_kirimKolom", "");

            return;
        }

        // ==========================================
        // MAPPING DATA BARANG
        // ==========================================

        detailRows.forEach(function (row, index) {

            // Mapping kolom DataTable:
            //
            // 0  = Nama Barang
            // 1  = Kode Barang
            // 2  = Harga Satuan
            // 3  = Quantity
            // 4  = Terkirim
            // 5  = Satuan
            // 6  = Rencana Kirim
            // 33 = ID Jenis Barang
            // 34 = ID Pesanan
            // 35 = Informasi Tambahan

            const namaBarang = row[0] ?? "";
            const kodeBarang = row[1] ?? "";
            const hargaSatuan = row[2] ?? "";
            const quantity = row[3] ?? "";
            const satuan = row[5] ?? "";
            const idJenisBarang = row[33] ?? "";

            const namaJenisBarang =
                getJenisBarangCetakSP(idJenisBarang);

            const tr = document.createElement("tr");

            // NO.
            const tdNo = document.createElement("td");

            tdNo.textContent = index + 1;

            tr.appendChild(tdNo);

            // TYPE BARANG
            const tdBarang = document.createElement("td");

            const boldJenis = document.createElement("b");

            boldJenis.textContent = namaJenisBarang;

            tdBarang.appendChild(boldJenis);

            tdBarang.appendChild(document.createElement("br"));

            tdBarang.appendChild(
                document.createTextNode(namaBarang)
            );

            tr.appendChild(tdBarang);

            // KODE BARANG
            const tdKode = document.createElement("td");

            tdKode.textContent = kodeBarang;

            tr.appendChild(tdKode);

            // QUANTITY
            const tdQty = document.createElement("td");

            tdQty.textContent =
                formatAngkaCetakSP(quantity, 2) +
                (satuan ? " " + satuan : "");

            tr.appendChild(tdQty);

            // HARGA SATUAN
            const tdHarga = document.createElement("td");

            tdHarga.textContent =
                formatAngkaCetakSP(hargaSatuan, 5);

            tr.appendChild(tdHarga);

            tbody.appendChild(tr);

        });

        // ==========================================
        // RENCANA KIRIM
        // Mengikuti format SP yang menggunakan
        // tanggal detail pertama.
        // ==========================================

        setTextPreviewSP(
            "rencana_kirimKolom",
            formatTanggalCetakSP(detailRows[0][6], "MDY")
        );
    }


    // =====================================================
    // PROSES PREVIEW CETAK SP
    // =====================================================

    function prosesPreviewCetakSP(customer, sales) {

        // Render header terbaru
        renderHeaderCetakSP(customer, sales);

        // Render detail terbaru
        renderDetailCetakSP();

        // Tidak menyimpan data ke database.
        // Tidak mengubah CounterRev.
    }


   // ==========================================
    // TAMPILKAN PREVIEW DI ATAS CREATE SP
    // ==========================================

    function tampilkanPreviewSP() {

        const createModal = document.getElementById("createSPModal");
        const previewModal = document.getElementById("previewSPModal");

        if (!createModal || !previewModal) {

            console.error("Modal Create SP atau Preview SP tidak ditemukan.");

            return;
        }

        if (!createModal.classList.contains("show")) {

            console.error("Create SP belum terbuka.");

            return;
        }

        // Pastikan keduanya merupakan elemen terpisah
        if (createModal.contains(previewModal)) {

            console.error(
                "previewSPModal masih berada di dalam createSPModal. Periksa penutup div Blade."
            );

            return;
        }

        // Atur urutan layer
        createModal.style.zIndex = "1055";
        previewModal.style.zIndex = "1070";

        // Bootstrap 5
        if (window.bootstrap && bootstrap.Modal) {

            const previewInstance =
                bootstrap.Modal.getOrCreateInstance(
                    previewModal,
                    {
                        backdrop: true,
                        keyboard: true,
                        focus: true
                    }
                );

            previewInstance.show();

        } else {

            console.error("Bootstrap 5 Modal tidak tersedia.");

        }

    }

    $(document)
    .off("click.previewSP", "#btn_previewSP")
    .on("click.previewSP", "#btn_previewSP", function (event) {

        event.preventDefault();

        const button = $(this);

        const detailRows = list_view
            .rows()
            .data()
            .toArray();

        // ==========================================
        // VALIDASI DETAIL BARANG
        // ==========================================

        if (detailRows.length === 0) {

            Swal.fire({
                icon: "warning",
                title: "Detail Barang Kosong",
                text: "Tambahkan barang terlebih dahulu."
            });

            return;
        }

        // ==========================================
        // VALIDASI CUSTOMER
        // ==========================================

        if (!list_customer.value) {

            Swal.fire({
                icon: "warning",
                title: "Customer Belum Dipilih",
                text: "Silakan pilih Customer terlebih dahulu."
            });

            return;
        }

        // ==========================================
        // AMBIL DATA DROPDOWN
        // ==========================================

        const idCustomer = String(list_customer.value).trim();

        const idSales = String(list_sales.value || "").trim();

        const selectedCustomer =
            list_customer.options[list_customer.selectedIndex];

        const namaCustomer = selectedCustomer.text
            .split("|")[0]
            .trim();

        const namaSales = list_sales.selectedIndex >= 0
            ? list_sales.options[list_sales.selectedIndex].text.trim()
            : "";

        console.log("PREVIEW CUSTOMER:", idCustomer);
        console.log("PREVIEW SALES:", idSales);

        // ==========================================
        // TAMPILKAN PREVIEW SEGERA
        // TANPA MENUNGGU AJAX
        // ==========================================

        prosesPreviewCetakSP(
            {
                NamaCust: namaCustomer,
                Alamat: "Memuat alamat...",
                AlamatKirim: "Memuat alamat..."
            },
            {
                NamaSales: namaSales,
                FotoTtd: null
            }
        );

        // Buka preview di depan Create SP
        tampilkanPreviewSP();

        // ==========================================
        // TAMPILKAN STATUS LOADING DATA
        // ==========================================

        $("#previewSPError")
            .hide()
            .text("");

        $("#previewSPLoading")
            .show()
            .text("Mengambil informasi Customer dan Sales...");

        button.prop("disabled", true);

        // ==========================================
        // AMBIL INFORMASI CUSTOMER DAN SALES
        // ==========================================

        $.ajax({
            url: window.previewSPInfoUrl,
            type: "GET",
            dataType: "json",
            global: false,
            timeout: 20000,

            // ==========================================
            // NONAKTIFKAN GLOBAL LOADING SCREEN
            // KHUSUS REQUEST PREVIEW SP
            // ==========================================

            beforeSend: function () {

                $("#loading-screen").css("display", "none");

            },

            data: {
                id_customer: idCustomer,
                id_sales: idSales
            },

            success: function (response) {

                if (!response.success || !response.customer) {

                    $("#previewSPLoading").hide();

                    $("#previewSPError")
                        .text(response.message || "Informasi Customer tidak ditemukan.")
                        .show();

                    return;
                }

                // ======================================
                // UPDATE DATA PADA PREVIEW
                // ======================================

                prosesPreviewCetakSP(
                    response.customer,
                    response.sales
                );

                $("#previewSPLoading").hide();

                $("#previewSPError").hide();

                console.log("PREVIEW SP BERHASIL:", response);

            },

            error: function (xhr, textStatus, errorThrown) {

                console.error("PREVIEW SP ERROR:", {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    textStatus: textStatus,
                    errorThrown: errorThrown,
                    response: xhr.responseJSON || xhr.responseText
                });

                $("#previewSPLoading").hide();

                let pesan = "Gagal mengambil informasi Customer dan Sales.";

                if (textStatus === "timeout") {

                    pesan = "Request melebihi batas waktu 20 detik.";

                } else if (xhr.responseJSON?.message) {

                    pesan = xhr.responseJSON.message;

                } else if (xhr.status === 404) {

                    pesan = "Endpoint Preview SP tidak ditemukan.";

                } else if (xhr.status === 500) {

                    pesan = "Terjadi kesalahan pada Controller Preview SP.";
                }

                $("#previewSPError")
                    .text(pesan)
                    .show();

            },

            // ==========================================
            // WAJIB SEMBUNYIKAN LOADING SCREEN
            // ==========================================

            complete: function () {

                $("#loading-screen").css("display", "none");

                button.prop("disabled", false);

            }

        });

    });


    // =====================================================
    // TUTUP PREVIEW SAJA
    // CREATE SP TETAP TERBUKA
    // =====================================================

    $(document)
        .off("click.previewSPClose",
            "#btnClosePreviewSP, #btnTutupPreviewSP")
        .on("click.previewSPClose",
            "#btnClosePreviewSP, #btnTutupPreviewSP",
            function (event) {

                event.preventDefault();

                const previewModal = document.getElementById("previewSPModal");

                if (window.bootstrap && bootstrap.Modal) {

                    bootstrap.Modal
                        .getOrCreateInstance(previewModal)
                        .hide();

                } else {

                    $(previewModal).modal("hide");

                }

            });


        // ==========================================
        // SET Z-INDEX PREVIEW DAN BACKDROP
        // ==========================================

        $(document)
            .off("shown.bs.modal.previewSP", "#previewSPModal")
            .on("shown.bs.modal.previewSP", "#previewSPModal", function () {

                const createModal = document.getElementById("createSPModal");
                const previewModal = document.getElementById("previewSPModal");

                // Pastikan Create tetap terbuka
                createModal.style.zIndex = "1055";

                // Preview berada paling depan
                previewModal.style.zIndex = "1070";

                // Ambil backdrop milik Preview
                const backdrops = document.querySelectorAll(".modal-backdrop");

                if (backdrops.length >= 2) {

                    const backdropPreview = backdrops[backdrops.length - 1];

                    backdropPreview.classList.add("preview-sp-backdrop");

                    backdropPreview.style.zIndex = "1060";
                }

                document.body.classList.add("modal-open");

            });


        // ==========================================
        // KETIKA PREVIEW DITUTUP
        // ==========================================

        $(document)
            .off("hidden.bs.modal.previewSP", "#previewSPModal")
            .on("hidden.bs.modal.previewSP", "#previewSPModal", function () {

                const createModal = document.getElementById("createSPModal");

                if (createModal && createModal.classList.contains("show")) {

                    document.body.classList.add("modal-open");

                    createModal.style.zIndex = "1055";

                }

            });

    // =====================================================
    // PERTAHANKAN BODY MODAL-OPEN
    // Ketika preview ditutup, createSPModal tetap aktif
    // =====================================================

    $(document).on("hidden.bs.modal", ".modal", function () {

        if ($(".modal.show").length > 0) {

            $("body").addClass("modal-open");

        } else {

            $("body").removeClass("modal-open");

        }

    });





    // function formatangka(objek) {
    //     console.log(objek);
    //     let parts = objek.toFixed(3).split('.');
    //     parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    //     return parts.join('.');
    //   }

    //#endregion
});
