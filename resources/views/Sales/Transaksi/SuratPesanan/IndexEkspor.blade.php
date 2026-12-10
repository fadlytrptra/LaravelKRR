@extends('layouts.appSales') @section('content')
@section('title', 'Surat Pesanan Ekspor')
    <script>
        $(document).ready(function() {
            let tableSP = $('#table_SP').DataTable({
                processing: true,
                serverSide: true,

                ajax: {
                    url: "{{ url('spekspor') }}",
                    dataType: "json",
                    type: "POST",

                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.status = $('#filter_status').val();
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


            // Filter status
            $('#filter_status').on('change', function() {
                tableSP.ajax.reload();
            });

            // =====================================================
            // EXPORT EXCEL
            // =====================================================
            $("#btnExportExcel").on("click", function () {
                let requestData = {
                    _token: "{{ csrf_token() }}",
                    jenisStore: "exportToExcel",
                    status: $("#filter_status").val(),
                    search: {
                        value: tableSP.search()
                    }
                };

                $.ajax({
                    url: "{{ url('spekspor') }}",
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

                        let dataToExport = rows.map(function (row) {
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

                        let ws = XLSX.utils.json_to_sheet(dataToExport);
                        let wb = XLSX.utils.book_new();
                        let now = moment().format("MM-DD-YYYY_HH-mm-ss");
                        let sheetName = `SPEkspor_${now}`.substring(0, 31);
                        XLSX.utils.book_append_sheet(
                            wb,
                            ws,
                            sheetName
                        );

                        let fileName = `SuratPesananEkspor_${now}.xlsx`;

                        XLSX.writeFile(wb, fileName);
                    },

                    error: function (xhr) {
                        console.error(
                            "Export Excel Error:",
                            xhr.responseText
                        );

                        alert(
                            "Gagal mengambil data untuk export Excel."
                        );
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
                        <div class="mb-3 d-flex align-items-center" style="gap: 10px;">
                            <label for="filter_status" class="mb-0">
                                Status:
                            </label>

                            <select id="filter_status" class="form-control" style="width: 225px;">
                                {{-- <option value="">-- Semua Status --</option> --}}
                                <option value="1">SAVED</option>
                                <option value="2">SUBMIT</option>
                                <option value="3">ACC MANAGER</option>
                                <option value="4">ACC DIREKTUR</option>
                                <option value="5">BATAL</option>
                            </select>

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
