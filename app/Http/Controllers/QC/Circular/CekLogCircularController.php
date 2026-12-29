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
            $tgl_awal = $request->input('tgl_awal');
            $tgl_akhir = $request->input('tgl_akhir');
            $type_mesin = $request->input('type_mesin');
            $shift = $request->input('shift');
            $lokasi = $request->input('lokasi');

            // Konversi lokasi
            $id_lokasi = null;

            switch ($lokasi) {
                case 'Tropodo':
                    $id_lokasi = 0;
                    break;

                case 'Mojosari Gedung D':
                    $id_lokasi = 4;
                    break;

                case 'B':
                    // Menunggu kode Id_Lokasi Mojosari Gedung B
                    $id_lokasi = null;
                    break;
            }

            $results = DB::connection('ConnCircular')
                ->select(
                    'EXEC SP_4451_CekLogCL
                @kode = ?,
                @tgl_awal = ?,
                @tgl_akhir = ?,
                @type_mesin = ?,
                @shift = ?,
                @id_lokasi = ?',
                    [
                        1,
                        $tgl_awal,
                        $tgl_akhir,
                        $type_mesin,
                        $shift,
                        $id_lokasi
                    ]
                );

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

            return datatables($response)->make(true);

        } else if ($id == 'getDataMojosariB') {
            // dd($request->all());
            $tgl_awal = $request->input('tgl_awal');
            $tgl_akhir = $request->input('tgl_akhir');
            $type_mesin = $request->input('type_mesin');
            $shift = $request->input('shift');
            // $lokasi = $request->input('lokasi');
            $results = DB::connection('ConnCircularMojosari')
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

            $conn = DB::connection('ConnCircular');

            // Ambil seluruh data revisi
            $revisions = $conn->table('T_Log_Mesin_KOREKSI')
                ->where('Id_Log', $idLog)
                ->orderBy('Rev', 'asc')
                ->pluck('Rev');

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

                // =========================================
                // PENENTUAN USER DAN TIME
                // =========================================
                if ($table == 'T_Log_Mesin_KOREKSI' && $revision == 1) {

                    // Rev-0 (data awal)
                    $userColumn = 'Id_User';

                    $query->addSelect(
                        'L.Time_Catat as Time_Log'
                    );

                } else {

                    // Rev berikutnya dan Current Data
                    $userColumn = 'User_Koreksi';

                    $query->addSelect(
                        'L.Waktu_Koreksi as Time_Log'
                    );

                }

                // =========================================
                // JOIN DATABASE EDP
                // =========================================
                $query->leftJoin(
                    'EDP.dbo.UserMaster as U',
                    "L.$userColumn",
                    '=',
                    'U.NomorUser'
                );

                // Ambil NamaUser
                $query->addSelect(
                    'U.NamaUser as User_Log'
                );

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

                // Format tanggal
                $data->Tgl_Log = $data->Tgl_Log
                    ? Carbon::parse($data->Tgl_Log)->format('m/d/Y')
                    : null;

                $data->Time_Log = $data->Time_Log
                    ? Carbon::parse($data->Time_Log)->format('m/d/Y H:i')
                    : null;

                return $data;
            };

            $result = [];

            // =========================================
            // AMBIL SELURUH DATA REVISI
            // =========================================
            foreach ($revisions as $revision) {

                $data = $getLog(
                    'T_Log_Mesin_KOREKSI',
                    $revision
                );

                if ($data) {
                    $result[] = $data;
                }

            }

            // =========================================
            // AMBIL CURRENT DATA
            // =========================================
            $current = $getLog('T_Log_Mesin');

            if ($current) {
                $result[] = $current;
            }

            return response()->json([
                'data' => $result
            ]);
        } else if ($id == 'getDetailMojosariB') {

            $idLog = $request->input('id_log');

            $conn = DB::connection('ConnCircularMojosari');

            // Ambil seluruh data revisi
            $revisions = $conn->table('T_Log_Mesin_KOREKSI')
                ->where('Id_Log', $idLog)
                ->orderBy('Rev', 'asc')
                ->pluck('Rev');

            // Function mengambil data log
            $getLog = function ($table, $revision = null) use ($conn, $idLog) {

                $query = $conn->table($table . ' as L')
                    ->leftJoin('T_Mesin as M', 'L.Id_mesin', '=', 'M.Id_mesin')
                    ->leftJoin('T_Order as O', 'L.Id_order', '=', 'O.Id_order')
                    ->leftJoin('VW_TYPE_BARANG as B', 'O.Kode_barang', '=', 'B.KD_BRG')
                    ->leftJoin('VW_TYPE_BARANG as BW', 'O.A_kodebarang_warp', '=', 'BW.KD_BRG')
                    ->leftJoin('VW_TYPE_BARANG as WE', 'O.A_kodebarang_weft', '=', 'WE.KD_BRG')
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

                // =========================================
                // PENENTUAN USER DAN TIME
                // =========================================
                if ($table == 'T_Log_Mesin_KOREKSI' && $revision == 1) {

                    // Rev-0 (data awal)
                    $userColumn = 'Id_User';

                    $query->addSelect(
                        'L.Time_Catat as Time_Log'
                    );

                } else {

                    // Rev berikutnya dan Current Data
                    $userColumn = 'User_Koreksi';

                    $query->addSelect(
                        'L.Waktu_Koreksi as Time_Log'
                    );

                }

                // =========================================
                // JOIN DATABASE EDP
                // =========================================
                $query->leftJoin(
                    'EDP.dbo.UserMaster as U',
                    "L.$userColumn",
                    '=',
                    'U.NomorUser'
                );

                // Ambil NamaUser
                $query->addSelect(
                    'U.NamaUser as User_Log'
                );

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

                // Format tanggal
                $data->Tgl_Log = $data->Tgl_Log
                    ? Carbon::parse($data->Tgl_Log)->format('m/d/Y')
                    : null;

                $data->Time_Log = $data->Time_Log
                    ? Carbon::parse($data->Time_Log)->format('m/d/Y H:i')
                    : null;

                return $data;
            };

            $result = [];

            // =========================================
            // AMBIL SELURUH DATA REVISI
            // =========================================
            foreach ($revisions as $revision) {

                $data = $getLog(
                    'T_Log_Mesin_KOREKSI',
                    $revision
                );

                if ($data) {
                    $result[] = $data;
                }

            }

            // =========================================
            // AMBIL CURRENT DATA
            // =========================================
            $current = $getLog('T_Log_Mesin');

            if ($current) {
                $result[] = $current;
            }

            return response()->json([
                'data' => $result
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
