<?php

namespace App\Http\Controllers\Sales\Transaksi\SuratPesanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Auth;
use Session;
use App\Http\Controllers\HakAksesController;


class SuratPesananEksportController extends Controller
{
    public function index()
    {
        $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
        return view('Sales.Transaksi.SuratPesanan.IndexEkspor', compact('access'));
    }
    public function spekspor(Request $request)
    {
        $columns = [
            0 => 'T_HeaderPesanan.IDSuratPesanan',
            1 => 'T_Customer.NamaCust',
            2 => 'T_HeaderPesanan.Tgl_Pesan',
            3 => 'T_HeaderPesanan.StatusSP',
        ];

        $limit = (int) $request->input('length', 10);
        $start = (int) $request->input('start', 0);
        $orderColumnIndex = (int) $request->input('order.0.column', 0);
        $order = $columns[$orderColumnIndex] ?? $columns[0];
        $dir = strtolower($request->input('order.0.dir', 'desc'));
        $dir = in_array($dir, ['asc', 'desc']) ? $dir : 'desc';
        $search = trim($request->input('search.value', ''));
        $statusFilter = $request->input('status');
        $jenisStore = $request->input('jenisStore');

        $baseQuery = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->leftJoin(
                'T_Customer',
                'T_HeaderPesanan.IDCust',
                '=',
                'T_Customer.IDCust'
            )
            ->where('T_HeaderPesanan.IDJnsSuratPesanan', 3);
            // ->whereNotNull('T_HeaderPesanan.AccManager');
            // ->whereNull('T_HeaderPesanan.Deleted');




            // =====================================================
            // FILTER STATUS
            // =====================================================
            if ((string) $statusFilter === '4') {

                // ACC DIREKTUR:
                // Ambil revisi terakhir yang sudah ACC DIREKTUR.
                // Status NULL tetap dianggap ACC untuk data lama.
                $baseQuery->where(function ($query) {

                    $query->where(
                        'T_HeaderPesanan.StatusSP',
                        4
                    )->orWhereNull(
                        'T_HeaderPesanan.StatusSP'
                    );

                });

                // Ambil CounterRev terbesar yang sudah ACC
                // untuk masing-masing nomor SP.
                $baseQuery->whereRaw("
                    ISNULL(T_HeaderPesanan.CounterRev, 0) = (

                        SELECT MAX(ISNULL(H2.CounterRev, 0))

                        FROM T_HeaderPesanan AS H2

                        WHERE H2.IDSuratPesanan =
                            T_HeaderPesanan.IDSuratPesanan

                        AND H2.IDJnsSuratPesanan =
                            T_HeaderPesanan.IDJnsSuratPesanan

                        AND (
                                H2.StatusSP = 4
                                OR H2.StatusSP IS NULL
                        )

                    )
                ");

            } elseif ((string) $statusFilter === 'NULL') {

                $baseQuery->whereNull(
                    'T_HeaderPesanan.StatusSP'
                );

            } elseif (
                $statusFilter !== null &&
                $statusFilter !== ''
            ) {

                $baseQuery->where(
                    'T_HeaderPesanan.StatusSP',
                    (int) $statusFilter
                );

            }



            // =====================================================
            // FILTER TANGGAL AWAL
            // BERLAKU UNTUK SEMUA DATA TERMASUK STATUS NULL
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
            // BERLAKU UNTUK SEMUA DATA TERMASUK STATUS NULL
            // =====================================================
            if ($request->filled('tgl_akhir')) {

                $baseQuery->whereDate(
                    'T_HeaderPesanan.Tgl_Pesan',
                    '<=',
                    $request->input('tgl_akhir')
                );

            }



        $totalData = (clone $baseQuery)->count('T_HeaderPesanan.IDSuratPesanan');

        if ($search !== '') {
            $baseQuery->where(function ($query) use ($search) {
                $query->where(
                    'T_HeaderPesanan.IDSuratPesanan',
                    'LIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'T_Customer.NamaCust',
                    'LIKE',
                    "%{$search}%"
                )
                ->orWhere(
                    'T_HeaderPesanan.Tgl_Pesan',
                    'LIKE',
                    "%{$search}%"
                );

            });
        }

        // =====================================================
        // EXPORT EXCEL
        // =====================================================
        if ($jenisStore === 'exportToExcel') {
            $sp = $baseQuery
                ->select(
                    'T_HeaderPesanan.IDSuratPesanan',
                    'T_HeaderPesanan.Tgl_Pesan',
                    'T_Customer.NamaCust',
                    'T_HeaderPesanan.StatusSP'
                )
                ->orderBy(
                    'T_HeaderPesanan.IDSuratPesanan',
                    'asc'
                )
                ->get();

            $data = $sp->map(function ($row) {
                if (is_null($row->StatusSP)) {
                    $status = 'BELUM ADA STATUS';
                } elseif ((int) $row->StatusSP === 1) {
                    $status = 'SAVED';
                } elseif ((int) $row->StatusSP === 2) {
                    $status = 'SUBMITTED';
                } elseif ((int) $row->StatusSP === 3) {
                    $status = 'ACC MANAGER';
                } elseif ((int) $row->StatusSP === 4) {
                    $status = 'ACC DIREKTUR';
                } elseif ((int) $row->StatusSP === 5) {
                    $status = 'BATAL';
                } else {
                    $status = 'BELUM ADA STATUS';
                }

                return [
                    'IDSuratPesanan' => $row->IDSuratPesanan,
                    'NamaCust'       => $row->NamaCust,
                    'Tgl_Pesan'      => $row->Tgl_Pesan,
                    'Status'         => $status,
                ];
            });

            return response()->json([
                'data' => $data->values()
            ]);
        }

        $totalFiltered = (clone $baseQuery)
            ->count('T_HeaderPesanan.IDSuratPesanan');

        $sp = $baseQuery
            ->select(
                'T_HeaderPesanan.IDSuratPesanan',
                'T_HeaderPesanan.CounterRev',
                'T_HeaderPesanan.Tgl_Pesan',
                'T_Customer.NamaCust',
                'T_HeaderPesanan.StatusSP'
            )
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->get();

        $data = [];

        foreach ($sp as $datasp) {
            $nestedData = [];
            $nestedData['IDSuratPesanan'] = $datasp->IDSuratPesanan;
            $nestedData['NamaCust'] = $datasp->NamaCust;
            $nestedData['Tgl_Pesan'] = substr($datasp->Tgl_Pesan, 0, 10);
            $nestedData['CounterRev'] = (int) ($datasp->CounterRev ?? 0);

            if (is_null($datasp->StatusSP)) {
                $nestedData['Status'] = 'BELUM ADA STATUS';
            } elseif ((int) $datasp->StatusSP === 1) {
                $nestedData['Status'] = 'SAVED';
            } elseif ((int) $datasp->StatusSP === 2) {
                $nestedData['Status'] = 'SUBMITTED';
            } elseif ((int) $datasp->StatusSP === 3) {
                $nestedData['Status'] = 'ACC MANAGER';
            } elseif ((int) $datasp->StatusSP === 4) {
                $nestedData['Status'] = 'ACC DIREKTUR';
            } elseif ((int) $datasp->StatusSP === 5) {
                $nestedData['Status'] = 'BATAL';
            } else {
                $nestedData['Status'] = 'BELUM ADA STATUS';
            }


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

            if (is_null($datasp->StatusSP) || (int) $datasp->StatusSP === 1 || (int) $datasp->StatusSP === 2 || (int) $datasp->StatusSP === 3 || (int) $datasp->StatusSP === 4) {
                $nestedData['Actions'] = '
                    <button
                        class="btn btn-sm btn-info"
                        onclick="openNewWindow(\'/penyesuaianEkspor/' .
                        $no_spValue .
                        '?counterRev=' . (int) ($datasp->CounterRev ?? 0) .
                        '\')">
                        &#x270E; Penyesuaian
                    </button>

                    <br>

                    <form
                        onsubmit="return confirm(\'Apakah Anda Yakin ?\');"
                        action="' . url('/batalSPEkspor/' . $no_spValue) . '"
                        method="POST"
                        enctype="multipart/form-data">

                        <button
                            type="submit"
                            class="btn btn-sm btn-danger">
                            <span>&#x1F5D1;</span> Batal SP
                        </button>

                        <input
                            type="hidden"
                            name="_token"
                            value="' . $csrfToken . '">
                    </form>
                ';

            } else {
                $nestedData['Actions'] = '
                    <button
                        class="btn btn-sm btn-info"
                        disabled>
                        &#x270E; Penyesuaian
                    </button>

                    <br>

                    <button
                        class="btn btn-sm btn-danger"
                        disabled>
                        <span>&#x1F5D1;</span> Batal SP
                    </button>
                ';
            }

            $data[] = $nestedData;
        }

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => intval($totalData),
            'recordsFiltered' => intval($totalFiltered),
            'data' => $data,
        ]);
    }
    public function create()
    {
        //ga dipake
        // $jenis_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP @Kode = ?', [1]);
        // $jenis_bayar = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBAYAR');

        //dipake
        $list_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_BLM_ACC');
        $mata_uang = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_MATAUANG');
        $jenis_harga = DB::connection('ConnSales')->table('T_JenisHargaBarangEksport')->select('*')->get();
        $list_billing = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_BILLING');
        $list_customer = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_ALL_CUSTOMER @Kode = ?', [1]);
        $list_sales = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SALES');
        $jenis_brg = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_JNSBRG');
        $kelompok_utama = DB::connection('ConnInventory')->select('exec SP_1486_SLS_LIST_TYPEBARANG');
        $list_satuan = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SATUAN');
        $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
        // dd($kelompok_utama);
        return view('Sales.Transaksi.SuratPesanan.CreateEkspor', compact('access', 'mata_uang', 'list_customer', 'list_sales', 'jenis_brg', 'kelompok_utama', 'list_satuan', 'list_sp', 'jenis_harga', 'list_billing'));
    }

    public function getKelompok($kelompokUtama)
    {
        $secondOptions = DB::connection('ConnInventory')->select('exec SP_1486_SLS_LIST_KELOMPOK @idKelUt = ?', [$kelompokUtama]);
        // Return the options as JSON data
        return response()->json($secondOptions);
    }
    public function getSubKelompok($kelompok)
    {
        $thirdOptions = DB::connection('ConnInventory')->select('exec SP_1486_SLS_LIST_SUBKEL @idKel = ?', [$kelompok]);
        // dd($thirdOptions);
        // Return the options as JSON data
        return response()->json($thirdOptions);
    }
    public function getKodeBarang($kodeBarang)
    {
        // dd($subKategori);
        $fourthOptions = DB::connection('ConnSales')->select('exec SP_4384_SELECT_KODE_BARANG @XKodeBarang = ?', [$kodeBarang]);
        // dd($fourthOptions);
        return response()->json($fourthOptions);
    }

    public function getNamaBarang($subKelompok)
    {
        // dd($subKategori);
        $fourthOptions = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_BARANG @idCorak = ?', [$subKelompok]);
        // dd($fourthOptions);
        return response()->json($fourthOptions);
    }
    function cekNoSP($no_sp)
    {
        $no_spValue = str_replace('.', '/', $no_sp);
        $cek_sp = DB::connection('ConnSales')->select('exec SP_1486_SLS_CEK_NO_SP @IdSuratPesanan = ?', [$no_spValue]);
        return response()->json($cek_sp);
    }
    function isiSatuanInv($idtype)
    {
        $satuan = DB::connection('ConnInventory')->select('exec SP_1486_SLS_LIST_TYPE @Kode = ?, @IdType = ?', [1, $idtype]);
        return response()->json($satuan);
    }
    function getDisplayBarangEkspor($idtype)
    {
        // $data = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_DETAIL_SP @IDBarang = ?, @Kode = ?', [$idtype, 2]);
        $data = DB::connection('ConnInventory')->table('VW_TYPE')->select('*')->where('IdType', '=', $idtype)->get();
        return response()->json($data);
    }
    function deleteDetailBarangEksport($idPesanan)
    {
        DB::connection('ConnSales')->statement('exec SP_1486_SLS_MAINT_DETAILPESANAN @Kode = ?, @IDPesanan = ?', [3, $idPesanan]);
        return response()->json("Id Pesanan " . $idPesanan . " sudah dihapus dari database!");
    }


    public function store(Request $request)
    {
        // Aksi dari tombol:
        // Save   = StatusSP 1
        // Proses = Submit = StatusSP 2
        $request->validate([
            'aksi_simpan' => 'nullable|in:save,submit',

            'dokumentasi' => 'nullable|array',
            'dokumentasi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',

            'dokumentasiProduksi' => 'nullable|array',
            'dokumentasiProduksi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
        ]);

        $statusSP = $request->input('aksi_simpan') === 'save' ? 1 : 2;

        $user = Auth::user()->NomorUser;

        // Dokumentasi Sales
        $dokumentasi = $this->encodeDokumentasiUpload(
            $request,
            'dokumentasi'
        );

        // Dokumentasi Produksi
        $dokumentasiProduksi = $this->encodeDokumentasiUpload(
            $request,
            'dokumentasiProduksi'
        );

        $jenis_sp = 3;
        $tgl_pesan = $request->tgl_pesan;
        $no_sp = $request->no_spText;
        $no_po = $request->no_po ?? "";
        $tgl_po = $request->tgl_po;
        $no_pi = $request->no_pi ?? "";
        $jenis_hargaBarang = $request->jenis_harga;
        $mata_uang = $request->mata_uang;

        $id_customer = explode(" -", $request->customer);

        $id_sales = $request->sales;
        $id_billing = $request->billing;

        $cargo_ready = $request->cargo_ready ?? "";
        $destination_port = $request->destination_port ?? "";
        $payment_terms = $request->payment_terms ?? "";
        $remarks_quantity = $request->remarks_quantity ?? "";
        $remarks_packing = $request->remarks_packing ?? "";
        $remarks_price = $request->remarks_price ?? "";
        $remarks_note = $request->remarks_note ?? "";

        $keterangan =
            $cargo_ready . " | " .
            $payment_terms . " | " .
            $remarks_quantity . " | " .
            $remarks_packing . " | " .
            $remarks_price . " | " .
            $destination_port . " | " .
            $remarks_note;

        $nomor_urut = $request->barang0;
        $nama_barang = $request->barang1;
        $nama_jenisPesanan = $request->barang2;
        $harga_satuan = $request->barang3;
        $qty_pesan = $request->barang4;
        $satuan_jual = $request->barang5;

        $general_specificationPI = $request->barang6;
        $general_specificationSP = $request->barang7;
        $keterangan_barang = $request->barang8;
        $size_code = $request->barang9;
        $rencana_kirim = $request->barang10;
        $ppn = $request->barang11;
        $id_jenisPesanan = $request->barang12;
        $kode_barang = $request->barang13;
        $id_type = $request->barang14;
        $id_pesanan = $request->barang15;
        $rencana_kirimCargoReady = $request->barang16;
        $ket_qty = $request->barang17;

        // Combine the individual arrays into a single array
        $combinedArray = [
            $general_specificationPI,
            $general_specificationSP,
            $keterangan_barang,
            $size_code,
            $rencana_kirimCargoReady,
            $nomor_urut,
            $ket_qty
        ];

        $uraian_pesanan = [];

        foreach ($combinedArray as $values) {
            foreach ($values as $index => $value) {
                if (!isset($uraian_pesanan[$index])) {
                    $uraian_pesanan[$index] = '';
                }

                $uraian_pesanan[$index] .=
                    ($uraian_pesanan[$index] === '' ? '' : ' | ') . $value;
            }
        }

        $uraian_pesanan = array_values($uraian_pesanan);

        $Lunas = null;
        $jenis_bayar = 2;
        $syarat_bayar = 0;
        $faktur_pjk = null;
        $kode = 1;

        $conn = DB::connection('ConnSales');

        try {

            $conn->beginTransaction();

            // ==========================================
            // MAINTENANCE HEADER
            // ==========================================

            $conn->statement(
                'exec SP_1486_SLS_MAINT_HEADERPESANAN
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
                    @IdBill = ?,
                    @IdMataUang = ?,
                    @SyaratBayar = ?,
                    @User_id = ?,
                    @Ket = ?,
                    @JnsFakturPjk = ?,
                    @JenisHargaBarang = ?',
                [
                    $kode,
                    $no_sp,
                    3,
                    $tgl_pesan,
                    $id_customer[1] ?? null,
                    $no_po,
                    $tgl_po,
                    $no_pi,
                    $jenis_bayar,
                    $id_sales,
                    $id_billing,
                    $mata_uang,
                    $syarat_bayar,
                    $user,
                    $keterangan,
                    $faktur_pjk,
                    $jenis_hargaBarang
                ]
            );

            // ==========================================
            // SIMPAN DOKUMENTASI SALES DAN PRODUKSI
            // ==========================================

            $dataDokumentasi = [];

            if ($dokumentasi !== null && $dokumentasi !== '') {
                $dataDokumentasi['Dokumentasi'] = $dokumentasi;
            }

            if ($dokumentasiProduksi !== null && $dokumentasiProduksi !== '') {
                $dataDokumentasi['DokumentasiProduksi'] = $dokumentasiProduksi;
            }

            if (!empty($dataDokumentasi)) {
                $conn->table('T_HeaderPesanan')
                    ->where('IDSuratPesanan', $no_sp)
                    ->update($dataDokumentasi);
            }

            // ==========================================
            // MAINTENANCE DETAIL PESANAN
            // ==========================================

            for ($i = 0; $i < count($kode_barang); $i++) {

                $conn->statement(
                    'exec SP_1486_SLS_MAINT_DETAILPESANAN
                        @Kode = ?,
                        @IDSuratPesanan = ?,
                        @KodeBarang = ?,
                        @IdBarang = ?,
                        @IdJnsBarang = ?,
                        @Qty = ?,
                        @Satuan = ?,
                        @HargaSatuan = ?,
                        @Discount = ?,
                        @UraianPesanan = ?,
                        @TglRencanaKirim = ?,
                        @Lunas = ?,
                        @PPN = ?,
                        @indek = ?',
                    [
                        $kode,
                        $no_sp,
                        $kode_barang[$i],
                        $id_type[$i],
                        $id_jenisPesanan[$i],
                        $qty_pesan[$i],
                        $satuan_jual[$i],
                        $harga_satuan[$i],
                        0.0,
                        $uraian_pesanan[$i],
                        $rencana_kirim[$i],
                        $Lunas,
                        $ppn[$i],
                        0.00
                    ]
                );
            }

            // ==========================================
            // UPDATE STATUS HEADER
            // ==========================================

            $conn->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->update([
                    'StatusSP' => $statusSP,
                    'UserInput' => trim((string) $user),
                    'TglInput' => now(),
                    'JenisSP' => 'E'
                ]);

            $conn->commit();

            $pesanStatus = $statusSP === 1
                ? 'berhasil disimpan dengan status SAVED.'
                : 'berhasil disubmit dengan status SUBMITTED.';

            return redirect()
                ->route('SuratPesananEkspor.index')
                ->with(
                    'success',
                    'Surat Pesanan ' . $no_sp . ' ' . $pesanStatus
                );

        } catch (\Throwable $e) {

            $conn->rollBack();

            \Log::error('STORE SURAT PESANAN EKSPOR ERROR', [
                'no_sp' => $no_sp,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'error' => 'Gagal menyimpan Surat Pesanan Ekspor: ' . $e->getMessage()
                ]);
        }
    }


    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $no_spValue = str_replace('.', '/', $id);

        $header_suratPesanan = DB::connection('ConnSales')->select(
            'exec SP_1486_SLS_LIST_SP_BLM_ACC @IDSURATPESANAN = ?, @Kode = ?',
            [$no_spValue, 1]
        );

        $detail_suratPesanan = DB::connection('ConnSales')->select(
            'exec SP_1486_SLS_LIST_DETAIL_SP @IDSURATPESANAN = ?, @Kode = ?',
            [$no_spValue, 1]
        );

        // Ambil dokumentasi Sales
        $dokumentasi = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IdSuratPesanan', $no_spValue)
            ->value('Dokumentasi');

        $dokumentasiArray = [];

        if (!empty($dokumentasi)) {
            $dokumentasiArray = array_values(
                array_filter(explode(',', $dokumentasi))
            );
        }

        // Ambil dokumentasi Produksi
        $dokumentasiProduksi = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->where('IdSuratPesanan', $no_spValue)
            ->value('DokumentasiProduksi');

        $dokumentasiProduksiArray = [];

        if (!empty($dokumentasiProduksi)) {
            $dokumentasiProduksiArray = array_values(
                array_filter(explode(',', $dokumentasiProduksi))
            );
        }

        // Urutan array harus sesuai dengan JavaScript
        $data = [
            $header_suratPesanan,
            $detail_suratPesanan,
            $dokumentasiArray,
            $dokumentasiProduksiArray
        ];

        return response()->json($data);
    }

    public function update(Request $request, $id)
    {
        // dd($request->all(), $id, "Masuk Update");
        $no_spValue = str_replace('.', '/', trim((string) $id));
        $user = Auth::user()->NomorUser;
        $jenis_sp = 3;
        $tgl_pesan = $request->tgl_pesan;
        $no_sp = $no_spValue;
        $no_po = $request->no_po ?? "";
        $tgl_po = $request->tgl_po;
        $no_pi = $request->no_pi ?? "";
        $jenis_hargaBarang = $request->jenis_harga;
        $mata_uang = $request->mata_uang;
        $id_customer = explode(" -", $request->customer);
        $id_sales = $request->sales;
        $id_billing = $request->billing;
        $cargo_ready = $request->cargo_ready ?? "";
        $destination_port = $request->destination_port ?? "";
        $payment_terms = $request->payment_terms ?? "";
        $remarks_quantity = $request->remarks_quantity ?? "";
        $remarks_packing = $request->remarks_packing ?? "";
        $remarks_price = $request->remarks_price ?? "";
        $remarks_note = $request->remarks_note ?? "";
        $keterangan =
            $cargo_ready . " | " .
            $payment_terms . " | " .
            $remarks_quantity . " | " .
            $remarks_packing . " | " .
            $remarks_price . " | " .
            $destination_port . " | " .
            $remarks_note;
        $nama_barang = $request->barang0;
        $nama_jenisPesanan = $request->barang1;
        $harga_satuan = $request->barang2;
        $qty_pesan = $request->barang3;
        $satuan_jual = $request->barang4;
        $general_specificationPI = $request->barang5;
        $general_specificationSP = $request->barang6;
        $keterangan_barang = $request->barang7;
        $size_code = $request->barang8;
        $rencana_kirim = $request->barang9;
        $ppn = $request->barang10;
        $id_jenisPesanan = $request->barang11;
        $kode_barang = $request->barang12;
        $id_type = $request->barang13;
        $id_pesanan = $request->barang14;
        $rencana_kirimCargoReady = $request->barang15;
        // Combine the individual arrays into a single array
        $combinedArray = [$general_specificationPI, $general_specificationSP, $keterangan_barang, $size_code, $rencana_kirimCargoReady];
        $uraian_pesanan = [];

        foreach ($combinedArray as $values) {
            foreach ($values as $index => $value) {
                if (!isset($uraian_pesanan[$index])) {
                    $uraian_pesanan[$index] = '';
                }
                $uraian_pesanan[$index] .= ($uraian_pesanan[$index] === '' ? '' : ' | ') . $value;
            }
        }

        $uraian_pesanan = array_values($uraian_pesanan); // Reindex the array to start from 0

        // dd($rencana_kirim);
        $Lunas = null;
        $jenis_bayar = 2;
        $syarat_bayar = 0;
        $faktur_pjk = null;
        $kode = 2;

        //maintenance header dulu yaw..
        DB::connection('ConnSales')->statement(
            'exec SP_1486_SLS_MAINT_HEADERPESANAN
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
        @IdBill = ?,
        @IdMataUang = ?,
        @SyaratBayar = ?,
        @User_id = ?,
        @Ket = ?,
        @JnsFakturPjk = ?,
        @JenisHargaBarang = ?',
            [$kode, $no_sp, 3, $tgl_pesan, $id_customer[1], $no_po, $tgl_po, $no_pi, $jenis_bayar, $id_sales, $id_billing, $mata_uang, $syarat_bayar, $user, $keterangan, $faktur_pjk, $jenis_hargaBarang],
        );

        // ==========================================
        // UPDATE DOKUMENTASI
        // ==========================================
        if ($request->hasFile('dokumentasi')) {
            $request->validate([
                'dokumentasi' => 'array',
                'dokumentasi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
            ]);

            $totalSize = 0;
            $dokumentasiBase64 = [];

            foreach ($request->file('dokumentasi') as $file) {
                $totalSize += $file->getSize();
                $dokumentasiBase64[] = base64_encode(
                    file_get_contents($file->getRealPath())
                );
            }

            if ($totalSize > (10 * 1024 * 1024)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([
                        'dokumentasi' => 'Total ukuran dokumentasi maksimal 10 MB.'
                    ]);
            }

            // Ambil dokumentasi lama
                $dokumentasiLama = DB::connection('ConnSales')
                    ->table('T_HeaderPesanan')
                    ->where('IdSuratPesanan', $no_sp)
                    ->value('Dokumentasi');

                $dokumentasiLamaArray = [];

                if (!empty($dokumentasiLama)) {
                    $dokumentasiLamaArray = array_values(
                        array_filter(
                            explode(',', $dokumentasiLama)
                        )
                    );
                }

                // Gabungkan dokumentasi lama + dokumentasi baru
                $dokumentasiGabungan = array_merge(
                    $dokumentasiLamaArray,
                    $dokumentasiBase64
                );

                DB::connection('ConnSales')
                    ->table('T_HeaderPesanan')
                    ->where('IdSuratPesanan', $no_sp)
                    ->update([
                        'Dokumentasi' => implode(',', $dokumentasiGabungan)
                    ]);
        }

        // kemudian beralih ke maintenance detail pesanan nich...
        for ($i = 0; $i < count($kode_barang); $i++) {
            if (is_null($id_pesanan[$i])) {
                DB::connection('ConnSales')->statement(
                    'exec SP_1486_SLS_MAINT_DETAILPESANAN @Kode = ?,
                @IDSuratPesanan = ?,
                @KodeBarang = ?,
                @IdBarang = ?,
                @IdJnsBarang = ?,
                @Qty = ?,
                @Satuan = ?,
                @HargaSatuan = ?,
                @Discount = ?,
                @UraianPesanan = ?,
                @TglRencanaKirim = ?,
                @Lunas = ?,
                @PPN = ?,
                @indek = ?',
                    [1, $no_sp, $kode_barang[$i], $id_type[$i], $id_jenisPesanan[$i], $qty_pesan[$i], $satuan_jual[$i], $harga_satuan[$i], 0.0, $uraian_pesanan[$i], $rencana_kirim[$i], $Lunas ?? null, $ppn[$i], 0.00],
                );
            } else {
                DB::connection('ConnSales')->statement(
                    'exec SP_1486_SLS_MAINT_DETAILPESANAN @Kode = ?,
                @IDSuratPesanan = ?,
                @IDPesanan = ?,
                @KodeBarang = ?,
                @IdBarang = ?,
                @IdJnsBarang = ?,
                @Qty = ?,
                @Satuan = ?,
                @HargaSatuan = ?,
                @Discount = ?,
                @UraianPesanan = ?,
                @TglRencanaKirim = ?,
                @Lunas = ?,
                @PPN = ?,
                @indek = ?',
                    [$kode, $no_sp, $id_pesanan[$i], $kode_barang[$i], $id_type[$i], $id_jenisPesanan[$i], $qty_pesan[$i], $satuan_jual[$i], $harga_satuan[$i], 0.0, $uraian_pesanan[$i], $rencana_kirim[$i], $Lunas ?? null, $ppn[$i], 0.00],
                );
            }

        }
        return redirect()->back()->with('success', 'Surat Pesanan ' . $no_sp . ' Sudah Diubah!');
    }

    public function destroy($id)
    {
        // dd($id, "Masuk Destroy");
        $no_spValue = str_replace('.', '/', $id);
        DB::connection('ConnSales')->statement('exec SP_1486_SLS_DEL_HEADER_DETAIL_PESANAN @IdSuratPesanan = ?', [$no_spValue]);
        return redirect()->back()->with('success', 'Surat Pesanan ' . $id . ' Sudah Dihapus!'); //->with(['success' => 'Data berhasil dihapus!']);
    }

    function penyesuaian(Request $request, $id)
    {
        $kode = 2;
        $no_spValue = str_replace('.', '/', trim((string) $id));
        // dd('Masuk Penyesuaian SP Ekspor', $id, $request->all(), $no_spValue);
        $user = Auth::user()->NomorUser;
        $jenis_sp = 3;
        $tgl_pesan = $request->tgl_pesan;
        $no_sp = $no_spValue;
        $no_po = $request->no_po ?? "";
        $tgl_po = $request->tgl_po;
        $no_pi = $request->no_pi ?? "";
        $jenis_hargaBarang = $request->jenis_harga;
        $mata_uang = $request->mata_uang;
        $id_customer = explode(" -", $request->customer);
        $id_sales = $request->sales;
        $id_billing = $request->billing;
        $cargo_ready = $request->cargo_ready ?? "";
        $destination_port = $request->destination_port ?? "";
        $payment_terms = $request->payment_terms ?? "";
        $remarks_quantity = $request->remarks_quantity ?? "";
        $remarks_packing = $request->remarks_packing ?? "";
        $remarks_price = $request->remarks_price ?? "";
        $remarks_note = $request->remarks_note ?? "";
        $keterangan =
            $cargo_ready . " | " .
            $payment_terms . " | " .
            $remarks_quantity . " | " .
            $remarks_packing . " | " .
            $remarks_price . " | " .
            $destination_port . " | " .
            $remarks_note;
        $nomor_urut = $request->barang0;
        $nama_barang = $request->barang1;
        $nama_jenisPesanan = $request->barang2;
        $harga_satuan = $request->barang3;
        $qty_pesan = $request->barang4;
        $satuan_jual = $request->barang5;
        // $satuan_jualPI = $request->barang6;
        $general_specificationPI = $request->barang6;
        $general_specificationSP = $request->barang7;
        $keterangan_barang = $request->barang8;
        $size_code = $request->barang9;
        $rencana_kirim = $request->barang10;
        $ppn = $request->barang11;
        $id_jenisPesanan = $request->barang12;
        $kode_barang = $request->barang13;
        $id_type = $request->barang14;
        $id_pesanan = $request->barang15;
        $rencana_kirimCargoReady = $request->barang16;
        $ket_qty = $request->barang20;
        // Combine the individual arrays into a single array
        $combinedArray = [$general_specificationPI, $general_specificationSP, $keterangan_barang, $size_code, $rencana_kirimCargoReady, $nomor_urut, $ket_qty];
        $uraian_pesanan = [];

        foreach ($combinedArray as $values) {
            foreach ($values as $index => $value) {
                if (!isset($uraian_pesanan[$index])) {
                    $uraian_pesanan[$index] = '';
                }
                $uraian_pesanan[$index] .= ($uraian_pesanan[$index] === '' ? '' : ' | ') . $value;
            }
        }

        $uraian_pesanan = array_values($uraian_pesanan); // Reindex the array to start from 0

        // dd($uraian_pesanan);
        $Lunas = $request->barang17;
        $jenis_bayar = 2;
        $syarat_bayar = 0;
        $faktur_pjk = null;


        DB::connection('ConnSales')->statement(
            'exec SP_1486_SLS_MAINT_HEADERPESANAN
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
        @IdBill = ?,
        @IdMataUang = ?,
        @SyaratBayar = ?,
        @User_id = ?,
        @Ket = ?,
        @JnsFakturPjk = ?,
        @JenisHargaBarang = ?',
            [$kode, $no_spValue, 3, $tgl_pesan, $id_customer[1], $no_po, $tgl_po, $no_pi, $jenis_bayar, $id_sales, $id_billing, $mata_uang, $syarat_bayar, $user, $keterangan, $faktur_pjk, $jenis_hargaBarang],
        );

        // ==================
        // UPDATE DOKUMENTASI SALES DAN PRODUKSI
        // ==================

        $request->validate([
            'dokumentasi' => 'nullable|array',
            'dokumentasi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
            'dokumentasiProduksi' => 'nullable|array',
            'dokumentasiProduksi.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
        ]);

        $dokumentasiFields = [
            'dokumentasi' => 'Dokumentasi',
            'dokumentasiProduksi' => 'DokumentasiProduksi'
        ];

        foreach ($dokumentasiFields as $field => $column) {

            $dokumentasiBaru = $this->encodeDokumentasiUpload(
                $request,
                $field
            );

            if ($dokumentasiBaru !== null) {

                $dokumentasiLama = DB::connection('ConnSales')
                    ->table('T_HeaderPesanan')
                    ->where('IdSuratPesanan', $no_spValue)
                    ->value($column);

                $dokumentasiGabungan = $this->gabungkanDokumentasi(
                    $dokumentasiLama,
                    $dokumentasiBaru
                );

                DB::connection('ConnSales')
                    ->table('T_HeaderPesanan')
                    ->where('IdSuratPesanan', $no_spValue)
                    ->update([
                        $column => $dokumentasiGabungan
                    ]);
            }
        }

        // kemudian beralih ke maintenance detail pesanan nich...
        for ($i = 0; $i < count($kode_barang); $i++) {
            if (is_null($id_pesanan[$i])) {
                DB::connection('ConnSales')->statement(
                    'exec SP_1486_SLS_MAINT_DETAILPESANAN @Kode = ?,
                @IDSuratPesanan = ?,
                @KodeBarang = ?,
                @IdBarang = ?,
                @IdJnsBarang = ?,
                @Qty = ?,
                @Satuan = ?,
                @HargaSatuan = ?,
                @Discount = ?,
                @UraianPesanan = ?,
                @TglRencanaKirim = ?,
                @Lunas = ?,
                @PPN = ?,
                @indek = ?',
                    [1, $no_spValue, $kode_barang[$i], $id_type[$i], $id_jenisPesanan[$i], $qty_pesan[$i], $satuan_jual[$i], $harga_satuan[$i], 0.0, $uraian_pesanan[$i], $rencana_kirim[$i], $Lunas[$i] ?? null, $ppn[$i], 0.00],
                );
            } else {
                DB::connection('ConnSales')->statement(
                    'exec SP_1486_SLS_MAINT_DETAILPESANAN @Kode = ?,
                @IDSuratPesanan = ?,
                @IDPesanan = ?,
                @KodeBarang = ?,
                @IdBarang = ?,
                @IdJnsBarang = ?,
                @Qty = ?,
                @Satuan = ?,
                @HargaSatuan = ?,
                @Discount = ?,
                @UraianPesanan = ?,
                @TglRencanaKirim = ?,
                @Lunas = ?,
                @PPN = ?,
                @indek = ?',
                    [$kode, $no_spValue, $id_pesanan[$i], $kode_barang[$i], $id_type[$i], $id_jenisPesanan[$i], $qty_pesan[$i], $satuan_jual[$i], $harga_satuan[$i], 0.0, $uraian_pesanan[$i], $rencana_kirim[$i], $Lunas[$i] ?? null, $ppn[$i], 0.00],
                );
            }
        }
        return redirect()->route('SuratPesananEkspor.index')->with('success', 'Surat Pesanan ' . $no_sp . ' Sudah Diubah!');
    }

    function batalSP($id)
    {
        // dd('Masuk Batal SP Ekspor', $id);

        $user = Auth::user()->NomorUser;
        $no_spValue = str_replace('.', '/', $id);

        $date = date('m/d/Y', strtotime('now'));

        $do1 = db::connection('ConnSales')->select('SELECT COUNT(dbo.T_DeliveryOrder.IDDO)
                                                    FROM dbo.T_DeliveryOrder INNER JOIN
                                                        dbo.T_DetailPesanan ON dbo.T_DeliveryOrder.IDPesanan = dbo.T_DetailPesanan.IDPesanan INNER JOIN
                                                        dbo.vw_prg_barang ON dbo.T_DetailPesanan.IDBarang = dbo.vw_prg_barang.IDBarang
                                                    WHERE (dbo.T_DeliveryOrder.Dikeluarkan IS NOT NULL OR
                                                        dbo.T_DeliveryOrder.Dikeluarkan IS NULL)
                                                        AND (dbo.T_DetailPesanan.IDSuratPesanan = \'' . $no_spValue . '\')
                                                        AND (dbo.T_DeliveryOrder.KetBatal IS NULL)');

        $do2 = db::connection('ConnSales')->select('SELECT COUNT(T_DeliveryOrder.IDDO)
                                                    FROM T_DeliveryOrder INNER JOIN
                                                        T_DetailPesanan ON T_DeliveryOrder.IDPesanan = T_DetailPesanan.IDPesanan INNER JOIN
                                                        VW_PRG_BARANG ON T_DetailPesanan.IDBarang = VW_PRG_BARANG.KodeBarang
                                                        AND T_DeliveryOrder.IdType = VW_PRG_BARANG.IDBarang
                                                    WHERE (T_DeliveryOrder.Dikeluarkan IS NOT NULL OR
                                                        T_DeliveryOrder.Dikeluarkan IS NULL)
                                                        AND (LEN(T_DetailPesanan.IDBarang) = \'9\')
                                                        AND (T_DeliveryOrder.KetBatal IS NULL)
                                                        AND (dbo.T_DetailPesanan.IDSuratPesanan = \'' . $no_spValue . '\')');

        $formula = db::connection('ConnSales')->select('SELECT COUNT(*)
                                                        FROM T_FormulaSP_KITE
                                                        GROUP BY NoSP
                                                        HAVING (NoSP = \'' . $no_spValue . '\')');

        // dd($do1[0]->{""}, $do2[0]->{""}, $formula);

        if ($do1[0]->{""} == 0 || $do2[0]->{""} == 0) {

            // Update status Surat Pesanan menjadi batal
            DB::connection('ConnSales')->statement("
                UPDATE T_HEADERPESANAN
                SET
                    deleted = '" . trim(Auth::user()->NomorUser) . " - " . $date . "',
                    StatusSP = 5
                WHERE IdSuratPesanan = '" . $no_spValue . "'
            ");

            // Update deleted
            db::connection('ConnSales')->statement('UPDATE T_HEADERPESANAN
                                                    SET deleted = \'' . trim(Auth::user()->NomorUser) . '\' +\' - \'+ \'' . $date . '\'
                                                    WHERE IdSuratPesanan = \'' . $no_spValue . '\'');

            if (!empty($formula)) {

                $pp = db::connection('ConnSales')->select('SELECT SUM(BahanPP) + SUM(AfalanPP)
                                                            FROM T_FormulaSP_KITE
                                                            WHERE (NoSP = \'' . $no_spValue . '\')');

                $pe = db::connection('ConnSales')->select('SELECT SUM(BahanPE) + SUM(AfalanPE)
                                                            FROM T_FormulaSP_KITE
                                                            WHERE (NoSP = \'' . $no_spValue . '\')');

                $mb = db::connection('ConnSales')->select('SELECT SUM(BahanMB) + SUM(AfalanMB)
                                                            FROM T_FormulaSP_KITE
                                                            WHERE (NoSP = \'' . $no_spValue . '\')');

                db::connection('ConnInventory')->statement('UPDATE SaldoKITE
                                                            SET SaldoPP = SaldoPP + ' . $pp . ',
                                                                SaldoPE = SaldoPE + ' . $pe . ',
                                                                SaldoMB = SaldoMB + ' . $mb . '');

                db::connection('ConnInventory')->statement('DELETE FROM T_FormulaSP_KITE
                                                            WHERE (NoSP = \'' . $no_spValue . '\')');
            }

            return redirect()->back()->with(
                'success',
                'Surat Pesanan ' . $no_spValue . ' Sudah Dibatalkan!'
            );

        } else {

            return redirect()->back()->with(
                'error',
                'Surat Pesanan ' . $no_spValue . ' Tidak Bisa Di Batalkan Karena Sudah Ada DO Yang Di ACC Maupun Permohonan DO!'
            );

        }
    }

    public function submitDraft(Request $request)
    {
        // ==========================================
        // VALIDASI REQUEST
        // ==========================================

        $request->validate([
            'no_spText' => 'required|string|max:50',

            'tgl_pesan' => 'required',
            'customer' => 'required',
            'sales' => 'required',
            'mata_uang' => 'required',
            'jenis_harga' => 'nullable',

            'barang0'  => 'required|array',
            'barang3'  => 'required|array|min:1',
            'barang4'  => 'required|array',
            'barang5'  => 'required|array',
            'barang10' => 'required|array',
            'barang11' => 'required|array',
            'barang12' => 'required|array',
            'barang13' => 'required|array',
            'barang14' => 'required|array',
            'barang15' => 'nullable|array',

            'barang17' => 'nullable|array',
            'barang20' => 'nullable|array',

            'dokumentasi' => 'nullable|array',
            'dokumentasi.*' =>
                'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
            'dokumentasiProduksi' => 'nullable|array',
            'dokumentasiProduksi.*' =>
                'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240',
        ]);

        $noSP = str_replace('.', '/', trim($request->no_spText));

        $conn = DB::connection('ConnSales');

        try {

            // ==========================================
            // MULAI TRANSACTION
            // ==========================================

            $conn->beginTransaction();

            $user = Auth::user()->NomorUser;

            // ==========================================
            // CEK HEADER SP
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

            // Pastikan SP merupakan Ekspor
            if ((int) $sp->IDJnsSuratPesanan !== 3) {
                $conn->rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Surat Pesanan bukan jenis Ekspor.'
                ], 422);
            }

            // ==========================================
            // VALIDASI STATUS
            // ==========================================

            $statusSebelum = $sp->StatusSP === null
                ? null
                : (int) $sp->StatusSP;

            if (
                $statusSebelum === null ||
                !in_array($statusSebelum, [1, 2, 3, 4], true)
            ) {
                $conn->rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Status SP tidak dapat melakukan Submit Draft.'
                ], 422);
            }

            // Status 1 menjadi 2.
            // Status 2, 3, dan 4 tetap.
            $statusSesudah = ($statusSebelum === 1)
                ? 2
                : $statusSebelum;

            // ==========================================
            // DATA HEADER
            // ==========================================

            $tglPesan = $request->tgl_pesan;

            $customer = explode(' -', $request->customer);
            $idCustomer = trim($customer[1] ?? $customer[0]);

            $noPO = $request->no_po ?? '';
            $tglPO = $request->tgl_po;
            $noPI = $request->no_pi ?? '';

            $idSales = $request->sales;
            $idBilling = $request->billing;
            $mataUang = $request->mata_uang;
            $jenisHarga = $request->jenis_harga;

            // ==========================================
            // KETERANGAN HEADER EKSPOR
            // ==========================================

            $cargoReady = $request->cargo_ready ?? '';
            $destinationPort = $request->destination_port ?? '';
            $paymentTerms = $request->payment_terms ?? '';
            $remarksQuantity = $request->remarks_quantity ?? '';
            $remarksPacking = $request->remarks_packing ?? '';
            $remarksPrice = $request->remarks_price ?? '';
            $remarksNote = $request->remarks_note ?? '';

            $keterangan = implode(' | ', [
                $cargoReady,
                $paymentTerms,
                $remarksQuantity,
                $remarksPacking,
                $remarksPrice,
                $destinationPort,
                $remarksNote
            ]);

            // ==========================================
            // DATA DETAIL EKSPOR
            // ==========================================

            $nomorUrut = $request->input('barang0', []);
            $namaBarang = $request->input('barang1', []);
            $namaJenisPesanan = $request->input('barang2', []);
            $hargaSatuan = $request->input('barang3', []);
            $qtyPesan = $request->input('barang4', []);
            $satuanJual = $request->input('barang5', []);

            $generalSpecificationPI = $request->input('barang6', []);
            $generalSpecificationSP = $request->input('barang7', []);
            $keteranganBarang = $request->input('barang8', []);
            $sizeCode = $request->input('barang9', []);

            $rencanaKirim = $request->input('barang10', []);
            $ppn = $request->input('barang11', []);
            $idJenisPesanan = $request->input('barang12', []);
            $kodeBarang = $request->input('barang13', []);
            $idType = $request->input('barang14', []);
            $idPesanan = $request->input('barang15', []);

            $rencanaKirimCargoReady = $request->input('barang16', []);
            $lunas = $request->input('barang17', []);
            $ketQty = $request->input('barang20', []);

            $jumlah = count($kodeBarang);

            if ($jumlah < 1) {
                throw new \Exception('Detail barang Surat Pesanan wajib diisi.');
            }

            // ==========================================
            // VALIDASI JUMLAH ARRAY
            // ==========================================

            $arrayWajib = [
                $hargaSatuan,
                $qtyPesan,
                $satuanJual,
                $rencanaKirim,
                $ppn,
                $idJenisPesanan,
                $idType,
            ];

            foreach ($arrayWajib as $array) {
                if (count($array) !== $jumlah) {
                    throw new \Exception(
                        'Jumlah data detail barang tidak konsisten.'
                    );
                }
            }

            // ==========================================
            // GABUNG URAIAN PESANAN EKSPOR
            // ==========================================

            $uraianPesanan = [];

            $combinedArray = [
                $generalSpecificationPI,
                $generalSpecificationSP,
                $keteranganBarang,
                $sizeCode,
                $rencanaKirimCargoReady,
                $nomorUrut,
                $ketQty
            ];

            foreach ($combinedArray as $values) {
                for ($i = 0; $i < $jumlah; $i++) {

                    $value = $values[$i] ?? '';

                    if (!isset($uraianPesanan[$i])) {
                        $uraianPesanan[$i] = '';
                    }

                    if ($value !== null && $value !== '') {
                        $uraianPesanan[$i] .=
                            ($uraianPesanan[$i] === '' ? '' : ' | ') . $value;
                    }
                }
            }

            // ==========================================
            // STATUS LUNAS
            // ==========================================

            $lunas = array_values($lunas);

            if (count($lunas) < $jumlah) {
                $lunas = array_pad($lunas, $jumlah, null);
            }

            if (count($lunas) !== $jumlah) {
                throw new \Exception(
                    'Jumlah data Status Lunas tidak konsisten.'
                );
            }

            // ==========================================
            // UPDATE HEADER SP YANG SAMA
            // ==========================================

            $conn->statement(
                'EXEC SP_1486_SLS_MAINT_HEADERPESANAN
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
                    @IdBill = ?,
                    @IdMataUang = ?,
                    @SyaratBayar = ?,
                    @User_id = ?,
                    @Ket = ?,
                    @JnsFakturPjk = ?,
                    @JenisHargaBarang = ?',
                [
                    2,
                    $noSP,
                    3,
                    $tglPesan,
                    $idCustomer,
                    $noPO,
                    $tglPO,
                    $noPI,
                    2,
                    $idSales,
                    $idBilling,
                    $mataUang,
                    0,
                    $user,
                    $keterangan,
                    null,
                    $jenisHarga
                ]
            );

            // ==========================================
            // UPDATE / INSERT DETAIL PESANAN
            // ==========================================

            for ($i = 0; $i < $jumlah; $i++) {

                $idDetail = $idPesanan[$i] ?? null;

                $statusLunasInput = strtoupper(
                    trim((string) ($lunas[$i] ?? ''))
                );

                // ======================================
                // DETAIL LAMA
                // ======================================

                if (!empty($idDetail)) {

                    $detailLama = $conn->table('T_DetailPesanan')
                        ->where('IDPesanan', $idDetail)
                        ->where('IDSuratPesanan', $noSP)
                        ->first();

                    if (!$detailLama) {
                        throw new \Exception(
                            'Detail pesanan ' . $idDetail .
                            ' tidak ditemukan pada SP ' . $noSP
                        );
                    }

                    // Jika Y, set Y.
                    // Jika kosong, pertahankan nilai sebelumnya.
                    $nilaiLunas = ($statusLunasInput === 'Y')
                        ? 'Y'
                        : $detailLama->Lunas;

                    $conn->statement(
                        'EXEC SP_1486_SLS_MAINT_DETAILPESANAN
                            @Kode = ?,
                            @IDSuratPesanan = ?,
                            @IDPesanan = ?,
                            @KodeBarang = ?,
                            @IdBarang = ?,
                            @IdJnsBarang = ?,
                            @Qty = ?,
                            @Satuan = ?,
                            @HargaSatuan = ?,
                            @Discount = ?,
                            @UraianPesanan = ?,
                            @TglRencanaKirim = ?,
                            @Lunas = ?,
                            @PPN = ?,
                            @indek = ?',
                        [
                            2,
                            $noSP,
                            $idDetail,
                            $kodeBarang[$i],
                            $idType[$i],
                            $idJenisPesanan[$i],
                            $qtyPesan[$i],
                            $satuanJual[$i],
                            $hargaSatuan[$i],
                            0.0,
                            $uraianPesanan[$i] ?? null,
                            $rencanaKirim[$i],
                            $nilaiLunas,
                            $ppn[$i],
                            0.00
                        ]
                    );

                    if ($statusLunasInput === 'Y') {
                        $conn->table('T_DetailPesanan')
                            ->where('IDPesanan', $idDetail)
                            ->where('IDSuratPesanan', $noSP)
                            ->update([
                                'Lunas' => 'Y'
                            ]);
                    }

                } else {

                    // ==================================
                    // DETAIL BARU
                    // ==================================

                    $nilaiLunasBaru = ($statusLunasInput === 'Y')
                        ? 'Y'
                        : null;

                    $conn->statement(
                        'EXEC SP_1486_SLS_MAINT_DETAILPESANAN
                            @Kode = ?,
                            @IDSuratPesanan = ?,
                            @KodeBarang = ?,
                            @IdBarang = ?,
                            @IdJnsBarang = ?,
                            @Qty = ?,
                            @Satuan = ?,
                            @HargaSatuan = ?,
                            @Discount = ?,
                            @UraianPesanan = ?,
                            @TglRencanaKirim = ?,
                            @Lunas = ?,
                            @PPN = ?,
                            @indek = ?',
                        [
                            1,
                            $noSP,
                            $kodeBarang[$i],
                            $idType[$i],
                            $idJenisPesanan[$i],
                            $qtyPesan[$i],
                            $satuanJual[$i],
                            $hargaSatuan[$i],
                            0.0,
                            $uraianPesanan[$i] ?? null,
                            $rencanaKirim[$i],
                            $nilaiLunasBaru,
                            $ppn[$i],
                            0.00
                        ]
                    );
                }
            }

            // ==========================================
            // SIMPAN DOKUMENTASI SALES DAN PRODUKSI
            // ==========================================

            $dokumentasiFields = [
                'dokumentasi' => 'Dokumentasi',
                'dokumentasiProduksi' => 'DokumentasiProduksi'
            ];

            foreach ($dokumentasiFields as $field => $column) {

                $dokumentasiBaru = $this->encodeDokumentasiUpload(
                    $request,
                    $field
                );

                if ($dokumentasiBaru !== null) {

                    $dokumentasiLama = $conn->table('T_HeaderPesanan')
                        ->where('IDSuratPesanan', $noSP)
                        ->value($column);

                    $dokumentasiGabungan = $this->gabungkanDokumentasi(
                        $dokumentasiLama,
                        $dokumentasiBaru
                    );

                    $conn->table('T_HeaderPesanan')
                        ->where('IDSuratPesanan', $noSP)
                        ->update([
                            $column => $dokumentasiGabungan
                        ]);
                }
            }

            // ==========================================
            // UPDATE STATUS HEADER
            // ==========================================

            if ($statusSebelum === 1) {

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
            // COMMIT
            // ==========================================

            $conn->commit();

            return response()->json([
                'success' => true,
                'message' => 'Surat Pesanan Ekspor ' . $noSP .
                    ' berhasil disubmit.',
                'IDSuratPesanan' => $noSP,
                'StatusSP' => $statusSesudah
            ]);

        } catch (\Throwable $e) {

            if ($conn->transactionLevel() > 0) {
                $conn->rollBack();
            }

            \Log::error('SUBMIT DRAFT SP EKSPOR ERROR', [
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

    public function encodeDokumentasiUpload(
        Request $request,
        string $field
    ): ?string {

        $files = $request->file($field, []);

        if (empty($files)) {
            return null;
        }

        if (!is_array($files)) {
            $files = [$files];
        }

        $request->validate([
            $field => 'nullable|array',
            $field . '.*' =>
                'file|mimes:jpg,jpeg,png,gif,webp,pdf|max:10240'
        ]);

        $totalSize = 0;
        $encodedFiles = [];

        foreach ($files as $file) {

            if (!$file || !$file->isValid()) {
                continue;
            }

            $totalSize += $file->getSize();

            $encodedFiles[] = base64_encode(
                file_get_contents($file->getRealPath())
            );
        }

        if ($totalSize > (10 * 1024 * 1024)) {

            throw \Illuminate\Validation\ValidationException::withMessages([
                $field => 'Total ukuran dokumentasi maksimal 10 MB.'
            ]);
        }

        return !empty($encodedFiles)
            ? implode(',', $encodedFiles)
            : null;
    }


    public function gabungkanDokumentasi(
        ?string $lama,
        ?string $baru
    ): ?string {

        $filesLama = !empty($lama)
            ? array_filter(explode(',', $lama))
            : [];

        $filesBaru = !empty($baru)
            ? array_filter(explode(',', $baru))
            : [];

        $gabungan = array_merge(
            array_values($filesLama),
            array_values($filesBaru)
        );

        return !empty($gabungan)
            ? implode(',', $gabungan)
            : null;
    }


}
