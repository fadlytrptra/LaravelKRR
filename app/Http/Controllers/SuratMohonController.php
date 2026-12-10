<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SuratMohonController extends Controller
{
    // =====================================================
    // GENERATE KODE SURAT MOHON OTOMATIS
    // FORMAT: SM0001, SM0002, SM0003
    // =====================================================

    public function getNextKodeSuratMohon()
    {
        $lastCode = DB::connection('ConnTestQC')
            ->table('SuratMohon')
            ->whereRaw(
                "KodeSuratMohon LIKE 'SM[0-9][0-9][0-9][0-9]'"
            )
            ->selectRaw("
                MAX(
                    CAST(
                        SUBSTRING(KodeSuratMohon, 3, 4)
                        AS INT
                    )
                ) AS NomorTerakhir
            ")
            ->first();

        $nomorTerakhir = (int) ($lastCode->NomorTerakhir ?? 0);

        $nomorBerikutnya = $nomorTerakhir + 1;

        if ($nomorBerikutnya > 9999) {
            return null;
        }

        return 'SM' . str_pad(
            (string) $nomorBerikutnya,
            4,
            '0',
            STR_PAD_LEFT
        );
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {

            try {

                $query = DB::connection('ConnTestQC')
                    ->table('SuratMohon as SM')
                    ->leftJoin(
                        'StatusSuratMohon as SS',
                        'SM.StatusACC',
                        '=',
                        'SS.KdStatus'
                    )
                    ->select([
                        'SM.IdSuratMohon',
                        'SM.KodeSuratMohon',
                        'SM.Nama',
                        'SM.Tanggal',
                        'SM.Bagian',
                        'SM.Jabatan',
                        'SM.UraianPermohonan',
                        'SM.AlasanPermohonan',
                        'SM.StatusACC',
                        'SS.Status as NamaStatus',
                        'SM.Manager',
                        'SM.UserInput'
                    ])
                    ->whereNull('SM.UserDelete');

                if ($request->filled('tanggal_awal')) {
                    $query->whereDate(
                        'SM.Tanggal',
                        '>=',
                        $request->tanggal_awal
                    );
                }

                if ($request->filled('tanggal_akhir')) {
                    $query->whereDate(
                        'SM.Tanggal',
                        '<=',
                        $request->tanggal_akhir
                    );
                }

                if ($request->filled('status')) {
                    $status = (int) $request->status;
                    if (in_array($status, [1, 2, 3, 4], true)) {
                        $query->where(
                            'SM.StatusACC',
                            $status
                        );
                    }
                }

                $data = $query
                    ->orderByDesc('SM.Tanggal')
                    ->orderByDesc('SM.IdSuratMohon')
                    ->get();

                $data->transform(function ($item) {
                    $item->Tanggal = $item->Tanggal
                        ? Carbon::parse($item->Tanggal)
                            ->format('d/m/Y')
                        : '';

                    return $item;
                });


                return response()->json([
                    'data' => $data
                ]);


            } catch (\Throwable $e) {

                \Log::error('Error AJAX Surat Mohon', [
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]);

                return response()->json([
                    'error' => 'Gagal mengambil data Surat Mohon.',
                    'message' => config('app.debug')
                        ? $e->getMessage()
                        : 'Terjadi kesalahan pada server.'
                ], 500);
            }
        }

        $nomorUser = trim(
            (string) Auth::user()->NomorUser
        );


        // DATA USER LOGIN
        $userLogin = DB::connection('ConnEDP')
            ->table('UserMaster')
            ->select('NomorUser', 'NamaUser')
            ->whereRaw(
                "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?",
                [$nomorUser]
            )
            ->first();

        $namaUser = $userLogin->NamaUser ?? '';

        $users = DB::connection('ConnEDP')
            ->table('UserMaster')
            ->select('NomorUser', 'NamaUser')
            ->whereNotNull('NomorUser')
            ->whereNotNull('NamaUser')
            ->orderBy('NamaUser')
            ->get();

        $kodeSuratMohon = $this->getNextKodeSuratMohon();

        return view('suratMohon', compact('nomorUser','namaUser','users','kodeSuratMohon'));
    }

    public function store(Request $request)
    {
        // VALIDASI FORM
        $validated = $request->validate([
            'aksi' => 'required|in:save,submit',
            'bagian' => 'required|string|max:10',
            'jabatan' => 'required|string|max:25',
            'uraian_permohonan' => 'required|string|max:50',
            'alasan_permohonan' => 'required|string|max:150',
            'manager' => 'required_if:aksi,submit|nullable|string|max:10'
        ], [
            'aksi.required' => 'Silakan pilih tindakan.',
            'bagian.required' => 'Bagian wajib diisi.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'uraian_permohonan.required' => 'Uraian permohonan wajib diisi.',
            'alasan_permohonan.required' => 'Alasan permohonan wajib diisi.',
            'manager.required_if' => 'Silakan pilih penerima surat sebelum Submit.'
        ]);

        $aksi = strtolower(trim($validated['aksi']));

        $statusCode = $aksi === 'save' ? 1 : 2;

        $nomorUser = trim((string) Auth::user()->NomorUser);

        // =====================================================
        // IDENTITAS PEMOHON
        // =====================================================

        $userLogin = DB::connection('ConnEDP')
            ->table('UserMaster')
            ->whereRaw(
                "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?",
                [$nomorUser]
            )
            ->first();

        if (!$userLogin) {

            return back()
                ->withInput()
                ->withErrors([
                    'nama' => 'Data user login tidak ditemukan di UserMaster EDP.'
                ]);
        }

        // =====================================================
        // VALIDASI MANAGER
        // MANAGER HANYA DIPERIKSA KETIKA SUBMIT
        // =====================================================

        $penerima = null;

        if ($aksi === 'submit') {
            $penerima = DB::connection('ConnEDP')
                ->table('UserMaster')
                ->whereRaw(
                    "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?",
                    [trim($validated['manager'])]
                )
                ->first();

            if (!$penerima) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'manager' => 'User penerima tidak ditemukan.'
                    ]);
            }
        }

        // =====================================================
        // SIMPAN DATA
        // =====================================================

        try {
            $connection = DB::connection('ConnTestQC');
            $hasil = $connection->transaction(

                function () use (
                    $connection,
                    $validated,
                    $nomorUser,
                    $userLogin,
                    $penerima,
                    $statusCode
                ) {

                    // =====================================================
                    // LOCK GENERATE KODE
                    // MENCEGAH NOMOR GANDA KETIKA BANYAK USER MENYIMPAN
                    // =====================================================

                    $lockResult = $connection->select("
                        DECLARE @LockResult INT;

                        EXEC @LockResult = sp_getapplock
                            @Resource = 'SuratMohon_KodeSuratMohon',
                            @LockMode = 'Exclusive',
                            @LockOwner = 'Transaction',
                            @LockTimeout = 10000;

                        SELECT @LockResult AS LockResult;
                    ");

                    if (
                        empty($lockResult) ||
                        (int) $lockResult[0]->LockResult < 0
                    ) {

                        throw new \Exception(
                            'Gagal mendapatkan lock kode Surat Mohon.'
                        );
                    }

                    // =====================================================
                    // GENERATE KODE SURAT TERBARU
                    // =====================================================

                    $kodeSurat = $this->getNextKodeSuratMohon();

                    if (!$kodeSurat) {

                        throw new \Exception(
                            'Nomor Surat Mohon sudah mencapai batas SM9999.'
                        );
                    }

                    // =====================================================
                    // CEK STATUS REFERENSI
                    // =====================================================

                    $statusExists = $connection
                        ->table('StatusSuratMohon')
                        ->where('KdStatus', $statusCode)
                        ->exists();

                    if (!$statusExists) {

                        throw new \Exception(
                            'Kode status ' . $statusCode .
                            ' tidak ditemukan pada StatusSuratMohon.'
                        );
                    }

                    // =====================================================
                    // INSERT SURAT MOHON
                    // =====================================================

                    $idSurat = $connection
                        ->table('SuratMohon')
                        ->insertGetId([
                            'KodeSuratMohon' => $kodeSurat,
                            'Nama' => $userLogin->NamaUser,
                            'Tanggal' => now('Asia/Jakarta'),
                            'Bagian' => $validated['bagian'],
                            'Jabatan' => $validated['jabatan'],
                            'UraianPermohonan' => $validated['uraian_permohonan'],
                            'AlasanPermohonan' => $validated['alasan_permohonan'],
                            'UserInput' => $nomorUser,
                            // SAVE = NULL
                            // SUBMIT = NOMOR USER MANAGER
                            'Manager' => $penerima
                                ? trim((string) $penerima->NomorUser)
                                : null,

                            'StatusACC' => $statusCode
                        ], 'IdSuratMohon');

                    if (empty($idSurat)) {
                        throw new \Exception(
                            'IdSuratMohon gagal dibuat.'
                        );
                    }

                    return [
                        'id' => $idSurat,
                        'kode' => $kodeSurat,
                        'status' => $statusCode
                    ];
                }
            );

            // =====================================================
            // PESAN BERHASIL
            // =====================================================

            $pesan = $aksi === 'save'
                ? 'Surat Permohonan berhasil disimpan sebagai SAVED.'
                : 'Surat Permohonan berhasil di-SUBMIT.';

            return redirect()->back()->with(
                'success',
                $pesan . ' Kode: ' . $hasil['kode']
            );

        } catch (\Throwable $e) {

            \Log::error('Gagal menyimpan Surat Mohon', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan Surat Permohonan: ' .
                    $e->getMessage()
                );
        }
    }


    // =====================================================
    // SHOW / DETAIL / CETAK SURAT MOHON
    // =====================================================

    public function show($id)
    {
        // =====================================================
        // AMBIL DATA SURAT MOHON
        // =====================================================

        $surat = DB::connection('ConnTestQC')
            ->table('SuratMohon')
            ->where('IdSuratMohon', $id)
            ->first();

        if (!$surat) {

            return response(
                'Surat Permohonan tidak ditemukan.',
                404
            );
        }

        // =====================================================
        // NOMOR USER PEMOHON DAN MANAGER
        // =====================================================

        $nomorPemohon = trim(
            (string) $surat->UserInput
        );

        $nomorManager = trim(
            (string) $surat->Manager
        );

        // =====================================================
        // AMBIL DATA USERMASTER DARI EDP
        // =====================================================

        $userList = DB::connection('ConnEDP')
            ->table('UserMaster')
            ->select([
                'NomorUser',
                'NamaUser',
                'FotoTtd'
            ])
            ->whereRaw(
                "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) IN (?, ?)",
                [$nomorPemohon, $nomorManager]
            )
            ->get();

        // MAPPING USER BERDASARKAN NOMOR USER
        $users = [];

        foreach ($userList as $user) {

            $users[trim((string) $user->NomorUser)] = $user;
        }

        // =====================================================
        // FORMAT FOTO TANDA TANGAN
        // =====================================================

        $formatFotoTtd = function ($fotoTtd) {

            if (empty($fotoTtd)) {
                return null;
            }

            $fotoTtd = trim((string) $fotoTtd);

            // DATA URI
            if (
                strpos(strtolower($fotoTtd), 'data:image/') === 0
            ) {
                return $fotoTtd;
            }

            // URL GAMBAR
            if (
                preg_match('/^(https?:\/\/|\/)/i', $fotoTtd)
            ) {
                return $fotoTtd;
            }

            // BASE64
            $fotoBase64 = preg_replace(
                '/\s+/',
                '',
                $fotoTtd
            );

            $decoded = base64_decode(
                $fotoBase64,
                true
            );

            if ($decoded === false) {
                return null;
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->buffer($decoded);

            if (in_array($mime, [
                'image/jpeg',
                'image/png',
                'image/gif',
                'image/webp'
            ], true)) {

                return 'data:' . $mime . ';base64,' . $fotoBase64;
            }

            return null;
        };

        // =====================================================
        // TANDA TANGAN PEMOHON
        // =====================================================

        $pemohon = $users[$nomorPemohon] ?? null;

        $surat->NamaPemohon = $pemohon->NamaUser
            ?? $surat->Nama
            ?? '';

        $surat->TtdPemohon = $pemohon
            ? $formatFotoTtd($pemohon->FotoTtd)
            : null;

        // =====================================================
        // TANDA TANGAN MANAGER
        // STATUS 3 = ACC
        // =====================================================

        // =====================================================
        // TANDA TANGAN MANAGER
        // =====================================================

        $manager = $users[$nomorManager] ?? null;
        $managerTerisi = ($nomorManager !== '');
        $managerSudahACC = ($managerTerisi && !empty($surat->TglACC));
        $surat->NamaManager = $managerTerisi ? ($manager->NamaUser ?? '') : '';
        $surat->TtdManager = ($managerSudahACC && $manager) ? $formatFotoTtd($manager->FotoTtd) : null;

        $surat->ManagerApproved = $managerSudahACC;

        return response()->view('printSuratMohon',compact('surat'));
    }

    public function kirim(Request $request, $id)
    {
        $validated = $request->validate([
            'manager' => 'required|string|max:10'
        ], [
            'manager.required' => 'Silakan pilih penerima surat.'
        ]);

        // CARI USER PENERIMA DI EDP
        $penerima = DB::connection('ConnEDP')
            ->table('UserMaster')
            ->whereRaw(
                "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?",
                [trim($validated['manager'])]
            )
            ->first();

        if (!$penerima) {
            return back()->with(
                'error',
                'User penerima tidak ditemukan.'
            );
        }

        try {
            $connection = DB::connection('ConnTestQC');
            $connection->transaction(function () use (
                $connection,
                $id,
                $penerima
            ) {

                // AMBIL DATA DAN LOCK RECORD
                $surat = $connection
                    ->table('SuratMohon')
                    ->where('IdSuratMohon', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$surat) {
                    throw new \DomainException(
                        'Surat Permohonan tidak ditemukan.'
                    );
                }

                // HANYA SAVED YANG BOLEH DIKIRIM
                if ((int) $surat->StatusACC !== 1) {
                    throw new \DomainException(
                        'Surat hanya dapat dikirim apabila berstatus SAVED.'
                    );
                }

                // UPDATE MANAGER DAN STATUS
                $updated = $connection
                    ->table('SuratMohon')
                    ->where('IdSuratMohon', $id)
                    ->where('StatusACC', 1)
                    ->update([
                        'Manager' => trim(
                            (string) $penerima->NomorUser
                        ),

                        'StatusACC' => 2
                    ]);

                if ($updated !== 1) {
                    throw new \DomainException(
                        'Gagal mengirim Surat Permohonan.'
                    );
                }

            });

            return redirect()->back()->with(
                'success',
                'Surat Permohonan berhasil dikirim kepada ' .
                $penerima->NamaUser . '.'
            );

        } catch (\DomainException $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );

        } catch (\Throwable $e) {

            \Log::error('Gagal mengirim Surat Mohon', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return back()->with(
                'error',
                'Terjadi kesalahan ketika mengirim Surat Permohonan.'
            );
        }
    }

    public function batal($id)
    {
        try {

            $connection = DB::connection('ConnTestQC');

            $connection->transaction(function () use (
                $connection,
                $id
            ) {

                $surat = $connection
                    ->table('SuratMohon')
                    ->where('IdSuratMohon', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$surat) {
                    throw new \DomainException(
                        'Surat Permohonan tidak ditemukan.'
                    );
                }

                if ((int) $surat->StatusACC === 4) {
                    throw new \DomainException(
                        'Surat Permohonan sudah berstatus BATAL.'
                    );
                }

                $updated = $connection
                    ->table('SuratMohon')
                    ->where('IdSuratMohon', $id)
                    ->where('StatusACC', '<>', 4)
                    ->update([
                        'StatusACC' => 4
                    ]);

                if ($updated !== 1) {
                    throw new \DomainException(
                        'Gagal membatalkan Surat Permohonan.'
                    );
                }

            });

            return back()->with(
                'success',
                'Surat Permohonan berhasil dibatalkan.'
            );

        } catch (\DomainException $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );

        } catch (\Throwable $e) {

            \Log::error('Gagal membatalkan Surat Mohon', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return back()->with(
                'error',
                'Terjadi kesalahan ketika membatalkan Surat Permohonan.'
            );
        }
    }

    public function destroy(Request $request, $id)
    {
        try {

            $connection = DB::connection('ConnTestQC');

            // =================================================
            // AMBIL NOMOR USER LOGIN
            // =================================================

            $user = Auth::user();

            $nomorUser = $user
                ? trim((string) ($user->NomorUser ?? ''))
                : '';

            if ($nomorUser === '') {

                return response()->json([
                    'success' => false,
                    'message' => 'Nomor User login tidak ditemukan.'
                ], 403);
            }


            // =================================================
            // CEK DATA SURAT
            // =================================================

            $surat = $connection
                ->table('SuratMohon')
                ->where('IdSuratMohon', $id)
                ->whereNull('UserDelete')
                ->first();

            if (!$surat) {

                return response()->json([
                    'success' => false,
                    'message' => 'Surat Permohonan tidak ditemukan atau sudah dihapus.'
                ], 404);
            }


            // =================================================
            // UPDATE SOFT DELETE
            // =================================================

            $updated = $connection
                ->table('SuratMohon')
                ->where('IdSuratMohon', $id)
                ->whereNull('UserDelete')
                ->update([

                    'UserDelete' => $nomorUser,

                    'TglDelete' => Carbon::now('Asia/Jakarta'),

                    'StatusACC' => 4

                ]);


            if ($updated !== 1) {

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus Surat Permohonan.'
                ], 500);
            }


            // =================================================
            // RESPONSE BERHASIL
            // =================================================

            return response()->json([
                'success' => true,
                'message' => 'Surat Permohonan berhasil dihapus.',
                'id' => $id
            ]);


        } catch (\Throwable $e) {

            \Log::error('Gagal Soft Delete Surat Mohon', [
                'id' => $id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Terjadi kesalahan saat menghapus Surat Permohonan.'
            ], 500);
        }
    }

}
