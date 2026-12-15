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
            // ->whereNull('T_HeaderPesanan.Deleted');

        if ((string) $status === '4') {

            // Status ACC Direktur:
            // tampilkan StatusSP = 4 dan StatusSP NULL
            $baseQuery->where(function ($query) {
                $query->where('T_HeaderPesanan.StatusSP', 4)
                    ->orWhereNull('T_HeaderPesanan.StatusSP');
            });

        } elseif (in_array((string) $status, ['1', '2', '3', '5'], true)) {

            // Status lainnya tetap menggunakan filter masing-masing
            $baseQuery->where(
                'T_HeaderPesanan.StatusSP',
                '=',
                (int) $status
            );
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

            if ($statusSP === 1 || $statusSP === 2) {
                $penyesuaianButton = "
                    <button
                        type=\"button\"
                        class=\"btn btn-sm btn-info\"
                        id=\"btn_penyesuaian\"
                        style=\"width: 110px\"
                        data-nosp=\"" . $no_spValue . "\">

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
                    number_format(
                        $totalDokumentasiBaru / 1024 / 1024,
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

        $idSuratPesanan = trim(
            (string) $idSuratPesanan
        );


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

            $results = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                // ->whereNull('Deleted')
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
                    'Dokumentasi',
                ])
                ->get();

            return response()->json($results);
        } else if ($id == 'CopyDetails') {

            $no_sp = $request->query('no_sp');

            // Cek Status SP
            $statusSP = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->value('StatusSP');


            if (in_array((int) $statusSP, [1, 5], true)) {
                $results = DB::connection('ConnSales')
                    ->table('T_DetailPesanan')
                    ->join(DB::raw('PURCHASE.dbo.Y_BARANG AS YB'),'YB.KD_BRG','=','T_DetailPesanan.IDBarang')
                    ->join(DB::raw('VW_PRG_5409_BERAT_STD AS BRT'),'BRT.KD_BRG','=','YB.KD_BRG')
                    ->leftJoin('T_JnsBrg','T_DetailPesanan.IDJnsBarang','=','T_JnsBrg.IDJnsBrg')
                    ->join('T_HeaderPesanan','T_DetailPesanan.IDSuratPesanan','=','T_HeaderPesanan.IDSuratPesanan')
                    ->leftJoin('T_Sales','T_HeaderPesanan.IDSales','=','T_Sales.IDSales')
                    ->leftJoin('T_MataUang','T_HeaderPesanan.IDMataUang','=','T_MataUang.IDMataUang')
                    ->leftJoin('T_Billing','T_HeaderPesanan.IDBill','=','T_Billing.IDBill')
                    ->leftJoin('T_JnsBayar','T_HeaderPesanan.IDPembayaran','=','T_JnsBayar.IdPembayaran')
                    ->leftJoin('T_Customer','T_HeaderPesanan.IDCust','=','T_Customer.IDCust')
                    ->where('T_HeaderPesanan.IDSuratPesanan',$no_sp)
                    ->when((int) $statusSP !== 5, function ($query) {
                        $query->whereNull('T_HeaderPesanan.Deleted');
                    })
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

                return datatables($results)->make(true);
            }

            $results = DB::connection('ConnSales')->select(
                'exec SP_1486_SLS_LIST_SESUAI_SP @IDSURATPESANAN = ?, @Kode = ?',
                [$no_sp, 2]
            );

            $response = [];

            foreach ($results as $row) {

                $response[] = [
                    'IDSuratPesanan' => $row->IDSuratPesanan,
                    'Tgl_Pesan' => $row->Tgl_Pesan,
                    'IDCust' => $row->IDCust,
                    'NamaCust' => $row->NamaCust,
                    'NO_PO' => $row->NO_PO,
                    'Tgl_PO' => $row->Tgl_PO,
                    'IDPembayaran' => $row->IDPembayaran,
                    'NamaPembayaran' => $row->NamaPembayaran,
                    'IDBill' => $row->IDBill,
                    'NamaBill' => $row->NamaBill,
                    'IDSales' => $row->IDSales,
                    'NamaSales' => $row->NamaSales,
                    'IDMataUang' => $row->IDMataUang,
                    'MataUang' => $row->MataUang,
                    'TglInput' => $row->TglInput,
                    'AccManager' => $row->AccManager,
                    'TglAccManager' => $row->TglAccManager,

                    'IDPesanan' => $row->IDPesanan,
                    'IDBarang' => $row->IDBarang,
                    'IDJnsBarang' => $row->IDJnsBarang,
                    'NamaJnsBrg' => $row->NamaJnsBrg,
                    'Qty' => $row->Qty,
                    'Satuan' => $row->Satuan,
                    'HargaSatuan' => $row->HargaSatuan,
                    'Discount' => $row->Discount,
                    'UraianPesanan' => $row->UraianPesanan,
                    'TglRencanaKirim' => $row->TglRencanaKirim,
                    'Lunas' => $row->Lunas,
                    'TerKirim' => $row->TerKirim,
                    'SaldoAwal' => $row->SaldoAwal,
                    'PPN' => $row->PPN,
                    'namabarang' => $row->namabarang,
                    'KodeHS' => $row->KodeHS,

                    'HARGA_KARUNG' => $row->HARGA_KARUNG,
                    'HARGA_INNER' => $row->HARGA_INNER,
                    'HARGA_LAMI' => $row->HARGA_LAMI,
                    'HARGA_OPP' => $row->HARGA_OPP,
                    'HARGA_KERTAS' => $row->HARGA_KERTAS,
                    'HARGA_LAIN2' => $row->HARGA_LAIN2,
                    'HARGA_TOTAL' => $row->HARGA_TOTAL,

                    'BERAT_KARUNG' => $row->BERAT_KARUNG,
                    'BERAT_KARUNG3' => $row->BERAT_KARUNG3,
                    'BERAT_INNER' => $row->BERAT_INNER,
                    'BERAT_INNER3' => $row->BERAT_INNER3,
                    'BERAT_LAMI' => $row->BERAT_LAMI,
                    'BERAT_LAMI3' => $row->BERAT_LAMI3,
                    'BERAT_OPP' => $row->BERAT_OPP,
                    'BERAT_OPP3' => $row->BERAT_OPP3,
                    'BERAT_CONDUCTIVE' => $row->BERAT_CONDUCTIVE,
                    'BERAT_KERTAS3' => $row->BERAT_KERTAS3,
                    'BERAT_TOTAL' => $row->BERAT_TOTAL,
                    'BERAT_TOTAL3' => $row->BERAT_TOTAL3,

                    'INDEX_KARUNG' => $row->INDEX_KARUNG,
                    'INDEX_INNER' => $row->INDEX_INNER,
                    'INDEX_LAMI' => $row->INDEX_LAMI,
                    'INDEX_OPP' => $row->INDEX_OPP,
                    'INDEX_KERTAS' => $row->INDEX_KERTAS,

                    'Informasi' => $row->Informasi,
                ];
            }

            return datatables($response)->make(true);
        } else if ($id == 'PelunasanSP') {
            $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
            return view('Sales.Transaksi.SuratPesanan.PelunasanSuratPesanan', compact('access'));
        } else if ($id == 'getDataPelunasanSP') {
            $data = DB::connection('ConnSales')->select('exec SP_4384_SLS_PELUNASANSP @XKode = 1');
            return datatables($data)->make(true);
        } else if ($id == 'prosesLunasSP') {
            try {
                $idPesananString = $request->input('idPesananString');
                $user = Auth::user()->NomorUser;
                // dd($idPesananString);
                if (empty($idPesananString)) {
                    return response()->json([
                        'error' => 'Tidak ada item yang dipilih untuk diproses.',
                    ]);
                }

                // Eksekusi sekali dengan semua ID dalam satu string
                DB::connection('ConnSales')->statement('exec SP_4384_SLS_PELUNASANSP @XKode = ?, @XIdPesananList = ?, @XNomorUser = ?', [3, $idPesananString, trim($user)]);

                return response()->json([
                    'message' => 'Proses Lunas SP Selesai!!',
                ]);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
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

            // Status Lunas
            'barang7'   => 'nullable|array',

            // Dokumentasi
            'dokumentasi' => 'nullable|array',
            'dokumentasi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
        ]);

        $connSales = DB::connection('ConnSales');
        $connPurchase = DB::connection('ConnPurchase');

        $UraianPesanan = null;
        $user = Auth::user()->NomorUser;

        // ==========================================
        // DATA HEADER
        // ==========================================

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

        // ==========================================
        // DATA DETAIL PESANAN
        // ==========================================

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
        ]);

        $noSP = trim($request->no_spText);

        $conn = DB::connection('ConnSales');

        try {
            $conn->beginTransaction();
            $user = Auth::user()->NomorUser;

            // ==========================================
            // CEK HEADER SP YANG SEDANG DIBUKA
            // ==========================================

            $sp = $conn->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $noSP)
                ->lockForUpdate()
                ->first();

            if (!$sp) {
                $conn->rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Surat Pesanan tidak ditemukan.'
                ], 404);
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
            // TENTUKAN STATUS SETELAH SUBMIT
            // ==========================================
           $aksiSP = (int) $request->input('statusSP');

            $statusSesudah = $statusSebelum;

            // SUBMIT:
            // Jika sebelumnya SAVED (1), ubah menjadi SUBMIT (2).

            if ($aksiSP === 2 && $statusSebelum === 1) {
                $statusSesudah = 2;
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
            // UPDATE HEADER SP YANG SAMA
            // ==========================================

            $conn->statement(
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
                    @KetSKBDN = ?,
                    @SyaratPenyerahanSKBDN = ?,
                    @JnsFakturPjk = ?',
                [
                    2,
                    $noSP,
                    $request->jenis_sp,
                    $request->tgl_pesan,
                    $request->list_customer,
                    $request->no_po ?? '',
                    $request->tgl_po,
                    $request->no_pi ?? '',
                    $request->jenis_bayar,
                    $request->list_sales,
                    $request->mata_uang,
                    $request->syarat_bayar ?? 0,
                    $user,
                    $request->keterangan,
                    $request->keteranganSKBDN,
                    $request->syaratPenyerahanSKBDN,
                    $request->faktur_pjk
                ]
            );

            // ==========================================
            // UPDATE / INSERT DETAIL PESANAN
            // ==========================================

            for ($i = 0; $i < $jumlah; $i++) {
                $idPesanan = $id_pesanan[$i] ?? null;

                // ======================================
                // AMBIL STATUS LUNAS DARI FORM
                // ======================================
                $statusLunasInput = strtoupper(
                    trim((string) ($Lunas[$i] ?? ''))
                );

                // ======================================
                // DETAIL LAMA
                // ======================================
                if (!empty($idPesanan)) {
                    // Pastikan detail merupakan milik SP yang dibuka.
                    $detailLama = $conn->table('T_DetailPesanan')
                        ->where('IDPesanan', $idPesanan)
                        ->where('IDSuratPesanan', $noSP)
                        ->first();

                    if (!$detailLama) {
                        throw new \Exception(
                            'Detail pesanan ID ' . $idPesanan .
                            ' tidak ditemukan pada SP ' . $noSP . '.'
                        );
                    }

                    // Jika input Y, gunakan Y.
                    // Jika kosong/N, pertahankan status sebelumnya.
                    $nilaiLunas = ($statusLunasInput === 'Y')
                        ? 'Y'
                        : $detailLama->Lunas;

                    $conn->statement(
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
                            4,
                            $idPesanan,
                            $noSP,
                            $KodeBarang[$i],
                            $IdJnsBarang[$i],
                            $Qty[$i],
                            $Satuan[$i],
                            $HargaSatuan[$i],
                            0.0,
                            null,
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
                    if ($statusLunasInput === 'Y') {
                        $conn->table('T_DetailPesanan')
                            ->where('IDPesanan', $idPesanan)
                            ->where('IDSuratPesanan', $noSP)
                            ->update([
                                'Lunas' => 'Y'
                            ]);
                    }

                } else {
                    // ==================================
                    // DETAIL BARU PADA SP YANG SAMA
                    // ==================================
                    $nilaiLunasBaru = ($statusLunasInput === 'Y')
                        ? 'Y'
                        : null;

                    $conn->statement(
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
                            $noSP,
                            $KodeBarang[$i],
                            $IdJnsBarang[$i],
                            $Qty[$i],
                            $Satuan[$i],
                            $HargaSatuan[$i],
                            0.0,
                            null,
                            $TglRencanaKirim[$i],
                            $nilaiLunasBaru,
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
                }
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
                    ->update([
                        'Dokumentasi' => $nilaiDokumentasi
                    ]);

            }

            // ==========================================
            // UPDATE STATUS HEADER SP
            // ==========================================

            // Hanya status 1 yang berubah menjadi 2.
            // Status 2, 3, dan 4 tidak diubah.

            if (
                $aksiSP === 2 &&
                $statusSebelum === 1 &&
                $statusSesudah === 2
            ) {

                $updated = $conn->table('T_HeaderPesanan')
                    ->where('IDSuratPesanan', $noSP)
                    ->where('StatusSP', 1)
                    ->update([
                        'StatusSP' => 2
                    ]);

                if ($updated !== 1) {
                    throw new \Exception(
                        'Gagal mengubah status SP menjadi SUBMIT.'
                    );
                }
            }

            // ==========================================
            // COMMIT TRANSACTION
            // ==========================================

            $conn->commit();

            return response()->json([
                'success' => true,
                'message' => $aksiSP === 2
                    ? 'Surat Pesanan ' . $noSP . ' berhasil disubmit.'
                    : 'Surat Pesanan ' . $noSP . ' berhasil disimpan.',

                'IDSuratPesanan' => $noSP,
                'StatusSP' => $statusSesudah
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


}
