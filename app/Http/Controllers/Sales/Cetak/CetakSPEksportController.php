<?php

namespace App\Http\Controllers\Sales\Cetak;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\HakAksesController;
use DB;

class CetakSPEksportController extends Controller
{
    public function index()
    {
        $date = now()->format('Y-m-d');
        $nosp = db::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_CETAK @Kode = ?, @Tanggal = ?', [4, $date]);
        // dd($nosp);
        $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
        return view('Sales.Report.CetakSPEkspor', compact('access', 'nosp'));
    }
    public function getSuratPesananSelect($tanggal)
    {
        $nosp = db::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_CETAK @Kode =?, @Tanggal =?', [4, $tanggal]);
        return response()->json($nosp);
    }

    public function getSuratPesananText($no_spValue)
    {
        $no_sp = str_replace('.', '/', $no_spValue);
        $data = db::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_CETAK @Kode = ?, @IdSuratPesanan = ?', [2, $no_sp]);
        return response()->json($data);
    }

    public function getViewPrint($no_spValue)
    {
        try {

            $no_sp = str_replace('.', '/', $no_spValue);

            $conn = DB::connection('ConnSales');

            // =====================================================
            // 1. AMBIL HEADER COUNTER REV TERBESAR YANG SUDAH ACC MANAGER
            // =====================================================

            $header = $conn->table('T_HeaderPesanan')
                ->select([
                    'IDSuratPesanan',
                    'IDSales',
                    'StatusSP',
                    'CounterRev',

                    // Data header
                    'NO_PO',
                    'NO_PI',
                    'Tgl_Pesan',
                    'Tgl_PO',
                    'IDCust',
                    'IDPembayaran',
                    'IDBill',
                    'IDMataUang',
                    'JenisHargaBarang',
                    'Ket',
                    'SyaratBayar',

                    // Approval
                    'AccManager',
                    'TglAccManager',
                    'AccDirektur',
                    'TglAccDirektur',
                ])
                ->where('IDSuratPesanan', $no_sp)
                ->whereNull('Deleted')

                // Wajib sudah ACC Manager
                ->whereNotNull('AccManager')
                ->whereNotNull('TglAccManager')

                ->whereNotNull('AccDirektur')
                ->whereNotNull('TglAccDirektur')

                // Konsisten dengan aturan Cetak SP Lokal
                ->where(function ($query) {
                    $query->where('StatusSP', '>=', 3)
                        ->orWhereNull('StatusSP');
                })

                // CounterRev terbesar dari yang sudah ACC
                ->orderByRaw('ISNULL(CounterRev, 0) DESC')
                ->first();

            if (!$header) {

                \Log::warning('CETAK SP EKSPOR: Header ACC Manager tidak ditemukan', [
                    'no_sp' => $no_sp,
                ]);

                return response()->json([]);
            }

            // CounterRev yang benar-benar akan dicetak
            $counterRevTerpilih = (int) ($header->CounterRev ?? 0);


            // =====================================================
            // 2. AMBIL DETAIL BERDASARKAN COUNTER REV HEADER TERPILIH
            // =====================================================

            $detailTerpilih = $conn->table('T_DetailPesanan')
                ->where('IDSuratPesanan', $no_sp)
                ->whereRaw(
                    'ISNULL(CounterRev, 0) = ?',
                    [$counterRevTerpilih]
                )
                ->whereNotNull('IDPesanan')
                ->pluck('IDPesanan')
                ->map(function ($id) {
                    return trim((string) $id);
                })
                ->unique()
                ->values()
                ->all();

            if (empty($detailTerpilih)) {

                \Log::warning('CETAK SP EKSPOR: Detail revisi tidak ditemukan', [
                    'no_sp' => $no_sp,
                    'counterRev' => $counterRevTerpilih,
                ]);

                return response()->json([]);
            }


            // =====================================================
            // 3. AMBIL DATA DARI VIEW EKSPOR
            // VIEW TETAP DIGUNAKAN SEBAGAI SUMBER DATA
            // =====================================================

            $viewRaw = $conn->table('VW_SLS_4384_CETAK_SP_EKSPORT_LARAVEL')
                ->select('*')
                ->whereRaw(
                    "LTRIM(RTRIM(NO_SP)) = ?",
                    [trim($no_sp)]
                )
                ->get();

            if ($viewRaw->isEmpty()) {

                \Log::warning('CETAK SP EKSPOR: View tidak menghasilkan data', [
                    'no_sp' => $no_sp,
                    'counterRev' => $counterRevTerpilih,
                ]);

                return response()->json([]);
            }


            // =====================================================
            // 4. PASTIKAN IDPESANAN TERSEDIA PADA VIEW
            // =====================================================

            $kolomView = array_keys((array) $viewRaw->first());

            if (!in_array('IDPesanan', $kolomView, true)) {

                \Log::error('CETAK SP EKSPOR: Kolom IDPesanan tidak tersedia', [
                    'kolomView' => $kolomView,
                ]);

                return response()->json([
                    'error' => true,
                    'message' => 'Kolom IDPesanan tidak tersedia pada view ekspor.',
                ], 422);
            }


            // =====================================================
            // 5. FILTER DETAIL VIEW BERDASARKAN IDPESANAN
            // =====================================================

            // Gunakan prefix agar ID numerik dan ID dengan leading zero
            // tetap dibandingkan sebagai string.
            $detailSet = [];

            foreach ($detailTerpilih as $id) {
                $detailSet['ID:' . $id] = true;
            }

            $data = $viewRaw
                ->filter(function ($item) use ($detailSet) {

                    $idPesanan = trim(
                        (string) ($item->IDPesanan ?? '')
                    );

                    return $idPesanan !== ''
                        && isset($detailSet['ID:' . $idPesanan]);
                })

                // Satu IDPesanan hanya ditampilkan satu kali.
                ->unique(function ($item) {
                    return trim((string) ($item->IDPesanan ?? ''));
                })

                ->values();

            if ($data->isEmpty()) {

                \Log::warning('CETAK SP EKSPOR: IDPesanan tidak cocok dengan view', [
                    'no_sp' => $no_sp,
                    'counterRev' => $counterRevTerpilih,
                    'detailTerpilih' => $detailTerpilih,
                    'detailView' => $viewRaw->pluck('IDPesanan')->all(),
                ]);

                return response()->json([]);
            }


            // =====================================================
            // 6. AMBIL DATA CUSTOMER DARI HEADER TERPILIH
            // =====================================================

            $customer = $conn->table('T_Customer')
                ->where('IDCust', $header->IDCust)
                ->first();


            // =====================================================
            // 7. AMBIL DATA SALES DARI HEADER TERPILIH
            // =====================================================

            $salesData = $conn->table('T_Sales')
                ->select([
                    'IDSales',
                    'NamaSales',
                    'ID_User',
                ])
                ->where('IDSales', $header->IDSales)
                ->first();


            // =====================================================
            // 8. AMBIL JENIS PEMBAYARAN DAN BILLING
            // =====================================================

            $pembayaran = $conn->table('T_JnsBayar')
                ->where('IdPembayaran', $header->IDPembayaran)
                ->first();

            $billing = $conn->table('T_Billing')
                ->where('IDBill', $header->IDBill)
                ->first();

            $jenisHarga = $conn->table('T_JenisHargaBarangEksport')
                ->where('IdJenisHargaBarang', $header->JenisHargaBarang)
                ->first();


            // =====================================================
            // 9. TIMPA DATA HEADER VIEW DENGAN REVISI TERPILIH
            // =====================================================

            foreach ($data as $item) {

                // HEADER
                $item->NO_SP = $header->IDSuratPesanan;
                $item->NO_PO = $header->NO_PO;
                $item->NO_PI = $header->NO_PI;
                $item->TGL_SP = $header->Tgl_Pesan;
                $item->Tgl_PO = $header->Tgl_PO;

                $item->IDCust = $header->IDCust;
                $item->IDMataUang = $header->IDMataUang;

                $item->Ket = $header->Ket;
                $item->SyaratBayar = $header->SyaratBayar;

                // CUSTOMER
                if ($customer) {
                    $item->NamaCust = $customer->NamaCust;
                    $item->Alamat = $customer->Alamat;
                    $item->AlamatKirim = $customer->AlamatKirim;
                    $item->Kota = $customer->Kota;

                    $item->NoFax1 = $customer->NoFax1;
                    $item->NoFax2 = $customer->NoFax2;
                    $item->ContactPerson = $customer->ContactPerson;
                    $item->NoTelp1 = $customer->NoTelp1;
                    $item->NoTelp2 = $customer->NoTelp2;
                }

                // SALES
                if ($salesData) {
                    $item->NamaSales = $salesData->NamaSales;
                }

                // PEMBAYARAN
                $item->NamaPembayaran = $pembayaran->NamaPembayaran ?? null;

                // BILLING
                $item->NamaBill = $billing->NamaBill ?? null;

                // JENIS HARGA EKSPOR
                $item->JenisHargaBarang = $jenisHarga->JenisHargaBarang ?? null;

                // COUNTER REV
                $item->CounterRev = $counterRevTerpilih;
            }


            // =====================================================
            // 10. SPLIT DAN SORT URAIAN PESANAN
            // =====================================================

            $data = $data->map(function ($item) {

                $item->uraianPesananArray = explode(
                    " | ",
                    (string) ($item->UraianPesanan ?? '')
                );

                if (isset($item->uraianPesananArray[5])) {
                    $item->uraianPesananArray[5] =
                        intval($item->uraianPesananArray[5]);
                }

                return $item;
            });

            $dataArray = $data->toArray();

            usort($dataArray, function ($a, $b) {

                $uraianA = $a->uraianPesananArray;
                $uraianB = $b->uraianPesananArray;

                if (count($uraianA) >= 6 && count($uraianB) >= 6) {
                    return $uraianA[5] <=> $uraianB[5];
                }

                return 0;
            });

            $data = collect($dataArray);


            // =====================================================
            // 11. FUNCTION FORMAT TANDA TANGAN
            // =====================================================

            $getFotoTtd = function ($nomorUser) {

                if (empty($nomorUser)) {
                    return null;
                }

                $user = DB::connection('ConnEDP')
                    ->table('UserMaster')
                    ->select([
                        'NomorUser',
                        'NamaUser',
                        'FotoTtd',
                    ])
                    ->whereRaw(
                        "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?",
                        [trim((string) $nomorUser)]
                    )
                    ->first();

                if (!$user) {
                    return null;
                }

                if (empty($user->FotoTtd)) {
                    return $user;
                }

                $fotoTtd = trim((string) $user->FotoTtd);

                if (str_starts_with(strtolower($fotoTtd), 'data:image/')) {
                    $user->FotoTtd = $fotoTtd;
                    return $user;
                }

                // BASE64 TANPA PREFIX
                $decoded = base64_decode($fotoTtd, true);

                if ($decoded === false) {
                    $user->FotoTtd = null;
                    return $user;
                }

                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->buffer($decoded);

                if (in_array($mime, [
                    'image/jpeg',
                    'image/png',
                    'image/gif',
                    'image/webp'
                ], true)) {

                    $user->FotoTtd =
                        'data:' . $mime . ';base64,' . $fotoTtd;

                } else {
                    $user->FotoTtd = null;
                }

                return $user;
            };


            // =====================================================
            // 12. TANDA TANGAN SALES / PENERIMA ORDER
            // =====================================================

            $sales = null;
            $fotoTtdSales = null;

            if ($salesData && !empty($salesData->ID_User)) {

                $sales = $getFotoTtd($salesData->ID_User);

                if ($sales && !empty($sales->FotoTtd)) {
                    $fotoTtdSales = $sales->FotoTtd;
                }
            }


            // =====================================================
            // 13. TANDA TANGAN MANAGER
            // =====================================================

            $manager = null;
            $fotoTtdManager = null;

            $managerApproved =
                (
                    (int) $header->StatusSP >= 3 ||
                    is_null($header->StatusSP)
                ) &&
                !empty($header->AccManager) &&
                !empty($header->TglAccManager);

            if ($managerApproved) {

                $manager = $getFotoTtd($header->AccManager);

                if ($manager && !empty($manager->FotoTtd)) {
                    $fotoTtdManager = $manager->FotoTtd;
                }
            }


            // =====================================================
            // 14. TANDA TANGAN DIREKTUR
            // =====================================================

            $direktur = null;
            $fotoTtdDirektur = null;

            $direkturApproved =
                !empty($header->AccDirektur) &&
                !empty($header->TglAccDirektur);

            if ($direkturApproved) {

                $direktur = $getFotoTtd($header->AccDirektur);

                if ($direktur && !empty($direktur->FotoTtd)) {
                    $fotoTtdDirektur = $direktur->FotoTtd;
                }
            }


            // =====================================================
            // 15. MASUKKAN DATA APPROVAL KE SETIAP ROW
            // =====================================================

            foreach ($data as $item) {

                // SALES
                $item->FotoTtd = $fotoTtdSales;

                // MANAGER
                $item->ManagerApproved = (bool) $managerApproved;
                $item->Manager = $manager->NamaUser ?? null;
                $item->FotoTtdManager = $fotoTtdManager;

                // DIREKTUR
                $item->DirekturApproved = (bool) $direkturApproved;
                $item->Direktur = $direktur->NamaUser ?? null;
                $item->FotoTtdDirektur = $fotoTtdDirektur;

                // STATUS APPROVAL
                $item->StatusSP = $header->StatusSP;

                $item->AccManager = $header->AccManager;
                $item->TglAccManager = $header->TglAccManager;

                $item->AccDirektur = $header->AccDirektur;
                $item->TglAccDirektur = $header->TglAccDirektur;

                // COUNTER REVISI YANG DICETAK
                $item->CounterRev = $counterRevTerpilih;
            }


            // =====================================================
            // 16. RETURN DATA
            // =====================================================

            return response()->json($data->values());

        } catch (\Throwable $e) {

            \Log::error('ERROR CETAK SP EKSPOR', [
                'no_sp' => $no_spValue,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'error' => true,
                'message' => 'Terjadi kesalahan saat mengambil data Cetak SP Ekspor.',
            ], 500);
        }
    }



    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        //
    }
    public function show($id)
    {
        //
    }
    public function edit($id)
    {
        //
    }
    public function update(Request $request, $id)
    {
        //
    }
    public function destroy($id)
    {
        //
    }
}
