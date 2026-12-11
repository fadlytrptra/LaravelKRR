@extends('layouts.appSales') @section('content')
@section('title', 'Surat Pesanan Ekspor')
    <script>
        $(document).ready(function() {

            // ==========================================
            // DEFAULT TANGGAL = HARI INI
            // ==========================================
            function getTanggalHariIni() {
                const now = new Date();

                const tahun = now.getFullYear();
                const bulan = String(now.getMonth() + 1).padStart(2, '0');
                const tanggal = String(now.getDate()).padStart(2, '0');

                return `${tahun}-${bulan}-${tanggal}`;
            }

            $('#tgl_awal').val(getTanggalHariIni());
            $('#tgl_akhir').val(getTanggalHariIni());


            // ==========================================
            // DATATABLE
            // ==========================================
            let tableSP = $('#table_SP').DataTable({
                processing: true,
                serverSide: true,

                ajax: {
                    url: "{{ url('spekspor') }}",
                    dataType: "json",
                    type: "POST",

                    data: function(d) {

                        d._token = "{{ csrf_token() }}";

                        // FILTER STATUS
                        d.status = $('#filter_status').val();

                        // FILTER TANGGAL
                        d.tgl_awal = $('#tgl_awal').val();
                        d.tgl_akhir = $('#tgl_akhir').val();

                        console.log("FILTER SP EKSPOR:", {
                            status: d.status,
                            tgl_awal: d.tgl_awal,
                            tgl_akhir: d.tgl_akhir
                        });
                    },

                    error: function(xhr) {

                        console.error("DATATABLE SP EKSPOR ERROR:", {
                            status: xhr.status,
                            response: xhr.responseText
                        });

                    }
                },

                columns: [
                    {
                        data: "IDSuratPesanan",
                        name: "IDSuratPesanan"
                    },
                    {
                        data: "NamaCust",
                        name: "NamaCust"
                    },
                    {
                        data: "Tgl_Pesan",
                        name: "Tgl_Pesan"
                    },
                    {
                        data: "Status",
                        name: "Status"
                    },
                    {
                        data: "Actions",
                        name: "Actions",
                        orderable: false,
                        searchable: false
                    }
                ]
            });


            // ==========================================
            // VALIDASI FILTER TANGGAL
            // ==========================================
            function validasiFilterTanggal() {

                const tglAwal = $('#tgl_awal').val();
                const tglAkhir = $('#tgl_akhir').val();

                if (
                    tglAwal &&
                    tglAkhir &&
                    tglAwal > tglAkhir
                ) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Tanggal Tidak Valid',
                        text: 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.'
                    });

                    return false;
                }

                return true;
            }


            // ==========================================
            // FILTER STATUS
            // ==========================================
            $('#filter_status').on('change', function() {

                if (!validasiFilterTanggal()) {
                    return;
                }

                tableSP.ajax.reload();
            });


            // ==========================================
            // REDISPLAY
            // ==========================================
            $('#btnRedisplay').on('click', function(e) {

                e.preventDefault();

                if (!validasiFilterTanggal()) {
                    return;
                }

                tableSP.ajax.reload(null, true);

            });


            // ==========================================
            // EXPORT EXCEL
            // ==========================================
            $("#btnExportExcel").on("click", function() {

                if (!validasiFilterTanggal()) {
                    return;
                }

                let requestData = {

                    _token: "{{ csrf_token() }}",

                    jenisStore: "exportToExcel",

                    // FILTER STATUS
                    status: $("#filter_status").val(),

                    // FILTER TANGGAL
                    tgl_awal: $("#tgl_awal").val(),
                    tgl_akhir: $("#tgl_akhir").val(),

                    // SEARCH DATATABLE
                    search: {
                        value: tableSP.search()
                    }
                };

                console.log("EXPORT SP EKSPOR:", requestData);

                $.ajax({

                    url: "{{ url('spekspor') }}",

                    method: "POST",

                    data: requestData,

                    success: function(response) {

                        console.log("EXPORT RESPONSE:", response);

                        let rows = response.data ?? response;

                        if (!Array.isArray(rows)) {

                            alert("Format response tidak valid.");

                            console.error("Response bukan array:", rows);

                            return;
                        }

                        if (rows.length === 0) {

                            Swal.fire({
                                icon: "info",
                                title: "Data Tidak Ditemukan",
                                text: "Tidak ada Surat Pesanan Ekspor sesuai filter."
                            });

                            return;
                        }

                        // ==========================================
                        // DATA UNTUK EXCEL
                        // ==========================================
                        let dataToExport = rows.map(function(row) {

                            return {

                                "Nomor SP":
                                    row.IDSuratPesanan ?? "",

                                "Nama Customer":
                                    row.NamaCust ?? "",

                                "Tanggal Pesan":
                                    row.Tgl_Pesan
                                        ? moment(row.Tgl_Pesan).format("DD-MM-YYYY")
                                        : "",

                                "Status":
                                    row.Status ?? "BELUM ADA STATUS"

                            };

                        });


                        // ==========================================
                        // WORKSHEET
                        // ==========================================
                        let ws = XLSX.utils.json_to_sheet(dataToExport);


                        // ==========================================
                        // LEBAR KOLOM
                        // ==========================================
                        ws["!cols"] = [
                            { wch: 20 },
                            { wch: 35 },
                            { wch: 20 },
                            { wch: 25 }
                        ];


                        // ==========================================
                        // WORKBOOK
                        // ==========================================
                        let wb = XLSX.utils.book_new();

                        let now = moment().format("DD-MM-YYYY_HH-mm-ss");

                        let sheetName = `SPEkspor_${now}`.substring(0, 31);

                        XLSX.utils.book_append_sheet(
                            wb,
                            ws,
                            sheetName
                        );


                        // ==========================================
                        // DOWNLOAD
                        // ==========================================
                        let fileName = `SuratPesananEkspor_${now}.xlsx`;

                        XLSX.writeFile(wb, fileName);

                    },

                    error: function(xhr) {

                        console.error(
                            "EXPORT EXCEL ERROR:",
                            xhr.status,
                            xhr.responseText
                        );

                        Swal.fire({
                            icon: "error",
                            title: "Gagal Export",
                            text: xhr.responseJSON?.message ||
                                "Gagal mengambil data Surat Pesanan Ekspor."
                        });

                    }

                });

            });

        });

    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <link href="{{ asset('css/permohonan-s-p.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-10 RDZMobilePaddingLR0">
                @if (Session::has('success'))
                    <div class="alert alert-success">
                        {{ Session::get('success') }}
                    </div>
                @elseif (Session::has('error'))
                    <div class="alert alert-danger">
                        {{ Session::get('error') }}
                    </div>
                @endif
                <button class="acs-icon-btn acs-add-btn acs-float" onclick="openNewWindow('SuratPesananEkspor/create')">
                    <div class="acs-add-icon"></div>
                    <div class="acs-btn-txt">Tambah SP</div>
                </button>
                <div class="card">
                    <div class="card-header">Surat Pesanan Ekspor</div>
                    <div class="card-body RDZOverflow RDZMobilePaddingLR0">

                        <div class="mb-3 d-flex align-items-center flex-wrap" style="gap: 10px;">

                            <label for="filter_status" class="mb-0">
                                Status:
                            </label>

                            <select id="filter_status" class="form-control" style="width: 225px;">
                                <option value="1">SAVED</option>
                                <option value="2">SUBMIT</option>
                                <option value="3">ACC MANAGER</option>
                                <option value="4">ACC DIREKTUR</option>
                                <option value="5">BATAL</option>
                            </select>

                            <label for="tgl_awal" class="mb-0">
                                Tanggal Awal:
                            </label>

                            <input
                                type="date"
                                id="tgl_awal"
                                class="form-control"
                                style="width: 170px;"
                            >

                            <label for="tgl_akhir" class="mb-0">
                                Tanggal Akhir:
                            </label>

                            <input
                                type="date"
                                id="tgl_akhir"
                                class="form-control"
                                style="width: 170px;"
                            >

                            <button
                                type="button"
                                class="btn btn-primary"
                                id="btnRedisplay">
                                Redisplay
                            </button>

                            <button
                                type="button"
                                class="btn btn-success"
                                id="btnExportExcel">
                                Export to Excel
                            </button>

                        </div>

                        <div class="mb-2">
                        </div>
                        <table id="table_SP" class="table table-bordered table-striped SP_datatable" style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nomor SP</th>
                                    <th>Nama Customer</th>
                                    <th>Tanggal Pesan</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    {{-- <button class="btn btn-info" onclick="openNewWindow('PenyesuaianSuratPesanan/A10830A/edit')">EDIT</button> --}}
                </div>
            </div>
        </div>
    </div>
@endsection
