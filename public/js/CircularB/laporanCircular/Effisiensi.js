jQuery(function ($) {
    let csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    let tanggal = document.getElementById("tanggal");
    let btn_afalan = document.getElementById("btn_afalan");
    let btn_batal = document.getElementById("btn_batal");
    let btn_proses = document.getElementById("btn_proses");
    let btn_excel = document.getElementById("btn_excel");
    let table_atas = $("#table_atas").DataTable({
        // columnDefs: [{ targets: [5, 6], visible: false }],
        columnDefs: [
            {
                targets: 3,
                width: "400px",
            }],
        paging: false,
        scrollY: "500px",
        // scrollX: "300px",
        scrollX: true,
        scrollCollapse: true,

    });

    let table_bawah = $("#table_bawah").DataTable({
        // columnDefs: [{ targets: [5, 6], visible: false }],
        columnDefs: [
            {
                targets: 2,
                width: "500px",
            }],
        paging: false,
        scrollY: "500px",
        // scrollX: "300px",
        scrollX: true,
        scrollCollapse: true,

    });
    let kodeExcel = 0;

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

    $("#table_atas").css("width", "200%");
    table_atas.columns.adjust().draw();

    $("#table_bawah").css("width", "200%");
    table_bawah.columns.adjust().draw();

    $("#table_atas").closest('.dataTables_wrapper').hide();
    $("#table_bawah").closest('.dataTables_wrapper').hide();

    tanggal.valueAsDate = new Date();
    tanggal.focus();
    tanggal.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            btn_proses.focus();
        }
    });

    btn_excel.addEventListener("click", function (event) {
        event.preventDefault();

        if (kodeExcel === 1) {
            let dt = table_atas;

            let tgl = new Date(tanggal.value);
            let bulan = String(tgl.getMonth() + 1).padStart(2, '0');
            let hari = String(tgl.getDate()).padStart(2, '0');
            let tahun = tgl.getFullYear();
            let tglFormat = `${bulan}/${hari}/${tahun}`;

            let headerTitle = ["LAPORAN KEGIATAN MESIN PER HARI"];
            let headerPeriode = [`PERIODE ${tglFormat}`];

            let header1 = [
                "NO", "NO MESIN", "NAMA BARANG",
                "BENANG", "",
                "PAGI", "", "",
                "SORE", "", "",
                "MALAM", "", "",
                "RATA-RATA", "", "",
                "TTL METER"
            ];

            let header2 = [
                "", "", "",
                "WARP", "WEFT",
                "RPM", "Eff", "Mtr",
                "RPM", "Eff", "Mtr",
                "RPM", "Eff", "Mtr",
                "RPM", "Eff", "Mtr",
                ""
            ];

            function toNumber(value) {
                if (value === null || value === undefined || value === "") {
                    return 0;
                }

                let number = Number(value);
                return Number.isFinite(number) ? number : 0;
            }

            function round2(value) {
                return Math.round(
                    (toNumber(value) + Number.EPSILON) * 100
                ) / 100;
            }

            function avg(arr) {
                if (arr.length === 0) return 0;

                return arr.reduce((a, b) => {
                    return a + toNumber(b);
                }, 0) / arr.length;
            }

            // Pembulatan RPM: desimal >= 0.7 ikut atas
            function roundRpm(value) {
                let hasil = toNumber(value);
                let desimal = hasil - Math.floor(hasil);

                return desimal >= 0.7
                    ? Math.ceil(hasil)
                    : Math.floor(hasil);
            }

            // Eff tertimbang berdasarkan meter per shift
            function weightedAvgEff(arr) {
                if (arr.length === 0) return 0;

                let totalEffMtr = arr.reduce((total, item) => {
                    return total + (
                        toNumber(item.eff) * toNumber(item.mtr)
                    );
                }, 0);

                let totalMtr = arr.reduce((total, item) => {
                    return total + toNumber(item.mtr);
                }, 0);

                return totalMtr === 0 ? 0 : totalEffMtr / totalMtr;
            }

            // Rata-rata Eff tertimbang berdasarkan Rata_Mtr
            function weightedAvgRataEff(effArr, mtrArr) {
                if (effArr.length === 0 || mtrArr.length === 0) {
                    return 0;
                }

                let totalEffMtr = 0;
                let totalMtr = 0;

                for (let i = 0; i < effArr.length; i++) {
                    let eff = toNumber(effArr[i]);
                    let mtr = toNumber(mtrArr[i]);

                    totalEffMtr += eff * mtr;
                    totalMtr += mtr;
                }

                return totalMtr === 0 ? 0 : totalEffMtr / totalMtr;
            }

            // Membuat penampung summary
            function createSummary(label = "") {
                return {
                    label: label,

                    start: "",
                    end: "",

                    Eff_P: [],
                    Eff_S: [],
                    Eff_M: [],

                    Rata_Rpm: [],
                    Rata_Eff: [],
                    Rata_Mtr: [],

                    SumMtr_P: 0,
                    SumMtr_S: 0,
                    SumMtr_M: 0,
                    SumTot_Mtr: 0,

                    EfektivitasMesin: ""
                };
            }

            // Memasukkan data ke penampung summary
            function addSummary(r, d) {
                if (!r.start) {
                    r.start = d.No_Mesin;
                }

                r.end = d.No_Mesin;

                r.Eff_P.push({
                    eff: toNumber(d.Eff_P),
                    mtr: toNumber(d.Mtr_P)
                });

                r.Eff_S.push({
                    eff: toNumber(d.Eff_S),
                    mtr: toNumber(d.Mtr_S)
                });

                r.Eff_M.push({
                    eff: toNumber(d.Eff_M),
                    mtr: toNumber(d.Mtr_M)
                });

                r.Rata_Rpm.push(toNumber(d.Rata_Rpm));
                r.Rata_Eff.push(toNumber(d.Rata_Eff));
                r.Rata_Mtr.push(toNumber(d.Rata_Mtr));

                r.SumMtr_P += toNumber(d.Mtr_P);
                r.SumMtr_S += toNumber(d.Mtr_S);
                r.SumMtr_M += toNumber(d.Mtr_M);
                r.SumTot_Mtr += toNumber(d.Tot_Mtr);

                r.EfektivitasMesin = d.EfektivitasMesin;
            }

            let ws_data = [];

            ws_data.push(headerTitle);
            ws_data.push(headerPeriode);
            ws_data.push([]);
            ws_data.push(header1);
            ws_data.push(header2);

            let rows = dt.rows({
                search: 'applied',
                order: 'applied'
            }).data().toArray();

            /* =====================================================
               SUMMARY PREFIX
            ===================================================== */

            let prefixCount = {};
            let currentPrefix = null;

            let prefixSummary = createSummary();

            // Total akhir hanya dihitung dari summary prefix
            let totalSumMtr_P = 0;
            let totalSumMtr_S = 0;
            let totalSumMtr_M = 0;
            let totalSumTot_Mtr = 0;

            function pushPrefixSummary(r) {
                if (!r.start) return;

                let label = `${r.start} sampai ${r.end}`;

                ws_data.push([
                    "",
                    label,
                    "",
                    "EFEKTIVITAS MESIN",
                    toNumber(r.EfektivitasMesin),

                    // PAGI
                    "",
                    round2(weightedAvgEff(r.Eff_P)),
                    Math.round(r.SumMtr_P),

                    // SORE
                    "",
                    round2(weightedAvgEff(r.Eff_S)),
                    Math.round(r.SumMtr_S),

                    // MALAM
                    "",
                    round2(weightedAvgEff(r.Eff_M)),
                    Math.round(r.SumMtr_M),

                    // RATA-RATA RPM
                    roundRpm(avg(r.Rata_Rpm.map(roundRpm))),

                    // RATA-RATA EFF TERTIMBANG
                    round2(weightedAvgRataEff(
                        r.Rata_Eff,
                        r.Rata_Mtr
                    )),

                    // RATA-RATA METER
                    Math.round(avg(r.Rata_Mtr)),

                    // TOTAL METER
                    Math.round(r.SumTot_Mtr)
                ]);

                totalSumMtr_P += r.SumMtr_P;
                totalSumMtr_S += r.SumMtr_S;
                totalSumMtr_M += r.SumMtr_M;
                totalSumTot_Mtr += r.SumTot_Mtr;
            }

            /* =====================================================
               RANGE SUMMARY
            ===================================================== */

            let rangeSummary = {
                "60": createSummary("SM-01 - SM-60"),
                "68": createSummary("SM-61 - SM-68"),
                "71": createSummary("SM-69 - SM-71")
            };

            let summaryDone = {
                "60": false,
                "68": false,
                "71": false
            };

            function pushRangeSummary(r) {
                if (!r.start) return;

                ws_data.push([
                    "",
                    r.label,
                    "",
                    "EFEKTIVITAS MESIN",
                    toNumber(r.EfektivitasMesin),

                    // PAGI
                    "",
                    round2(weightedAvgEff(r.Eff_P)),
                    Math.round(r.SumMtr_P),

                    // SORE
                    "",
                    round2(weightedAvgEff(r.Eff_S)),
                    Math.round(r.SumMtr_S),

                    // MALAM
                    "",
                    round2(weightedAvgEff(r.Eff_M)),
                    Math.round(r.SumMtr_M),

                    // RATA-RATA RPM
                    roundRpm(avg(r.Rata_Rpm.map(roundRpm))),

                    // RATA-RATA EFF TERTIMBANG
                    round2(weightedAvgRataEff(
                        r.Rata_Eff,
                        r.Rata_Mtr
                    )),

                    // RATA-RATA METER
                    Math.round(avg(r.Rata_Mtr)),

                    // TOTAL METER
                    Math.round(r.SumTot_Mtr)
                ]);

                ws_data.push([]);
            }

            /* =====================================================
               LOOP DATA
            ===================================================== */

            for (let i = 0; i < rows.length; i++) {
                let d = rows[i];

                let noMesin = parseInt(
                    d.No_Mesin.split("-")[1],
                    10
                );

                let prefix = d.No_Mesin.split("-")[0].trim();

                // -----------------------------------------------
                // 1. SUMMARY PREFIX BERUBAH
                // -----------------------------------------------

                if (currentPrefix !== prefix) {

                    if (currentPrefix !== null) {
                        pushPrefixSummary(prefixSummary);
                    }

                    currentPrefix = prefix;

                    prefixCount[prefix] = 0;

                    prefixSummary = createSummary();
                }

                prefixCount[prefix]++;

                // -----------------------------------------------
                // 2. MASUKKAN DATA KE SUMMARY PREFIX
                // -----------------------------------------------

                addSummary(prefixSummary, d);

                // -----------------------------------------------
                // 3. TENTUKAN RANGE SUMMARY
                // -----------------------------------------------

                let rangeKey =
                    noMesin <= 60 ? "60" :
                        noMesin <= 68 ? "68" :
                            "71";

                addSummary(rangeSummary[rangeKey], d);

                // -----------------------------------------------
                // 4. TAMPILKAN RANGE SUMMARY SEBELUM MESIN BERIKUTNYA
                // -----------------------------------------------

                // SM-01 - SM-60 ditampilkan sebelum SM-61
                if (
                    !summaryDone["60"] &&
                    prefix === "SM" &&
                    noMesin > 60
                ) {
                    pushRangeSummary(rangeSummary["60"]);
                    summaryDone["60"] = true;
                }

                // SM-61 - SM-68 ditampilkan sebelum SM-69
                if (
                    !summaryDone["68"] &&
                    prefix === "SM" &&
                    noMesin > 68
                ) {
                    pushRangeSummary(rangeSummary["68"]);
                    summaryDone["68"] = true;
                }

                // -----------------------------------------------
                // 5. DATA MESIN
                // -----------------------------------------------

                ws_data.push([
                    // NO
                    Math.round(prefixCount[prefix]),

                    d.No_Mesin,
                    d.NAMA_BRG || "",
                    d.Bng_Warp || "",
                    d.Bng_Weft || "",

                    // PAGI
                    Math.round(toNumber(d.Rpm_P)),
                    round2(d.Eff_P),
                    Math.round(toNumber(d.Mtr_P)),

                    // SORE
                    Math.round(toNumber(d.Rpm_S)),
                    round2(d.Eff_S),
                    Math.round(toNumber(d.Mtr_S)),

                    // MALAM
                    Math.round(toNumber(d.Rpm_M)),
                    round2(d.Eff_M),
                    Math.round(toNumber(d.Mtr_M)),

                    // RATA-RATA RPM
                    roundRpm(d.Rata_Rpm),

                    // RATA-RATA EFF
                    round2(d.Rata_Eff),

                    // RATA-RATA METER
                    Math.round(toNumber(d.Rata_Mtr)),

                    // TOTAL METER
                    Math.round(toNumber(d.Tot_Mtr))
                ]);
            }

            /* =====================================================
               SUMMARY RANGE TERAKHIR
            ===================================================== */

            // SM-69 - SM-71 ditampilkan terlebih dahulu
            if (
                !summaryDone["71"] &&
                rangeSummary["71"].start
            ) {
                pushRangeSummary(rangeSummary["71"]);
                summaryDone["71"] = true;
            }

            // Jika range 60 belum ditampilkan
            if (
                !summaryDone["60"] &&
                rangeSummary["60"].start
            ) {
                pushRangeSummary(rangeSummary["60"]);
                summaryDone["60"] = true;
            }

            // Jika range 68 belum ditampilkan
            if (
                !summaryDone["68"] &&
                rangeSummary["68"].start
            ) {
                pushRangeSummary(rangeSummary["68"]);
                summaryDone["68"] = true;
            }

            /* =====================================================
               SUMMARY PREFIX TERAKHIR
            ===================================================== */

            // SM-01 sampai SM-71 ditampilkan setelah summary range
            if (rows.length > 0) {
                pushPrefixSummary(prefixSummary);
            }

            /* =====================================================
               TOTAL AKHIR
            ===================================================== */

            ws_data.push([
                "",                         // A
                "",                         // B
                "",                         // C
                "",                         // D
                "",                         // E
                "TOTAL MTR",                // F
                "",                         // G
                Math.round(totalSumMtr_P),  // H
                "",                         // I
                "",                         // J
                Math.round(totalSumMtr_S),  // K
                "",                         // L
                "",                         // M
                Math.round(totalSumMtr_M),  // N
                "",                         // O
                "",                         // P
                "",                         // Q
                Math.round(totalSumTot_Mtr) // R
            ]);

            /* =====================================================
               EXPORT EXCEL
            ===================================================== */

            let ws = XLSX.utils.aoa_to_sheet(ws_data);

            // FORMAT ANGKA EXCEL
            let range = XLSX.utils.decode_range(ws['!ref']);

            for (let R = range.s.r; R <= range.e.r; R++) {
                for (let C = range.s.c; C <= range.e.c; C++) {

                    let cellAddress = XLSX.utils.encode_cell({
                        r: R,
                        c: C
                    });

                    let cell = ws[cellAddress];

                    if (!cell || cell.t !== 'n') continue;

                    // NO: A
                    if (C === 0) {
                        cell.z = '#,##0';
                    }
                    // RPM per shift: F, I, L
                    else if ([5, 8, 11].includes(C)) {
                        cell.z = '#,##0';
                    }
                    // RATA-RATA RPM dan METER: O, Q
                    else if ([14, 16].includes(C)) {
                        cell.z = '#,##0';
                    }
                    // TTL METER: R
                    else if (C === 17) {
                        cell.z = '#,##0';
                    }
                    // METER per shift: H, K, N
                    else if ([7, 10, 13].includes(C)) {
                        cell.z = '#,##0';
                    }
                    // Kolom angka lainnya
                    else {
                        cell.z = '#,##0.00';
                    }
                }
            }

            ws['!merges'] = [
                // Judul dan periode
                { s: { r: 0, c: 0 }, e: { r: 0, c: 17 } },
                { s: { r: 1, c: 0 }, e: { r: 1, c: 17 } },

                // Header utama
                { s: { r: 3, c: 0 }, e: { r: 4, c: 0 } },
                { s: { r: 3, c: 1 }, e: { r: 4, c: 1 } },
                { s: { r: 3, c: 2 }, e: { r: 4, c: 2 } },

                // Benang
                { s: { r: 3, c: 3 }, e: { r: 3, c: 4 } },

                // Pagi
                { s: { r: 3, c: 5 }, e: { r: 3, c: 7 } },

                // Sore
                { s: { r: 3, c: 8 }, e: { r: 3, c: 10 } },

                // Malam
                { s: { r: 3, c: 11 }, e: { r: 3, c: 13 } },

                // Rata-rata
                { s: { r: 3, c: 14 }, e: { r: 3, c: 16 } },

                // Total meter
                { s: { r: 3, c: 17 }, e: { r: 4, c: 17 } }
            ];

            ws['!cols'] = [
                { wch: 6 },
                { wch: 15 },
                { wch: 35 },
                { wch: 20 },
                { wch: 20 },
                { wch: 10 },
                { wch: 10 },
                { wch: 12 },
                { wch: 10 },
                { wch: 10 },
                { wch: 12 },
                { wch: 10 },
                { wch: 10 },
                { wch: 12 },
                { wch: 12 },
                { wch: 12 },
                { wch: 12 },
                { wch: 15 }
            ];

            let wb = XLSX.utils.book_new();

            XLSX.utils.book_append_sheet(
                wb,
                ws,
                "LaporanEffisiensi"
            );

            let fileDate = `${bulan}-${hari}-${tahun}`;

            XLSX.writeFile(
                wb,
                `LaporanEffisiensi_${fileDate}.xlsx`
            );
        }

        else if (kodeExcel === 2) {
            // Ambil data dari DataTable
            let dt = $("#table_bawah").DataTable();
            let data = dt.rows().data().toArray();

            if (data.length === 0) {
                Swal.fire({
                    icon: "info",
                    title: "Info!",
                    text: "Tidak ada data untuk diexport.",
                });
                return;
            }

            // === Ambil tanggal dari input ===
            let tgl = new Date(tanggal.value);

            // Format tanggal ke: 3/November/2025
            let options = { day: "numeric", month: "long", year: "numeric" };
            let formattedDate = tgl.toLocaleDateString("id-ID", options);
            formattedDate = formattedDate.replace(" ", "/").replace(" ", "/");

            // === 0️⃣ Header paling atas ===
            let title1 = ["LAPORAN KEGIATAN MESIN PER HARI (AFALAN)"];
            let title2 = [`PERIODE ${formattedDate}`];

            // === 1️⃣ Header tabel ===
            let header1 = [
                "NO MESIN", "RPM", "NAMA BARANG",
                "BENANG", "", "AFALAN", "", "TOTAL METER"
            ];
            let header2 = [
                "", "", "", "WARP", "WEFT", "WA", "WE", ""
            ];

            // === 2️⃣ Siapkan data isi ===
            let body = data.map(row => {
                let mtr_p = parseFloat(row.Mtr_P) || 0;
                let mtr_s = parseFloat(row.Mtr_S) || 0;
                let mtr_m = parseFloat(row.Mtr_M) || 0;
                let total = mtr_p + mtr_s + mtr_m;

                return [
                    row.No_Mesin,
                    row.Rpm,
                    row.NAMA_BRG,
                    row.Bng_Warp,
                    row.Bng_Weft,
                    row.AfalanWA,
                    row.AfalanWE,
                    total.toFixed(2)
                ];
            });

            // === 3️⃣ Gabungkan semua data ke worksheet ===
            let ws_data = [title1, title2, [], header1, header2, ...body]; // baris kosong setelah judul

            // === 4️⃣ Buat worksheet ===
            let ws = XLSX.utils.aoa_to_sheet(ws_data);

            // === 5️⃣ Merge header ===
            ws["!merges"] = [
                // Judul besar (baris 1 dan 2)
                { s: { r: 0, c: 0 }, e: { r: 0, c: 7 } }, // A1:H1
                { s: { r: 1, c: 0 }, e: { r: 1, c: 7 } }, // A2:H2

                // Header tabel (mulai baris ke-4)
                { s: { r: 3, c: 0 }, e: { r: 4, c: 0 } }, // NO MESIN
                { s: { r: 3, c: 1 }, e: { r: 4, c: 1 } }, // RPM
                { s: { r: 3, c: 2 }, e: { r: 4, c: 2 } }, // NAMA BARANG
                { s: { r: 3, c: 3 }, e: { r: 3, c: 4 } }, // BENANG
                { s: { r: 3, c: 5 }, e: { r: 3, c: 6 } }, // AFALAN
                { s: { r: 3, c: 7 }, e: { r: 4, c: 7 } }, // TOTAL METER
            ];

            // === 6️⃣ Tambahkan workbook ===
            let wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Laporan");

            // === 7️⃣ Format nama file berdasarkan tanggal input ===
            let y = tgl.getFullYear();
            let m = String(tgl.getMonth() + 1).padStart(2, "0");
            let d = String(tgl.getDate()).padStart(2, "0");
            let dateStr = `${y}-${m}-${d}`; // contoh: 2025-11-03

            let filename = `LaporanAfalan_${dateStr}.xlsx`;

            // === 8️⃣ Simpan file ===
            XLSX.writeFile(wb, filename);
        }
    });

    btn_afalan.addEventListener("click", function (event) {
        event.preventDefault();
        $.ajax({
            url: "EffisiensiB/prosesLapEffisiensi",
            type: "GET",
            data: {
                _token: csrfToken,
                tanggal: tanggal.value,
            },
            success: function (response) {
                console.log(response);

                if (response.success) {
                    Swal.fire({
                        icon: "success",
                        title: "Success!",
                        text: response.message,
                        showConfirmButton: true,
                    }).then((result) => {
                        console.log(result);
                        kodeExcel = 2;
                        // 🔹 Inisialisasi DataTable
                        table_bawah = $("#table_bawah").DataTable({
                            destroy: true,
                            data: response.data,
                            columns: [
                                { data: "No_Mesin" },
                                { data: "Rpm" },
                                { data: "NAMA_BRG" },
                                { data: "Bng_Warp" },
                                { data: "Bng_Weft" },
                                { data: "AfalanWA" },
                                { data: "AfalanWE" },
                                {
                                    data: null,
                                    render: function (data, type, row) {
                                        let mtr_p = parseFloat(row.Mtr_P) || 0;
                                        let mtr_s = parseFloat(row.Mtr_S) || 0;
                                        let mtr_m = parseFloat(row.Mtr_M) || 0;
                                        let total = mtr_p + mtr_s + mtr_m;
                                        return numeral(total).format('0,0.00');
                                    },
                                },
                            ],
                            columnDefs: [
                                {
                                    targets: 2,
                                    width: "500px",
                                },
                            ],
                            paging: false,
                            scrollY: "500px",
                            scrollX: true,
                            scrollCollapse: true,
                            order: [[0, "asc"]],
                        });

                        $("#table_bawah").css("width", "200%");
                        table_bawah.columns.adjust().draw();

                        $("#table_atas").closest('.dataTables_wrapper').hide();
                        $("#table_bawah").closest('.dataTables_wrapper').show();
                    });
                } else if (response.error) {
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: response.error,
                        showConfirmButton: false,
                    });
                }
            },
            error: function (xhr, status, error) {
                var err = eval("(" + xhr.responseText + ")");
                alert(err.Message);
            },
        });
    });

    btn_proses.addEventListener("click", function (event) {
        event.preventDefault();

        $.ajax({
            url: "EffisiensiB/prosesLapEffisiensi",
            type: "GET",
            data: {
                _token: csrfToken,
                tanggal: tanggal.value,
            },
            success: function (response) {
                console.log(response);

                if (response.success) {

                    Swal.fire({
                        icon: "success",
                        title: "Success!",
                        text: response.message,
                        showConfirmButton: true,
                    }).then((result) => {

                        kodeExcel = 1;

                        // ==========================================
                        // 1. FILTER DATA NO_MESIN NULL / KOSONG
                        // ==========================================

                        response.data = response.data.filter(item => {
                            return item.No_Mesin &&
                                item.No_Mesin.trim() !== "";
                        });

                        console.log(
                            "Data No_Mesin NULL:",
                            response.data.filter(item => !item.No_Mesin)
                        );

                        // ==========================================
                        // 2. KELOMPOKKAN EFEKTIVITAS DAN METER
                        // ==========================================

                        let groupedEff = {};
                        let groupedSum = {};

                        response.data.forEach(item => {

                            const prefix = item.No_Mesin
                                .split("-")[0]
                                .trim();

                            const effValue =
                                parseFloat(item.EfektivitasMesin) || 0;

                            // Kelompokkan EfektivitasMesin
                            if (!groupedEff[prefix]) {
                                groupedEff[prefix] = [];
                            }

                            groupedEff[prefix].push(effValue);

                            // Kelompokkan meter
                            if (!groupedSum[prefix]) {
                                groupedSum[prefix] = {
                                    Mtr_P: 0,
                                    Mtr_S: 0,
                                    Mtr_M: 0,
                                    Tot_Mtr: 0
                                };
                            }

                            groupedSum[prefix].Mtr_P +=
                                parseFloat(item.Mtr_P) || 0;

                            groupedSum[prefix].Mtr_S +=
                                parseFloat(item.Mtr_S) || 0;

                            groupedSum[prefix].Mtr_M +=
                                parseFloat(item.Mtr_M) || 0;

                            groupedSum[prefix].Tot_Mtr +=
                                parseFloat(item.Tot_Mtr) || 0;

                        });

                        // ==========================================
                        // 3. HITUNG RATA-RATA EFEKTIVITAS PER PREFIX
                        // ==========================================

                        let avgEff = {};

                        for (const key in groupedEff) {

                            const total = groupedEff[key].reduce(
                                (a, b) => a + b,
                                0
                            );

                            avgEff[key] =
                                total / groupedEff[key].length;
                        }

                        // ==========================================
                        // 4. TAMBAHKAN SUMMARY DAN RATA-RATA RPM
                        // ==========================================

                        response.data.forEach(item => {

                            const prefix = item.No_Mesin
                                .split("-")[0]
                                .trim();

                            const sum = groupedSum[prefix];

                            item.AvgEfektivitas =
                                avgEff[prefix]?.toFixed(2) || "0.00";

                            item.SumMtr_P = sum?.Mtr_P || 0;
                            item.SumMtr_S = sum?.Mtr_S || 0;
                            item.SumMtr_M = sum?.Mtr_M || 0;
                            item.SumTot_Mtr = sum?.Tot_Mtr || 0;

                            // Ambil RPM per shift
                            const rpmP = parseFloat(item.Rpm_P) || 0;
                            const rpmS = parseFloat(item.Rpm_S) || 0;
                            const rpmM = parseFloat(item.Rpm_M) || 0;

                            // Ambil meter per shift
                            const mtrP = parseFloat(item.Mtr_P) || 0;
                            const mtrS = parseFloat(item.Mtr_S) || 0;
                            const mtrM = parseFloat(item.Mtr_M) || 0;

                            // Hitung total meter
                            const totalMtr = mtrP + mtrS + mtrM;

                            // Hitung rata-rata RPM tertimbang
                            item.Rata_Rpm = totalMtr > 0
                                ? (
                                    (rpmP * mtrP) +
                                    (rpmS * mtrS) +
                                    (rpmM * mtrM)
                                ) / totalMtr
                                : 0;

                        });

                        console.log(
                            "Rata-rata Efektivitas per prefix:",
                            avgEff
                        );

                        console.log(
                            "Total Mtr per prefix:",
                            groupedSum
                        );

                        console.log(
                            "Data dengan Rata_Rpm:",
                            response.data
                        );

                        // ==========================================
                        // 5. INISIALISASI DATATABLE
                        // ==========================================

                        table_atas = $("#table_atas").DataTable({

                            destroy: true,

                            data: response.data,

                            columns: [

                                { data: null },

                                { data: "No_Mesin" },

                                // NAMA BARANG
                                { data: "NAMA_BRG" },
                                { data: "Bng_Warp" },
                                { data: "Bng_Weft" },

                                // PAGI
                                {
                                    data: "Rpm_P",
                                    render: data =>
                                        numeral(data || 0).format("0")
                                },
                                {
                                    data: "Eff_P",
                                    render: data =>
                                        numeral(data || 0).format("0.00")
                                },
                                {
                                    data: "Mtr_P",
                                    render: data =>
                                        numeral(data || 0).format("0,0")
                                },

                                // SORE
                                {
                                    data: "Rpm_S",
                                    render: data =>
                                        numeral(data || 0).format("0")
                                },
                                {
                                    data: "Eff_S",
                                    render: data =>
                                        numeral(data || 0).format("0.00")
                                },
                                {
                                    data: "Mtr_S",
                                    render: data =>
                                        numeral(data || 0).format("0,0")
                                },

                                // MALAM
                                {
                                    data: "Rpm_M",
                                    render: data =>
                                        numeral(data || 0).format("0")
                                },
                                {
                                    data: "Eff_M",
                                    render: data =>
                                        numeral(data || 0).format("0.00")
                                },
                                {
                                    data: "Mtr_M",
                                    render: data =>
                                        numeral(data || 0).format("0,0")
                                },

                                // RATA-RATA RPM
                                {
                                    data: "Rata_Rpm",
                                    render: data => {

                                        const hasil =
                                            numeral(data || 0).value();

                                        const desimal =
                                            hasil - Math.floor(hasil);

                                        return desimal >= 0.7
                                            ? Math.ceil(hasil)
                                            : Math.floor(hasil);
                                    }
                                },

                                // RATA-RATA EFF
                                {
                                    data: "Rata_Eff",
                                    render: data =>
                                        numeral(data || 0).format("0.00")
                                },

                                // RATA-RATA METER
                                {
                                    data: "Rata_Mtr",
                                    render: data =>
                                        numeral(data || 0).format("0,0")
                                },

                                // TOTAL METER
                                {
                                    data: "Tot_Mtr",
                                    render: data =>
                                        numeral(data || 0).format("0,0")
                                },

                                // EFEKTIVITAS MESIN
                                {
                                    data: "EfektivitasMesin",
                                    render: data =>
                                        numeral(data || 0).format("0.00")
                                },

                                // SUM METER PER PREFIX
                                {
                                    data: "SumMtr_P",
                                    render: data =>
                                        numeral(data || 0).format("0,0")
                                },
                                {
                                    data: "SumMtr_S",
                                    render: data =>
                                        numeral(data || 0).format("0,0")
                                },
                                {
                                    data: "SumMtr_M",
                                    render: data =>
                                        numeral(data || 0).format("0,0")
                                },
                                {
                                    data: "SumTot_Mtr",
                                    render: data =>
                                        numeral(data || 0).format("0,0")
                                },

                            ],

                            columnDefs: [
                                {
                                    targets: 0,
                                    render: function (
                                        data,
                                        type,
                                        row,
                                        meta
                                    ) {
                                        return meta.row + 1;
                                    }
                                },
                                {
                                    targets: 2,
                                    width: "400px",
                                },
                            ],

                            paging: false,
                            scrollY: "500px",
                            scrollX: true,
                            scrollCollapse: true,
                            order: [[1, "asc"]],

                        });

                        // ==========================================
                        // 6. NUMBERING RESET PER PREFIX MESIN
                        // ==========================================

                        table_atas.on(
                            'order.dt search.dt',
                            function () {

                                let rows = table_atas.rows({
                                    search: 'applied',
                                    order: 'applied'
                                }).data();

                                let prefixCount = {};
                                let index = 0;

                                table_atas.column(0, {
                                    search: 'applied',
                                    order: 'applied'
                                }).nodes().each(function (cell) {

                                    let noMesin =
                                        rows[index]?.No_Mesin || "";

                                    let prefix = noMesin
                                        ? noMesin.split("-")[0].trim()
                                        : "LAINNYA";

                                    if (!prefixCount[prefix]) {
                                        prefixCount[prefix] = 1;
                                    } else {
                                        prefixCount[prefix]++;
                                    }

                                    cell.innerHTML =
                                        prefixCount[prefix];

                                    index++;

                                });

                            }
                        ).draw();

                        // ==========================================
                        // 7. SESUAIKAN LEBAR TABEL
                        // ==========================================

                        $("#table_atas").css("width", "200%");

                        table_atas.columns.adjust().draw();

                        // ==========================================
                        // 8. SEMBUNYIKAN TABEL BAWAH
                        // ==========================================

                        $("#table_bawah")
                            .closest('.dataTables_wrapper')
                            .hide();

                        // ==========================================
                        // 9. TAMPILKAN TABEL ATAS
                        // ==========================================

                        $("#table_atas")
                            .closest('.dataTables_wrapper')
                            .show();

                    });

                } else if (response.error) {

                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: response.error,
                        showConfirmButton: false,
                    });

                }
            },

            error: function (xhr, status, error) {

                console.error(xhr.responseText);

                Swal.fire({
                    icon: "error",
                    title: "Error!",
                    text: "Terjadi kesalahan saat memproses laporan."
                });

            }
        });
    });
});