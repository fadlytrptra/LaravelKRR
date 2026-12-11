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
        $no_sp = str_replace('.', '/', $no_spValue);

        $data = DB::connection('ConnSales')
            ->table('VW_SLS_4384_CETAK_SP_EKSPORT_LARAVEL')
            ->select('*')
            ->whereRaw("LTRIM(RTRIM(NO_SP)) = ?", [trim($no_sp)])
            ->get();

        if ($data->isEmpty()) {
            return response()->json([]);
        }

        // =====================================================
        // SPLIT DAN SORT URAIAN PESANAN
        // =====================================================

        $data = $data->map(function ($item) {
            $item->uraianPesananArray = explode(" | ", $item->UraianPesanan);

            if (isset($item->uraianPesananArray[5])) {
                $item->uraianPesananArray[5] = intval($item->uraianPesananArray[5]);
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
        // AMBIL HEADER SP + STATUS APPROVAL
        // =====================================================

        $header = DB::connection('ConnSales')
            ->table('T_HeaderPesanan')
            ->select([
                'IDSuratPesanan',
                'IDSales',
                'StatusSP',
                'CounterRev',
                'AccManager',
                'TglAccManager',
                'AccDirektur',
                'TglAccDirektur',
            ])
            ->where('IDSuratPesanan', $no_sp)
            ->first();

        // =====================================================
        // FUNCTION FORMAT TANDA TANGAN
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

            // Base64 tanpa prefix
            $decoded = base64_decode($fotoTtd, true);

            if ($decoded === false) {
                $user->FotoTtd = null;
                return $user;
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->buffer($decoded);

            if (in_array(
                $mime,
                [
                    'image/jpeg',
                    'image/png',
                    'image/gif',
                    'image/webp'
                ],
                true
            )) {

                $user->FotoTtd = 'data:' . $mime . ';base64,' . $fotoTtd;

            } else {
                $user->FotoTtd = null;
            }

            return $user;
        };

        // =====================================================
        // TANDA TANGAN SALES / PENERIMA ORDER
        // =====================================================

        $sales = null;
        $fotoTtdSales = null;

        if ($header && !empty($header->IDSales)) {

            $salesData = DB::connection('ConnSales')
                ->table('T_Sales')
                ->select([
                    'IDSales',
                    'NamaSales',
                    'ID_User',
                ])
                ->where('IDSales', $header->IDSales)
                ->first();

            if ($salesData && !empty($salesData->ID_User)) {

                $sales = $getFotoTtd($salesData->ID_User);

                if ($sales && !empty($sales->FotoTtd)) {
                    $fotoTtdSales = $sales->FotoTtd;
                }
            }
        }

        // =====================================================
        // TANDA TANGAN MANAGER
        // =====================================================

        $manager = null;
        $fotoTtdManager = null;

        if (
            $header &&
            (int) $header->StatusSP >= 3 &&
            !empty($header->AccManager) &&
            !empty($header->TglAccManager)
        ) {

            $manager = $getFotoTtd($header->AccManager);

            if ($manager && !empty($manager->FotoTtd)) {
                $fotoTtdManager = $manager->FotoTtd;
            }
        }

        // =====================================================
        // TANDA TANGAN DIREKTUR
        // =====================================================

        $direktur = null;
        $fotoTtdDirektur = null;

        if (
            $header &&
            !empty($header->AccDirektur) &&
            !empty($header->TglAccDirektur)
        ) {

            $direktur = $getFotoTtd($header->AccDirektur);

            if ($direktur && !empty($direktur->FotoTtd)) {
                $fotoTtdDirektur = $direktur->FotoTtd;
            }
        }

        // =====================================================
        // MASUKKAN DATA TANDA TANGAN KE SETIAP ROW
        // =====================================================

        foreach ($data as $item) {

            // Sales / Penerima Order
            $item->FotoTtd = $fotoTtdSales;

            // Manager
            $item->ManagerApproved = (
                $header &&
                (int) $header->StatusSP >= 3 &&
                !empty($header->AccManager) &&
                !empty($header->TglAccManager)
            );

            $item->Manager = $manager->NamaUser ?? null;
            $item->FotoTtdManager = $fotoTtdManager;

            // Direktur
            $item->DirekturApproved = (
                $header &&
                !empty($header->AccDirektur) &&
                !empty($header->TglAccDirektur)
            );

            $item->Direktur = $direktur->NamaUser ?? null;
            $item->FotoTtdDirektur = $fotoTtdDirektur;

            // Status approval
            $item->StatusSP = $header->StatusSP ?? null;

            $item->AccManager = $header->AccManager ?? null;
            $item->TglAccManager = $header->TglAccManager ?? null;

            $item->AccDirektur = $header->AccDirektur ?? null;
            $item->TglAccDirektur = $header->TglAccDirektur ?? null;
            // Counter Revisi
            $item->CounterRev = $header->CounterRev ?? null;
        }

        return response()->json($data);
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
