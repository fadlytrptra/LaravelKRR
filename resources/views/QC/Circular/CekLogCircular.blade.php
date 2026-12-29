@extends('layouts.appQC')
@section('content')
@section('title', 'Cek Log Circular')
{{-- <link href="{{ asset('css/ListPurchaseOrder.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet"> --}}
<style>
    .switch-lampu .form-check-input {
        width: 3.2rem;
        height: 1.6rem;
        cursor: pointer;
    }

    .switch-lampu .form-check-input:checked {
        background-color: #28a745;
        border-color: #28a745;
    }

    .switch-lampu .form-check-input:not(:checked) {
        background-color: #dc3545;
        border-color: #dc3545;
    }

    .switch-lampu .form-check-label {
        margin-left: 8px;
        font-weight: bold;
    }

    .switch-lampu .text-on {
        color: #28a745;
    }

    .switch-lampu .text-off {
        color: #dc3545;
    }

    .data-different {
        background-color: #fff176 !important;
        font-weight: bold;
    }

    .select2-container .select2-selection--single {
        height: 38px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }
</style>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12 RDZMobilePaddingLR0">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @elseif (Session::has('error'))
                <div class="alert alert-danger">
                    {{ Session::get('error') }}
                </div>
            @endif
            <div class="card font-weight-bold">
                <div class="card-header">Cek Log Circular</div>
                <div class="card-body RDZOverflow RDZMobilePaddingLR0">
                    <div class="col-12">
                        <div class="row align-items-end">

                            <div class="col-md-2">
                                <label for="tgl_awal" class="form-label mb-1">Tanggal Awal</label>
                                <input type="date" class="form-control font-weight-bold" id="tgl_awal"
                                    name="tgl_awal">
                            </div>

                            <div class="col-auto">
                                <label class="form-label mb-1">s/d</label>
                            </div>

                            <div class="col-md-2">
                                <label for="tgl_akhir" class="form-label mb-1">Tanggal Akhir</label>
                                <input type="date" class="form-control font-weight-bold" id="tgl_akhir"
                                    name="tgl_akhir">
                            </div>

                            <div class="col-md-3">
                                <label for="lokasi" class="form-label mb-1">Lokasi</label>
                                <select id="lokasi" class="form-select form-select-sm" style="width: 100%">
                                    <option>Tropodo</option>
                                    <option>Mojosari Gedung B</option>
                                    <option>Mojosari Gedung D</option>
                                </select>
                            </div>

                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-1">
                                <label for="type_mesin">Type Mesin</label>
                            </div>

                            <div class="col-md-3">
                                <select id="type_mesin" class="form-select form-select-sm" style="width: 100%">
                                    <option></option>
                                    @foreach ($listTypeMesin as $d)
                                        <option value="{{ $d->IdType_Mesin }}">
                                            {{ $d->IdType_Mesin . ' | ' . $d->Type_Mesin }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1 d-flex justify-content-end">
                                <label for="shift">Shift</label>
                            </div>
                            <div class="col-md-2">
                                <select id="shift" class="form-select form-select-sm" style="width: 100%">
                                    {{-- <option disabled selected>Pilih Shift</option> --}}
                                    <option></option>
                                    <option value="P">P</option>
                                    <option value="S">S</option>
                                    <option value="M">M</option>
                                </select>
                            </div>
                            <div class="col-2">
                                <div class="col-12">
                                    <button class="btn btn-info w-100" id="btn_redisplay">Redisplay</button>
                                </div>
                            </div>
                        </div>
                        <br>
                        <div class="table-container">
                            <table class="table table-bordered" id="table_atas" style="width: 100%">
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
                                        <th>Jumlah Rev</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        <br>
                        {{-- <div style="display: flex; justify-content: space-between;">
                            <button type="button" class="btn btn-success" id="btn_proses"
                                style="width: 130px; margin-left: 10px;">
                                PROSES
                            </button>

                            <button type="button" class="btn btn-secondary" id="btn_batal"
                                style="width: 100px; margin-right: 10px;">
                                BATAL
                            </button>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-modal-width {
        max-width: 90%;
    }
</style>
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog custom-modal-width">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabelCustomer">Detail Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="container_detail_log">
                    <!-- Tabel detail akan dibuat melalui JavaScript -->
                </div>
                {{-- <div class="col-md-2">
                    <label for="rev" class="fw-bold">Rev</label>
                    <select id="rev" class="form-select form-select-sm" style="width: 100%">
                        <option></option>
                    </select>
                </div>
                <br>
                <div class="table-container">
                    <div class="col-md-1">
                        <label id="label_table_detail1">Rev</label>
                    </div>
                    <div class="table-container">
                        <table class="table table-bordered" id="table_detail1" style="width: 100%">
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
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <div class="table-container">
                    <div class="col-md-1">
                        <label id="label_table_detail2">Rev</label>
                    </div>
                    <div class="table-container">
                        <table class="table table-bordered" id="table_detail2" style="width: 100%">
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
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>
</div>
{{-- <script src="{{ asset('js/Accounting/Piutang/MaintenanceFakturPajakPenjualan.js') }}"></script> --}}
<script type="text/javascript" src="{{ asset('js/QC/Circular/CekLogCircular.js') }}"></script>
@endsection
