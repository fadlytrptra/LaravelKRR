@extends('layouts.appSales')
@section('content')
@section('title', 'ACC Direktur SP')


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
        word-break: normal;
        overflow-wrap: break-word;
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
        white-space: normal !important;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .cetak-sppdf-container10 {
        width: 100%;
        margin-top: 5px;
        padding: 0 8px;
        overflow: hidden;
    }

    .cetak-sppdf-container10 > table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        margin: 0;
    }

    .cetak-sppdf-container10 td,
    .cetak-sppdf-container10 th {
        padding: 3px;
        border: none !important;
        font-size: 15px;
        vertical-align: top;
    }

    /* WIRANIAGA LOKAL */
    .cetak-sppdf-container10 tr:first-child td:nth-child(1),
    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(1) {
        width: 150px;
    }

    /* SPACE */
    .cetak-sppdf-container10 tr:first-child td:nth-child(2),
    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(2) {
        width: 10px;
        padding-left: 0;
        padding-right: 0;
    }

    /* MANAGER */
    .cetak-sppdf-container10 tr:first-child td:nth-child(3),
    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(3) {
        width: 145px;
    }

    /* SPACER */
    .cetak-sppdf-container10 tr:first-child td:nth-child(4),
    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(4) {
        width: 10px;
        padding-left: 0;
        padding-right: 0;
    }

    /* DIREKTUR */
    .cetak-sppdf-container10 tr:first-child td:nth-child(5),
    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(5) {
        width: 145px;
    }

    /* SPACER */
    .cetak-sppdf-container10 tr:first-child td:nth-child(6),
    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(6) {
        width: 10px;
        padding-left: 0;
        padding-right: 0;
    }

    /* PPIC */
    .cetak-sppdf-container10 tr:first-child td:nth-child(7),
    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(7) {
        width: 120px;
    }

    /* SPACER */
    .cetak-sppdf-container10 tr:first-child td:nth-child(8),
    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(8) {
        width: 10px;
        padding-left: 0;
        padding-right: 0;
    }

    /* LEMBAR KE */
    .cetak-sppdf-container10 tr:first-child td:nth-child(9),
    .cetak-sppdf-container10 tr:nth-child(3) td:nth-child(9) {
        width: 145px;
    }

    .cetak-sppdf-container10 tr:first-child td {
        text-align: center;
        white-space: nowrap;
        vertical-align: middle;
    }

    .cetak-sppdf-container10 tr:first-child td:nth-child(9) {
        text-align: left;
    }

    .cetak-sppdf-container10 tr:nth-child(2) {
        height: 35px;
    }

    .cetak-sppdf-container10 tr:nth-child(2) td {
        height: 35px;
        padding: 0;
    }

    .cetak-sppdf-container10 tr:nth-child(3) {
        height: 100px;
    }

    .cetak-sppdf-container10 tr:nth-child(3) th {
        text-align: center;
        vertical-align: bottom;
        border: none !important;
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
        transform: translate(0, 0);
    }

    #nama_salesKolom {
        display: block;
        text-align: center;
        text-decoration: underline;
        white-space: nowrap;
        font-weight: bold;
        margin: 0;
    }

    .manager-ttd-wrapper {
        width: 100%;
        height: 90px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        position: relative;
    }

    #manager_ttdKolom {
        display: none;
        width: 200px !important;
        height: 95px !important;
        max-width: 200px !important;
        max-height: 95px !important;
        object-fit: contain;
        margin: 0;
        transform: translate(0, 0);
    }

    #manager_namaKolom {
        display: block;
        text-align: center;
        text-decoration: underline;
        white-space: nowrap;
        font-weight: bold;
        margin: 0;
    }

    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(5),
    .cetak-sppdf-container10 tr:nth-child(3) th:nth-child(7) {
        text-align: center;
        vertical-align: bottom;
        padding-bottom: 36px;
        white-space: nowrap;
    }

    .cetak-sppdf-container10 .kolom-lembar-ke {
        width: 145px !important;
        min-width: 145px !important;
        text-align: left !important;
        vertical-align: top !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        line-height: 1.6;
        white-space: normal;
        transform: translateX(20px);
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

    .manager-ttd-wrapper {
        width: 100%;
        height: 90px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        position: relative;
    }

    #manager_ttdKolom {
        display: none;
        width: 200px !important;
        height: 95px !important;
        max-width: 200px !important;
        max-height: 95px !important;
        object-fit: contain;
        margin: 0;
        transform: translate(-3px, -10px);
    }

    #manager_namaKolom {
        display: block;
        text-align: center;
        text-decoration: underline;
        white-space: nowrap;
        font-weight: bold;
        margin: 0;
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
            font-size: 17px !important;
        }

        .cetak-sppdf-container06 {
            width: 62% !important;

            height: 163px !important;
        }

        .cetak-sppdf-container07 td {
            font-size: 17px !important;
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
            overflow: hidden !important;
        }

        .cetak-sppdf-container10 > table {
            width: 100% !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
        }

        .cetak-sppdf-container10 td,
        .cetak-sppdf-container10 th {
            font-size: 17px !important;
            border: none !important;
        }

        /* Tinggi area tanda tangan */
        .cetak-sppdf-container10 tr:nth-child(2) {
            height: 35px !important;
        }

        .cetak-sppdf-container10 tr:nth-child(3) {
            height: 100px !important;
        }

        /* Lembar Ke */
        .cetak-sppdf-container10 .kolom-lembar-ke {
            width: 145px !important;
            min-width: 145px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            text-align: left !important;
            vertical-align: top !important;
            line-height: 1.6;
            white-space: normal !important;
            transform: translateX(20px);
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
        transform: translate(12px, -10px);
    }

    #nama_salesKolom {
        display: block;
        text-align: center;
        text-decoration: underline;
        white-space: nowrap;
        font-weight: bold;
        margin: 0;
        transform: translate(0px, 0px);
    }

    /* PANEL DOKUMENTASI DI BAWAH TEMPLATE CETAK SP */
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
        display: block;
        width: 100%;
        height: 750px;
        border: none;
        background: #fff;
    }

    .view-dokumentasi-item img {
        display: block;
        max-width: 100%;
        max-height: 900px;
        height: auto;
        margin: auto;
    }

    /* SCROLL MODAL */
    #modalPrintSP .modal-body,
    #modalPrintSPEkspor .modal-body {
        max-height: 80vh;
        overflow-y: auto !important;
        overflow-x: auto !important;
    }

    .exp-cetak-sppdf-container01 {
        position: relative !important;
    }

    .counter-rev-direktur {
        position: absolute !important;
        top: 8px !important;
        right: 10px !important;

        font-size: 14px !important;
        font-weight: bold !important;
        color: #000 !important;

        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent !important;

        padding: 0 !important;
        margin: 0 !important;

        z-index: 20;
        display: none;
    }

</style>


<link href="{{ asset('css/style.css') }}" rel="stylesheet">

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10 RDZMobilePaddingLR0">

            {{-- SUCCESS --}}
            @if (Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
            @endif

            {{-- ERROR --}}
            @if (Session::has('error'))
                <div class="alert alert-danger">
                    {{ Session::get('error') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header" id="headerCard">
                    Surat Pesanan Belum ACC Direktur
                </div>

                <div class="card-body RDZOverflow RDZMobilePaddingLR0">
                    <table id="table_SP"
                        class="table table-bordered table-striped SP_datatable"
                        style="width:100%">

                        <thead class="thead-light">
                            <tr>
                                <th>Nomor SP</th>
                                <th>Nama Customer</th>
                                <th>Nama Sales</th>
                                <th>Tanggal Pesan</th>
                                {{-- <th>Acc Manager</th> --}}
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($data as $item)
                                <tr>
                                    <td class="RDZPaddingTable RDZCenterTable">
                                        <input type="checkbox"
                                            class="checkbox_sp"
                                            name="selected[]"
                                            value="{{ $item->IDSuratPesanan }}">

                                        <a href="javascript:void(0);"
                                            class="btn-view-dokumentasi"
                                            data-id="{{ $item->IDSuratPesanan }}"
                                            style="cursor:pointer;
                                                color:#007bff;
                                                text-decoration:underline;">
                                            {{ $item->IDSuratPesanan }}
                                        </a>
                                    </td>

                                    <td class="RDZPaddingTable RDZCenterTable">
                                        {{ $item->NamaCust }}
                                    </td>

                                    <td class="RDZPaddingTable RDZCenterTable">
                                        {{ $item->NamaSales }}
                                    </td>

                                    <td class="RDZPaddingTable RDZCenterTable">
                                        {{ date('m-d-Y', strtotime($item->Tgl_Pesan)) }}
                                    </td>

                                    {{-- ACC MANAGER --}}
                                    {{-- <td class="RDZPaddingTable RDZCenterTable">
                                        {{ $item->NamaAccManager }}
                                    </td> --}}


                                    <td class="RDZPaddingTable RDZCenterTable">
                                        @if (
                                            !empty($item->Dokumentasi) ||
                                            !empty($item->DokumentasiProduksi)
                                        )
                                            <button type="button"
                                                class="btn btn-sm btn-primary btn-download-sp-dokumentasi"
                                                data-id="{{ $item->IDSuratPesanan }}"
                                                data-download-url="{{ route('SuratPesananDirektur.download-gabungan') }}"
                                                title="Download SP dan Dokumentasi">
                                                <i class="fas fa-download"></i> Download
                                            </button>

                                        @else
                                            <button type="button"
                                                class="btn btn-sm btn-secondary"
                                                disabled>
                                                Download
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- PILIH SEMUA --}}
                    <div class="form-check form-check-inline">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="checkbox_all">

                        <label
                            class="form-check-label"
                            for="checkbox_all">
                            Pilih Semua
                        </label>
                    </div>


                    {{-- BUTTON --}}
                    <div style="margin-top: 5px;">

                        {{-- FORM ACC --}}
                        <form
                            id="form_submitSelected"
                            action="{{ route('SuratPesananDirektur.updateAll') }}"
                            method="POST">

                            @csrf

                            <div id="selectedSPContainer"></div>

                            <button
                                type="submit"
                                class="btn btn-sm btn-success"
                                id="button_submitSelected">

                                <span>&#x2713;</span>
                                Setujui Surat Pesanan yang Dipilih

                            </button>

                        </form>


                        {{-- FORM BATAL --}}
                        <form
                            id="form_batalSelected"
                            action="{{ route('SuratPesananDirektur.batal') }}"
                            method="POST"
                            style="display: inline;">

                            @csrf

                            <div id="selectedBatalContainer"></div>

                            <button
                                type="button"
                                class="btn btn-sm btn-danger"
                                id="btn_batal">
                                Batal
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{--Modal Cetak--}}
<div class="modal fade" id="modalPrintSP" tabindex="-1" role="dialog" aria-labelledby="modalPrintSPLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPrintSPLabel">
                    Surat Pesanan
                </h5>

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
                            <span id="counterRevDirekturLokal" class="counter-rev-direktur"></span>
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
                                <table>
                                    <tbody>

                                        {{-- JUDUL --}}
                                        <tr>
                                            <td style="text-align:center; white-space:nowrap;">
                                                WIRANIAGA LOKAL
                                            </td>

                                            <td>&nbsp;&nbsp;</td>

                                            <td style="text-align:center;">
                                                MANAGER
                                            </td>

                                            <td>&nbsp;&nbsp;</td>

                                            <td style="text-align:center;">
                                                DIREKTUR
                                            </td>

                                            <td>&nbsp;&nbsp;</td>

                                            <td style="text-align:center;">
                                                PPIC
                                            </td>

                                            <td>&nbsp;&nbsp;</td>

                                            <td class="kolom-lembar-ke">
                                                Lembar Ke:
                                            </td>
                                        </tr>

                                        {{-- SPASI --}}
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

                                        {{-- TANDA TANGAN --}}
                                        <tr>

                                            {{-- SALES --}}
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

                                                    <span id="nama_salesKolom"></span>

                                                </div>
                                            </th>

                                            {{-- SPACER --}}
                                            <th style="border:none!important"></th>

                                            {{-- MANAGER --}}
                                            <th style="
                                                border:none!important;
                                                text-align:center;
                                                vertical-align:bottom;
                                                padding-bottom:20px;
                                                white-space:nowrap;
                                            ">
                                                <div class="manager-ttd-wrapper">

                                                    <img
                                                        id="manager_ttdKolom"
                                                        src=""
                                                        alt="Tanda Tangan Manager"
                                                    >

                                                    <span id="manager_namaKolom"></span>

                                                </div>
                                            </th>

                                            {{-- SPACER --}}
                                            <th style="border:none!important"></th>

                                            {{-- DIREKTUR --}}
                                            <th style="
                                                border:none!important;
                                                text-align:center;
                                                vertical-align:bottom;
                                                padding-bottom:21px;
                                            ">
                                                ______________________
                                            </th>

                                            {{-- SPACER --}}
                                            <th style="border:none!important"></th>

                                            {{-- PPIC --}}
                                            <th style="
                                                border:none!important;
                                                text-align:center;
                                                vertical-align:bottom;
                                                padding-bottom:21px;
                                            ">
                                                _______________________
                                            </th>

                                            {{-- SPACER --}}
                                            <th style="border:none!important"></th>

                                            {{-- LEMBAR KE --}}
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

                                <div style="
                                    width:100%;
                                    text-align:right;
                                    padding-right:25px;
                                ">
                                    <span>FM-PL-03-01/01</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        id="btnTutupPrintSP">
                    Tutup
                </button>

                {{-- <button type="button"
                        class="btn btn-primary"
                        id="btnPrintSP">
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
    <div class="modal-dialog modal-xl"
        role="document"
        style="max-width:1100px;">

        <div class="modal-content">

            {{-- HEADER MODAL --}}
            <div class="modal-header">
                <h5 class="modal-title" id="modalPrintSPEksporLabel">
                    Surat Pesanan Ekspor
                </h5>

                <div class="d-flex align-items-center ml-auto mr-3"
                    style="gap:8px;">

                    <label for="selectCounterRevDirekturEkspor"
                        class="mb-0">
                        Versi SP:
                    </label>

                    <select
                        id="selectCounterRevDirekturEkspor"
                        class="form-control form-control-sm"
                        style="width:110px;"
                        disabled>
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
                                <span id="counterRevDirekturEkspor" class="counter-rev-direktur"></span>

                                {{-- ================================= --}}
                                {{-- HEADER PERUSAHAAN --}}
                                {{-- ================================= --}}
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

                                        {{-- PENERIMA ORDER / SALES --}}
                                        <div class="exp-cetak-sppdf-tanda-tangan">

                                            <span>Penerima Order</span>

                                            <div class="exp-export-ttd-wrapper">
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

                                            <div class="exp-export-ttd-wrapper">
                                                <img
                                                    id="exp_manager_ttdKolom"
                                                    src=""
                                                    alt="Tanda Tangan Manager"
                                                >
                                            </div>

                                            <span
                                                class="exp-signature"
                                                id="exp_manager_namaKolom">
                                            </span>

                                            <small
                                                id="exp_tgl_acc_managerKolom"
                                                style="display:block; margin-top:3px;">
                                            </small>

                                        </div>


                                        {{-- PIMPINAN --}}
                                        <div class="exp-cetak-sppdf-tanda-tangan1">

                                            <span>Pimpinan</span>

                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                            <br>

                                            <span class="exp-signature">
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="{{ asset('vendor/pdfjs/pdf.min.js') }}?v=3.11.174"></script>
<script src="{{ asset('js/Sales/AccDirekturSP.js') }}"></script>

@endsection
