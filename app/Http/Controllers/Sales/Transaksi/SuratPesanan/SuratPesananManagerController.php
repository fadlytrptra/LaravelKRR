<?php

namespace App\Http\Controllers\Sales\Transaksi\SuratPesanan;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\HakAksesController;

class SuratPesananManagerController extends Controller
{

    //Display a listing of the resource.
    public function index()
    {
        $data = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->leftJoin('T_JnsSuratPesanan', 'T_HeaderPesanan.IDJnsSuratPesanan', '=', 'T_JnsSuratPesanan.IDJnsSuratPesanan')
            ->leftJoin('T_Sales','T_HeaderPesanan.IDSales','=','T_Sales.IDSales')
            ->leftJoin('T_MataUang','T_HeaderPesanan.IDMataUang','=','T_MataUang.IDMataUang')
            ->leftJoin('T_Billing','T_HeaderPesanan.IDBill','=','T_Billing.IDBill')
            ->leftJoin('T_JnsBayar','T_HeaderPesanan.IDPembayaran','=','T_JnsBayar.IdPembayaran')
            ->leftJoin('T_Customer','T_HeaderPesanan.IDCust','=','T_Customer.IDCust')
            ->where('T_HeaderPesanan.StatusSP', 2)
            ->whereNull('T_HeaderPesanan.AccManager')
            ->whereNull('T_HeaderPesanan.TglAccManager')
            ->where('T_HeaderPesanan.Aktive', 'Y')
            ->whereNull('T_HeaderPesanan.Deleted')
            ->select([
                'T_HeaderPesanan.IDSuratPesanan',
                'T_HeaderPesanan.Tgl_Pesan',
                'T_HeaderPesanan.IDCust',
                'T_Customer.NamaCust',
                'T_HeaderPesanan.NO_PO',
                'T_HeaderPesanan.Tgl_PO',
                'T_HeaderPesanan.NO_PI',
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
                'T_HeaderPesanan.SyaratBayar',
                'T_JnsSuratPesanan.JnsSuratPesanan',
                'T_HeaderPesanan.IDJnsSuratPesanan',
                'T_HeaderPesanan.Ket',
                'T_HeaderPesanan.JnsFakturPjk',
                'T_Customer.JnsCust',
                'T_HeaderPesanan.JenisHargaBarang',
                'T_HeaderPesanan.StatusSP',
                'T_HeaderPesanan.UserInput',
            ])
            ->orderBy('T_HeaderPesanan.IDSuratPesanan')
            ->get();

        $nomorSP = $data
            ->pluck('IDSuratPesanan')
            ->filter()
            ->values()
            ->toArray();

        $userInputMap = collect();

        if (!empty($nomorSP)) {
            $userInputMap = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->whereIn('IDSuratPesanan', $nomorSP)
                ->pluck('UserInput', 'IDSuratPesanan');
        }

        $nomorUserInput = $userInputMap
            ->filter()
            ->map(function ($value) {
                return trim((string) $value);
            })
            ->unique()
            ->values()
            ->toArray();

        $namaInputMap = collect();

        if (!empty($nomorUserInput)) {
            $namaInputMap = DB::connection('ConnEDP')
                ->table('UserMaster')
                ->select('NomorUser', 'NamaUser')
                ->whereIn(DB::raw("LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50))))"), $nomorUserInput)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [
                        trim((string) $item->NomorUser)
                            => $item->NamaUser
                    ];

                });
        }

        foreach ($data as $item) {
            $userInput = trim(
                (string) (
                    $userInputMap[$item->IDSuratPesanan]
                    ?? ''
                )
            );

            $item->UserInput = $userInput;
            $item->NamaInput = $namaInputMap[$userInput] ?? '-';
        }

        $dokumentasi = collect();
        if (!empty($nomorSP)) {
            $dokumentasi = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->whereIn(
                    'IDSuratPesanan',
                    $nomorSP
                )
                ->pluck(
                    'Dokumentasi',
                    'IDSuratPesanan'
                );
        }

        foreach ($data as $item) {

            $item->Dokumentasi =
                $dokumentasi[$item->IDSuratPesanan]
                ?? null;
        }

        $jenis_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP @Kode = ?', [1]);
        $list_customer = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_ALL_CUSTOMER @Kode = ?', [1]);
        $list_sales = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SALES');
        $jenis_bayar = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBAYAR');
        $jenis_brg = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBRG');
        $kategori_utama = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_KATEGORI_UTAMA');
        $list_satuan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SATUAN');
        $list_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_BLM_ACC');
        $access = (new HakAksesController)->HakAksesFiturMaster('Sales');

        return view('Sales.Transaksi.SuratPesanan.AccManager',
            compact(
                'data',
                'access',
                'jenis_sp',
                'list_customer',
                'list_sales',
                'jenis_bayar',
                'jenis_brg',
                'kategori_utama',
                'list_satuan',
                'list_sp'
            )
        );
    }

    //Show the form for creating a new resource.
    public function create()
    {
        //
    }

    //Store a newly created resource in storage.
    public function store(Request $request)
    {
        //
    }

    //Display the specified resource.
    public function show(Request $request, $id)
    {
        // $header_pesanan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_BLM_ACC @IDSURATPESANAN = ?, @Kode = ?', [$id, 1]);
        // $detail_pesanan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_DETAIL_SP @IDSURATPESANAN = ?, @Kode = ?', [$id, 5]);

        if ($id == 'Revisi') {

            $no_sp = trim((string) $request->query('no_sp', ''));

            if ($no_sp === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor SP tidak ditemukan.'
                ], 422);
            }

            $revisions = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->select([
                    'CounterRev',
                    'StatusSP',
                    'UserRevisi',
                    'TglRevisi'
                ])
                ->orderBy('CounterRev')
                ->get();

            if ($revisions->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Riwayat revisi SP tidak ditemukan.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'revisions' => $revisions,
                'latestCounterRev' => (int) $revisions->max('CounterRev')
            ]);

        } else if ($id == 'Copy') {
            $no_sp = $request->query('no_sp');
            // dd($no_sp);
            $results = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_BLM_ACC @IDSURATPESANAN = ?, @Kode = ?', [$no_sp, 1]);
            // dd($results);
            // $response = [];
            // foreach ($results as $row) {
            //     $response[] = [
            //         'Nama_Dokumen' => trim($row->Nama_Dokumen),
            //         'Id_Jenis_Dokumen' => trim($row->Id_Jenis_Dokumen),
            //     ];
            // }

            return response()->json($results);
            // return datatables($response)->make(true);
        } else if ($id == 'CopyDetails') {
            $no_sp = $request->query('no_sp');
            // dd($no_sp);
            $results = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_DETAIL_SP @IDSURATPESANAN = ?, @Kode = ?', [$no_sp, 5]);
            // dd($results);
            $response = [];
            foreach ($results as $row) {
                $response[] = [
                    'IDSuratPesanan' => $row->IDSuratPesanan,
                    'IDBarang' => $row->IDBarang,
                    'NamaBarang' => $row->NamaBarang,
                    'IDJnsBarang' => $row->IDJnsBarang,
                    'NamaJnsBrg' => $row->NamaJnsBrg,
                    'SaldoAwal' => $row->SaldoAwal,
                    'Qty' => $row->Qty,
                    'Satuan' => $row->Satuan,
                    'HargaSatuan' => $row->HargaSatuan,
                    'Discount' => $row->Discount,
                    'UraianPesanan' => $row->UraianPesanan,
                    'TglRencanaKirim' => $row->TglRencanaKirim,
                    'Lunas' => $row->Lunas,
                    'TerKirim' => $row->TerKirim,
                    'PPN' => $row->PPN,
                    'IDPesanan' => $row->IDPesanan,
                    'Indek' => $row->Indek,  // Mengganti field "Indek" sesuai dd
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
                    'BERAT_LAIN' => $row->BERAT_LAIN,  // Tambahkan field ini karena ada di dd
                    'BERAT_TOTAL' => $row->BERAT_TOTAL,
                    'BERAT_TOTAL3' => $row->BERAT_TOTAL3,
                    'INDEX_KARUNG' => $row->INDEX_KARUNG,
                    'INDEX_INNER' => $row->INDEX_INNER,
                    'INDEX_LAMI' => $row->INDEX_LAMI,
                    'INDEX_OPP' => $row->INDEX_OPP,
                    'INDEX_KERTAS' => $row->INDEX_KERTAS,
                ];
            }

            return datatables($response)->make(true);
        }

    }

    // Show the form for editing the specified resource.
    public function edit($id)
    {

    }

    //Update the specified resource in storage.
    public function update($id)
    {
        $idManager = Auth::user()->NomorUser;
        // dd($id);

        // Call the stored procedure
        DB::connection('ConnSales')->statement('exec SP_1486_SLS_ACC_SURATPESANAN @AccManager = ?, @IDSuratPesanan = ?', [$idManager, $id]);

        DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $id)
            ->where('StatusSP', 2)
            ->update([
                'StatusSP' => 3,
                'TglAccManager' => now(),
            ]);

        // Redirect to the index page
        return redirect()->back()->with('success', 'Surat Pesanan Sudah Disetujui!');
        // return redirect()->route('SuratPesananManager.index');
    }

    public function updateAll(Request $request)
    {
        $request->validate([
            'nomorSPs' => 'required|array|min:1',
            'nomorSPs.*' => 'required|string',
        ]);

        $nosp = $request->nomorSPs;
        $idManager = Auth::user()->NomorUser;

        for ($i = 0; $i < count($nosp); $i++) {

            // Ambil JenisSP
            $jenisSP = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $nosp[$i])
                ->value('JenisSP');

            DB::connection('ConnSales')->statement(
                'exec SP_1486_SLS_ACC_SURATPESANAN @AccManager = ?, @IDSuratPesanan = ?',
                [$idManager, $nosp[$i]]
            );

            // Tentukan StatusSP berdasarkan JenisSP
            $statusSP = ($jenisSP == 'L') ? 4 : 3;

            DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $nosp[$i])
                ->where('StatusSP', 2)
                ->update([
                    'StatusSP' => $statusSP,
                    'TglAccManager' => now(),
                ]);
        }

        return redirect()->back()->with(
            'success',
            'Surat Pesanan yang Dipilih Sudah Disetujui!'
        );
    }

    public function penyesuaian()
    {
        $jenis_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP @Kode = ?', [1]);
        $list_customer = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_ALL_CUSTOMER @Kode = ?', [1]);
        $list_sales = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SALES');
        $jenis_bayar = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBAYAR');
        $jenis_brg = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBRG');
        $kategori_utama = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_KATEGORI_UTAMA');
        $list_satuan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SATUAN');
        // $header_pesanan = DB::connection('sqlsrv2')->select('exec SP_1486_SLS_LIST_SP_SDH_ACC @IDSURATPESANAN = ?, @Kode = ?', [$suratPesanan, 1]);
        // $detail_pesanan = DB::connection('sqlsrv2')->select('exec SP_1486_SLS_LIST_SESUAI_SP @IDSURATPESANAN = ?, @Kode = ?', [$suratPesanan, 2]);
        $data_array = [
            $jenis_sp,
            $list_customer,
            $list_sales,
            $jenis_bayar,
            $jenis_brg,
            $kategori_utama,
            $list_satuan
        ];
        $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
        // dd($data_array);
        return view('Sales.Transaksi.SuratPesanan.Penyesuaian', compact('access', 'jenis_sp', 'list_customer', 'list_sales', 'jenis_bayar', 'jenis_brg', 'kategori_utama', 'list_satuan'));
    }

    public function getPenyesuaianSP(Request $request, $suratPesanan)
    {
        // dd($suratPesanan);
        if (strstr($suratPesanan, '.lama.')) {

            $no_spValue = str_replace('.lama.', '', $suratPesanan);

            // Ambil header SP dengan StatusSP 1, 2, 3, atau 4
            $header = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->join(
                    'T_JnsSuratPesanan',
                    'T_HeaderPesanan.IDJnsSuratPesanan',
                    '=',
                    'T_JnsSuratPesanan.IDJnsSuratPesanan'
                )
                ->leftJoin(
                    'T_DetailPesanan',
                    'T_HeaderPesanan.IDSuratPesanan',
                    '=',
                    'T_DetailPesanan.IDSuratPesanan'
                )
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
                ->where('T_HeaderPesanan.IDSuratPesanan', $no_spValue)
                ->whereIn('T_HeaderPesanan.StatusSP', [1, 2, 3, 4])
                ->whereNull('T_HeaderPesanan.Deleted')
                ->select([
                    'T_HeaderPesanan.IDSuratPesanan',
                    'T_HeaderPesanan.Tgl_Pesan',
                    'T_HeaderPesanan.IDCust',
                    'T_Customer.NamaCust',
                    'T_HeaderPesanan.NO_PO',
                    'T_HeaderPesanan.Tgl_PO',
                    'T_HeaderPesanan.NO_PI',
                    'T_HeaderPesanan.IDPembayaran',
                    'T_JnsBayar.NamaPembayaran',
                    'T_HeaderPesanan.IDBill',
                    DB::raw("'' AS NamaBill"),
                    'T_HeaderPesanan.IDSales',
                    'T_Sales.NamaSales',
                    'T_HeaderPesanan.IDMataUang',
                    'T_MataUang.MataUang',
                    'T_HeaderPesanan.TglInput',
                    'T_HeaderPesanan.AccManager',
                    'T_HeaderPesanan.TglAccManager',
                    'T_HeaderPesanan.SyaratBayar',
                    'T_HeaderPesanan.Deleted',
                    'T_DetailPesanan.TerKirim',
                    'T_HeaderPesanan.IDJnsSuratPesanan',
                    'T_JnsSuratPesanan.JnsSuratPesanan',
                    'T_HeaderPesanan.Ket',
                    'T_Customer.JnsCust',
                    'T_HeaderPesanan.JnsFakturPjk',
                    'T_HeaderPesanan.JenisHargaBarang',
                    'T_HeaderPesanan.KetSKBDN',
                    'T_HeaderPesanan.SyaratPenyerahanSKBDN',
                ])
                ->first();

            $header_pesanan = $header ? [$header] : [];

            // Ambil detail pesanan seperti sebelumnya
            $detail_pesanan = DB::connection('ConnSales')->select(
                'exec SP_1486_SLS_LIST_SESUAI_SP @IDSURATPESANAN = ?, @Kode = ?',
                [$no_spValue, 2]
            );

            if (empty($header_pesanan)) {
                abort(404, 'Data Surat Pesanan tidak ditemukan atau status tidak memenuhi syarat Penyesuaian.');
            }

            $data_array = [$header_pesanan, $detail_pesanan];

            return response()->json($data_array);
        }

        $list_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_BLM_ACC');
        $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
        if (strstr($suratPesanan, '.')) { //ekspor
            $no_spValue = str_replace('.', '/', $suratPesanan);

            $mata_uang = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_MATAUANG');
            $jenis_harga = DB::connection('ConnSales')->table('T_JenisHargaBarangEksport')->select('*')->get();
            $list_billing = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_BILLING');
            $list_customer = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_ALL_CUSTOMER @Kode = ?', [1]);
            $list_sales = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SALES');
            $jenis_brg = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBRG');
            $kelompok_utama = DB::connection('ConnInventory')->select('exec SP_1486_SLS_LIST_TYPEBARANG');
            $list_satuan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SATUAN');
            $jenis_harga = DB::connection('ConnSales')->table('T_JenisHargaBarangEksport')->select('*')->get();
            $header = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->join(
                    'T_JnsSuratPesanan',
                    'T_HeaderPesanan.IDJnsSuratPesanan',
                    '=',
                    'T_JnsSuratPesanan.IDJnsSuratPesanan'
                )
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
                ->where('T_HeaderPesanan.IDSuratPesanan', $no_spValue)
                ->where('T_HeaderPesanan.IDJnsSuratPesanan', 3)

                ->where(function ($query) {
                    $query->whereIn(
                        'T_HeaderPesanan.StatusSP',
                        [1, 2, 3, 4]
                    )->orWhereNull(
                        'T_HeaderPesanan.StatusSP'
                    );
                })

                ->whereNull('T_HeaderPesanan.Deleted')

                ->when(
                    $request->query('counterRev') !== null,
                    function ($query) use ($request) {
                        $query->whereRaw(
                            'ISNULL(T_HeaderPesanan.CounterRev, 0) = ?',
                            [(int) $request->query('counterRev')]
                        );
                    },
                    function ($query) {
                        $query->orderByRaw(
                            'ISNULL(T_HeaderPesanan.CounterRev, 0) DESC'
                        );
                    }
                )
                ->select([
                    'T_HeaderPesanan.IDSuratPesanan',
                    'T_HeaderPesanan.Tgl_Pesan',
                    'T_HeaderPesanan.CounterRev',
                    'T_HeaderPesanan.IDCust',
                    'T_Customer.NamaCust',
                    'T_HeaderPesanan.NO_PO',
                    'T_HeaderPesanan.Tgl_PO',
                    'T_HeaderPesanan.NO_PI',
                    'T_HeaderPesanan.IDPembayaran',
                    'T_JnsBayar.NamaPembayaran',
                    'T_HeaderPesanan.IDBill',
                    DB::raw("'' AS NamaBill"),
                    'T_HeaderPesanan.IDSales',
                    'T_Sales.NamaSales',
                    'T_HeaderPesanan.IDMataUang',
                    'T_MataUang.MataUang',
                    'T_HeaderPesanan.TglInput',
                    'T_HeaderPesanan.AccManager',
                    'T_HeaderPesanan.TglAccManager',
                    'T_HeaderPesanan.SyaratBayar',
                    'T_HeaderPesanan.Deleted',
                    'T_HeaderPesanan.IDJnsSuratPesanan',
                    'T_JnsSuratPesanan.JnsSuratPesanan',
                    'T_HeaderPesanan.Ket',
                    'T_Customer.JnsCust',
                    'T_HeaderPesanan.JnsFakturPjk',
                    'T_HeaderPesanan.JenisHargaBarang',
                    'T_HeaderPesanan.KetSKBDN',
                    'T_HeaderPesanan.SyaratPenyerahanSKBDN',
                ])
                ->first();

            $header_pesanan = $header ? [$header] : [];

            // Validasi header
            if (empty($header_pesanan)) {
                $headerDatabase = DB::connection('ConnSales')
                    ->table('T_HeaderPesanan')
                    ->where('IdSuratPesanan', $no_spValue)
                    ->first();

                \Log::warning('HEADER SP EKSPOR TIDAK DIKEMBALIKAN SP', [
                    'IDSuratPesanan' => $no_spValue,
                    'DataHeaderDatabase' => $headerDatabase,
                ]);

                if (!$headerDatabase) {
                    abort(404, 'Data Surat Pesanan Ekspor tidak ditemukan.');
                }

                if (empty($header_pesanan)) {
                    \Log::warning('HEADER SP EKSPOR TIDAK DITEMUKAN', [
                        'IDSuratPesanan' => $no_spValue,
                    ]);

                    abort(404, 'Data Surat Pesanan Ekspor tidak ditemukan atau StatusSP bukan 1, 2, 3, atau 4.');
                }
            }

            // Ambil detail pesanan
            $detail_pesanan = DB::connection('ConnSales')->select(
                'exec SP_1486_SLS_LIST_SESUAI_SP
                    @IDSURATPESANAN = ?,
                    @Kode = ?',
                [$no_spValue, 3]
            );

            // Pastikan detail tersedia
            if (empty($detail_pesanan)) {
                \Log::warning('DETAIL SP EKSPOR KOSONG', [
                    'IDSuratPesanan' => $no_spValue
                ]);
            }

            // =====================================================
            // AMBIL COUNTER REV HEADER TERBARU
            // =====================================================

            $conn = DB::connection('ConnSales');

            $counterRev = $conn
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_spValue)
                ->max(DB::raw('ISNULL(CounterRev, 0)'));

            $counterRev = (int) ($counterRev ?? 0);


            // =====================================================
            // AMBIL DOKUMENTASI SESUAI COUNTER REV
            // =====================================================

            $headerDokumentasi = $conn
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_spValue)
                ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRev])
                ->select(
                    'Dokumentasi',
                    'DokumentasiProduksi'
                )
                ->first();


            // =====================================================
            // FUNGSI MEMECAH DATA URI BASE64
            // =====================================================

            $pecahDokumentasi = function ($raw) {

                if (empty($raw)) {
                    return [];
                }

                $raw = trim((string) $raw);

                // Data URI: setiap file memiliki koma setelah base64.
                preg_match_all(
                    '/data:[^,]+;base64,[A-Za-z0-9+\/=\r\n]+/i',
                    $raw,
                    $matches
                );

                if (!empty($matches[0])) {
                    return array_values(
                        array_filter(
                            array_map('trim', $matches[0])
                        )
                    );
                }

                // Fallback jika data tersimpan sebagai Base64 mentah.
                return array_values(
                    array_filter(
                        array_map('trim', explode(',', $raw))
                    )
                );
            };


            // =====================================================
            // DOKUMENTASI SALES
            // =====================================================

            $dokumentasiArray = $pecahDokumentasi(
                $headerDokumentasi->Dokumentasi ?? null
            );


            // =====================================================
            // DOKUMENTASI PRODUKSI
            // =====================================================

            $dokumentasiProduksiArray = $pecahDokumentasi(
                $headerDokumentasi->DokumentasiProduksi ?? null
            );


            // DEBUG SEMENTARA
            \Log::info('PENYESUAIAN EKSPOR DOKUMENTASI', [
                'IDSuratPesanan' => $no_spValue,
                'CounterRev' => $counterRev,
                'JumlahDokumentasiSales' => count($dokumentasiArray),
                'JumlahDokumentasiProduksi' => count($dokumentasiProduksiArray),
            ]);

            // ==========================================
            // NORMALISASI KETERANGAN HEADER EKSPOR
            // Selalu sediakan 7 bagian
            // ==========================================

            $ket = (string) ($header_pesanan[0]->Ket ?? '');

            $ketParts = explode('|', $ket);

            // Pastikan tersedia indeks 0 sampai 6
            $ketParts = array_pad($ketParts, 7, '');

            // Rapikan spasi setiap bagian
            $ketParts = array_map('trim', $ketParts);

            // Gabungkan kembali
            $header_pesanan[0]->Ket = implode(' | ', $ketParts);
            // dd($header_pesanan,$detail_pesanan, explode(' | ', $header_pesanan[0]->Ket)[5]);
            return view(
                'Sales.Transaksi.SuratPesanan.PenyesuaianEkspor',
                compact(
                    'access',
                    'mata_uang',
                    'list_customer',
                    'list_sales',
                    'jenis_brg',
                    'kelompok_utama',
                    'list_satuan',
                    'list_sp',
                    'jenis_harga',
                    'list_billing',
                    'header_pesanan',
                    'detail_pesanan',
                    'jenis_harga',
                    'dokumentasiArray',
                    'dokumentasiProduksiArray'
                )
            );
        } else { //lokal
            $no_spValue = $suratPesanan;

            $jenis_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP @Kode = ?', [1]);
            $list_customer = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_ALL_CUSTOMER @Kode = ?', [1]);
            $list_sales = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SALES');
            $jenis_bayar = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBAYAR');
            $jenis_brg = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBRG');
            $kategori_utama = DB::connection('ConnPurchase')->select('exec SP_1273_PRG_KATEGORI_UTAMA');
            $list_satuan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SATUAN');

            $header_pesanan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_SDH_ACC @IDSURATPESANAN = ?, @Kode = ?', [$no_spValue, 1]);
            $detail_pesanan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SESUAI_SP @IDSURATPESANAN = ?, @Kode = ?', [$no_spValue, 2]);
            // dd($header_pesanan);
            return view(
                'Sales.Transaksi.SuratPesanan.PenyesuaianLokal',
                compact(
                    'access',
                    'jenis_sp',
                    'list_customer',
                    'list_sales',
                    'jenis_bayar',
                    'jenis_brg',
                    'kategori_utama',
                    'list_satuan',
                    'list_sp',
                    'header_pesanan',
                    'detail_pesanan'
                )
            );
        }
    }

    public function koreksiPenyesuaianSP(Request $request)
    {
        $request->validate([
            'no_spText'      => 'required|string|max:50',
            'statusSP'       => 'required|integer|in:1,2',
            'fromAccManager' => 'nullable|in:0,1',
            'barang0'  => 'required|array',
            'barang1'  => 'required|array',
            'barang3'  => 'required|array',
            'barang4'  => 'required|array',
            'barang5'  => 'required|array',
            'barang6'  => 'nullable|array',
            'barang7'  => 'nullable|array',
            'barang8'  => 'nullable|array',
            'barang9'  => 'nullable|array',
            'barang10' => 'required|array',
            'barang11' => 'required|array',
            'barang12' => 'required|array',
            'barang13' => 'required|array',
            'barang14' => 'required|array',
            'barang15' => 'required|array',
            'barang16' => 'nullable|array',
            'barang17' => 'nullable|array',
            'barang20' => 'nullable|array',
            'hapusDokumentasi' => 'nullable|array',
            'hapusDokumentasi.*' => 'integer|min:0',

            'hapusDokumentasiProduksi' => 'nullable|array',
            'hapusDokumentasiProduksi.*' => 'integer|min:0',
        ]);

        $conn = DB::connection('ConnSales');

        $no_sp = str_replace(
            '.',
            '/',
            trim((string) $request->input('no_spText', ''))
        );
        $fromAccManager = $request->boolean('fromAccManager');

        // Jika penyesuaian berasal dari ACC Manager,
        // status tetap SUBMITTED.
        $statusSP = $fromAccManager
            ? 2
            : (int) $request->statusSP;

        $user = Auth::user()->NomorUser;

        /*
        |--------------------------------------------------------------------------
        | 1. AMBIL ARRAY DETAIL
        |--------------------------------------------------------------------------
        */

        $getArray = function ($key) use ($request) {
            return array_values((array) $request->input($key, []));
        };

        $nomorUrut         = $getArray('barang0');
        $namaBarang        = $getArray('barang1');
        $namaJenisBarang   = $getArray('barang2');
        $hargaSatuan       = $getArray('barang3');
        $qty               = $getArray('barang4');
        $satuan            = $getArray('barang5');

        $generalSpecPI     = $getArray('barang6');
        $generalSpecSP     = $getArray('barang7');
        $keteranganBarang  = $getArray('barang8');
        $sizeCode          = $getArray('barang9');

        $tglRencanaKirim   = $getArray('barang10');
        $ppn               = $getArray('barang11');
        $idJenisBarang     = $getArray('barang12');
        $kodeBarang        = $getArray('barang13');
        $idBarang          = $getArray('barang14');
        $idPesanan         = $getArray('barang15');

        $cargoReady        = $getArray('barang16');
        $lunas             = $getArray('barang17');
        $kodeHS            = $getArray('barang18');
        $terKirim          = $getArray('barang19');
        $ketQty            = $getArray('barang20');

        $jumlah = count($kodeBarang);

        if ($jumlah === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Detail barang Surat Pesanan wajib diisi.'
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. VALIDASI JUMLAH ARRAY
        |--------------------------------------------------------------------------
        */

        $arrayWajib = [
            'Nomor Urut'          => $nomorUrut,
            'Nama Barang'         => $namaBarang,
            'Harga Satuan'        => $hargaSatuan,
            'Qty'                 => $qty,
            'Satuan'              => $satuan,
            'Tanggal Rencana'     => $tglRencanaKirim,
            'PPN'                 => $ppn,
            'Jenis Barang'        => $idJenisBarang,
            'Kode Barang'         => $kodeBarang,
            'ID Barang'           => $idBarang,
            'ID Pesanan'          => $idPesanan,
        ];

        foreach ($arrayWajib as $nama => $array) {
            if (count($array) !== $jumlah) {
                return response()->json([
                    'success' => false,
                    'message' => "Jumlah data {$nama} tidak konsisten.",
                    'jumlah_detail' => $jumlah,
                    'jumlah_diterima' => count($array),
                ], 422);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 3. NORMALISASI ARRAY OPSIONAL
        |--------------------------------------------------------------------------
        */

        $arrayOpsional = [
            'generalSpecPI'    => &$generalSpecPI,
            'generalSpecSP'    => &$generalSpecSP,
            'keteranganBarang' => &$keteranganBarang,
            'sizeCode'         => &$sizeCode,
            'cargoReady'       => &$cargoReady,
            'lunas'            => &$lunas,
            'ketQty'           => &$ketQty,
        ];

        foreach ($arrayOpsional as &$array) {
            $array = array_pad($array, $jumlah, '');
        }
        unset($array);

        // ID kosong berarti detail baru.
        $idPesanan = array_map(function ($id) {
            $id = trim((string) ($id ?? ''));

            return $id === '' ? null : $id;
        }, $idPesanan);

        /*
        |--------------------------------------------------------------------------
        | 4. GABUNGKAN URAIAN PESANAN EKSPOR
        |--------------------------------------------------------------------------
        |
        | Mengikuti pola pada fungsi penyesuaian SP Ekspor:
        | General Spec PI
        | General Spec SP
        | Keterangan Barang
        | Size Code
        | Cargo Ready
        | Nomor Urut
        | Ket Qty
        |
        */

        $uraianPesanan = [];

        for ($i = 0; $i < $jumlah; $i++) {
            $bagianUraian = [
                $generalSpecPI[$i] ?? '',
                $generalSpecSP[$i] ?? '',
                $keteranganBarang[$i] ?? '',
                $sizeCode[$i] ?? '',
                $cargoReady[$i] ?? '',
                $nomorUrut[$i] ?? '',
                $ketQty[$i] ?? '',
            ];

            $bagianUraian = array_filter(
                $bagianUraian,
                function ($value) {
                    return trim((string) $value) !== '';
                }
            );

            $uraianPesanan[$i] = implode(' | ', $bagianUraian);
        }

        /*
        |--------------------------------------------------------------------------
        | 5. DATA HEADER EKSPOR
        |--------------------------------------------------------------------------
        */

        $tglPesan = $request->tgl_pesan;

        $customerParts = explode(
            ' -',
            (string) $request->customer,
            2
        );

        $idCustomer = trim(
            $customerParts[1] ?? $customerParts[0]
        );

        $noPO = $request->no_po ?? '';
        $tglPO = $request->tgl_po;
        $noPI = $request->no_pi ?? '';

        $jenisHargaBarang = $request->jenis_harga;
        $mataUang = $request->mata_uang;

        $idSales = $request->sales;
        $idBilling = $request->billing;

        // Mengikuti fungsi penyesuaian SP Ekspor.
        $jenisBayar = 2;
        $syaratBayar = 0;
        $fakturPajak = null;

        $cargoReadyHeader = $request->cargo_ready ?? '';
        $destinationPort = $request->destination_port ?? '';
        $paymentTerms = $request->payment_terms ?? '';
        $remarksQuantity = $request->remarks_quantity ?? '';
        $remarksPacking = $request->remarks_packing ?? '';
        $remarksPrice = $request->remarks_price ?? '';
        $remarksNote = $request->remarks_note ?? '';

        $keterangan = implode(' | ', [
            $cargoReadyHeader,
            $paymentTerms,
            $remarksQuantity,
            $remarksPacking,
            $remarksPrice,
            $destinationPort,
            $remarksNote,
        ]);

        /*
        |--------------------------------------------------------------------------
        | 6. TRANSACTION REVISI SP EKSPOR
        |--------------------------------------------------------------------------
        */

        $conn->beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | 6A. AMBIL HEADER TERAKHIR
            |--------------------------------------------------------------------------
            */

            $header = $conn->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->where('IDJnsSuratPesanan', 3)
                ->whereNull('Deleted')
                ->orderByRaw('ISNULL(CounterRev, 0) DESC')
                ->lockForUpdate()
                ->first();

            if (!$header) {
                throw new \Exception(
                    'Header SP Ekspor tidak ditemukan: ' . $no_sp
                );
            }

            if ((int) $header->IDJnsSuratPesanan !== 3) {
                throw new \Exception(
                    'Nomor Surat Pesanan tersebut bukan Surat Pesanan Ekspor.'
                );
            }

            // ==========================================
            // VALIDASI STATUS SP
            // ==========================================

            $statusSebelum = is_null($header->StatusSP)
                ? null
                : (int) $header->StatusSP;

            // Status NULL juga diperbolehkan untuk data lama.
            if (
                $statusSebelum !== null &&
                !in_array($statusSebelum, [1, 2, 3, 4], true)
            ) {
                throw new \Exception(
                    'Status SP tidak valid untuk penyesuaian. Status saat ini: ' .
                    $statusSebelum
                );
            }

            if (
                $fromAccManager &&
                $statusSebelum !== 2
            ) {
                throw new \Exception(
                    'Status SP sudah berubah. Proses penyesuaian dibatalkan.'
                );
            }

            if (
                $fromAccManager &&
                (int) $header->StatusSP !== 2
            ) {
                throw new \Exception(
                    'Status Surat Pesanan sudah berubah. Proses penyesuaian dibatalkan.'
                );
            }

           // ==========================================
            // TENTUKAN COUNTER REV
            // ==========================================

            $counterRevLama = (int) ($header->CounterRev ?? 0);

            // Status 3, 4, NULL = revisi baru.
            // Status 1, 2 = update versi yang sama.

            $buatRevisiBaru = (
                is_null($statusSebelum) ||
                in_array($statusSebelum, [3, 4], true)
            );

            $counterRevTerakhir = $conn->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->max(DB::raw('ISNULL(CounterRev, 0)'));

            $counterRev = $buatRevisiBaru
                ? ((int) $counterRevTerakhir + 1)
                : $counterRevLama;
            /*
            |--------------------------------------------------------------------------
            | 6C. AMBIL DETAIL VERSI LAMA
            |--------------------------------------------------------------------------
            */

            $detailLama = $conn->table('T_DetailPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->whereRaw(
                    'ISNULL(CounterRev, 0) = ?',
                    [$counterRevLama]
                )
                ->orderBy('IDPesanan')
                ->get();

            $detailLamaMap = [];

            foreach ($detailLama as $detail) {
                $detailLamaMap[(string) $detail->IDPesanan] = $detail;
            }

            /*
            |--------------------------------------------------------------------------
            | 6D. VALIDASI ID DETAIL
            |--------------------------------------------------------------------------
            */

            $existingIds = array_values(
                array_filter($idPesanan)
            );

            foreach ($existingIds as $id) {

                if (!isset($detailLamaMap[(string) $id])) {
                    throw new \Exception(
                        "Detail Pesanan ID {$id} tidak ditemukan pada revisi sebelumnya."
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6E. SIAPKAN DATA HEADER BARU
            |--------------------------------------------------------------------------
            */

            $headerBaru = (array) $header;

            // Hapus kolom identity jika ada.
            $identityHeader = $conn->select("
                SELECT c.name
                FROM sys.columns c
                INNER JOIN sys.tables t ON c.object_id = t.object_id
                WHERE t.name = 'T_HeaderPesanan'
                AND c.is_identity = 1
            ");

            foreach ($identityHeader as $identity) {
                unset($headerBaru[$identity->name]);
            }

            // Counter revisi baru.
            $headerBaru['CounterRev'] = $counterRev;

            // Data header dari form.
            $headerBaru['Tgl_Pesan'] = $tglPesan;
            $headerBaru['IDCust'] = $idCustomer;
            $headerBaru['NO_PO'] = $noPO;
            $headerBaru['Tgl_PO'] = $tglPO;
            $headerBaru['NO_PI'] = $noPI;
            $headerBaru['IDPembayaran'] = $jenisBayar;
            $headerBaru['IDSales'] = $idSales;
            $headerBaru['IDBill'] = $idBilling;
            $headerBaru['IDMataUang'] = $mataUang;
            $headerBaru['SyaratBayar'] = $syaratBayar;
            $headerBaru['Ket'] = $keterangan;
            $headerBaru['JnsFakturPjk'] = $fakturPajak;
            $headerBaru['JenisHargaBarang'] = $jenisHargaBarang;
            $headerBaru['StatusSP'] = $statusSP;

            /*
            |--------------------------------------------------------------------------
            | RESET APPROVAL UNTUK REVISI BARU
            |--------------------------------------------------------------------------
            */

            if ($buatRevisiBaru) {

                $headerBaru['AccManager'] = null;
                $headerBaru['TglAccManager'] = null;

                if (array_key_exists('AccDirektur', $headerBaru)) {
                    $headerBaru['AccDirektur'] = null;
                }

                if (array_key_exists('TglAccDirektur', $headerBaru)) {
                    $headerBaru['TglAccDirektur'] = null;
                }

                if (array_key_exists('UserRevisi', $headerBaru)) {
                    $headerBaru['UserRevisi'] = $user;
                }

                if (array_key_exists('TglRevisi', $headerBaru)) {
                    $headerBaru['TglRevisi'] = now();
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6F. SIMPAN HEADER
            |--------------------------------------------------------------------------
            */

            if ($buatRevisiBaru) {

                // INSERT HEADER VERSI BARU.
                $conn->table('T_HeaderPesanan')->insert($headerBaru);

            } else {

                // UPDATE HANYA HEADER PADA COUNTER YANG SAMA.
                $conn->table('T_HeaderPesanan')
                    ->where('IDSuratPesanan', $no_sp)
                    ->whereRaw(
                        'ISNULL(CounterRev, 0) = ?',
                        [$counterRev]
                    )
                    ->update([
                        'Tgl_Pesan' => $tglPesan,
                        'IDCust' => $idCustomer,
                        'NO_PO' => $noPO,
                        'Tgl_PO' => $tglPO,
                        'NO_PI' => $noPI,
                        'IDPembayaran' => $jenisBayar,
                        'IDSales' => $idSales,
                        'IDBill' => $idBilling,
                        'IDMataUang' => $mataUang,
                        'SyaratBayar' => $syaratBayar,
                        'Ket' => $keterangan,
                        'JnsFakturPjk' => $fakturPajak,
                        'JenisHargaBarang' => $jenisHargaBarang,
                        'StatusSP' => $statusSP,
                    ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 6G. SALIN / UPDATE DETAIL BERDASARKAN COUNTER
            |--------------------------------------------------------------------------
            */

            $identityDetail = $conn->select("
                SELECT c.name
                FROM sys.columns c
                INNER JOIN sys.tables t ON c.object_id = t.object_id
                WHERE t.name = 'T_DetailPesanan'
                AND c.is_identity = 1
            ");

            $identityDetailColumns = array_map(
                fn($item) => $item->name,
                $identityDetail
            );

            /*
            |--------------------------------------------------------------------------
            | HAPUS DETAIL VERSI BARU JIKA SEDANG MELAKUKAN UPDATE DRAFT
            |--------------------------------------------------------------------------
            */

            if (!$buatRevisiBaru) {

                $conn->table('T_DetailPesanan')
                    ->where('IDSuratPesanan', $no_sp)
                    ->where('CounterRev', $counterRev)
                    ->delete();
            }

            /*
            |--------------------------------------------------------------------------
            | INSERT SEMUA DETAIL DARI FORM
            |--------------------------------------------------------------------------
            */

            for ($i = 0; $i < $jumlah; $i++) {

                $idDetailLama = $idPesanan[$i] ?? null;

                /*
                |--------------------------------------------------------------------------
                | AMBIL DATA DASAR DETAIL
                |--------------------------------------------------------------------------
                */

                if (
                    !empty($idDetailLama) &&
                    isset($detailLamaMap[(string) $idDetailLama])
                ) {

                    $detailBaru = (array) $detailLamaMap[(string) $idDetailLama];

                } else {

                    $detailBaru = [];
                }

                // Buang ID identity.
                foreach ($identityDetailColumns as $column) {
                    unset($detailBaru[$column]);
                }

                // Jangan membawa ID detail versi sebelumnya.
                unset($detailBaru['IDPesanan']);

                /*
                |--------------------------------------------------------------------------
                | ISI DATA DETAIL TERBARU
                |--------------------------------------------------------------------------
                */

                $detailBaru['IDSuratPesanan'] = $no_sp;
                $detailBaru['CounterRev'] = $counterRev;

                $detailBaru['KodeBarang'] = $kodeBarang[$i];
                $detailBaru['IDBarang'] = $idBarang[$i];
                $detailBaru['IDJnsBarang'] = $idJenisBarang[$i];

                $detailBaru['Qty'] = $qty[$i];
                $detailBaru['Satuan'] = $satuan[$i];
                $detailBaru['HargaSatuan'] = $hargaSatuan[$i];

                $detailBaru['Discount'] = $detailBaru['Discount'] ?? 0;
                $detailBaru['UraianPesanan'] = $uraianPesanan[$i];

                $detailBaru['TglRencanaKirim'] = $tglRencanaKirim[$i];
                $detailBaru['Lunas'] = $lunas[$i] ?? null;
                $detailBaru['PPN'] = $ppn[$i];

                /*
                |--------------------------------------------------------------------------
                | DETAIL BARU TIDAK MEMILIKI RIWAYAT PENGIRIMAN
                |--------------------------------------------------------------------------
                */

                if (array_key_exists('TerKirim', $detailBaru)) {
                    $detailBaru['TerKirim'] = 0;
                }

                /*
                |--------------------------------------------------------------------------
                | INSERT DETAIL VERSI BARU
                |--------------------------------------------------------------------------
                */

                $conn->table('T_DetailPesanan')->insert($detailBaru);
            }



            /*
            |--------------------------------------------------------------------------
            | 6H & 6I. PROSES DOKUMENTASI SALES DAN PRODUKSI
            |--------------------------------------------------------------------------
            */

            // Ambil header revisi yang sedang diproses.
            $headerDokumentasi = $conn->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->where('IDJnsSuratPesanan', 3)
                ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRev])
                ->whereNull('Deleted')
                ->lockForUpdate()
                ->first(['Dokumentasi', 'DokumentasiProduksi']);

            if (!$headerDokumentasi) {
                throw new \Exception('Header dokumentasi tidak ditemukan.');
            }

            // ======================================================
            // DOKUMENTASI SALES
            // ======================================================

            $dokumentasiArray = !empty($headerDokumentasi->Dokumentasi)
                ? array_values(array_filter(
                    explode(',', $headerDokumentasi->Dokumentasi),
                    fn($file) => $file !== ''
                ))
                : [];

            // Ambil indeks yang akan dihapus.
            $hapusDokumentasi = array_unique(array_map(
                'intval',
                (array) $request->input('hapusDokumentasi', [])
            ));

            // Hapus berdasarkan indeks asli.
            foreach ($hapusDokumentasi as $index) {
                if (isset($dokumentasiArray[$index])) {
                    unset($dokumentasiArray[$index]);
                }
            }

            $dokumentasiArray = array_values($dokumentasiArray);

            // Tambahkan dokumentasi Sales baru.
            $dokumentasiBaru = [];
            $totalSizeSales = 0;

            foreach ((array) $request->file('dokumentasi', []) as $file) {

                if (!$file || !$file->isValid()) {
                    continue;
                }

                $totalSizeSales += $file->getSize();

                $dokumentasiBaru[] = base64_encode(
                    file_get_contents($file->getRealPath())
                );
            }

            if ($totalSizeSales > 10 * 1024 * 1024) {
                throw new \Exception(
                    'Total ukuran Dokumentasi Sales maksimal 10 MB.'
                );
            }

            // Gabungkan dokumentasi lama yang dipertahankan dan file baru.
            $dokumentasiFinal = array_merge(
                $dokumentasiArray,
                $dokumentasiBaru
            );


            // ======================================================
            // DOKUMENTASI PRODUKSI
            // ======================================================

            $dokumentasiProduksiArray = !empty($headerDokumentasi->DokumentasiProduksi)
                ? array_values(array_filter(
                    explode(',', $headerDokumentasi->DokumentasiProduksi),
                    fn($file) => $file !== ''
                ))
                : [];

            // Ambil indeks dokumentasi Produksi yang akan dihapus.
            $hapusDokumentasiProduksi = array_unique(array_map(
                'intval',
                (array) $request->input('hapusDokumentasiProduksi', [])
            ));

            // Hapus berdasarkan indeks asli.
            foreach ($hapusDokumentasiProduksi as $index) {
                if (isset($dokumentasiProduksiArray[$index])) {
                    unset($dokumentasiProduksiArray[$index]);
                }
            }

            $dokumentasiProduksiArray = array_values(
                $dokumentasiProduksiArray
            );

            // Tambahkan dokumentasi Produksi baru.
            $dokumentasiProduksiBaru = [];
            $totalSizeProduksi = 0;

            foreach ((array) $request->file('dokumentasiProduksi', []) as $file) {

                if (!$file || !$file->isValid()) {
                    continue;
                }

                $totalSizeProduksi += $file->getSize();

                $dokumentasiProduksiBaru[] = base64_encode(
                    file_get_contents($file->getRealPath())
                );
            }

            if ($totalSizeProduksi > 10 * 1024 * 1024) {
                throw new \Exception(
                    'Total ukuran Dokumentasi Produksi maksimal 10 MB.'
                );
            }

            // Gabungkan dokumentasi Produksi lama dan baru.
            $dokumentasiProduksiFinal = array_merge(
                $dokumentasiProduksiArray,
                $dokumentasiProduksiBaru
            );


            // ======================================================
            // SIMPAN KEDUA DOKUMENTASI
            // ======================================================

            $updatedDokumentasi = $conn->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->where('IDJnsSuratPesanan', 3)
                ->whereRaw('ISNULL(CounterRev, 0) = ?', [$counterRev])
                ->whereNull('Deleted')
                ->update([
                    'Dokumentasi' => implode(',', $dokumentasiFinal),
                    'DokumentasiProduksi' => implode(',', $dokumentasiProduksiFinal),
                ]);




            /*
            |--------------------------------------------------------------------------
            | 6J. COMMIT
            |--------------------------------------------------------------------------
            */

            $conn->commit();

            return response()->json([
                'success' => true,
                'message' => $statusSP === 2
                    ? "Surat Pesanan Ekspor {$no_sp} berhasil disubmit."
                    : "Surat Pesanan Ekspor {$no_sp} berhasil disimpan.",
                'statusSP' => $statusSP,
                'counterRev' => $counterRev,
                'revisiBaru' => $buatRevisiBaru,
                'id_surat_pesanan' => $no_sp,
            ]);

        } catch (\Throwable $e) {

            if ($conn->transactionLevel() > 0) {
                $conn->rollBack();
            }

            \Log::error('KOREKSI PENYESUAIAN SP EKSPOR ERROR', [
                'IDSuratPesanan' => $no_sp,
                'statusSP' => $statusSP,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function batalspPenyesuaianSP(Request $request, $nosp)
    {
        // dd($request->all(), $nosp, $request->no_spText);

        if ($request->no_spText !== null) {
            $nosp = $request->no_spText;
        }

        $date = date('m/d/Y', strtotime('now'));
        $do1 = db::connection('ConnSales')->select('SELECT COUNT(dbo.T_DeliveryOrder.IDDO)
					                                FROM         dbo.T_DeliveryOrder INNER JOIN
					                                                      dbo.T_DetailPesanan ON dbo.T_DeliveryOrder.IDPesanan = dbo.T_DetailPesanan.IDPesanan INNER JOIN
					                                                      dbo.vw_prg_barang ON dbo.T_DetailPesanan.IDBarang = dbo.vw_prg_barang.IDBarang
					                                WHERE     (dbo.T_DeliveryOrder.Dikeluarkan IS NOT NULL OR
					                                                dbo.T_DeliveryOrder.Dikeluarkan IS NULL) AND (dbo.T_DetailPesanan.IDSuratPesanan = \'' . $nosp . '\')
						                                    AND (dbo.T_DeliveryOrder.KetBatal IS NULL)');

        $do2 = db::connection('ConnSales')->select('SELECT COUNT(T_DeliveryOrder.IDDO)
                                                    FROM         T_DeliveryOrder INNER JOIN
                                                                          T_DetailPesanan ON T_DeliveryOrder.IDPesanan = T_DetailPesanan.IDPesanan INNER JOIN
                                                                          VW_PRG_BARANG ON T_DetailPesanan.IDBarang = VW_PRG_BARANG.KodeBarang AND T_DeliveryOrder.IdType = VW_PRG_BARANG.IDBarang
                                                    WHERE     (T_DeliveryOrder.Dikeluarkan IS NOT NULL OR
                              T_DeliveryOrder.Dikeluarkan IS NULL) AND (LEN(T_DetailPesanan.IDBarang) = \'9\') AND (T_DeliveryOrder.KetBatal IS NULL)  AND (dbo.T_DetailPesanan.IDSuratPesanan = \'' . $nosp . '\')');
        $formula = db::connection('ConnSales')->select('SELECT COUNT(*)
                                    FROM   T_FormulaSP_KITE
                                    GROUP BY NoSP
                                    HAVING (NoSP = \'' . $nosp . '\')');
        // dd($do1[0]->{""}, $do2[0]->{""}, $formula);
        if ($do1[0]->{""} == 0 || $do2[0]->{""} == 0) {
            DB::connection('ConnSales')->statement("
                    UPDATE T_HEADERPESANAN
                    SET
                        deleted = '" . trim(Auth::user()->NomorUser) . " - " . $date . "',
                        StatusSP = 5
                    WHERE IdSuratPesanan = '" . $nosp . "'
                ");

            if (!empty($formula)) {
                $pp = db::connection('ConnSales')->select('SELECT SUM(BahanPP) + SUM(AfalanPP)
                                                            FROM         T_FormulaSP_KITE
                                                            WHERE     (NoSP = \'' . $nosp . '\')');
                $pe = db::connection('ConnSales')->select('SELECT SUM(BahanPE) + SUM(AfalanPE)
                                                            FROM         T_FormulaSP_KITE
                                                            WHERE     (NoSP = \'' . $nosp . '\')');
                $mb = db::connection('ConnSales')->select('SELECT SUM(BahanMB) + SUM(AfalanMB)
                                                            FROM         T_FormulaSP_KITE
                                                            WHERE     (NoSP = \'' . $nosp . '\')');
                db::connection('ConnInventory')->statement('UPDATE SaldoKITE
                                                            set SaldoPP = SaldoPP + ' . $pp . ',
                                                                SaldoPE = SaldoPE + ' . $pe . ',
                                                                SaldoMB = SaldoMB + ' . $mb . '');
                db::connection('ConnInventory')->statement('DELETE FROM T_FormulaSP_KITE
                                                            WHERE     (NoSP = \'' . $nosp . '\')');
            }
            return redirect()->back()->with('success', 'Surat Pesanan ' . $nosp . ' Sudah Dibatalkan!');
        } else {
            return redirect()->back()->with('error', 'Surat Pesanan ' . $nosp . 'Tidak Bisa Di Batalkan Karena Sudah Ada DO Yang Di ACC Maupun Permohonan DO!');
        }
    }

    public function updatePenyesuaian(Request $request)
    {
        dd($request->all());
        $UraianPesanan = null;
        $Lunas = null;
        $tgl_pesan = $request->tgl_pesan;
        $jenis_sp = $request->jenis_sp;
        $no_sp = $request->no_sp;
        $list_customer = $request->list_customer;
        $no_po = $request->no_po;
        $tgl_po = $request->tgl_po;
        $no_pi = $request->no_pi;
        $list_sales = $request->list_sales;
        $mata_uang = $request->mata_uang;
        $jenis_bayar = $request->jenis_bayar;
        $syarat_bayar = $request->syarat_bayar;
        $faktur_pjk = $request->faktur_pjk;
        $keterangan = $request->keterangan;
        $barang0 = $request->barang0;
        $KodeBarang = $request->barang1;
        $IdJnsBarang = $request->barang2;
        $Qty = $request->barang3;
        $Satuan = $request->barang5;
        $HargaSatuan = $request->barang6;
        $TglRencanaKirim = $request->barang7;
        $id_pesanan = $request->barang8;
        $ppn = $request->barang9;
        $bkarung = $request->barang10;
        $ikarung = $request->barang11;
        $hkarung = $request->barang12;
        $binner = $request->barang13;
        $iinner = $request->barang14;
        $hinner = $request->barang15;
        $blami = $request->barang16;
        $ilami = $request->barang17;
        $hlami = $request->barang18;
        $bkertas = $request->barang19;
        $ikertas = $request->barang20;
        $hkertas = $request->barang21;
        $hlain = $request->barang22;
        $BeratStandart = $request->barang23;
        $htotal = $request->barang24;
        $bkarung2 = $request->barang25;
        $binner2 = $request->barang26;
        $blami2 = $request->barang27;
        $bkertas2 = $request->barang28;
        $bs2 = $request->barang29;
        // dd($htotal);
        //maintenance header
        db::connection('ConnSales')->statement('exec SP_1486_SLS_MAINT_HEADERPESANAN @Kode = ?,
        @IdJnsSuratPesanan = ?,
        @IdSuratPesanan = ?,
        @Tgl_Pesan = ?,
        @IdCust = ?,
        @No_Po = ?,
        @Tgl_Po = ?,
        @No_PI = ?,
        @IDPembayaran = ?,
        @IDSales = ?,
        @IDMataUang = ?,
        @SyaratBayar = ?,
        @User_id = ?,
        @Ket = ?',
            [
                2,
                $jenis_sp,
                $no_sp,
                $tgl_pesan,
                $list_customer,
                $no_po,
                $tgl_po,
                $no_pi,
                $jenis_bayar,
                $list_sales,
                $mata_uang,
                $syarat_bayar,
                Auth::user()->NomorUser,
                $keterangan
            ]
        );

        //maintenance detail
        for ($i = 0; $i < count($barang0); $i++) {
            db::connection('ConnSales')->statement('exec SP_1486_SLS_MAINT_DETAILPESANAN1 @Kode = ?,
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
        @Tawal = ?,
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
                    4,
                    $id_pesanan[$i],
                    $no_sp,
                    $KodeBarang[$i],
                    $IdJnsBarang[$i],
                    $Qty[$i],
                    $Satuan[$i],
                    $HargaSatuan[$i],
                    0.0,
                    $UraianPesanan ?? null,
                    $TglRencanaKirim[$i],
                    $Lunas ?? null,
                    0,
                    $ppn[$i],
                    0.0,
                    $ikarung[$i],
                    $hkarung[$i],
                    $iinner[$i],
                    $hinner[$i],
                    $ilami[$i],
                    $hlami[$i],
                    $ikertas[$i],
                    $hkertas[$i],
                    $hlain[$i],
                    $htotal[$i]
                ]
            );
        }
        return redirect()->back()->with('success', 'Surat Pesanan Sudah Disesuaikan!');
    }

    //Remove the specified resource from storage.
    // public function destroy(Request $request)
    // {
    //     // dd($request->all());
    //     $no_sp = $request->input('no_spValue');

    //     try {
    //         DB::connection('ConnSales')->table('T_DetailPesanan')
    //             ->where('IDSuratPesanan', $no_sp)
    //             ->delete();

    //         DB::connection('ConnSales')->statement('EXEC SP_1486_SLS_DEL_HEADER_DETAIL_PESANAN @IDSuratPesanan = ?', [$no_sp]);

    //         return response()->json(['message' => 'Data deleted successfully.']);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'Failed to delete data: ' . $e->getMessage()]);
    //     }
    // }

    public function destroy(Request $request)
    {
        $request->validate([
            'no_spValue' => 'required|string'
        ]);

        $no_sp = trim($request->no_spValue);

        try {
            $updated = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->where('StatusSP', 2)
                ->update([
                    'StatusSP' => 1,
                ]);

            if ($updated === 0) {
                return response()->json([
                    'error' => 'Surat Pesanan tidak ditemukan atau bukan berstatus SUBMITTED.'
                ], 404);
            }

            return response()->json([
                'message' => 'Surat Pesanan berhasil dikembalikan ke SAVED.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mengembalikan Surat Pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadDokumentasi($id)
    {
        $dokumentasi = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $id)
            ->value('Dokumentasi');

        if (empty($dokumentasi)) {
            return redirect()->back()
                ->with('error', 'Dokumentasi tidak ditemukan.');
        }

        $files = array_values(
            array_filter(
                explode(',', $dokumentasi)
            )
        );

        if (count($files) === 0) {
            return redirect()->back()
                ->with('error', 'Dokumentasi tidak ditemukan.');
        }

        if (count($files) === 1) {
            $content = base64_decode($files[0], true);
            if ($content === false) {
                return redirect()->back()
                    ->with('error', 'File dokumentasi tidak valid.');
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($content);

            $extension = match ($mime) {
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/gif'  => 'gif',
                'image/webp' => 'webp',
                'application/pdf' => 'pdf',
                default => 'bin',
            };

            $filename = 'Dokumentasi_' .
                str_replace('/', '_', $id) .
                '.' . $extension;

            return response($content)
                ->header('Content-Type', $mime)
                ->header(
                    'Content-Disposition',
                    'attachment; filename="' . $filename . '"'
                );
        }

        $zip = new \ZipArchive();

        $zipName = 'Dokumentasi_' .
            str_replace('/', '_', $id) .
            '.zip';

        $zipPath = storage_path('app/' . $zipName);

        if (
            $zip->open(
                $zipPath,
                \ZipArchive::CREATE | \ZipArchive::OVERWRITE
            ) !== true
        ) {
            return redirect()->back()
                ->with('error', 'Gagal membuat file ZIP.');
        }

        $fileNumber = 1;

        foreach ($files as $base64) {

            $content = base64_decode($base64, true);

            if ($content === false) {
                continue;
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->buffer($content);

            $extension = match ($mime) {
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/gif'  => 'gif',
                'image/webp' => 'webp',
                'application/pdf' => 'pdf',
                default => 'bin',
            };

            $filename = 'Dokumentasi' .
                $fileNumber .
                '.' .
                $extension;

            $zip->addFromString($filename, $content);

            $fileNumber++;
        }

        $zip->close();

        return response()
            ->download($zipPath, $zipName)
            ->deleteFileAfterSend(true);
    }

    public function printSP(Request $request)
    {
        $idSuratPesanan = trim((string) $request->idSuratPesanan);
        $counterRevRequest = $request->query('counterRev');

        if ($idSuratPesanan === '') {
            return response()->json([
                'success' => false,
                'message' => 'ID Surat Pesanan tidak ditemukan.'
            ], 400);
        }

        // =====================================================
        // HEADER
        // =====================================================

        $header = DB::connection('ConnSales')
            ->table('T_HeaderPesanan as H')
            ->leftJoin('T_JnsSuratPesanan as JSP','H.IDJnsSuratPesanan','=','JSP.IDJnsSuratPesanan')
            ->leftJoin('T_Sales as S','H.IDSales','=','S.IDSales')
            ->leftJoin('T_MataUang as MU','H.IDMataUang','=','MU.IDMataUang')
            ->leftJoin('T_Billing as B','H.IDBill','=','B.IDBill')
            ->leftJoin('T_JnsBayar as JB','H.IDPembayaran','=','JB.IdPembayaran')
            ->leftJoin('T_Customer as C','H.IDCust','=','C.IDCust')
            ->where('H.IDSuratPesanan', $idSuratPesanan)
            ->whereNull('H.Deleted')
            ->when(
                $counterRevRequest !== null && $counterRevRequest !== '',
                function ($query) use ($counterRevRequest) {
                    $query->where(
                        'H.CounterRev',
                        (int) $counterRevRequest
                    );
                },
                function ($query) {
                    $query->orderByDesc('H.CounterRev');
                }
            )
            ->select([
                'H.IDSuratPesanan',
                'H.JenisSP',
                'H.Tgl_Pesan',
                'H.IDCust',
                'C.NamaCust',
                DB::raw('C.Alamat AS AlamatKantor'),
                'C.AlamatKirim',
                'C.Kota',
                'H.NO_PO',
                'H.Tgl_PO',
                'H.NO_PI',
                'H.IDPembayaran',
                'JB.NamaPembayaran',
                'H.IDBill',
                'B.NamaBill',
                'H.IDSales',
                'S.NamaSales',
                'H.IDMataUang',
                'MU.MataUang',
                'H.TglInput',
                'H.AccManager',
                'H.TglAccManager',
                'H.SyaratBayar',
                'JSP.JnsSuratPesanan',
                'H.IDJnsSuratPesanan',
                'H.Ket',
                'C.JnsCust',
                'H.JnsFakturPjk',
                'H.CounterRev',
            ])

            ->first();

        if (!$header) {
            return response()->json([
                'success' => false,
                'message' => 'Data Surat Pesanan tidak ditemukan.'
            ], 404);
        }

        $counterRev = (int) $header->CounterRev;

        $customer = DB::connection('ConnSales')
            ->table('T_Customer as C')
            ->where('C.IDCust', $header->IDCust)
            ->select([
                'C.IDCust',
                'C.NamaCust',
                'C.ContactPerson',
                'C.AlamatKirim',
                'C.Alamat',
                'C.Kota',
                'C.Propinsi',
                'C.Negara',
                'C.KodePos',
                'C.NoTelp1',
                'C.NoTelp2',
                'C.NoFax1',
                'C.NoFax2',
                'C.NoHp1',
                'C.NoHp2',
                'C.NoTelex',
                'C.Email',
                'C.NamaNPWP',
                'C.AlamatNPWP',
                'C.NPWP',
                'C.JnsCust',
            ])

            ->first();
        $details = DB::connection('ConnSales')
            ->table('T_HeaderPesanan as H')
            ->join('T_Customer as C','H.IDCust','=','C.IDCust')
            ->join('T_DetailPesanan as D', function ($join) {
                $join->on(
                    'H.IDSuratPesanan',
                    '=',
                    'D.IDSuratPesanan'
                );

                $join->on(
                    'H.CounterRev',
                    '=',
                    'D.CounterRev'
                );
            })
            ->join('T_Sales as S','H.IDSales','=','S.IDSales')
            ->join('T_JnsBayar as JBAYAR','H.IDPembayaran','=','JBAYAR.IdPembayaran')
            ->join(
                DB::raw('PURCHASE.dbo.Y_BARANG as YB'),
                function ($join) {
                    $join->on(
                        DB::raw('LTRIM(RTRIM(D.KodeBarang))'),
                        '=',
                        DB::raw('LTRIM(RTRIM(YB.KD_BRG))')
                    );
                }
            )
            ->leftJoin('T_Sales as Manager','H.AccManager','=','Manager.ID_User')
            ->leftJoin('T_Sales as Direktur','H.AccDirektur','=','Direktur.ID_User')
            ->join('T_JnsBrg as JBRG','D.IDJnsBarang','=','JBRG.IDJnsBrg')
            ->whereNull('H.Deleted')
            ->where('H.IDSuratPesanan', $idSuratPesanan)
            ->where('H.CounterRev', $counterRev)
            ->where('D.CounterRev', $counterRev)
            ->select([
                'JBRG.NamaJnsBrg as JnsBarang',
                'YB.NAMA_BRG as NamaType',
                'C.NamaCust',
                'H.IDSuratPesanan as NO_SP',
                'H.Tgl_Pesan as TGL_SP',
                'H.NO_PO',
                'H.Tgl_PO',
                'D.Qty as JmlOrder',
                'D.TerKirim as JmlKirim',
                // Ambil Harga Satuan
                'D.HargaSatuan as HargaSatuan',
                DB::raw('(D.Qty - D.TerKirim) as SisaOrder'),
                'D.Satuan',
                'D.TglRencanaKirim',
                'C.AlamatKirim',
                // PENTING: ambil kode dari T_DetailPesanan
                'D.KodeBarang as KodeBarang',
                'D.Lunas',
                'H.IDCust',
                'C.Alamat',
                'C.Kota',
                'H.NO_PI',
                'S.NamaSales',
                'H.Ket',
                'JBAYAR.NamaPembayaran',
                DB::raw("'-' as NamaBill"),
                'D.IDPesanan',
                'H.SyaratBayar',
                'Manager.NamaSales as Manager',
                'Direktur.NamaSales as Direktur',
            ])
            ->orderBy('JBRG.NamaJnsBrg')
            ->orderBy('YB.NAMA_BRG')
            ->get();


        // =====================================================
        // TANDA TANGAN SALES
        // =====================================================

        $sales = null;
        $idSales = trim((string) $header->IDSales);

        if ($idSales !== '') {

            // Ambil ID_User dari T_Sales
            $salesData = DB::connection('ConnSales')
                ->table('T_Sales')
                ->select([
                    'IDSales',
                    'NamaSales',
                    'ID_User',
                ])
                ->where('IDSales', $idSales)
                ->first();

            if ($salesData && !empty($salesData->ID_User)) {

                // Ambil tanda tangan dari UserMaster
                $sales = DB::connection('ConnEDP')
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
            }
        }

        // =====================================================
        // FORMAT FOTO TTD SALES
        // =====================================================

        if ($sales && !empty($sales->FotoTtd)) {
            $fotoTtdSales = trim((string) $sales->FotoTtd);
            // Jika sudah berupa data:image/...
            if (str_starts_with(strtolower($fotoTtdSales), 'data:image/')) {
                $sales->FotoTtd = $fotoTtdSales;

            } else {
                // Base64 tanpa prefix
                $decodedSales = base64_decode(
                    $fotoTtdSales,
                    true
                );

                if ($decodedSales !== false) {
                    $finfoSales = new \finfo(FILEINFO_MIME_TYPE);
                    $mimeSales = $finfoSales->buffer($decodedSales);

                    if (in_array($mimeSales,
                            [
                                'image/jpeg',
                                'image/png',
                                'image/gif',
                                'image/webp'
                            ],
                            true
                        )
                    ) {

                        $sales->FotoTtd =
                            'data:' .
                            $mimeSales .
                            ';base64,' .
                            $fotoTtdSales;

                    } else {
                        $sales->FotoTtd = null;
                    }

                } else {
                    $sales->FotoTtd = null;
                }
            }
        }


        return response()->json([
            'success'  => true,
            'header'   => $header,
            'customer' => $customer,
            'details'  => $details,
            'sales' => $sales,
        ]);
    }

    public function printSPEkspor(Request $request)
    {
        $idSuratPesanan = trim((string) $request->query('idSuratPesanan'));

        $counterRevRequest = $request->query('counterRev');

        $headerVersionQuery = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $idSuratPesanan)
            ->whereRaw("LTRIM(RTRIM(JenisSP)) = ?", ['E'])
            ->whereNull('Deleted');

        if ($counterRevRequest !== null && $counterRevRequest !== '') {

            $headerVersionQuery->where(
                'CounterRev',
                (int) $counterRevRequest
            );

        } else {

            $headerVersionQuery->orderByDesc('CounterRev');

        }

        $headerVersion = $headerVersionQuery
            ->select('CounterRev')
            ->first();

        if (!$headerVersion) {
            return response()->json([], 404);
        }

        $counterRev = (int) $headerVersion->CounterRev;

        if ($idSuratPesanan === '') {
            return response()->json([
                'success' => false,
                'message' => 'ID Surat Pesanan tidak ditemukan.'
            ], 400);
        }

        $data = DB::connection('ConnSales')
            ->table('T_HeaderPesanan as H')
            ->join('T_DetailPesanan as D', function ($join) {
                $join->on(
                    'H.IDSuratPesanan',
                    '=',
                    'D.IDSuratPesanan'
                );

                $join->on(
                    'H.CounterRev',
                    '=',
                    'D.CounterRev'
                );
            })
            ->leftJoin('T_Customer as C','H.IDCust','=','C.IDCust')
            ->leftJoin('T_Sales as S','H.IDSales','=','S.IDSales')
            ->where('H.IDSuratPesanan', $idSuratPesanan)
            ->where('H.CounterRev', $counterRev)
            ->where('D.CounterRev', $counterRev)
            ->whereRaw("LTRIM(RTRIM(H.JenisSP)) = ?", ['E'])
            ->whereNull('H.Deleted')
            ->select([
                // HEADER
                'H.IDSuratPesanan as NO_SP',
                'H.CounterRev',
                'H.NO_PI',
                'H.NO_PO',
                'H.Tgl_Pesan as TGL_SP',
                'C.NamaCust',
                'C.Alamat',
                'H.Ket',
                'S.NamaSales',
                'D.Qty as JmlOrder',
                'D.Satuan',
                'D.HargaSatuan as HargaSatuan',
                'D.UraianPesanan',
                'D.KodeBarang',
                'D.IDJnsBarang as IDJnsBrg',
            ])
            ->orderBy('D.IDPesanan')
            ->get();

        // =====================================================
        // TANDA TANGAN SALES
        // =====================================================

        $sales = null;

        $idSales = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $idSuratPesanan)
            ->where('CounterRev', $counterRev)
            ->value('IDSales');

        $idSales = trim((string) $idSales);

        if ($idSales !== '') {

            // Ambil ID_User dari T_Sales
            $salesData = DB::connection('ConnSales')
                ->table('T_Sales')
                ->select([
                    'IDSales',
                    'NamaSales',
                    'ID_User',
                ])
                ->where('IDSales', $idSales)
                ->first();

            if ($salesData && !empty($salesData->ID_User)) {

                // Ambil tanda tangan dari UserMaster
                $sales = DB::connection('ConnEDP')
                    ->table('UserMaster')
                    ->select([
                        'NomorUser',
                        'NamaUser',
                        'FotoTtd',
                    ])
                    ->whereRaw(
                        "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?",
                        [trim((string) $salesData->ID_User)]
                    )
                    ->first();
            }
        }

        // =====================================================
        // FORMAT FOTO TTD SALES
        // =====================================================

        if ($sales && !empty($sales->FotoTtd)) {
            $fotoTtdSales = trim((string) $sales->FotoTtd);
            if (str_starts_with(strtolower($fotoTtdSales), 'data:image/')) {
                $sales->FotoTtd = $fotoTtdSales;

            } else {
                $decodedSales = base64_decode($fotoTtdSales, true);
                if ($decodedSales !== false) {
                    $finfoSales = new \finfo(FILEINFO_MIME_TYPE);
                    $mimeSales = $finfoSales->buffer($decodedSales);

                    if (in_array($mimeSales, [
                        'image/jpeg',
                        'image/png',
                        'image/gif',
                        'image/webp'
                    ], true)) {
                        $sales->FotoTtd =
                            'data:' .
                            $mimeSales .
                            ';base64,' .
                            $fotoTtdSales;

                    } else {
                        $sales->FotoTtd = null;
                    }
                } else {
                    $sales->FotoTtd = null;
                }
            }
        }

        // Masukkan foto tanda tangan ke setiap baris data
        foreach ($data as $item) {
            $item->FotoTtdSales = $sales->FotoTtd ?? null;
        }

        return response()->json($data);
    }

    public function viewDokumentasi(Request $request)
    {
        try {

            $id = trim((string) $request->query('id', ''));

            if ($id === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'ID Surat Pesanan tidak ditemukan.'
                ], 422);
            }

            // ==========================================
            // AMBIL KEDUA DOKUMENTASI
            // ==========================================

            $counterRev = $request->query('counterRev');

            $headerQuery = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $id);

            if ($counterRev !== null && $counterRev !== '') {

                $headerQuery->where(
                    'CounterRev',
                    (int) $counterRev
                );

            } else {

                $headerQuery->orderByDesc('CounterRev');

            }

            $header = $headerQuery
                ->select(
                    'CounterRev',
                    'Dokumentasi',
                    'DokumentasiProduksi'
                )
                ->first();

            if (!$header) {
                return response()->json([
                    'success' => false,
                    'message' => 'Surat Pesanan tidak ditemukan.'
                ], 404);
            }

            $counterRevAktif = (int) $header->CounterRev;
            // ==========================================
            // FUNGSI MEMBACA DOKUMENTASI
            // ==========================================

            $bacaDokumentasi = function ($raw, $jenis) use (
                $id,
                $counterRevAktif
            ) {

                $result = [];

                $base64Items = $this->pecahDokumentasiBase64($raw);

                if (empty($base64Items)) {
                    return $result;
                }

                $finfo = new \finfo(FILEINFO_MIME_TYPE);

                foreach ($base64Items as $index => $base64) {

                    $base64 = preg_replace('/\s+/', '', $base64);

                    $content = base64_decode($base64, true);

                    if ($content === false) {
                        continue;
                    }

                    $mime = $finfo->buffer($content);

                    if (
                        $mime !== 'application/pdf' &&
                        substr(ltrim($content), 0, 5) === '%PDF-'
                    ) {
                        $mime = 'application/pdf';
                    }

                    if (!in_array($mime, [
                        'application/pdf',
                        'image/jpeg',
                        'image/png',
                        'image/gif',
                        'image/webp'
                    ], true)) {
                        continue;
                    }

                    $namaDokumentasi = $jenis === 'produksi'
                        ? 'Dokumentasi Produksi'
                        : 'Dokumentasi Sales';

                    $file = [
                        'nama' => $namaDokumentasi . ' ' . ($index + 1),
                        'mime' => $mime
                    ];

                    if ($mime === 'application/pdf') {

                        $file['url'] = route(
                            'surat-pesanan-manager.dokumentasi-pdf',
                            [
                                'id' => $id,
                                'index' => $index,
                                'jenis' => $jenis,
                                'counterRev' => $counterRevAktif
                            ],
                            false
                        );

                    } else {

                        $file['data'] =
                            'data:' . $mime .
                            ';base64,' .
                            base64_encode($content);
                    }

                    $result[] = $file;
                }

                return $result;
            };

            // ==========================================
            // BACA DOKUMENTASI SALES
            // ==========================================

            $filesSales = $bacaDokumentasi(
                $header->Dokumentasi,
                'sales'
            );

            // ==========================================
            // BACA DOKUMENTASI PRODUKSI
            // ==========================================

            $filesProduksi = $bacaDokumentasi(
                $header->DokumentasiProduksi,
                'produksi'
            );

            // ==========================================
            // RESPONSE
            // ==========================================

            return response()->json([

                'success' => true,

                'idSuratPesanan' => $id,

                'jumlahDokumentasiSales' => count($filesSales),

                'jumlahDokumentasiProduksi' => count($filesProduksi),

                'filesSales' => $filesSales,

                'filesProduksi' => $filesProduksi

            ]);

        } catch (\Throwable $e) {

            \Log::error('ERROR VIEW DOKUMENTASI SP', [
                'IDSuratPesanan' => $request->query('id'),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function dokumentasiPdf(Request $request)
    {
        $id = trim((string) $request->query('id', ''));

        $index = filter_var(
            $request->query('index'),
            FILTER_VALIDATE_INT
        );

        $jenis = strtolower(
            trim((string) $request->query('jenis', 'sales'))
        );

        $counterRev = $request->query('counterRev');

        abort_if($id === '', 404, 'ID SP tidak ditemukan.');

        abort_if(
            $index === false || $index < 0,
            404,
            'Index dokumentasi tidak valid.'
        );

        // ==========================================
        // TENTUKAN KOLOM DOKUMENTASI
        // ==========================================

        $kolom = match ($jenis) {
            'sales' => 'Dokumentasi',
            'produksi' => 'DokumentasiProduksi',
            default => abort(404, 'Jenis dokumentasi tidak valid.')
        };

        // ==========================================
        // AMBIL DOKUMENTASI SESUAI VERSI SP
        // ==========================================

        $headerQuery = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $id);

        if ($counterRev !== null && $counterRev !== '') {
            $headerQuery->where(
                'CounterRev',
                (int) $counterRev
            );
        } else {
            $headerQuery->orderByDesc('CounterRev');
        }

        $dokumentasi = $headerQuery->value($kolom);

        abort_if(
            empty($dokumentasi),
            404,
            'Dokumentasi tidak ditemukan.'
        );

        // ==========================================
        // PECAH BASE64
        // MENDUKUNG LOKAL DAN EKSPOR
        // ==========================================

        $base64Items = $this->pecahDokumentasiBase64(
            $dokumentasi
        );

        abort_if(
            !isset($base64Items[$index]),
            404,
            'File tidak ditemukan.'
        );

        $base64 = preg_replace(
            '/\s+/',
            '',
            trim($base64Items[$index])
        );

        $content = base64_decode($base64, true);

        abort_if(
            $content === false,
            404,
            'File Base64 tidak valid.'
        );

        // ==========================================
        // VALIDASI PDF
        // ==========================================

        $finfo = new \finfo(FILEINFO_MIME_TYPE);

        $mime = $finfo->buffer($content);

        if (
            $mime !== 'application/pdf' &&
            substr(ltrim($content), 0, 5) === '%PDF-'
        ) {
            $mime = 'application/pdf';
        }

        abort_if(
            $mime !== 'application/pdf',
            404,
            'Dokumentasi bukan file PDF.'
        );

        // ==========================================
        // NAMA FILE
        // ==========================================

        $namaFile = $jenis === 'produksi'
            ? 'Dokumentasi_Produksi.pdf'
            : 'Dokumentasi_Sales.pdf';

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $namaFile . '"',
            'Content-Length' => strlen($content),
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store'
        ]);
    }

    public function downloadGabungan(Request $request)
    {
        $request->validate([
            'idSuratPesanan' => 'required|string',
            'spPdf' => 'required|file|mimes:pdf|max:20480'
        ]);

        $id = trim($request->idSuratPesanan);

        // ==========================================
        // AMBIL DATA SP VERSI TERBARU
        // ==========================================

        $header = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IDSuratPesanan', $id)
            ->orderByDesc('CounterRev')
            ->select(
                'IDSuratPesanan',
                'CounterRev',
                'JenisSP',
                'Dokumentasi',
                'DokumentasiProduksi'
            )
            ->first();

        if (!$header) {
            return response()->json([
                'success' => false,
                'message' => 'Data Surat Pesanan tidak ditemukan.'
            ], 404);
        }

        // Deteksi jenis SP
        $isEkspor = strtoupper(
            trim((string) $header->JenisSP)
        ) === 'E';

        // ==========================================
        // VALIDASI PDF SURAT PESANAN
        // ==========================================

        $pdfContent = file_get_contents(
            $request->file('spPdf')->getRealPath()
        );

        if (
            $pdfContent === false ||
            substr(ltrim($pdfContent), 0, 5) !== '%PDF-'
        ) {
            return response()->json([
                'success' => false,
                'message' => 'File PDF Surat Pesanan tidak valid.'
            ], 422);
        }

        // ==========================================
        // NAMA FILE
        // ==========================================

        $safeId = preg_replace(
            '/[^A-Za-z0-9_-]/',
            '_',
            str_replace('/', '_', $id)
        );

        $zipName = 'SP_Dokumentasi_' . $safeId . '.zip';

        $zipPath = storage_path(
            'app/SPBundle_' . bin2hex(random_bytes(8)) . '.zip'
        );

        // ==========================================
        // BUAT ZIP
        // ==========================================

        $zip = new \ZipArchive();

        if (
            $zip->open(
                $zipPath,
                \ZipArchive::CREATE | \ZipArchive::OVERWRITE
            ) !== true
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat file ZIP.'
            ], 500);
        }

        // ==========================================
        // 1. MASUKKAN PDF SURAT PESANAN
        // ==========================================

        $zip->addFromString(
            'SuratPesanan_' . $safeId . '.pdf',
            $pdfContent
        );

        $finfo = new \finfo(FILEINFO_MIME_TYPE);

        // ==========================================
        // FUNGSI MEMASUKKAN DOKUMENTASI KE ZIP
        // ==========================================

        $masukkanDokumentasi = function (
            $base64Items,
            $folder,
            $namaPrefix
        ) use ($zip, $finfo) {

            $nomor = 1;

            foreach ($base64Items as $base64) {

                $base64 = preg_replace(
                    '/\s+/',
                    '',
                    trim($base64)
                );

                $content = base64_decode($base64, true);

                if ($content === false) {
                    continue;
                }

                $mime = $finfo->buffer($content);

                $extension = match ($mime) {
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/gif' => 'gif',
                    'image/webp' => 'webp',
                    'application/pdf' => 'pdf',
                    default => 'bin'
                };

                $filename = $folder .
                    $namaPrefix .
                    str_pad($nomor, 2, '0', STR_PAD_LEFT) .
                    '.' .
                    $extension;

                $zip->addFromString(
                    $filename,
                    $content
                );

                $nomor++;
            }

            return $nomor - 1;
        };

        // ==========================================
        // 2. DOKUMENTASI SALES
        // ==========================================

        $filesSales = $this->pecahDokumentasiBase64(
            $header->Dokumentasi ?? ''
        );

        // Lokal tetap menggunakan folder lama.
        // Ekspor memisahkan folder Sales dan Produksi.
        $folderSales = $isEkspor
            ? 'Dokumentasi/Sales/'
            : 'Dokumentasi/';

        $jumlahSales = $masukkanDokumentasi(
            $filesSales,
            $folderSales,
            'Dokumentasi'
        );

        // ==========================================
        // 3. DOKUMENTASI PRODUKSI KHUSUS EKSPOR
        // ==========================================

        $jumlahProduksi = 0;

        if ($isEkspor) {

            $filesProduksi = $this->pecahDokumentasiBase64(
                $header->DokumentasiProduksi ?? ''
            );

            $jumlahProduksi = $masukkanDokumentasi(
                $filesProduksi,
                'Dokumentasi/Produksi/',
                'Dokumentasi_Produksi'
            );
        }

        // ==========================================
        // TUTUP ZIP
        // ==========================================

        $zip->close();

        \Log::info('DOWNLOAD SP DOKUMENTASI BERHASIL', [
            'IDSuratPesanan' => $id,
            'JenisSP' => $header->JenisSP,
            'CounterRev' => $header->CounterRev,
            'JumlahSales' => $jumlahSales,
            'JumlahProduksi' => $jumlahProduksi
        ]);

        // ==========================================
        // DOWNLOAD
        // ==========================================

        return response()
            ->download(
                $zipPath,
                $zipName,
                ['Content-Type' => 'application/zip']
            )
            ->deleteFileAfterSend(true);
    }

    public function pecahDokumentasiBase64($raw): array
    {
        $raw = trim((string) $raw);

        if ($raw === '') {
            return [];
        }

        // FORMAT LOKAL: Data URI
        if (preg_match('/data:[^;]+;base64,/i', $raw)) {

            preg_match_all(
                '/data:[^;]+;base64,([A-Za-z0-9+\/=\r\n]+)/i',
                $raw,
                $matches
            );

            return array_values(
                array_filter(
                    array_map('trim', $matches[1] ?? [])
                )
            );
        }

        // FORMAT EKSPOR: Base64 mentah dipisahkan koma
        return array_values(
            array_filter(
                array_map('trim', explode(',', $raw))
            )
        );
    }



}
