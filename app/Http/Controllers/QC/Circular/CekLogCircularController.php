<?php

namespace App\Http\Controllers\QC\Circular;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Log;
use App\Http\Controllers\HakAksesController;
use Exception;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CekLogCircularController extends Controller
{
    public function index()
    {
        $access = (new HakAksesController)->HakAksesFiturMaster('QC');
        $listTypeMesin = DB::connection('ConnCircular')
            ->table('T_Type_Mesin')
            ->select('IdType_Mesin', 'Type_Mesin')
            ->get();
        // $listLokasi = DB::connection('ConnTestQC')
        //     ->table('Lokasi')
        //     ->select('idLokasi', 'nama_lokasi')
        //     ->get();
        $listTypeMesin = collect($listTypeMesin)
            ->whereIn('IdType_Mesin', [13, 17])
            ->values();
        return view('QC.Circular.CekLogCircular', compact('access', 'listTypeMesin'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Request $request, $id)
    {
        if ($id == 'getData') {
            // dd($request->all());
            $tgl_awal = $request->input('tgl_awal');
            $tgl_akhir = $request->input('tgl_akhir');
            $type_mesin = $request->input('type_mesin');
            $shift = $request->input('shift');
            // $lokasi = $request->input('lokasi');
            $results = DB::connection('ConnCircular')
                ->select('EXEC SP_4451_CekLogCL @kode = ?, @tgl_awal = ?, @tgl_akhir = ?, @type_mesin = ?, @shift = ?', [1, $tgl_awal, $tgl_akhir, $type_mesin, $shift]);
            // dd($results);
            $response = [];
            foreach ($results as $row) {
                $response[] = [
                    'Id_Log' => trim($row->Id_Log),
                    'Tgl_Log' => Carbon::parse($row->Tgl_Log)->format('m/d/Y'),
                    'Tgl_Log_raw' => Carbon::parse($row->Tgl_Log)->format('Y-m-d'),
                    'Shift' => trim($row->Shift),
                    'Nama_mesin' => trim($row->Nama_mesin),
                    'Nama_Barang' => $row->Nama_Barang,
                    'Benang_WA' => $row->Benang_WA,
                    'Benang_WE' => $row->Benang_WE,
                    'Counter_mesin_awal' => $row->Counter_mesin_awal,
                    'Counter_mesin_akhir' => $row->Counter_mesin_akhir,
                    'A_rpm' => $row->A_rpm,
                    'Hasil_meter' => $row->Hasil_meter,
                    'Hasil_Kg' => $row->Hasil_Kg,
                    'Ket_Status_Log' => $row->Ket_Status_Log,
                    'Rev' => $row->Rev,
                ];
            }
            // dd($response);
            return datatables($response)->make(true);

        } else if ($id == 'getDetail') {

            $idLog = $request->input('id_log');
            $rev = $request->input('rev');

            $conn = DB::connection('ConnCircular');

            // Ambil total revisi
            $totalRev = $conn->table('T_Log_Mesin_KOREKSI')
                ->where('Id_Log', $idLog)
                ->max('Rev') ?? 0;

            // Tentukan revisi sebelumnya dan revisi yang dipilih
            if ($rev == 'current') {
                $revPrevious = $totalRev;
                $revCurrent = 'current';
            } else {
                $revCurrent = (int) $rev;
                $revPrevious = $revCurrent - 1;
            }

            // Function mengambil data log
            $getLog = function ($table, $revision = null) use ($conn, $idLog) {

                $query = $conn->table($table . ' as L')
                    ->leftJoin('T_Mesin as M', 'L.Id_mesin', '=', 'M.Id_mesin')
                    ->leftJoin('T_Order as O', 'L.Id_order', '=', 'O.Id_order')
                    ->leftJoin('VW_TYPE_BARANG as B', 'O.Kode_barang', '=', 'B.KD_BRG')
                    ->leftJoin('VW_TYPE_BENANG as BW', 'O.A_kodebarang_warp', '=', 'BW.KD_BRG')
                    ->leftJoin('VW_TYPE_BENANG as WE', 'O.A_kodebarang_weft', '=', 'WE.KD_BRG')
                    ->leftJoin('T_Status_Log as S', 'L.Status_log', '=', 'S.Id_status')
                    ->where('L.Id_Log', $idLog)
                    ->select(
                        'L.Id_Log',
                        'L.Tgl_Log',
                        'L.Status_log',
                        'S.Keterangan as Ket_Status_Log',
                        'L.Shift',
                        'M.Nama_mesin',
                        'B.NAMA_BRG as Nama_Barang',
                        'BW.NAMA_BRG as Benang_WA',
                        'WE.NAMA_BRG as Benang_WE',
                        'L.Counter_mesin_awal',
                        'L.Counter_mesin_akhir',
                        'L.A_rpm',
                        'L.Hasil_Kg'
                    )
                    ->selectRaw("
            ISNULL(L.Counter_mesin_akhir, 0)
            - ISNULL(L.Counter_mesin_awal, 0) AS Hasil_meter
        ");

                // Penentuan User dan Time
                if ($table == 'T_Log_Mesin_KOREKSI' && $revision == 1) {

                    // Rev-1
                    $query->addSelect(
                        'L.Id_User as User_Log',
                        'L.Time_Catat as Time_Log'
                    );

                } else {

                    // Rev-2 ke atas dan Current Data
                    $query->addSelect(
                        'L.User_Koreksi as User_Log',
                        'L.Waktu_Koreksi as Time_Log'
                    );

                }

                // Filter Rev jika mengambil data koreksi
                if ($revision !== null) {
                    $query->where('L.Rev', $revision);
                }

                $data = $query->first();

                if (!$data) {
                    return null;
                }

                $data->Rev = $revision !== null
                    ? $revision
                    : 'Current';

                $data->Tgl_Log = $data->Tgl_Log
                    ? Carbon::parse($data->Tgl_Log)->format('m/d/Y')
                    : null;

                $data->Time_Log = $data->Time_Log
                    ? Carbon::parse($data->Time_Log)->format('m/d/Y H:i')
                    : null;

                return $data;
            };

            // Table Detail 1: Data sebelumnya
            $previous = null;

            if ($revPrevious > 0) {
                $previous = $getLog(
                    'T_Log_Mesin_KOREKSI',
                    $revPrevious
                );
            }

            // Table Detail 2: Data yang dipilih
            if ($revCurrent == 'current') {

                $current = $getLog('T_Log_Mesin');

            } else {

                $current = $getLog(
                    'T_Log_Mesin_KOREKSI',
                    $revCurrent
                );

            }

            return response()->json([
                'previous' => $previous,
                'current' => $current,
            ]);
        }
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
