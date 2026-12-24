<?php

namespace App\Http\Controllers\Circular;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Log;
use App\Http\Controllers\HakAksesController;
use Exception;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EffisiensiController extends Controller
{
    public function index()
    {
        $access = (new HakAksesController)->HakAksesFiturMaster('Circular');
        return view('Circular.laporanCircular.Effisiensi', compact('access'));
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
        if ($id == 'prosesLapEffisiensi') {

            $tanggal = $request->tanggal;

            try {
                DB::connection('ConnCircular')->transaction(function () use ($tanggal) {

                    // 1. Hapus data laporan lama
                    // DB::connection('ConnCircular')
                    //     ->table('T_Laporan_Eff')
                    //     ->delete();
                    // $cekTanggal = DB::connection('ConnCircular')
                    //     ->table('T_Laporan_EffTEMP')
                    //     ->whereDate('Tanggal', $tanggal)
                    //     ->exists();

                    // // 2. Jika tanggal sudah ada, hapus seluruh data pada tanggal tersebut
                    // if ($cekTanggal) {
                    //     DB::connection('ConnCircular')
                    //         ->table('T_Laporan_EffTEMP')
                    //         ->whereDate('Tanggal', $tanggal)
                    //         ->delete();
                    // }
 
                    // // 3. Ambil data dari T_Laporan_Eff yang memiliki Id_Order
                    // $data = DB::connection('ConnCircular')
                    //     ->table('T_Laporan_Eff')
                    //     ->whereDate('Tanggal', $tanggal)
                    //     ->whereNotNull('Id_Order')
                    //     ->selectRaw("
                    //         '1' AS Id_Lokasi,
                    //         Id_Lap,
                    //         Tanggal,
                    //         No_Mesin,
                    //         Id_Order,
                    //         Rpm_P,
                    //         Eff_P,
                    //         Mtr_P,
                    //         Rpm_S,
                    //         Eff_S,
                    //         Mtr_S,
                    //         Rpm_M,
                    //         Eff_M,
                    //         Mtr_M,
                    //         Rata_Eff,
                    //         Tot_Mtr,
                    //         Ket,
                    //         Rata_KetP,
                    //         Rata_KetS,
                    //         Rata_KetM,
                    //         SubEff,
                    //         Rata_Mtr,
                    //         Rpm,
                    //         AfalanWA,
                    //         AfalanWE,
                    //         EfektivitasMesin
                    //     ")
                    //     ->get();

                    // // 4. Insert data ke T_Laporan_EffTEMP
                    // if ($data->isNotEmpty()) {

                    //     $insertData = $data->map(function ($item) {
                    //         return (array) $item;
                    //     })->toArray();

                    //     // Insert bertahap, maksimal 100 baris per query
                    //     foreach (array_chunk($insertData, 50) as $chunk) {

                    //         DB::connection('ConnCircular')
                    //             ->table('T_Laporan_EffTEMP')
                    //             ->insert($chunk);
                    //     }
                    // }

                    // 5. Hapus seluruh data T_Laporan_Eff
                    DB::connection('ConnCircular')
                        ->table('T_Laporan_Eff')
                        ->delete();

                    // 2. Ambil satu data untuk setiap kombinasi mesin dan Id_Order
                    $rows = DB::connection('ConnCircular')
                        ->table('INF_Effisiensi as a')
                        ->join('T_Group as b', 'a.Id_Group', '=', 'b.Id_Group')
                        ->whereDate('a.Tgl_Log', $tanggal)
                        ->whereNotIn('a.Id_Lokasi', [4, 5])
                        ->whereIn('a.Status_log', ['01', '03'])
                        ->whereNotNull('a.Id_Order')
                        ->selectRaw('
                    a.Nama_mesin,
                    a.Id_Order,
                    MAX(a.Id_Group) AS Id_Group,
                    MAX(b.Keterangan) AS Keterangan,
                    SUM(a.AfalanWA) AS AfalanWA,
                    SUM(a.AfalanWE) AS AfalanWE
                ')
                        ->groupBy('a.Nama_mesin', 'a.Id_Order')
                        ->orderBy('a.Nama_mesin')
                        ->orderBy('a.Id_Order')
                        ->get();

                    foreach ($rows as $row) {

                        $NmMesin = $row->Nama_mesin;
                        $IdOrder = $row->Id_Order;
                        $IdGroup = $row->Id_Group;
                        $Ket = $row->Keterangan;

                        // Afalan berdasarkan mesin dan order
                        $AfalanWA = $row->AfalanWA;
                        $AfalanWE = $row->AfalanWE;

                        $AfalanWA = ($AfalanWA == 0 || $AfalanWA == '.00')
                            ? 0
                            : round((float) $AfalanWA);

                        $AfalanWE = ($AfalanWE == 0 || $AfalanWE == '.00')
                            ? 0
                            : round((float) $AfalanWE);

                        // 3. Variabel shift
                        $shifts = ['P', 'S', 'M'];

                        $eff = [];
                        $mtr = [];
                        $kg = [];
                        $rpm = [];
                        $rata_ket = [];

                        foreach ($shifts as $shift) {

                            // 4a. Hasil meter dan KG berdasarkan Id_Order
                            // Menggunakan status 01 dan 03
                            $dataTotal = DB::connection('ConnCircular')
                                ->table('INF_Effisiensi')
                                ->whereDate('Tgl_Log', $tanggal)
                                ->where('Shift', $shift)
                                ->where('Nama_mesin', $NmMesin)
                                ->where('Id_Order', $IdOrder)
                                ->whereNotIn('Id_Lokasi', [4, 5])
                                ->whereIn('Status_log', ['01', '03'])
                                ->selectRaw('
                            SUM(Hasil_Meter) AS Hasil_Meter,
                            SUM(Hasil_Kg) AS Hasil_Kg
                        ')
                                ->first();

                            // 4b. Efisiensi dan RPM berdasarkan Id_Order
                            // Prioritas pertama: Status_log 01
                            $dataEff = DB::connection('ConnCircular')
                                ->table('INF_Effisiensi')
                                ->whereDate('Tgl_Log', $tanggal)
                                ->where('Shift', $shift)
                                ->where('Nama_mesin', $NmMesin)
                                ->where('Id_Order', $IdOrder)
                                ->whereNotIn('Id_Lokasi', [4, 5])
                                ->where('Status_log', '01')
                                ->selectRaw('
                            AVG(Effisiensi) AS Effisiensi,

                            COALESCE(
                                SUM(
                                    CASE
                                        WHEN A_Rpm IS NOT NULL
                                        THEN CAST(A_Rpm AS DECIMAL(18,4))
                                             * CAST(Hasil_Meter AS DECIMAL(18,4))
                                        ELSE 0
                                    END
                                )
                                /
                                NULLIF(
                                    SUM(
                                        CASE
                                            WHEN A_Rpm IS NOT NULL
                                            THEN CAST(Hasil_Meter AS DECIMAL(18,4))
                                            ELSE 0
                                        END
                                    ),
                                    0
                                ),
                                0
                            ) AS Rpm
                        ')
                                ->first();

                            // Jika Status_log 01 tidak ada, gunakan Status_log 03
                            if (!$dataEff || $dataEff->Effisiensi === null) {

                                $dataEff = DB::connection('ConnCircular')
                                    ->table('INF_Effisiensi')
                                    ->whereDate('Tgl_Log', $tanggal)
                                    ->where('Shift', $shift)
                                    ->where('Nama_mesin', $NmMesin)
                                    ->where('Id_Order', $IdOrder)
                                    ->whereNotIn('Id_Lokasi', [4, 5])
                                    ->where('Status_log', '03')
                                    ->selectRaw('
                                AVG(Effisiensi) AS Effisiensi,

                                COALESCE(
                                    SUM(
                                        CASE
                                            WHEN A_Rpm IS NOT NULL
                                            THEN CAST(A_Rpm AS DECIMAL(18,4))
                                                 * CAST(Hasil_Meter AS DECIMAL(18,4))
                                            ELSE 0
                                        END
                                    )
                                    /
                                    NULLIF(
                                        SUM(
                                            CASE
                                                WHEN A_Rpm IS NOT NULL
                                                THEN CAST(Hasil_Meter AS DECIMAL(18,4))
                                                ELSE 0
                                            END
                                        ),
                                        0
                                    ),
                                    0
                                ) AS Rpm
                            ')
                                    ->first();
                            }

                            $eff[$shift] = $dataEff->Effisiensi ?? 0;
                            $mtr[$shift] = $dataTotal->Hasil_Meter ?? 0;
                            $kg[$shift] = $dataTotal->Hasil_Kg ?? 0;
                            $rpm[$shift] = $dataEff->Rpm ?? 0;

                            // 4c. Rata-rata keterangan berdasarkan Id_Order
                            // Hanya status 01
                            $sumEff = DB::connection('ConnCircular')
                                ->table('INF_Effisiensi')
                                ->where('Id_Group', $IdGroup)
                                ->where('Id_Order', $IdOrder)
                                ->where('Shift', $shift)
                                ->whereDate('Tgl_Log', $tanggal)
                                ->where('Effisiensi', '<>', 0)
                                ->where('Status_log', '01')
                                ->whereNotIn('Id_Lokasi', [4, 5])
                                ->selectRaw('
                            SUM(Effisiensi) AS sumEff,
                            COUNT(Effisiensi) AS cnt
                        ')
                                ->first();

                            $rata_ket[$shift] = ($sumEff->cnt ?? 0) > 0
                                ? $sumEff->sumEff / $sumEff->cnt
                                : 0;
                        }

                        // 5. Hitung rata-rata efisiensi per Id_Order
                        $JmlEff = collect([
                            $eff['P'],
                            $eff['S'],
                            $eff['M']
                        ])->filter(fn($v) => $v > 0)->count();

                        $TotalMtr =
                            $mtr['P'] +
                            $mtr['S'] +
                            $mtr['M'];

                        $RataEff = $TotalMtr > 0
                            ? (
                                ($eff['P'] * $mtr['P']) +
                                ($eff['S'] * $mtr['S']) +
                                ($eff['M'] * $mtr['M'])
                            ) / $TotalMtr
                            : 0;

                        $RataMtr = $JmlEff > 0 && $TotalMtr > 0
                            ? $TotalMtr / $JmlEff
                            : 0;

                        // 6. Ambil ID_Lap terakhir
                        $IdLap = (DB::connection('ConnCircular')
                            ->table('T_Laporan_Eff')
                            ->max('Id_Lap') ?? 0) + 1;

                        // 7. Insert satu baris untuk setiap mesin dan Id_Order
                        DB::connection('ConnCircular')
                            ->table('T_Laporan_Eff')
                            ->insert([
                                'Id_Lap' => $IdLap,
                                'Tanggal' => $tanggal,
                                'No_mesin' => $NmMesin,

                                'Id_Order' => $IdOrder,

                                'Eff_P' => $eff['P'],
                                'Mtr_P' => $mtr['P'],

                                'Eff_S' => $eff['S'],
                                'Mtr_S' => $mtr['S'],

                                'Eff_M' => $eff['M'],
                                'Mtr_M' => $mtr['M'],

                                'Rpm_P' => $rpm['P'],
                                'Rpm_S' => $rpm['S'],
                                'Rpm_M' => $rpm['M'],

                                'Rata_Eff' => $RataEff,
                                'Rata_Mtr' => $RataMtr,

                                'Tot_Mtr' => $TotalMtr,

                                'Ket' => $Ket,

                                'Rata_KetP' => $rata_ket['P'],
                                'Rata_KetS' => $rata_ket['S'],
                                'Rata_KetM' => $rata_ket['M'],

                                'AfalanWA' => $AfalanWA,
                                'AfalanWE' => $AfalanWE,
                            ]);
                    }

                    // 8. Hitung rata-rata SO/ST
                    // Tetap menggunakan keseluruhan data, bukan per Id_Order
                    $TEff = [];
                    $TBagi = [];
                    $rata = [];

                    foreach (['P', 'S', 'M'] as $shift) {

                        $sum = DB::connection('ConnCircular')
                            ->table('INF_Effisiensi')
                            ->where('Shift', $shift)
                            ->whereDate('Tgl_Log', $tanggal)
                            ->where('Effisiensi', '<>', 0)
                            ->where('Status_log', '01')
                            ->whereNotIn('Id_Group', ['02', '03'])
                            ->whereNotIn('Id_Lokasi', [4, 5])
                            ->selectRaw('
                        SUM(Effisiensi) AS sumEff,
                        COUNT(Effisiensi) AS cnt
                    ')
                            ->first();

                        $TEff[$shift] = $sum->sumEff ?? 0;
                        $TBagi[$shift] = $sum->cnt ?? 0;

                        $rata[$shift] = ($TBagi[$shift] ?? 0) > 0
                            ? $TEff[$shift] / $TBagi[$shift]
                            : 0;
                    }

                    $IdLap = (DB::connection('ConnCircular')
                        ->table('T_Laporan_Eff')
                        ->max('Id_Lap') ?? 0) + 1;

                    DB::connection('ConnCircular')
                        ->table('T_Laporan_Eff')
                        ->insert([
                            'Id_Lap' => $IdLap,
                            'Tanggal' => $tanggal,
                            'Ket' => 'ZZ Terakhir Rata-Rata SO dan ST',
                            'Rata_KetP' => $rata['P'],
                            'Rata_KetS' => $rata['S'],
                            'Rata_KetM' => $rata['M'],
                        ]);

                    // 9. Update SubEff
                    $subEffs = DB::connection('ConnCircular')
                        ->table('T_Laporan_Eff')
                        ->select(
                            'Ket',
                            DB::raw('SUM(Rata_Eff) as SumEff'),
                            DB::raw('COUNT(*) as Cnt')
                        )
                        ->whereNotNull('Ket')
                        ->where('Rata_Eff', '>', 0)
                        ->groupBy('Ket')
                        ->get();

                    foreach ($subEffs as $s) {

                        $subVal = ($s->Cnt > 0)
                            ? $s->SumEff / $s->Cnt
                            : 0;

                        DB::connection('ConnCircular')
                            ->table('T_Laporan_Eff')
                            ->where('Ket', $s->Ket)
                            ->update([
                                'SubEff' => $subVal
                            ]);
                    }

                    // 10. Update EfektivitasMesin
                    $effMesin = DB::connection('ConnCircular')
                        ->table('T_Group as g')
                        ->join(
                            'T_Laporan_Eff as l',
                            'g.Keterangan',
                            '=',
                            'l.Ket'
                        )
                        ->select(
                            'g.Id_Group',
                            'g.JumlahMesin',
                            'l.Ket',
                            DB::raw('SUM(l.Rata_Eff) as TotalEff')
                        )
                        ->groupBy(
                            'g.Id_Group',
                            'g.JumlahMesin',
                            'l.Ket'
                        )
                        ->get();

                    foreach ($effMesin as $em) {

                        $val = ($em->JumlahMesin ?? 0) > 0
                            ? $em->TotalEff / $em->JumlahMesin
                            : 0;

                        DB::connection('ConnCircular')
                            ->table('T_Laporan_Eff')
                            ->where('Ket', $em->Ket)
                            ->update([
                                'EfektivitasMesin' => $val
                            ]);
                    }

                    $cekTanggal = DB::connection('ConnCircular')
                        ->table('T_Laporan_EffTEMP')
                        ->whereDate('Tanggal', $tanggal)
                        ->exists();

                    // 2. Jika tanggal sudah ada, hapus seluruh data pada tanggal tersebut
                    if ($cekTanggal) {
                        DB::connection('ConnCircular')
                            ->table('T_Laporan_EffTEMP')
                            ->whereDate('Tanggal', $tanggal)
                            ->delete();
                    }
 
                    // 3. Ambil data dari T_Laporan_Eff yang memiliki Id_Order
                    $data = DB::connection('ConnCircular')
                        ->table('T_Laporan_Eff')
                        ->whereDate('Tanggal', $tanggal)
                        ->whereNotNull('Id_Order')
                        ->selectRaw("
                            '1' AS Id_Lokasi,
                            Id_Lap,
                            Tanggal,
                            No_Mesin,
                            Id_Order,
                            Rpm_P,
                            Eff_P,
                            Mtr_P,
                            Rpm_S,
                            Eff_S,
                            Mtr_S,
                            Rpm_M,
                            Eff_M,
                            Mtr_M,
                            Rata_Eff,
                            Tot_Mtr,
                            Ket,
                            Rata_KetP,
                            Rata_KetS,
                            Rata_KetM,
                            SubEff,
                            Rata_Mtr,
                            Rpm,
                            AfalanWA,
                            AfalanWE,
                            EfektivitasMesin
                        ")
                        ->get();

                    // 4. Insert data ke T_Laporan_EffTEMP
                    if ($data->isNotEmpty()) {

                        $insertData = $data->map(function ($item) {
                            return (array) $item;
                        })->toArray();

                        // Insert bertahap, maksimal 100 baris per query
                        foreach (array_chunk($insertData, 50) as $chunk) {

                            DB::connection('ConnCircular')
                                ->table('T_Laporan_EffTEMP')
                                ->insert($chunk);
                        }
                    }
                });

                // 11. Ambil data dari view laporan
                $data = DB::connection('ConnCircular')
                    ->table('VW_4451_LAP_EFF')
                    ->get();

                return response()->json([
                    'success' => true,
                    'message' => 'Proses laporan efisiensi berhasil dijalankan',
                    'data' => $data
                ]);

            } catch (Exception $e) {

                return response()->json([
                    'error' => $e->getMessage()
                ], 500);
            }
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
