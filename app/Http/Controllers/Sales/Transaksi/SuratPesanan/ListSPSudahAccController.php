<?php

namespace App\Http\Controllers\Sales\Transaksi\SuratPesanan;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\HakAksesController;
use Illuminate\Support\Facades\Auth;

class ListSPSudahAccController extends Controller
{
    public function index()
    {
        $access = (new HakAksesController)->HakAksesFiturMaster('Sales');

        $data = DB::connection('ConnSales')
            ->table('T_HeaderPesanan as HP')
            ->leftJoin(
                'T_Customer as C',
                'HP.IDCust',
                '=',
                'C.IDCust'
            )
            ->select(
                'HP.IDSuratPesanan',
                'HP.CounterRev',
                'HP.IDCust',
                'HP.JenisSP',
                'HP.StatusSP',
                'HP.Tgl_Pesan',
                'HP.AccManager',
                'HP.TglAccManager',
                'HP.AccDirektur',
                'HP.TglAccDirektur',
                'HP.DokumentasiProduksi',
                'C.NamaCust'
            )
            // WAJIB SUDAH ACC MANAGER
            ->whereNotNull('HP.AccManager')
            ->whereNotNull('HP.TglAccManager')

            // KHUSUS EKSPOR WAJIB SUDAH ACC DIREKTUR
            ->where(function ($query) {
                $query->where('HP.JenisSP', 'L')
                    ->orWhere(function ($ekspor) {
                        $ekspor->where('HP.JenisSP', 'E')
                            ->whereNotNull('HP.AccDirektur')
                            ->whereNotNull('HP.TglAccDirektur');
                    })

                    // DATA LAMA tetap dapat ditampilkan
                    // selama sudah mempunyai AccManager.
                    ->orWhereNull('HP.StatusSP');
            })

            // AMBIL COUNTER REV TERAKHIR YANG SUDAH ACC MANAGER
            ->whereRaw("
                HP.CounterRev = (
                    SELECT MAX(HP2.CounterRev)
                    FROM dbo.T_HeaderPesanan AS HP2
                    WHERE HP2.IDSuratPesanan = HP.IDSuratPesanan
                        AND HP2.AccManager IS NOT NULL
                        AND HP2.TglAccManager IS NOT NULL
                        AND HP2.Deleted IS NULL
                )
            ")

            ->where('HP.Tgl_Pesan', '>=', '2026-01-01')

            ->where(function ($query) {
                $query->whereNull('HP.Batal')
                    ->orWhere('HP.Batal', '');
            })

            ->orderByDesc('HP.TglAccManager')
            ->get();

        $nomorSP = $data
            ->pluck('IDSuratPesanan')
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        // =====================================================
        // AMBIL DETAIL BARANG SESUAI COUNTERREV TERBARU
        // =====================================================

        $detailBarang = collect();

        if ($data->isNotEmpty()) {

            foreach ($data->chunk(500) as $chunkData) {

                $hasil = DB::connection('ConnSales')
                    ->table('T_DetailPesanan')
                    ->select(
                        'IDSuratPesanan',
                        'CounterRev',
                        'KodeBarang'
                    )
                    ->where(function ($query) use ($chunkData) {

                        foreach ($chunkData as $header) {

                            $query->orWhere(function ($pair) use ($header) {

                                $pair->where(
                                    'IDSuratPesanan',
                                    $header->IDSuratPesanan
                                )
                                ->where(
                                    'CounterRev',
                                    (int) $header->CounterRev
                                );

                            });

                        }

                    })
                    ->orderBy('IDSuratPesanan')
                    ->get();

                $detailBarang = $detailBarang->concat($hasil);
            }

            $detailBarang = $detailBarang->values();
        }

        $kodeBarang = $detailBarang
            ->pluck('KodeBarang')
            ->filter()
            ->map(function ($value) {
                return trim((string) $value);
            })
            ->unique()
            ->values()
            ->toArray();

        $namaBarang = collect();
        $subKategoriBarang = collect();

        foreach (array_chunk($kodeBarang, 1000) as $chunk) {

            $hasil = DB::connection('ConnPurchase')
                ->table('Y_BARANG')
                ->select(
                    'KD_BRG',
                    'NAMA_BRG',
                    'NO_SUB_KATEGORI'
                )
                ->whereIn(
                    DB::raw("LTRIM(RTRIM(KD_BRG))"),
                    $chunk
                )
                ->get();

            foreach ($hasil as $item) {

                $kode = trim((string) $item->KD_BRG);

                // Nama barang
                $namaBarang->put(
                    $kode,
                    $item->NAMA_BRG
                );

                // Kode subkategori barang
                $subKategoriBarang->put(
                    $kode,
                    trim((string) ($item->NO_SUB_KATEGORI ?? ''))
                );
            }
        }

        foreach (array_chunk($kodeBarang, 1000) as $chunk) {

            $hasil = DB::connection('ConnPurchase')
                ->table('Y_BARANG')
                ->select('KD_BRG', 'NAMA_BRG')
                ->whereIn(
                    DB::raw("LTRIM(RTRIM(KD_BRG))"),
                    $chunk
                )
                ->get();

            foreach ($hasil as $item) {
                $namaBarang->put(
                    trim((string) $item->KD_BRG),
                    $item->NAMA_BRG
                );
            }
        }

        // =====================================================
        // GROUP DETAIL PER SP + COUNTER REV
        // =====================================================

        $detailPerSP = collect();

        foreach ($detailBarang as $detail) {

            $idSP = $detail->IDSuratPesanan . '|' . $detail->CounterRev;

            $kode = trim((string) $detail->KodeBarang);

            $nama = $namaBarang[$kode] ?? '-';

            $noSubKategori = trim(
                (string) ($subKategoriBarang[$kode] ?? '')
            );

            if (!$detailPerSP->has($idSP)) {

                $detailPerSP->put($idSP, [
                    'kode' => [],
                    'nama' => [],
                    'sub_kategori' => [],
                ]);
            }

            $current = $detailPerSP->get($idSP);

            // KODE BARANG
            if (
                $kode !== '' &&
                !in_array($kode, $current['kode'])
            ) {
                $current['kode'][] = $kode;
            }

            // NAMA BARANG
            if (
                $nama !== '-' &&
                !in_array($nama, $current['nama'])
            ) {
                $current['nama'][] = $nama;
            }

            // SUB KATEGORI
            if (
                $noSubKategori !== '' &&
                !in_array($noSubKategori, $current['sub_kategori'])
            ) {
                $current['sub_kategori'][] = $noSubKategori;
            }

            $detailPerSP->put($idSP, $current);
        }

        $nomorManager = $data
            ->pluck('AccManager')
            ->filter()
            ->map(function ($value) {
                return trim((string) $value);
            })
            ->unique()
            ->values()
            ->toArray();

        $namaManager = collect();

        if (!empty($nomorManager)) {
            $namaManager = DB::connection('ConnEDP')
                ->table('UserMaster')
                ->select(
                    'NomorUser',
                    'NamaUser'
                )
                ->whereIn(DB::raw("LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50))))"), $nomorManager)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [
                        trim((string) $item->NomorUser)
                            => $item->NamaUser
                    ];
                });
        }

        $nomorDirektur = $data
            ->pluck('AccDirektur')
            ->filter()
            ->map(function ($value) {
                return trim((string) $value);
            })
            ->unique()
            ->values()
            ->toArray();


        $namaDirektur = collect();

        if (!empty($nomorDirektur)) {
            $namaDirektur = DB::connection('ConnEDP')
                ->table('UserMaster')
                ->select(
                    'NomorUser',
                    'NamaUser'
                )
                ->whereIn(DB::raw("LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50))))"), $nomorDirektur)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [
                        trim((string) $item->NomorUser)
                            => $item->NamaUser
                    ];
                });
        }

        foreach ($data as $item) {

            $detail = $detailPerSP->get(
                $item->IDSuratPesanan . '|' . $item->CounterRev,
                [
                    'kode' => [],
                    'nama' => [],
                    'sub_kategori' => [],
                ]
            );

            $item->KodeBarang = implode('<br>', $detail['kode']);

            $item->NamaBarang = implode('<br>', $detail['nama']);

            // DATA SUBKATEGORI UNTUK FILTER DATATABLE
            $item->FilterDivisiBarang = implode(
                ',',
                $detail['sub_kategori']
            );

            // LANJUTKAN KODE LAMA UNTUK ACC MANAGER
            // DAN ACC DIREKTUR DI BAWAHNYA

            // =================================================
            // USER ACC MANAGER
            // SELALU AMBIL NAMAE USER DARI USERMASTER
            // =================================================

            $keyManager = trim((string) $item->AccManager);

            $item->NamaAccManager =
                $namaManager[$keyManager] ?? '-';


            // =================================================
            // USER ACC DIREKTUR
            // =================================================

            $jenisSP = strtoupper(
                trim((string) ($item->JenisSP ?? ''))
            );

            $accDirekturKosong =
                trim((string) ($item->AccDirektur ?? '')) === '' &&
                trim((string) ($item->TglAccDirektur ?? '')) === '';

            if ($jenisSP === 'L' || $accDirekturKosong) {

                $item->NamaAccDirektur = 'Tidak Perlu Acc';

            } elseif (is_null($item->StatusSP)) {

                $item->NamaAccDirektur = 'By Sistem';

            } else {

                $keyDirektur = trim((string) $item->AccDirektur);

                $item->NamaAccDirektur =
                    $namaDirektur[$keyDirektur] ?? '-';

            }
            $keyDirektur = trim((string) $item->AccDirektur);
            $item->NamaAccDirektur = $namaDirektur[$keyDirektur] ?? '-';
        }

        // =============================================
        // CEK NOMOR USER YANG SEDANG LOGIN
        // =============================================

        $allowedUsers = ['RUDY', 'TJAHYO', '2098', '4199', '4451', '5409', '4496'];

        $currentUser = Auth::user();

        $nomorUserLogin = $currentUser
            ? trim((string) $currentUser->NomorUser)
            : '';

        $userLogin = null;

        if (in_array($nomorUserLogin, $allowedUsers, true)) {
            $userLogin = DB::connection('ConnEDP')
                ->table('UserMaster')
                ->whereRaw(
                    'LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?',
                    [$nomorUserLogin]
                )
                ->where('IsActive', 1)
                ->where('IsOnline', 1)
                ->first();
        }

        $bolehBatal = $userLogin !== null;
        // Download dokumentasi dapat dilakukan oleh semua user yang dapat mengakses halaman ini.
        $bolehDownloadDokumentasi = true;

        $divisiBarang = DB::connection('ConnPurchase')
            ->table('Y_KATEGORI_SUB')
            ->select(
                'no_sub_kategori',
                'nama_sub_kategori'
            )
            ->whereNotNull('no_sub_kategori')
            ->orderBy('nama_sub_kategori')
            ->get();

        return view(
            'Sales.Transaksi.SuratPesanan.ListSpSudahAcc',
            compact('data', 'access', 'bolehBatal', 'bolehDownloadDokumentasi', 'divisiBarang')
        );
    }


    public function downloadDokumentasi($id)
    {
       try {

            $id = trim($id);

            if ($id === '') {
                return redirect()
                    ->back()
                    ->with('error', 'ID Surat Pesanan tidak ditemukan.');
            }

            // ==========================================
            // AMBIL DOKUMENTASI PRODUKSI SAJA
            // ==========================================

            $data = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $id)
                ->orderByDesc('CounterRev')
                ->value('DokumentasiProduksi');

            if (empty($data)) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Dokumentasi Produksi tidak ditemukan.'
                    );
            }

            // ==========================================
            // DECODE DATA URI BASE64
            // ==========================================

            preg_match_all(
                '/data:([^;]+);base64,([A-Za-z0-9+\/=\r\n]+)/i',
                $data,
                $matches,
                PREG_SET_ORDER
            );

            if (empty($matches)) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Format Dokumentasi Produksi tidak valid.'
                    );
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);

            $files = [];

            foreach ($matches as $match) {

                $base64 = preg_replace(
                    '/\s+/',
                    '',
                    $match[2]
                );

                $decoded = base64_decode($base64, true);

                if ($decoded === false) {
                    continue;
                }

                // ======================================
                // DETEKSI MIME
                // ======================================

                $mime = $finfo->buffer($decoded);

                // Fallback PDF
                if (
                    $mime !== 'application/pdf' &&
                    substr(ltrim($decoded), 0, 5) === '%PDF-'
                ) {
                    $mime = 'application/pdf';
                }

                $extension = match ($mime) {

                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/gif' => 'gif',
                    'image/webp' => 'webp',
                    'application/pdf' => 'pdf',

                    default => null
                };

                if ($extension === null) {
                    continue;
                }

                $files[] = [
                    'content' => $decoded,
                    'extension' => $extension
                ];
            }

            if (empty($files)) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Tidak ada file Dokumentasi Produksi yang valid.'
                    );
            }

            // ==========================================
            // FOLDER TEMPORARY
            // ==========================================

            $tempDir = storage_path('app/temp-dokumentasi');

            if (!is_dir($tempDir)) {

                if (!mkdir($tempDir, 0755, true) && !is_dir($tempDir)) {
                    throw new \RuntimeException(
                        'Gagal membuat folder temporary.'
                    );
                }
            }

            $safeId = preg_replace(
                '/[^A-Za-z0-9_-]/',
                '_',
                $id
            );

            // ==========================================
            // SINGLE FILE
            // ==========================================

            if (count($files) === 1) {

                $file = $files[0];

                $fileName =
                    'DokumentasiProduksi_' .
                    $safeId .
                    '.' .
                    $file['extension'];

                $filePath =
                    $tempDir .
                    DIRECTORY_SEPARATOR .
                    bin2hex(random_bytes(8)) .
                    '_' .
                    $fileName;

                $saved = file_put_contents(
                    $filePath,
                    $file['content']
                );

                if ($saved === false) {
                    throw new \RuntimeException(
                        'Gagal menyimpan file Dokumentasi Produksi.'
                    );
                }

                return response()
                    ->download(
                        $filePath,
                        $fileName
                    )
                    ->deleteFileAfterSend(true);
            }

            // ==========================================
            // MULTIPLE FILE -> ZIP
            // ==========================================

            $zipFileName =
                'DokumentasiProduksi_' .
                $safeId .
                '.zip';

            $zipPath =
                $tempDir .
                DIRECTORY_SEPARATOR .
                'temp_' .
                bin2hex(random_bytes(8)) .
                '.zip';

            $zip = new \ZipArchive();

            $result = $zip->open(
                $zipPath,
                \ZipArchive::CREATE |
                \ZipArchive::OVERWRITE
            );

            if ($result !== true) {
                throw new \RuntimeException(
                    'Gagal membuat ZIP Dokumentasi Produksi.'
                );
            }

            // ==========================================
            // MASUKKAN FILE KE ZIP
            // ==========================================

            foreach ($files as $index => $file) {

                $fileName =
                    'DokumentasiProduksi_' .
                    str_pad(
                        $index + 1,
                        2,
                        '0',
                        STR_PAD_LEFT
                    ) .
                    '.' .
                    $file['extension'];

                if (!$zip->addFromString(
                    $fileName,
                    $file['content']
                )) {

                    $zip->close();

                    throw new \RuntimeException(
                        'Gagal memasukkan file ke ZIP.'
                    );
                }
            }

            $zip->close();

            // ==========================================
            // DOWNLOAD ZIP
            // ==========================================

            return response()
                ->download(
                    $zipPath,
                    $zipFileName
                )
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {

            \Log::error(
                'DOWNLOAD DOKUMENTASI PRODUKSI ERROR',
                [
                    'id' => $id ?? null,
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]
            );

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Gagal download Dokumentasi Produksi: ' .
                    $e->getMessage()
                );
        }
    }

    public function exportExcel(Request $request)
    {
        try {
            $tglAwal = $request->tgl_awal;
            $tglAkhir = $request->tgl_akhir;

            $data = DB::connection('ConnSales')
                ->table('T_HeaderPesanan as HP')
                ->leftJoin('T_Customer as C', 'HP.IDCust', '=', 'C.IDCust')
                ->select(
                    'HP.IDSuratPesanan',
                    'HP.CounterRev',
                    'HP.IDCust',
                    'HP.Tgl_Pesan',
                    'HP.AccManager',
                    'HP.TglAccManager',
                    'HP.AccDirektur',
                    'HP.TglAccDirektur',
                    'HP.DokumentasiProduksi',
                    'C.NamaCust',
                    'HP.StatusSP',
                    'HP.JenisSP',
                )
                ->whereNotNull('HP.AccManager')
                ->whereNotNull('HP.TglAccManager')
                ->whereRaw("
                    HP.CounterRev = (
                        SELECT MAX(HP2.CounterRev)
                        FROM dbo.T_HeaderPesanan AS HP2
                        WHERE HP2.IDSuratPesanan = HP.IDSuratPesanan
                    )
                ")
                // =====================================================
                // KONDISI DATA LAMA DAN DATA BARU
                // =====================================================

                ->where(function ($query) use ($tglAwal, $tglAkhir) {

                    // DATA LAMA: StatusSP NULL
                    // Tetap masuk export meskipun tidak memiliki approval.
                    $query->whereNull('HP.StatusSP')

                        // DATA BARU: wajib memenuhi approval normal
                        ->orWhere(function ($approval) use ($tglAwal, $tglAkhir) {

                            $approval->whereNotNull('HP.AccManager')
                                ->whereNotNull('HP.TglAccManager')
                                ->whereNotNull('HP.AccDirektur')
                                ->whereNotNull('HP.TglAccDirektur');

                            // FILTER TANGGAL HANYA UNTUK DATA BARU
                            $approval->when($tglAwal, function ($q) use ($tglAwal) {
                                $q->whereDate(
                                    'HP.TglAccDirektur',
                                    '>=',
                                    $tglAwal
                                );
                            });

                            $approval->when($tglAkhir, function ($q) use ($tglAkhir) {
                                $q->whereDate(
                                    'HP.TglAccDirektur',
                                    '<=',
                                    $tglAkhir
                                );
                            });

                        });

                })

                // Tidak termasuk SP yang dibatalkan
                ->where(function ($query) {
                    $query->whereNull('HP.Batal')
                        ->orWhere('HP.Batal', '');
                })

                ->orderByDesc('HP.TglAccDirektur')
                ->get();

            $nomorSP = $data
                ->pluck('IDSuratPesanan')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            // =====================================================
            // AMBIL DETAIL BARANG DENGAN BATCH 1000 DATA
            // =====================================================

            $detailBarang = collect();

            if (!empty($nomorSP)) {
                foreach (array_chunk($nomorSP, 1000) as $index => $chunk) {
                    $hasil = DB::connection('ConnSales')
                        ->table('T_DetailPesanan')
                        ->select(
                            'IDSuratPesanan',
                            'CounterRev',
                            'KodeBarang'
                        )
                        ->whereIn('IDSuratPesanan', $chunk)
                        ->orderBy('IDSuratPesanan')
                        ->get();

                    $detailBarang = $detailBarang->concat($hasil);
                }
                $detailBarang = $detailBarang->values();
            }

            $kodeBarang = $detailBarang
                ->pluck('KodeBarang')
                ->filter()
                ->map(function ($value) {
                    return trim((string) $value);
                })
                ->unique()
                ->values()
                ->toArray();


            $namaBarang = collect();

            if (!empty($kodeBarang)) {

                foreach (array_chunk($kodeBarang, 1000) as $chunk) {

                    $hasil = DB::connection('ConnPurchase')
                        ->table('Y_BARANG')
                        ->select('KD_BRG', 'NAMA_BRG')
                        ->whereIn(
                            DB::raw("LTRIM(RTRIM(KD_BRG))"),
                            $chunk
                        )
                        ->get();

                    foreach ($hasil as $item) {
                        $namaBarang->put(
                            trim((string) $item->KD_BRG),
                            $item->NAMA_BRG
                        );
                    }
                }
            }


            // =====================================================
            // GROUP DETAIL PER SP
            // =====================================================

            $detailPerSP = collect();
            foreach ($detailBarang as $detail) {
                $idSP = $detail->IDSuratPesanan . '|' . $detail->CounterRev;
                $kode = trim((string) $detail->KodeBarang);
                $nama = $namaBarang[$kode] ?? '-';
                if (!$detailPerSP->has($idSP)) {
                    $detailPerSP->put($idSP, [
                        'kode' => [],
                        'nama' => [],
                    ]);
                }

                $current = $detailPerSP->get($idSP);
                if (!in_array($kode, $current['kode'])) {
                    $current['kode'][] = $kode;
                }
                if (!in_array($nama, $current['nama'])) {
                    $current['nama'][] = $nama;
                }
                $detailPerSP->put($idSP,$current);
            }


            // =====================================================
            // USER ACC MANAGER
            // =====================================================

            $nomorManager = $data
                ->pluck('AccManager')
                ->filter()
                ->map(function ($value) {
                    return trim((string) $value);
                })
                ->unique()
                ->values()
                ->toArray();


            $namaManager = collect();

            if (!empty($nomorManager)) {

                $namaManager = DB::connection('ConnEDP')
                    ->table('UserMaster')
                    ->select(
                        'NomorUser',
                        'NamaUser'
                    )
                    ->whereIn(
                        DB::raw(
                            "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50))))"
                        ),
                        $nomorManager
                    )
                    ->get()
                    ->mapWithKeys(function ($item) {

                        return [
                            trim((string) $item->NomorUser)
                                => $item->NamaUser
                        ];

                    });
            }


            // =====================================================
            // USER ACC DIREKTUR
            // =====================================================

            $nomorDirektur = $data
                ->pluck('AccDirektur')
                ->filter()
                ->map(function ($value) {
                    return trim((string) $value);
                })
                ->unique()
                ->values()
                ->toArray();


            $namaDirektur = collect();

            if (!empty($nomorDirektur)) {

                $namaDirektur = DB::connection('ConnEDP')
                    ->table('UserMaster')
                    ->select(
                        'NomorUser',
                        'NamaUser'
                    )
                    ->whereIn(
                        DB::raw(
                            "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50))))"
                        ),
                        $nomorDirektur
                    )
                    ->get()
                    ->mapWithKeys(function ($item) {

                        return [
                            trim((string) $item->NomorUser)
                                => $item->NamaUser
                        ];

                    });
            }


            // =====================================================
            // GABUNG DATA
            // =====================================================

            foreach ($data as $item) {
                $detail = $detailPerSP->get(
                    $item->IDSuratPesanan . '|' . $item->CounterRev,
                    [
                        'kode' => [],
                        'nama' => [],
                    ]
                );


                // Untuk Excel gunakan koma / line break,
                // jangan gunakan <br>
                $item->KodeBarang = implode(', ', $detail['kode']);
                $item->NamaBarang = implode(', ', $detail['nama']);

               // =================================================
                // USER ACC MANAGER
                // =================================================

                $keyManager = trim((string) $item->AccManager);

                $item->NamaAccManager =
                    $namaManager[$keyManager] ?? '-';


                // =================================================
                // USER ACC DIREKTUR
                // =================================================

                $jenisSP = strtoupper(
                    trim((string) ($item->JenisSP ?? ''))
                );

                $accDirekturKosong =
                    trim((string) ($item->AccDirektur ?? '')) === '' &&
                    trim((string) ($item->TglAccDirektur ?? '')) === '';

                if ($jenisSP === 'L' || $accDirekturKosong) {

                    $item->NamaAccDirektur = 'Tidak Perlu Acc';

                } elseif (is_null($item->StatusSP)) {

                    $item->NamaAccDirektur = 'By Sistem';

                } else {

                    $keyDirektur = trim((string) $item->AccDirektur);

                    $item->NamaAccDirektur =
                        $namaDirektur[$keyDirektur] ?? '-';

                }
                // Dokumentasi
                $item->DokumentasiProduksi =
                    !empty(trim((string) $item->DokumentasiProduksi))
                        ? 'Ada'
                        : 'Tidak Ada';
            }

            return response()->json([
                'data' => $data
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Gagal mengambil data export.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function printSP(Request $request)
    {
        $idSuratPesanan = trim((string) $request->idSuratPesanan);
        $counterRevRequest = $request->input('counterRev');

        if ($idSuratPesanan === '') {
            return response()->json([
                'success' => false,
                'message' => 'ID Surat Pesanan tidak ditemukan.'
            ], 400);
        }

        if ($counterRevRequest === null || $counterRevRequest === '' || !is_numeric($counterRevRequest)) {
            return response()->json([
                'success' => false,
                'message' => 'CounterRev Surat Pesanan tidak ditemukan.'
            ], 400);
        }

        $counterRevRequest = (int) $counterRevRequest;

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
            ->where('H.CounterRev', (int) $request->counterRev)
            ->select([
                'H.IDSuratPesanan',
                'H.CounterRev',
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
                'H.AccDirektur',
                'H.TglAccDirektur',
                'H.SyaratBayar',
                'JSP.JnsSuratPesanan',
                'H.IDJnsSuratPesanan',
                'H.Ket',
                'C.JnsCust',
                'H.JnsFakturPjk',
            ])
            ->first();

        if (!$header) {
            return response()->json([
                'success' => false,
                'message' => 'Data Surat Pesanan tidak ditemukan.'
            ], 404);
        }

        $counterRev = (int) $header->CounterRev;

        // =====================================================
        // CUSTOMER
        // =====================================================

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


        // =====================================================
        // DETAIL
        // =====================================================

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
            ->leftJoin(DB::raw('PURCHASE.dbo.Y_BARANG as YB'),'D.IDBarang','=','YB.KD_BRG')
            ->leftJoin(DB::raw('INVENTORY.dbo.Type as TY'),'D.IDBarang','=','TY.IdType')
            ->leftJoin('T_Sales as Manager','H.AccManager','=','Manager.ID_User')
            ->leftJoin('T_Sales as Direktur','H.AccDirektur','=','Direktur.ID_User')
            ->join('T_JnsBrg as JBRG','D.IDJnsBarang','=','JBRG.IDJnsBrg')
            ->whereNull('H.Deleted')
            ->where('H.IDSuratPesanan', $idSuratPesanan)
            ->where('H.CounterRev', $counterRev)
            ->where('D.CounterRev', $counterRev)
            ->select([
                'JBRG.NamaJnsBrg as JnsBarang',
                DB::raw("
                    CASE
                        WHEN LEN(LTRIM(RTRIM(CAST(D.IDBarang AS VARCHAR(50))))) = 20
                            THEN TY.NamaType
                        ELSE YB.NAMA_BRG
                    END AS NamaType
                "),
                'C.NamaCust',
                'H.IDSuratPesanan as NO_SP',
                'H.Tgl_Pesan as TGL_SP',
                'H.NO_PO',
                'H.Tgl_PO',
                'D.Qty as JmlOrder',
                'D.TerKirim as JmlKirim',
                DB::raw('(D.Qty - D.TerKirim) as SisaOrder'),
                'D.Satuan',
                'D.TglRencanaKirim',
                'C.AlamatKirim',
                DB::raw("
                    CASE
                        WHEN LEN(LTRIM(RTRIM(CAST(D.IDBarang AS VARCHAR(50))))) = 20
                            THEN TY.KodeBarang
                        ELSE YB.KD_BRG
                    END AS KodeBarang
                "),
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
            ->orderBy(
                DB::raw("
                    CASE
                        WHEN LEN(LTRIM(RTRIM(CAST(D.IDBarang AS VARCHAR(50))))) = 20
                            THEN TY.NamaType
                        ELSE YB.NAMA_BRG
                    END
                ")
            )
            ->get();

        // Tanda tangan Manager
        $manager = null;
        $nomorUserManager = trim((string) $header->AccManager);

        if ($nomorUserManager !== '') {
            $manager = DB::connection('ConnEDP')
                ->table('UserMaster')
                ->select([
                    'NomorUser',
                    'NamaUser',
                    'FotoTtd',
                ])
                ->whereRaw(
                    "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?",
                    [$nomorUserManager]
                )
                ->first();
        }


        // =====================================================
        // FORMAT FOTO TTD
        // =====================================================
        if ($manager && !empty($manager->FotoTtd)) {
            $fotoTtd = trim((string) $manager->FotoTtd);

            if (str_starts_with(strtolower($fotoTtd), 'data:image/')) {
                $manager->FotoTtd = $fotoTtd;

            } else {
                $decoded = base64_decode($fotoTtd, true);
                if ($decoded !== false) {

                    $finfo = new \finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->buffer($decoded);

                    if (
                        in_array(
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
                        $manager->FotoTtd =
                            'data:' .
                            $mime .
                            ';base64,' .
                            $fotoTtd;
                    } else {
                        $manager->FotoTtd = null;
                    }

                } else {
                    $manager->FotoTtd = null;
                }
            }
        }


        // Tanda tangan Sales
        $sales = null;
        $idSales = trim((string) $header->IDSales);

        if ($idSales !== '') {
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
                $sales = DB::connection('ConnEDP')
                    ->table('UserMaster')
                    ->select([
                        'NomorUser',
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
            $fotoTtdSales = trim(
                (string) $sales->FotoTtd
            );

            if (str_starts_with(
                strtolower($fotoTtdSales),
                'data:image/'
            )) {

                $sales->FotoTtd = $fotoTtdSales;

            } else {
                $decodedSales = base64_decode(
                    $fotoTtdSales,
                    true
                );

                if ($decodedSales !== false) {

                    $finfoSales = new \finfo(
                        FILEINFO_MIME_TYPE
                    );

                    $mimeSales = $finfoSales->buffer(
                        $decodedSales
                    );

                    if (
                        in_array(
                            $mimeSales,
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

        // Tanda tangan Direktur
        $direktur = null;
        $nomorUserDirektur = trim(
            (string) $header->AccDirektur
        );

        if ($nomorUserDirektur !== '') {
            $direktur = DB::connection('ConnEDP')
                ->table('UserMaster')
                ->select([
                    'NomorUser',
                    'NamaUser',
                    'FotoTtd',
                ])
                ->whereRaw(
                    "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?",
                    [$nomorUserDirektur]
                )
                ->first();
        }


        // =====================================================
        // FORMAT FOTO TTD
        // =====================================================

        if ($direktur && !empty($direktur->FotoTtd)) {
            $fotoTtd = trim((string) $direktur->FotoTtd);

            if (str_starts_with(strtolower($fotoTtd), 'data:image/')) {
                $direktur->FotoTtd = $fotoTtd;

            } else {
                $decoded = base64_decode($fotoTtd, true);
                if ($decoded !== false) {
                    $finfo = new \finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->buffer($decoded);

                    if (
                        in_array(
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
                        $direktur->FotoTtd =
                            'data:' .
                            $mime .
                            ';base64,' .
                            $fotoTtd;

                    } else {
                        $direktur->FotoTtd = null;
                    }

                } else {
                    $direktur->FotoTtd = null;
                }
            }
        }

        return response()->json([
            'success'  => true,
            'header'   => $header,
            'customer' => $customer,
            'details'  => $details,
            'manager'  => $manager,
            'sales' => $sales,
            'direktur' => $direktur,
        ]);
    }

    public function batalSP(Request $request)
    {
        try {
            $currentUser = Auth::user();

            $nomorUserLogin = $currentUser
                ? trim((string) $currentUser->NomorUser)
                : '';

            $allowedUsers = ['RUDY', 'TJAHYO', '2098', '4199', '4451', '5409', '4496'];

            if (!in_array($nomorUserLogin, $allowedUsers, true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki hak akses untuk membatalkan SP.'
                ], 403);
            }

            $userLogin = DB::connection('ConnEDP')
                ->table('UserMaster')
                ->whereRaw(
                    'LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) = ?',
                    [$nomorUserLogin]
                )
                ->where('IsActive', 1)
                ->where('IsOnline', 1)
                ->first();

            if (!$userLogin) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak aktif atau tidak sedang login.'
                ], 403);
            }


            $idSP = trim((string) $request->idSuratPesanan);

            if ($idSP === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor Surat Pesanan tidak ditemukan.'
                ], 400);
            }

            DB::connection('ConnSales')->beginTransaction();

            $dataSP = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $idSP)
                ->lockForUpdate()
                ->first();

            if (!$dataSP) {
                DB::connection('ConnSales')->rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Surat Pesanan tidak ditemukan.'
                ], 404);
            }

            // Pastikan SP sudah mendapatkan approval
            if (empty($dataSP->AccManager)) {
                DB::connection('ConnSales')->rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Surat Pesanan belum mendapatkan approval lengkap.'
                ], 400);
            }

            // UPDATE SP YANG SAMA
            DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->where('IDSuratPesanan', $idSP)
                ->update([
                    'StatusSP'       => 1,
                    'AccDirektur'    => null,
                    'TglAccDirektur' => null,
                    'AccManager'     => null,
                    'TglAccManager'  => null,
                    // 'CounterRev' => DB::raw('ISNULL(CounterRev, 0) + 1'),
                ]);

            DB::connection('ConnSales')->commit();

            return response()->json([
                'success' => true,
                'message' => 'Surat Pesanan ' . $idSP .
                            ' berhasil dibatalkan. Counter Revisi berhasil ditambahkan.'
            ]);

        } catch (\Throwable $e) {
            DB::connection('ConnSales')->rollBack();

            \Log::error('Batal SP Error', [
                'IDSuratPesanan' => $request->idSuratPesanan ?? null,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan Surat Pesanan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function cekHakAksesBatal(Request $request)
    {
        $allowedUsers = ['RUDY', 'TJAHYO', '2098', '4199', '4451', '5409', '4496'];

        // Ambil semua kandidat IP yang dikenali Laravel
        $ipCandidates = collect($request->ips())
            ->push($request->ip())
            ->filter()
            ->map(function ($ip) {
                $ip = trim((string) $ip);

                // Normalisasi IPv4-mapped IPv6
                if (str_starts_with($ip, '::ffff:')) {
                    $ip = substr($ip, 7);
                }

                return $ip;
            })
            ->filter()
            ->unique()
            ->values()
            ->toArray();

        if (empty($ipCandidates)) {
            return null;
        }

        $userLogin = DB::connection('ConnEDP')
            ->table('UserMaster')
            ->whereRaw(
                "LTRIM(RTRIM(CAST(NomorUser AS VARCHAR(50)))) IN (" .
                implode(',', array_fill(0, count($allowedUsers), '?')) .
                ")",
                $allowedUsers
            )
            ->where('IsActive', 1)
            ->where('IsOnline', 1)
            ->whereRaw(
                "LTRIM(RTRIM(CAST(IPAddress AS VARCHAR(50)))) IN (" .
                implode(',', array_fill(0, count($ipCandidates), '?')) .
                ")",
                $ipCandidates
            )
            ->first();

        \Log::info('CEK HAK AKSES BATAL SP', [
            'IP_Request' => $request->ip(),
            'IP_Candidates' => $ipCandidates,
            'User_Ditemukan' => $userLogin->NomorUser ?? null,
            'IPAddress_Database' => $userLogin->IPAddress ?? null,
        ]);

        return $userLogin;
    }

    public function downloadDokumentasiDenganSP(Request $request, $id)
    {
        // Tidak ada allowlist khusus untuk download.
        // Nomor user hanya dicatat pada log jika tersedia.
        $currentUser = Auth::user();
        $nomorUserLogin = $currentUser
            ? trim((string) $currentUser->NomorUser)
            : null;

        // =============================================
        // VALIDASI REQUEST
        // =============================================

        $validated = $request->validate([

            'counterRev' => [
                'required',
                'integer',
                'min:0'
            ],

            'sp_pdf' => [
                'required',
                'file',
                'mimes:pdf',
                'max:51200'
            ]

        ]);

        $id = trim((string) $id);

        $counterRev = (int) $validated['counterRev'];

        if ($id === '') {
            return response()->json([
                'success' => false,
                'message' => 'ID Surat Pesanan tidak ditemukan.'
            ], 422);
        }

        $zipPath = null;
        $zip = null;

        try {

            // =============================================
            // AMBIL HEADER SP SESUAI COUNTER REV
            // =============================================

            $header = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->select(
                    'IDSuratPesanan',
                    'CounterRev',
                    'DokumentasiProduksi',
                    'AccManager',
                    'TglAccManager'
                )
                ->where('IDSuratPesanan', $id)
                ->where('CounterRev', $counterRev)
                ->whereNull('Deleted')
                ->whereNotNull('AccManager')
                ->whereNotNull('TglAccManager')
                ->first();

            if (!$header) {

                return response()->json([
                    'success' => false,
                    'message' => 'Data SP dengan CounterRev tersebut tidak ditemukan atau belum ACC Manager.'
                ], 404);

            }

            // =============================================
            // AMBIL PDF SP DARI REQUEST
            // =============================================

            $pdfFile = $request->file('sp_pdf');

            if (!$pdfFile || !$pdfFile->isValid()) {

                return response()->json([
                    'success' => false,
                    'message' => 'File PDF Surat Pesanan tidak valid.'
                ], 422);

            }

            $pdfContent = file_get_contents(
                $pdfFile->getRealPath()
            );

            if (
                $pdfContent === false ||
                substr(ltrim($pdfContent), 0, 5) !== '%PDF-'
            ) {

                return response()->json([
                    'success' => false,
                    'message' => 'Format PDF Surat Pesanan tidak valid.'
                ], 422);

            }

            // =============================================
            // AMBIL DOKUMENTASI PRODUKSI
            // =============================================

            $dataDokumentasi = trim(
                (string) ($header->DokumentasiProduksi ?? '')
            );

            // =============================================
            // FOLDER TEMPORARY
            // =============================================

            $tempDir = storage_path('app/temp-dokumentasi');

            if (!is_dir($tempDir)) {

                if (!mkdir($tempDir, 0755, true) && !is_dir($tempDir)) {

                    throw new \RuntimeException(
                        'Gagal membuat folder temporary.'
                    );

                }

            }

            // =============================================
            // FORMAT NAMA FILE
            // =============================================

            $safeId = preg_replace(
                '/[^A-Za-z0-9_-]/',
                '_',
                $id
            );

            $revisionLabel = str_pad(
                (string) $counterRev,
                2,
                '0',
                STR_PAD_LEFT
            );

            $zipFileName =
                'SP_Dokumentasi_' .
                $safeId .
                '_REV-' .
                $revisionLabel .
                '.zip';

            $zipPath =
                $tempDir .
                DIRECTORY_SEPARATOR .
                'temp_' .
                bin2hex(random_bytes(8)) .
                '.zip';

            // =============================================
            // BUAT FILE ZIP
            // =============================================

            $zip = new \ZipArchive();

            $result = $zip->open(
                $zipPath,
                \ZipArchive::CREATE |
                \ZipArchive::OVERWRITE
            );

            if ($result !== true) {
                throw new \RuntimeException(
                    'Gagal membuat file ZIP.'
                );
            }

            // =============================================
            // MASUKKAN PDF SURAT PESANAN
            // =============================================

            $pdfName =
                'SuratPesanan_' .
                $safeId .
                '_REV-' .
                $revisionLabel .
                '.pdf';

            if (!$zip->addFromString(
                $pdfName,
                $pdfContent
            )) {

                throw new \RuntimeException(
                    'Gagal memasukkan PDF Surat Pesanan ke ZIP.'
                );

            }

            // =============================================
            // MASUKKAN DOKUMENTASI PRODUKSI
            // MENDUKUNG DATA URI DAN BASE64 MENTAH
            // =============================================

            if ($dataDokumentasi !== '') {

                $encodedFiles = [];

                // FORMAT 1: Data URI
                if (preg_match('/data:[^;]+;base64,/i', $dataDokumentasi)) {

                    preg_match_all(
                        '/data:([^;]+);base64,([A-Za-z0-9+\/=\r\n]+)/i',
                        $dataDokumentasi,
                        $matches,
                        PREG_SET_ORDER
                    );

                    foreach ($matches as $match) {
                        $encodedFiles[] = $match[2];
                    }

                } else {

                    // FORMAT 2: Base64 mentah dipisahkan koma
                    $encodedFiles = array_values(
                        array_filter(
                            array_map(
                                'trim',
                                explode(',', $dataDokumentasi)
                            )
                        )
                    );
                }

                if (empty($encodedFiles)) {
                    throw new \RuntimeException(
                        'Dokumentasi Produksi tidak memiliki format Base64 yang valid.'
                    );
                }

                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $fileIndex = 0;

                foreach ($encodedFiles as $encoded) {
                    $base64 = preg_replace(
                        '/\s+/',
                        '',
                        trim($encoded)
                    );

                    $decoded = base64_decode($base64, true);

                    if ($decoded === false) {
                        \Log::warning('BASE64 DOKUMENTASI PRODUKSI TIDAK VALID', [
                            'IDSuratPesanan' => $id,
                            'CounterRev' => $counterRev,
                            'IndexFile' => $fileIndex + 1
                        ]);
                        continue;
                    }

                    // DETEKSI MIME
                    $mime = $finfo->buffer($decoded);

                    // Fallback PDF
                    if (
                        $mime !== 'application/pdf' &&
                        substr(ltrim($decoded), 0, 5) === '%PDF-'
                    ) {
                        $mime = 'application/pdf';
                    }

                    $extension = match ($mime) {
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/gif' => 'gif',
                        'image/webp' => 'webp',
                        'application/pdf' => 'pdf',
                        default => null
                    };

                    if ($extension === null) {
                        continue;
                    }

                    $fileIndex++;

                    $fileName =
                        'DokumentasiProduksi_' .
                        str_pad($fileIndex, 2, '0', STR_PAD_LEFT) .
                        '.' .
                        $extension;

                    if (!$zip->addFromString($fileName, $decoded)) {
                        throw new \RuntimeException(
                            'Gagal memasukkan Dokumentasi Produksi ke ZIP.'
                        );
                    }
                }

                if ($fileIndex === 0) {
                    throw new \RuntimeException(
                        'Tidak ditemukan file Dokumentasi Produksi yang valid.'
                    );
                }

                \Log::info('DOKUMENTASI PRODUKSI BERHASIL DIMASUKKAN ZIP', [
                    'IDSuratPesanan' => $id,
                    'CounterRev' => $counterRev,
                    'JumlahFile' => $fileIndex
                ]);
            }

            // =============================================
            // SELESAIKAN ZIP
            // =============================================

            if (!$zip->close()) {

                throw new \RuntimeException(
                    'Gagal menyelesaikan file ZIP.'
                );

            }

            $zip = null;

            // =============================================
            // DOWNLOAD ZIP
            // =============================================

            return response()
                ->download(
                    $zipPath,
                    $zipFileName,
                    [
                        'Content-Type' => 'application/zip'
                    ]
                )
                ->deleteFileAfterSend(true);

        } catch (\Throwable $e) {

            // =============================================
            // CLEANUP
            // =============================================

            if ($zip instanceof \ZipArchive) {
                @$zip->close();
            }

            if ($zipPath && file_exists($zipPath)) {
                @unlink($zipPath);
            }

            // =============================================
            // LOG ERROR
            // =============================================

            \Log::error(
                'DOWNLOAD SP DAN DOKUMENTASI ERROR',
                [
                    'id' => $id,
                    'counterRev' => $counterRev ?? null,
                    'user' => $nomorUserLogin,
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]
            );

            return response()->json([
                'success' => false,
                'message' => 'Gagal download SP dan Dokumentasi Produksi.',
                'error' => $e->getMessage()
            ], 500);

        }
    }

    public function downloadEmailEml(Request $request, $id)
    {
        $validated = $request->validate([
            'counterRev' => [
                'required',
                'integer',
                'min:0'
            ],
            'sp_pdf' => [
                'required',
                'file',
                'mimes:pdf',
                'max:51200'
            ]
        ]);

        $id = trim((string) $id);
        $counterRev = (int) $validated['counterRev'];

        if ($id === '') {
            return response()->json([
                'success' => false,
                'message' => 'ID Surat Pesanan tidak ditemukan.'
            ], 422);
        }

        $filePath = null;

        try {
            // =============================================
            // AMBIL HEADER SP SESUAI COUNTER REV
            // =============================================
            $header = DB::connection('ConnSales')
                ->table('T_HeaderPesanan')
                ->select(
                    'IDSuratPesanan',
                    'CounterRev',
                    'DokumentasiProduksi',
                    'AccManager',
                    'TglAccManager'
                )
                ->where('IDSuratPesanan', $id)
                ->where('CounterRev', $counterRev)
                ->whereNull('Deleted')
                ->whereNotNull('AccManager')
                ->whereNotNull('TglAccManager')
                ->first();

            if (!$header) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data SP tidak ditemukan atau belum ACC Manager.'
                ], 404);
            }

            // =============================================
            // AMBIL PDF CETAK SURAT PESANAN
            // =============================================

            $pdfFile = $request->file('sp_pdf');

            if (!$pdfFile || !$pdfFile->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'File PDF Surat Pesanan tidak valid.'
                ], 422);
            }

            $pdfContent = file_get_contents($pdfFile->getRealPath());

            if ($pdfContent === false || substr(ltrim($pdfContent), 0, 5) !== '%PDF-') {
                return response()->json([
                    'success' => false,
                    'message' => 'Format PDF Surat Pesanan tidak valid.'
                ], 422);
            }

            // =============================================
            // AMBIL DOKUMENTASI PRODUKSI
            // =============================================
            $dataDokumentasi = trim((string) ($header->DokumentasiProduksi ?? ''));

            $files = [];
            if ($dataDokumentasi !== '') {

                // =============================================
                // PARSING DATA BASE64
                // =============================================
                $encodedFiles = [];

                if (preg_match('/data:[^;]+;base64,/i', $dataDokumentasi)) {
                    preg_match_all(
                        '/data:([^;]+);base64,([A-Za-z0-9+\/=\r\n]+)/i',
                        $dataDokumentasi,
                        $matches,
                        PREG_SET_ORDER
                    );

                    foreach ($matches as $match) {
                        $encodedFiles[] = [
                            'base64' => $match[2],
                            'mime' => strtolower(trim($match[1]))
                        ];
                    }

                } else {
                    $rawFiles = preg_split(
                        '/\s*,\s*/',
                        $dataDokumentasi,
                        -1,
                        PREG_SPLIT_NO_EMPTY
                    );

                    foreach ($rawFiles as $rawFile) {
                        $encodedFiles[] = [
                            'base64' => $rawFile,
                            'mime' => null
                        ];
                    }
                }

                if (empty($encodedFiles)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Format Dokumentasi Produksi tidak valid.'
                    ], 422);
                }

                // =============================================
                // DECODE BASE64 DAN DETEKSI MIME
                // =============================================
                $finfo = new \finfo(FILEINFO_MIME_TYPE);

                foreach ($encodedFiles as $encodedFile) {
                    $base64 = preg_replace(
                        '/\s+/',
                        '',
                        trim($encodedFile['base64'])
                    );

                    $decoded = base64_decode($base64, true);

                    if ($decoded === false || $decoded === '') {
                        continue;
                    }

                    // DETEKSI MIME
                    $detectedMime = $finfo->buffer($decoded);
                    $declaredMime = $encodedFile['mime'];
                    $mime = $detectedMime;

                    // FALLBACK MIME
                    if (!$mime || $mime === 'application/octet-stream') {
                        $mime = $declaredMime;
                    }

                    // FALLBACK PDF
                    if (substr(ltrim($decoded), 0, 5) === '%PDF-') {
                        $mime = 'application/pdf';
                    }

                    // TENTUKAN EXTENSION
                    $extension = match ($mime) {
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/gif' => 'gif',
                        'image/webp' => 'webp',
                        'application/pdf' => 'pdf',

                        default => null
                    };

                    if ($extension === null) {
                        continue;
                    }

                    $files[] = [
                        'content' => $decoded,
                        'mime' => $mime,
                        'extension' => $extension
                    ];
                }

                // Dokumentasi tersedia tetapi seluruh file tidak valid.
                if (empty($files)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Dokumentasi Produksi tersedia, tetapi format file tidak valid.'
                    ], 422);
                }

            } else {
                \Log::info(
                    'SURAT PESANAN TANPA DOKUMENTASI PRODUKSI',
                    [
                        'IDSuratPesanan' => $id,
                        'CounterRev' => $counterRev
                    ]
                );
            }

            // =============================================
            // FORMAT NAMA FILE
            // =============================================
            $safeId = preg_replace(
                '/[^A-Za-z0-9_-]/',
                '_',
                $id
            );

            $revisionLabel = str_pad(
                (string) $counterRev,
                2,
                '0',
                STR_PAD_LEFT
            );

            // =============================================
            // PERSIAPAN SEMUA ATTACHMENT
            // =============================================

            $attachments = [];

            // ---------------------------------------------
            // PDF CETAK SURAT PESANAN
            // ---------------------------------------------

            $attachments[] = [
                'content' => $pdfContent,
                'mime' => 'application/pdf',
                'filename' =>
                    'SuratPesanan_' .
                    $safeId .
                    '_REV-' .
                    $revisionLabel .
                    '.pdf'
            ];

            // ---------------------------------------------
            // DOKUMENTASI PRODUKSI
            // ---------------------------------------------

            foreach ($files as $index => $file) {

                $fileName =
                    'DokumentasiProduksi_' .
                    str_pad(
                        $index + 1,
                        2,
                        '0',
                        STR_PAD_LEFT
                    ) .
                    '.' .
                    $file['extension'];

                $attachments[] = [
                    'content' => $file['content'],
                    'mime' => $file['mime'],
                    'filename' => $fileName
                ];

            }

            // =============================================
            // HEADER EMAIL
            // =============================================

            $subject = 'Surat Pesanan ' . $id;
            $encodedSubject =
                '=?UTF-8?B?' .
                base64_encode($subject) .
                '?=';

            $boundaryMixed = 'mixed_' . bin2hex(random_bytes(12));
            $eml = '';
            $eml .= 'Date: ' . date(DATE_RFC2822) . "\r\n";
            $eml .= 'Subject: ' . $encodedSubject . "\r\n";
            $eml .= 'X-Unsent: 1' . "\r\n";
            $eml .= 'MIME-Version: 1.0' . "\r\n";
            $eml .= 'Content-Type: multipart/mixed; boundary="' . $boundaryMixed . '"' . "\r\n\r\n";

            // =============================================
            // BODY EMAIL KOSONG
            // =============================================
            $eml .= '--' . $boundaryMixed . "\r\n";
            $eml .= "Content-Type: text/plain; charset=UTF-8\r\n";
            $eml .= "Content-Transfer-Encoding: 7bit\r\n\r\n";

            // =============================================
            // MASUKKAN SEMUA ATTACHMENT
            // =============================================

            foreach ($attachments as $file) {
                $fileName = $file['filename'];
                $eml .= '--' . $boundaryMixed . "\r\n";
                $eml .=
                    'Content-Type: ' .
                    $file['mime'] .
                    '; name="' .
                    $fileName .
                    '"' .
                    "\r\n";

                $eml .= "Content-Transfer-Encoding: base64\r\n";
                $eml .=
                    'Content-Disposition: attachment; filename="' .
                    $fileName .
                    '"' .
                    "\r\n\r\n";

                $eml .= chunk_split(
                    base64_encode($file['content']),
                    76,
                    "\r\n"
                );
            }

            // =============================================
            // SELESAIKAN MIME
            // =============================================
            $eml .= '--' . $boundaryMixed . "--\r\n";

            // =============================================
            // SIMPAN FILE EML SEMENTARA
            // =============================================
            $tempDir = storage_path('app/temp-email');

            if (!is_dir($tempDir)) {
                if (!mkdir($tempDir, 0755, true) && !is_dir($tempDir)) {
                    throw new \RuntimeException(
                        'Gagal membuat folder temporary email.'
                    );
                }
            }

            $filePath =
                $tempDir .
                DIRECTORY_SEPARATOR .
                'draft_' .
                bin2hex(random_bytes(10)) .
                '.eml';

            $saved = file_put_contents(
                $filePath,
                $eml,
                LOCK_EX
            );

            if ($saved === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan file EML.'
                );
            }

            // =============================================
            // DOWNLOAD FILE EML
            // =============================================
            $downloadName =
                'SuratPesanan_' .
                $safeId .
                '_REV-' .
                $revisionLabel .
                '.eml';

            // =============================================
            // BUAT SIGNED URL UNTUK OUTLOOK HELPER
            // =============================================
            $token = basename($filePath, '.eml');

            $openUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
                'ListSPSudahAcc.emailEml.open',
                now()->addMinutes(5),
                [
                    'token' => $token
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Draft Email berhasil dibuat.',
                'open_url' => $openUrl
            ]);

        } catch (\Throwable $e) {

            // =============================================
            // CLEANUP FILE TEMPORARY
            // =============================================
            if ($filePath && is_file($filePath)) {
                @unlink($filePath);
            }

            // =============================================
            // LOG ERROR
            // =============================================
            \Log::error(
                'DOWNLOAD EMAIL EML ERROR',
                [
                    'id' => $id,
                    'counterRev' => $counterRev,
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ]
            );

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat file EML. Silakan periksa log aplikasi.'
            ], 500);

        }
    }

    public function openEmailEml(Request $request, $token)
    {
        // Validasi token
        if (!preg_match('/^draft_[a-f0-9]{20}$/', $token)) {
            abort(404, 'Token EML tidak valid.');
        }

        $filePath = storage_path('app/temp-email/' . $token . '.eml');
        if (!is_file($filePath)) {
            abort(404, 'File EML tidak ditemukan.');
        }

        // File diambil oleh Outlook Helper,
        // bukan di-download melalui browser.
        return response()->download(
            $filePath,
            $token . '.eml',
            [
                'Content-Type' => 'message/rfc822',
                'Cache-Control' => 'no-store, private'
            ]
        )->deleteFileAfterSend(true);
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

    public function update($id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
