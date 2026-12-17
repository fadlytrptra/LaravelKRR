<style>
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


    #modalPrintSP .modal-body,
    #modalPrintSPEkspor .modal-body {
        max-height: 80vh;
        overflow-y: auto !important;
        overflow-x: auto !important;
    }
</style>

{{--Modal Cetak SP lokal--}}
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
