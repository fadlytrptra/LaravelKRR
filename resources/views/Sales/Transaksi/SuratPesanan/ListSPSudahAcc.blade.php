@extends('layouts.appSales')

@section('content')
@section('title', 'List SP Sudah ACC')

<link href="{{ asset('css/style.css') }}" rel="stylesheet">


<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
    }

    .custom-modal-width {
        max-width: 95% !important;
        width: 95% !important;
    }

    .custom-modal-width .modal-content {
        width: 100%;
    }

    #modalPrintSP .modal-body {
        overflow-x: auto;
        overflow-y: auto;
        background: #f5f5f5;
    }

    #modalPrintSP #contoh_printDiv {
        width: 900px;
        margin: 0 0 0 25px;
        padding: 0;
        flex-shrink: 0;
        background: white;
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
    .cetak-sppdf-container05 table tr td:first-child,
    .cetak-sppdf-container07 table tr td,
    .cetak-sppdf-container07 table tr td:first-child,
    .cetak-sppdf-container09 table tr td,
    .cetak-sppdf-container09 table tr td:first-child,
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
        min-height: 0;
        margin: 0;
        padding: 0;
        background: white;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 14px;
        color: #000;
    }

    .cetak-sppdf-container01 {
        position: relative;
        width: 900px;
        min-height: 0;
        margin: 0;
        padding: 0;
        border: none;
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
        font-size: 14px;
    }

    .cetak-sppdf-container05 table {
        width: auto;
        margin: 0;
        border-collapse: collapse;
    }

    .cetak-sppdf-container05 td {
        padding: 2px 2px;
        border: none !important;
        font-size: 14px;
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
        font-size: 14px;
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
        padding: 0;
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
        font-size: 14px;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }

    #table_sp_print td {
        padding: 7px 8px;
        font-size: 14px;
        line-height: 1.3;
        vertical-align: middle;
    }

    #table_sp_print th:nth-child(1),
    #table_sp_print td:nth-child(1) {
        width: 6%;
        text-align: center;
    }

    #table_sp_print th:nth-child(2),
    #table_sp_print td:nth-child(2) {
        width: 62%;

        text-align: left;
    }

    #table_sp_print th:nth-child(3),
    #table_sp_print td:nth-child(3) {
        width: 15%;
        text-align: center;
        white-space: nowrap;
    }

    #table_sp_print th:nth-child(4),
    #table_sp_print td:nth-child(4) {
        width: 17%;
        text-align: center;
        white-space: nowrap;
    }

    #table_sp_print tbody td[colspan] {
        text-align: center !important;
        padding: 8px !important;
        font-size: 14px !important;
    }

    .cetak-sppdf-container09 {
        width: 100%;
        margin: 0;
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
        font-size: 14px;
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
        padding: 0;
        overflow: hidden;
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
        font-size: 14px;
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
        height: 100px;
    }

    .cetak-sppdf-container10 tr:nth-child(3) th {
        text-align: center;
        vertical-align: bottom;
        padding-bottom: 15px;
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
    }

    #nama_salesKolom {
        display: block;
        text-align: center;
        text-decoration: underline;
        white-space: nowrap;
        font-weight: bold;
        margin: 0;
        padding-bottom: 15px !important;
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
    }

    #manager_namaKolom {
        display: block;
        text-align: center;
        text-decoration: underline;
        white-space: nowrap;
        font-weight: bold;
        margin: 0;
    }

    .direktur-ttd-wrapper {
        width: 100%;
        height: 90px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        position: relative;
    }

    #direktur_ttdKolom {
        display: none;
        width: 200px !important;
        height: 95px !important;
        max-width: 200px !important;
        max-height: 95px !important;
        object-fit: contain;
        margin: 0;
    }

    #direktur_namaKolom {
        display: block;
        text-align: center;
        text-decoration: underline;
        white-space: nowrap;
        font-weight: bold;
        margin: 0;
    }

    .cetak-sppdf-container10 tr:nth-child(3) td:last-child {
        width: 145px;
        min-width: 145px;
        text-align: left;
        vertical-align: top;
        line-height: 1.6;
        white-space: normal;
    }

    .cetak-sppdf-container10 > div:last-child {
        width: 100% !important;
        margin-top: 5px;
        padding-right: 0 !important;
        text-align: right !important;
        font-size: 13px;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 0.3cm 1cm 0.3cm 1cm;
        }

        html,
        body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        body * {
            visibility: hidden !important;
        }

        body.print-sp-active #modalPrintSP,
        body.print-sp-active #modalPrintSP * {
            visibility: visible !important;
        }

        body.print-sp-active #modalPrintSP {
            display: block !important;
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: white !important;
            opacity: 1 !important;
            transform: none !important;
        }

        body.print-sp-active #modalPrintSP .modal-dialog {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
            transform: none !important;
        }

        body.print-sp-active #modalPrintSP .modal-content {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: white !important;
        }

        body.print-sp-active #modalPrintSP .modal-header,
        body.print-sp-active #modalPrintSP .modal-footer {
            display: none !important;
        }

        body.print-sp-active #modalPrintSP .modal-body {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            height: auto !important;
            max-height: none !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
            border: none !important;
            background: white !important;
        }

        body.print-sp-active #contoh_printDiv {
            display: block !important;
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            max-width: none !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        body.print-sp-active .acs-div-container {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            background: white !important;
        }

        body.print-sp-active .cetak-sppdf-container {
            position: relative !important;
            width: 87% !important;
            max-width: none !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            background: white !important;
            font-family: Arial, Helvetica, sans-serif !important;
            color: #000 !important;
            transform: scale(1.15) !important;
            transform-origin: top left !important;
        }

        body.print-sp-active .cetak-sppdf-container01 {
            position: relative !important;
            width: 100% !important;
            max-width: none !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            background: white !important;
        }

        body.print-sp-active .cetak-sppdf-container02 {
            position: relative !important;
            width: 100% !important;
            height: 150px !important;
            min-height: 150px !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body.print-sp-active .cetak-sppdf-container03 {
            width: 38% !important;
            height: 150px !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body.print-sp-active .cetak-sppdf-container06 {
            position: absolute !important;
            top: 0 !important;
            right: 0 !important;
            width: 62% !important;
            height: 150px !important;
            margin: 0 !important;
            padding: 3px 5px 0 5px !important;
        }


        body.print-sp-active .cetak-sppdf-container04 {
            padding: 0 !important;
        }

        body.print-sp-active .cetak-sppdf-container04 h2 {
            font-size: 19px !important;
            line-height: 1.05 !important;
            margin: 0 !important;
        }

        body.print-sp-active .cetak-sppdf-container04 h3 {
            font-size: 16px !important;
            line-height: 1.05 !important;
            margin: 0 !important;
        }

        body.print-sp-active .cetak-sppdf-container04 h1 {
            font-size: 15px !important;
            line-height: 1.05 !important;
            letter-spacing: 4px !important;
            margin: 0 !important;
        }

        body.print-sp-active .cetak-sppdf-container04 h3:last-child {
            font-size: 16px !important;
            line-height: 1.05 !important;
        }

        body.print-sp-active .cetak-sppdf-container04 hr {
            border-top: 2px solid #000 !important;
            margin: 2px 0 1px 0 !important;
        }


        body.print-sp-active .cetak-sppdf-container05 {
            position: absolute !important;
            left: 0 !important;
            top: 118px !important;
            width: 38% !important;
            padding: 0 4px !important;
        }

        body.print-sp-active .cetak-sppdf-container05,
        body.print-sp-active .cetak-sppdf-container05 td {
            font-size: 12px !important;
            line-height: 1.2 !important;
        }

        body.print-sp-active .cetak-sppdf-container05 td {
            padding: 1px 2px !important;
        }

        body.print-sp-active .cetak-sppdf-container07 {
            width: 100% !important;
        }

        body.print-sp-active .cetak-sppdf-container07 td {
            padding: 2px 3px !important;
            font-size: 12px !important;
            line-height: 1.2 !important;
        }

        body.print-sp-active .cetak-sppdf-container07 td:nth-child(1) {
            width: 110px !important;
        }

        body.print-sp-active .cetak-sppdf-container07 td:nth-child(2) {
            width: 10px !important;
        }

        body.print-sp-active .cetak-sppdf-container08 {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body.print-sp-active #table_sp_print {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
            page-break-inside: auto !important;
        }

        body.print-sp-active #table_sp_print th,
        body.print-sp-active #table_sp_print td {
            border: 1px solid black !important;
            padding: 5px 6px !important;
            line-height: 1.2 !important;
        }

        body.print-sp-active #table_sp_print th {
            font-size: 12px !important;
            text-align: center !important;
            white-space: nowrap !important;
            vertical-align: middle !important;
            font-weight: bold !important;
        }

        body.print-sp-active #table_sp_print td {
            font-size: 12px !important;
            vertical-align: middle !important;
        }

        body.print-sp-active #table_sp_print td:first-child {
            text-align: center !important;
        }

        body.print-sp-active #table_sp_print td:nth-child(3) {
            text-align: center !important;
        }

        body.print-sp-active #table_sp_print td:nth-child(4) {
            text-align: center !important;
        }

        body.print-sp-active #table_sp_print tr {
            page-break-inside: avoid !important;
        }

        body.print-sp-active #table_sp_print thead {
            display: table-header-group !important;
        }

        body.print-sp-active .cetak-sppdf-container09 {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            border: 1px solid black !important;
        }

        body.print-sp-active .cetak-sppdf-container09 table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        body.print-sp-active .cetak-sppdf-container09 td {
            padding: 4px 4px !important;
            font-size: 12px !important;
            line-height: 1.2 !important;
        }

        body.print-sp-active .cetak-sppdf-container10 {
            width: 100% !important;
            margin-top: 5px !important;
            padding: 0 !important;
            border: none !important;
            overflow: visible !important;
        }

        body.print-sp-active .cetak-sppdf-container10 > table {
            width: 100% !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
        }

        body.print-sp-active .cetak-sppdf-container10 td,
        body.print-sp-active .cetak-sppdf-container10 th {
            padding: 3px !important;
            font-size: 12px !important;
            border: none !important;
        }

        body.print-sp-active .cetak-sppdf-container10 tr:first-child td {
            text-align: center !important;
            white-space: nowrap !important;
            font-size: 12px !important;
        }

        body.print-sp-active .cetak-sppdf-container10 {
            width: 100% !important;
            margin-top: 5px !important;
            padding: 0 !important;
            border: none !important;
            overflow: visible !important;
        }

        body.print-sp-active .cetak-sppdf-container10 > table {
            width: 100% !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
        }

        body.print-sp-active .cetak-sppdf-container10 td,
        body.print-sp-active .cetak-sppdf-container10 th {
            padding: 3px !important;
            border: none !important;
            font-size: 12px !important;
        }

        body.print-sp-active .cetak-sppdf-container10 tr:first-child {
            height: auto !important;
        }

        body.print-sp-active .cetak-sppdf-container10 tr:first-child td {
            text-align: center !important;
            white-space: nowrap !important;
            font-size: 12px !important;
            padding: 2px 3px !important;
        }

        body.print-sp-active .cetak-sppdf-container10 tr:nth-child(2) {
            height: 70px !important;
        }

        body.print-sp-active .cetak-sppdf-container10 tr:nth-child(2) th {
            text-align: center !important;
            vertical-align: bottom !important;
            padding: 0 !important;
        }

        body.print-sp-active .sales-ttd-wrapper,
        body.print-sp-active .manager-ttd-wrapper,
        body.print-sp-active .direktur-ttd-wrapper {
            width: 100% !important;
            height: 65px !important;
            display: block !important;
            position: relative !important;
        }

        body.print-sp-active #sales_ttdKolom,
        body.print-sp-active #manager_ttdKolom,
        body.print-sp-active #direktur_ttdKolom {
            display: block !important;
            width: 150px !important;
            height: 65px !important;
            max-width: 150px !important;
            max-height: 65px !important;
            object-fit: contain !important;
            position: absolute !important;
            left: 50% !important;
            bottom: 28px !important;
            transform: translateX(-50%) !important;
            margin: 0 !important;
        }

        body.print-sp-active #nama_salesKolom,
        body.print-sp-active #manager_namaKolom,
        body.print-sp-active #direktur_namaKolom {
            display: block !important;
            position: absolute !important;
            left: 50% !important;
            bottom: -5px !important;
            transform: translateX(-50%) !important;
            width: 100% !important;
            font-size: 11px !important;
            text-align: center !important;
            text-decoration: underline !important;
            white-space: nowrap !important;
            font-weight: bold !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body.print-sp-active
        .cetak-sppdf-container10
        tr:nth-child(2)
        td:last-child {
            width: 145px !important;
            min-width: 145px !important;
            padding: 0 0 0 4px !important;
            font-size: 11px !important;
            line-height: 1.35 !important;
            text-align: left !important;
            vertical-align: top !important;
            white-space: normal !important;
        }

        body.print-sp-active .cetak-sppdf-container10 > div:last-child {
            width: 100% !important;
            margin-top: 3px !important;
            padding-right: 0 !important;
            text-align: right !important;
            font-size: 10px !important;
        }

        body.print-sp-active .modal-backdrop {
            display: none !important;
        }
        body.print-sp-active .cetak-sppdf-container {
            width: 87% !important;
            transform: scale(1.15) !important;
            transform-origin: top left !important;
        }

        body.print-sp-active .cetak-sppdf-container01 {
            width: 100% !important;
            overflow: visible !important;
        }
    }
    .direktur-signature-line {
        position: absolute;
        width: 140px;
        left: 50%;
        bottom: -5px;
        transform: translateX(-50%);
        border-bottom: 1px solid black;
    }

    .ttd-element-hidden {
        display: none !important;
    }

    body.print-sp-active #direktur_ttdKolom.ttd-element-hidden,
    body.print-sp-active #direktur_namaKolom.ttd-element-hidden {
        display: none !important;
    }

    body.print-sp-active #direktur_garisKolom {
        display: block;
    }

    .status-tidak-perlu-acc {
        display: inline-block;
        background-color: #f1f503;
        color: #000000;
        font-weight: bold;
        padding: 4px 8px;
        border-radius: 4px;
        white-space: nowrap;
    }

    .counter-rev-print-sp {
        position: absolute;
        top: 8px;
        right: 10px;
        font-size: 14px;
        font-weight: bold;
        color: #000;
        z-index: 20;
        display: none;
    }

    body.print-sp-active .cetak-sppdf-container10 > table,
    .pdf-sp-render .cetak-sppdf-container10 > table {
        width: 100% !important;
        max-width: 100% !important;
        table-layout: fixed !important;
        border-collapse: collapse !important;
        border-spacing: 0 !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > table tr > :nth-child(1),
    .pdf-sp-render .cetak-sppdf-container10 > table tr > :nth-child(1) {
        width: 17% !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > table tr > :nth-child(2),
    .pdf-sp-render .cetak-sppdf-container10 > table tr > :nth-child(2) {
        width: 3% !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > table tr > :nth-child(3),
    .pdf-sp-render .cetak-sppdf-container10 > table tr > :nth-child(3) {
        width: 17% !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > table tr > :nth-child(4),
    .pdf-sp-render .cetak-sppdf-container10 > table tr > :nth-child(4) {
        width: 3% !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > table tr > :nth-child(5),
    .pdf-sp-render .cetak-sppdf-container10 > table tr > :nth-child(5) {
        width: 17% !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > table tr > :nth-child(6),
    .pdf-sp-render .cetak-sppdf-container10 > table tr > :nth-child(6) {
        width: 3% !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > table tr > :nth-child(7),
    .pdf-sp-render .cetak-sppdf-container10 > table tr > :nth-child(7) {
        width: 17% !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > table tr > :nth-child(8),
    .pdf-sp-render .cetak-sppdf-container10 > table tr > :nth-child(8) {
        width: 7% !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > table tr > :nth-child(9),
    .pdf-sp-render .cetak-sppdf-container10 > table tr > :nth-child(9) {
        width: 16% !important;
    }

    body.print-sp-active .cetak-sppdf-container10 th,
    body.print-sp-active .cetak-sppdf-container10 td,
    .pdf-sp-render .cetak-sppdf-container10 th,
    .pdf-sp-render .cetak-sppdf-container10 td {
        box-sizing: border-box !important;
        padding: 0 !important;
        border: none !important;
        text-align: center !important;
    }

    body.print-sp-active .cetak-sppdf-container10 .sales-ttd-wrapper,
    body.print-sp-active .cetak-sppdf-container10 .manager-ttd-wrapper,
    body.print-sp-active .cetak-sppdf-container10 .direktur-ttd-wrapper,
    .pdf-sp-render .cetak-sppdf-container10 .sales-ttd-wrapper,
    .pdf-sp-render .cetak-sppdf-container10 .manager-ttd-wrapper,
    .pdf-sp-render .cetak-sppdf-container10 .direktur-ttd-wrapper {
        position: relative !important;
        width: 100% !important;
        height: 85px !important;
        margin: 0 !important;
        padding: 0 !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: flex-end !important;

        box-sizing: border-box !important;
    }

    body.print-sp-active .cetak-sppdf-container10 #sales_ttdKolom,
    body.print-sp-active .cetak-sppdf-container10 #manager_ttdKolom,
    body.print-sp-active .cetak-sppdf-container10 #direktur_ttdKolom,
    .pdf-sp-render .cetak-sppdf-container10 #sales_ttdKolom,
    .pdf-sp-render .cetak-sppdf-container10 #manager_ttdKolom,
    .pdf-sp-render .cetak-sppdf-container10 #direktur_ttdKolom {
        position: static !important;
        left: auto !important;
        right: auto !important;
        bottom: auto !important;
        top: auto !important;
        transform: none !important;
        display: block !important;
        width: 145px !important;
        height: 60px !important;
        max-width: 95% !important;
        max-height: 60px !important;
        object-fit: contain !important;
        object-position: center center !important;
        margin: 0 auto !important;
        padding: 0 !important;
        flex-shrink: 0 !important;
    }

    body.print-sp-active .cetak-sppdf-container10 #nama_salesKolom,
    body.print-sp-active .cetak-sppdf-container10 #manager_namaKolom,
    body.print-sp-active .cetak-sppdf-container10 #direktur_namaKolom,
    .pdf-sp-render .cetak-sppdf-container10 #nama_salesKolom,
    .pdf-sp-render .cetak-sppdf-container10 #manager_namaKolom,
    .pdf-sp-render .cetak-sppdf-container10 #direktur_namaKolom {
        position: static !important;
        left: auto !important;
        right: auto !important;
        bottom: auto !important;
        top: auto !important;
        transform: none !important;
        display: block !important;
        width: 100% !important;
        height: 20px !important;
        line-height: 17px !important;
        text-align: center !important;
        text-decoration: underline !important;
        font-size: 11px !important;
        font-weight: bold !important;
        white-space: nowrap !important;
        margin: 0 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
    }

    body.print-sp-active .cetak-sppdf-container10 #direktur_garisKolom,
    .pdf-sp-render .cetak-sppdf-container10 #direktur_garisKolom {
        position: absolute !important;
        left: 50% !important;
        bottom: 5px !important;
        top: auto !important;
        transform: translateX(-20%) !important;
        width: 140px !important;
        max-width: 90% !important;
        border-bottom: 1px solid #000 !important;
    }

    body.print-sp-active .cetak-sppdf-container10 tr:nth-child(2) th:nth-child(7),
    .pdf-sp-render .cetak-sppdf-container10 tr:nth-child(2) th:nth-child(7) {
        text-align: center !important;
        vertical-align: bottom !important;
    }

    body.print-sp-active .cetak-sppdf-container10 tr:nth-child(2) td:last-child,
    .pdf-sp-render .cetak-sppdf-container10 tr:nth-child(2) td:last-child {
        width: 16% !important;
        min-width: 0 !important;
        text-align: left !important;
        vertical-align: top !important;
        padding: 0 0 0 5px !important;
        font-size: 10px !important;
        line-height: 1.35 !important;
    }

    body.print-sp-active .cetak-sppdf-container10 > div:last-child {
        text-align: right !important;
        width: 100% !important;
        margin-top: 4px !important;
    }

    body.print-sp-active .ppic-signature-line,
    .pdf-sp-render .ppic-signature-line {
        position: relative !important;
        left: 0 !important;
        margin-left: auto !important;
        margin-right: auto !important;
        width: 140px !important;
        transform: translateY(-3px) !important;
        border-bottom: 1px solid #000 !important;
    }

    body.print-sp-active #direktur_ttdKolom.sp-lokal-hide-director-image,
    .pdf-sp-render #direktur_ttdKolom.sp-lokal-hide-director-image {
        display: none !important;
        visibility: hidden !important;
    }

    body.print-sp-active .cetak-sppdf-container10 #direktur_garisKolom {
        position: absolute !important;
        left: calc(50% - 10px) !important;
        bottom: 5px !important;
        top: auto !important;
        transform: translateX(-50%) !important;
        width: 100px !important;
        max-width: 90% !important;
        border-bottom: 1px solid #000 !important;
    }

    body.print-sp-active .ppic-signature-line {
        position: relative !important;
        left: 10px !important;
        margin-left: auto !important;
        margin-right: auto !important;
        width: 100px !important;
        transform: translateY(-3px) !important;
        border-bottom: 1px solid #000 !important;
    }

    /* ==========================================
    ADVANCED SEARCH CLEAR BUTTON
    ========================================== */

    .advanced-select-clear-wrapper {
        position: relative;
        width: 100%;
    }

    .advanced-select-clear-wrapper select {
        width: 100%;
        padding-right: 48px !important;
    }

    .advanced-select-clear {
        position: absolute;
        top: 50%;
        right: 25px;
        transform: translateY(-50%);

        display: none;

        border: none;
        background: transparent;

        color: #555;
        font-size: 17px;
        font-weight: bold;

        width: 20px;
        height: 24px;

        line-height: 20px;
        text-align: center;

        cursor: pointer;
        z-index: 5;
        padding: 0;
    }

    .advanced-select-clear:hover {
        color: #dc3545;
    }


</style>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12 RDZMobilePaddingLR0">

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
                    Surat Pesanan Sudah ACC
                </div>

                <div class="card-body RDZOverflow RDZMobilePaddingLR0">
                    <div class="row mt-2 align-items-end">
                        <div class="col-md-5">
                            <label for="tgl_awal">Tanggal Approve</label>

                            <div class="row">
                                <div class="col">
                                    <input
                                        type="date"
                                        class="form-control font-weight-bold"
                                        id="tgl_awal"
                                        name="tgl_awal">
                                </div>

                                <div class="col-auto">
                                    <label class="mt-2">s/d</label>
                                </div>

                                <div class="col">
                                    <input
                                        type="date"
                                        class="form-control font-weight-bold"
                                        id="tgl_akhir"
                                        name="tgl_akhir">
                                </div>
                            </div>
                        </div>

                        {{-- REDISPLAY --}}
                        <div class="col-md-2">
                            <button
                                type="button"
                                class="btn btn-info mt-4 w-100"
                                id="btn_redisplay">
                                Redisplay
                            </button>
                        </div>

                        {{-- ADVANCED SEARCH --}}
                        <div class="col-md-2">
                            <button
                                type="button"
                                class="btn btn-warning mt-4 w-100"
                                id="btnAdvancedSearch">
                                <i class="fas fa-search"></i>
                                <span id="advancedSearchButtonLabel">
                                    Advanced Search
                                </span>
                            </button>
                        </div>

                        {{-- EXPORT EXCEL --}}
                        <div class="col-md-3">
                            <button
                                type="button"
                                class="btn btn-success mt-4 w-70"
                                id="btnExportExcel"
                                data-url="{{ route('ListSPSudahAcc.exportExcel') }}">
                                <i class="fas fa-file-excel"></i>
                                Export to Excel
                            </button>
                        </div>

                    </div>

                    <br>

                    <div id="tableSPLoading" class="text-center p-3">
                        Memuat data...
                    </div>

                    <div id="tableSPWrapper" style="visibility: hidden;">
                        <table id="table_SP"
                                class="table table-bordered table-striped"
                                style="width:100%">
                            <thead class="thead-light">
                                <tr>
                                    <th class="center-column">No SP</th>
                                    <th class="center-column">Nama Customer</th>
                                    <th class="center-column">Kode Barang</th>
                                    <th class="center-column">Nama Barang</th>
                                    <th class="center-column">User Acc Manager</th>
                                    <th class="center-column">Tgl & Jam Approve Manager</th>
                                    <th class="center-column">User Acc Direktur</th>
                                    <th class="center-column">Tgl & Jam Approve Direktur</th>
                                    <th class="center-column">Action</th>
                                    <th class="center-column">JenisSP</th>
                                    <th>StatusSP</th>
                                    <th>TglPesanFilter</th>
                                    <th>DivisiBarangFilter</th>
                                    <th>NamaSubKategoriFilter</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php
                                    $mapNamaSubKategori = $divisiBarang->mapWithKeys(function ($item) {
                                        return [
                                            trim((string) $item->no_sub_kategori)
                                                => trim((string) $item->nama_sub_kategori)
                                        ];
                                    });
                                @endphp

                                @foreach ($data as $item)
                                @php
                                    $jenisSP = strtoupper(trim((string) ($item->JenisSP ?? '')));
                                    $isDataLama = is_null($item->StatusSP);

                                    $accDirekturKosong =
                                        trim((string) ($item->AccDirektur ?? '')) === '' &&
                                        trim((string) ($item->TglAccDirektur ?? '')) === '';

                                    $tidakPerluAccDirektur =
                                        $jenisSP === 'L' || $accDirekturKosong;


                                    // ==========================================
                                    // NAMA SUB KATEGORI UNTUK ADVANCED SEARCH
                                    // ==========================================

                                    $namaSubKategoriFilter = collect(
                                        explode(',', (string) ($item->FilterDivisiBarang ?? ''))
                                    )
                                    ->map(function ($kode) use ($mapNamaSubKategori) {

                                        return $mapNamaSubKategori->get(
                                            trim($kode),
                                            ''
                                        );

                                    })
                                    ->filter()
                                    ->unique()
                                    ->implode(', ');

                                @endphp
                                    <tr>
                                        {{-- NO SP --}}
                                        <td class="RDZPaddingTable RDZCenterTable">
                                            {{ $item->IDSuratPesanan }}
                                        </td>
                                        {{-- CUSTOMER --}}
                                        <td class="RDZPaddingTable">
                                            {{ $item->NamaCust ?? '-' }}
                                        </td>
                                        {{-- KODE BARANG --}}
                                        <td class="RDZPaddingTable">
                                            {!! $item->KodeBarang ?: '-' !!}
                                        </td>
                                        {{-- NAMA BARANG --}}
                                        <td class="RDZPaddingTable">
                                            {!! $item->NamaBarang ?: '-' !!}
                                        </td>
                                        {{-- USER ACC MANAGER --}}
                                        <td class="RDZPaddingTable RDZCenterTable">
                                            {{ $item->NamaAccManager ?? '-' }}
                                        </td>
                                        {{-- WAKTU ACC MANAGER --}}
                                        <td class="RDZPaddingTable RDZCenterTable">
                                            @if (!empty($item->TglAccManager))
                                                <strong>
                                                    {{ date(
                                                        'm/d/Y H:i:s',
                                                        strtotime($item->TglAccManager)
                                                    ) }}
                                                </strong>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        {{-- ACC DIREKTUR --}}
                                    <td class="RDZPaddingTable RDZCenterTable">
                                            @if ($tidakPerluAccDirektur)
                                                <span class="status-tidak-perlu-acc">
                                                    Tidak Perlu Acc
                                                </span>
                                            @elseif ($isDataLama)
                                                By Sistem
                                            @else
                                                {{ $item->NamaAccDirektur ?? '-' }}
                                            @endif
                                        </td>
                                        {{-- WAKTU ACC DIREKTUR --}}
                                        <td class="RDZPaddingTable RDZCenterTable center-column">
                                            @if ($tidakPerluAccDirektur)
                                                <span class="status-tidak-perlu-acc">
                                                    Tidak Perlu Acc
                                                </span>

                                            @elseif (!empty($item->TglAccDirektur))
                                                <strong>
                                                    {{ date(
                                                        'm/d/Y H:i:s',
                                                        strtotime($item->TglAccDirektur)
                                                    ) }}
                                                </strong>
                                            @else
                                                -
                                            @endif

                                        </td>

                                        {{-- ACTION --}}
                                        <td class="RDZPaddingTable RDZCenterTable">
                                            <div class="d-flex justify-content-center" style="gap: 5px;">
                                                {{-- DOWNLOAD DOKUMENTASI PRODUKSI --}}
                                                @if ($bolehDownloadDokumentasi)
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-primary btnDownloadSP"
                                                        data-id="{{ $item->IDSuratPesanan }}"
                                                        data-counter-rev="{{ $item->CounterRev }}"

                                                        data-url="{{ route('ListSPSudahAcc.dokumentasi.zip', [
                                                            'id' => $item->IDSuratPesanan
                                                        ]) }}">

                                                        <i class="fas fa-download"></i>
                                                        Download

                                                    </button>

                                                @endif

                                                {{-- PRINT SP --}}
                                                <a
                                                    href="#"
                                                    class="btn btn-sm btn-success DetailSP"
                                                    data-id="{{ $item->IDSuratPesanan }}"
                                                    data-counter-rev="{{ $item->CounterRev }}">
                                                    Print
                                                </a>

                                                {{-- EMAIL SP --}}
                                                <a
                                                    href="#"
                                                    class="btn btn-sm btnEmailSP"
                                                    style="background-color: #FF8C00; border-color: #FF8C00; color: white;"
                                                    data-id="{{ $item->IDSuratPesanan }}"
                                                    data-counter-rev="{{ $item->CounterRev }}"
                                                    data-email-url="{{ route('ListSPSudahAcc.emailEml', ['id' => $item->IDSuratPesanan]) }}">

                                                    <i class="fas fa-envelope"></i>
                                                    Email
                                                </a>

                                                {{-- TOMBOL BATAL --}}
                                                @if ($bolehBatal)
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-danger btnBatalSP"
                                                        data-id="{{ $item->IDSuratPesanan }}">
                                                        Batal
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                        {{-- JENIS SP UNTUK FILTER DATATABLE --}}
                                        <td>
                                            {{ strtoupper(trim((string) ($item->JenisSP ?? ''))) }}
                                        </td>
                                        {{-- STATUS SP UNTUK FILTER --}}
                                        <td>
                                            {{ is_null($item->StatusSP) ? '__NULL__' : $item->StatusSP }}
                                        </td>
                                        {{-- TANGGAL PESAN UNTUK FILTER --}}
                                        <td>
                                            {{ !empty($item->Tgl_Pesan) ? date('m/d/Y', strtotime($item->Tgl_Pesan)) : '' }}
                                        </td>
                                        <td>
                                            {{ $item->FilterDivisiBarang ?? '' }}
                                        </td>
                                        <td>
                                            {{ $namaSubKategoriFilter }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




{{-- =========================
    MODAL ADVANCED SEARCH
========================== --}}

<div class="modal fade" id="modalAdvancedSearch" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document" style="max-width:90%;">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Advanced Search
                </h5>

                <button type="button" class="close" id="closeAdvancedSearch">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                @for ($i = 1; $i <= 3; $i++)
                    <div class="border border-dark rounded p-3 mb-3 advanced-filter-group" data-index="{{ $i }}">
                        <div class="font-weight-bold mb-3">
                            Search Definition {{ $i }}
                        </div>

                        <div class="row align-items-end">

                            {{-- COLUMN --}}
                            <div class="col-md-4">
                                <label>Kolom</label>
                                <select class="form-control column-select">
                                    <option value="" selected>Select column name</option>
                                    <option value="NoSP">No SP</option>
                                    <option value="NamaCust">Nama Customer</option>
                                    <option value="KodeBarang">Kode Barang</option>
                                    <option value="NamaBarang">Nama Barang</option>
                                    <option value="NamaAccManager">User Acc Manager</option>
                                    <option value="TglAccManager">Tgl & Jam Approve Manager</option>
                                    <option value="NamaAccDirektur">User Acc Direktur</option>
                                    <option value="TglAccDirektur">Tgl & Jam Approve Direktur</option>
                                    <option value="JenisSP">Jenis SP</option>
                                    <option value="FilterDivisiBarang">Sub Kategori</option>
                                </select>
                            </div>

                            {{-- FILTER TYPE --}}
                            <div class="col-md-3">
                                <label>Filter Type</label>
                                <select class="form-control filter-type"disabled>
                                    <option value="">No Filter</option>
                                    <option value="=">Equal</option>
                                    <option value="!=">Not Equal</option>
                                    <option value="like">Contains</option>
                                    {{-- <option value="isbetween">Is Between</option>
                                    <option value="notbetween">Is Not Between</option> --}}
                                    <option value="in">In</option>
                                    <option value="notin">Not In</option>
                                    <option value="isnull">Is Null</option>
                                    <option value="isnotnull">Is Not Null</option>
                                </select>
                            </div>

                            {{-- SORT TYPE --}}
                            <div class="col-md-2">
                                <label>Sort Type</label>
                                <select class="form-control sort-order">
                                    <option value="">Select Sort Type</option>
                                    <option value="asc">Ascending</option>
                                    <option value="desc">Descending</option>
                                </select>
                            </div>


                            {{-- SEARCH VALUE --}}
                            <div class="col-md-3">
                                <label>Search Value</label>

                                {{-- TEXT --}}
                                <input
                                    type="text"
                                    class="form-control search-text-value"
                                    placeholder="Enter value..."
                                    style="display:none;">


                                {{-- DATE TIME --}}
                                <input
                                    type="date"
                                    class="form-control search-date-single"
                                    style="display:none;">


                                {{-- JENIS SP --}}
                                <select
                                    class="form-control search-jenis-sp"
                                    style="display:none;">

                                    <option value="">
                                        Pilih Jenis SP
                                    </option>

                                    <option value="L">Lokal</option>

                                    <option value="E">Ekspor</option>

                                </select>


                                {{-- SUB KATEGORI --}}
                                <select
                                    class="form-control search-subcategory"
                                    style="display:none;">

                                    <option value="">
                                        Pilih Sub Kategori
                                    </option>

                                    @foreach ($divisiBarang as $divisi)

                                        <option value="{{ trim((string) $divisi->no_sub_kategori) }}">
                                            {{ $divisi->nama_sub_kategori }}
                                        </option>

                                    @endforeach

                                </select>


                                {{-- BETWEEN TEXT --}}
                                <div class="search-between-text"
                                     style="display:none; gap:5px;">

                                    <input
                                        type="text"
                                        class="form-control search-text-from"
                                        placeholder="From">

                                    <input
                                        type="text"
                                        class="form-control search-text-to"
                                        placeholder="To">

                                </div>


                                {{-- BETWEEN DATE --}}
                                <div class="search-between-date"
                                    style="display:none; gap:5px;">

                                    <input
                                        type="date"
                                        class="form-control search-date-from">

                                    <input
                                        type="date"
                                        class="form-control search-date-to">

                                </div>

                            </div>
                        </div>
                    </div>
                @endfor
            </div>


            {{-- FOOTER --}}
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-success"
                    id="applySearch">
                    Apply Search
                </button>
                <button
                    type="button"
                    class="btn btn-secondary"
                    id="cancelAdvancedSearch">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>


{{-- =========================================================
    MODAL PRINT SP
========================================================= --}}
<div class="modal fade" id="modalPrintSP" tabindex="-1" role="dialog" aria-labelledby="modalPrintSPLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%;">
        <div class="modal-content">
            {{-- HEADER --}}
            <div class="modal-header">
                <h5 class="modal-title" id="modalPrintSPLabel">
                    Surat Pesanan
                </h5>

                <button type="button" class="close" id="btnClosePrintSP" aria-label="Close">
                    <span aria-hidden="true">
                        &times;
                    </span>
                </button>
            </div>

            {{-- BODY --}}
            <div class="modal-body" style="background:#f5f5f5;">
                <div id="contoh_printDiv">
                    <div class="cetak-sppdf-container">
                        <div class="cetak-sppdf-container01">
                            <span id="counterRevPrintSP" class="counter-rev-print-sp"></span>
                            <div class="cetak-sppdf-container02">
                                <div class="cetak-sppdf-container03">
                                    <div class="cetak-sppdf-container04">
                                        <h2 style="margin-bottom:0; font-size:28px;">
                                            PT. KERTA RAJASA RAYA
                                        </h2>

                                        <h3 style="margin-bottom:0;">
                                            WARU - SIDOARJO
                                        </h3>

                                        <hr style="border:1px solid black;margin-left:3px;margin:0;">

                                        <h1 style="
                                            font-size:24px;
                                            margin-bottom:0;
                                        ">
                                            S U R A T&nbsp;&nbsp;P E S A N A N
                                        </h1>

                                        <h3>
                                            <span id="nomor_spSpan">
                                                No.
                                            </span>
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
                                                    <td style="white-space:nowrap; vertical-align:top;">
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

                            {{-- DETAIL BARANG --}}
                            <div class="cetak-sppdf-container08">
                                <table style="width:100%;" id="table_sp_print">
                                    <thead>
                                        <tr>
                                            <th>NO.</th>
                                            <th>TYPE BARANG</th>
                                            <th>KD. BARANG</th>
                                            <th>QUANTITY</th>
                                        </tr>
                                    </thead>

                                    <tbody id="table_sp_print_body">
                                    </tbody>
                                </table>
                            </div>

                            {{-- PEMBAYARAN --}}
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
                                        <td id="syarat_bayarKolom"></td>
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
                                            style="
                                                vertical-align:top;
                                                white-space:normal;
                                                overflow-wrap:break-word;
                                                word-wrap:break-word;
                                                word-break:break-word;
                                            ">
                                        </td>
                                    </tr>
                                </table>
                            </div>


                            {{-- =================================================
                                TANDA TANGAN
                            ================================================= --}}

                            <div class="cetak-sppdf-container10">

                                <table class="signature-table">

                                    <colgroup>
                                        <col style="width:21%">
                                        <col style="width:21%">
                                        <col style="width:21%">
                                        <col style="width:21%">
                                        <col style="width:16%">
                                    </colgroup>

                                    <tbody>

                                        {{-- JUDUL TANDA TANGAN --}}
                                        <tr class="signature-heading-row">
                                            <td>WIRANIAGA LOKAL</td>
                                            <td>MANAGER</td>
                                            <td>DIREKTUR</td>
                                            <td>PPIC</td>
                                            <td></td>
                                        </tr>


                                        {{-- AREA TANDA TANGAN --}}
                                        <tr class="signature-row">

                                            {{-- SALES --}}
                                            <th class="signature-cell">

                                                <div class="sales-ttd-wrapper">

                                                    <img
                                                        id="sales_ttdKolom"
                                                        class="signature-image"
                                                        src=""
                                                        alt="Tanda Tangan Sales"
                                                    >

                                                    <span
                                                        id="nama_salesKolom"
                                                        class="signature-name">
                                                    </span>

                                                </div>

                                            </th>


                                            {{-- MANAGER --}}
                                            <th class="signature-cell">

                                                <div class="manager-ttd-wrapper">

                                                    <img
                                                        id="manager_ttdKolom"
                                                        class="signature-image"
                                                        src=""
                                                        alt="Tanda Tangan Manager"
                                                    >

                                                    <span
                                                        id="manager_namaKolom"
                                                        class="signature-name">
                                                        _______________________
                                                    </span>

                                                </div>

                                            </th>


                                            {{-- DIREKTUR --}}
                                            <th class="signature-cell">

                                                <div class="direktur-ttd-wrapper">

                                                    <img
                                                        id="direktur_ttdKolom"
                                                        class="signature-image ttd-element-hidden"
                                                        src=""
                                                        alt="Tanda Tangan Direktur"
                                                    >

                                                    <span
                                                        id="direktur_namaKolom"
                                                        class="signature-name ttd-element-hidden">
                                                    </span>

                                                    <div
                                                        id="direktur_garisKolom"
                                                        class="direktur-signature-line">
                                                    </div>

                                                </div>

                                            </th>


                                            {{-- PPIC --}}
                                            <th class="signature-cell">

                                                <div class="sales-ttd-wrapper">

                                                    <div class="ppic-signature-line"></div>

                                                </div>

                                            </th>


                                            {{-- LEMBAR KE --}}
                                            <td class="copy-list-cell">

                                                <div style="white-space:nowrap;margin-bottom:3px;">
                                                    Lembar Ke:
                                                </div>

                                                <div>
                                                    1. Putih - Produksi<br>
                                                    2. Merah - QC<br>
                                                    3. Kuning - Adm. Piutang<br>
                                                    4. Hijau - Arsip Pemasaran
                                                </div>

                                            </td>

                                        </tr>

                                    </tbody>

                                </table>


                                <div class="signature-footer">
                                    FM-PL-03-01/01
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>


            {{-- FOOTER --}}
            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        id="btnTutupPrintSP">
                    Tutup
                </button>
                <button type="button"
                        class="btn btn-success"
                        id="btnPrintModalSP">
                    Print
                </button>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/Sales/ListSPSudahAcc.js') }}"></script>

@endsection
