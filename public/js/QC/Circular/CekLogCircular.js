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

    const slcLokasi = document.getElementById("lokasi");
    $("#" + slcLokasi.id).select2({
        placeholder: "-- Pilih Lokasi --"
    });

    $("#" + slcLokasi.id).on("change", function () {
        const val = $(this).val();
        let allowedType = [];
        // if (val === "Mojosari") {
        //     $("#div_parentSelectMesin").show();
        // } else {
        //     $("#div_parentSelectMesin").hide();

        //     // Reset pilihan Mesin jika lokasi bukan Mojosari
        //     $("#" + slcMesin.id).val(null).trigger("change");
        // }

        switch (val) {
            case "Tropodo":
                btn_redisplay.click();
                break;

            case "Mojosari Gedung B":
                btn_redisplay.click();
                break;

            case "Mojosari Gedung D":
                btn_redisplay.click();
                break;
        }
    });

    //#region Button Redisplay
    btn_redisplay.addEventListener("click", async function (event) {
        event.preventDefault();

        let lokasi = $("#" + slcLokasi.id).val();

        let url = lokasi === "Mojosari Gedung B"
            ? "CekLogCircular/getDataMojosariB"
            : "CekLogCircular/getData";

        table_atas = $("#table_atas").DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: url,
                dataType: "json",
                type: "GET",
                data: function (d) {
                    return $.extend({}, d, {
                        _token: csrfToken,
                        tgl_awal: tgl_awal.value,
                        tgl_akhir: tgl_akhir.value,
                        type_mesin: $("#" + slcTypeMesin.id).val(),
                        shift: $("#" + slcShift.id).val(),
                        lokasi: lokasi,
                    });
                },
            },
            columns: [
                { data: "Id_Log" },
                {
                    data: "Tgl_Log_raw",
                    render: function (data, type, row) {
                        if (type === "display") {
                            return row.Tgl_Log;
                        }
                        return data;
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
            paging: false,
            scrollY: "400px",
            scrollCollapse: true,
        });
    });

    function loadAllDetailLog(id) {

        let lokasi = $("#" + slcLokasi.id).val();

        let url = lokasi === "Mojosari Gedung B"
            ? "CekLogCircular/getDetailMojosariB"
            : "CekLogCircular/getDetail";

        $.ajax({
            url: url,
            type: "GET",
            dataType: "json",
            data: {
                _token: csrfToken,
                id_log: id,
            },
            success: function (response) {

                $("#container_detail_log").empty();

                if (!response.data || response.data.length === 0) {
                    $("#container_detail_log").html(
                        '<p class="text-center">Data tidak ditemukan.</p>'
                    );
                    return;
                }

                response.data.forEach(function (item, index) {

                    let label = item.Rev === "Current"
                        ? "Current Data"
                        : "Rev-" + (parseInt(item.Rev) - 1);

                    let tableId = "table_detail_" + index;

                    let html = `
                    <div class="table-container mb-4">

                        <div class="mb-2">
                            <label class="fw-bold">${label}</label>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered"
                                id="${tableId}"
                                style="width:100%">

                                <thead class="table-dark">
                                    <tr>
                                        <th>ID. Log</th>
                                        <th>Tanggal</th>
                                        <th>Shift</th>
                                        <th>Nama Mesin</th>
                                        <th>Nama Barang</th>
                                        <th>Counter Awal</th>
                                        <th>Counter Akhir</th>
                                        <th>RPM</th>
                                        <th>Hasil Meter</th>
                                        <th>Hasil KG</th>
                                        <th>Status Log</th>
                                        <th>User</th>
                                        <th>Time</th>
                                        <th>Rev</th>
                                    </tr>
                                </thead>

                                <tbody></tbody>

                            </table>
                        </div>

                    </div>
                `;

                    $("#container_detail_log").append(html);

                    renderDetailRow(
                        "#" + tableId,
                        item
                    );

                });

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

    function renderDetailRow(tableId, data) {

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

            // Sesuaikan nomor Rev untuk tampilan
            if (column === "Rev" && value !== "Current") {
                value = parseInt(value) - 1;
            }

            row += `
            <td>${escapeHtml(value)}</td>
        `;

        });

        row += "</tr>";

        $(tableId + " tbody").append(row);
    }

    function escapeHtml(value) {
        return $("<div>").text(value).html();
    }

    $("#table_atas").on("click", ".btn-detail", function () {
        const id = $(this).attr("data-id");

        $("#modalLabelCustomer").text("Detail ID Log " + id);

        // Kosongkan seluruh tabel sebelumnya
        $("#container_detail_log").empty();

        // Tampilkan modal
        $("#modalDetail").modal("show");

        // Ambil seluruh riwayat revisi
        loadAllDetailLog(id);
    });
});