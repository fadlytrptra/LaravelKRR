<?php

namespace App\Http\Controllers\Sales\Cetak;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;
use App\Http\Controllers\HakAksesController;

class CetakSPController extends Controller
{
    //Display a listing of the resource.
    public function index()
    {
        // dd(now()->format('Y-m-d'));
        try {
            $date = now()->format('Y-m-d');
            $nosp = DB::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_CETAK @Kode = ?, @Tanggal = ?', [3, $date]);

            if (empty($nosp)) {
                throw new \Exception("No data returned from the stored procedure.");
            }

            $access = (new HakAksesController)->HakAksesFiturMaster('Sales');

            return view('Sales.Report.CetakSP', compact('nosp', 'access'));
        } catch (\Exception $e) {
            // Handle the exception here
            // You can log the error, display a custom error message, etc.
            // return view('error.view')->with('errorMessage', $e->getMessage());
            $access = (new HakAksesController)->HakAksesFiturMaster('Sales');
            // $nosp = [
            //     [
            //         'IDSuratPesanan' => 'No Data',
            //         'NamaCust' => 'No Data'
            //     ]
            // ];
            $dataArray = [
                [
                    'IDSuratPesanan' => 'NO DATA',
                    'NamaCust' => 'NO DATA',
                ]
            ];
            $nosp = array_map(function ($item) {
                return (object)$item;
            }, $dataArray);
            // dd($nosp);
            return view('Sales.Report.CetakSP', compact('nosp', 'access'));

        }
    }

    public function getSuratPesananSelect($tanggal)
    {
        $nosp = db::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_CETAK @Kode =?, @Tanggal =?', [3, $tanggal]);
        return response()->json($nosp);
    }

    public function getSuratPesananText($nosp)
    {
        $data = db::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_CETAK @Kode = ?, @IdSuratPesanan = ?', [2, $nosp]);
        return response()->json($data);
    }

    public function getJenisSp($nosp)
    {
        $jnssp = db::connection('ConnSales')->select('exec SP_1486_SLS_LIST_SP_CETAK @Kode = ?, @IdSuratPesanan = ?', [2, $nosp]);
        return response()->json($jnssp);
    }

    // public function getViewPrint($nosp)
    // {
    //     $data = db::connection('ConnSales')->select('Select * from VW_PRG_1486_SLS_CETAK_SP1 where NO_SP = ?', [$nosp]);
    //     return response()->json($data);
    // }

    public function getViewPrint($nosp)
    {
        $data = DB::connection('ConnSales')
            ->select(
                'SELECT * FROM VW_PRG_1486_SLS_CETAK_SP1 WHERE NO_SP = ?',
                [$nosp]
            );

        if (empty($data)) {
            return response()->json([]);
        }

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
            ->where('IDSuratPesanan', $nosp)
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
                    [
                        trim((string) $nomorUser)
                    ]
                )
                ->first();

            if (!$user) {
                return null;
            }

            if (empty($user->FotoTtd)) {
                return $user;
            }

            $fotoTtd = trim(
                (string) $user->FotoTtd
            );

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

            $mime = $finfo->buffer(
                $decoded
            );


            if (in_array(
                    $mime,
                    [
                        'image/jpeg',
                        'image/png',
                        'image/gif',
                        'image/webp'
                    ],
                    true
                )
            ) {

                $user->FotoTtd =
                    'data:' .
                    $mime .
                    ';base64,' .
                    $fotoTtd;

            } else {
                $user->FotoTtd = null;
            }
            return $user;
        };


        // =====================================================
        // TANDA TANGAN SALES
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
                ->where('IDSales', $header->IDSales)->first();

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

        $managerApproved =
            $header &&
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
        // TANDA TANGAN DIREKTUR
        // =====================================================

        $direktur = null;
        $fotoTtdDirektur = null;


        if ($header && !empty($header->AccDirektur) && !empty($header->TglAccDirektur)) {
            $direktur = $getFotoTtd($header->AccDirektur);

            if ($direktur && !empty($direktur->FotoTtd)) {
                $fotoTtdDirektur = $direktur->FotoTtd;
            }
        }


        // =====================================================
        // MASUKKAN DATA KE SETIAP ROW
        // =====================================================

        foreach ($data as $item) {

            // SALES
            $item->FotoTtd = $fotoTtdSales;

            // =================================================
            // MANAGER
            // =================================================

            // Gunakan kondisi yang sama dengan pengambilan foto
            $item->ManagerApproved = (bool) $managerApproved;

            $item->Manager = $manager->NamaUser ?? null;

            $item->FotoTtdManager = $fotoTtdManager;

            // =================================================
            // DIREKTUR
            // =================================================

            $item->DirekturApproved =
                $header &&
                !empty($header->AccDirektur) &&
                !empty($header->TglAccDirektur);

            $item->Direktur = $direktur->NamaUser ?? null;

            $item->FotoTtdDirektur = $fotoTtdDirektur;

            // =================================================
            // STATUS
            // =================================================

            $item->StatusSP = $header->StatusSP ?? null;

            $item->AccManager = $header->AccManager ?? null;

            $item->TglAccManager = $header->TglAccManager ?? null;

            $item->AccDirektur = $header->AccDirektur ?? null;

            $item->TglAccDirektur = $header->TglAccDirektur ?? null;

            // =================================================
            // COUNTER REV
            // =================================================

            $item->CounterRev = $header->CounterRev ?? null;
        }

        return response()->json($data);
    }

    //Show the form for creating a new resource.
    public function create()
    {
        //
    }

    // Store a newly created resource in storage.
    public function store(Request $request)
    {

    }

    //Display the specified resource.
    public function show($id)
    {
        //
    }

    //Show the form for editing the specified resource.
    public function edit($id)
    {
        //
    }

    //Update the specified resource in storage.
    public function update($id)
    {

    }

    //Remove the specified resource from storage.
    public function destroy($id)
    {
        //
    }
}
