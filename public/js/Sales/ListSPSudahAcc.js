$(document).ready(function () {
    let tgl_awal = document.getElementById("tgl_awal");
    let tgl_akhir = document.getElementById("tgl_akhir");
    let btn_redisplay = document.getElementById("btn_redisplay");
    let tableWrapper = document.getElementById("tableSPWrapper");
    let loadingElement = document.getElementById("tableSPLoading");
    let advancedFilters = [];

    // ==========================================
    // VALIDASI
    // ==========================================
    if (!window.jQuery || !$.fn.DataTable) {
        console.error("jQuery atau DataTables belum tersedia.");
        return;
    }

    if (!tgl_awal || !tgl_akhir || !btn_redisplay) {
        console.error("Element filter tanggal tidak ditemukan.");
        return;
    }


    // ==========================================
    // DEFAULT TANGGAL HARI INI
    // ==========================================
    const today = new Date();
    const tanggalHariIni =
        today.getFullYear() + "-" +
        String(today.getMonth() + 1).padStart(2, "0") + "-" +
        String(today.getDate()).padStart(2, "0");

    if (!tgl_awal.value) {
        tgl_awal.value = tanggalHariIni;
    }

    if (!tgl_akhir.value) {
        tgl_akhir.value = tanggalHariIni;
    }


    // ==========================================
    // ADVANCED SEARCH COLUMN
    // ==========================================

    const advancedColumnConfig = {
        NoSP: {index: 0, type: "text"},
        NamaCust: {index: 1, type: "text"},
        KodeBarang: {index: 2, type: "text", multi: true},
        NamaBarang: {index: 3, type: "text", multi: true},
        NamaAccManager: {index: 4, type: "text"},
        TglAccManager: {index: 5, type: "date"},
        NamaAccDirektur: {index: 6, type: "text"},
        TglAccDirektur: {index: 7, type: "date"},
        JenisSP: {index: 9, type: "choice"},
        FilterDivisiBarang: {index: 13, codeIndex: 12, type: "text", multi: true}
    };

    // ==========================================
    // FORMAT OPERATOR
    // ==========================================

    const advancedOperators = [
        { value: "", label: "No Filter" },
        { value: "=", label: "Equal" },
        { value: "!=", label: "Not Equal" },
        { value: "like", label: "Contains" },
        // { value: "isbetween", label: "Is Between" },
        // { value: "notbetween", label: "Is Not Between" },
        { value: "in", label: "In" },
        { value: "notin", label: "Not In" },
        { value: "isnull", label: "Is Null" },
        { value: "isnotnull", label: "Is Not Null" }
    ];


    // ==========================================
    // UPDATE LABEL ADVANCED SEARCH
    // ==========================================
    function updateAdvancedSearchButton() {
        const label = document.getElementById("advancedSearchButtonLabel");

        if (!label) return;
        label.textContent = advancedFilters.length > 0 ? `Advanced Search (${advancedFilters.length})` : "Advanced Search";
    }


    // ==========================================
    // RESET INPUT ADVANCED SEARCH
    // ==========================================
    function clearAdvancedSearchInputs(group) {
        group.find(
            ".search-text-value, " +
            ".search-date-single, " +
            ".search-jenis-sp, " +
            ".search-subcategory, " +
            ".search-text-from, " +
            ".search-text-to, " +
            ".search-date-from, " +
            ".search-date-to"
        ).val("");
    }


    // ==========================================
    // UPDATE INPUT SESUAI COLUMN DAN OPERATOR
    // ==========================================
    function updateAdvancedSearchGroup(group) {
        const column = group.find(".column-select").val();
        const operator = group.find(".filter-type").val();
        const config = advancedColumnConfig[column];

        // Sembunyikan seluruh input
        group.find(
            ".search-text-value, " +
            ".search-date-single, " +
            ".search-jenis-sp, " +
            ".search-subcategory, " +
            ".search-between-text, " +
            ".search-between-date, " +
            ".search-helper"
        ).hide();

        const filterType = group.find(".filter-type");
        filterType.prop("disabled", !config);

        if (!config || !operator) {
            return;
        }

        // IS NULL / IS NOT NULL tidak membutuhkan nilai
        if (operator === "isnull" || operator === "isnotnull"
        ) {
            return;
        }

        // BETWEEN
        // if (operator === "isbetween" || operator === "notbetween") {
        //     if (config.type === "datetime") {
        //         group.find(".search-between-date").css(
        //             "display",
        //             "flex"
        //         );
        //     } else {
        //         group.find(".search-between-text").css(
        //             "display",
        //             "flex"
        //         );
        //     }
        //     return;
        // }

        // DATE TIME EQUAL / NOT EQUAL
        if (config.type === "date" && (operator === "=" || operator === "!=")) {
            group.find(".search-date-single").show();
            return;
        }

        // JENIS SP EQUAL / NOT EQUAL
        if (column === "JenisSP" && (operator === "=" || operator === "!=")) {
            group.find(".search-jenis-sp").show();
            return;
        }

        // SUB KATEGORI EQUAL / NOT EQUAL
        if (column === "FilterDivisiBarang" && (operator === "=" || operator === "!=")) {
            group.find(".search-subcategory").show();
            return;
        }

        // OPERATOR TEKS
        group.find(".search-text-value").show();
        if (operator === "in" || operator === "notin") {
            group.find(".search-helper").show();
        }
    }


    // ==========================================
    // EVENT COLUMN DAN FILTER TYPE
    // ==========================================
    $(".advanced-filter-group").each(function () {
        const group = $(this);
        group.find(".column-select").on("change", function () {

            clearAdvancedSearchInputs(group);

            const column = $(this).val();
            const filterType = group.find(".filter-type");
            filterType.val(column ? "=" : "");

            // Jika Column dihapus, Filter Type dan Sorting ikut reset
            if (!column) {
                filterType.val("").prop("disabled", true);
                group.find(".sort-order").val("");
            }
            updateAdvancedSearchGroup(group);
        });

        group.find(".filter-type").on("change", function () {
            clearAdvancedSearchInputs(group);
            updateAdvancedSearchGroup(group);
        });

        updateAdvancedSearchGroup(group);
    });

    // ==========================================
    // TAMBAHKAN TOMBOL CLEAR (X)
    // PADA DROPDOWN ADVANCED SEARCH
    // ==========================================

    function initAdvancedSelectClearButtons() {
        $(".advanced-filter-group").find(".column-select, .filter-type, .sort-order").each(function () {
            const select = $(this);

            if (select.parent().hasClass("advanced-select-clear-wrapper")) {
                return;
            }

            select.wrap('<div class="advanced-select-clear-wrapper"></div>');
            const wrapper = select.parent();

            const clearButton = $(`
                <button
                    type="button"
                    class="advanced-select-clear"
                    title="Clear selection"
                    aria-label="Clear selection">
                    &times;
                </button>
            `);

            wrapper.append(clearButton);

            function updateClearButton() {
                const hasValue =
                    select.val() !== null &&
                    String(select.val()).trim() !== "";

                clearButton.toggle(hasValue);

            }

            select.on("change.advancedClear", updateClearButton);

            clearButton.on("click", function (event) {
                event.preventDefault();
                event.stopPropagation();
                select.val("").trigger("change");
                updateClearButton();
            });
            updateClearButton();
        });
    }

    initAdvancedSelectClearButtons();

    function parseTanggal(value) {
        const text = cleanCell(value);

        if (!text || text === "-") {
            return "";
        }

        const match = text.match(/(\d{1,2})\/(\d{1,2})\/(\d{4})/);
        if (match) {
            return (
                match[3] + "-" +
                match[1].padStart(2, "0") + "-" +
                match[2].padStart(2, "0")
            );
        }

        const iso = text.match(/(\d{4})-(\d{2})-(\d{2})/);
        return iso ? iso[0] : "";
    }

    const extSearch = $.fn.dataTable.ext.search;

    for (let i = extSearch.length - 1; i >= 0; i--) {
        if (extSearch[i]._filterListSPSudahAcc === true) {
            extSearch.splice(i, 1);
        }

    }

    function cleanCell(value) {
        const element = document.createElement("div");
        element.innerHTML = String(value ?? "").replace(/<br\s*\/?>/gi, " ");

        return (element.textContent || "").replace(/\s+/g, " ").trim();
    }

    function parseApprovalDate(value) {
        const text = cleanCell(value);

            if (!text || text === "-" || text.toLowerCase() === "tidak perlu acc") {
                return "";
            }

            const mdy = text.match(/(\d{1,2})\/(\d{1,2})\/(\d{4})/);

            if (mdy) {
                return (
                    mdy[3] + "-" +
                    mdy[1].padStart(2, "0") + "-" +
                    mdy[2].padStart(2, "0")
                );
            }

            // FORMAT YYYY-MM-DD
            const iso = text.match(/(\d{4})-(\d{2})-(\d{2})/);

            if (iso) {
                return iso[0];
            }

        return "";
    }

    function getCellTokens(value) {
        const element = document.createElement("div");
        element.innerHTML = String(value ?? "").replace(/<br\s*\/?>/gi, ",");

        return (element.textContent || "")
            .split(/[,\n;]+/)
            .map(function (value) {
                return value.trim().toLowerCase();
            })
            .filter(Boolean);

    }

    function parseDateTime(value) {
        const text = cleanCell(value);

        if (!text || text === "-" || text.toLowerCase() === "tidak perlu acc") {
            return "";
        }

        const mdy = text.match(/(\d{1,2})\/(\d{1,2})\/(\d{4})(?:\s+(\d{1,2}):(\d{2})(?::(\d{2}))?)?/);

        if (mdy) {
            return (
                mdy[3] + "-" +
                mdy[1].padStart(2, "0") + "-" +
                mdy[2].padStart(2, "0") + "T" +
                String(mdy[4] || "00").padStart(2, "0") + ":" +
                String(mdy[5] || "00").padStart(2, "0") + ":" +
                String(mdy[6] || "00").padStart(2, "0")
            );

        }


        // Format YYYY-MM-DD atau ISO
        const iso = text.match(/(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2})(?::(\d{2}))?)?/);

        if (iso) {
            return (
                iso[1] + "-" +
                iso[2] + "-" +
                iso[3] + "T" +
                String(iso[4] || "00").padStart(2, "0") + ":" +
                String(iso[5] || "00").padStart(2, "0") + ":" +
                String(iso[6] || "00").padStart(2, "0")
            );
        }
        return "";
    }

    function normalizeDateInput(value) {
        const text = String(value || "").trim();
        if (!text) return "";

        return text.length === 16 ? text + ":00" : text;
    }

    function getAdvancedCellValue(settings, data, dataIndex, columnIndex) {
        const rowMeta = settings.aoData[dataIndex];
        const originalData = rowMeta?._aData;
        let value = data[columnIndex];

        if (Array.isArray(originalData) && originalData[columnIndex] !== undefined && originalData[columnIndex] !== null) {
            value = originalData[columnIndex];
        }

        if ((value === undefined || value === null) && rowMeta?.anCells?.[columnIndex]) {
            value = rowMeta.anCells[columnIndex].innerHTML;
        }

        return value;
    }

    function parseInValues(value) {
        return String(value || "")
            .split(",")
            .map(function (item) {
                return item.trim().toLowerCase();
            })
            .filter(Boolean);
    }


    function matchesAdvancedFilter(settings, data, dataIndex, filter) {
        const config = advancedColumnConfig[filter.column];

        if (!config) {
            return true;
        }

        const rawValue = getAdvancedCellValue(settings, data, dataIndex, config.index);
        const rawCodeValue = config.codeIndex !== undefined ? getAdvancedCellValue(settings, data, dataIndex, config.codeIndex) : rawValue;
        const actualText = cleanCell(rawValue);
        const actualLower = actualText.toLowerCase();
        const operator = filter.operator;
        const expected = filter.value;

        // ======================================
        // IS NULL / IS NOT NULL
        // ======================================
        const isEmpty = config.type === "date" ? !parseApprovalDate(rawValue) : (actualText === "" || actualText === "-" || actualLower === "null");

        if (operator === "isnull") {
            return isEmpty;
        }
        if (operator === "isnotnull") {
            return !isEmpty;
        }

        // ======================================
        // EQUAL / NOT EQUAL
        // ======================================
        if (operator === "=" || operator === "!=") {
            let isEqual = false;

            if (config.type === "date") {
                const actualDate = parseApprovalDate(rawValue);
                const expectedDate = String(expected || "").trim();

                if (!actualDate) {
                    return false;
                }

                isEqual = actualDate === expectedDate;

                if (!actualDate) {
                    return false;
                }

                isEqual = actualDate === expectedDate;

            } else {
                const expectedText = String(expected || "").trim().toLowerCase();

                if (filter.column === "FilterDivisiBarang") {
                    const tokens = getCellTokens(rawCodeValue);
                    isEqual = tokens.includes(expectedText);
                } else if (config.multi) {
                    const tokens = getCellTokens(rawValue);
                    isEqual = tokens.includes(expectedText);
                } else {
                    isEqual = actualLower === expectedText;
                }
            }
            return operator === "=" ? isEqual : !isEqual;
        }

        // ======================================
        // CONTAINS
        // ======================================
        if (operator === "like") {
            const searchValue = String(expected || "").trim().toLowerCase();
            return actualLower.includes(searchValue);
        }

        // ======================================
        // IN / NOT IN
        // ======================================
        if (operator === "in" || operator === "notin") {
            const searchValues = parseInValues(expected);
            let actualValues = config.multi ? getCellTokens(rawValue) : [actualLower];

            if (config.type === "date") {
                const dateValue = parseApprovalDate(rawValue);
                actualValues = dateValue ? [dateValue] : [];
                const dateSearchValues = searchValues
                    .map(function (value) {
                        return parseApprovalDate(value);
                    })
                    .filter(Boolean);

                const found = actualValues.some(function (value) {
                    return dateSearchValues.includes(value);
                });

                return operator === "in" ? found : !found;
            }

            const found = actualValues.some(function (value) {
                return searchValues.includes(value);
            });
            return operator === "in" ? found : !found;
        }


        // ======================================
        // IS BETWEEN / IS NOT BETWEEN
        // ======================================
        // if (operator === "isbetween" || operator === "notbetween") {
        //     let from;
        //     let to;
        //     let actualValues = [];

        //     if (config.type === "datetime") {
        //         from = normalizeDateInput(expected.from);
        //         to = normalizeDateInput(expected.to);
        //         const actualDate = parseDateTime(rawValue);

        //         if (!actualDate) {
        //             return false;
        //         }
        //         actualValues = [actualDate];

        //     } else {
        //         from = String(expected.from || "")
        //             .trim()
        //             .toLowerCase();
        //         to = String(expected.to || "")
        //             .trim()
        //             .toLowerCase();
        //         actualValues = config.multi
        //             ? getCellTokens(rawValue)
        //             : [actualLower];
        //     }

        //     const isInside = actualValues.some(function (value) {
        //         return value >= from && value <= to;
        //     });

        //     return operator === "isbetween" ? isInside : !isInside;
        // }

        return true;
    }


    // ==========================================
    // FILTER DATATABLES
    // ==========================================
    let filterListSPSudahAcc = function (settings, data, dataIndex) {
        if (settings.nTable.id !== "table_SP") {
            return true;
        }

        // ==========================================
        // SEARCH NOMOR SP
        // ==========================================
        const searchTerm = String(settings.oPreviousSearch?.sSearch || "").trim().toLowerCase();
        const nomorSP = cleanCell(data[0]).toLowerCase();

        if (searchTerm !== "" && nomorSP.includes(searchTerm)) {
            return true;
        }

        // ==========================================
        // ADVANCED SEARCH
        // ==========================================
        if (advancedFilters.length > 0) {
            for (const filter of advancedFilters) {
                if (!matchesAdvancedFilter(settings, data, dataIndex, filter)) {
                    return false;
                }
            }
            return true;
        }


        // ==========================================
        // FILTER RENTANG TANGGAL
        // ==========================================
        const tanggalMulai = tgl_awal.value;
        const tanggalAkhir = tgl_akhir.value;

        if (tanggalMulai || tanggalAkhir) {
            const statusSP = cleanCell(data[10]);
            const isDataLama = statusSP === "__NULL__";
            let waktuApproval = "";

            if (isDataLama) {
                waktuApproval = data[11];

            } else {
                const waktuAccManager = data[5];
                const waktuAccDirektur = data[7];
                const direkturText = cleanCell(waktuAccDirektur).toLowerCase();

                waktuApproval = waktuAccDirektur;

                if (!direkturText || direkturText === "-" || direkturText.includes("tidak perlu acc")) {
                    waktuApproval = waktuAccManager;
                }
            }

            const tanggalData = parseDateTime(waktuApproval);
            if (!tanggalData) {
                return false;
            }

            const tanggalOnly = tanggalData.substring(0, 10);

            if (tanggalMulai && tanggalOnly < tanggalMulai) {
                return false;
            }

            if (tanggalAkhir && tanggalOnly > tanggalAkhir) {
                return false;
            }
        }

        return true;
    };

    filterListSPSudahAcc._filterListSPSudahAcc = true;

    $.fn.dataTable.ext.search.push(filterListSPSudahAcc);

    // ==========================================
    // LOADING SEBELUM DRAW PERTAMA
    // ==========================================
    if (tableWrapper) {
        tableWrapper.style.visibility = "hidden";
    }
    if (loadingElement) {
        loadingElement.style.display = "block";
    }
    $("#table_SP").one("draw.dt", function () {
        if (tableWrapper) {
            tableWrapper.style.visibility = "visible";
        }
        if (loadingElement) {
            loadingElement.style.display = "none";
        }

    });

    // ==========================================
    // INISIALISASI DATATABLES
    // ==========================================
    const table = $("#table_SP").DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "Semua"]
        ],
        order: [
            [7, "desc"]
        ],
        columnDefs: [
            {
                targets: [0, 1, 2, 3, 4, 5, 6, 7, 8],
                className: "text-center"
            },
            {
                targets: [9, 10, 11],
                visible: false,
                searchable: true
            },
            {
                targets: [12, 13],
                visible: false,
                searchable: false
            }
        ]
    });

    // ==========================================
    // BUKA ADVANCED SEARCH
    // ==========================================
    $("#btnAdvancedSearch").on("click", function () {
        $("#modalAdvancedSearch").modal("show");
    });

    // ==========================================
    // APPLY ADVANCED SEARCH
    // ==========================================
    $("#applySearch").on("click", function () {
        const newFilters = [];
        const newSortOrders = [];

        let isValid = true;
        let errorMessage = "";
        let firstInvalidInput = null;

        $(".advanced-filter-group").each(function (index) {
            if (!isValid) return false;
            const group = $(this);
            const definition = index + 1;
            const column = group.find(".column-select").val();
            const operator = group.find(".filter-type").val();
            const sortOrder = group.find(".sort-order").val();
            const config = advancedColumnConfig[column];

            // ======================================
            // VALIDASI COLUMN
            // ======================================
            if (!column && !operator && !sortOrder) {
                return;
            }

            if (!column) {
                isValid = false;
                errorMessage = `Column pada Search Definition ${definition} belum dipilih.`;
                firstInvalidInput = group.find(".column-select")[0];
                return false;
            }

            if (!config) {
                isValid = false;
                errorMessage = `Column Search Definition ${definition} tidak valid.`;
                return false;
            }


            // ======================================
            // SORTING
            // ======================================
            if (sortOrder) {
                newSortOrders.push([
                    config.index,
                    sortOrder
                ]);
            }

            // ======================================
            // SORTING SAJA TANPA FILTER
            // ======================================
            if (!operator) {
                return;
            }

            let value = null;

            // ======================================
            // IS NULL / IS NOT NULL
            // ======================================
            if (operator === "isnull" || operator === "isnotnull") {
                value = null;
            }

            // ======================================
            // IS BETWEEN / IS NOT BETWEEN
            // ======================================

            else if (operator === "isbetween" || operator === "notbetween") {
                if (config.type === "date") {
                    const from = group.find(".search-date-from").val();
                    const to = group.find(".search-date-to").val();

                    if (!from || !to) {
                        isValid = false;
                        errorMessage = `Tanggal dan jam awal/akhir Search Definition ${definition} harus diisi.`;
                        firstInvalidInput = !from ? group.find(".search-date-from")[0] : group.find(".search-date-to")[0];
                        return false;
                    }

                    if (normalizeDateInput(from) > normalizeDateInput(to)) {
                        isValid = false;
                        errorMessage = `Tanggal awal lebih besar daripada tanggal akhir pada Search Definition ${definition}.`;
                        firstInvalidInput = group.find(".search-date-from")[0];
                        return false;
                    }

                    value = {
                        from: from,
                        to: to
                    };

                } else {
                    const from = group.find(".search-text-from").val().trim();
                    const to = group.find(".search-text-to").val().trim();

                    if (!from || !to) {
                        isValid = false;
                        errorMessage = `Nilai awal dan akhir Search Definition ${definition} harus diisi.`;
                        firstInvalidInput = !from
                            ? group.find(".search-text-from")[0]
                            : group.find(".search-text-to")[0];

                        return false;
                    }

                    if (from.toLowerCase() > to.toLowerCase()) {
                        isValid = false;
                        errorMessage = `Nilai awal lebih besar daripada nilai akhir Search Definition ${definition}.`;
                        firstInvalidInput = group.find(".search-text-from")[0];
                        return false;
                    }

                    value = {
                        from: from,
                        to: to
                    };
                }
            }

            // ======================================
            // JENIS SP
            // ======================================
            else if (column === "JenisSP" && (operator === "=" || operator === "!=")) {
                value = group.find(".search-jenis-sp").val();
            }

            // ======================================
            // SUB KATEGORI
            // EQUAL / NOT EQUAL
            // ======================================
            else if (column === "FilterDivisiBarang" && (operator === "=" || operator === "!=")) {
                value = group.find(".search-subcategory").val();
            }

            // ======================================
            // TANGGAL APPROVAL
            // EQUAL / NOT EQUAL
            // ======================================
            else if (config.type === "date" && (operator === "=" || operator === "!=")) {
                value = group.find(".search-date-single").val();
            }

            // ======================================
            // TEXT / CONTAINS / IN / NOT IN
            // ======================================
            else {
                value = group.find(".search-text-value").val().trim();
            }

            // ======================================
            // VALIDASI SEARCH VALUE
            // ======================================
            const noValueRequired = [
                "isnull",
                "isnotnull"
            ].includes(operator);

            if (!noValueRequired && (value === null || value === undefined || value === "")) {
                isValid = false;
                errorMessage = `Search Value pada Search Definition ${definition} belum diisi.`;
                firstInvalidInput = group.find(
                    ".search-text-value, " +
                    ".search-date-single, " +
                    ".search-jenis-sp, " +
                    ".search-subcategory"
                ).filter(":visible")[0];

                return false;
            }

            // ======================================
            // SIMPAN ADVANCED FILTER
            // ======================================
            newFilters.push({
                column: column,
                operator: operator,
                value: value
            });
        });

        // ==========================================
        // VALIDASI
        // ==========================================
        if (!isValid) {
            Swal.fire({
                icon: "warning",
                title: "Advanced Search belum lengkap",
                text: errorMessage
            }).then(function () {
                if (firstInvalidInput) {
                    firstInvalidInput.focus();
                }
            });
            return;
        }


        // ==========================================
        // SIMPAN FILTER
        // ==========================================
        advancedFilters = newFilters;

        // ==========================================
        // TERAPKAN SORTING
        // ==========================================
        if (newSortOrders.length > 0) {
            table.order(newSortOrders);
        } else {
            table.order([
                [7, "desc"]
            ]);
        }

        updateAdvancedSearchButton();
        $("#modalAdvancedSearch").modal("hide");
        table.draw();

        console.log("ADVANCED FILTER:", advancedFilters);
        console.log("ADVANCED SORTING:", newSortOrders);
    });


    $("#resetAdvancedSearch").on("click", function () {
        advancedFilters = [];
        $(".advanced-filter-group").each(function () {
            const group = $(this);
            group.find(".column-select").val("");
            group.find(".filter-type").val("").prop("disabled", true);
            group.find(".sort-order").val("");

            clearAdvancedSearchInputs(group);
            updateAdvancedSearchGroup(group);
        });

        updateAdvancedSearchButton();
        table.order([[7, "desc"]]);
        $("#modalAdvancedSearch").modal("hide");
        table.draw();
    });


    $("#closeAdvancedSearch, #cancelAdvancedSearch").on("click",
        function () {
            $("#modalAdvancedSearch").modal("hide");
        }
    );


    btn_redisplay.addEventListener("click", function (event) {
        event.preventDefault();
        if (tgl_awal.value && tgl_akhir.value && tgl_awal.value > tgl_akhir.value) {
            Swal.fire({
                icon: "warning",
                title: "Tanggal Tidak Valid",
                text: "Tanggal awal tidak boleh lebih besar daripada tanggal akhir."
            });
            return;
        }
        table.draw();
    });

    // ==========================================
    // KODE EXPORT EXCEL DILANJUTKAN DI SINI
    // ==========================================

    $("#btnExportExcel").on("click", function () {
        let exportUrl = $(this).data("url");
        let requestData = {
            _token: $('meta[name="csrf-token"]').attr("content"),
            jenisStore: "exportToExcel",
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
                    console.error("Response bukan array:", rows);
                    return;
                }

                if (rows.length === 0) {
                    alert("Tidak ada data SP yang sesuai dengan filter.");
                    return;
                }

                // ==========================================
                // DATA UNTUK EXCEL
                // ==========================================
                let dataToExport = rows.map(function (row) {
                    const isDataLama = row.StatusSP === null;
                    const jenisSP = String(row.JenisSP || '').trim().toUpperCase();

                    const accDirekturKosong = String(row.AccDirektur ?? '').trim() === '' && String(row.TglAccDirektur ?? '').trim() === '';
                    const tidakPerluAccDirektur = jenisSP === 'L' || accDirekturKosong;

                    return {
                        "No SP": row.IDSuratPesanan ?? "",
                        "Nama Customer": row.NamaCust ?? "",
                        "Kode Barang": row.KodeBarang ?? "",
                        "Nama Barang": row.NamaBarang ?? "",
                        "User Acc Manager": row.NamaAccManager ?? "-",
                        "Tgl & Jam Approve Manager":
                            row.TglAccManager
                                ? moment(row.TglAccManager)
                                    .format("DD-MM-YYYY HH:mm:ss")
                                : "-",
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

                let ws = XLSX.utils.json_to_sheet(dataToExport);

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

                let wb = XLSX.utils.book_new();

                // ==========================================
                // NAMA SHEET & FILE
                // ==========================================
                let now = moment().format("DD-MM-YYYY_HH-mm-ss");
                let sheetName = `SP_Sudah_ACC_${now}`.substring(0, 31);
                let fileName = `SP_Sudah_ACC_${now}.xlsx`;
                XLSX.utils.book_append_sheet(wb, ws, sheetName);

                XLSX.writeFile(wb, fileName);
            },

            error: function (xhr) {
                console.error(
                    "Export Excel Error:",
                    xhr.responseText
                );

                let message = "Gagal mengambil data untuk export Excel.";
                if (xhr.responseJSON && xhr.responseJSON.message) {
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
        $("#sales_ttdKolom").hide().attr("src", "");
        $("#manager_ttdKolom").hide().attr("src", "");
        $("#manager_namaKolom").text("_______________________");
        $("#direktur_ttdKolom").addClass("ttd-element-hidden").attr("src", "");
        $("#direktur_namaKolom").addClass("ttd-element-hidden").text("");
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
                    const message = response.message || "Data Surat Pesanan tidak ditemukan.";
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

                $("#nomor_spSpan").text("No. " + (header.IDSuratPesanan || ""));

                const counterRev = header.CounterRev;

                if (counterRev !== null && counterRev !== undefined && String(counterRev).trim() !== "" && Number(counterRev) > 0) {
                    $("#counterRevPrintSP")
                        .text("REV-" + String(parseInt(counterRev, 10)).padStart(2, "0"))
                        .show();
                } else {
                    $("#counterRevPrintSP").hide().text("");
                }

                $("#no_poKolom").text(header.NO_PO || "");
                $("#tgl_poKolom").text(formatTanggalPrint(header.Tgl_PO));
                $("#tgl_pesanKolom").text(formatTanggalPrint(header.Tgl_Pesan));
                $("#nama_customerKolom").text(customer.NamaCust || header.NamaCust || "");
                $("#alamat_kantorKolom").text(customer.Alamat || "");
                $("#alamat_kirimKolom").text(customer.AlamatKirim || "");
                $("#jenis_bayarKolom").text(header.NamaPembayaran || "");
                $("#syarat_bayarKolom").text(header.SyaratBayar ? header.SyaratBayar + " Hari" : "");
                $("#keterangan_kolom").html((header.Ket || "").replace(/\r\n/g, "<br>").replace(/\n/g, "<br>"));
                $("#nama_salesKolom").text(header.NamaSales || "");
                if (sales && sales.FotoTtd) {
                    $("#sales_ttdKolom")
                        .attr("src", sales.FotoTtd)
                        .show();
                }
                if (manager && manager.NamaUser) {
                    $("#manager_namaKolom")
                        .text(manager.NamaUser);
                }
                if (manager && manager.FotoTtd) {
                    $("#manager_ttdKolom")
                        .attr("src", manager.FotoTtd)
                        .show();
                }

                const adaAccDirektur =
                    header.AccDirektur !== null &&
                    header.AccDirektur !== undefined &&
                    String(header.AccDirektur).trim() !== '' &&
                    header.TglAccDirektur !== null &&
                    header.TglAccDirektur !== undefined &&
                    String(header.TglAccDirektur).trim() !== '';

                if (adaAccDirektur) {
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
                const isSPLokalDirektur = String(header.JenisSP || '').trim().toUpperCase() === 'L';
                const direkturImage = document.getElementById("direktur_ttdKolom");

                if (direkturImage) {
                    if (isSPLokalDirektur) {
                        // Hilangkan sumber gambar agar tidak muncul broken image
                        direkturImage.removeAttribute("src");
                        // Hilangkan tulisan ALT
                        direkturImage.removeAttribute("alt");
                        // Sembunyikan gambar saja
                        direkturImage.style.setProperty("display", "none", "important");
                    } else {
                        // SP Ekspor: kembalikan tampilan normal
                        direkturImage.style.removeProperty("display");
                        direkturImage.setAttribute("alt", "Tanda Tangan Direktur");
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
                console.error("PRINT SP ERROR:", xhr.status, xhr.responseText);
                const message = xhr.responseJSON?.message || "Gagal mengambil data Surat Pesanan.";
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
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    setTimeout(function () {
                        console.log("PRINT READY: Seluruh data dan elemen siap dicetak.");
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
        const wrapper = document.createElement("div");
        const wrapperId = "pdf-sp-render-wrapper-" + Date.now();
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
        clone.style.setProperty("width", PDF_WIDTH + "px", "important");
        clone.style.setProperty("max-width", PDF_WIDTH + "px", "important");
        clone.style.setProperty("margin", "0", "important");
        clone.style.setProperty("padding", "0", "important");
        clone.style.setProperty("display", "block", "important");
        clone.style.setProperty("background", "#ffffff", "important");

        const mainContainer = clone.querySelector(".acs-div-container");

        if (mainContainer) {
            mainContainer.style.setProperty("width", PDF_WIDTH + "px", "important");
            mainContainer.style.setProperty("height", "auto", "important");
            mainContainer.style.setProperty("min-height", "0", "important");
            mainContainer.style.setProperty("overflow", "visible", "important");
            mainContainer.style.setProperty("border", "none", "important");
        }

        wrapper.appendChild(clone);
        document.body.appendChild(wrapper);

        try {
            // =========================================
            // TUNGGU SEMUA GAMBAR
            // =========================================
            const images = Array.from(clone.querySelectorAll("img"));

            await Promise.all(
                images.map(function (img) {
                    if (img.complete && img.naturalWidth > 0) {
                        return Promise.resolve();
                    }
                    if (!img.getAttribute("src")) {
                        return Promise.resolve();
                    }

                    return new Promise(function (resolve) {
                        img.addEventListener("load", resolve, { once: true });
                        img.addEventListener("error", resolve, { once: true });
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
                    const clonedWrapper = clonedDocument.getElementById(wrapperId);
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

            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();
            const margin = 10;
            const usableWidth = pageWidth - (margin * 2);
            const usableHeight = pageHeight - (margin * 2);
            const pagePixelHeight = Math.floor(canvas.width * usableHeight / usableWidth);

            let offsetY = 0;
            let pageIndex = 0;
            while (offsetY < canvas.height) {
                const sliceHeight = Math.min(
                    pagePixelHeight,
                    canvas.height - offsetY
                );
                const pageCanvas = document.createElement("canvas");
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

                const imageData = pageCanvas.toDataURL("image/jpeg", 0.95);
                const imageHeight = sliceHeight * usableWidth / canvas.width;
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

            console.log("TOTAL HALAMAN PDF:", pageIndex);

            return pdf.output("blob");

        } finally {
            wrapper.remove();
        }
    }


    // =====================================================
    // EMAIL SP - LANGSUNG BUKA OUTLOOK CLASSIC
    // =====================================================
    $(document).on("click", ".btnEmailSP", function (e) {
        e.preventDefault();

        // ==========================================
        // CEK SISTEM OPERASI DEVICE
        // ==========================================

        const platform = navigator.userAgentData?.platform || navigator.platform || "";
        const userAgent = navigator.userAgent || "";
        const isWindows = /Windows/i.test(platform) || /Windows NT/i.test(userAgent);

        // ==========================================
        // JIKA BUKAN WINDOWS
        // ==========================================

        if (!isWindows) {
            Swal.fire({
                icon: "warning",
                title: "Aplikasi Outlook (Classic) Tidak Tersedia",
                html: `
                    <div style="font-size:14px;">
                        Silakan gunakan komputer atau laptop
                        Windows untuk mengirim email.
                    </div>
                `,
                confirmButtonText: "Mengerti"
            });

            return;
        }

        const btn = $(this);
        const idSP = String(btn.attr("data-id") || "").trim();
        const counterRev = String(btn.attr("data-counter-rev") || "").trim();
        const url = String(btn.attr("data-email-url") || "").trim();

        // ==========================================
        // VALIDASI DATA
        // ==========================================
        if (!idSP || counterRev === "" || !url) {
            Swal.fire({
                icon: "warning",
                title: "Data Tidak Lengkap",
                text: "ID SP, CounterRev, atau URL tidak ditemukan."
            });
            return;
        }

        // ==========================================
        // CEGAH KLIK BERULANG
        // ==========================================
        if (btn.attr("data-opening") === "1") {
            return;
        }

        btn.attr("data-opening", "1");
        btn.css("pointer-events", "none");

        // ==========================================
        // FUNGSI SELESAI
        // ==========================================
        function selesai() {
            btn.removeAttr("data-opening");
            btn.css("pointer-events", "");
        }

        // ==========================================
        // FUNGSI ERROR
        // ==========================================
        function tampilkanError(message) {
            Swal.close();
            Swal.fire({
                icon: "error",
                title: "Gagal Membuka Outlook",
                text: message || "Terjadi kesalahan."
            });
            selesai();
        }

        // ==========================================
        // VALIDASI FUNGSI CETAK SP
        // ==========================================
        if (typeof window.printSuratPesanan !== "function") {
            tampilkanError("Fungsi printSuratPesanan tidak ditemukan.");
            return;
        }

        if (typeof buatPdfCetakSP !== "function") {
            tampilkanError("Fungsi buatPdfCetakSP tidak ditemukan.");
            return;
        }

        // ==========================================
        // LOADING
        // ==========================================
        Swal.fire({
            title: "Menyiapkan Email...",
            html: `
                <div style="font-size:14px;">
                    <strong>
                        Surat Pesanan ${$('<div>').text(idSP).html()}
                    </strong>
                    <br>
                    <br><br>
                    Mohon ditunggu.
                </div>
            `,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: function () {
                Swal.showLoading();
            }
        });

        // ==========================================
        // AMBIL DATA SP SESUAI COUNTER REV
        // ==========================================
        window.printSuratPesanan(
            idSP,
            counterRev,
            {
                onReady: async function () {
                    try {
                        // =================================
                        // GENERATE PDF CETAK SP
                        // =================================
                        console.log("GENERATE PDF SP UNTUK EMAIL...");
                        const pdfBlob = await buatPdfCetakSP();

                        if (!pdfBlob || pdfBlob.size === 0) {
                            throw new Error(
                                "PDF Surat Pesanan gagal dibuat."
                            );
                        }

                        console.log("PDF SP BERHASIL:", pdfBlob.size);

                        // =================================
                        // BUAT FORM DATA
                        // =================================
                        const formData = new FormData();
                        formData.append("_token", $('meta[name="csrf-token"]').attr("content"));
                        formData.append("counterRev", counterRev);
                        formData.append("sp_pdf", pdfBlob, `SuratPesanan_${idSP}_REV-${counterRev}.pdf`);

                        // =================================
                        // SIAPKAN URL REQUEST
                        // =================================
                        const requestUrl = new URL(url, window.location.origin);

                        // =================================
                        // POST KE CONTROLLER
                        // =================================

                        console.log("POST GENERATE EML:", requestUrl.toString());

                        const response = await fetch(
                            requestUrl.toString(),
                            {
                                method: "POST",
                                credentials: "same-origin",
                                headers: {
                                    "Accept": "application/json",
                                    "X-Requested-With": "XMLHttpRequest"
                                },
                                body: formData
                            }
                        );

                        // =================================
                        // BACA RESPONSE JSON
                        // =================================
                        const responseText = await response.text();
                        let result;

                        try {
                            result = JSON.parse(responseText);
                        } catch (error) {
                            console.error(
                                "SERVER RESPONSE BUKAN JSON:",
                                responseText
                            );
                            throw new Error(
                                "Response server tidak valid. Periksa Controller dan route Laravel."
                            );
                        }

                        // =================================
                        // VALIDASI RESPONSE
                        // =================================
                        if (!response.ok || !result.success) {
                            throw new Error(
                                result.message ||
                                "Gagal membuat draft email."
                            );
                        }

                        if (!result.open_url) {
                            throw new Error(
                                "Signed URL untuk membuka Outlook tidak ditemukan."
                            );
                        }

                        // =================================
                        // VALIDASI SIGNED URL
                        // =================================
                        const openUrl = new URL(result.open_url, window.location.origin);

                        if (!["http:", "https:"].includes(openUrl.protocol)) {
                            throw new Error(
                                "Alamat EML dari server tidak valid."
                            );
                        }

                        // ==========================================
                        // PANGGIL KRR OUTLOOK HELPER OTOMATIS
                        // ==========================================
                        const helperUrl =
                            "krroutlook://open?url=" +
                            encodeURIComponent(openUrl.toString());

                        // Tutup loading
                        Swal.close();

                        console.log("MENJALANKAN KRR OUTLOOK HELPER:", helperUrl);

                        // Langsung jalankan helper tanpa konfirmasi pengguna
                        window.location.href = helperUrl;

                    } catch (error) {
                        console.error("EMAIL SP OUTLOOK ERROR:", error);
                        tampilkanError(error.message);
                    } finally {
                        selesai();
                    }
                },

                // ======================================
                // ERROR PENGAMBILAN DATA SP
                // ======================================
                onError: function (message) {
                    tampilkanError(message);
                }
            }
        );
    });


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
                            throw new Error("PDF Surat Pesanan gagal dibuat.");
                        }

                        console.log("PDF BERHASIL:", pdfBlob.size);

                        const formData = new FormData();

                        formData.append("_token", $('meta[name="csrf-token"]').attr("content"));
                        formData.append("counterRev", counterRev);
                        formData.append("sp_pdf", pdfBlob, `SuratPesanan_${idSP}.pdf`);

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
                            const contentType = response.headers.get("content-type") || "";

                            let message ="Gagal menggabungkan PDF dan dokumentasi.";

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

                        const contentType = response.headers.get("content-type") || "";

                        if (!contentType.includes("application/zip") && !contentType.includes("application/x-zip-compressed")) {
                            const responseText = await response.text();

                            console.error("RESPONSE BUKAN ZIP:", responseText);
                            throw new Error("Server tidak mengembalikan file ZIP.");
                        }

                        // =================================
                        // TERIMA FILE ZIP
                        // =================================
                        const zipBlob = await response.blob();

                        if (zipBlob.size === 0) {
                            throw new Error("File ZIP kosong.");
                        }

                        const safeId = idSP.replace(/[^A-Za-z0-9_-]/g, "_");
                        const revision = String(Number(counterRev)).padStart(2, "0");
                        const fileName = `SP_Dokumentasi_${safeId}_REV-${revision}.zip`;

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

                        console.log();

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

