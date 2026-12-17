@extends('layouts.appSales')
@section('content')
@section('title', 'ACC Manager SP')

<link href="{{ asset('css/cetakSPEksporModal.css') }}" rel="stylesheet">
<style>
    .custom-modal-width {
        max-width: 95% !important;
        width: 95% !important;
    }

    .custom-modal-width .modal-content {
        width: 100%;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
    }

    .acs-div-filter,
    .acs-div-filter1,
    .acs-div-filter2 {
        display: flex;
        width: 300px;
        flex-direction: column;
        margin: 4px 0;
    }

    .acs-div-filter3 {
        display: flex;
        width: 300px;
        flex-direction: row;
        margin: 4px 0;
        gap: 3px;
    }

    .acs-div-container {
        width: 900px;
        height: 800px;
        border: 2px solid;
        background-color: white;
    }

    #table_sp {
        border-collapse: collapse;
    }

    #table_sp table tr td,
    #table_sp table tr td:first-child {
        border: 1px solid black !important;
    }

    .cetak-sppdf-container05 table tr td,
    .cetak-sppdf-container05 table tr td:first-child {
        border: none !important;
    }

    .cetak-sppdf-container07 table tr td,
    .cetak-sppdf-container07 table tr td:first-child {
        border: none !important;
    }

    .cetak-sppdf-container09 table tr td,
    .cetak-sppdf-container09 table tr td:first-child {
        border: none !important;
    }

    .cetak-sppdf-container10 table tr td,
    .cetak-sppdf-container10 table tr td:first-child {
        border: none !important;
    }

    .acs-table-border {
        border-right: solid 1px #212529 !important;
        border-bottom: solid 1px #212529 !important;
    }

    #nomor_barangKolom {
        border-left: solid 1px #212529 !important;
        border-bottom: solid 1px #212529 !important;
        border-right: solid 1px #212529 !important;
    }

    @page {
        margin-top: 0cm;
        margin-right: 1cm;
        margin-left: 1cm;
        margin-bottom: 0cm;
    }

    .cetak-sppdf-container {
        position: relative;
        width: 900px;
        min-height: 1050px;
        margin: 0;
        padding: 0;
        background: white;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 15px;
        color: #000;
    }

    .cetak-sppdf-container01 {
        position: relative;
        width: 900px;
        min-height: 1050px;
        margin: 0;
        padding: 0;
        border: 1px solid #222;
        background: white;
    }

    .cetak-sppdf-container02 {
        position: relative;
        width: 100%;
        height: 212px;
        min-height: 212px;
        margin: 0;
        padding: 0;
    }

    .cetak-sppdf-container03 {
        position: relative;
        width: 40%;
        height: 212px;
        margin: 0;
        padding: 0;
    }

    .cetak-sppdf-container04 {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        padding: 3px 5px 0 5px;
        text-align: center;
    }

    .cetak-sppdf-container04 h2 {
        margin: 0 !important;
        font-size: 27px !important;
        line-height: 1.05;
        font-weight: normal;
    }

    .cetak-sppdf-container04 h3 {
        margin: 0 !important;
        font-size: 23px;
        line-height: 1.08;
        font-weight: normal;
    }

    .cetak-sppdf-container04 hr {
        width: 100%;
        margin: 2px 0 0 0 !important;
        padding: 0;
        border: 0 !important;
        border-top: 2px solid #000 !important;
    }

    .cetak-sppdf-container04 h1 {
        margin: 0 !important;
        font-size: 21px !important;
        line-height: 1.1;
        font-weight: normal;
        letter-spacing: 3px;
    }

    .cetak-sppdf-container04 h3:last-child {
        margin-top: 2px !important;
        font-size: 22px;
        line-height: 1.1;
        font-weight: normal;
    }

    .cetak-sppdf-container05 {
        position: absolute;
        left: 0;
        top: 163px;
        width: 38%;
        padding: 0 3px;
        font-size: 15px;
    }

    .cetak-sppdf-container05 table {
        width: auto;
        margin: 0;
        border-collapse: collapse;
    }

    .cetak-sppdf-container05 td {
        padding: 2px 2px;
        border: none !important;
        font-size: 15px;
        line-height: 1.15;
        vertical-align: top;
    }

    .cetak-sppdf-container05 td:nth-child(1) {
        width: 70px;
        white-space: nowrap;
    }

    .cetak-sppdf-container05 td:nth-child(2) {
        width: 12px;
        text-align: center;
    }

    .cetak-sppdf-container05 td:nth-child(3) {
        white-space: nowrap;
    }

    .cetak-sppdf-container06 {
        position: absolute !important;
        top: 0 !important;
        right: 0 !important;
        width: 60% !important;
        height: 163px !important;
        margin: 0 !important;
        padding: 8px 8px 0 8px !important;
    }

    .cetak-sppdf-container07 {
        width: 100%;
    }

    .cetak-sppdf-container07 table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .cetak-sppdf-container07 td {
        padding: 4px 3px;
        border: none !important;
        font-size: 15px;
        line-height: 1.25;
        vertical-align: top;
    }

    .cetak-sppdf-container07 td:nth-child(1) {
        width: 135px;
        white-space: nowrap;
    }


    .cetak-sppdf-container07 td:nth-child(2) {
        width: 12px;
        text-align: center;
    }

    .cetak-sppdf-container07 td:nth-child(3) {
        width: auto;
        white-space: normal !important;
        word-break: break-word !important;
        overflow-wrap: anywhere !important;
        max-width: 100%;
    }

    .cetak-sppdf-container08 {
        width: 100%;
        margin: 0;
        padding: 0 8px;
    }

    #table_sp_print {
        width: 100% !important;
        margin: 0;
        border-collapse: collapse !important;
        table-layout: fixed;
    }

    #table_sp_print th,
    #table_sp_print td {
        border: 1px solid #222 !important;
    }

    #table_sp_print th {
        height: 32px;
        padding: 5px 8px;
        font-size: 15px;
        font-weight: bold;
        text-align: left;
        vertical-align: middle;
        white-space: nowrap;
    }

    #table_sp_print td {
        padding: 7px 8px;
        font-size: 15px;
        line-height: 1.3;
        vertical-align: middle;
    }

    /*MODAL PRINT SP*/
    /* NO */
    #table_sp_print th:nth-child(1),
    #table_sp_print td:nth-child(1) {
        width: 5%;
        text-align: center;
    }

    /* TYPE BARANG */
    #table_sp_print th:nth-child(2),
    #table_sp_print td:nth-child(2) {
        width: 43%;
        text-align: left;
    }

    /* KD. BARANG */
    #table_sp_print th:nth-child(3),
    #table_sp_print td:nth-child(3) {
        width: 15%;
        text-align: left;
        white-space: nowrap;
    }

    /* QUANTITY */
    #table_sp_print th:nth-child(4),
    #table_sp_print td:nth-child(4) {
        width: 15%;
        text-align: left;
        white-space: nowrap;
    }

    /* HARGA SATUAN */
    #table_sp_print th:nth-child(5),
    #table_sp_print td:nth-child(5) {
        width: 22%;
        text-align: left;
        white-space: nowrap;
    }

    #table_sp_print tbody td[colspan] {
        text-align: center !important;
        padding: 8px !important;
        font-size: 15px !important;
    }

    .cetak-sppdf-container09 {
        width: calc(100% - 16px);
        margin: 0 8px;
        padding: 0;
        border: 1px solid #222;
    }

    .cetak-sppdf-container09 table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .cetak-sppdf-container09 td {
        padding: 4px 3px;
        border: none !important;
        font-size: 15px;
        line-height: 1.25;
        vertical-align: top;
    }

    .cetak-sppdf-container09 td:nth-child(1) {
        width: 95px;
        white-space: nowrap;
    }

    .cetak-sppdf-container09 td:nth-child(2) {
        width: 10px;
        text-align: center;
    }

    .cetak-sppdf-container09 td:nth-child(3) {
        width: 105px;
        white-space: nowrap;
    }

    .cetak-sppdf-container09 td:nth-child(4) {
        width: 95px;
        white-space: nowrap;
        padding-left: 5px;
    }

    .cetak-sppdf-container09 td:nth-child(5) {
        width: 10px;
        text-align: center;
    }

    .cetak-sppdf-container09 td:nth-child(6) {
        width: auto;
        white-space: nowrap;
    }

    .cetak-sppdf-container10 {
        width: 100%;
        margin-top: 5px;
        padding: 0 8px;
        overflow: hidden;
    }

    .cetak-sppdf-container10 .kolom-lembar-ke {
        width: 190px !important;
        min-width: 190px !important;
        padding-left: 10px !important;
        padding-right: 5px !important;
        text-align: left !important;
        white-space: nowrap !important;
        vertical-align: top !important;
        line-height: 1.6;
    }

    /* Isi daftar Lembar Ke jangan turun baris */
    .cetak-sppdf-container10 .kolom-lembar-ke br {
        line-height: 1.6;
    }

    .cetak-sppdf-container10 > table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .cetak-sppdf-container10 td,
    .cetak-sppdf-container10 th {
        padding: 3px;
        border: none !important;
        font-size: 15px;
        vertical-align: top;
    }

    .cetak-sppdf-container10 tr:first-child td {
        text-align: center;
        white-space: nowrap;
    }

    .cetak-sppdf-container10 tr:nth-child(2) {
        height: 35px;
    }

    .cetak-sppdf-container10 tr:nth-child(3) {
        height: 60px;
    }

    #nama_salesKolom {
        text-align: center;
        text-decoration: underline;
        vertical-align: bottom !important;
        padding-bottom: 15px !important;
        white-space: nowrap;
    }

    .cetak-sppdf-container10 tr:nth-child(3) th {
        text-align: center;
        vertical-align: bottom;
        padding-bottom: 15px;
    }

    .cetak-sppdf-container10 tr:nth-child(3) td:last-child {
        width: 175px;
        min-width: 175px;
        text-align: left;
        vertical-align: top;
        line-height: 1.6;
        white-space: normal;
    }

    .cetak-sppdf-container10 > div:last-child {
        width: 100% !important;
        margin-top: 5px;
        padding-right: 15px !important;
        text-align: right !important;
        font-size: 13px;
    }

    #modalPrintSP .modal-dialog {
        width: 1100px;
        max-width: 95vw;
        margin: 1.75rem auto;
    }

    #modalPrintSP .modal-content {
        width: 1100px;
        max-width: 95vw;
        min-width: 0;
    }

    #modalPrintSP .modal-body {
        padding: 30px;
        overflow: hidden;
        background: #f5f5f5;
    }

    #modalPrintSP #contoh_printDiv {
        width: 1000px;
        min-height: 0;
        margin: 0;
        padding: 0;
        background: white;
        box-sizing: border-box;
    }

    #modalPrintSP .cetak-sppdf-container {
        width: 1000px !important;
        height: auto !important;
        min-height: 0 !important;
    }

    #modalPrintSP .cetak-sppdf-container01 {
        width: 1000px !important;
        height: auto !important;
        min-height: 0 !important;
        border: 1px solid #222;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin-top: 0cm;
            margin-right: 1cm;
            margin-left: 1cm;
            margin-bottom: 0cm;
        }

        html,
        body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        body * {
            visibility: hidden;
        }

        #contoh_printDiv,
        #contoh_printDiv * {
            visibility: visible;
        }

        #contoh_printDiv {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 210mm !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        .cetak-sppdf-container {
            position: relative;
            width: 210mm !important;
            min-height: 297mm !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
            font-family: Arial, Helvetica, sans-serif;
        }

        .cetak-sppdf-container01 {
            width: 210mm !important;
            min-height: 285mm !important;
            border: 1px solid black !important;
        }

        .cetak-sppdf-container02 {
            height: 212px !important;
            min-height: 212px !important;
        }


        .cetak-sppdf-container03 {
            width: 38% !important;
            height: 212px !important;
        }


        .cetak-sppdf-container04 h2 {
            font-size: 27px !important;
        }


        .cetak-sppdf-container04 h3 {
            font-size: 23px !important;
        }

        .cetak-sppdf-container04 h1 {
            font-size: 23px !important;
        }

        .cetak-sppdf-container05 {
            top: 163px !important;

            width: 38% !important;
        }

        .cetak-sppdf-container05,
        .cetak-sppdf-container05 td {
            font-size: 15px !important;
        }

        .cetak-sppdf-container06 {
            width: 62% !important;
            height: 163px !important;
        }


        .cetak-sppdf-container07 td {
            font-size: 15px !important;
        }

        #table_sp_print {
            width: 100% !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
            page-break-inside: auto;
        }

        #table_sp_print,
        #table_sp_print th,
        #table_sp_print td {
            border: 1px solid black !important;
            padding: 5px;
        }

        #table_sp_print th {
            font-size: 15px !important;
            white-space: nowrap;
            text-align: center;
        }

        #table_sp_print td {
            font-size: 17px !important;
            padding: 5px;
        }

        #table_sp_print td:first-child {
            text-align: center;
        }

        #table_sp_print td:nth-child(3) {
            text-align: center;
        }

        #table_sp_print td:nth-child(4) {
            text-align: left;
        }

        #table_sp_print tr {
            page-break-inside: avoid;
        }

        #table_sp_print thead {
            display: table-header-group;
        }

        .cetak-sppdf-container09 {
            width: calc(100% - 16px) !important;
            margin: 0 8px !important;
            border: 1px solid black !important;
        }

        .cetak-sppdf-container09 table {
            width: 100% !important;
        }

        .cetak-sppdf-container09 td {
            font-size: 17px !important;
        }

        .cetak-sppdf-container10 {
            width: 100% !important;
            margin-top: 5px !important;
            padding: 0 8px !important;
        }

        .cetak-sppdf-container10 td,
        .cetak-sppdf-container10 th {
            font-size: 17px !important;
        }

        .cetak-sppdf-container10 tr:nth-child(2) {
            height: 35px !important;
        }

        .cetak-sppdf-container10 tr:nth-child(3) {
            height: 60px !important;
        }

        .cetak-sppdf-container10 tr:nth-child(3) td:last-child {
            width: 175px !important;
            min-width: 175px !important;
            line-height: 1.6 !important;
        }

        .cetak-sppdf-container10 > div:last-child {
            font-size: 13px !important;
            padding-right: 15px !important;
        }

        .modal,
        .modal-dialog,
        .modal-content,
        .modal-header,
        .modal-footer,
        .modal-body {
            display: none !important;
        }
    }

    .sales-ttd-wrapper {
        width: 100%;
        height: 90px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        position: relative;
    }

    #sales_ttdKolom {
        display: none;
        width: 200px !important;
        height: 95px !important;
        max-width: 200px !important;
        max-height: 95px !important;
        object-fit: contain;
        margin: 0;
        transform: translate(45px, 5px);
    }

    #nama_salesKolom {
        display: block;
        text-align: center;
        text-decoration: underline;
        white-space: nowrap;
        font-weight: bold;
        margin: 0;
        transform: translate(35px, 0px);
    }

    #keterangan_kolom {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        white-space: normal !important;
        overflow-wrap: anywhere !important;
        word-break: break-word !important;
        overflow: hidden !important;
    }

    /* PANEL DOKUMENTASI */
    .view-dokumentasi-panel {
        margin-top: 25px;
        padding: 20px;
        background: #f5f5f5;
        border-top: 3px solid #343a40;
    }

    .view-dokumentasi-title {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #222;
    }

    .view-dokumentasi-item {
        background: #fff;
        border: 1px solid #ddd;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
    }

    .view-dokumentasi-item iframe {
        width: 100%;
        height: 750px;
        border: none;
    }

    .view-dokumentasi-item img {
        display: block;
        max-width: 100%;
        max-height: 900px;
        height: auto;
        margin: auto;
    }

    .view-dokumentasi-empty {
        text-align: center;
        padding: 30px;
        color: #666;
    }

    #modalPrintSP .modal-body,
    #modalPrintSPEkspor .modal-body {
        max-height: 80vh;
        overflow-y: auto !important;
        overflow-x: auto !important;
    }

    .cetak-sppdf-container01 {
        position: relative !important;
    }

    .exp-cetak-sppdf-container01 {
        position: relative !important;
    }

    .counter-rev-print {
        position: absolute;
        top: 8px;
        right: 10px;
        font-size: 15px;
        font-weight: bold;
        color: #000;
        z-index: 10;
        display: none;
    }


    /* =====================================================
    RESPONSIVE PREVIEW SURAT PESANAN LOKAL DAN EKSPOR
    ===================================================== */

    @media screen and (max-width: 767.98px) {

        /* MODAL DIALOG */
        #modalPrintSP .modal-dialog,
        #modalPrintSPEkspor .modal-dialog {
            width: calc(100% - 10px) !important;
            max-width: calc(100% - 10px) !important;
            margin: 5px auto !important;
        }

        /* MODAL CONTENT */
        #modalPrintSP .modal-content,
        #modalPrintSPEkspor .modal-content {
            width: 100% !important;
            max-width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
        }

        /* MODAL BODY */
        #modalPrintSP .modal-body,
        #modalPrintSPEkspor .modal-body {
            width: 100% !important;
            padding: 8px !important;

            max-height: calc(100vh - 130px) !important;

            overflow-x: hidden !important;
            overflow-y: auto !important;

            background: #f5f5f5 !important;
            box-sizing: border-box !important;

            touch-action: pan-y pinch-zoom;
        }

        /* PREVIEW SP LOKAL */
        #modalPrintSP #contoh_printDiv {
            width: 1000px !important;
            min-width: 1000px !important;
            transform-origin: top left !important;
        }

        /* PREVIEW SP EKSPOR */
        #modalPrintSPEkspor #contoh_printDivEkspor {
            width: 900px !important;
            min-width: 900px !important;
            transform-origin: top left !important;
        }
    }
</style>

<link href="{{ asset('css/permohonan-s-p.css') }}" rel="stylesheet">
<link href="{{ asset('css/style.css') }}" rel="stylesheet">
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10 RDZMobilePaddingLR0">
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif
            <div class="card">
                <div class="card-header" id="headerCard">Surat Pesanan Belum ACC Manager</div>
                <div class="card-body RDZOverflow RDZMobilePaddingLR0">
                    <table id="table_SP" class="table table-bordered table-striped SP_datatable" style="width:100%">
                        <thead class="thead-light">
                            <tr>
                                <th>Nomor SP</th>
                                <th>Nama Customer </th>
                                <th>Nama Sales</th>
                                <th>Nama Input</th>
                                <th>Tanggal Input</th>
                                <th>Tanggal Pesan</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                                <tr>
                                    <td class="RDZPaddingTable RDZCenterTable">
                                        <input type="checkbox"
                                            name="selected[]"
                                            value="{{ $item->IDSuratPesanan }}">

                                        <a href="javascript:void(0);"
                                            class="btn-view-dokumentasi"
                                            data-id="{{ $item->IDSuratPesanan }}"
                                            data-dokumentasi-url="{{ route('surat-pesanan-manager.dokumentasi', [], false) }}"
                                            style="cursor: pointer; color: #007bff; text-decoration: underline;">

                                            {{ $item->IDSuratPesanan }}

                                        </a>
                                    </td>
                                    <td class="RDZPaddingTable RDZCenterTable">{{ $item->NamaCust }}</td>
                                    <td class="RDZPaddingTable RDZCenterTable">{{ $item->NamaSales }}</td>
                                    <td class="RDZPaddingTable RDZCenterTable">{{ $item->NamaInput ?? '-' }}</td>
                                    <td class="RDZPaddingTable RDZCenterTable">
                                        {{ date('m-d-Y H:i:s', strtotime($item->TglInput)) }}
                                    </td>
                                    <td class="RDZPaddingTable RDZCenterTable">
                                        {{ date('m-d-Y', strtotime($item->Tgl_Pesan)) }}
                                    </td>
                                    <td class="RDZPaddingTable RDZCenterTable">
                                        @if (!empty($item->Dokumentasi))
                                            <button type="button"
                                                class="btn btn-sm btn-primary btn-download-sp-dokumentasi"
                                                data-id="{{ $item->IDSuratPesanan }}"
                                                data-download-url="{{ route('surat-pesanan-manager.download-gabungan') }}"
                                                title="Download SP dan Dokumentasi">

                                                <i class="fas fa-download"></i> Download
                                            </button>
                                        @else
                                            <button type="button"
                                                class="btn btn-sm btn-secondary"
                                                disabled>
                                                Tidak Ada
                                            </button>
                                        @endif
                                    </td>

                                    {{-- <td class="acs-td-button">
                                            <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                                action="{{ url('SuratPesananManager/' . $item->IDSuratPesanan . '/up') }}"
                                                method="POST" enctype="multipart/form-data">
                                                {{ csrf_field() }}
                                                <button type="submit" class="btn btn-sm btn-success"><span>&#x2713;</span>
                                                    Setujui</button>
                                            </form>
                                        </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="checkbox_all" value="option2">
                        <label class="form-check-label" for="checkbox2">Pilih Semua</label>
                    </div>
                    <div style="gap: 5px; grid-template-columns: auto;">
                        {{-- <form onsubmit="return confirm('Apakah Anda Yakin untuk menyetujui semua surat pesanan?');"
                                id="form_submitAll" action="{{ url('/SuratPesananManager/upall') }}" method="POST"
                                enctype="multipart/form-data">
                                {{ csrf_field() }}
                                <button class="btn btn-sm btn-success" id="button_submitAll"><span>&#x2713;</span>
                                    Setujui Semua</button>
                            </form> --}}
                        <form
                            onsubmit="return confirm('Apakah Anda Yakin untuk menyetujui surat pesanan yang sudah dipilih?');"
                            id="form_submitSelected" action="{{ url('/SuratPesananManager/upall') }}" method="POST"
                            enctype="multipart/form-data">
                            {{-- {{ url('/SuratPesananManager/upall') }} --}}
                            {{ csrf_field() }}
                            <button class="btn btn-sm btn-success" id="button_submitSelected"><span>&#x2713;</span>
                                Setujui Surat Pesanan yang Dipilih</button>
                            <button type="button" class="btn btn-sm btn-primary" id="btn_edit"
                                style="width: 80px;"><span>&#x270E;</span> Edit</button>
                            <button type="button" class="btn btn-sm btn-danger" id="btn_hapus"
                                style="width: 80px;"><span>&#x1F5D1;</span> Batal</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="createSPModal" tabindex="-1" aria-labelledby="createSPModalLabel" aria-hidden="true">
    <div class="modal-dialog custom-modal-width" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createSPModalLabel">Tambah Surat Pesanan</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="permohonan-s-p-form" id="form_suratPesanan" method="POST"
                    action="{{ url('SuratPesanan') }}">
                    {{ csrf_field() }}
                    <div class="permohonan-s-p-container01" id="div_headerSuratPesanan">
                        <div class="permohonan-s-p-container02"> <span class="permohonan-s-p-text">Tgl
                                Pesan</span>{{-- <span
                                class="permohonan-s-p-text01">Jenis SP</span> --}}
                            <span permohonan-s-p-text03 style="display: none" id="lbl_sp">Nomor SP</span>
                            <span class="permohonan-s-p-text02">Customer</span> <span class="permohonan-s-p-text03">No.
                                PO</span>
                            <span class="permohonan-s-p-text04">Tgl. PO</span> <span class="permohonan-s-p-text05">No.
                                PI</span>
                        </div>
                        <div class="permohonan-s-p-container03">
                            <div class="permohonan-s-p-container04"> <input type="date" id="tgl_pesan"
                                    name="tgl_pesan" placeholder="placeholder" class="permohonan-s-p-textinput input" />
                                {{-- <div class="permohonan-s-p-textinput01"> </div> <input type="text" placeholder="Jenis SP" class="permohonan-s-p-textinput01 input" /> <button class="permohonan-s-p-button button">...</button> --}}
                                <select name="jenis_sp" id="jenis_sp" class="form-control">
                                    <option disabled selected value>-- Pilih Jenis SP --</option>
                                    @foreach ($jenis_sp as $data)
                                        <option value="{{ $data->IDJnsSuratPesanan }}">
                                            {{ $data->JnsSuratPesanan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="permohonan-s-p-container05" style="margin: 1%;">
                                <input type="text" placeholder="Nomor SP" class="permohonan-s-p-textinput04 input"
                                    id="no_spText" name="no_spText" style="display: none" readonly />
                                <select name="no_spSelect" id="no_spSelect" class="form-control"
                                    style="display: none">
                                    <option disabled selected value>-- Pilih Nomor SP --</option>
                                    @foreach ($list_sp as $data)
                                        <option value="{{ $data->IDSuratPesanan }}">{{ $data->IDSuratPesanan }}
                                            | {{ $data->NamaCust }}</option>
                                    @endforeach
                                </select>
                                <button id="list_noSP" class="permohonan-s-p-button18 button" style="display: none"
                                    disabled>
                                    <span>Lihat Data</span></button>
                            </div>
                            <div class="permohonan-s-p-container06"> <select name="list_customer" id="list_customer"
                                    class="form-control">
                                    <option disabled selected value>-- Pilih Customer --</option>
                                    @foreach ($list_customer as $data)
                                        @php
                                            $parts = explode('-', $data->IDCust);
                                        @endphp
                                        <option value="{{ trim($parts[1]) }}">{{ $data->NamaCust }} |
                                            {{ $data->IDCust }}</option>
                                    @endforeach
                                </select></div>
                            <div class="permohonan-s-p-container07"> <input type="text" placeholder="Nomor PO"
                                    class="permohonan-s-p-textinput46 input" id="no_po" name="no_po" /> </div>
                            <div class="permohonan-s-p-container08"> <input type="date" id="tgl_po"
                                    name="tgl_po" placeholder="placeholder"
                                    class="permohonan-s-p-textinput05 input" /> </div>
                            <div class="permohonan-s-p-container09"> <input type="text" placeholder="Nomor PI"
                                    class="permohonan-s-p-textinput06 input" id="no_pi" name="no_pi" /> </div>
                        </div>
                        <div class="permohonan-s-p-container10"> <span class="permohonan-s-p-text06">Sales</span>
                            <span class="permohonan-s-p-text07">Mata Uang</span> <span
                                class="permohonan-s-p-text08">Jns
                                Bayar</span> <span class="permohonan-s-p-text09">Syarat Bayar</span> <span
                                class="permohonan-s-p-text10">Keterangan</span>
                        </div>
                        <div class="permohonan-s-p-container11">
                            <div class="permohonan-s-p-container12"> <select name="list_sales" id="list_sales"
                                    class="form-control">
                                    <option disabled selected value>-- Pilih Sales --</option>
                                    @foreach ($list_sales as $data)
                                        <option value="{{ $data->IDSales }}">{{ $data->NamaSales }}</option>
                                    @endforeach
                                </select> {{-- <input type="text" placeholder="Nama Sales" class="permohonan-s-p-textinput07 input" name="list_sales" id="list_sales" list="data_sales" /> <datalist id="data_sales"> @foreach ($list_sales as $data) <option value="{{ $data->IDSales }} - {{ $data->NamaSales }}"></option> @endforeach </datalist> --}} {{-- <button class="permohonan-s-p-button03 button">...</button> --}} </div>
                            <div class="permohonan-s-p-container13"> <input type="text" placeholder="Mata Uang"
                                    class="permohonan-s-p-textinput08 input" id="mata_uang" name="mata_uang" />
                            </div>
                            <div class="permohonan-s-p-container14"> <select name="jenis_bayar" id="jenis_bayar"
                                    class="form-control">
                                    <option disabled selected value>-- Pilih Jenis Bayar --</option>
                                    @foreach ($jenis_bayar as $data)
                                        <option value="{{ $data->IdPembayaran }}">{{ $data->NamaPembayaran }}
                                        </option>
                                    @endforeach
                                </select> {{-- <input type="text" placeholder="Jenis Bayar" class="permohonan-s-p-textinput09 input" name="jenis_bayar" id="jenis_bayar" list="data_jenisbayar" /> <datalist id="data_jenisbayar"> @foreach ($jenis_bayar as $data) <option value="{{ $data->IdPembayaran }} - {{ $data->NamaPembayaran }}"></option> @endforeach </datalist> <button class="permohonan-s-p-button04 button">...</button> --}} </div>
                            <div class="permohonan-s-p-container15"> <input type="text"
                                    class="permohonan-s-p-textinput10 input" id="syarat_bayar" name="syarat_bayar"
                                    placeholder="" /> <span class="permohonan-s-p-text11"> <span>Hari</span> <br />
                                </span>
                                <span class="permohonan-s-p-text14"> <span>Faktur PJK:</span> <br /> </span>
                                <input type="radio" class="permohonan-s-p-radiobutton" id="faktur_pjkBiasa"
                                    name="faktur_pjk" value="0" required checked /> <span
                                    class="permohonan-s-p-text17"> <span>Biasa</span>
                                    <br /> </span> <input type="radio" class="permohonan-s-p-radiobutton1"
                                    id="faktur_pjkSederhana" name="faktur_pjk" value="1" /> <span
                                    class="permohonan-s-p-text20">
                                    <span>Sederhana</span> <br />
                                </span>
                            </div>
                            <div class="permohonan-s-p-container16">
                                <textarea class="input" name="keterangan" id="keterangan" cols="60" rows="3" placeholder="Keterangan"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="permohonan-s-p-container17" id="div_tabelSuratPesanan">
                        <table class="permohonan-s-p-table" id="list_view" name="list_view">
                            <thead class="thead-light">
                                <tr>
                                    <th>Nama Barang</th> {{-- 0 --}}
                                    <th>Kode Barang</th> {{-- 1 --}}
                                    <th>Harga Satuan</th> {{-- 2 --}}
                                    <th>Jumlah</th> {{-- 3 --}}
                                    <th>Terkirim</th>{{-- 4 --}}
                                    <th>Satuan</th> {{-- 5 --}}
                                    <th>Rencana Kirim</th> {{-- 6 --}}
                                    <th>Lunas</th> {{-- 7 --}}
                                    <th>PPN</th> {{-- 8 --}}
                                    <th>B.Karung</th> {{-- 9 --}}
                                    <th>In.Karung</th> {{-- 10 --}}
                                    <th>Bi.Karung</th>{{-- 11 --}}
                                    <th>B.Inner</th> {{-- 12 --}}
                                    <th>In.Inner</th> {{-- 13 --}}
                                    <th>Bi.Inner</th>{{-- 14 --}}
                                    <th>B.Lami</th> {{-- 15 --}}
                                    <th>In.Lami</th> {{-- 16 --}}
                                    <th>Bi.Lami</th>{{-- 17 --}}
                                    <th>B.OPP</th> {{-- 18 --}}
                                    <th>In.OPP</th> {{-- 19 --}}
                                    <th>Bi.OPP</th> {{-- 20 --}}
                                    <th>B.Kertas</th> {{-- 21 --}}
                                    <th>In.Kertas</th> {{-- 22 --}}
                                    <th>Bi.Kertas</th>{{-- 23 --}}
                                    <th>Bi.Lain2</th> {{-- 24 --}}
                                    <th>BS.Total</th> {{-- 25 --}}
                                    <th>Total Cost</th> {{-- 26 --}}
                                    <th>B.KarungMTR</th>{{-- 27 --}}
                                    <th>B.InnerMTR</th>{{-- 28 --}}
                                    <th>B.LamiMTR</th>{{-- 29 --}}
                                    <th>B.OPPMTR</th> {{-- 30 --}}
                                    <th>B.KertasMTR</th> {{-- 31 --}}
                                    <th>BS.TotalMTR</th> {{-- 32 --}}
                                    <th>Jns SP</th> {{-- 33 --}}
                                    <th>IDPesanan</th> {{-- 34 --}}
                                    <th>Informasi Tambahan</th> {{-- 35 --}}
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="permohonan-s-p-container18" id="div_detailSuratPesanan">
                        <div class="permohonan-s-p-container19"> <span>Jenis Brg</span> <span>Kat. Utama</span>
                            <span>Kategori</span> <span>Sub Kategori</span> <span>Nama Brg</span> <span>Kode
                                Brg</span>
                        </div>
                        <div class="permohonan-s-p-container20">
                            <div class="permohonan-s-p-container21"> <select name="jenis_brg" id="jenis_brg"
                                    class="form-control">
                                    <option disabled selected value>-- Pilih Jenis Barang --</option>
                                    @foreach ($jenis_brg as $data)
                                        <option value="{{ $data->IDJnsBrg }}">{{ $data->NamaJnsBrg }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="permohonan-s-p-container22">
                                <select name="kategori_utama" id="kategori_utama" class="form-control">
                                    <option disabled selected value>-- Pilih Kategori Utama --</option>
                                    @foreach ($kategori_utama as $data)
                                        <option value="{{ $data->no_kat_utama }}">{{ $data->nama_kat_utama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="permohonan-s-p-container23">
                                <select name="kategori" id="kategori" class="form-control"></select>
                            </div>
                            <div class="permohonan-s-p-container24">
                                <select name="sub_kategori" id="sub_kategori" class="form-control"></select>
                            </div>
                            <div class="permohonan-s-p-container25">
                                <select name="nama_barang" id="nama_barang" class="form-control"></select>
                            </div>
                            <div class="permohonan-s-p-container26">
                                <input type="text" id="kode_barang" placeholder="Kode Barang"
                                    class="permohonan-s-p-textinput17 input" readonly />
                                <span id="enter_kodeBarang" style="display: none">Tekan Enter</span>
                            </div>
                        </div>
                        <div class="permohonan-s-p-container27"> <span>Qty Pesan</span> <span>Harga
                                Satuan</span> <span>P P
                                N</span> <span id="lbl_lunas">Status Lunas</span><span id="lbl_informasi">Informasi
                                Tambahan</span></div>
                        <div class="permohonan-s-p-container28">
                            <div class="permohonan-s-p-container29"> <input type="text" placeholder="Qty Pesan"
                                    class="permohonan-s-p-textinput18 input" id="qty_pesan" /> </div>
                            <div class="permohonan-s-p-container30"> <input type="text" placeholder="Harga Satuan"
                                    class="permohonan-s-p-textinput19 input" id="harga_satuan" /> </div>
                            <div class="permohonan-s-p-container31"> <input type="text" placeholder="P P N"
                                    class="permohonan-s-p-textinput20 input" id="ppn" /> </div>
                            <div class="permohonan-s-p-container31"> <input type="text" placeholder="Belum Lunas"
                                    class="permohonan-s-p-textinput20 input" id="lunas" /> </div>
                            <div class="permohonan-s-p-container31">
                                <textarea name="informasi_tambahan" id="informasi_tambahan" cols="20" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="permohonan-s-p-container32"> <span>Satuan Jual</span> <span
                                class="permohonan-s-p-span1">Sat Gudang</span> <span>Rencana Kirim</span>
                        </div>
                        <div class="permohonan-s-p-container33">
                            <div class="permohonan-s-p-container34"> <select name="satuan_jual" id="satuan_jual"
                                    class="form-control">
                                    <option disabled selected value>-- Pilih Satuan Jual --</option>
                                    @foreach ($list_satuan as $data)
                                        <option value="{{ $data->No_satuan }}">{{ $data->Nama_satuan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="permohonan-s-p-container35">
                                <input type="text" placeholder="Satuan Primer"
                                    class="permohonan-s-p-textinput22 input" id="satuan_primer" readonly />
                                <input type="text" placeholder="Satuan Sekunder"
                                    class="permohonan-s-p-textinput23 input" id="satuan_sekunder" readonly />
                                <input type="text" placeholder="Satuan Tritier"
                                    class="permohonan-s-p-textinput24 input" id="satuan_tritier" readonly />
                            </div>
                            <div class="permohonan-s-p-container36">
                                <input type="date" placeholder="Rencana Kirim"
                                    class="permohonan-s-p-textinput25 input" id="rencana_kirim" />
                            </div>
                        </div>
                        <div class="permohonan-s-p-container37">
                            <button class="permohonan-s-p-button11 button" id="add_button">Add</button>
                            <button class="permohonan-s-p-button12 button" id="update_button">Update</button>
                            <button class="permohonan-s-p-button13 button" id="delete_button">Delete</button>
                        </div>
                    </div>
                    <div id="div_beratStandard" class="acs-div-beratStandard">
                        <div class="acs-div-beratStandard1">
                            <label>Berat Standart (Gram) - Index Harga</label>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.16;align-content:center;">
                                        <label for="berat_karung" style="margin: 0;margin-bottom: 10%">Berat Karung:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="berat_karung" id="berat_karung"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>X</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="index_karung" id="index_karung"
                                                placeholder="Index Karung" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>=</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.25">
                                        <div class="input-group">
                                            <input type="number" name="berat_indexKarung" id="berat_indexKarung"
                                                placeholder="Berat Index Karung" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.16;align-content:center;">
                                        <label for="berat_inner" style="margin: 0;margin-bottom: 10%">Berat Inner:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="berat_inner" id="berat_inner"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>X</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="index_inner" id="index_inner"
                                                placeholder="Index Inner" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>=</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.25">
                                        <div class="input-group">
                                            <input type="number" name="berat_indexInner" id="berat_indexInner"
                                                placeholder="Berat Index Inner" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.16;align-content:center;">
                                        <label for="berat_lami" style="margin: 0;margin-bottom: 10%">Berat Lami:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="berat_lami" id="berat_lami"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>X</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="index_lami" id="index_lami"
                                                placeholder="Index Lami" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>=</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.25">
                                        <div class="input-group">
                                            <input type="number" name="berat_indexLami" id="berat_indexLami"
                                                placeholder="Berat Index Lami" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.16;align-content:center;">
                                        <label for="berat_opp" style="margin: 0;margin-bottom: 10%">Berat OPP:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="berat_opp" id="berat_opp"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>X</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="index_opp" id="index_opp"
                                                placeholder="Index OPP" class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>=</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.25">
                                        <div class="input-group">
                                            <input type="number" name="berat_indexOpp" id="berat_indexOpp"
                                                placeholder="Berat Index OPP" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.16;align-content:center;">
                                        <label for="berat_kertas" style="margin: 0;margin-bottom: 10%">Berat Kertas:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="berat_kertas" id="berat_kertas"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>X</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="index_kertas" id="index_kertas"
                                                placeholder="Index Kertas" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.01">
                                        <label style="font-size: 22px;"><b>=</b></label>
                                    </div>
                                    <div class="form-group"style="flex: 0.25">
                                        <div class="input-group">
                                            <input type="number" name="berat_indexKertas" id="berat_indexKertas"
                                                placeholder="Berat Index Kertas" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.16;align-content:center;">
                                        <label for="berat_standardTotal" style="margin: 0;margin-bottom: 10%">Berat
                                            Standard Total:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.2">
                                        <div class="input-group">
                                            <input type="number" name="berat_standardTotal" id="berat_standardTotal"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group"style="flex: 0.125"></div>
                                    <div class="form-group"style="flex: 0.1;align-content:center;">
                                        <label for="biaya_lain" style="margin: 0;margin-bottom: 10%">Biaya Lain2:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.25">
                                        <div class="input-group">
                                            <input type="number" name="biaya_lain" id="biaya_lain"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.485"></div>
                                    <div class="form-group"style="flex: 0.1;align-content:center;">
                                        <label for="total_cost" style="margin: 0;margin-bottom: 10%">Total Cost:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.25">
                                        <div class="input-group">
                                            <input type="number" name="total_cost" id="total_cost"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="div_beratStandardMeter" class="acs-div-beratStandard2">
                            <label>Berat Standard (MTR)</label>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.25;align-content:center;">
                                        <label for="berat_karungMeter" style="margin: 0;margin-bottom: 10%">Berat
                                            Karung:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.75">
                                        <div class="input-group">
                                            <input type="number" name="berat_karungMeter" id="berat_karungMeter"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.25;align-content:center;">
                                        <label for="berat_innerMeter" style="margin: 0;margin-bottom: 10%">Berat
                                            Inner:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.75">
                                        <div class="input-group">
                                            <input type="number" name="berat_innerMeter" id="berat_innerMeter"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.25;align-content:center;">
                                        <label for="berat_lamiMeter" style="margin: 0;margin-bottom: 10%">Berat Lami:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.75">
                                        <div class="input-group">
                                            <input type="number" name="berat_lamiMeter" id="berat_lamiMeter"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.25;align-content:center;">
                                        <label for="berat_oppMeter" style="margin: 0;margin-bottom: 10%">Berat OPP:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.75">
                                        <div class="input-group">
                                            <input type="number" name="berat_oppMeter" id="berat_oppMeter"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.25;align-content:center;">
                                        <label for="berat_kertasMeter" style="margin: 0;margin-bottom: 10%">Berat
                                            Kertas:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.75">
                                        <div class="input-group">
                                            <input type="number" name="berat_kertasMeter" id="berat_kertasMeter"
                                                class="form-control" min="0" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex" style="gap: 0.5%;width: 100%">
                                    <div class="form-group"style="flex: 0.25;align-content:center;">
                                        <label for="berat_standardTotalMeter" style="margin: 0;margin-bottom: 10%">BS
                                            Total:
                                        </label>
                                    </div>
                                    <div class="form-group"style="flex: 0.75">
                                        <div class="input-group">
                                            <input type="number" name="berat_standardTotalMeter"
                                                id="berat_standardTotalMeter" class="form-control" min="0"
                                                readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="div_saldoInventory">
                        <span>Saldo Inventory</span>
                        <table id="table_saldoInventory" class="permohonan-s-p-table" style="cursor: default">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Divisi</th>
                                    <th>Saldo Tritier</th>
                                    <th>Sat. Tritier</th>
                                    <th>Saldo Sekunder</th>
                                    <th>Sat. Sekunder</th>
                                    <th>Saldo Primer</th>
                                    <th>Sat. Primer</th>
                                    <th>Objek</th>
                                    <th>Kel. Utama</th>
                                    <th>Kelompok</th>
                                    <th>Sub Kelompok</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <div class="permohonan-s-p-container61">
                        <button id="isi_button" class="permohonan-s-p-button14 button">
                            <span>Proses</span></button>
                        <button id="edit_button" class="permohonan-s-p-button16 button">
                            <span>Koreksi</span></button>
                        <button id="hapus_button" class="permohonan-s-p-button17 button" style="display: none">
                            <span>Hapus</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{--Modal Cetak SP lokal--}}
<div class="modal fade" id="modalPrintSP" tabindex="-1" role="dialog" aria-labelledby="modalPrintSPLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPrintSPLabel">
                    Surat Pesanan
                </h5>

                <div class="form-inline ml-auto mr-3">
                    <label for="selectCounterRevPrintSP" class="mr-2 mb-0">
                        Versi SP:
                    </label>

                    <select
                        id="selectCounterRevPrintSP"
                        class="form-control form-control-sm"
                        style="min-width:110px;">
                    </select>
                </div>

                <button type="button"
                    class="close"
                    id="btnClosePrintSP"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body"
                 style="background: #f5f5f5;">

                {{-- TEMPLATE PRINT --}}
                <div id="contoh_printDiv">
                    <div class="cetak-sppdf-container">
                        <div class="cetak-sppdf-container01">
                            <span id="counterRevKolom" class="counter-rev-print"></span>
                            <div class="cetak-sppdf-container02">
                                <div class="cetak-sppdf-container03">
                                    <div class="cetak-sppdf-container04">
                                        <h2 style="margin-bottom:0px;font-size:28px">
                                            <span>PT. KERTA RAJASA RAYA</span>
                                        </h2>

                                        <h3 style="margin-bottom:0px">
                                            <span>WARU - SIDOARJO</span>
                                            <br>
                                        </h3>

                                        <hr style="border:1px solid black;margin-left:3px;margin:0px">

                                        <h1 style="font-size:24px;margin-bottom:0px">
                                            <span>
                                                S U R A T&nbsp;&nbsp;P E S A N A N
                                            </span>
                                            <br>
                                        </h1>

                                        <h3>
                                            <span id="nomor_spSpan">
                                                No.
                                            </span>
                                            <br>
                                        </h3>
                                    </div>

                                    <div class="cetak-sppdf-container05">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td>PO NO</td>
                                                    <td>:</td>
                                                    <td id="no_poKolom"></td>
                                                </tr>

                                                <tr>
                                                    <td>Tanggal PO</td>
                                                    <td>:</td>
                                                    <td id="tgl_poKolom"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="cetak-sppdf-container06">
                                    <div class="cetak-sppdf-container07">
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td>Tanggal Pesanan</td>
                                                    <td>:</td>
                                                    <td id="tgl_pesanKolom"></td>
                                                </tr>
                                                <tr>
                                                    <td>Nama Langganan</td>
                                                    <td>:</td>
                                                    <td id="nama_customerKolom"></td>
                                                </tr>
                                                <tr>
                                                    <td style="white-space:nowrap;vertical-align:top;">
                                                        Alamat Langganan
                                                    </td>
                                                    <td style="vertical-align:top;">
                                                        :
                                                    </td>
                                                    <td id="alamat_kantorKolom"></td>
                                                </tr>
                                                <tr>
                                                    <td style="vertical-align:top;">
                                                        Alamat Kirim
                                                    </td>
                                                    <td style="vertical-align:top;">
                                                        :
                                                    </td>
                                                    <td id="alamat_kirimKolom"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="cetak-sppdf-container08">
                                <table style="width:100%;" id="table_sp_print">
                                    <thead>
                                        <tr>
                                            <th>NO.</th>
                                            <th>TYPE BARANG</th>
                                            <th>KD. BARANG</th>
                                            <th>QUANTITY</th>
                                            <th>HARGA SATUAN</th>
                                        </tr>
                                    </thead>

                                    <tbody id="table_sp_print_body">
                                    </tbody>
                                </table>
                            </div>

                            <div class="cetak-sppdf-container09">
                                <table>
                                    <tr>
                                        <td>Jenis Bayar</td>
                                        <td>:</td>
                                        <td id="jenis_bayarKolom"></td>

                                        <td class="label-kanan">
                                            Syarat Bayar
                                        </td>
                                        <td>:</td>
                                        <td>
                                            <span id="syarat_bayarKolom"></span> Hari
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="white-space:nowrap; vertical-align:top;">
                                            Rencana Kirim
                                        </td>

                                        <td style="vertical-align:top;">
                                            :
                                        </td>

                                        <td id="rencana_kirimKolom"
                                            style="white-space:nowrap; vertical-align:top;">
                                        </td>

                                        <td class="label-kanan"
                                            style="vertical-align:top;">
                                            Keterangan
                                        </td>

                                        <td style="vertical-align:top;">
                                            :
                                        </td>

                                        <td id="keterangan_kolom"
                                            style="vertical-align:top;">
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <div class="cetak-sppdf-container10">
                                <table style="margin-left:8px">
                                    <tbody>
                                        <tr>
                                            <td style="text-align:center;white-space:nowrap;padding-left:20px">
                                                WIRANIAGA LOKAL
                                            </td>
                                            <td>&nbsp;&nbsp;</td>
                                            <td style="text-align:center;padding-left:50px">
                                                MANAGER
                                            </td>
                                            <td>&nbsp;&nbsp;</td>
                                            <td style="text-align:center;padding-left:55px">
                                                DIREKTUR
                                            </td>
                                            <td>&nbsp;&nbsp;</td>
                                            <td style="text-align:center;padding-left:70px">
                                                PPIC
                                            </td>
                                            <td>&nbsp;&nbsp;</td>
                                            <td class="kolom-lembar-ke">
                                                Lembar Ke:
                                            </td>
                                        </tr>

                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <th style="
                                                border:none!important;
                                                text-align:center;
                                                vertical-align:bottom;
                                                padding-bottom:20px;
                                                white-space:nowrap;
                                            ">
                                                <div class="sales-ttd-wrapper">

                                                    <img
                                                        id="sales_ttdKolom"
                                                        src=""
                                                        alt="Tanda Tangan Sales"
                                                    >

                                                    <span id="nama_salesKolom">
                                                        _______________________
                                                    </span>

                                                </div>
                                            </th>
                                            <th style="border:none!important"></th>
                                            <th style="border:none!important;
                                                       text-align:center;
                                                       vertical-align:bottom;
                                                       padding-bottom:36px;">
                                                ______________________
                                            </th>
                                            <th style="border:none!important"></th>
                                            <th style="border:none!important;
                                                       text-align:center;
                                                       vertical-align:bottom;
                                                       padding-bottom:36px;">
                                                _______________________
                                            </th>
                                            <th style="border:none!important"></th>
                                            <th style="border:none!important;
                                                       text-align:center;
                                                       vertical-align:bottom;
                                                       padding-bottom:36px;">
                                                _______________________
                                            </th>
                                            <th style="border:none!important;"></th>
                                            <td class="kolom-lembar-ke">
                                                1. Putih - Produksi <br>
                                                2. Merah - QC <br>
                                                3. Kuning - Adm. Piutang <br>
                                                4. Hijau - Arsip Pemasaran
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <br>

                                <div style="width:100%;
                                            text-align:right;
                                            padding-right:25px;">
                                    <span>FM-PL-03-01/01</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="btnTutupPrintSP">
                    Tutup
                </button>

                {{-- <button type="button" class="btn btn-primary" id="btnPrintSP">
                    Print
                </button> --}}
            </div>
        </div>
    </div>
</div>


{{-- ================================================= --}}
{{-- MODAL CETAK SP EKSPOR --}}
{{-- ================================================= --}}
<div class="modal fade" id="modalPrintSPEkspor" tabindex="-1" role="dialog" aria-labelledby="modalPrintSPEksporLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width:1100px;">
        <div class="modal-content">

            {{-- HEADER MODAL --}}
            <div class="modal-header">
                <h5 class="modal-title" id="modalPrintSPEksporLabel">
                    Surat Pesanan Ekspor
                </h5>

                <div class="form-inline ml-auto mr-3">
                    <label for="selectCounterRevPrintSPEkspor" class="mr-2 mb-0">
                        Versi SP:
                    </label>

                    <select
                        id="selectCounterRevPrintSPEkspor"
                        class="form-control form-control-sm"
                        style="min-width:110px;">
                    </select>
                </div>

                <button type="button"
                    class="close"
                    id="btnClosePrintSPEkspor"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>


            {{-- BODY MODAL --}}
            <div class="modal-body" style="background:#f5f5f5; overflow:auto; padding:30px;">
                <div id="contoh_printDivEkspor" style="width:100%; background:white;">
                    <div class="exp-acs-div-container">
                        <div class="exp-cetak-sppdf-container">
                            <div class="exp-cetak-sppdf-container01">
                                <span id="exp_counterRevKolom" class="counter-rev-print"></span>
                                <div class="exp-cetak-sppdf-container02">
                                    <div class="exp-cetak-sppdf-container03">
                                        <div class="exp-cetak-sppdf-container04">
                                            <h2 style="margin-bottom:0px;font-size:28px">
                                                <span>
                                                    PT. KERTA RAJASA RAYA
                                                </span>
                                            </h2>

                                            <h3 style="margin-bottom:0px">
                                                <span>
                                                    JL. Raya Tropodo No. 1
                                                </span>

                                                <br>

                                                <span>
                                                    Waru - Sidoarjo
                                                </span>

                                                <br>
                                            </h3>

                                            <hr style="border:1px solid black; margin-left:3px; margin:0px;">
                                            <h3 style="margin-bottom:0px">
                                                <span>
                                                    SURAT PESANAN
                                                </span>
                                                <br>
                                            </h3>

                                            <h3>
                                                <span id="exp_no_spKolom">
                                                    No.
                                                </span>
                                                <br>
                                            </h3>
                                        </div>

                                        <br>

                                        {{-- ================================= --}}
                                        {{-- NOMOR PI DAN PO --}}
                                        {{-- ================================= --}}
                                        <div class="exp-cetak-sppdf-container05">
                                            <span>
                                                Telah pesan barang-barang di bawah ini:
                                            </span>

                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            PI NO
                                                        </td>
                                                        <td>
                                                            :
                                                        </td>
                                                        <td id="exp_no_piKolom"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            PO NO
                                                        </td>
                                                        <td>
                                                            :
                                                        </td>
                                                        <td id="exp_no_poKolom"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    {{-- ================================= --}}
                                    {{-- DATA CUSTOMER --}}
                                    {{-- ================================= --}}

                                    <div class="exp-cetak-sppdf-container06">
                                        <div class="exp-cetak-sppdf-container07">
                                            <table>
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            Tanggal Pesanan
                                                        </td>
                                                        <td>
                                                            :&nbsp;
                                                        </td>
                                                        <td id="exp_tgl_pesanKolom"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            Nama Langganan
                                                        </td>
                                                        <td>
                                                            :&nbsp;
                                                        </td>
                                                        <td id="exp_nama_customerKolom"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="
                                                            white-space:nowrap;
                                                            vertical-align:top;
                                                        ">
                                                            Alamat Langganan
                                                        </td>
                                                        <td style="vertical-align:top;">
                                                            :&nbsp;
                                                        </td>
                                                        <td id="exp_alamat_kantorKolom"></td>
                                                    </tr>
                                                    <tr>
                                                        <td style="vertical-align:top;">
                                                            Destination
                                                        </td>
                                                        <td style="vertical-align:top;">
                                                            :&nbsp;
                                                        </td>
                                                        <td id="exp_destination_kolom"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                {{-- ================================= --}}
                                {{-- TABEL DETAIL BARANG --}}
                                {{-- ================================= --}}

                                <div class="exp-cetak-sppdf-container08">
                                    <table style="width:100%;" id="table_sp_ekspor">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>
                                                    GENERAL SPECIFICATION
                                                </th>
                                                <th>
                                                    SIZE / CODE
                                                </th>
                                                <th>
                                                    QUANTITY
                                                </th>
                                                <th>
                                                    KODE BARANG
                                                </th>
                                                <th>HARGA SATUAN</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table_sp_ekspor_body">
                                        </tbody>
                                    </table>
                                </div>

                                {{-- ================================= --}}
                                {{-- KETERANGAN / REMARKS --}}
                                {{-- ================================= --}}
                                <div class="exp-cetak-sppdf-container09">
                                    <table id="exp_table_keterangan">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    Remarks
                                                </td>
                                                <td>
                                                    :&nbsp;
                                                </td>
                                                <td>
                                                    <table>
                                                        <tbody>
                                                            <tr>
                                                                <td style="white-space:nowrap;">
                                                                    1. Quantity
                                                                </td>
                                                                <td>
                                                                    :&nbsp;
                                                                </td>
                                                                <td id="exp_remarks_quantityKolom"></td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    2. Packing
                                                                </td>
                                                                <td>
                                                                    :&nbsp;
                                                                </td>
                                                                <td id="exp_remarks_packingKolom"></td>
                                                            </tr>
                                                            <tr>
                                                                <td>
                                                                    3. Price
                                                                </td>
                                                                <td>
                                                                    :&nbsp;
                                                                </td>
                                                                <td id="exp_remarks_priceKolom"></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>

                                            {{-- COUNTRY OF ORIGIN --}}
                                            <tr>
                                                <td style="white-space:nowrap;">
                                                    Country of Origin
                                                </td>
                                                <td>
                                                    :&nbsp;
                                                </td>
                                                <td>
                                                    Indonesia
                                                </td>
                                            </tr>

                                            {{-- PORT OF LOADING --}}
                                            <tr>
                                                <td>
                                                    Port of Loading
                                                </td>
                                                <td>
                                                    :&nbsp;
                                                </td>
                                                <td>
                                                    Tanjung Perak, Surabaya - Indonesia
                                                </td>
                                            </tr>

                                            {{-- DESTINATION PORT --}}
                                            <tr>
                                                <td>
                                                    Destination Port
                                                </td>
                                                <td>
                                                    :&nbsp;
                                                </td>
                                                <td id="exp_destination_portKolom"
                                                    contenteditable="true">
                                                </td>
                                            </tr>


                                            {{-- CARGO READY --}}
                                            <tr>
                                                <td>
                                                    Cargo Ready
                                                </td>
                                                <td>
                                                    :&nbsp;
                                                </td>
                                                <td id="exp_cargo_readyKolom"></td>
                                            </tr>


                                            {{-- CONDITION --}}
                                            <tr id="exp_item_conditionKolom"
                                                style="display:none;">
                                                <td>
                                                    Condition
                                                </td>
                                                <td>
                                                    :
                                                </td>
                                                <td>
                                                    Quantity and Amount ± 10%
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                {{-- ================================= --}}
                                {{-- TANDA TANGAN --}}
                                {{-- ================================= --}}

                                <div class="exp-cetak-sppdf-container10">
                                    <div class="exp-cetak-sppdf-container-tanda-tangan">

                                        {{-- PENERIMA ORDER --}}
                                        <div class="exp-cetak-sppdf-tanda-tangan">
                                            <span>
                                                Penerima Order
                                            </span>

                                            <div class="exp-sales-ttd-wrapper">
                                                <img
                                                    id="exp_sales_ttdKolom"
                                                    src=""
                                                    alt="Tanda Tangan Sales"
                                                >
                                            </div>

                                            <input
                                                type="text"
                                                class="exp-signature"
                                                id="exp_nama_penerimaOrderKolom"
                                                value=""
                                            >

                                        </div>

                                        {{-- SALES MANAGER --}}
                                        <div class="exp-cetak-sppdf-tanda-tangan2">
                                            <span style="white-space:nowrap;">
                                                Sales Manager
                                            </span>

                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                            <br>

                                            <span class="exp-signature">
                                                Rudy Santoso
                                            </span>

                                        </div>

                                        {{-- PIMPINAN --}}

                                        <div class="exp-cetak-sppdf-tanda-tangan1">
                                            <span>
                                                Pimpinan
                                            </span>

                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                            <br>

                                            <span
                                                contenteditable="true"
                                                class="exp-signature">
                                                Tjahyo Santoso
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FOOTER MODAL --}}
            <div class="modal-footer">
{{--
                <button type="button"
                    class="btn btn-primary"
                    id="btnPrintSPEkspor">

                    <i class="fas fa-print"></i>
                    Print

                </button> --}}

                <button type="button"
                    class="btn btn-secondary"
                    id="btnTutupPrintSPEkspor">
                    Tutup
                </button>
        </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#table_SP').DataTable({
            order: [
                [0, 'desc']
            ],
            searching: true
        });
    });
</script>
<script>
    window.pdfJsWorkerSrc = @json(
        asset('vendor/pdfjs/pdf.worker.min.js') . '?v=3.11.174'
    );
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="{{ asset('vendor/pdfjs/pdf.min.js') }}?v=3.11.174"></script>
<script src="{{ asset('js/Sales/AccManagerSP.js') }}"></script>

<script>
    // =====================================================
    // RESPONSIVE PREVIEW SP LOKAL DAN EKSPOR
    // =====================================================
    $(document).ready(function () {
        const printPreviewConfigs = [
            {
                modalId: "modalPrintSP",
                previewId: "contoh_printDiv",
                defaultWidth: 1000
            },
            {
                modalId: "modalPrintSPEkspor",
                previewId: "contoh_printDivEkspor",
                defaultWidth: 900
            }
        ];


        // =================================================
        // RESET PREVIEW
        // =================================================
        function resetPrintPreview(config) {
            const preview = document.getElementById(config.previewId);

            if (!preview) return;

            preview.style.transform = "";
            preview.style.transformOrigin = "";
            preview.style.marginBottom = "";

        }

        // =================================================
        // HITUNG SKALA PREVIEW
        // =================================================
        function fitPrintPreview(config) {
            const modal = document.getElementById(config.modalId);
            const preview = document.getElementById(config.previewId);

            if (!modal || !preview) return;
            if (!modal.classList.contains("show")) {
                return;
            }

            const modalBody = modal.querySelector(".modal-body");

            if (!modalBody) return;

            // Reset skala sebelumnya sebelum menghitung ulang
            preview.style.transform = "none";
            preview.style.marginBottom = "0px";

            const bodyStyle = window.getComputedStyle(modalBody);
            const paddingLeft = parseFloat(bodyStyle.paddingLeft) || 0;
            const paddingRight = parseFloat(bodyStyle.paddingRight) || 0;
            const availableWidth = modalBody.clientWidth - paddingLeft - paddingRight;

            if (availableWidth <= 0) return;
            // =============================================
            // UKUR LEBAR ASLI DOKUMEN
            // =============================================

            const innerContent = preview.firstElementChild;

            const originalWidth = Math.max(
                config.defaultWidth,
                preview.offsetWidth,
                preview.scrollWidth,
                innerContent ? innerContent.offsetWidth : 0,
                innerContent ? innerContent.scrollWidth : 0
            );


            // =============================================
            // UKUR TINGGI ASLI DOKUMEN
            // =============================================

            const originalHeight = Math.max(
                preview.offsetHeight,
                preview.scrollHeight,
                innerContent ? innerContent.offsetHeight : 0,
                innerContent ? innerContent.scrollHeight : 0
            );


            // =============================================
            // HITUNG SCALE
            // =============================================

            const scale = Math.min(
                1,
                availableWidth / originalWidth
            );


            // =============================================
            // TERAPKAN SCALE
            // =============================================

            preview.style.transformOrigin = "top left";

            preview.style.transform = `scale(${scale})`;

            // Sesuaikan ruang kosong akibat transform
            preview.style.marginBottom = `${(scale - 1) * originalHeight}px`;


            console.log("RESPONSIVE PRINT PREVIEW:", {
                modal: config.modalId,
                originalWidth: originalWidth,
                availableWidth: availableWidth,
                scale: scale
            });

        }


        // =================================================
        // JALANKAN SETELAH MODAL DIBUKA
        // =================================================
        printPreviewConfigs.forEach(function (config) {
            const modalSelector = "#" + config.modalId;

            $(modalSelector).on(
                "shown.bs.modal",
                function () {
                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            fitPrintPreview(config);
                        });
                    });
                }
            );

            // Reset ketika modal ditutup
            $(modalSelector).on(
                "hidden.bs.modal",
                function () {
                    resetPrintPreview(config);
                }
            );
        });


        // =================================================
        // HITUNG ULANG KETIKA UKURAN LAYAR BERUBAH
        // =================================================

        $(window).on(
            "resize orientationchange",
            function () {

                printPreviewConfigs.forEach(function (config) {

                    fitPrintPreview(config);

                });

            }
        );


        // =================================================
        // RESET TRANSFORM SAAT PRINT
        // =================================================
        window.addEventListener("beforeprint", function () {
            printPreviewConfigs.forEach(function (config) {
                resetPrintPreview(config);
            });
        });


        window.addEventListener("afterprint", function () {
            printPreviewConfigs.forEach(function (config) {
                fitPrintPreview(config);
            });
        });
    });

</script>
@endsection
