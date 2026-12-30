<?php

namespace App\Http\Controllers\Sales\Transaksi\SuratPesanan;

use App\Models\Sales\SuratPesanan;
use Illuminate\Http\Request;
use ZipArchive;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\HakAksesController;
use Session;


class SuratPesananController extends Controller
{
    public function index(Request $request)
    {
        $jenis_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP @Kode = ?', [1]);
        $list_customer = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_ALL_CUSTOMER @Kode = ?', [1]);
        $list_sales = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SALES');
        $jenis_bayar = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBAYAR');
        $jenis_brg = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBRG');
        $kategori_utama = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_KATEGORI_UTAMA');
        $list_satuan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SATUAN');
        $list_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_BLM_ACC');
        $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
        return view('Sales.Transaksi.SuratPesanan.Index', compact('access', 'jenis_sp', 'list_customer', 'list_sales', 'jenis_bayar', 'jenis_brg', 'kategori_utama', 'list_satuan', 'list_sp'));
    }
    //get data SP dengan parameter sudah ACC manager, AKTIF dan Belum LUNAS.
    function splokal(Request $request)
    {
        $columns = array(
            0 => 'T_HeaderPesanan.IDSuratPesanan',
            1 => 'T_Customer.NamaCust',
            2 => 'T_HeaderPesanan.Tgl_Pesan',
            3 => 'T_Status_SP.Status'
        );

        $limit = $request->input('length');
        $start = $request->input('start');
        $orderColumn = $request->input('order.0.column', 0);
        $order = $columns[$orderColumn] ?? 'T_HeaderPesanan.IDSuratPesanan';
        $dir = $request->input('order.0.dir', 'asc');
        $status = $request->input('status');
        $search = $request->input('search.value');
        $jenisStore = $request->input('jenisStore');
        $baseQuery = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->leftJoin('T_Customer', 'T_HeaderPesanan.IDCust', '=', 'T_Customer.IDCust')
            ->leftJoin('T_Status_SP', 'T_HeaderPesanan.StatusSP', '=', 'T_Status_SP.KdStatus')
            ->where('T_HeaderPesanan.IDJnsSuratPesanan', '=', 1)
            ->where('T_HeaderPesanan.Aktive', '=', 'Y');

        if ((string) $status === '4') {

            // Ambil revisi tertinggi yang sudah ACC Direktur
            // atau belum memiliki status (NULL).
            $baseQuery->whereRaw("
                ISNULL(T_HeaderPesanan.CounterRev, 0) = (
                    SELECT MAX(ISNULL(H2.CounterRev, 0))
                    FROM T_HeaderPesanan AS H2
                    WHERE H2.IDSuratPesanan = T_HeaderPesanan.IDSuratPesanan
                    AND (
                        H2.StatusSP = 4
                        OR H2.StatusSP IS NULL
                    )
                )
            ");

            $baseQuery->where(function ($query) {
                $query->where('T_HeaderPesanan.StatusSP', 4)
                    ->orWhereNull('T_HeaderPesanan.StatusSP');
            });

        } else {

            // Untuk status lainnya, gunakan revisi terbaru
            $baseQuery->whereRaw("
                ISNULL(T_HeaderPesanan.CounterRev, 0) = (
                    SELECT MAX(ISNULL(H2.CounterRev, 0))
                    FROM T_HeaderPesanan AS H2
                    WHERE H2.IDSuratPesanan = T_HeaderPesanan.IDSuratPesanan
                )
            ");

            if (in_array((string) $status, ['1', '2', '3', '5'], true)) {
                $baseQuery->where(
                    'T_HeaderPesanan.StatusSP',
                    '=',
                    (int) $status
                );
            }
        }

        // =====================================================
        // FILTER TANGGAL AWAL
        // =====================================================
        if ($request->filled('tgl_awal')) {
            $baseQuery->whereDate(
                'T_HeaderPesanan.Tgl_Pesan',
                '>=',
                $request->input('tgl_awal')
            );
        }

        // =====================================================
        // FILTER TANGGAL AKHIR
        // =====================================================
        if ($request->filled('tgl_akhir')) {
            $baseQuery->whereDate(
                'T_HeaderPesanan.Tgl_Pesan',
                '<=',
                $request->input('tgl_akhir')
            );
        }

        // =====================================================
        // EXPORT EXCEL
        // =====================================================
        if ($jenisStore === 'exportToExcel') {
            if (!empty($search)) {
                $baseQuery->where(function ($query) use ($search) {
                    $query->where('T_HeaderPesanan.IDSuratPesanan', 'LIKE', "%{$search}%")
                    ->orWhere('T_HeaderPesanan.Tgl_Pesan', 'LIKE', "%{$search}%")
                    ->orWhere('T_Customer.NamaCust', 'LIKE', "%{$search}%")
                    ->orWhere('T_Status_SP.Status', 'LIKE', "%{$search}%");
                });
            }

            $data = $baseQuery
                ->select(
                    'T_HeaderPesanan.IDSuratPesanan',
                    'T_HeaderPesanan.Tgl_Pesan',
                    'T_Customer.NamaCust',
                    'T_Status_SP.Status'
                )
                ->orderBy(
                    'T_HeaderPesanan.IDSuratPesanan',
                    'asc'
                )
                ->get();

            return response()->json([
                'data' => $data->values()
            ]);
        }

        $totalData = (clone $baseQuery)->count(
            'T_HeaderPesanan.IDSuratPesanan'
        );

        if (!empty($search)) {
            $searchQuery = clone $baseQuery;
            $searchQuery->where(function ($query) use ($search) {
                $query->where('T_HeaderPesanan.IDSuratPesanan', 'LIKE', "%{$search}%")
                ->orWhere('T_HeaderPesanan.Tgl_Pesan','LIKE',"%{$search}%")
                ->orWhere('T_Customer.NamaCust','LIKE',"%{$search}%")
                ->orWhere('T_Status_SP.Status','LIKE',"%{$search}%");
            });

            $totalFiltered = (clone $searchQuery)->count(
                'T_HeaderPesanan.IDSuratPesanan'
            );

            $sp = $searchQuery
                ->select(
                    'T_HeaderPesanan.IDSuratPesanan',
                    'T_HeaderPesanan.Tgl_Pesan',
                    'T_HeaderPesanan.StatusSP',
                    'T_HeaderPesanan.CounterRev',
                    'T_Customer.NamaCust',
                    'T_Status_SP.Status'
                )
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

        } else {
            $totalFiltered = $totalData;
            $sp = (clone $baseQuery)
                ->select(
                    'T_HeaderPesanan.IDSuratPesanan',
                    'T_HeaderPesanan.Tgl_Pesan',
                    'T_HeaderPesanan.StatusSP',
                    'T_HeaderPesanan.CounterRev',
                    'T_Customer.NamaCust',
                    'T_Status_SP.Status'
                )
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        }


        $data = array();

        foreach ($sp as $datasp) {
            $nestedData = array();
            $nestedData['IDSuratPesanan'] = $datasp->IDSuratPesanan;
            $nestedData['NamaCust'] = $datasp->NamaCust;
            $nestedData['Tgl_Pesan'] = substr((string) $datasp->Tgl_Pesan, 0, 10);

            $nestedData['Status'] = $datasp->Status ?? 'BELUM ADA STATUS';
            $statusSP = (int) $datasp->StatusSP;
            $counterRevValue = (int) ($datasp->CounterRev ?? 0);

            if (strstr($datasp->IDSuratPesanan, '/')) {
                $no_spValue = str_replace(
                    '/',
                    '.',
                    $datasp->IDSuratPesanan
                );

            } else {
                $no_spValue = $datasp->IDSuratPesanan;
            }


            $csrfToken = Session::get('_token');

            if (is_null($datasp->StatusSP) || in_array($statusSP, [1, 2, 3, 4, 5], true)) {
                $copyButton = "
                    <button
                        type=\"button\"
                        class=\"btn btn-sm btn-success\"
                        id=\"btn_copy\"
                        style=\"width: 110px\"
                        data-nosp=\"" . $no_spValue . "\">

                        &#128196; Copy SP

                    </button>
                ";

            } else {
                $copyButton = "
                    <button
                        type=\"button\"
                        class=\"btn btn-sm btn-secondary\"
                        id=\"btn_copy\"
                        style=\"width: 110px\"
                        disabled>

                        &#128196; Copy SP

                    </button>
                ";
            }

            if (
                $statusSP === 1 ||
                $statusSP === 2 ||
                $statusSP === 4 ||
                is_null($datasp->StatusSP)
            ) {
                $penyesuaianButton = "
                    <button
                        type=\"button\"
                        class=\"btn btn-sm btn-info\"
                        id=\"btn_penyesuaian\"
                        style=\"width: 110px\"
                        data-nosp=\"" . $no_spValue . "\"
                        data-counter-rev=\"" . $counterRevValue . "\">

                        &#x270E; Penyesuaian
                    </button>
                ";
            } else {
                $penyesuaianButton = "
                    <button
                        type=\"button\"
                        class=\"btn btn-sm btn-secondary\"
                        id=\"btn_penyesuaian\"
                        style=\"width: 110px\"
                        disabled>

                        &#x270E; Penyesuaian

                    </button>
                ";
            }

            if ($statusSP === 1) {
                $batalButton = "
                    <form
                        onsubmit=\"return confirm('Apakah Anda Yakin ?');\"
                        action=\"/batalsplokal/" . $no_spValue . "\"
                        method=\"POST\">

                        <button
                            type=\"submit\"
                            style=\"width: 110px\"
                            class=\"btn btn-sm btn-danger\">

                            <span>&#x1F5D1;</span> Batal SP

                        </button>

                        <input
                            type=\"hidden\"
                            name=\"_token\"
                            value=\"" . $csrfToken . "\">

                    </form>
                ";

            } else {

                $batalButton = "
                    <button
                        type=\"button\"
                        style=\"width: 110px\"
                        class=\"btn btn-sm btn-secondary\"
                        disabled>

                        <span>&#x1F5D1;</span> Batal SP

                    </button>
                ";
            }

            $nestedData['Actions'] =
                $copyButton .
                "<br>" .
                $penyesuaianButton .
                "<br>" .
                $batalButton;


            $data[] = $nestedData;
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data
        );

        return response()->json($json_data);
    }

    //Show the form for creating a new resource.
    public function create()
    {
        $jenis_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP @Kode = ?', [1]);
        $list_customer = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_ALL_CUSTOMER @Kode = ?', [1]);
        $list_sales = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SALES');
        $jenis_bayar = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBAYAR');
        $jenis_brg = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBRG');
        $kategori_utama = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_KATEGORI_UTAMA');
        $list_satuan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SATUAN');
        $list_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_BLM_ACC');
        $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
        // dd($list_customer);
        return view('Sales.Transaksi.SuratPesanan.Create', compact('access', 'jenis_sp', 'list_customer', 'list_sales', 'jenis_bayar', 'jenis_brg', 'kategori_utama', 'list_satuan', 'list_sp'));
    }
    public function getKategori($kategoriUtama)
    {
        $secondOptions = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_KATEGORI @NoKatUtama = ?', [$kategoriUtama]);
        // Return the options as JSON data
        return response()->json($secondOptions);
    }

    public function getSubKategori($kategori)
    {
        $thirdOptions = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_SUB_KATEGORI @NoKategori = ?', [$kategori]);
        // dd($thirdOptions);
        // Return the options as JSON data
        return response()->json($thirdOptions);
    }

    public function getNamaBarang($subKategori)
    {
        // dd($subKategori);
        $fourthOptions = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_BARANG @NoSubKategori = ?, @Eksport = ?', [$subKategori, 'N']);
        // dd($fourthOptions);
        return response()->json($fourthOptions);
    }

    public function getNamaBarangExport($subKategori)
    {
        // dd($subKategori);
        $fourthOptions = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_BARANG @NoSubKategori = ?, @Eksport = ?', [$subKategori, 'Y']);
        // dd($fourthOptions);
        return response()->json($fourthOptions);
    }

    public function getSatuanBarang($kode_barang)
    {
        // dd($kode_barang);
        $data = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_SATUAN_BARANG @KodeBarang = ?', [$kode_barang]);
        // dd($data);
        return response()->json($data);
    }

    public function getSatuanBarang1($kode_barang)
    {
        // dd($kode_barang);
        $data = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_SATUAN_BARANG1 @KodeBarang = ?', [$kode_barang]);
        // dd($data);
        return response()->json($data);
    }

    public function getBeratStandard($kode_barang)
    {
        // dd($kode_barang);
        $data = DB::connection('ConnPurchase')->select('exec SP_1273_SLS_CEK_BERAT_STANDART @kd = ?, @KodeBarang = ?', [1, $kode_barang]);
        // dd($data);
        return response()->json($data);
    }

    public function getListSatuan()
    {
        $list_satuan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SATUAN');
        return response($list_satuan);
    }

    public function getDisplayBarang($kode_barang)
    {
        $data = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_DETAIL_BARANG @KodeBarang = ?', [$kode_barang]);
        return response()->json($data);
    }

    public function getSaldoInventory($kode_barang)
    {
        $data = db::connection('ConnInventory')->select('exec SP_1003_INV_LIST_TYPE @KodeBarang = ?, @Kode = ?', [$kode_barang, 10]);
        return response()->json($data);
    }

    //Store a newly created resource in storage.
    public function store(Request $request)
    {
        $request->validate([
            'statusSP' => 'required|integer|in:1,2',
            'dokumentasi' => 'nullable|array',
            'dokumentasi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
            'dokumentasiProduksi' => 'nullable|array',
            'dokumentasiProduksi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
        ]);

        $statusSP = (int) $request->input('statusSP');

        // dd($request->all());
        $UraianPesanan = null;
        $Lunas = null;
        $user = Auth::user()->NomorUser;
        $tgl_pesan = $request->tgl_pesan;
        $jenis_sp = $request->jenis_sp;
        $IdCust = $request->list_customer;
        $no_po = $request->no_po ?? "";
        $tgl_po = $request->tgl_po;
        $no_pi = $request->no_pi ?? "";
        $list_sales = $request->list_sales;
        $mata_uang = $request->mata_uang;
        $jenis_bayar = $request->jenis_bayar;
        $syarat_bayar = $request->syarat_bayar ?? 0;
        $faktur_pjk = $request->faktur_pjk ?? null;
        $keterangan = $request->keterangan ?? null;
        $keteranganSKBDN = $request->keteranganSKBDN ?? null;
        $syaratPenyerahanSKBDN = $request->syaratPenyerahanSKBDN ?? null;
        $barang0 = $request->barang0; //nama barang
        $KodeBarang = $request->barang1; //kode barang
        $IdJnsBarang = $request->barang33; //jenis barang
        $Qty = $request->barang3; //qty pesan
        $Satuan = $request->barang5; //satuan
        $HargaSatuan = $request->barang2; //harga satuan
        $TglRencanaKirim = $request->barang6; //rencana kirim
        $IdSuratPesanan = $request->barang30; //idsuratpesanan
        $ppn = $request->barang8; //ppn
        $bkarung = $request->barang9; //berat karung
        $ikarung = $request->barang10; //index karung
        $hkarung = $request->barang11; //berat index karung
        $binner = $request->barang12; //berat inner
        $iinner = $request->barang13; //index inner
        $hinner = $request->barang14; //berat index inner
        $blami = $request->barang15; //berat lami
        $ilami = $request->barang16; //index lami
        $hlami = $request->barang17; //berat index lami
        $bopp = $request->barang18; //berat opp
        $iopp = $request->barang19; //index opp
        $hopp = $request->barang20; //berat index opp
        $bkertas = $request->barang21; //berat kertas
        $ikertas = $request->barang22; //index kertas
        $hkertas = $request->barang23; //berat index kertas
        $hlain = $request->barang24; //biaya lain2
        $BeratStandart = $request->barang25; //berat standard total
        $htotal = $request->barang26; //total cost
        $bkarung2 = $request->barang27; //berat karung MTR
        $binner2 = $request->barang28; //berat inner MTR
        $blami2 = $request->barang29; //berat lami MTR
        $bopp2 = $request->barang30; //berat opp MTR
        $bkertas2 = $request->barang31; //berat kertas MTR
        $bs2 = $request->barang32; //berat standard total MTR
        $kode = 1;

        $totalDokumentasiBaru = 0;
        if ($request->hasFile('dokumentasi')) {
            foreach ($request->file('dokumentasi') as $file) {
                $totalDokumentasiBaru += $file->getSize();
            }
        }

        $maxDokumentasi = 10 * 1024 * 1024;

        if ($totalDokumentasiBaru > $maxDokumentasi) {

            return response()->json([
                'error' =>
                    'Total seluruh dokumentasi maksimal 10 MB. ' .
                    'Ukuran yang dipilih: ' .
                    number_format($totalDokumentasiBaru / 1024 / 1024, 2) .' MB.'
            ], 422);
        }

        // ==========================================
        // VALIDASI DOKUMENTASI PRODUKSI
        // ==========================================

        $totalDokumentasiProduksiBaru = 0;

        if ($request->hasFile('dokumentasiProduksi')) {

            foreach ($request->file('dokumentasiProduksi') as $file) {
                $totalDokumentasiProduksiBaru += $file->getSize();
            }
        }

        if ($totalDokumentasiProduksiBaru > $maxDokumentasi) {

            return response()->json([
                'error' =>
                    'Total seluruh Dokumentasi Produksi maksimal 10 MB. ' .
                    'Ukuran yang dipilih: ' .
                    number_format(
                        $totalDokumentasiProduksiBaru / 1024 / 1024,
                        2
                    ) .
                    ' MB.'
            ], 422);
        }

        // ==========================================
        // MEMBUAT HEADER SURAT PESANAN
        // ==========================================

        $resultSP = DB::connection('ConnSales')->select(
            'EXEC dbo.SP_5409_SLS_MAINT_HEADERPESANAN
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?',
            [
                1,                          // @Kode
                null,                       // @IdSuratPesanan
                $tgl_pesan,                 // @Tgl_Pesan
                $IdCust,                    // @IdCust
                $no_po,                     // @No_PO
                $tgl_po,                    // @Tgl_PO
                $no_pi,                     // @No_PI
                $jenis_bayar,               // @IdPembayaran
                null,                       // @IdBill
                $list_sales,                // @IdSales
                $mata_uang,                 // @IdMataUang
                null,                       // @Tglinput
                null,                       // @AccManager
                null,                       // @TglAccManager
                $syarat_bayar,              // @SyaratBayar
                $jenis_sp,                  // @IdJnsSuratPesanan
                $user,                      // @User_id
                $keterangan,                // @Ket
                $keteranganSKBDN,           // @KetSKBDN
                $syaratPenyerahanSKBDN,     // @SyaratPenyerahanSKBDN
                $faktur_pjk,                // @JnsFakturPjk
                null                        // @JenisHargaBarang
            ]
        );

        if (empty($resultSP) || empty($resultSP[0]->NoSP)) {
            throw new \Exception('Nomor SP tidak berhasil diperoleh.');
        }

        $idSuratPesanan = trim($resultSP[0]->NoSP);
        $idSuratPesanan = trim((string) $idSuratPesanan);

        DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $idSuratPesanan)
            ->whereNull('CounterRev')
            ->update([
                'CounterRev' => 0
            ]);


        if ($request->hasFile('dokumentasi')) {
            $base64Files = [];

            foreach ($request->file('dokumentasi') as $file) {
                $mime = $file->getMimeType();
                $base64Files[] =
                    'data:' . $mime .
                    ';base64,' .
                    base64_encode(
                        file_get_contents($file->getRealPath())
                    );
            }

            // Simpan dengan separator koma
            $dokumentasi = implode(',', $base64Files);

            DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $idSuratPesanan)
                ->update([
                    'Dokumentasi' => $dokumentasi
                ]);
        }

        // ==========================================
        // SIMPAN DOKUMENTASI PRODUKSI
        // ==========================================
        if ($request->hasFile('dokumentasiProduksi')) {
            $base64FilesProduksi = [];
            foreach ($request->file('dokumentasiProduksi') as $file) {
                $base64FilesProduksi[] =
                    'data:' . $file->getMimeType() .
                    ';base64,' .
                    base64_encode(file_get_contents($file->getRealPath()));
            }

            $dokumentasiProduksi = implode(',', $base64FilesProduksi);

            DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $idSuratPesanan)
                ->update([
                    'DokumentasiProduksi' => $dokumentasiProduksi
                ]);
        }


        // kemudian beralih ke maintenance detail pesanan nich...
        for ($i = 0; $i < count($bkarung); $i++) {
            DB::connection('ConnSales')->statement(
                'exec SP_1486_SLS_MAINT_DETAILPESANAN1 @Kode = ?,
            @IDSuratPesanan = ?,
            @KodeBarang = ?,
            @IdJnsBarang = ?,
            @Qty = ?,
            @Satuan = ?,
            @HargaSatuan = ?,
            @Discount = ?,
            @UraianPesanan = ?,
            @TglRencanaKirim = ?,
            @Lunas = ?,
            @PPN = ?,
            @indek = ?,
            @ikarung = ?,
            @hkarung = ?,
            @iinner = ?,
            @hinner = ?,
            @ilami = ?,
            @hlami = ?,
            @iopp = ?,
            @hopp = ?,
            @ikertas = ?,
            @hkertas = ?,
            @hlain = ?,
            @htotal = ?',
                [
                    $kode,
                    $idSuratPesanan,
                    $KodeBarang[$i],
                    $IdJnsBarang[$i],
                    $Qty[$i],
                    $Satuan[$i],
                    $HargaSatuan[$i],
                    0.0,
                    $UraianPesanan ?? null,
                    $TglRencanaKirim[$i],
                    $Lunas ?? null,
                    $ppn[$i],
                    0.00,
                    $ikarung[$i],
                    $hkarung[$i],
                    $iinner[$i],
                    $hinner[$i],
                    $ilami[$i],
                    $hlami[$i],
                    $iopp[$i],
                    $hopp[$i],
                    $ikertas[$i],
                    $hkertas[$i],
                    $hlain[$i],
                    $htotal[$i]
                ],
            );
            //Simpan BS Berat Standard
            // dd($KodeBarang[$i], $bkarung[$i], $binner[$i], $blami[$i], $bkertas[$i], $BeratStandart[$i], $user);

            DB::connection('ConnPurchase')->statement(
                'exec SP_5409_SLS_UPDATE_BS
                @KodeBarang = \'' . $KodeBarang[$i] . '\',
                @bkarung = ' . $bkarung[$i] . ',
                @binner = ' . $binner[$i] . ',
                @blami = ' . $blami[$i] . ',
                @bopp = ' . $bopp[$i] . ',
                @bkertas = ' . $bkertas[$i] . ',
                @BeratStandart = ' . $BeratStandart[$i] . ',
                @bkarung2 = ' . $bkarung2[$i] . ',
                @binner2 = ' . $binner2[$i] . ',
                @blami2 = ' . $blami2[$i] . ',
                @bopp2 = ' . $bopp2[$i] . ',
                @bkertas2 = ' . $bkertas[$i] . ',
                @bs2 = ' . $BeratStandart[$i] . ',
                @UserId = \'' . trim($user) . '\''
            );

            DB::connection('ConnSales')
                ->table('T_DetailPesanan')
                ->where('IDSuratPesanan', $idSuratPesanan)
                ->whereNull('CounterRev')
                ->update([
                    'CounterRev' => 0
                ]);
        }

        // Set status SP menjadi SUBMITTED
        DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $idSuratPesanan)
            ->update([
                'StatusSP' => $statusSP,
                'UserInput' => trim((string) $user),
                'TglInput' => now(),
                'JenisSP' => 'L'
            ]);
         return response()->json([
            'success' => true,
            'message' => $statusSP === 2
                ? 'Surat Pesanan ' . $idSuratPesanan . ' berhasil disubmit!'
                : 'Surat Pesanan ' . $idSuratPesanan . ' berhasil disimpan!',
            'id_surat_pesanan' => $idSuratPesanan,
            'statusSP' => $statusSP
        ]);
        // return redirect()->back()->with('success', 'Surat Pesanan ' . $no_sp->IDSuratPesanan . ' Sudah Dibuat!');
    }

    //Display the specified resource.
    public function show(Request $request, $id)
    {
        if ($id == 'Copy') {
            $no_sp = $request->query('no_sp');

            // Ambil CounterRev yang dikirim dari tombol Penyesuaian.
            $counterRev = $request->query('counter_rev');

            // Fallback untuk proses Copy SP biasa.
            if ($counterRev === null) {
                $counterRev = DB::connection('ConnSales')
                    ->table('T_HeaderPesanan')
                    ->where('IDSuratPesanan', $no_sp)
                    ->whereNull('Deleted')
                    ->max(DB::raw('ISNULL(CounterRev, 0)'));
            }

            $counterRev = (int) ($counterRev ?? 0);

            // Ambil header hanya dari revisi terpilih
            $results = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->whereNull('Deleted')
                ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRev])
                ->select([
                    'IDSuratPesanan',
                    'Tgl_Pesan',
                    'IDJnsSuratPesanan',
                    'IDCust',
                    'NO_PO',
                    'Tgl_PO',
                    'NO_PI',
                    'IDSales',
                    'IDMataUang',
                    'IDPembayaran',
                    'SyaratBayar',
                    'Ket',
                    'KetSKBDN',
                    'SyaratPenyerahanSKBDN',
                    'JnsFakturPjk',
                    'StatusSP',
                    'CounterRev',
                    'Dokumentasi',
                    'DokumentasiProduksi',
                ])
                ->get();

            return response()->json($results);
        } else if ($id == 'CopyDetails') {
            $no_sp = $request->query('no_sp');

            // CounterRev dikirim dari JavaScript.
            // Jika tidak dikirim, ambil revisi terbaru.
            $counterRev = $request->query('counter_rev');

            if ($counterRev === null) {
                $counterRev = DB::connection('ConnSales')
                    ->table('T_HeaderPesanan')
                    ->where('IDSuratPesanan', $no_sp)
                    ->whereNull('Deleted')
                    ->max(DB::raw('ISNULL(CounterRev, 0)'));
            }

            $counterRev = (int) ($counterRev ?? 0);

            // Ambil status dari header revisi yang sama
            $header = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->whereNull('Deleted')
                ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRev])
                ->first();

            if (!$header) {
                return response()->json([
                    'data' => [],
                    'message' => 'Header Surat Pesanan tidak ditemukan.',
                ], 404);
            }

            // Ambil detail hanya dari revisi yang sama
            $results = DB::connection('ConnSales')
                ->table('T_DetailPesanan')
                ->join(
                    DB::raw('PURCHASE.dbo.Y_BARANG AS YB'),
                    'YB.KD_BRG',
                    '=',
                    'T_DetailPesanan.IDBarang'
                )
                ->join(
                    DB::raw('VW_PRG_5409_BERAT_STD AS BRT'),
                    'BRT.KD_BRG',
                    '=',
                    'YB.KD_BRG'
                )
                ->leftJoin(
                    'T_JnsBrg',
                    'T_DetailPesanan.IDJnsBarang',
                    '=',
                    'T_JnsBrg.IDJnsBrg'
                )
                ->join('T_HeaderPesanan', function ($join) use ($no_sp, $counterRev) {
                    $join->on(
                        'T_DetailPesanan.IDSuratPesanan',
                        '=',
                        'T_HeaderPesanan.IDSuratPesanan'
                    )
                    ->where('T_HeaderPesanan.IDSuratPesanan', '=', $no_sp)
                    ->whereNull('T_HeaderPesanan.Deleted')
                    ->whereRaw(
                        'ISNULL(T_HeaderPesanan.CounterRev, 0) = ?',
                        [$counterRev]
                    );

                })
                ->leftJoin(
                    'T_Sales',
                    'T_HeaderPesanan.IDSales',
                    '=',
                    'T_Sales.IDSales'
                )
                ->leftJoin(
                    'T_MataUang',
                    'T_HeaderPesanan.IDMataUang',
                    '=',
                    'T_MataUang.IDMataUang'
                )
                ->leftJoin(
                    'T_Billing',
                    'T_HeaderPesanan.IDBill',
                    '=',
                    'T_Billing.IDBill'
                )
                ->leftJoin(
                    'T_JnsBayar',
                    'T_HeaderPesanan.IDPembayaran',
                    '=',
                    'T_JnsBayar.IdPembayaran'
                )
                ->leftJoin(
                    'T_Customer',
                    'T_HeaderPesanan.IDCust',
                    '=',
                    'T_Customer.IDCust'
                )
                ->where('T_DetailPesanan.IDSuratPesanan', $no_sp)
                ->whereRaw(
                    'ISNULL(T_DetailPesanan.CounterRev, 0) = ?',
                    [$counterRev]
                )
                ->select([
                    'T_HeaderPesanan.IDSuratPesanan',
                    'T_HeaderPesanan.Tgl_Pesan',
                    'T_HeaderPesanan.IDCust',
                    'T_Customer.NamaCust',
                    'T_HeaderPesanan.NO_PO',
                    'T_HeaderPesanan.Tgl_PO',
                    'T_HeaderPesanan.IDPembayaran',
                    'T_JnsBayar.NamaPembayaran',
                    'T_HeaderPesanan.IDBill',
                    'T_Billing.NamaBill',
                    'T_HeaderPesanan.IDSales',
                    'T_Sales.NamaSales',
                    'T_HeaderPesanan.IDMataUang',
                    'T_MataUang.MataUang',
                    'T_HeaderPesanan.TglInput',
                    'T_HeaderPesanan.AccManager',
                    'T_HeaderPesanan.TglAccManager',
                    'T_DetailPesanan.IDPesanan',
                    'T_DetailPesanan.IDBarang',
                    'T_DetailPesanan.IDJnsBarang',
                    'T_JnsBrg.NamaJnsBrg',
                    'T_DetailPesanan.Qty',
                    'T_DetailPesanan.Satuan',
                    'T_DetailPesanan.HargaSatuan',
                    'T_DetailPesanan.Discount',
                    'T_DetailPesanan.UraianPesanan',
                    'T_DetailPesanan.TglRencanaKirim',
                    'T_DetailPesanan.Lunas',
                    'T_DetailPesanan.KeteranganLunas',
                    'T_DetailPesanan.TerKirim',
                    'T_DetailPesanan.SaldoAwal',
                    'T_DetailPesanan.PPN',
                    DB::raw('YB.NAMA_BRG AS namabarang'),
                    'T_DetailPesanan.KodeHS',
                    'T_DetailPesanan.HARGA_KARUNG',
                    'T_DetailPesanan.HARGA_INNER',
                    'T_DetailPesanan.HARGA_LAMI',
                    'T_DetailPesanan.HARGA_OPP',
                    'T_DetailPesanan.HARGA_KERTAS',
                    'T_DetailPesanan.HARGA_LAIN2',
                    'T_DetailPesanan.HARGA_TOTAL',
                    'BRT.BERAT_KARUNG',
                    'BRT.BERAT_KARUNG3',
                    'BRT.BERAT_INNER',
                    'BRT.BERAT_INNER3',
                    'BRT.BERAT_LAMI',
                    'BRT.BERAT_LAMI3',
                    'BRT.BERAT_OPP',
                    'BRT.BERAT_OPP3',
                    'BRT.BERAT_CONDUCTIVE',
                    'BRT.BERAT_KERTAS3',
                    'BRT.BERAT_TOTAL',
                    'BRT.BERAT_TOTAL3',
                    'T_DetailPesanan.INDEX_KARUNG',
                    'T_DetailPesanan.INDEX_INNER',
                    'T_DetailPesanan.INDEX_OPP',
                    'T_DetailPesanan.INDEX_LAMI',
                    'T_DetailPesanan.INDEX_KERTAS',
                    'T_DetailPesanan.Informasi',
                ])
                ->orderBy('T_DetailPesanan.IDPesanan')
                ->get();

                // ambil nomor user keterangan lunas
                $nomorUserLunas = $results
                    ->pluck('KeteranganLunas')
                    ->filter(function ($value) {
                        return trim((string) $value) !== '';
                    })
                    ->map(function ($value) {
                        return trim(explode(',', (string) $value, 2)[0]);
                    })
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                    // ==========================================
                    // AMBIL DATA USER DARI CONNEDP
                    // ==========================================

                    $userMap = collect();

                    if (!empty($nomorUserLunas)) {

                        $userRows = DB::connection('ConnEDP')
                            ->table('UserMaster')
                            ->select('NomorUser', 'NamaUser')
                            ->whereIn(
                                DB::raw("
                                    LTRIM(RTRIM(
                                        CONVERT(VARCHAR(50), NomorUser)
                                    ))
                                "),
                                $nomorUserLunas
                            )
                            ->get();

                        // Normalisasi NomorUser agar tidak terpengaruh spasi
                        $userMap = $userRows->mapWithKeys(function ($user) {

                            $nomor = trim((string) $user->NomorUser);
                            $nama = trim((string) $user->NamaUser);

                            return [
                                $nomor => $nama
                            ];

                        });

                        Log::info('MAPPING USER KETERANGAN LUNAS', [
                            'nomorUserDicari' => $nomorUserLunas,
                            'hasilUserMaster' => $userRows->toArray(),
                            'userMap' => $userMap->toArray()
                        ]);
                    }

                    // ==========================================
                    // TAMBAHKAN NAMA USER KE DETAIL
                    // ==========================================

                    $results->transform(function ($item) use ($userMap) {
                        $raw = trim((string) ($item->KeteranganLunas ?? ''));

                        $nomorUser = $raw !== ''
                            ? trim(explode(',', $raw, 2)[0])
                            : null;

                        $item->NamaUserLunas = $nomorUser
                            ? ($userMap->get($nomorUser) ?: $nomorUser)
                            : null;

                        return $item;

                    });

            return datatables($results)->make(true);
        } else if ($id == 'PelunasanSP') {
            $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
            return view('Sales.Transaksi.SuratPesanan.PelunasanSuratPesanan', compact('access'));
        } else if ($id == 'getDataPelunasanSP') {
            $data = DB::connection('ConnSales')->select('exec SP_4384_SLS_PELUNASANSP @XKode = 1');
            return datatables($data)->make(true);

        } else if ($id == 'prosesLunasSP') {
            try {
                $idPesananString = $request->input('idPesananString');
                $keteranganLunas = trim($request->input('keteranganLunas', ''));
                $user = trim(Auth::user()->NomorUser);

                if (empty($idPesananString)) {
                    return response()->json([
                        'error' => 'Tidak ada item yang dipilih untuk diproses.',
                    ]);
                }

                $idPesananArray = array_unique(
                    array_filter(
                        array_map('intval', explode(',', $idPesananString)),
                        function ($idPesanan) {
                            return $idPesanan > 0;
                        }
                    )
                );

                if (empty($idPesananArray)) {
                    return response()->json([
                        'error' => 'ID Pesanan tidak valid.',
                    ]);
                }

                // Format tanggal pelunasan
                $tanggalLunas = now()->format('Y-m-d H:i');

                // Format KeteranganLunas
                $keteranganFinal = $user . ', ' . $tanggalLunas;

                if (!empty($keteranganLunas)) {
                    $keteranganFinal .= ' ' . $keteranganLunas;
                }

                // Kolom KeteranganLunas pada SP sebelumnya dibatasi 50 karakter
                $keteranganFinal = mb_substr($keteranganFinal, 0, 50);

                DB::connection('ConnSales')
                    ->table('T_DetailPesanan')
                    ->whereIn('IDPesanan', $idPesananArray)
                    ->update([
                        'Lunas' => 'Y',
                        'KeteranganLunas' => $keteranganFinal,
                    ]);

                return response()->json([
                    'message' => 'Proses Lunas SP Selesai!!',
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'error' => $e->getMessage(),
                ], 500);
            }
        }


    }

    //Show the form for editing the specified resource.
    public function edit($id)
    {
        // $header_pesanan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_BLM_ACC @IDSURATPESANAN = ?, @Kode = ?', [$id, 1]);
        // $detail_pesanan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_DETAIL_SP @IDSURATPESANAN = ?, @Kode = ?', [$id, 5]);

        // $data = [$header_pesanan, $detail_pesanan];
        // return response()->json($data);
    }

    public function deleteDetailPesanan($idPesanan)
    {
        $cekDO = DB::connection('ConnSales')->table('T_DeliveryOrder')
            ->where('IDPesanan', $idPesanan)
            ->exists();

        if ($cekDO) {
            // Cek apakah ada setidaknya satu row dengan KetBatal IS NULL
            $adaKetBatalNull = DB::connection('ConnSales')->table('T_DeliveryOrder')
                ->where('IDPesanan', $idPesanan)
                ->whereNull('KetBatal')
                ->exists();

            if ($adaKetBatalNull) {
                return response()->json("Data tidak bisa dihapus karena ada DO!");
            }

            // Jika semua row KetBatal IS NOT NULL, hapus semua row di T_DeliveryOrder
            DB::connection('ConnSales')->table('T_DeliveryOrder')
                ->where('IDPesanan', $idPesanan)
                ->delete();
        }

        // Jika tidak ada DO atau sudah dihapus, jalankan stored procedure
        DB::connection('ConnSales')->statement('exec SP_1486_SLS_MAINT_DETAILPESANAN @Kode = ?, @IDPesanan = ?', [3, $idPesanan]);

        return response()->json("Data sudah terhapus dari database!");
    }

    //Update the specified resource in storage.
    public function update(Request $request, $id)
    {
        $request->validate([
            'no_spText' => 'required|string|max:15',
            'barang1'  => 'required|array|min:1',
            'barang2'  => 'required|array',
            'barang3'  => 'required|array',
            'barang5'  => 'required|array',
            'barang6'  => 'required|array',
            'barang8'  => 'required|array',
            'barang33' => 'required|array',
            'barang34' => 'required|array',
            'barang7'   => 'nullable|array',
            'dokumentasi' => 'nullable|array',
            'dokumentasi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
            'dokumentasiProduksi' => 'nullable|array',
            'dokumentasiProduksi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
        ]);

        $connSales = DB::connection('ConnSales');
        $connPurchase = DB::connection('ConnPurchase');
        $UraianPesanan = null;
        $user = Auth::user()->NomorUser;
        $tgl_pesan = $request->tgl_pesan;
        $jenis_sp = $request->jenis_sp;
        $IdCust = $request->list_customer;
        $no_po = $request->no_po;
        $no_sp = trim($request->no_spText);
        $tgl_po = $request->tgl_po;
        $no_pi = $request->no_pi;
        $list_sales = $request->list_sales;
        $mata_uang = $request->mata_uang;
        $jenis_bayar = $request->jenis_bayar;
        $syarat_bayar = $request->syarat_bayar ?? 0;
        $faktur_pjk = $request->faktur_pjk ?? null;
        $keterangan = $request->keterangan ?? "";
        $barang0 = $request->input('barang0', []);
        $KodeBarang = $request->input('barang1', []);
        $HargaSatuan = $request->input('barang2', []);
        $Qty = $request->input('barang3', []);
        $Satuan = $request->input('barang5', []);
        $TglRencanaKirim = $request->input('barang6', []);
        $ppn = $request->input('barang8', []);
        $bkarung = $request->input('barang9', []);
        $ikarung = $request->input('barang10', []);
        $hkarung = $request->input('barang11', []);
        $binner = $request->input('barang12', []);
        $iinner = $request->input('barang13', []);
        $hinner = $request->input('barang14', []);
        $blami = $request->input('barang15', []);
        $ilami = $request->input('barang16', []);
        $hlami = $request->input('barang17', []);
        $bopp = $request->input('barang18', []);
        $iopp = $request->input('barang19', []);
        $hopp = $request->input('barang20', []);
        $bkertas = $request->input('barang21', []);
        $ikertas = $request->input('barang22', []);
        $hkertas = $request->input('barang23', []);
        $hlain = $request->input('barang24', []);
        $BeratStandart = $request->input('barang25', []);
        $htotal = $request->input('barang26', []);
        $bkarung2 = $request->input('barang27', []);
        $binner2 = $request->input('barang28', []);
        $blami2 = $request->input('barang29', []);
        $bopp2 = $request->input('barang30', []);
        $bkertas2 = $request->input('barang31', []);
        $bs2 = $request->input('barang32', []);
        $IdJnsBarang = $request->input('barang33', []);
        $id_pesanan = $request->input('barang34', []);

        // ==========================================
        // STATUS LUNAS
        // ==========================================

        $Lunas = $request->input('barang7', []);
        $jumlah = count($KodeBarang);

        // Validasi kesesuaian jumlah data detail
        $arrayWajib = [
            $HargaSatuan,
            $Qty,
            $Satuan,
            $TglRencanaKirim,
            $ppn,
            $IdJnsBarang,
            $id_pesanan
        ];

        foreach ($arrayWajib as $array) {
            if (count($array) !== $jumlah) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jumlah data detail barang tidak konsisten.'
                ], 422);
            }
        }

        // ==========================================
        // DOKUMENTASI LAMA
        // ==========================================

        $dokumentasiLama = $connSales
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $no_sp)
            ->value('Dokumentasi');

        $totalDokumentasiLama = 0;

        if (!empty($dokumentasiLama)) {

            preg_match_all(
                '/data:(.*?);base64,([A-Za-z0-9+\/=\r\n]+)/',
                $dokumentasiLama,
                $matches,
                PREG_SET_ORDER
            );

            foreach ($matches as $match) {

                $decoded = base64_decode($match[2], true);

                if ($decoded !== false) {
                    $totalDokumentasiLama += strlen($decoded);
                }
            }
        }

        // ==========================================
        // HITUNG DOKUMENTASI BARU
        // ==========================================

        $totalDokumentasiBaru = 0;

        if ($request->hasFile('dokumentasi')) {

            foreach ($request->file('dokumentasi') as $file) {
                $totalDokumentasiBaru += $file->getSize();
            }
        }

        $totalDokumentasi = $totalDokumentasiLama + $totalDokumentasiBaru;

        $maxDokumentasi = 10 * 1024 * 1024;

        if ($totalDokumentasi > $maxDokumentasi) {
            $sisa = max(0, $maxDokumentasi - $totalDokumentasiLama);
            return response()->json([
                'success' => false,
                'error' =>
                    'Total seluruh dokumentasi untuk SP ' . $no_sp .
                    ' maksimal 10 MB. ' .
                    'Dokumentasi lama: ' .
                    number_format($totalDokumentasiLama / 1024 / 1024, 2) .
                    ' MB. ' .
                    'Dokumentasi baru: ' .
                    number_format($totalDokumentasiBaru / 1024 / 1024, 2) .
                    ' MB. ' .
                    'Sisa kapasitas: ' .
                    number_format($sisa / 1024 / 1024, 2) .
                    ' MB.'
            ], 422);
        }

        // ==========================================
        // VALIDASI DOKUMENTASI PRODUKSI
        // ==========================================

        $dokumentasiProduksiLama = $connSales
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $no_sp)
            ->value('DokumentasiProduksi');

        $totalDokumentasiProduksiLama =
            $this->hitungUkuranBase64($dokumentasiProduksiLama);

        $totalDokumentasiProduksiBaru = 0;

        if ($request->hasFile('dokumentasiProduksi')) {

            foreach ($request->file('dokumentasiProduksi') as $file) {
                $totalDokumentasiProduksiBaru += $file->getSize();
            }
        }

        $totalDokumentasiProduksi = $totalDokumentasiProduksiLama + $totalDokumentasiProduksiBaru;

        if ($totalDokumentasiProduksi > $maxDokumentasi) {
            return response()->json([
                'success' => false,
                'error' =>
                    'Total Dokumentasi Produksi maksimal 10 MB. ' .
                    'Ukuran lama: ' .
                    number_format($totalDokumentasiProduksiLama / 1048576, 2) .
                    ' MB. ' .
                    'Ukuran baru: ' .
                    number_format($totalDokumentasiProduksiBaru / 1048576, 2) .
                    ' MB.'
            ], 422);
        }

        // ==========================================
        // UPDATE HEADER SURAT PESANAN
        // ==========================================

        $kode = 2;

        $connSales->statement(
            'EXEC SP_5409_SLS_MAINT_HEADERPESANAN
                @Kode = ?,
                @IdSuratPesanan = ?,
                @IdJnsSuratPesanan = ?,
                @Tgl_Pesan = ?,
                @IdCust = ?,
                @No_PO = ?,
                @Tgl_PO = ?,
                @No_PI = ?,
                @IdPembayaran = ?,
                @IdSales = ?,
                @IdMataUang = ?,
                @SyaratBayar = ?,
                @User_id = ?,
                @Ket = ?,
                @JnsFakturPjk = ?',
            [
                $kode,
                $no_sp,
                $jenis_sp,
                $tgl_pesan,
                $IdCust,
                $no_po,
                $tgl_po,
                $no_pi,
                $jenis_bayar,
                $list_sales,
                $mata_uang,
                $syarat_bayar,
                $user,
                $keterangan,
                $faktur_pjk
            ]
        );

        // ==========================================
        // SIMPAN DOKUMENTASI BARU
        // ==========================================

        if ($request->hasFile('dokumentasi')) {

            $base64Files = [];

            foreach ($request->file('dokumentasi') as $file) {

                $mime = $file->getMimeType();

                $base64Files[] =
                    'data:' . $mime .
                    ';base64,' .
                    base64_encode(
                        file_get_contents($file->getRealPath())
                    );
            }

            $dokumentasiBaru = implode(',', $base64Files);

            if (!empty($dokumentasiLama)) {
                $dokumentasi = $dokumentasiLama . ',' . $dokumentasiBaru;
            } else {
                $dokumentasi = $dokumentasiBaru;
            }

            $connSales
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->update([
                    'Dokumentasi' => $dokumentasi
                ]);
        }

        // ==========================================
        // SIMPAN DOKUMENTASI PRODUKSI BARU
        // ==========================================

        if ($request->hasFile('dokumentasiProduksi')) {

            $base64FilesProduksi = [];

            foreach ($request->file('dokumentasiProduksi') as $file) {

                $base64FilesProduksi[] =
                    'data:' . $file->getMimeType() .
                    ';base64,' .
                    base64_encode(
                        file_get_contents($file->getRealPath())
                    );
            }

            $dokumentasiProduksiBaru =
                implode(',', $base64FilesProduksi);

            $dokumentasiProduksi = !empty($dokumentasiProduksiLama)
                ? $dokumentasiProduksiLama . ',' . $dokumentasiProduksiBaru
                : $dokumentasiProduksiBaru;

            $connSales
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->update([
                    'DokumentasiProduksi' => $dokumentasiProduksi
                ]);
        }

        // ==========================================
        // UPDATE / INSERT DETAIL PESANAN
        // ==========================================

        for ($i = 0; $i < $jumlah; $i++) {

            $idPesanan = $id_pesanan[$i] ?? null;

            // ======================================
            // CEK STATUS LUNAS PER DETAIL
            // ======================================

            $statusLunasInput = strtoupper(
                trim((string) ($Lunas[$i] ?? ''))
            );

            // Hanya nilai Y yang memicu pelunasan.
            $setLunas = ($statusLunasInput === 'Y');

            // Ambil status lama agar tidak terhapus
            // ketika field Status Lunas tidak diisi.
            $lunasLama = null;

            if (!empty($idPesanan)) {

                $lunasLama = $connSales
                    ->table('T_DetailPesanan')
                    ->where('IDPesanan', $idPesanan)
                    ->where('IDSuratPesanan', $no_sp)
                    ->value('Lunas');
            }

            $nilaiLunas = $setLunas ? 'Y' : $lunasLama;

            // ======================================
            // DETAIL BARU
            // ======================================

            if (empty($idPesanan)) {

                $connSales->statement(
                    'EXEC SP_1486_SLS_MAINT_DETAILPESANAN1
                        @Kode = ?,
                        @IDSuratPesanan = ?,
                        @KodeBarang = ?,
                        @IdJnsBarang = ?,
                        @Qty = ?,
                        @Satuan = ?,
                        @HargaSatuan = ?,
                        @Discount = ?,
                        @UraianPesanan = ?,
                        @TglRencanaKirim = ?,
                        @Lunas = ?,
                        @PPN = ?,
                        @indek = ?,
                        @ikarung = ?,
                        @hkarung = ?,
                        @iinner = ?,
                        @hinner = ?,
                        @ilami = ?,
                        @hlami = ?,
                        @ikertas = ?,
                        @hkertas = ?,
                        @hlain = ?,
                        @htotal = ?',
                    [
                        1,
                        $no_sp,
                        $KodeBarang[$i],
                        $IdJnsBarang[$i],
                        $Qty[$i],
                        $Satuan[$i],
                        $HargaSatuan[$i],
                        0.0,
                        $UraianPesanan,
                        $TglRencanaKirim[$i],
                        $nilaiLunas,
                        $ppn[$i],
                        0.00,
                        $ikarung[$i] ?? 0,
                        $hkarung[$i] ?? 0,
                        $iinner[$i] ?? 0,
                        $hinner[$i] ?? 0,
                        $ikertas[$i] ?? 0,
                        $hkertas[$i] ?? 0,
                        $hlain[$i] ?? 0,
                        $htotal[$i] ?? 0
                    ]
                );

            } else {

                // ==================================
                // DETAIL LAMA
                // ==================================

                $connSales->statement(
                    'EXEC SP_1486_SLS_MAINT_DETAILPESANAN1
                        @Kode = ?,
                        @IDPesanan = ?,
                        @IDSuratPesanan = ?,
                        @KodeBarang = ?,
                        @IdJnsBarang = ?,
                        @Qty = ?,
                        @Satuan = ?,
                        @HargaSatuan = ?,
                        @Discount = ?,
                        @UraianPesanan = ?,
                        @TglRencanaKirim = ?,
                        @Lunas = ?,
                        @PPN = ?,
                        @ikarung = ?,
                        @hkarung = ?,
                        @iinner = ?,
                        @hinner = ?,
                        @ilami = ?,
                        @hlami = ?,
                        @iopp = ?,
                        @hopp = ?,
                        @ikertas = ?,
                        @hkertas = ?,
                        @hlain = ?,
                        @htotal = ?',
                    [
                        $kode,
                        $idPesanan,
                        $no_sp,
                        $KodeBarang[$i],
                        $IdJnsBarang[$i],
                        $Qty[$i],
                        $Satuan[$i],
                        $HargaSatuan[$i],
                        0.0,
                        $UraianPesanan,
                        $TglRencanaKirim[$i],
                        $nilaiLunas,
                        $ppn[$i],
                        $ikarung[$i] ?? 0,
                        $hkarung[$i] ?? 0,
                        $iinner[$i] ?? 0,
                        $hinner[$i] ?? 0,
                        $ilami[$i] ?? 0,
                        $hlami[$i] ?? 0,
                        $iopp[$i] ?? 0,
                        $hopp[$i] ?? 0,
                        $ikertas[$i] ?? 0,
                        $hkertas[$i] ?? 0,
                        $hlain[$i] ?? 0,
                        $htotal[$i] ?? 0
                    ]
                );

                // ==================================
                // UPDATE LANGSUNG KOLOM LUNAS
                // ==================================

                if ($setLunas) {

                    $connSales
                        ->table('T_DetailPesanan')
                        ->where('IDPesanan', $idPesanan)
                        ->where('IDSuratPesanan', $no_sp)
                        ->update([
                            'Lunas' => 'Y'
                        ]);
                }
            }

            // ======================================
            // UPDATE BERAT STANDAR
            // ======================================

            $connPurchase->statement(
                'EXEC SP_5409_SLS_UPDATE_BS
                    @KodeBarang = ?,
                    @bkarung = ?,
                    @binner = ?,
                    @blami = ?,
                    @bopp = ?,
                    @bkertas = ?,
                    @BeratStandart = ?,
                    @bkarung2 = ?,
                    @binner2 = ?,
                    @bopp2 = ?,
                    @blami2 = ?,
                    @bkertas2 = ?,
                    @bs2 = ?,
                    @UserId = ?',
                [
                    $KodeBarang[$i],
                    $bkarung[$i] ?? 0,
                    $binner[$i] ?? 0,
                    $blami[$i] ?? 0,
                    $bopp[$i] ?? 0,
                    $bkertas[$i] ?? 0,
                    $BeratStandart[$i] ?? 0,
                    $bkarung2[$i] ?? 0,
                    $binner2[$i] ?? 0,
                    $bopp2[$i] ?? 0,
                    $blami2[$i] ?? 0,
                    $bkertas2[$i] ?? 0,
                    $bs2[$i] ?? 0,
                    $user
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Surat Pesanan ' . $no_sp . ' Sudah Diubah!'
        ]);
    }

    //Remove the specified resource from storage.
    public function destroy($id)
    {
        // dd($id);
        DB::connection('ConnSales')->statement('exec SP_1486_SLS_DEL_HEADER_DETAIL_PESANAN @IdSuratPesanan = ?', [$id]);
        return redirect()->back()->with('success', 'Surat Pesanan ' . $id . ' Sudah Dihapus!'); //->with(['success' => 'Data berhasil dihapus!']);
    }

    public function downloadDokumentasi($id)
    {
        $header = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $id)
            ->first();

        if (!$header || empty($header->Dokumentasi)) {
            abort(404, 'Dokumentasi tidak ditemukan.');
        }

        /*
        |--------------------------------------------------------------------------
        | Folder temporary
        |--------------------------------------------------------------------------
        */

        $folder = storage_path('app/temp_surat_pesanan');

        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil semua Base64
        |--------------------------------------------------------------------------
        */

        preg_match_all(
            '/data:(.*?);base64,([A-Za-z0-9+\/=\r\n]+)/',
            $header->Dokumentasi,
            $matches,
            PREG_SET_ORDER
        );

        if (count($matches) === 0) {
            abort(404, 'Dokumentasi tidak valid.');
        }

        $savedFiles = [];

        foreach ($matches as $index => $match) {
            $mime = $match[1];
            $data = base64_decode($match[2], true);

            if ($data === false) {
                continue;
            }

            switch ($mime) {

                case 'image/jpeg':
                    $ext = 'jpg';
                    break;

                case 'image/png':
                    $ext = 'png';
                    break;

                case 'image/gif':
                    $ext = 'gif';
                    break;

                case 'image/webp':
                    $ext = 'webp';
                    break;

                case 'application/pdf':
                    $ext = 'pdf';
                    break;

                default:
                    $ext = 'bin';
                    break;
            }

            $filename =
                'SP_' .
                $header->IDSuratPesanan .
                '_' .
                ($index + 1) .
                '.' .
                $ext;

            $path = $folder . DIRECTORY_SEPARATOR . $filename;

            file_put_contents($path, $data);

            $savedFiles[] = $path;
        }

        if (count($savedFiles) === 0) {
            abort(404, 'Tidak ada dokumentasi yang valid.');
        }

        /*
        |--------------------------------------------------------------------------
        | Buat ZIP
        |--------------------------------------------------------------------------
        */

        $zipPath =
            $folder .
            DIRECTORY_SEPARATOR .
            'Dokumentasi_SP_' .
            $header->IDSuratPesanan .
            '.zip';

        $zip = new ZipArchive();

        if (
            $zip->open(
                $zipPath,
                ZipArchive::CREATE | ZipArchive::OVERWRITE
            ) !== true
        ) {

            foreach ($savedFiles as $file) {
                @unlink($file);
            }

            abort(500, 'Gagal membuat file ZIP.');
        }

        foreach ($savedFiles as $file) {

            $zip->addFile(
                $file,
                basename($file)
            );
        }

        $zip->close();

        foreach ($savedFiles as $file) {
            @unlink($file);
        }

        return response()
            ->download($zipPath)
            ->deleteFileAfterSend(true);
    }


    public function submitDraft(Request $request)
    {
        $request->validate([
            'no_spText' => 'required|string|max:15',
            'statusSP'  => 'required|integer|in:1,2',
            'counter_rev_source' => 'required|integer|min:0',
            'barang1'  => 'required|array|min:1',
            'barang2'  => 'required|array',
            'barang3'  => 'required|array',
            'barang5'  => 'required|array',
            'barang6'  => 'required|array',
            'barang8'  => 'required|array',
            'barang33' => 'required|array',
            'barang34' => 'required|array',
            'barang7'   => 'nullable|array',
            'dokumentasi' => 'nullable|array',
            'dokumentasi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
            'dokumentasiLamaHapus' => 'nullable|array',
            'dokumentasiLamaHapus.*' => 'required|integer|min:0',
            'dokumentasiProduksi' => 'nullable|array',
            'dokumentasiProduksi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
            'dokumentasiProduksiLamaHapus' => 'nullable|array',
            'dokumentasiProduksiLamaHapus.*' => 'required|integer|min:0',
        ]);

        $noSP = trim($request->no_spText);

        $conn = DB::connection('ConnSales');

        try {
            $conn->beginTransaction();
            $user = Auth::user()->NomorUser;

            // ==========================================
            // AMBIL COUNTER REV SUMBER DARI REQUEST
            // ==========================================

            $counterRevSourceRequest = (int) $request->input(
                'counter_rev_source'
            );

            // ==========================================
            // AMBIL HEADER BERDASARKAN COUNTER REV SUMBER
            // ==========================================

            $sp = $conn->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $noSP)
                ->whereNull('Deleted')
                ->whereRaw(
                    'ISNULL(CounterRev, 0) = ?',
                    [$counterRevSourceRequest]
                )
                ->lockForUpdate()
                ->first();

            if (!$sp) {
                $conn->rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Header SP pada CounterRev sumber tidak ditemukan.'
                ], 404);
            }

            // ==========================================
            // VALIDASI UKURAN DOKUMENTASI
            // ==========================================

            $maxDokumentasi = 10 * 1024 * 1024;

            $dataDokumentasi = [
                [
                    'nama' => 'Dokumentasi',
                    'kolom' => 'Dokumentasi',
                    'field' => 'dokumentasi',
                    'hapusField' => 'dokumentasiLamaHapus'
                ],

                [
                    'nama' => 'Dokumentasi Produksi',
                    'kolom' => 'DokumentasiProduksi',
                    'field' => 'dokumentasiProduksi',
                    'hapusField' => 'dokumentasiProduksiLamaHapus'
                ]

            ];

            foreach ($dataDokumentasi as $item) {
                $rawLama = (string) ($sp->{$item['kolom']} ?? '');

                $hapusIndex = array_values(
                    array_unique(
                        array_map(
                            'intval',
                            $request->input($item['hapusField'], [])
                        )
                    )
                );

                preg_match_all(
                    '/data:[^,]+;base64,[A-Za-z0-9+\/=\r\n]+/i',
                    $rawLama,
                    $matchesLama
                );

                $filesLama = $matchesLama[0] ?? [];

                $totalLama = 0;

                foreach ($filesLama as $index => $src) {

                    // Jangan hitung file yang akan dihapus
                    if (in_array($index, $hapusIndex, true)) {
                        continue;
                    }

                    if (preg_match(
                        '/;base64,([A-Za-z0-9+\/=\r\n]+)/i',
                        $src,
                        $base64Match
                    )) {

                        $decoded = base64_decode(
                            preg_replace('/\s+/', '', $base64Match[1]),
                            true
                        );

                        if ($decoded !== false) {
                            $totalLama += strlen($decoded);
                        }

                    }

                }

                // Fallback untuk format Base64 lama yang tidak terbaca sebagai daftar file
                if (empty($filesLama) && empty($hapusIndex)) {
                    $totalLama = $this->hitungUkuranBase64($rawLama);
                }

                $filesBaru = $request->file($item['field'], []);

                if (!is_array($filesBaru)) {
                    $filesBaru = $filesBaru ? [$filesBaru] : [];
                }

                $totalBaru = 0;

                foreach ($filesBaru as $file) {
                    $totalBaru += $file->getSize();
                }

                $totalKeseluruhan = $totalLama + $totalBaru;

                if ($totalKeseluruhan > $maxDokumentasi) {

                    $conn->rollBack();

                    return response()->json([
                        'success' => false,
                        'message' =>
                            $item['nama'] . ' maksimal 10 MB. ' .
                            'Ukuran lama: ' .
                            number_format($totalLama / 1048576, 2) .
                            ' MB. ' .
                            'Ukuran baru: ' .
                            number_format($totalBaru / 1048576, 2) .
                            ' MB.'
                    ], 422);
                }
            }

            // ==========================================
            // VALIDASI STATUS SP
            // ==========================================

            // Pertahankan NULL sebagai NULL.
            // Jangan langsung mengubah NULL menjadi integer 0.
            $statusSebelum = is_null($sp->StatusSP)
                ? null
                : (int) $sp->StatusSP;

            // Izinkan StatusSP NULL, 1, 2, 3, dan 4.
            if (
                !is_null($statusSebelum) &&
                !in_array($statusSebelum, [1, 2, 3, 4], true)
            ) {

                $conn->rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Status SP tidak dapat melakukan Submit Draft.'
                ], 422);
            }

            // ==========================================
            // IDENTIFIKASI UPDATE LANGSUNG / REVISI
            // ==========================================

            $aksiSP = (int) $request->input('statusSP');

            // Status 1 (SAVED) dan 2 (SUBMITTED):
            // update header/detail pada CounterRev yang sama.
            // Status 3, 4, dan NULL: selalu buat revisi baru.
            $isRevision = (
                is_null($statusSebelum) ||
                in_array($statusSebelum, [3, 4], true)
            );

            $counterRevSource = (int) ($sp->CounterRev ?? 0);
            $counterRevTarget = $counterRevSource;

            if ($isRevision) {
                // Ambil counter tertinggi dari seluruh riwayat SP,
                // termasuk baris lama yang CounterRev-nya masih NULL.
                $counterRevTerakhir = $conn->table('T_HeaderPesanan')
                    ->where('IDSuratPesanan', $noSP)
                    ->lockForUpdate()
                    ->max(DB::raw('ISNULL(CounterRev, 0)'));

                $counterRevTarget = ((int) ($counterRevTerakhir ?? 0)) + 1;

                // Versi revisi mengikuti aksi pengguna: SAVED (1) atau SUBMITTED (2).
                $statusSesudah = $aksiSP;
            } else {
                // Status 1 dapat disubmit menjadi 2.
                // Status 2 tidak boleh turun kembali menjadi SAVED.
                $statusSesudah = ($statusSebelum === 2)
                    ? 2
                    : (($statusSebelum === 1 && $aksiSP === 2) ? 2 : 1);
            }

            // ==========================================
            // AMBIL DATA DETAIL
            // ==========================================
            $KodeBarang      = $request->input('barang1', []);
            $HargaSatuan     = $request->input('barang2', []);
            $Qty             = $request->input('barang3', []);
            $Satuan          = $request->input('barang5', []);
            $TglRencanaKirim = $request->input('barang6', []);
            $ppn             = $request->input('barang8', []);
            $bkarung         = $request->input('barang9', []);
            $ikarung         = $request->input('barang10', []);
            $hkarung         = $request->input('barang11', []);
            $binner          = $request->input('barang12', []);
            $iinner          = $request->input('barang13', []);
            $hinner          = $request->input('barang14', []);
            $blami           = $request->input('barang15', []);
            $ilami           = $request->input('barang16', []);
            $hlami           = $request->input('barang17', []);
            $bopp            = $request->input('barang18', []);
            $iopp            = $request->input('barang19', []);
            $hopp            = $request->input('barang20', []);
            $bkertas         = $request->input('barang21', []);
            $ikertas         = $request->input('barang22', []);
            $hkertas         = $request->input('barang23', []);
            $hlain           = $request->input('barang24', []);
            $BeratStandart   = $request->input('barang25', []);
            $htotal           = $request->input('barang26', []);
            $bkarung2        = $request->input('barang27', []);
            $binner2         = $request->input('barang28', []);
            $blami2          = $request->input('barang29', []);
            $bopp2           = $request->input('barang30', []);
            $bkertas2        = $request->input('barang31', []);
            $bs2             = $request->input('barang32', []);
            $IdJnsBarang     = $request->input('barang33', []);
            $id_pesanan      = $request->input('barang34', []);
            $UraianPesanan = $request->input('barang35', []);

            // ==========================================
            // STATUS LUNAS
            // ==========================================

            $Lunas = $request->input('barang7', []);
            $jumlah = count($KodeBarang);

            // Jika field Status Lunas tidak dikirim,
            // isi dengan null sebanyak jumlah detail.
            if (empty($Lunas)) {
                $Lunas = array_fill(0, $jumlah, null);
            } else {
                $Lunas = array_values($Lunas);
            }

            if (count($Lunas) !== $jumlah) {
                throw new \Exception(
                    'Jumlah data Status Lunas tidak konsisten dengan detail barang.'
                );
            }

            // ==========================================
            // VALIDASI JUMLAH ARRAY DETAIL
            // ==========================================

            $arrayWajib = [
                $HargaSatuan,
                $Qty,
                $Satuan,
                $TglRencanaKirim,
                $ppn,
                $IdJnsBarang,
                $id_pesanan
            ];

            foreach ($arrayWajib as $array) {
                if (count($array) !== $jumlah) {
                    throw new \Exception(
                        'Jumlah data detail barang tidak konsisten.'
                    );
                }
            }

            // ==========================================
            // SIMPAN HEADER: INSERT REVISI / UPDATE LANGSUNG
            // ==========================================

            if ($isRevision) {
                // Salin data header versi yang sedang dibuka.
                $headerBaru = (array) $sp;

                // Hilangkan kolom yang tidak boleh di-insert ulang
                // (IDENTITY, computed, dan rowversion/timestamp).
                $kolomNonInsert = $conn->select("
                    SELECT c.name
                    FROM sys.columns AS c
                    INNER JOIN sys.tables AS t ON c.object_id = t.object_id
                    WHERE t.name = 'T_HeaderPesanan'
                      AND (c.is_identity = 1 OR c.is_computed = 1 OR c.system_type_id = 189)
                ");

                foreach ($kolomNonInsert as $kolom) {
                    unset($headerBaru[$kolom->name]);
                }

                $headerBaru = array_merge($headerBaru, [
                    'IDSuratPesanan' => $noSP,
                    'CounterRev' => $counterRevTarget,
                    'Tgl_Pesan' => $request->tgl_pesan,
                    'IDJnsSuratPesanan' => $request->filled('jenis_sp')
                        ? $request->input('jenis_sp')
                        : $sp->IDJnsSuratPesanan,
                    'IDCust' => $request->list_customer,
                    'NO_PO' => $request->no_po ?? '',
                    'Tgl_PO' => $request->tgl_po,
                    'NO_PI' => $request->no_pi ?? '',
                    'IDPembayaran' => $request->jenis_bayar,
                    'IDSales' => $request->list_sales,
                    'IDMataUang' => $request->mata_uang,
                    'SyaratBayar' => $request->syarat_bayar ?? 0,
                    'Ket' => $request->keterangan,
                    'KetSKBDN' => $request->keteranganSKBDN,
                    'SyaratPenyerahanSKBDN' => $request->syaratPenyerahanSKBDN,
                    'JnsFakturPjk' => $request->faktur_pjk,

                    // Revisi kembali ke proses approval sesuai aksi.
                    'StatusSP' => $statusSesudah,
                    'AccManager' => null,
                    'TglAccManager' => null,
                    'AccDirektur' => null,
                    'TglAccDirektur' => null,

                    'UserRevisi' => $user,
                    'TglRevisi' => now(),
                    'UserUpdate' => $user,
                    'TglUpdate' => now(),
                    'Deleted' => null,
                ]);

                $conn->table('T_HeaderPesanan')->insert($headerBaru);
            } else {
                // Status 1/2: update baris CounterRev yang sama.
                $headerTarget = $conn->table('T_HeaderPesanan')
                    ->where('IDSuratPesanan', $noSP)
                    ->whereNull('Deleted')
                    ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRevTarget]);

                if (!$headerTarget->exists()) {
                    throw new \Exception(
                        'Header SP pada CounterRev aktif tidak ditemukan.'
                    );
                }

                $updatedHeader = $headerTarget->update([
                    // Normalisasi CounterRev NULL menjadi 0 pada data lama.
                    'CounterRev' => $counterRevTarget,
                    'Tgl_Pesan' => $request->tgl_pesan,
                    'IDJnsSuratPesanan' => $request->filled('jenis_sp')
                        ? $request->input('jenis_sp')
                        : $sp->IDJnsSuratPesanan,
                    'IDCust' => $request->list_customer,
                    'NO_PO' => $request->no_po ?? '',
                    'Tgl_PO' => $request->tgl_po,
                    'NO_PI' => $request->no_pi ?? '',
                    'IDPembayaran' => $request->jenis_bayar,
                    'IDSales' => $request->list_sales,
                    'IDMataUang' => $request->mata_uang,
                    'SyaratBayar' => $request->syarat_bayar ?? 0,
                    'Ket' => $request->keterangan,
                    'KetSKBDN' => $request->keteranganSKBDN,
                    'SyaratPenyerahanSKBDN' => $request->syaratPenyerahanSKBDN,
                    'JnsFakturPjk' => $request->faktur_pjk,
                    'StatusSP' => $statusSesudah,
                    'UserUpdate' => $user,
                    'TglUpdate' => now(),
                ]);

                if ($updatedHeader < 1) {
                    throw new \Exception('Gagal memperbarui header Surat Pesanan.');
                }
            }

            // ==========================================
            // UPDATE / INSERT DETAIL SESUAI COUNTER REV
            // ==========================================

            // Kolom identity/computed/rowversion detail tidak boleh disalin
            // ketika membuat baris detail revisi.
            $kolomNonInsertDetail = [];
            if ($isRevision) {
                $kolomNonInsertDetail = $conn->select("
                    SELECT c.name
                    FROM sys.columns AS c
                    INNER JOIN sys.tables AS t ON c.object_id = t.object_id
                    WHERE t.name = 'T_DetailPesanan'
                      AND (c.is_identity = 1 OR c.is_computed = 1 OR c.system_type_id = 189)
                ");
            }

            for ($i = 0; $i < $jumlah; $i++) {
                $idPesanan = $id_pesanan[$i] ?? null;
                $statusLunasInput = strtoupper(trim((string) ($Lunas[$i] ?? '')));
                $nilaiLunasBaru = ($statusLunasInput === 'Y') ? 'Y' : null;

                $dataDetail = [
                    'IDBarang' => $KodeBarang[$i],
                    'KodeBarang' => $KodeBarang[$i],
                    'IDJnsBarang' => $IdJnsBarang[$i],
                    'Qty' => $Qty[$i],
                    'Satuan' => $Satuan[$i],
                    'HargaSatuan' => $HargaSatuan[$i],
                    'Discount' => 0,
                    'UraianPesanan' => $UraianPesanan[$i] ?? null,
                    'TglRencanaKirim' => $TglRencanaKirim[$i],
                    'Lunas' => $nilaiLunasBaru,
                    'PPN' => $ppn[$i],
                    'INDEX_KARUNG' => $ikarung[$i] ?? 0,
                    'HARGA_KARUNG' => $hkarung[$i] ?? 0,
                    'INDEX_INNER' => $iinner[$i] ?? 0,
                    'HARGA_INNER' => $hinner[$i] ?? 0,
                    'INDEX_LAMI' => $ilami[$i] ?? 0,
                    'HARGA_LAMI' => $hlami[$i] ?? 0,
                    'INDEX_OPP' => $iopp[$i] ?? 0,
                    'HARGA_OPP' => $hopp[$i] ?? 0,
                    'INDEX_KERTAS' => $ikertas[$i] ?? 0,
                    'HARGA_KERTAS' => $hkertas[$i] ?? 0,
                    'HARGA_LAIN2' => $hlain[$i] ?? 0,
                    'HARGA_TOTAL' => $htotal[$i] ?? 0,
                ];

                // Status 3/4/NULL: insert semua detail pada CounterRev baru.
                if ($isRevision) {
                    $detailBaru = [];

                    // Detail lama: salin seluruh kolom dari versi yang dibuka
                    // supaya kolom lain (misalnya data berat/pengiriman) tetap terjaga.
                    if (!empty($idPesanan)) {
                        $detailSumber = $conn->table('T_DetailPesanan')
                            ->where('IDPesanan', $idPesanan)
                            ->where('IDSuratPesanan', $noSP)
                            ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRevSource])
                            ->first();

                        if (!$detailSumber) {
                            throw new \Exception(
                                'Detail pesanan ID ' . $idPesanan .
                                ' tidak ditemukan pada CounterRev sumber.'
                            );
                        }

                        $detailBaru = (array) $detailSumber;

                        foreach ($kolomNonInsertDetail as $kolom) {
                            unset($detailBaru[$kolom->name]);
                        }

                        unset($detailBaru['IDPesanan']);

                        if ($statusLunasInput !== 'Y') {
                            $dataDetail['Lunas'] = $detailSumber->Lunas;
                        }
                    }

                    $dataDetailBaru = array_merge(
                        $detailBaru,
                        $dataDetail,
                        [
                            'IDSuratPesanan' => $noSP,
                            'CounterRev' => $counterRevTarget,
                            'SaldoAwal' => $detailBaru['SaldoAwal'] ?? 0,
                            'KeteranganLunas' => $detailBaru['KeteranganLunas'] ?? null,
                            'Indek' => $detailBaru['Indek'] ?? 0,
                            'KodeHS' => $detailBaru['KodeHS'] ?? null,
                        ]
                    );

                    $conn->table('T_DetailPesanan')->insert($dataDetailBaru);
                    continue;
                }

                // Status 1/2: update detail lama pada CounterRev yang sama.
                if (empty($idPesanan)) {
                    // Detail baru pada draft/submitted juga harus diberi CounterRev
                    // secara eksplisit, bukan mengandalkan default Stored Procedure.
                    $conn->table('T_DetailPesanan')->insert(array_merge(
                        $dataDetail,
                        [
                            'IDSuratPesanan' => $noSP,
                            'CounterRev' => $counterRevTarget,
                            'SaldoAwal' => 0,
                            'KeteranganLunas' => null,
                            'Indek' => 0,
                            'KodeHS' => null,
                        ]
                    ));
                    continue;
                }

                $detailLama = $conn->table('T_DetailPesanan')
                    ->where('IDPesanan', $idPesanan)
                    ->where('IDSuratPesanan', $noSP)
                    ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRevTarget])
                    ->first();

                if (!$detailLama) {
                    throw new \Exception(
                        'Detail pesanan ID ' . $idPesanan .
                        ' tidak ditemukan pada CounterRev aktif.'
                    );
                }

                if ($statusLunasInput !== 'Y') {
                    $dataDetail['Lunas'] = $detailLama->Lunas;
                }

                $dataDetail['CounterRev'] = $counterRevTarget;

                $updatedDetail = $conn->table('T_DetailPesanan')
                    ->where('IDPesanan', $idPesanan)
                    ->where('IDSuratPesanan', $noSP)
                    ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRevTarget])
                    ->update($dataDetail);

                if ($updatedDetail < 1) {
                    throw new \Exception(
                        'Gagal memperbarui detail pesanan ID ' . $idPesanan . '.'
                    );
                }
            }

            // ==========================================
            // UPDATE BERAT STANDAR KE CONN PURCHASE
            // ==========================================

            $connPurchase = DB::connection('ConnPurchase');

            for ($i = 0; $i < $jumlah; $i++) {

                $connPurchase->statement(
                    'EXEC SP_5409_SLS_UPDATE_BS
                        @KodeBarang = ?,
                        @bkarung = ?,
                        @binner = ?,
                        @blami = ?,
                        @bopp = ?,
                        @bkertas = ?,
                        @BeratStandart = ?,
                        @bkarung2 = ?,
                        @binner2 = ?,
                        @bopp2 = ?,
                        @blami2 = ?,
                        @bkertas2 = ?,
                        @bs2 = ?,
                        @UserId = ?',
                    [
                        // Kode Barang
                        $KodeBarang[$i],

                        // Berat Standard (Gram)
                        $bkarung[$i] ?? 0,
                        $binner[$i] ?? 0,
                        $blami[$i] ?? 0,
                        $bopp[$i] ?? 0,
                        $bkertas[$i] ?? 0,
                        $BeratStandart[$i] ?? 0,

                        // Berat Standard (MTR)
                        $bkarung2[$i] ?? 0,
                        $binner2[$i] ?? 0,
                        $bopp2[$i] ?? 0,
                        $blami2[$i] ?? 0,
                        $bkertas2[$i] ?? 0,
                        $bs2[$i] ?? 0,

                        // User Login
                        $user
                    ]
                );
            }

            // ==========================================
            // KELOLA DOKUMENTASI LAMA DAN BARU
            // ==========================================

            // Ambil dokumentasi lama dari header SP yang sudah dikunci
            $dokumentasiLamaRaw = (string) ($sp->Dokumentasi ?? '');

            // Ambil index dokumentasi yang dipilih untuk dihapus
            $hapusIndex = $request->input(
                'dokumentasiLamaHapus',
                []
            );

            $hapusIndex = array_values(
                array_unique(
                    array_map('intval', $hapusIndex)
                )
            );

            // ==========================================
            // VALIDASI STATUS PENGHAPUSAN
            // ==========================================

            if (
                !empty($hapusIndex) &&
                !in_array($statusSebelum, [1, 2], true)
            ) {
                throw new \Exception(
                    'Dokumentasi hanya dapat dihapus pada SP berstatus SAVED atau SUBMIT.'
                );
            }

            // ==========================================
            // AMBIL DOKUMENTASI LAMA
            // ==========================================

            $dokumentasiLama = [];

            if (!empty($dokumentasiLamaRaw)) {

                preg_match_all(
                    '/data:[^,]+;base64,[A-Za-z0-9+\/=\r\n]+/i',
                    $dokumentasiLamaRaw,
                    $matches
                );

                $dokumentasiLama = $matches[0] ?? [];
            }

            // ==========================================
            // VALIDASI INDEX DOKUMENTASI
            // ==========================================

            foreach ($hapusIndex as $index) {

                if (!array_key_exists($index, $dokumentasiLama)) {

                    throw new \Exception(
                        'Dokumentasi yang ingin dihapus tidak ditemukan.'
                    );

                }

            }

            // ==========================================
            // FILTER DOKUMENTASI YANG DIPERTAHANKAN
            // ==========================================

            if (!empty($hapusIndex)) {

                $dokumentasiTersisa = [];

                foreach ($dokumentasiLama as $index => $file) {

                    if (!in_array($index, $hapusIndex, true)) {

                        $dokumentasiTersisa[] = $file;

                    }

                }

            } else {

                // Pertahankan seluruh dokumentasi lama
                $dokumentasiTersisa = !empty($dokumentasiLamaRaw)
                    ? [$dokumentasiLamaRaw]
                    : [];

            }

            // ==========================================
            // KONVERSI DOKUMENTASI BARU
            // ==========================================

            $dokumentasiBaru = [];

            if ($request->hasFile('dokumentasi')) {

                foreach ($request->file('dokumentasi') as $file) {

                    $mime = $file->getMimeType();

                    $dokumentasiBaru[] =
                        'data:' . $mime .
                        ';base64,' .
                        base64_encode(
                            file_get_contents($file->getRealPath())
                        );

                }

            }

            // ==========================================
            // GABUNGKAN DOKUMENTASI
            // ==========================================

            $semuaDokumentasi = array_merge(
                $dokumentasiTersisa,
                $dokumentasiBaru
            );

            // ==========================================
            // UPDATE DATABASE
            // ==========================================

            if (
                !empty($hapusIndex) ||
                $request->hasFile('dokumentasi')
            ) {

                $nilaiDokumentasi = !empty($semuaDokumentasi)
                    ? implode(',', $semuaDokumentasi)
                    : null;

                $conn->table('T_HeaderPesanan')
                    ->where('IDSuratPesanan', $noSP)
                    ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRevTarget])
                    ->whereNull('Deleted')
                    ->update([
                        'Dokumentasi' => $nilaiDokumentasi
                    ]);

            }

            // ==========================================
            // KELOLA DOKUMENTASI PRODUKSI LAMA DAN BARU
            // ==========================================

            // Ambil dokumentasi Produksi lama
            // dari header SP yang sudah dikunci

            $dokumentasiProduksiLamaRaw =
                (string) ($sp->DokumentasiProduksi ?? '');


            // ==========================================
            // AMBIL INDEX FILE YANG DIHAPUS
            // ==========================================

            $hapusIndexProduksi = $request->input(
                'dokumentasiProduksiLamaHapus',
                []
            );

            $hapusIndexProduksi = array_values(
                array_unique(
                    array_map('intval', $hapusIndexProduksi)
                )
            );


            // ==========================================
            // VALIDASI STATUS PENGHAPUSAN
            // ==========================================

            if (
                !empty($hapusIndexProduksi) &&
                !in_array($statusSebelum, [1, 2], true)
            ) {

                throw new \Exception(
                    'Dokumentasi Produksi hanya dapat dihapus pada SP berstatus SAVED atau SUBMIT.'
                );

            }


            // ==========================================
            // AMBIL DAFTAR DOKUMENTASI PRODUKSI LAMA
            // ==========================================

            $dokumentasiProduksiLama = [];

            if (!empty($dokumentasiProduksiLamaRaw)) {

                preg_match_all(
                    '/data:[^,]+;base64,[A-Za-z0-9+\/=\r\n]+/i',
                    $dokumentasiProduksiLamaRaw,
                    $matchesProduksi
                );

                $dokumentasiProduksiLama =
                    $matchesProduksi[0] ?? [];

            }


            // ==========================================
            // VALIDASI INDEX FILE YANG DIHAPUS
            // ==========================================

            foreach ($hapusIndexProduksi as $index) {

                if (!array_key_exists(
                    $index,
                    $dokumentasiProduksiLama
                )) {

                    throw new \Exception(
                        'Dokumentasi Produksi yang ingin dihapus tidak ditemukan.'
                    );

                }

            }


            // ==========================================
            // FILTER DOKUMENTASI PRODUKSI YANG DIPERTAHANKAN
            // ==========================================

            if (!empty($hapusIndexProduksi)) {

                $dokumentasiProduksiTersisa = [];

                foreach ($dokumentasiProduksiLama as $index => $file) {

                    if (!in_array($index, $hapusIndexProduksi, true)) {

                        $dokumentasiProduksiTersisa[] = $file;

                    }

                }

            } else {

                // Pertahankan seluruh dokumentasi Produksi lama

                $dokumentasiProduksiTersisa =
                    !empty($dokumentasiProduksiLamaRaw)
                        ? [$dokumentasiProduksiLamaRaw]
                        : [];

            }


            // ==========================================
            // KONVERSI DOKUMENTASI PRODUKSI BARU
            // ==========================================

            $dokumentasiProduksiBaru = [];

            if ($request->hasFile('dokumentasiProduksi')) {

                foreach ($request->file('dokumentasiProduksi') as $file) {

                    $dokumentasiProduksiBaru[] =
                        'data:' . $file->getMimeType() .
                        ';base64,' .
                        base64_encode(
                            file_get_contents($file->getRealPath())
                        );

                }

            }


            // ==========================================
            // GABUNGKAN DOKUMENTASI PRODUKSI
            // ==========================================

            $semuaDokumentasiProduksi = array_merge(
                $dokumentasiProduksiTersisa,
                $dokumentasiProduksiBaru
            );


            // ==========================================
            // UPDATE DATABASE
            // ==========================================

            if (
                !empty($hapusIndexProduksi) ||
                $request->hasFile('dokumentasiProduksi')
            ) {

                $nilaiDokumentasiProduksi =
                    !empty($semuaDokumentasiProduksi)
                        ? implode(',', $semuaDokumentasiProduksi)
                        : null;

                $conn->table('T_HeaderPesanan')
                    ->where('IDSuratPesanan', $noSP)
                    ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRevTarget])
                    ->whereNull('Deleted')
                    ->update([
                        'DokumentasiProduksi' => $nilaiDokumentasiProduksi
                    ]);

            }

            // StatusSP sudah ditetapkan saat INSERT revisi atau UPDATE header.

            // ==========================================
            // COMMIT TRANSACTION
            // ==========================================

            $conn->commit();

            if ($isRevision) {
                $pesanSukses = ($aksiSP === 2)
                    ? 'Penyesuaian Surat Pesanan ' . $noSP .
                        ' berhasil disubmit sebagai revisi ke-' . $counterRevTarget . '.'
                    : 'Penyesuaian Surat Pesanan ' . $noSP .
                        ' berhasil disimpan sebagai draft revisi ke-' . $counterRevTarget . '.';
            } elseif ($statusSebelum === 2) {
                $pesanSukses = 'Surat Pesanan ' . $noSP .
                    ' berhasil diperbarui. Status tetap SUBMITTED.';
            } elseif ($statusSesudah === 2) {
                $pesanSukses = 'Surat Pesanan ' . $noSP . ' berhasil disubmit.';
            } else {
                $pesanSukses = 'Surat Pesanan ' . $noSP . ' berhasil disimpan.';
            }

            return response()->json([
                'success' => true,
                'message' => $pesanSukses,
                'IDSuratPesanan' => $noSP,
                'CounterRev' => $counterRevTarget,
                'StatusSP' => $statusSesudah,
                'RevisiBaru' => $isRevision,
            ]);

        } catch (\Throwable $e) {

            if ($conn->transactionLevel() > 0) {
                $conn->rollBack();
            }

            Log::error('SUBMIT DRAFT SP ERROR', [
                'IDSuratPesanan' => $noSP,
                'message' => $e->getMessage(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function hitungUkuranBase64($data)
    {
        if (empty($data)) {
            return 0;
        }

        preg_match_all(
            '/data:(.*?);base64,([A-Za-z0-9+\/=\r\n]+)/',
            $data,
            $matches,
            PREG_SET_ORDER
        );

        $totalUkuran = 0;

        foreach ($matches as $match) {
            $decoded = base64_decode($match[2], true);

            if ($decoded !== false) {
                $totalUkuran += strlen($decoded);
            }
        }

        return $totalUkuran;
    }

    public function previewInfo(Request $request)
    {
        $validated = $request->validate([
            'id_customer' => 'required|string|max:100',
            'id_sales' => 'nullable|string|max:100',
        ]);

        try {
            $idCustomerRaw = trim((string) $validated['id_customer']);

            if (strpos($idCustomerRaw, '-') !== false) {
                $parts = explode('-', $idCustomerRaw, 2);
                $idCustomer = trim($parts[1]);
            } else {
                $idCustomer = $idCustomerRaw;
            }

            // Hilangkan whitespace, tetapi pertahankan angka 0 di depan.
            $idCustomer = preg_replace('/\s+/', '', $idCustomer);
            $idSales = trim((string) ($validated['id_sales'] ?? ''));

            $customer = DB::connection('ConnSales')
                ->table('T_Customer')
                ->select([
                    'IDCust',
                    'JnsCust',
                    'NamaCust',
                    'Alamat',
                    'AlamatKirim',
                ])
                ->where('IDCust', $idCustomer)
                ->first();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data Customer tidak ditemukan. IDCust: ' . $idCustomer,
                ], 404);
            }

            $namaSales = '';
            $fotoTtd = null;

            if ($idSales !== '') {
                $salesData = DB::connection('ConnSales')
                    ->table('T_Sales')
                    ->select([
                        'IDSales',
                        'NamaSales',
                        'ID_User',
                    ])
                    ->where('IDSales', $idSales)
                    ->first();

                if ($salesData) {
                    $namaSales = $salesData->NamaSales ?? '';

                    if (!empty($salesData->ID_User)) {
                        $salesUser = DB::connection('ConnEDP')
                            ->table('UserMaster')
                            ->select([
                                'NomorUser',
                                'NamaUser',
                                'FotoTtd',
                            ])
                            ->whereRaw(
                                "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?",
                                [
                                    trim((string) $salesData->ID_User)
                                ]
                            )
                            ->first();

                        if ($salesUser && !empty($salesUser->FotoTtd)) {
                            $fotoTtd = trim((string) $salesUser->FotoTtd);

                            if (
                                !preg_match(
                                    '/^data:image\/(jpeg|jpg|png|gif|webp);base64,/i',
                                    $fotoTtd
                                )
                            ) {
                                $base64 = preg_replace(
                                    '/\s+/',
                                    '',
                                    $fotoTtd
                                );
                                $decoded = base64_decode(
                                    $base64,
                                    true
                                );

                                if ($decoded !== false) {

                                    $finfo = new \finfo(
                                        FILEINFO_MIME_TYPE
                                    );
                                    $mime = $finfo->buffer($decoded);
                                    $allowedMime = [
                                        'image/jpeg',
                                        'image/png',
                                        'image/gif',
                                        'image/webp',
                                    ];

                                    if (in_array($mime, $allowedMime, true)) {

                                        $fotoTtd = 'data:' .
                                            $mime .
                                            ';base64,' .
                                            base64_encode($decoded);

                                    } else {

                                        $fotoTtd = null;
                                    }

                                } else {

                                    $fotoTtd = null;
                                }
                            }
                        }
                    }
                }
            }

            // ==========================================
            // RESPONSE JSON
            // ==========================================

            return response()->json([
                'success' => true,
                'customer' => [
                    'IDCust' => $customer->IDCust,
                    'JnsCust' => $customer->JnsCust,
                    'NamaCust' => $customer->NamaCust,
                    'Alamat' => $customer->Alamat,
                    'AlamatKirim' => $customer->AlamatKirim,
                ],
                'sales' => [
                    'NamaSales' => $namaSales,
                    'FotoTtd' => $fotoTtd,
                ],
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil informasi Customer dan Sales.',
            ], 500);
        }
    }




}
