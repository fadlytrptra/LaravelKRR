jQuery(function ($) {
    let csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");
    let tgl_awal = document.getElementById("tgl_awal");
    let tgl_akhir = document.getElementById("tgl_akhir");
    let btn_redisplay = document.getElementById("btn_redisplay");
    let table_atas = $("#table_atas").DataTable({
        // columnDefs: [{ targets: [5, 6], visible: false }],
        // headerCallback: function (thead, data, start, end, display) {
        //     $(thead).find("th")
        //         .css("font-family", "Arial")
        //         .css("font-size", "14px")
        //         .css("text-align", "center");
        // },
        paging: false,
        scrollY: "300px",
        scrollX: "300px",
        scrollCollapse: true,
    });

    const slcTypeMesin = document.getElementById("type_mesin");
    const slcShift = document.getElementById("shift");
    const slcRev = document.getElementById("rev");

    tgl_awal.valueAsDate = new Date();
    tgl_akhir.valueAsDate = new Date();

    tgl_awal.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            tgl_akhir.focus();
        }
    });

    tgl_akhir.addEventListener("keypress", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            $("#" + slcTypeMesin.id).select2("open");
        }
    });
    //#region Select2

    $("#" + slcTypeMesin.id).select2({
        placeholder: "-- Pilih Type Mesin --",
        allowClear: true,
        // dropdownParent: $("#div_parentSelectTypeMesin"),
    });

    $("#" + slcTypeMesin.id).on("change", function () {
        const val = $(this).val();
        console.log(val);

        let allowedType = [];
        switch (val) {
            // case "Rope":
            //     break;

            // case "Belt":
            //     break;
        }
        $("#" + slcShift.id).select2("open");
    });

    $("#" + slcShift.id).select2({
        placeholder: "-- Pilih Shift --",
        allowClear: true,
        // dropdownParent: $("#div_parentSelectShift"),
    });

    $("#" + slcShift.id).on("change", function () {
        const val = $(this).val();
        console.log(val);

        let allowedType = [];
        switch (val) {
            // case "Rope":
            //     break;

            // case "Belt":
            //     break;
        }
        btn_redisplay.focus();
    });

    $("#" + slcRev.id).select2({
        placeholder: "-- Pilih Rev --",
        allowClear: true,
        width: "100%",
    });

    let idLog = null;

    $("#" + slcRev.id).select2({
        placeholder: "-- Pilih Rev --",
        allowClear: true,
        width: "100%",
    });

    $("#" + slcRev.id).on("change", function () {
        const val = $(this).val();

        if (!val || !idLog) {
            return;
        }

        loadDetailLog(idLog, val);
    });

    //#region Button Redisplay
    btn_redisplay.addEventListener("click", async function (event) {
        event.preventDefault();
        table_atas = $("#table_atas").DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: "CekLogCircular/getData",
                dataType: "json",
                type: "GET",
                data: function (d) {
                    return $.extend({}, d, {
                        _token: csrfToken,
                        tgl_awal: tgl_awal.value,
                        tgl_akhir: tgl_akhir.value,
                        type_mesin: $("#" + slcTypeMesin.id).val(),
                        shift: $("#" + slcShift.id).val(),
                    });
                },
            },
            columns: [
                {
                    data: "Id_Log",
                    // render: function (data) {
                    //     return `<input type="checkbox" name="penerimaCheckbox" value="${data}" /> ${data}`;
                    // },
                },
                {
                    data: 'Tgl_Log_raw', // Data asli untuk sorting
                    render: function (data, type, row) {
                        // type === 'display' digunakan saat menampilkan di tabel
                        if (type === 'display') {
                            return row.Tgl_Log; // tampilkan versi m/d/Y
                        }
                        return data; // untuk sorting & filtering (yyyy-mm-dd)  
                    }
                },
                { data: "Shift" },
                { data: "Nama_mesin" },
                { data: "Nama_Barang" },
                { data: "Counter_mesin_awal" },
                { data: "Counter_mesin_akhir" },
                { data: "A_rpm" },
                { data: "Hasil_meter" },
                { data: "Hasil_Kg" },
                { data: "Ket_Status_Log" },
                { data: "Rev" },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function (data, type, row) {
                        let totalRev = parseInt(row.Rev) || 0;

                        if (totalRev <= 0) {
                            return '';
                        }

                        return `
                            <button class="btn btn-sm btn-primary btn-detail"
                                style="width:100px; white-space:nowrap;"
                                data-id="${row.Id_Log}"
                                data-rev="${totalRev}">
                                <i class="fa fa-detail"></i> Detail
                            </button>
                        `;
                    },
                },

            ],
            // order: [[1, "asc"]],
            // columnDefs: [{ targets: [5, 6], visible: false }],
            paging: false,
            scrollY: "400px",
            scrollCollapse: true,
        });
    });

    function escapeHtml(value) {
        return $("<div>").text(value).html();
    }

    function compareDetailData(previous, current) {
        let differentColumns = [];

        if (!previous || !current) {
            return differentColumns;
        }

        const columns = [
            "Id_Log",
            "Tgl_Log",
            "Shift",
            "Nama_mesin",
            "Nama_Barang",
            "Counter_mesin_awal",
            "Counter_mesin_akhir",
            "A_rpm",
            "Hasil_meter",
            "Hasil_Kg",
            "Ket_Status_Log"
        ];

        columns.forEach(function (column) {
            let value1 = previous[column] ?? "";
            let value2 = current[column] ?? "";

            // Membandingkan nilai sebagai string agar angka dan string
            // dengan nilai sama tidak dianggap berbeda.
            if (String(value1).trim() !== String(value2).trim()) {
                differentColumns.push(column);
            }
        });

        return differentColumns;
    }

    function renderTableDetail(tableId, data, differentColumns = []) {
        let tbody = $(tableId + " tbody");

        tbody.empty();

        if (!data) {
            return;
        }

        const columns = [
            "Id_Log",
            "Tgl_Log",
            "Shift",
            "Nama_mesin",
            "Nama_Barang",
            "Counter_mesin_awal",
            "Counter_mesin_akhir",
            "A_rpm",
            "Hasil_meter",
            "Hasil_Kg",
            "Ket_Status_Log",
            "User_Log",
            "Time_Log",
            "Rev"
        ];

        let row = "<tr>";

        columns.forEach(function (column) {
            let value = data[column] ?? "";

            // Penyesuaian nomor Rev untuk tampilan
            if (column === "Rev" && value !== "Current") {
                value = parseInt(value) - 1;
            }

            let className = differentColumns.includes(column)
                ? "data-different"
                : "";

            row += `<td class="${className}">${escapeHtml(value)}</td>`;
        });

        // row += "<td></td></tr>";

        tbody.append(row);
    }

    function updateLabelDetail(rev) {
        let label1 = "";
        let label2 = "";

        if (rev === "current") {
            const totalRev = parseInt(
                $("#" + slcRev.id + " option").filter(function () {
                    return this.value !== "current";
                }).length
            ) || 0;

            label1 = totalRev > 0
                ? "Rev-" + (totalRev - 1)
                : "";

            label2 = "Current Data";

        } else {
            const currentRev = parseInt(rev) || 0;

            label1 = currentRev > 1
                ? "Rev-" + (currentRev - 2)
                : "";

            label2 = "Rev-" + (currentRev - 1);
        }

        $("#label_table_detail1").text(label1);
        $("#label_table_detail2").text(label2);
    }

    function loadDetailLog(id, rev) {
        // Update label berdasarkan pilihan Select2
        updateLabelDetail(rev);

        $.ajax({
            url: "CekLogCircular/getDetail",
            type: "GET",
            dataType: "json",
            data: {
                _token: csrfToken,
                id_log: id,
                rev: rev,
            },
            success: function (response) {

                let previous = response.previous;
                let current = response.current;

                // Cari kolom yang memiliki perbedaan
                let differentColumns = compareDetailData(
                    previous,
                    current
                );

                // Tampilkan data sebelumnya
                renderTableDetail(
                    "#table_detail1",
                    previous,
                    differentColumns
                );

                // Tampilkan data yang dipilih
                renderTableDetail(
                    "#table_detail2",
                    current,
                    differentColumns
                );
            },
            error: function (xhr) {
                console.error(xhr.responseText);

                Swal.fire(
                    "Error",
                    "Gagal mengambil data detail log.",
                    "error"
                );
            }
        });
    }

    $("#table_atas").on("click", ".btn-detail", function () {
        const id = $(this).attr("data-id");
        const totalRev = parseInt($(this).attr("data-rev")) || 0;

        idLog = id;
        $("#modalLabelCustomer").text("Detail ID Log " + id);
        // Kosongkan tabel dan pilihan sebelumnya
        $("#table_detail1 tbody").empty();
        $("#table_detail2 tbody").empty();

        $("#" + slcRev.id).empty();

        // Tambahkan pilihan Rev
        for (let i = 1; i <= totalRev; i++) {
            $("#" + slcRev.id).append(
                new Option("Rev-" + (i - 1), i)
            );
        }

        // Tambahkan Current Data
        $("#" + slcRev.id).append(
            new Option("Current Data", "current")
        );

        // Otomatis pilih Current Data
        $("#" + slcRev.id).val("current").trigger("change");

        $("#modalDetail").modal("show");
    });
});