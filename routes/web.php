<?php
use function foo\func;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QC\QCController;
use App\Http\Controllers\COA\COA\ACCController;
use App\Http\Controllers\COA\COA\PrintController;
use App\Http\Controllers\COA\COA\ResultController;
use App\Http\Controllers\COA\FIBC\FIBCPrintController;
use App\Http\Controllers\COA\FIBC\ACC\ACCQCManController;
use App\Http\Controllers\COA\FIBC\ACC\ACCQCSpvController;
use App\Http\Controllers\QC\Afalan\QCInputAfalanController;
use App\Http\Controllers\QC\Extruder\QCExtruderBController;

use App\Http\Controllers\QC\Extruder\QCExtruderDController;
use App\Http\Controllers\COA\FIBC\Input\InputTestController;
use App\Http\Controllers\COA\COA\Master\MasterPartController;
use App\Http\Controllers\COA\COA\Master\MasterTypeController;
use App\Http\Controllers\QC\Afalan\QCKoreksiAfalanController;
use App\Http\Controllers\COA\FIBC\Input\InputDetailController;
use App\Http\Controllers\COA\COA\Master\MasterMaterialController;
use App\Http\Controllers\QC\Circular\QCCircularTropodoController;
use App\Http\Controllers\QC\Extruder\QCExtruderTropodoController;
use App\Http\Controllers\QC\Circular\QCCircularMojosariController;

use App\Http\Controllers\Extruder\ExtruderController;
use function PHPUnit\Framework\assertDirectoryIsReadable;
use App\Http\Controllers\Circular\OrderCircularController;
use App\Http\Controllers\Circular\MasterCircularController;
use App\Http\Controllers\Circular\ProsesCircularController;
use App\Http\Controllers\Circular\InformasiCircularController;
use App\Http\Controllers\Extruder\ExtruderNet\OrderController;
use App\Http\Controllers\Extruder\ExtruderNet\BenangController;
use App\Http\Controllers\Extruder\ExtruderNet\MasterController;
use App\Http\Controllers\Extruder\BeratKomposisi\BeratController;
use App\Http\Controllers\Extruder\ExtruderNet\KonversiController;
use App\Http\Controllers\Extruder\ExtruderNet\PencatatanController;
use App\Http\Controllers\Accounting\Piutang\UpdateKursBKMController;
use App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController;
use App\Http\Controllers\Extruder\BeratKomposisi\KomposisiController;
use App\Http\Controllers\Extruder\WarehouseTerima\WarehouseController;
use App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController;
use App\Http\Controllers\Accounting\Piutang\BKMBKKPembulatanController;
use App\Http\Controllers\Accounting\Informasi\CetakNotaKreditController;
use App\Http\Controllers\Accounting\Informasi\CetakNotaDanFakturController;
use App\Http\Controllers\Accounting\Piutang\BatalBKMTransistorisController;
use App\Http\Controllers\Accounting\Piutang\MaintenanceBKMTransistorisBankController;

use App\Http\Controllers\Inventory\InventoryController;
use App\Http\Controllers\Inventory\Master\StokBarangController;
use App\Http\Controllers\Inventory\Informasi\KartuStokController;
use App\Http\Controllers\Inventory\Master\KodePerkiraanController;
use App\Http\Controllers\Inventory\Master\MaintenanceTypeController;
use App\Http\Controllers\Inventory\Master\MaintenanceObjekController;
use App\Http\Controllers\Inventory\Informasi\CariKodeBarangController;
use App\Http\Controllers\Inventory\Informasi\LacakTransaksiController;
use App\Http\Controllers\Inventory\Transaksi\Hibah\AccHibahController;
use App\Http\Controllers\Inventory\Informasi\TransaksiHarianController;
use App\Http\Controllers\Inventory\Informasi\TransaksiBulananController;
use App\Http\Controllers\Inventory\Transaksi\TerimaPurchasingController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\MhnPemberiController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\MhnPenerimaController;
use App\Http\Controllers\Inventory\Informasi\ListDetailTransaksiController;
use App\Http\Controllers\Inventory\Transaksi\Hibah\PenerimaHibahController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\AccSatuDivisiController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\PemberiBarangController;
use App\Http\Controllers\Inventory\Transaksi\PemakaianGelondonganController;
use App\Http\Controllers\Inventory\Transaksi\Hibah\PermohonanHibahController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\AccMhnPenerimaController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\MhnMasukKeluarController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\ReturPenjualanController;
use App\Http\Controllers\Inventory\Transaksi\Konversi\KonversiBarangController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\AccPemberiBarangController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\PemberiBarangAssController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\AccMhnMasukKeluarController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\PermohonanPenerimaController;
use App\Http\Controllers\Inventory\Transaksi\Konversi\AccKonversiBarangController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\PermohonanSatuDivisiController;
use App\Http\Controllers\Inventory\Transaksi\Penyesuaian\PenyesuaianBarangController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\PermohonanPenerimaBenangController;
use App\Http\Controllers\Inventory\Transaksi\Penghangusan\PenghangusanBarangController;
use App\Http\Controllers\Inventory\Transaksi\Penyesuaian\AccPenyesuaianBarangController;
use App\Http\Controllers\Inventory\Transaksi\TerimaBenang\TerimaBenangGedungDController;
use App\Http\Controllers\Inventory\Transaksi\TerimaBenang\TerimaBenangTropodoController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\KeluarBarangUntukPenjualanController;
use App\Http\Controllers\Inventory\Transaksi\Mutasi\PengembalianPascaPenjualanController;
use App\Http\Controllers\Inventory\Transaksi\Penghangusan\AccPenghangusanBarangController;

use App\Http\Controllers\Sales\Penjualan\AccPenjualanKencanaController;
use App\Http\Controllers\Sales\Penjualan\ScanBarcodeKencanaController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomeComProController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\IntercomController;
use Illuminate\Support\Facades\Session;

use App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController;
use App\Http\Controllers\WORKSHOP\Workshop\Proyek\MaintenanceOrderProyekController;
use App\Http\Controllers\WORKSHOP\Workshop\Informasi\OrderKerja;
use App\Http\Controllers\WORKSHOP\Workshop\Informasi\OrderProyek;

use App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController;
use App\Http\Controllers\Beli\Transaksi\FinalApproveController;

use App\Http\Controllers\Kencana\Inventory\TerimaPurchasingKencanaController;
use App\Http\Controllers\Kencana\Inventory\KonversiBarangKencanaController;
use App\Http\Controllers\Kencana\Inventory\AccKonversiBarangKencanaController;
use App\Http\Controllers\Kencana\Inventory\PenyesuaianBarangKencanaController;
use App\Http\Controllers\Kencana\Inventory\PenghangusanBarangKencanaController;
use App\Http\Controllers\Kencana\Inventory\PermohonanSatuDivisiKencanaController;
use App\Http\Controllers\Kencana\Inventory\AccSatuDivisiKencanaController;
use App\Http\Controllers\Kencana\Inventory\MhnPenerimaKencanaController;
use App\Http\Controllers\Kencana\Inventory\AccMhnPenerimaKencanaController;
use App\Http\Controllers\Kencana\Inventory\AccPemberiBarangKencanaController;
use App\Http\Controllers\Kencana\Inventory\PemberiBarangKencanaController;
use App\Http\Controllers\Kencana\Inventory\MhnPemberiKencanaController;
use App\Http\Controllers\Kencana\Inventory\PermohonanPenerimaKencanaController;
use App\Http\Controllers\Kencana\Inventory\PermohonanPenerimaBenangKencanaController;
use App\Http\Controllers\Kencana\Inventory\KodePerkiraanKencanaController;
use App\Http\Controllers\Kencana\Inventory\MaintenanceObjekKencanaController;
use App\Http\Controllers\Kencana\Inventory\MaintenanceTypeKencanaController;
use App\Http\Controllers\Kencana\Inventory\StokBarangKencanaController;
use App\Http\Controllers\Kencana\Inventory\CariKodeBarangKencanaController;
use App\Http\Controllers\Kencana\Inventory\KartuStokKencanaController;
use App\Http\Controllers\Kencana\Inventory\ListDetailTransaksiKencanaController;
use App\Http\Controllers\Kencana\Inventory\LacakTransaksiKencanaController;
use App\Http\Controllers\Kencana\Inventory\TransaksiBulananKencanaController;
use App\Http\Controllers\Kencana\Inventory\TransaksiHarianKencanaController;

use App\Http\Controllers\GPS\JadwalKonstruksi\konstruksiEstimasiController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiBagianGambarController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiJadwalController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiJamKerjaController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiEstimasiTanggalController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiEstimasiWaktuController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiFinishController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiEditWorkstationController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiEditOrderController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiDeleteWorkstationController;
use App\Http\Controllers\GPS\JadwalKonstruksi\KonstruksiDeleteOrderController;

use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanMaterialTypeController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanBagianBarangController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanJadwalController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanJamKerjaController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanEditMesinController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanEditOrderController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanEstimasiTanggalController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanEstimasiWaktuController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanJumlahBarangController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanFinishController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanDeleteMesinController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanDeleteOrderController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanMakloonController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanHargaMaterialController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanSparePartController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanOrderProyekController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanFinishRencanaController;
use App\Http\Controllers\GPS\JadwalPengerjaan\PengerjaanFinishSelesaiController;

use App\Http\Controllers\GPS\InformasiKonstruksi\InfoKonstruksiWorkstationController;
use App\Http\Controllers\GPS\InformasiKonstruksi\InfoKonstruksiOrderController;
use App\Http\Controllers\GPS\InformasiKonstruksi\InfoKonstruksiOrderGambarController;
use App\Http\Controllers\GPS\InformasiKonstruksi\InfoKonstruksiEstimasiController;
use App\Http\Controllers\GPS\InformasiKonstruksi\InfoKonstruksiGrafikWorkstationController;
use App\Http\Controllers\GPS\InformasiKonstruksi\InfoKonstruksiBulananController;
use App\Http\Controllers\GPS\InformasiKonstruksi\InfoKonstruksiHistoriController;

use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanMesinController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanOrderController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanOrderProyekController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanEdmCncController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanDrillMillScrapController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanGrindingController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanLasController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanPunchInjectCastingController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanTurningController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanFinishingController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanMakloonController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanGrafikOrderController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanBulananController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanHistoriController;
use App\Http\Controllers\GPS\InformasiPengerjaan\InfoPengerjaanSparePartController;

use App\Http\Controllers\GPS\Laporan\LaporanOrderGambarController;
use App\Http\Controllers\GPS\Laporan\LaporanOrderPengerjaanController;
use App\Http\Controllers\GPS\Laporan\LaporanHasilPengerjaanController;
use App\Http\Controllers\Kencana\Accounting\BKMTransistorisBankKencanaController;
use App\Http\Controllers\Kencana\Accounting\BatalBKMTransistorisKencanaController;
use App\Http\Controllers\Kencana\Accounting\BKMBKKPembulatanKencanaController;
use App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController;
use App\Http\Controllers\Kencana\Accounting\BKMBKKNotaKreditKencanaController;
use App\Http\Controllers\Kencana\Accounting\UpdateKursBKMKencanaController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
$redirectIfAuthenticated = function () {
    if (Auth::guest())
        return view('auth.login');
    else
        return redirect('/home');
};

Route::get('/', $redirectIfAuthenticated);
Route::get('/logout', $redirectIfAuthenticated);
Route::get('/pengumuman/lampiran/{id}', [HomeController::class, 'lampiran'])
    ->name('pengumuman.lampiran');
//Auth::routes();
Route::get('/refresh-csrf', function () {
    return response()->json(['csrf_token' => csrf_token()]);
});
Route::get('/test', 'App\Http\Controllers\testController@index'); //untuk registrasi user password

Route::get('/login', 'App\Http\Controllers\LoginController@index')->name('login');
Route::post('Register', 'App\Http\Controllers\LoginController@Register')->name('register');
Route::post('login', 'App\Http\Controllers\LoginController@login');
Route::post('/logout', 'App\Http\Controllers\LoginController@logout')->name('logout');
Route::get('/sessionexpired', 'App\Http\Controllers\LoginController@sessionexpired')->name('sessionexpired');
Route::get('/check-pdf-server', function () {
    try {
        $ctx = stream_context_create(['http' => ['timeout' => 2]]);
        file_get_contents("http://192.168.99.94:8081", false, $ctx);
        return response()->json(['alive' => true]);
    } catch (\Exception $e) {
        return response()->json(['alive' => false]);
    }
});

// =============================================
// OPEN EML OLEH OUTLOOK HELPER
// LETAKKAN DI LUAR GRUP AUTH
// =============================================
Route::get('ListSPSudahAcc/email-eml/open/{token}', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\ListSPSudahAccController::class, 'openEmailEml'])->where('token', '[A-Za-z0-9_-]+')->middleware('signed')->name('ListSPSudahAcc.emailEml.open');
Route::post('/PurchaseOrder/SendEmailSupplier', [App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController::class, 'sendEmailSupplier']);
Route::get('/purchase-order/download-pdf/{no_po}', [App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController::class, 'downloadPdf'])->name('purchase.download.pdf');
Route::get('/cetak-sj/download-pdf/{no_sj}', [App\Http\Controllers\Sales\Cetak\CetakSJController::class, 'downloadPdf'])->name('cetaksj.download.pdf');

Route::fallback(function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    abort(404);
});
Route::group(['middleware' => ['auth']], function () {
    Route::get('/home', 'App\Http\Controllers\HomeController@index')->name('home');
    Route::post('/pengumuman/store', [HomeController::class, 'store'])->name('pengumuman.store');
    Route::get('/meeting', [MeetingController::class, 'index'])->name('meeting.index');
    Route::get('/meeting/rekap', [MeetingController::class, 'rekapMeeting']);
    Route::get('/meeting/{id}', [MeetingController::class, 'show'])->name('meeting.show');
    Route::post('/meeting/room', [MeetingController::class, 'storeRoom']);
    Route::post('/meeting/storeMeeting', [MeetingController::class, 'storeMeeting']);
    Route::post('/meeting/update', [MeetingController::class, 'updateMeeting']);
    Route::post('/meeting/cancel', [MeetingController::class, 'cancelMeeting']);
    Route::post('/meeting/admin/store', [MeetingController::class, 'storeAdministrator']);
    Route::get('/meeting/monthly/{room}', [MeetingController::class, 'monthlyMeetings']);
    Route::resource('intercom', IntercomController::class);
    Route::get('/heartbeat', function () {
        return response()->json(['status' => 'ok']);
    });
    Route::get('/bon-kas/list-acc', [App\Http\Controllers\BonKasController::class, 'listAccBonKas'])->name('bon-kas.list-acc');
    Route::resource('bon-kas', App\Http\Controllers\BonKasController::class);
    Route::get('/bon-kas-putih', [App\Http\Controllers\BonKasController::class, 'bonKasPutih'])->name('bonKasPutih');
    Route::get('/bon-kas-merah', [App\Http\Controllers\BonKasController::class, 'bonKasMerah'])->name('bonKasMerah');
    Route::get('/list-bon-kas-putih', [App\Http\Controllers\BonKasController::class, 'listPutih'])->name('listBonKasPutih');
    Route::get('/list-bon-kas-merah', [App\Http\Controllers\BonKasController::class, 'listMerah'])->name('listBonKasMerah');

    Route::post('/surat-mohon/{id}/kirim', [App\Http\Controllers\SuratMohonController::class, 'kirim'])->name('surat-mohon.kirim');
    Route::patch('/surat-mohon/{id}/batal', [App\Http\Controllers\SuratMohonController::class, 'batal'])->name('surat-mohon.batal');
    Route::resource('surat-mohon', App\Http\Controllers\SuratMohonController::class);
    Route::patch('/list-surat-mohon/{id}/batal', [App\Http\Controllers\ListSuratMohonController::class, 'batal'])->name('list-surat-mohon.batal');
    Route::resource('list-surat-mohon', App\Http\Controllers\ListSuratMohonController::class);

    Route::post('/surat-cuti/{id}/kirim', [App\Http\Controllers\SuratCutiController::class, 'kirim'])->name('surat-cuti.kirim');
    Route::patch('/surat-cuti/{id}/batal', [App\Http\Controllers\SuratCutiController::class, 'batal'])->name('surat-cuti.batal');
    Route::resource('surat-cuti', App\Http\Controllers\SuratCutiController::class);
    Route::patch('/list-surat-cuti/{id}/batal', [App\Http\Controllers\ListSuratCutiController::class, 'batal'])->name('list-surat-cuti.batal');
    Route::resource('list-surat-cuti', App\Http\Controllers\ListSuratCutiController::class);

    #region Beli
    Route::get('Beli', 'App\Http\Controllers\HomeController@Beli');

    Route::resource('ListOrder', App\Http\Controllers\Beli\Transaksi\ListOrderController::class);
    Route::resource('DaftarHarga', App\Http\Controllers\Beli\Informasi\DaftarHargaController::class);
    Route::resource('Approve', App\Http\Controllers\Beli\Transaksi\ApproveController::class);
    Route::resource('FinalApprove', App\Http\Controllers\Beli\Transaksi\FinalApproveController::class);
    Route::resource('MaintenanceOrderPembelian', App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController::class);
    Route::resource('CariType', App\Http\Controllers\Beli\Informasi\CariTypeController::class);
    Route::resource('Supplier', App\Http\Controllers\Beli\Master\SupplierController::class);
    Route::resource('HistoryPembelianMaster', App\Http\Controllers\Beli\Master\HistoryPembelianMasterController::class);
    Route::resource('MaintenanceKodeBarang', App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController::class);
    Route::resource('BatalTransfer', App\Http\Controllers\Beli\Master\BatalTransferController::class);
    Route::resource('PurchaseOrder', App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController::class);
    Route::resource('IsiSupplierHarga', App\Http\Controllers\Beli\TransaksiBeli\IsiSupplierHargaController::class);
    Route::resource('ReturBTTB', App\Http\Controllers\Beli\TransaksiBeli\ReturBTTBController::class);
    Route::resource('IsiBeaImpor', App\Http\Controllers\Beli\TransaksiBeli\IsiBeaController::class);
    Route::resource('CreateBTTB', App\Http\Controllers\Beli\TransaksiBeli\CreateBTTBController::class);
    Route::resource('KoreksiStatusBeli', App\Http\Controllers\Beli\TransaksiBeli\KoreksiStatusBeliController::class);
    Route::resource('ListOrderSudahAppManager', App\Http\Controllers\Beli\TransaksiBeli\ListOrderAppManagerController::class);
    Route::resource('TransferBarang', App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController::class);
    Route::resource('ListSemuaOrder', App\Http\Controllers\Beli\Informasi\ListSemuaOrderController::class);
    Route::resource('FotoBarang', App\Http\Controllers\Beli\TransaksiBeli\FotoBarangController::class);
    Route::resource('ReminderFinalApprove', App\Http\Controllers\Beli\TransaksiBeli\ReminderFinalApproveController::class);
    Route::resource('ReminderApprove', App\Http\Controllers\Beli\Transaksi\ReminderApproveController::class);
    Route::get('/IsiSupplierHarga/{id}/Redisplay', 'App\Http\Controllers\Beli\TransaksiBeli\IsiSupplierHargaController@redisplay')->name('isisupplierharga.redisplay');
    Route::post('/Supplier/{id}', 'App\Http\Controllers\Beli\Master\SupplierController@destroy')->name('supplier.destroy');
    Route::post('getallsupplier', 'App\Http\Controllers\Beli\Master\SupplierController@getallsupplier');
    Route::get('/options/supplierselect/{id}', 'App\Http\Controllers\Beli\Master\SupplierController@getSupplier');
    Route::get('/Maintenance/KodeBarang', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@kodeBarang')->name('maintenancekodebarang.kodebarang');
    Route::get('/Maintenance/Data', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@data')->name('maintenancekodebarang.data');
    Route::get('/Maintenance/Kategori', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@kategori')->name('maintenancekodebarang.kategori');
    Route::get('/Maintenance/SubKategori', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@subKategori')->name('maintenancekodebarang.subkategori');
    Route::get('/Maintenance/NamaBarang', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@namaBarang')->name('maintenancekodebarang.namabarang');
    Route::get('/Maintenance/CekNamaBarang', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@cekNamaBarang')->name('maintenancekodebarang.ceknamabarang');
    Route::post('/Maintenance/TambahKategori', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@tambahKategori')->name('maintenancekodebarang.tambahkateegori');
    Route::post('/Maintenance/Isi', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@isi')->name('maintenancekodebarang.isi');
    Route::post('/Maintenance/Koreksi', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@koreksi')->name('maintenancekodebarang.koreksi');
    Route::post('/Maintenance/ProsesHapus', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@prosesHapus')->name('maintenancekodebarang.hapus');
    Route::post('/Maintenance/TambahSubKategori', 'App\Http\Controllers\Beli\Master\MaintenanceKodeBarangController@tambahSubKategori')->name('maintenancekodebarang.tambahsubkategori');
    Route::post('/BatalTransfer/Proses', 'App\Http\Controllers\Beli\Master\BatalTransferController@batal')->name('bataltransfer.proses');
    Route::get('/GETPurchaseOrder', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@redisplay');
    Route::get('/GETOrder', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@display');
    Route::get('/GETPost', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@show1');
    Route::get('/GETabel', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@showtbl');
    Route::post('/PurchaseOrder/GetEmailSupplier', [App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController::class, 'getEmailSupplier']);
    Route::get('/OpenReviewPO', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@reviewPO');
    Route::put('/OpenReviewPO/Print', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@printReviewPO');
    Route::get('getManager/{kdDiv}', 'App\Http\Controllers\Beli\Transaksi\ReminderApproveController@getManager');


    Route::post('/purchase-order/upload-ttd', [App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController::class, 'uploadTtdPath'])->name('purchaseOrder.uploadTtdPath');
    Route::get('/purchase-order/ttd-base64/{nomorUser}', [App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController::class, 'showTtd']);
    // Route::get('/purchase-order/ttd-image/{nomorUser}', [App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController::class, 'showTtd2'])->name('po.ttd');

    Route::get('/test-ttd-jpg/{nomorUser}', [App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController::class, 'showTtdJpg']);
    Route::get('/purchase-order/print/{no_po}', [App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController::class, 'printPO'])->name('po.print');

    Route::get('/OpenReviewBTTB', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@reviewBTTB');
    Route::put('/OpenReviewBTTB/Print', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@printReviewBTTB');
    Route::post('/PurchaseOrder/Cancel/Close', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@cancel');
    Route::post('/PurchaseOrder/Cancel/Close1', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@cancel1');
    Route::get('/get/dataPermohonanDivisi/{stBeli}/{Kd_Div}', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@getPermohonanDivisi');
    Route::get('/get/dataPermohonanUser/{requester}', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@getPermohonanUser');
    Route::get('/get/dataPermohonanOrder/{noTrans}', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@getPermohonanOrder');
    Route::get('/get/dataPermohonanDivisiNyantol/{stBeli}/{Kd_Div}', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@getPermohonanDivisiNyantol');
    Route::get('/get/dataPermohonanUserNyantol/{requester}', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@getPermohonanUserNyantol');
    Route::get('/get/dataPermohonanOrderNyantol/{noTrans}', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@getPermohonanOrderNyantol');
    Route::put('/PurchaseOrderr/create/CloseOrder', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@closeOrder');
    Route::put('/PurchaseOrderr/create/BackCreatePO', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@backCreatePO');
    Route::get('/openFormCreateSPPB/create', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@openFormCreateSPPB');
    Route::get('/openFormCreateSPPB/create/DaftarSupplier', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@daftarSupplier');
    Route::get('/openFormCreateSPPB/create/Print', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@print');
    Route::post('/openFormCreateSPPB/create/Submit', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@submit');
    Route::put('/openFormCreateSPPB/create/Update', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@update');
    Route::put('/openFormCreateSPPB/create/Remove', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@remove');
    Route::put('/openFormCreateSPPB/create/Reject', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@reject');
    Route::put('/openFormCreateSPPB/create/Post', 'App\Http\Controllers\Beli\TransaksiBeli\PurchaseOrderController@post');
    Route::put('/IsiSupplierHarga/{id}/Approve', 'App\Http\Controllers\Beli\TransaksiBeli\IsiSupplierHargaController@approve')->name('isisupplierharga.approve');
    Route::get('/IsiSupplierHarga/{id}/DaftarData', 'App\Http\Controllers\Beli\TransaksiBeli\IsiSupplierHargaController@daftarData')->name('isisupplierharga.daftardata');
    Route::get('/IsiSupplierHarga/{id}/DaftarSupplier', 'App\Http\Controllers\Beli\TransaksiBeli\IsiSupplierHargaController@daftarSupplier')->name('isisupplierharga.daftarsupplier');
    Route::put('/IsiSupplierHarga/{id}/Reject', 'App\Http\Controllers\Beli\TransaksiBeli\IsiSupplierHargaController@reject')->name('isisupplierharga.reject');
    Route::get('/RReturBTTB/Display', 'App\Http\Controllers\Beli\TransaksiBeli\ReturBTTBController@po');
    Route::get('/RReturBTTB/GETRetur', 'App\Http\Controllers\Beli\TransaksiBeli\ReturBTTBController@kdbrg');
    Route::get('/RReturBTTB/checkInvPenyesuaian', 'App\Http\Controllers\Beli\TransaksiBeli\ReturBTTBController@checkInvPenyesuaian');
    Route::post('/RReturBTTB/InvInsertTmp', 'App\Http\Controllers\Beli\TransaksiBeli\ReturBTTBController@invInsertTmp');
    Route::post('/RReturBTTB/AccHangus', 'App\Http\Controllers\Beli\TransaksiBeli\ReturBTTBController@accHangus');
    Route::put('/RReturBTTB/Batal', 'App\Http\Controllers\Beli\TransaksiBeli\ReturBTTBController@batal');
    Route::put('/RReturBTTB/Retur', 'App\Http\Controllers\Beli\TransaksiBeli\ReturBTTBController@retur');
    Route::get('/Create', 'App\Http\Controllers\Beli\TransaksiBeli\CreateBTTBController@createbttb');
    Route::get('/Drop1', 'App\Http\Controllers\Beli\TransaksiBeli\CreateBTTBController@drop1');
    Route::get('/GetTabel', 'App\Http\Controllers\Beli\TransaksiBeli\CreateBTTBController@drop1');
    Route::get('/CCreateBTTB/CreateNoBTTB', 'App\Http\Controllers\Beli\TransaksiBeli\CreateBTTBController@createNoBTTB');
    Route::get('/CCreateBTTB/SetStatusPO', 'App\Http\Controllers\Beli\TransaksiBeli\CreateBTTBController@setStatusPO');
    Route::get('/CCreateBTTB/Print', 'App\Http\Controllers\Beli\TransaksiBeli\CreateBTTBController@print');
    Route::post('/CCreateBTTB/PostData', 'App\Http\Controllers\Beli\TransaksiBeli\CreateBTTBController@post');
    Route::get('/TransferBrg/Divisi', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@divisi')->name('transferbarang.divisi');
    Route::get('/TransferBrg/Redisplay', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@redisplay')->name('transferbarang.redisplay');
    Route::get('/TransferBrg/Tampil/{id}', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@tampil');
    Route::get('/TransferBarang/TransferBTTB', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@show');
    Route::get('/TransferBarang/TransferBTTB/LoadData', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@loadData')->name('transferbttb.loaddata');
    Route::get('/TransferBarang/TransferBTTB/LoadSatuan', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@loadSatuan')->name('transferbttb.loadsatuan');
    Route::get('/TransferBarang/TransferBTTB/DataDivisi', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@divisiBTTB')->name('transferbttb.datadivisi');
    Route::get('/TransferBarang/TransferBTTB/DataObjek', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@objek')->name('transferbttb.dataobjek');
    Route::get('/TransferBarang/TransferBTTB/LoadKelomDLL', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@loadKelomDLL')->name('transferbttb.loadkelomdll');
    Route::put('/TransferBarang/TransferBTTB/Koreksi', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@koreksi')->name('transferbttb.koreksi');
    Route::post('/TransferBarang/TransferBTTB/Transfer', 'App\Http\Controllers\Beli\TransaksiBeli\TransferBarangController@transfer')->name('transferbttb.transfer');
    Route::get('/StatusBeli/Redisplay', 'App\Http\Controllers\Beli\TransaksiBeli\KoreksiStatusBeliController@redisplay')->name('koreksistatusbeli.redisplay');
    Route::post('/StatusBeli/Update', 'App\Http\Controllers\Beli\TransaksiBeli\KoreksiStatusBeliController@update')->name('koreksistatusbeli.update');
    Route::get('/ListOrderAppManager/Redisplay', 'App\Http\Controllers\Beli\TransaksiBeli\ListOrderAppManagerController@redisplay')->name('listordersudahappmanager.redisplay');
    Route::get('/ListOrderAppManager/RedisplayNoOrder', 'App\Http\Controllers\Beli\TransaksiBeli\ListOrderAppManagerController@redisplayNoOrder')->name('listordersudahappmanager.redisplayNoOrder');
    Route::get('/ListOrderAppManager/Divisi', 'App\Http\Controllers\Beli\TransaksiBeli\ListOrderAppManagerController@divisi')->name('listordersudahappmanager.divisi');
    Route::get('/ListOrder/{id}/show', 'App\Http\Controllers\Beli\Transaksi\ListOrderController@show')->name('listorder.show');
    Route::get('/ListOrder/{divisi}/{tglAwal}/{tglAkhir}/{Me}/Filter', 'App\Http\Controllers\Beli\Transaksi\ListOrderController@Filter')->name('listorder.filter');
    Route::get('/Approve/{id}/show', 'App\Http\Controllers\Beli\Transaksi\ApproveController@show')->name('approve.show');
    Route::post('/Approve/{id}/up', 'App\Http\Controllers\Beli\Transaksi\ApproveController@update')->name('approve.update');
    Route::get('/FinalApprove/getDokumentasi/{noTrans}', [FinalApproveController::class, 'getDokumentasi']);
    Route::get('/FinalApprove/foto-barang/{kdBarang}', [App\Http\Controllers\Beli\Transaksi\FinalApproveController::class, 'getFotoBarang'])->name('FinalApprove.fotoBarang');
    Route::get('/FinalApprove/downloadDokumentasi/{noTrans}', [FinalApproveController::class, 'downloadDokumentasi']);
    Route::get('/FinalApprove/{id}/show', 'App\Http\Controllers\Beli\Transaksi\FinalApproveController@show')->name('finalapprove.show');
    Route::post('/FinalApprove/{id}/up', 'App\Http\Controllers\Beli\Transaksi\FinalApproveController@update')->name('finalapprove.update');
    Route::get('/FinalApprove/downloadDokumentasi/{noTrans}', [FinalApproveController::class, 'downloadDokumentasi']);
    Route::get('/MaintenanceOrderPembeliann/CekNoTrans', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@cekNoTrans')->name('maintenanceorderpembelian.ceknotrans');
    Route::get('/MaintenanceOrderPembeliann/CekDivisiPembelian', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@cekDivisiPembelian')->name('maintenanceorderpembelian.cekdivisipembelian');

    Route::get('/MaintenanceOrderPembeliann/KodeBarang', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@kodeBarang')->name('maintenanceorderpembelian.kodebarang');
    Route::get('/MaintenanceOrderPembeliann/Data', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@data')->name('maintenanceorderpembelian.data');
    Route::get('/MaintenanceOrderPembeliann/Kategori', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@kategori')->name('maintenanceorderpembelian.kategori');
    Route::get('/MaintenanceOrderPembeliann/SubKategori', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@subKategori')->name('maintenanceorderpembelian.subkategori');
    Route::get('/MaintenanceOrderPembeliann/KodeBarang', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@kodeBarang')->name('maintenanceorderpembelian.kodebarang');
    Route::get('/MaintenanceOrderPembeliann/Kategori', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@kategori')->name('maintenanceorderpembelian.kategori');
    Route::get('/MaintenanceOrderPembeliann/SubKategori', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@subKategori')->name('maintenanceorderpembelian.subkategori');
    Route::get('/MaintenanceOrderPembeliann/NamaBarang', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@namaBarang')->name('maintenanceorderpembelian.namabarang');
    Route::get('/MaintenanceOrderPembeliann/Golongan', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@golongan')->name('maintenanceorderpembelian.golongan');
    Route::get('/MaintenanceOrderPembeliann/MesinGolongan', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@mesinGolongan')->name('maintenanceorderpembelian.mesingolongan');
    Route::get('/MaintenanceOrderPembeliann/Saldo', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@saldo')->name('maintenanceorderpembelian.saldo');
    Route::get('/MaintenanceOrderPembeliann/CekNoTrans', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@cekNotrans')->name('maintenanceorderpembelian.ceknotrans');
    Route::post('/MaintenanceOrderPembeliann/Save', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@save')->name('maintenanceorderpembelian.save');
    Route::put('/MaintenanceOrderPembeliann/Submit', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@submit')->name('maintenanceorderpembelian.submit');
    Route::delete('/MaintenanceOrderPembeliann/Delete', 'App\Http\Controllers\Beli\Transaksi\MaintenanceOrderPembelianController@delete')->name('maintenanceorderpembelian.delete');
    Route::post('/MaintenanceOrderPembeliann/uploadDokumentasi', [MaintenanceOrderPembelianController::class, 'uploadDokumentasi'])->name('maintenanceorderpembelian.upload');
    Route::delete('/MaintenanceOrderPembeliann/deleteDokumentasi', [MaintenanceOrderPembelianController::class, 'deleteDokumentasi']);
    Route::get('/FinalApprove/printDokumentasi/{noTrans}', [FinalApproveController::class, 'printDokumentasi']);


    Route::get('/CariTypeSearch', 'App\Http\Controllers\Beli\Informasi\CariTypeController@searchData')->name('caritype.search');
    #endregion

    #region Sales
    Route::get('Sales', 'App\Http\Controllers\HomeController@Sales');

    Route::resource('DeliveryOrder', App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController::class);
    Route::resource('DeliveryOrderManager', App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderManagerController::class);
    Route::resource('InputPEB', App\Http\Controllers\Sales\Transaksi\DeliveryOrder\InputPEBController::class);
    Route::resource('SuratJalan', App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanController::class);
    Route::resource('KirimSJ', App\Http\Controllers\Sales\Transaksi\SuratJalan\KirimSJController::class);
    Route::resource('KirimSJACCCustomer', App\Http\Controllers\Sales\Transaksi\SuratJalan\KirimSJACCCustomerController::class);
    Route::resource('BatalSJ', App\Http\Controllers\Sales\Transaksi\SuratJalan\BatalSuratJalanController::class);
    Route::resource('SuratJalanManager', App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanManagerController::class);
    Route::resource('PascaKirim', App\Http\Controllers\Sales\Transaksi\SuratJalan\PascaKirimController::class);
    Route::resource('CetakSP', App\Http\Controllers\Sales\Cetak\CetakSPController::class);
    Route::resource('CetakDO', App\Http\Controllers\Sales\Cetak\CetakDOController::class);
    Route::resource('CetakSJ', App\Http\Controllers\Sales\Cetak\CetakSJController::class);
    Route::resource('CetakSPEkspor', App\Http\Controllers\Sales\Cetak\CetakSPEksportController::class);
    Route::resource('CetakPI', App\Http\Controllers\Sales\Cetak\CetakPIController::class);
    Route::resource('CetakBonKas', App\Http\Controllers\Sales\Cetak\CetakBonKasController::class);
    Route::resource('Customer', App\Http\Controllers\Sales\Master\CustomerController::class);
    Route::resource('VerifyUserCustomer', App\Http\Controllers\Sales\Master\VerifyUserCustomerController::class);
    Route::resource('Billing', App\Http\Controllers\Sales\Master\BillingController::class);
    Route::resource('Expeditor', App\Http\Controllers\Sales\Master\ExpeditorController::class);
    Route::resource('CariBarcode', App\Http\Controllers\Sales\ToolPenjualan\CariBarcodeController::class);
    Route::resource('SuratPesananEkspor', App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController::class);
    Route::post('SuratPesanan/prosesLunasSP', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController::class, 'show'])->defaults('id', 'prosesLunasSP')->name('SuratPesanan.prosesLunasSP');
    Route::get('/SuratPesanan/preview-info', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController::class, 'previewInfo'])->name('SuratPesanan.previewInfo');
    Route::resource('SuratPesanan', App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController::class);
    Route::get('/SuratPesananManager/PrintSP', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController::class,'printSP'])->name('SuratPesananManager.PrintSP');
    Route::get('/SuratPesananManager/PrintSPEkspor', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@printSPEkspor')->name('SuratPesananManager.PrintSPEkspor');
    Route::delete('/SuratPesananManager', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController::class, 'destroy'])->name('SuratPesananManager.destroy');
    Route::get('/SuratPesananManager/viewDokumentasi', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController::class, 'viewDokumentasi'])->name('surat-pesanan-manager.dokumentasi');
    Route::get('/SuratPesananManager/dokumentasi-pdf', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController::class, 'dokumentasiPdf'])->name('surat-pesanan-manager.dokumentasi-pdf');
    Route::post('/SuratPesananManager/downloadGabungan', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController::class, 'downloadGabungan'])->name('surat-pesanan-manager.download-gabungan');
    Route::resource('SuratPesananManager', App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController::class);
    Route::get('/SuratPesananDirektur/PrintSP', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananDirekturController::class,'printSP'])->name('SuratPesananDirektur.printSP');
    Route::get('/SuratPesananDirektur/viewDokumentasi/{id}', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananDirekturController::class, 'viewDokumentasi'])->where('id', '.*')->name('SuratPesananDirektur.viewDokumentasi');
    Route::get('SuratPesananDirektur/dokumentasi/{id}', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananDirekturController::class,'downloadDokumentasi'])->where('id', '.*')->name('SuratPesananDirektur.dokumentasi');
    Route::get('/SuratPesananDirektur/PrintSPEkspor', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananDirekturController::class, 'printSPEkspor'])->name('SuratPesananDirektur.PrintSPEkspor');
    Route::post('/SuratPesananDirektur/download-gabungan', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananDirekturController::class, 'downloadGabungan'])->name('SuratPesananDirektur.download-gabungan');
    Route::resource('SuratPesananDirektur', App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananDirekturController::class);
    Route::get('/ListSPSudahAcc/PrintSP', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\ListSPSudahAccController::class,'printSP'])->name('ListSpSudahAcc.printSP');
    Route::post('ListSPSudahAcc/email-eml/{id}', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\ListSPSudahAccController::class, 'downloadEmailEml'])->where('id', '.*')->name('ListSPSudahAcc.emailEml');
    Route::resource('ListSPSudahAcc', App\Http\Controllers\Sales\Transaksi\SuratPesanan\ListSPSudahAccController::class);
    Route::post('/SuratPesananDraft/submit', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController::class, 'submitDraft'])->name('SuratPesananDraft.submit');
    Route::post('/submitDraftEkspor', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController::class, 'submitDraft'])->name('submitDraftEkspor');
    Route::resource('PenyesuaianSuratPesanan', App\Http\Controllers\Sales\Transaksi\SuratPesanan\PenyesuaianSuratPesananController::class);
    Route::resource('BarcodeKerta2', App\Http\Controllers\Sales\ToolPenjualan\BarcodeKerta2Controller::class);
    Route::resource('BatalJual', App\Http\Controllers\Sales\ToolPenjualan\BatalJualController::class);
    Route::resource('GantiRPM', App\Http\Controllers\Sales\ToolPenjualan\GantiRPMController::class);
    Route::resource('HapusCIR', App\Http\Controllers\Sales\ToolPenjualan\HapusCIRController::class);
    Route::resource('PenjualanBarcode', App\Http\Controllers\Sales\ToolPenjualan\PenjualanBarcodeController::class);
    Route::resource('PenjualanNyangkut', App\Http\Controllers\Sales\ToolPenjualan\PenjualanNyangkutController::class);
    Route::resource('SetengahJadiNyangkut', App\Http\Controllers\Sales\ToolPenjualan\SetengahJadiNyangkutController::class);
    Route::resource('ScanBarcode', App\Http\Controllers\Sales\Penjualan\ScanBarcodeController::class);
    Route::resource('ScanBarcodeKencana', App\Http\Controllers\Sales\Penjualan\ScanBarcodeKencanaController::class);
    Route::resource('BarcodeJual', App\Http\Controllers\Sales\Penjualan\BarcodeJualController::class);
    Route::resource('AccPenjualan', App\Http\Controllers\Sales\Penjualan\AccPenjualanController::class);
    Route::get('/accPenjualanKencanaTampilData/{idtransaksi}', [AccPenjualanKencanaController::class, 'accPenjualanTampilData'])->name('accPenjualanKencanaTampilData');
    Route::get('/accPenjualanKencanaTampilBarcode/{idtype}/{kodebarang}', [AccPenjualanKencanaController::class, 'accPenjualanTampilBarcode'])->name('accPenjualanKencanaTampilBarcode');
    Route::resource('AccPenjualanKencana', App\Http\Controllers\Sales\Penjualan\AccPenjualanKencanaController::class);
    Route::get('/Customer/{id}/show', 'App\Http\Controllers\Sales\Master\CustomerController@show')->name('customer.show');
    Route::post('/Customer/{id}/up', 'App\Http\Controllers\Sales\Master\CustomerController@update')->name('customer.update');
    Route::get('KirimSJACCCustomer/downloadAttachment/{idPengiriman}', [App\Http\Controllers\Sales\Transaksi\SuratJalan\KirimSJACCCustomerController::class, 'downloadAttachment']);
    // Route::get('Sales/Master/Customer/getDetail/{idcust}', 'ControllerCustomer@getDetail');
    // Route::get('Customer/{IDCust}', 'CustomerController@show');
    Route::post('/Customer/{id}', 'App\Http\Controllers\Sales\Master\CustomerController@destroy')->name('customer.destroy');
    Route::get('/Billing/{id}/show', 'App\Http\Controllers\Sales\Master\BillingController@show')->name('billing.show');
    Route::post('/Billing/{id}/up', 'App\Http\Controllers\Sales\Master\BillingController@update')->name('billing.update');
    // Route::get('Billing/{IDCust}', 'BillingController@show');
    Route::post('/Billing/{id}', 'App\Http\Controllers\Sales\Master\BillingController@destroy')->name('billing.destroy');
    Route::get('/Expeditor/{id}/show', 'App\Http\Controllers\Sales\Master\ExpeditorController@show')->name('expeditor.show');
    Route::post('/Expeditor/{id}/up', 'App\Http\Controllers\Sales\Master\ExpeditorController@update')->name('expeditor.update');
    // Route::get('Expeditor/{IDCust}', 'ExpeditorController@show');
    Route::post('/Expeditor/{id}', 'App\Http\Controllers\Sales\Master\ExpeditorController@destroy')->name('expeditor.destroy');
    // Route::resource('SuratPesananDirektur', SuratPesananDirekturController::class);
    //Route::get('SuratPesanan', [SuratPesananController::class, 'index'])->name('suratpesanan.index');
    Route::get('/SuratPesanan/{id}/show', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@show')->name('suratpesanan.show');
    Route::post('/SuratPesanan/{id}/up', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@update')->name('suratpesanan.update');
    Route::get('/editSP/{id}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@edit')->name('suratpesanan.edit');
    Route::get('/SuratPesanan/createRobby', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@createRobby');
    // Route::get('SuratPesanan/{IDCust}', 'SuratPesananController@show');
    Route::post('/SuratPesanan/{id}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@destroy')->name('suratpesanan.destroy');
    Route::post('/SuratPesananManager/{id}/up', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@update')->name('suratpesananmanager.update');
    Route::post('/SuratPesananManager/{id}/del', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@destroy')->name('suratpesananmanager.destroy');
    Route::post('/SuratPesananManager/upall', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@updateAll');
    Route::get('/SuratPesananManager/penyesuaian/suratpesanan', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@penyesuaian');
    Route::get('/penyesuaian/{suratPesanan}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@getPenyesuaianSP');
    Route::post('/penyesuaiansp/koreksi', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@koreksiPenyesuaianSP');
    Route::post('/penyesuaiansp/batalsp', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@batalspPenyesuaianSP');
    Route::post('/batalsplokal/{nosp}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@batalspPenyesuaianSP');
    Route::post('/SuratPesananManager/upPenyesuaian', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController@updatePenyesuaian');
    Route::get('/SuratPesananManager/dokumentasi/{id}', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController::class, 'downloadDokumentasi'])->where('id', '.*')->name('SuratPesananManager.dokumentasi');
    Route::post('SuratPesananDirektur/upall', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananDirekturController::class, 'updateAll'])->name('SuratPesananDirektur.updateAll');
    Route::post('SuratPesananDirektur/batal', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananDirekturController::class, 'batal'])->name('SuratPesananDirektur.batal');
    Route::get('ListSPSudahAcc/dokumentasi/{id}', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\ListSPSudahAccController::class, 'downloadDokumentasi'])->where('id', '.*')->name('ListSPSudahAcc.dokumentasi');
    Route::post('ListSPSudahAcc/dokumentasi/{id}/zip', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\ListSPSudahAccController::class,'downloadDokumentasiDenganSP'])->where('id', '.*')->name('ListSPSudahAcc.dokumentasi.zip');
    Route::post('ListSPSudahAcc/exportExcel', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\ListSPSudahAccController::class, 'exportExcel'])->name('ListSPSudahAcc.exportExcel');
    Route::post('/ListSPSudahAcc/BatalSP', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\ListSPSudahAccController::class, 'batalSP'])->name('ListSPSudahAcc.batalSP');
    Route::get('/options/kategori/{kategoriUtama}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@getKategori');
    Route::get('/options/subKategori/{kategori}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@getSubKategori');
    Route::get('/options/namaBarang/{subKategori}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@getNamaBarang');
    Route::get('/options/namaBarangExport/{subKategori}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@getNamaBarangExport');
    Route::get('/satuan/{kode_barang}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@getSatuanBarang');
    Route::get('/satuan1/{kode_barang}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@getSatuanBarang1');
    Route::get('/displaybarang/{kode_barang}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@getDisplayBarang');
    Route::get('/saldoinventory/{kode_barang}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@getSaldoInventory');
    Route::get('/beratstandard/{kode_barang}', 'App\http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@getBeratStandard');
    Route::get('/deletedetail/{id_pesanan}', 'App\http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@deleteDetailPesanan');
    // Route::post('/tambahmantap', 'App\http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@store');
    // Route::post('/submit-form', [SuratPesananController::class, 'submitForm']);
    Route::post('splokal', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@splokal')->name('splokal');
    Route::get('SuratPesanan/{id}/download-dokumentasi', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController::class, 'downloadDokumentasi'])->name('suratpesanan.downloadDokumentasi');
    // Route::any('splokal', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananController@splokal')->name('splokal');
    Route::get('/options/spekspor/kelompok/{kelompokUtama}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@getKelompok');
    Route::get('/options/spekspor/subKelompok/{kelompok}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@getSubKelompok');
    Route::get('/options/spekspor/namaBarang/{subKelompok}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@getNamaBarang');
    Route::get('/options/spekspor/kodeBarang/{kodeBarang}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@getKodeBarang');
    Route::get('/options/spekspor/isiSatuan/{idtype}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@isiSatuanInv');
    Route::get('/cekNoSPEkspor/{noSp}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@cekNoSP');
    Route::get('/displaybarangekspor/{idtype}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@getDisplayBarangEkspor');
    Route::get('/deleteDetailBarangEksport/{idpesanan}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@deleteDetailBarangEksport');
   // GET - Membuka halaman penyesuaian SP Ekspor
    Route::get('penyesuaianEkspor/{suratPesanan}', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController::class, 'getPenyesuaianSP'])->name('getPenyesuaianEkspor');
    Route::post('spekspor', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@spekspor')->name('spekspor');
    Route::post('penyesuaianEkspor/{noSp}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@penyesuaian')->name('penyesuaianEkspor');
    Route::post('batalSPEkspor/{noSp}', 'App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananEksportController@batalSP')->name('batalSPEkspor');
    Route::post('/koreksi-penyesuaian-sp-ekspor', [App\Http\Controllers\Sales\Transaksi\SuratPesanan\SuratPesananManagerController::class, 'koreksiPenyesuaianSP'])->name('SuratPesananEkspor.koreksiPenyesuaianSP');
    Route::post('/DeliveryOrder/{id}', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@destroy')->name('deliveryorder.destroy');
    Route::post('/DeliveryOrder/{id}/up', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@update')->name('deliveryorder.update');
    Route::post('/DeliveryOrderManager/up', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderManagerController@update')->name('deliveryordermanager.update');
    Route::get('/DeliveryOrderManager/BatalDo/index', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderManagerController@indexDestroy')->name('deliveryordermanager.destroy');
    Route::post('/DeliveryOrderManager/destroy', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderManagerController@destroy');
    Route::get('/options/nomorsp/{customer}', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@getSuratPesanan');
    Route::get('/options/id_pesanan/{nomor_sp}', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@getIdPesanan');
    Route::get('/options/barang/{id_pesanan}', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@getBarang');
    Route::get('/options/kelompokutama/{kodeBarang}', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@getKelompokUtama');
    Route::get('/options/kelompok/{kelompokUtama}/{kodeBarang}', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@getKelompok');
    Route::get('/options/subkelompok/{kelompokUtama}/{kodeBarang}', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@getSubKelompok');
    Route::get('/options/saldo/{subKelompok}/{kodeBarang}', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@getSaldo');
    Route::get('/options/nomorDO', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\DeliveryOrderController@getNomorDeliveryOrder');
    Route::post('dopeb', 'App\Http\Controllers\Sales\Transaksi\DeliveryOrder\InputPEBController@dopeb')->name('dopeb');
    Route::post('/SuratJalan/{id}', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanController@destroy')->name('suratjalan.destroy');
    Route::post('/SuratJalan/{id}/up', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanController@update')->name('suratjalan.update');
    Route::post('/SuratJalanManager/up', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanManagerController@update')->name('suratjalanmanager.update');
    Route::get('/options/suratpesanan/{customer}', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanController@getSuratPesanan');
    Route::get('/options/deliveryorder/{suratpesanan}', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanController@getDeliveryOrder');
    Route::get('/options/customer/{id}', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanController@getCustomer');
    Route::get('/options/pascakirimsp/{customer}', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\PascaKirimController@getSuratPesanan');
    Route::get('/options/barangpesanan/{suratpesanan}/{suratjalan}', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\PascaKirimController@getBarangPesanan');
    Route::get('/options/returkirim/{kodebarang}', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\PascaKirimController@getReturKirim');
    Route::get('/options/nomorSJ', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanController@getNomorSuratJalan');
    Route::get('/options/editSJ/{id}', 'App\Http\Controllers\Sales\Transaksi\SuratJalan\SuratJalanController@getDetailSuratJalan');
    Route::get('/nosp/{tanggal}', 'App\Http\Controllers\Sales\Cetak\CetakSPController@getSuratPesananSelect');
    Route::get('/nospeksport/{tanggal}', 'App\Http\Controllers\Sales\Cetak\CetakSPEksportController@getSuratPesananSelect');
    Route::get('/nopieksport/{tanggal}', 'App\Http\Controllers\Sales\Cetak\CetakPIController@getSuratPesananSelect');
    Route::get('/jenisspekspor/{no_spValue}', 'App\Http\Controllers\Sales\Cetak\CetakSPEksportController@getSuratPesananText');
    Route::get('/jenispiekspor/{no_spValue}', 'App\Http\Controllers\Sales\Cetak\CetakPIController@getSuratPesananText');
    Route::get('/text/suratpesanan/{nosp}', 'App\Http\Controllers\Sales\Cetak\CetakSPController@getSuratPesananText');
    Route::get('/options/jenissp/{nosp}', 'App\Http\Controllers\Sales\Cetak\CetakSPController@getJenisSp');
    Route::get('/viewprint/{nosp}', 'App\Http\Controllers\Sales\Cetak\CetakSPController@getViewPrint');
    Route::get('/viewprinteksport/{no_spValue}', 'App\Http\Controllers\Sales\Cetak\CetakSPEksportController@getViewPrint');
    Route::get('/viewprintpi/{no_spValue}', 'App\Http\Controllers\Sales\Cetak\CetakPIController@getViewPrint');
    // Route::get('/print/suratpesanan/{nosp}', 'App\Http\Controllers\Sales\Cetak\CetakSPController@printSuratPesanan');
    Route::get('/dosudahacc/{tanggal}', 'App\Http\Controllers\Sales\Cetak\CetakDOController@getDeliveryOrderSudahACC');
    Route::get('/dobelumacc/{tanggal}', 'App\Http\Controllers\Sales\Cetak\CetakDOController@getDeliveryOrderBelumACC');
    // Route::get('/print/deliveryorder/{nodo}', 'App\Http\Controllers\Sales\Cetak\CetakDOController@printDeliveryOrder');
    Route::get('/optionsCetakSuratJalan/{tanggal}', 'App\Http\Controllers\Sales\Cetak\CetakSJController@getSuratJalan');
    // Route::get('/print/suratjalan/{nosj}', 'App\Http\Controllers\Sales\Cetak\CetakSJController@printSuratJalan');
    Route::get('/cetakSuratJalanPPN/{tanggal}/{nosj}/{jenissj}', 'App\Http\Controllers\Sales\Cetak\CetakSJController@getDataCetakSuratJalan');
    Route::get('/cariBarcodeIdTypeDispresiasi/{kodeBarang}', 'App\Http\Controllers\Sales\ToolPenjualan\CariBarcodeController@getIdTypeDispresiasi');
    Route::get('/cariBarcodeIdTypeTmpGudang/{kodeBarang}', 'App\Http\Controllers\Sales\ToolPenjualan\CariBarcodeController@getIdTypeTmpGudang');
    Route::POST('/cariBarcodeFilter/action', 'App\Http\Controllers\Sales\ToolPenjualan\CariBarcodeController@cariBarcodeFilter');
    Route::get('/batalJualInputBarcode/{kodeBarang}', 'App\Http\Controllers\Sales\ToolPenjualan\BatalJualController@getInputBarcode');
    Route::post('/BatalJual/up', 'App\Http\Controllers\Sales\ToolPenjualan\BatalJualController@update')->name('bataljual.update');
    Route::get('/scanBarcodeLihatData/{date}', 'App\Http\Controllers\Sales\Penjualan\ScanBarcodeController@scanBarcodeLihatData');
    Route::get('/scanBarcodeDetailData/{idType}/{kodeBarang}/{tglMutasi}', 'App\Http\Controllers\Sales\Penjualan\ScanBarcodeController@scanBarcodeDetailData');
    Route::delete('AccPenjualan/{kodebarang}/{noindeks}', 'App\Http\Controllers\Sales\Penjualan\AccPenjualanController@destroy');
    Route::get('/accPenjualanTampilData/{idtransaksi}', 'App\Http\Controllers\Sales\Penjualan\AccPenjualanController@accPenjualanTampilData');
    Route::get('/accPenjualanTampilBarcode/{IdType}/{KodeBarang}', 'App\Http\Controllers\Sales\Penjualan\AccPenjualanController@accPenjualanTampilBarcode');
    Route::get('/scanBarcodeKencanaLihatData/{date}', [ScanBarcodeKencanaController::class, 'scanBarcodeLihatData']);
    Route::get('/scanBarcodeKencanaDetailData/{idType}/{kodeBarang}/{tglMutasi}',[ScanBarcodeKencanaController::class, 'scanBarcodeDetailData']);
    Route::post('/ScanBarcodeKencana',[ScanBarcodeKencanaController::class, 'store']);
    Route::resource('AccPenjualanCloth', App\Http\Controllers\Sales\Penjualan\AccPenjualanClothController::class);
    #endregion

    #region EDP
    Route::get('/EDP', 'App\Http\Controllers\HomeController@EDP');
    Route::resource('User', App\Http\Controllers\UserController::class);
    Route::resource('MaintenanceTTDUser', App\Http\Controllers\EDP\MaintenanceTTDUserController::class);
    Route::resource('MaintenanceUserMaster', App\Http\Controllers\EDP\MaintenanceLokasiController::class);
    Route::post('/User/{id}/up', 'App\Http\Controllers\UserController@update')->name('user.update');
    Route::get('/User/{id}/EditAdmin', 'App\Http\Controllers\UserController@EditAdmin')->name('user.EditAdmin');
    Route::get('/User/{id}/EditActive', 'App\Http\Controllers\UserController@EditActive')->name('user.EditActive');
    Route::resource('Cartridge', App\Http\Controllers\EDP\CartridgeController::class);
    Route::post('/Cartridge/{id}/up', 'App\Http\Controllers\EDP\CartridgeController@update')->name('cartridge.update');
    Route::resource('PerbaikanCartridge', App\Http\Controllers\EDP\PerbaikanCartridgeController::class);
    Route::get('/PerbaikanCartridge/{id}/show', 'App\Http\Controllers\EDP\PerbaikanCartridgeController@show')->name('perbaikancartridge.show');
    Route::post('/PerbaikanCartridge/{id}/AddCartridgeRefill', 'App\Http\Controllers\EDP\PerbaikanCartridgeController@AddRefill')->name('perbaikancartridge.addrefill');
    Route::get('/PerbaikanCartridge/{id}/{IdCartridge}/{IdPerbaikan}/DelRefill', 'App\Http\Controllers\EDP\PerbaikanCartridgeController@DelCartridgeRefill')->name('perbaikancartridge.DelCartridgeRefill');
    Route::post('/PerbaikanCartridge/{id}/up', 'App\Http\Controllers\EDP\PerbaikanCartridgeController@update')->name('perbaikancartridge.update');
    Route::post('/PerbaikanCartridge/AddService', 'App\Http\Controllers\EDP\PerbaikanCartridgeController@AddService')->name('perbaikancartridge.addservice');
    Route::get('/PerbaikanCartridge/{id}/DetailRefill', 'App\Http\Controllers\EDP\PerbaikanCartridgeController@DetailRefill')->name('perbaikancartridge.DetailRefill');
    Route::resource('Jurnal', App\Http\Controllers\EDP\JurnalController::class);
    Route::get('/Jurnal/{id}/show', 'App\Http\Controllers\EDP\JurnalController@show')->name('jurnal.show');
    Route::post('/Jurnal/{id}/up', 'App\Http\Controllers\EDP\JurnalController@update')->name('jurnal.update');
    Route::get('/Jurnal/{id}/del', 'App\Http\Controllers\EDP\JurnalController@destroy')->name('jurnal.destroy');
    Route::post('/Jurnal/{id}/InputKelompok', 'App\Http\Controllers\EDP\JurnalController@InputKelompok');
    Route::post('/Jurnal/AddKelompok', 'App\Http\Controllers\EDP\JurnalController@storeKelompok');
    Route::post('/Jurnal/Kelompok/{id}/up', 'App\Http\Controllers\EDP\JurnalController@updateKelompok')->name('kelompok.update');
    Route::post('/Jurnal/AddKategori', 'App\Http\Controllers\EDP\JurnalController@storeKategori');
    Route::post('/Jurnal/Kategori/{id}/up', 'App\Http\Controllers\EDP\JurnalController@updateKategori')->name('kategori.update');
    Route::get('/Jurnal/{tglAwal}/{tglAkhir}/Filter', 'App\Http\Controllers\EDP\JurnalController@Filter')->name('jurnal.filter');
    Route::resource('MaintenanceHakAkses', App\Http\Controllers\EDP\MaintenanceHakAksesController::class);
    Route::get('/AllFitur/{IdProgram}/{NomorPegawai}', 'App\Http\Controllers\EDP\MaintenanceHakAksesController@getAllFitur');
    Route::post('/AllFitur/edit', 'App\Http\Controllers\EDP\MaintenanceHakAksesController@EditUserFitur');
    Route::resource('PerbaikanUjiCobaFitur', App\Http\Controllers\EDP\PerbaikanUjiCobaFiturController::class);
    Route::resource('Computer', App\Http\Controllers\EDP\ComputerController::class);
    Route::post('/Computer/TambahSWAL', 'App\Http\Controllers\EDP\ComputerController@TambahSWAL')->name('computer.TambahSWAL');
    Route::post('/Computer/{id}', 'App\Http\Controllers\EDP\ComputerController@destroy')->name('computer.destroy');
    Route::resource('IsOnline', App\Http\Controllers\EDP\IsOnlineController::class);
    Route::post('/MaintenanceIsOnline/update', [App\Http\Controllers\EDP\IsOnlineController::class, 'updateIsOnline'])->name('maintenance.isonline.update');

    // Route::get('/Computer/FetchOperatingSystems', 'App\Http\Controllers\EDP\ComputerController@FetchOperatingSystems')->name('computer.FetchOperatingSystems');
    #endregion

    /* EXTRUDER */
    #region ExtruderNet
    Route::get('/Extruder/{pageName?}', [ExtruderController::class, 'index']);
    Route::get('/BeratStandarKomposisi/{formName?}', [BeratController::class, 'index']);
    Route::get('/Extruder/WarehouseTerima/{formName?}', [WarehouseController::class, 'index']);
    Route::get('/Extruder/{pageName?}/{formName?}', [ExtruderController::class, 'index']);
    Route::get('/Extruder/Extruder/Master/{formName?}/{namaGedung?}', [MasterController::class, 'index']);
    Route::get('/Extruder/Extruder/Order/{formName?}/{namaGedung?}', [OrderController::class, 'index']);
    Route::get('/Extruder/Extruder/Konversi/{formName?}/{namaGedung?}', [KonversiController::class, 'index']);
    Route::get('/Extruder/Extruder/Benang/{formName?}/{namaGedung?}', [BenangController::class, 'index']);
    Route::get('/Extruder/Extruder/Catat/{formName?}/{namaGedung?}', [PencatatanController::class, 'index']);
    Route::resource('LaporanProduksiExtruder', App\Http\Controllers\Extruder\ExtruderNet\LaporanProduksiExtruderController::class);
    Route::resource('ACCPengecekanMB', App\Http\Controllers\Extruder\ExtruderNet\ACCPengecekanMBController::class);
    Route::resource('ACCBenangNG', App\Http\Controllers\Extruder\ExtruderNet\ACCBenangNGController::class);
    // Route::resource('MaintenanceSM', App\Http\Controllers\Extruder\ExtruderNet\MaintenanceSMController::class);
    Route::get('/print-laporan-produksi-extruder', [App\Http\Controllers\Extruder\ExtruderNet\LaporanProduksiExtruderController::class, 'print'])
        ->name('print.laporan.produksi.extruder');
    #endregion

    Route::get('/beratStandar/{fun_str}/{fun_data}', [BeratController::class, 'beratStandar']);
    Route::get('/komposisiKonversi/{fun_str}/{fun_data}', [KomposisiController::class, 'komposisiKonversi']);
    Route::get('/warehouseTerima/{fun_str}/{fun_data}', [WarehouseController::class, 'warehouseTerima']);

    #region ExtruderNet - Master (KITE)
    Route::get('/Master/getCekBahanKite/{kode}', [MasterController::class, 'getCekBahanKite']);
    Route::get('/Master/getKiteExtruder/{kode}/{tgl_start?}/{kode_barang?}/{jenis_fas?}/{bahan_pp?}/{benang?}/{meter?}/{roll?}/{meter_awal?}/{hasil?}/{id_order?}/{caco3?}', [MasterController::class, 'getKiteExtruder']);
    Route::get('/Master/getKiteExtOrder/{kode}/{id_order}', [MasterController::class, 'getKiteExtOrder']);

    Route::post('/Master/insKiteExtruder', [MasterController::class, 'insKiteExtruder']);
    Route::post('/Master/insKiteExtruder7', [MasterController::class, 'insKiteExtruder7']);
    #endregion

    #region ExtruderNet - Master (Tropodo)
    Route::get('/Master/getListKomposisiBahan/{id_komposisi}', [MasterController::class, 'getListKomposisiBahan']);
    Route::get('/Master/getDetailBahan/{id_type}', [MasterController::class, 'getDetailBahan']);
    Route::get('/Master/getListKomposisi/{id_divisi}/{id_komposisi?}', [MasterController::class, 'getListKomposisi']);
    Route::get('/Master/getListMesin/{kode}', [MasterController::class, 'getListMesin']);
    Route::get('/Master/getIdDivisiObjek/{id_divisi}', [MasterController::class, 'getIdDivisiObjek']);
    Route::get('/Master/getIdObjekKelompokUtama/{id_objek}/{type?}', [MasterController::class, 'getIdObjekKelompokUtama']);
    Route::get('/Master/getIdKelompokUtamaKelompok/{id_kelompok_utama}/{type?}', [MasterController::class, 'getIdKelompokUtamaKelompok']);
    Route::get('/Master/getCekKelompokMesin/{id_kel}', [MasterController::class, 'getCekKelompokMesin']);
    Route::get('/Master/getIdKelompokSubKelompok/{id_kelompok}', [MasterController::class, 'getIdKelompokSubKelompok']);
    Route::get('/Master/getIdSubKelompokType/{id_sub_kelompok}', [MasterController::class, 'getIdSubKelompokType']);
    Route::get('/Master/getCekKonversi/{id_komposisi}/{id_type}', [MasterController::class, 'getCekKonversi']);
    Route::get('/Master/getCekKomposisi/{id}', [MasterController::class, 'getCekKomposisi']);
    Route::get('/Master/getIdMesin/{id_kel}', [MasterController::class, 'getIdMesin']);

    Route::post('/Master/insKomposisiBahan', [MasterController::class, 'insKomposisiBahan']);
    Route::post('/Master/insMasterKomposisi', [MasterController::class, 'insMasterKomposisi']);
    Route::get('/Master/getMasterKomposisi/{id_divisi}', [MasterController::class, 'getMasterKomposisi']);

    Route::post('/Master/updIdKomposisiCounter', [MasterController::class, 'updIdKomposisiCounter']);

    Route::delete('/Master/delMasterKomposisi/{id_komposisi}', [MasterController::class, 'delMasterKomposisi']);
    Route::delete('/Master/delKomposisiBahan1/{id_komposisi}/{id_type}', [MasterController::class, 'delKomposisiBahan1']);
    Route::delete('/Master/delKomposisiBahan/{id_komposisi}', [MasterController::class, 'delKomposisiBahan']);
    #endregion

    #region ExtruderNet - Master (Mojosari)
    Route::get('/Master/getListKomposisiBahanMjs/{id_komposisi}', [MasterController::class, 'getListKomposisiBahanMjs']);
    Route::get('/Master/getCekJumlahKomposisi/{kode}/{id_komposisi}/{id_kelompok?}/{jns?}/{persentase?}', [MasterController::class, 'getCekJumlahKomposisi']);
    Route::get('/Master/getPrgBomBarang/{kode}/{kode_barang?}/{id_komposisi?}/{id_kelompok?}/{id_divisi?}/{mesin?}', [MasterController::class, 'getPrgBomBarang']);
    Route::get('/Master/getPrgTypeProduksi/{kode}/{id_kelut}', [MasterController::class, 'getPrgTypeProduksi']);

    Route::post('/Master/insKomposisiBahanMjs', [MasterController::class, 'insKomposisiBahanMjs']);

    Route::delete('/Master/delKomposisiBahanMjs/{id_komposisi}', [MasterController::class, 'delKomposisiBahanMjs']);
    #endregion

    #region ExtruderNet - Form Bagian Order
    Route::get('/Order/getListBenang/{kode}', [OrderController::class, 'getListBenang']);
    Route::post('/Order/insOrderBenang', [OrderController::class, 'insOrderBenang']);
    Route::get('/Order/getNoOrder/{kode?}', [OrderController::class, 'getNoOrder']);
    Route::get('/Order/getNoOrderMjs/', [OrderController::class, 'getNoOrderMjs']);
    Route::post('/Order/insOrderDetail', [OrderController::class, 'insOrderDetail']);
    Route::put('/Order/updCounterOrder', [OrderController::class, 'updCounterOrder']);

    Route::get('/Order/getOrderBlmAcc/{divisi}', [OrderController::class, 'getOrderBlmAcc']);
    Route::get('/Order/getListSpek/{id_order}', [OrderController::class, 'getListSpek']);
    Route::put('/Order/updAccOrder', [OrderController::class, 'updAccOrder']);

    Route::get('/Order/getListBatalOrd/{id_divisi}', [OrderController::class, 'getListBatalOrd']);
    Route::get('/Order/getListOrderBtl/{id_order}', [OrderController::class, 'getListOrderBtl']);
    Route::put('/Order/updStatusOrder', [OrderController::class, 'updStatusOrder']);
    #endregion

    #region ExtruderNet - Form Form Konversi Mohon
    Route::get('/Konversi/getListKomposisiBahan/{id_komposisi}', [KonversiController::class, 'getListKomposisiBahan']);
    Route::get('/Konversi/getSatuan/{id_type}', [KonversiController::class, 'getSatuan']);
    Route::get('/Konversi/getSaldoBarang/{id_type}', [KonversiController::class, 'getSaldoBarang']);
    Route::get('/Konversi/getDataKonversi/{id_konversi}', [KonversiController::class, 'getDataKonversi']);
    Route::get('/Konversi/getListDetailKonversi/{id_konversi}', [KonversiController::class, 'getListDetailKonversi']);
    Route::get('/Konversi/getListKonversi/{id_divisi}/{kode?}/{datetime?}', [KonversiController::class, 'getListKonversi']);
    Route::get('/Konversi/getIdKonversiInv/{id_konversi}', [KonversiController::class, 'getIdKonversiInv']);
    Route::get('/Konversi/getListMesin/{kode}', [KonversiController::class, 'getListMesin']);
    Route::get('/Konversi/getOrdAccBlmSelesai/{divisi}', [KonversiController::class, 'getOrdAccBlmSelesai']);
    Route::get('/Konversi/getListKomposisi/{kode}/{id_mesin}', [KonversiController::class, 'getListKomposisi']);
    Route::get('/Konversi/getListSpek/{id_order}', [KonversiController::class, 'getListSpek']);
    Route::get('/Konversi/getSaldoInv/{id_type}', [KonversiController::class, 'getSaldoInv']);

    Route::post('/Konversi/insTmpTransaksi', [KonversiController::class, 'insTmpTransaksi']);
    Route::post('/Konversi/insDetailKonversi', [KonversiController::class, 'insDetailKonversi']);
    Route::post('/Konversi/insMasterKonversi', [KonversiController::class, 'insMasterKonversi']);
    Route::get('/Konversi/getMasterKonversi/{divisi?}', [KonversiController::class, 'getMasterKonversi']);
    Route::put('/Konversi/updListCounter', [KonversiController::class, 'updListCounter']);
    Route::get('/Konversi/getListCounter', [KonversiController::class, 'getListCounter']);
    Route::put('/Konversi/updMasterKonversi', [KonversiController::class, 'updMasterKonversi']);

    Route::delete('/Konversi/delDetailKonversi', [KonversiController::class, 'delDetailKonversi']);
    Route::delete('/Konversi/delKonversi/{id_konversi}', [KonversiController::class, 'delKonversi']);
    #endregion

    #region ExtruderNet - Form Konversi ACC
    Route::get('/Konversi/getListKonvBlmAcc/{id_divisi}', [KonversiController::class, 'getListKonvBlmAcc']);
    Route::get('/Konversi/getListKonvDetail/{id_konversi}', [KonversiController::class, 'getListKonvDetail']);
    Route::get('/Konversi/getPenyesuaianTransaksi/{id_type}/{id_type_transaksi}', [KonversiController::class, 'getPenyesuaianTransaksi']);
    Route::get('/Konversi/getTransaksiKonversi/{id_konv_ext}', [KonversiController::class, 'getTransaksiKonversi']);
    Route::get('/Konversi/getJumlahHutang/{id_type}/{subkel}/{shift}/{tgl}', [KonversiController::class, 'getJumlahHutang']);
    Route::get('/Konversi/getIdTransInv/{id_type}/{subkel}/{tgl}/{shift}', [KonversiController::class, 'getIdTransInv']);
    Route::get('/Konversi/getOrderStatus/{id_order}', [KonversiController::class, 'getOrderStatus']);

    Route::put('/Konversi/updProsesACCKonversi', [KonversiController::class, 'updProsesACCKonversi']);
    Route::put('/Konversi/updProsesHutang', [KonversiController::class, 'updProsesHutang']);
    Route::put('/Konversi/updACCMasterKonv', [KonversiController::class, 'updACCMasterKonv']);

    Route::put('/Konversi/updSaldoOrderDetail', [KonversiController::class, 'updSaldoOrderDetail']);
    Route::get('/Konversi/getSaldoOrderDetail/{id_order}/{no_urut_order}', [KonversiController::class, 'getSaldoOrderDetail']);
    #endregion

    #region ExtruderNet - Form Benang Mohon
    Route::get('/Benang/getListDataNG/{id_konversi}/{tanggal}', [BenangController::class, 'getListDataNG']);
    Route::get('/Benang/getDetailUraianKonvNG/{id_konversi}', [BenangController::class, 'getDetailUraianKonvNG']);
    Route::get('/Benang/getKoreksiSortirNGBlmAcc/{tanggal}', [BenangController::class, 'getKoreksiSortirNGBlmAcc']);
    Route::get('/Benang/getListProdNG/{no_konv}', [BenangController::class, 'getListProdNG']);
    Route::get('/Benang/getCekDataNG/{kode}/{no_konv}/{id_type}', [BenangController::class, 'getCekDataNG']);
    Route::get('/Benang/getListIdKonv1/{id_divisi}/{tanggal}/{shift}/{id_konversi?}/{id_type?}', [BenangController::class, 'getListIdKonv1']);
    Route::get('/Benang/getListIdKonv2/{id_konversi}', [BenangController::class, 'getListIdKonv2']);
    Route::get('/Benang/getListIdKonv3/{id_konversi}/{id_type}', [BenangController::class, 'getListIdKonv3']);
    Route::get('/Benang/getListCounter', [BenangController::class, 'getListCounter']);

    Route::post('/Benang/insMasterKonvNG', [BenangController::class, 'insMasterKonvNG']);
    Route::get('/Benang/getMasterKonversiNG', [BenangController::class, 'getMasterKonversiNG']);
    Route::post('/Benang/insDetailKonvNG', [BenangController::class, 'insDetailKonvNG']);
    Route::post('/Benang/insAsalTmpTrans', [BenangController::class, 'insAsalTmpTrans']);
    Route::post('/Benang/insTujuanTmpTrans', [BenangController::class, 'insTujuanTmpTrans']);

    Route::put('/Benang/updDetailKonvNG', [BenangController::class, 'updDetailKonvNG']);
    Route::put('/Benang/updTmpTransaksi', [BenangController::class, 'updTmpTransaksi']);

    Route::delete('/Benang/delKonversiNG/{id_konversi}', [BenangController::class, 'delKonversiNG']);
    #endregion

    #region ExtruderNet - Form Benang ACC
    Route::get('/Benang/getListIdKonversiNG/{tanggal1}/{tanggal2}/{kode?}', [BenangController::class, 'getListIdKonversiNG']);
    Route::get('/Benang/getDetailDataBenangNG/{id_konversi_ng}', [BenangController::class, 'getDetailDataBenangNG']);
    Route::get('/Benang/getPenyesuaianTransaksi/{kode?}/{id_type?}/{id_type_transaksi?}/{id_transaksi?}/{kode_barang?}/{id_sub_kel?}', [BenangController::class, 'getPenyesuaianTransaksi']);
    Route::get('/Benang/getTransaksiKonversiNG/{id_konversi_ng}', [BenangController::class, 'getTransaksiKonversiNG']);

    Route::put('/Benang/updProsesACCKonversi', [BenangController::class, 'updProsesACCKonversi']);
    Route::put('/Benang/updACCKonversiNG', [BenangController::class, 'updACCKonversiNG']);
    #endregion

    #region ExtruderNet - Form Rincian Konversi
    Route::get('/Benang/getKelompokUtama_IdObjek/{id_objek_kelompok_utama}/{type?}', [BenangController::class, 'getKelompokUtama_IdObjek']);
    Route::get('/Benang/getKelompok_IdKelut/{id_kelompok_utama_kelompok}/{type?}', [BenangController::class, 'getKelompok_IdKelut']);
    Route::get('/Benang/getSubKelompok_IdKelompok/{id_kelompok_sub_kelompok}', [BenangController::class, 'getSubKelompok_IdKelompok']);
    Route::get('/Benang/getType_IdSubkel/{id_sub_kelompok_type}', [BenangController::class, 'getType_IdSubkel']);
    Route::get('/Benang/getSaldoBarang/{id_type}', [BenangController::class, 'getSaldoBarang']);
    #endregion

    #region ExtruderNet - Form Catat Gangguan
    Route::get('/Catat/getListIdKomposisi/{tanggal}/{id_mesin}', [PencatatanController::class, 'getListIdKomposisi']);
    Route::get('/Catat/getDisplayShift/{id_konversi}', [PencatatanController::class, 'getDisplayShift']);
    Route::get('/Catat/getListMesin/{kode}', [PencatatanController::class, 'getListMesin']);
    Route::get('/Catat/getListGangguan', [PencatatanController::class, 'getListGangguan']);
    Route::get('/Catat/getListGangguanProd/{bulan}/{tahun}', [PencatatanController::class, 'getListGangguanProd']);
    Route::get('/Catat/getListShift/{id_konversi}', [PencatatanController::class, 'getListShift']);
    Route::get('/Catat/getNoTrans', [PencatatanController::class, 'getNoTrans']);

    Route::post('/Catat/insGangguanProd', [PencatatanController::class, 'insGangguanProd']);
    Route::put('/Catat/updGangguanProd', [PencatatanController::class, 'updGangguanProd']);
    Route::delete('/Catat/delGangguanProd/{no_trans}', [PencatatanController::class, 'delGangguanProd']);
    #endregion

    #region ExtruderNet - Form Catat Daya
    Route::get('/Catat/getFaktorKali/{id_mesin}', [PencatatanController::class, 'getFaktorKali']);
    Route::get('/Catat/getKwahMesinPerbulan/{bulan}/{tahun}', [PencatatanController::class, 'getKwahMesinPerbulan']);
    Route::get('/Catat/getListDataKwahMesin/{bulan}/{tahun}', [PencatatanController::class, 'getListDataKwahMesin']);
    Route::get('/Catat/getKwahMesin/{tanggal}/{id_divisi}', [PencatatanController::class, 'getKwahMesin']);

    Route::post('/Catat/insKwahMesin', [PencatatanController::class, 'insKwahMesin']);
    Route::put('/Catat/updKwahMesin', [PencatatanController::class, 'updKwahMesin']);
    Route::delete('/Catat/delKwahMesin/{id_kwah}', [PencatatanController::class, 'delKwahMesin']);
    #endregion

    #region ExtruderNet - Form Catat Effisiensi
    Route::get('/Catat/getListAwalProdEff/{tanggal}/{no_mesin}/{shift}', [PencatatanController::class, 'getListAwalProdEff']);
    Route::get('/Catat/getListEffisiensi/{tanggal}/{no_mesin}/{shift}/{awal_produksi}', [PencatatanController::class, 'getListEffisiensi']);
    Route::get('/Catat/getListIdKonversi/{tanggal}/{no_mesin}/{shift}', [PencatatanController::class, 'getListIdKonversi']);
    Route::get('/Catat/getCekDataEff/{tgl}/{mesin}/{shift}/{awal}/{akhir}/{id_konversi}', [PencatatanController::class, 'getCekDataEff']);

    Route::post('/Catat/insEff', [PencatatanController::class, 'insEff']);
    Route::put('/Catat/updEff', [PencatatanController::class, 'updEff']);
    Route::delete('/Catat/delEff', [PencatatanController::class, 'delEff']);
    #endregion

    #region ExtruderNet - Form Catat Perawatan
    Route::get('/Catat/getListJnsPerawatan/{id_divisi}', [PencatatanController::class, 'getListJnsPerawatan']);
    Route::get('/Catat/getListWinder/{id_perawatan}/{id_mesin}', [PencatatanController::class, 'getListWinder']);
    Route::get('/Catat/getJenisGangguan/{id_perawatan}', [PencatatanController::class, 'getJenisGangguan']);
    Route::get('/Catat/getJenisPenyebab/{id_perawatan}', [PencatatanController::class, 'getJenisPenyebab']);
    Route::get('/Catat/getJenisPenyelesaian/{id_perawatan}', [PencatatanController::class, 'getJenisPenyelesaian']);
    Route::get('/Catat/getDataPerawatan/{tanggal}', [PencatatanController::class, 'getDataPerawatan']);

    Route::post('/Catat/insPerawatan', [PencatatanController::class, 'insPerawatan']);
    Route::put('/Catat/updPerawatan', [PencatatanController::class, 'updPerawatan']);
    Route::delete('/Catat/delPerawatan/{kode}', [PencatatanController::class, 'delPerawatan']);
    #endregion

    /* GPS */
    #region GPS
    Route::get('GPS', 'App\Http\Controllers\HomeController@GPS');
    #endregion

    #region GPS - Jadwal Konstruksi
    // Estimasi Jadwal
    Route::prefix('/GPS/JadwalKonstruksi/EstimasiJadwal')->name('GPS.konstruksiEstimasi.')->group(function () {
        Route::get('/get-order', [konstruksiEstimasiController::class, 'getOrder'])->name('get-order');
        Route::resource('', konstruksiEstimasiController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Maintenance Bagian Gambar
    Route::prefix('/GPS/JadwalKonstruksi/MaintenanceBagianGambar')->name('GPS.konstruksiBagianGambar.')->group(function () {
        Route::get('/get-order', [KonstruksiBagianGambarController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [KonstruksiBagianGambarController::class, 'getBagianList'])->name('get-bagian-list');
        Route::resource('', KonstruksiBagianGambarController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Input Jadwal
    Route::prefix('GPS/JadwalKonstruksi/InputJadwal')->name('GPS.konstruksiJadwal.')->group(function () {
        Route::get('/', [KonstruksiJadwalController::class, 'index'])->name('index');
        Route::get('/get-order', [KonstruksiJadwalController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [KonstruksiJadwalController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-workstation-list', [KonstruksiJadwalController::class, 'getWorkstationList'])->name('get-workstation-list');
        Route::post('/cek-estimasi', [KonstruksiJadwalController::class, 'cekEstimasi'])->name('cek-estimasi');
        Route::post('/cek-tanggal', [KonstruksiJadwalController::class, 'cekTanggal'])->name('cek-tanggal');
        Route::post('/get-jam-kerja', [KonstruksiJadwalController::class, 'getJamKerja'])->name('get-jam-kerja');
        Route::post('/hitung-sisa-jam', [KonstruksiJadwalController::class, 'hitungSisaJam'])->name('hitung-sisa-jam');
        Route::post('/cek-proses', [KonstruksiJadwalController::class, 'cekProses'])->name('cek-proses');
        Route::post('/cek-estdate', [KonstruksiJadwalController::class, 'cekEstDate'])->name('cek-estdate');
        Route::post('/insert-newque', [KonstruksiJadwalController::class, 'insertNewQue'])->name('insert-newque');
        Route::post('/get-list-kons', [KonstruksiJadwalController::class, 'getListKons'])->name('get-list-kons');
        Route::post('/insert-appque', [KonstruksiJadwalController::class, 'insertAppQue'])->name('insert-appque');
    });

    // Edit Jam Kerja Optimal
    Route::prefix('GPS/JadwalKonstruksi/EditJamKerjaOptimal')->name('GPS.konstruksiJamKerja.')->group(function () {
        Route::get('/get-workstation-list', [KonstruksiJamKerjaController::class, 'getWorkstationList'])->name('get-workstation-list');
        Route::post('/get-jam-kerja', [KonstruksiJamKerjaController::class, 'getJamKerja'])->name('get-jam-kerja');
        Route::post('/hitung-sisa', [KonstruksiJamKerjaController::class, 'hitungSisa'])->name('hitung-sisa');
        Route::resource('', KonstruksiJamKerjaController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Edit Estimasi Tanggal
    Route::prefix('GPS/JadwalKonstruksi/EditEstimasiTanggal')->name('GPS.konstruksiEstimasiTanggal.')->group(function () {
        Route::get('/get-workstation-list', [KonstruksiEstimasiTanggalController::class, 'getWorkstationList'])->name('get-workstation-list');
        Route::get('/get-jadwal', [KonstruksiEstimasiTanggalController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', KonstruksiEstimasiTanggalController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Edit Estimasi Waktu
    Route::prefix('GPS/JadwalKonstruksi/EditEstimasiWaktu')->name('GPS.konstruksiEstimasiWaktu.')->group(function () {
        Route::get('/get-workstation-list', [KonstruksiEstimasiWaktuController::class, 'getWorkstationList'])->name('get-workstation-list');
        Route::get('/get-jadwal', [KonstruksiEstimasiWaktuController::class, 'getJadwal'])->name('get-jadwal');
        Route::post('/hitung-jam', [KonstruksiEstimasiWaktuController::class, 'hitungJam'])->name('hitung-jam');
        Route::resource('', KonstruksiEstimasiWaktuController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Finish Jadwal
    Route::prefix('GPS/JadwalKonstruksi/FinishJadwal')->name('GPS.konstruksiFinish.')->group(function () {
        Route::get('/get-order', [KonstruksiFinishController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [KonstruksiFinishController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [KonstruksiFinishController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', KonstruksiFinishController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Edit Jadwal Pre-WorkStation
    Route::prefix('GPS/JadwalKonstruksi/EditJadwal/PerWorkStation')->name('GPS.konstruksiEditWorkstation.')->group(function () {
        Route::get('/get-workstation-list', [KonstruksiEditWorkstationController::class, 'getWorkstationList'])->name('get-workstation-list');
        Route::get('/get-jadwal', [KonstruksiEditWorkstationController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', KonstruksiEditWorkstationController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Edit Jadwal Pre-Order
    Route::prefix('GPS/JadwalKonstruksi/EditJadwal/PerOrder')->name('GPS.konstruksiEditOrder.')->group(function () {
        Route::get('/get-order', [KonstruksiEditOrderController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [KonstruksiEditOrderController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [KonstruksiEditOrderController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', KonstruksiEditOrderController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Delete Jadwal Pre-WorkStation
    Route::prefix('GPS/JadwalKonstruksi/DeleteJadwal/PerWorkStation')->name('GPS.konstruksiDeleteWorkstation.')->group(function () {
        Route::get('/get-workstation-list', [KonstruksiDeleteWorkstationController::class, 'getWorkstationList'])->name('get-workstation-list');
        Route::get('/get-jadwal', [KonstruksiDeleteWorkstationController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', KonstruksiDeleteWorkstationController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Delete Jadwal Pre-Order
    Route::prefix('GPS/JadwalKonstruksi/DeleteJadwal/PerOrder')->name('GPS.konstruksiDeleteOrder.')->group(function () {
        Route::get('/get-order', [KonstruksiDeleteOrderController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [KonstruksiDeleteOrderController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [KonstruksiDeleteOrderController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', KonstruksiDeleteOrderController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });
    #endregion

    #region GPS - Jadwal Pengerjaan
    // Maintenance Material Type
    Route::prefix('GPS/JadwalPengerjaan/MaintenanceMaterialType')->name('GPS.pengerjaanMaterialType.')->group(function () {
        Route::get('/get-material-list', [PengerjaanMaterialTypeController::class, 'getMaterialList'])->name('get-material-list');
        Route::resource('', PengerjaanMaterialTypeController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Maintenance Bagian Barang
    Route::prefix('GPS/JadwalPengerjaan/MaintenanceBagianBarang')->name('GPS.pengerjaanBagianBarang.')->group(function () {
        Route::get('/', [PengerjaanBagianBarangController::class, 'index'])->name('index');
        Route::get('/get-order', [PengerjaanBagianBarangController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanBagianBarangController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-material-list', [PengerjaanBagianBarangController::class, 'getMaterialList'])->name('get-material-list');
        Route::get('/get-spek-list', [PengerjaanBagianBarangController::class, 'getSpekList'])->name('get-spek-list');
        Route::get('/get-satuan-list', [PengerjaanBagianBarangController::class, 'getSatuanList'])->name('get-satuan-list');
        Route::post('/process-bagian', [PengerjaanBagianBarangController::class, 'processBagian'])->name('process-bagian');
        Route::post('/process-material', [PengerjaanBagianBarangController::class, 'processMaterial'])->name('process-material');
    });

    // Input Jadwal
    Route::prefix('GPS/JadwalPengerjaan/InputJadwal')->name('GPS.pengerjaanJadwal.')->group(function () {
        Route::get('/', [PengerjaanJadwalController::class, 'index'])->name('index');
        Route::post('/get-order', [PengerjaanJadwalController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanJadwalController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-mesin-list', [PengerjaanJadwalController::class, 'getMesinList'])->name('get-mesin-list');
        Route::get('/get-type-list', [PengerjaanJadwalController::class, 'getTypeList'])->name('get-type-list');
        Route::post('/get-jam-kerja', [PengerjaanJadwalController::class, 'getJamKerja'])->name('get-jam-kerja');
        Route::post('/cek-proses', [PengerjaanJadwalController::class, 'cekProses'])->name('cek-proses');
        Route::post('/cek-estdate', [PengerjaanJadwalController::class, 'cekEstDate'])->name('cek-estdate');
        Route::post('/hitung-sisa-jam', [PengerjaanJadwalController::class, 'hitungSisaJam'])->name('hitung-sisa-jam');
        Route::post('/insert-newque', [PengerjaanJadwalController::class, 'insertNewQue'])->name('insert-newque');
        Route::post('/get-list-antri', [PengerjaanJadwalController::class, 'getListAntri'])->name('get-list-antri');
        Route::post('/insert-appque', [PengerjaanJadwalController::class, 'insertAppQue'])->name('insert-appque');
        Route::post('/save-stsready', [PengerjaanJadwalController::class, 'saveStsReady'])->name('save-stsready');
    });

    // Edit Jam Kerja Optimal
    Route::prefix('GPS/JadwalPengerjaan/EditJamKerjaOptimal')->name('GPS.pengerjaanJamKerja.')->group(function () {
        Route::get('/get-mesin-list', [PengerjaanJamKerjaController::class, 'getMesinList'])->name('get-mesin-list');
        Route::get('/get-type-list', [PengerjaanJamKerjaController::class, 'getTypeList'])->name('get-type-list');
        Route::post('/get-jam-kerja', [PengerjaanJamKerjaController::class, 'getJamKerja'])->name('get-jam-kerja');
        Route::post('/hitung-sisa', [PengerjaanJamKerjaController::class, 'hitungSisa'])->name('hitung-sisa');
        Route::resource('', PengerjaanJamKerjaController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Edit Jadwal Per Mesin
    Route::prefix('GPS/JadwalPengerjaan/EditJadwal/PerMesin')->name('GPS.pengerjaanEditMesin.')->group(function () {
        Route::get('/get-mesin-list', [PengerjaanEditMesinController::class, 'getMesinList'])->name('get-mesin-list');
        Route::get('/get-type-list', [PengerjaanEditMesinController::class, 'getTypeList'])->name('get-type-list');
        Route::get('/get-jadwal', [PengerjaanEditMesinController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanEditMesinController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Edit Jadwal Per Order
    Route::prefix('GPS/JadwalPengerjaan/EditJadwal/PerOrder')->name('GPS.pengerjaanEditOrder.')->group(function () {
        Route::get('/get-order', [PengerjaanEditOrderController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanEditOrderController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [PengerjaanEditOrderController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanEditOrderController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Edit Estimasi Tanggal
    Route::prefix('GPS/JadwalPengerjaan/EditEstimasiTanggal')->name('GPS.pengerjaanEstimasiTanggal.')->group(function () {
        Route::get('/get-mesin-list', [PengerjaanEstimasiTanggalController::class, 'getMesinList'])->name('get-mesin-list');
        Route::get('/get-type-list', [PengerjaanEstimasiTanggalController::class, 'getTypeList'])->name('get-type-list');
        Route::get('/get-jadwal', [PengerjaanEstimasiTanggalController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanEstimasiTanggalController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Edit Estimasi Waktu
    Route::prefix('GPS/JadwalPengerjaan/EditEstimasiWaktu')->name('GPS.pengerjaanEstimasiWaktu.')->group(function () {
        Route::get('/get-mesin-list', [PengerjaanEstimasiWaktuController::class, 'getMesinList'])->name('get-mesin-list');
        Route::get('/get-type-list', [PengerjaanEstimasiWaktuController::class, 'getTypeList'])->name('get-type-list');
        Route::get('/get-jadwal', [PengerjaanEstimasiWaktuController::class, 'getJadwal'])->name('get-jadwal');
        Route::post('/hitung-jam', [PengerjaanEstimasiWaktuController::class, 'hitungJam'])->name('hitung-jam');
        Route::resource('', PengerjaanEstimasiWaktuController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Edit Jumlah Barang yang dikerjakan
    Route::prefix('GPS/JadwalPengerjaan/EditJumlahBarangygdikerjakan')->name('GPS.pengerjaanJumlahBarang.')->group(function () {
        Route::get('/get-order', [PengerjaanJumlahBarangController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanJumlahBarangController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [PengerjaanJumlahBarangController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanJumlahBarangController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Finish Jadwal
    Route::prefix('GPS/JadwalPengerjaan/FinishJadwal')->name('GPS.pengerjaanFinish.')->group(function () {
        Route::get('/get-order', [PengerjaanFinishController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanFinishController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [PengerjaanFinishController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanFinishController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Delete Jadwal Per Mesin
    Route::prefix('GPS/JadwalPengerjaan/DeleteJadwal/PerMesin')->name('GPS.pengerjaanDeleteMesin.')->group(function () {
        Route::get('/get-mesin-list', [PengerjaanDeleteMesinController::class, 'getMesinList'])->name('get-mesin-list');
        Route::get('/get-type-list', [PengerjaanDeleteMesinController::class, 'getTypeList'])->name('get-type-list');
        Route::get('/get-jadwal', [PengerjaanDeleteMesinController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanDeleteMesinController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Delete Jadwal Per Mesin
    Route::prefix('GPS/JadwalPengerjaan/DeleteJadwal/PerOrder')->name('GPS.pengerjaanDeleteOrder.')->group(function () {
        Route::get('/get-order', [PengerjaanDeleteOrderController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanDeleteOrderController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [PengerjaanDeleteOrderController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanDeleteOrderController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Biaya Proses Makloon
    Route::prefix('GPS/JadwalPengerjaan/BiayaProsesMakloon')->name('GPS.pengerjaanMakloon.')->group(function () {
        Route::get('/get-order', [PengerjaanMakloonController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanMakloonController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [PengerjaanMakloonController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanMakloonController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Harga Material
    Route::prefix('GPS/JadwalPengerjaan/HargaMaterial')->name('GPS.pengerjaanHargaMaterial.')->group(function () {
        Route::get('/get-material-order', [PengerjaanHargaMaterialController::class, 'getMaterialOrder'])->name('get-material-order');
        Route::get('/get-satuan-list', [PengerjaanHargaMaterialController::class, 'getSatuanList'])->name('get-satuan-list');
        Route::resource('', PengerjaanHargaMaterialController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Maintenance Data S/Part
    Route::prefix('GPS/JadwalPengerjaan/MaintenanceDataS/Part')->name('GPS.pengerjaanSparePart.')->group(function () {
        Route::get('/get-order', [PengerjaanSparePartController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanSparePartController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-spart-existing', [PengerjaanSparePartController::class, 'getSpartExisting'])->name('get-spart-existing');
        Route::get('/get-spart-detail', [PengerjaanSparePartController::class, 'getSpartDetail'])->name('get-spart-detail');
        Route::get('/get-mohon-beli', [PengerjaanSparePartController::class, 'getMohonBeli'])->name('get-mohon-beli');
        Route::get('/load-barang', [PengerjaanSparePartController::class, 'loadBarang'])->name('load-barang');
        Route::get('/get-satuan-list', [PengerjaanSparePartController::class, 'getSatuanList'])->name('get-satuan-list');
        Route::resource('', PengerjaanSparePartController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Nomer Order Kerja/Proyek
    Route::prefix('GPS/JadwalPengerjaan/NomerOrderKerja/Proyek')->name('GPS.pengerjaanOrderProyek.')->group(function () {
        Route::get('/get-order', [PengerjaanOrderProyekController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanOrderProyekController::class, 'getBagianList'])->name('get-bagian-list');
        Route::resource('', PengerjaanOrderProyekController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Penyesuaian Data Finish Rencana
    Route::prefix('GPS/JadwalPengerjaan/DataRencana')->name('GPS.PengerjaanFinishRencana.')->group(function () {
        Route::get('/get-order', [PengerjaanFinishRencanaController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanFinishRencanaController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [PengerjaanFinishRencanaController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanFinishRencanaController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });

    // Penyesuaian Data Finish Selesai
    Route::prefix('GPS/JadwalPengerjaan/DataSelesai')->name('GPS.PengerjaanFinishSelesai.')->group(function () {
        Route::get('/get-order', [PengerjaanFinishSelesaiController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [PengerjaanFinishSelesaiController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [PengerjaanFinishSelesaiController::class, 'getJadwal'])->name('get-jadwal');
        Route::resource('', PengerjaanFinishSelesaiController::class)->only(['index', 'store'])->names(['index' => 'index', 'store' => 'store']);
    });
    #endregion

    #region GPS - Informasi Konstruksi
    // Jadwal Per WorkStation
    Route::prefix('GPS/InformasiKonstruksi/JadwalPerWorkStation')->name('GPS.InfoKonstruksiWorkstation.')->group(function () {
        Route::get('/', [InfoKonstruksiWorkstationController::class, 'index'])->name('index');
        Route::get('/get-workstation-list', [InfoKonstruksiWorkstationController::class, 'getWorkstationList'])->name('get-workstation-list');
        Route::get('/get-jadwal', [InfoKonstruksiWorkstationController::class, 'getJadwal'])->name('get-jadwal');
    });

    // Jadwal Per Order
    Route::prefix('GPS/InformasiKonstruksi/JadwalPerOrder')->name('GPS.InfoKonstruksiOrder.')->group(function () {
        Route::get('/', [InfoKonstruksiOrderController::class, 'index'])->name('index');
        Route::get('/get-order', [InfoKonstruksiOrderController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [InfoKonstruksiOrderController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [InfoKonstruksiOrderController::class, 'getJadwal'])->name('get-jadwal');
    });

    // Daftar Order Gambar
    Route::prefix('GPS/InformasiKonstruksi/DaftarOrderGambar')->name('GPS.InfoKonstruksiOrderGambar.')->group(function () {
        Route::get('/', [InfoKonstruksiOrderGambarController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoKonstruksiOrderGambarController::class, 'getData'])->name('get-data');
    });

    // Daftar Estimasi Jadwal
    Route::prefix('GPS/InformasiKonstruksi/DaftarEstimasiJadwal')->name('GPS.InfoKonstruksiEstimasi.')->group(function () {
        Route::get('/', [InfoKonstruksiEstimasiController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoKonstruksiEstimasiController::class, 'getData'])->name('get-data');
    });

    // Grafik Work Stations
    Route::prefix('GPS/InformasiKonstruksi/GrafikWorkStations')->name('GPS.InfoKonstruksiGrafikWorkstation.')->group(function () {
        Route::get('/', [InfoKonstruksiGrafikWorkstationController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoKonstruksiGrafikWorkstationController::class, 'getData'])->name('get-data');
    });

    // Jadwal Konstruksi per Bulan
    Route::prefix('GPS/InformasiKonstruksi/JadwalKonstruksiperbulan')->name('GPS.InfoKonstruksiBulanan.')->group(function () {
        Route::get('/', [InfoKonstruksiBulananController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoKonstruksiBulananController::class, 'getData'])->name('get-data');
    });

    // Histori Proses Konstruksi
    Route::prefix('GPS/InformasiKonstruksi/HistoriProsesKonstruksi')->name('GPS.InfoKonstruksiHistori.')->group(function () {
        Route::get('/', [InfoKonstruksiHistoriController::class, 'index'])->name('index');
        Route::get('/get-bagian-list', [InfoKonstruksiHistoriController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-histori', [InfoKonstruksiHistoriController::class, 'getHistori'])->name('get-histori');
        Route::get('/get-histori-detail', [InfoKonstruksiHistoriController::class, 'getHistoriDetail'])->name('get-histori-detail');
    });
    #endregion

    #region GPS - Informasi Pengerjaan
    // Jadwal Per Mesin
    Route::prefix('GPS/InformasiPengerjaan/JadwalPerMesin')->name('GPS.InfoPengerjaanMesin.')->group(function () {
        Route::get('/', [InfoPengerjaanMesinController::class, 'index'])->name('index');
        Route::get('/get-mesin-list', [InfoPengerjaanMesinController::class, 'getMesinList'])->name('get-mesin-list');
        Route::get('/get-type-list', [InfoPengerjaanMesinController::class, 'getTypeList'])->name('get-type-list');
        Route::get('/get-jadwal', [InfoPengerjaanMesinController::class, 'getJadwal'])->name('get-jadwal');
        Route::get('/get-list-material', [InfoPengerjaanMesinController::class, 'getListMaterial'])->name('get-list-material');
    });

    // Jadwal Per Order
    Route::prefix('GPS/InformasiPengerjaan/JadwalPerOrder')->name('GPS.InfoPengerjaanOrder.')->group(function () {
        Route::get('/', [InfoPengerjaanOrderController::class, 'index'])->name('index');
        Route::get('/get-order', [InfoPengerjaanOrderController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [InfoPengerjaanOrderController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [InfoPengerjaanOrderController::class, 'getJadwal'])->name('get-jadwal');
    });

    // Daftar Order Kerja dan Proyek
    Route::prefix('GPS/InformasiPengerjaan/DaftarOrderKerjadanProyek')->name('GPS.InfoPengerjaanOrderProyek.')->group(function () {
        Route::get('/', [InfoPengerjaanOrderProyekController::class, 'index'])->name('index');
        Route::get('/get-list-order', [InfoPengerjaanOrderProyekController::class, 'getListOrder'])->name('get-list-order');
        Route::get('/get-list-material', [InfoPengerjaanOrderProyekController::class, 'getListMaterial'])->name('get-list-material');
        Route::get('/get-user-type', [InfoPengerjaanOrderProyekController::class, 'getUserType'])->name('get-user-type');
        Route::post('/set-ready', [InfoPengerjaanOrderProyekController::class, 'setReady'])->name('set-ready');
        Route::post('/set-bon', [InfoPengerjaanOrderProyekController::class, 'setBon'])->name('set-bon');
        Route::post('/mhn-list-mohon', [InfoPengerjaanOrderProyekController::class, 'mhnGetListMohon'])->name('mhn-list-mohon');
        Route::get('/mhn-divisi-list', [InfoPengerjaanOrderProyekController::class, 'mhnGetDivisiList'])->name('mhn-divisi-list');
        Route::get('/mhn-objek-list', [InfoPengerjaanOrderProyekController::class, 'mhnGetObjekList'])->name('mhn-objek-list');
        Route::get('/mhn-kel-utama-list', [InfoPengerjaanOrderProyekController::class, 'mhnGetKelUtamaList'])->name('mhn-kel-utama-list');
        Route::get('/mhn-kelompok-list', [InfoPengerjaanOrderProyekController::class, 'mhnGetKelompokList'])->name('mhn-kelompok-list');
        Route::get('/mhn-sub-kel-list', [InfoPengerjaanOrderProyekController::class, 'mhnGetSubKelList'])->name('mhn-sub-kel-list');
        Route::get('/mhn-type-list', [InfoPengerjaanOrderProyekController::class, 'mhnGetTypeList'])->name('mhn-type-list');
        Route::post('/mhn-kode-barang', [InfoPengerjaanOrderProyekController::class, 'mhnGetKodeBarang'])->name('mhn-kode-barang');
        Route::post('/mhn-cek-kode-barang', [InfoPengerjaanOrderProyekController::class, 'mhnCekKodeBarang'])->name('mhn-cek-kode-barang');
        Route::post('/mhn-kode-barang-terima', [InfoPengerjaanOrderProyekController::class, 'mhnGetKodeBarangTerima'])->name('mhn-kode-barang-terima');
        Route::post('/mhn-insert-tmp', [InfoPengerjaanOrderProyekController::class, 'mhnInsertTmp'])->name('mhn-insert-tmp');
        Route::post('/mhn-update-tmp', [InfoPengerjaanOrderProyekController::class, 'mhnUpdateTmp'])->name('mhn-update-tmp');
        Route::post('/mhn-delete-tmp', [InfoPengerjaanOrderProyekController::class, 'mhnDeleteTmp'])->name('mhn-delete-tmp');
        Route::post('/mhn-tujuan-detail', [InfoPengerjaanOrderProyekController::class, 'mhnGetTujuanDetail'])->name('mhn-tujuan-detail');
        Route::post('/mhn-asal-detail', [InfoPengerjaanOrderProyekController::class, 'mhnGetAsalDetail'])->name('mhn-asal-detail');
    });

    // Grafik Mesin EDM/CNC
    Route::prefix('GPS/InformasiPengerjaan/GrafikMesinEDMCNC')->name('GPS.InfoPengerjaanEdmCnc.')->group(function () {
        Route::get('/', [InfoPengerjaanEdmCncController::class, 'index'])->name('index');
        Route::get('/get-data', [InfoPengerjaanEdmCncController::class, 'getData'])->name('get-data');
    });

    // Grafik Mesin Drill/Mill/Scrap
    Route::prefix('GPS/InformasiPengerjaan/GrafikMesinDrillMillScrap')->name('GPS.InfoPengerjaanDrillMillScrap.')->group(function () {
        Route::get('/', [InfoPengerjaanDrillMillScrapController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoPengerjaanDrillMillScrapController::class, 'getData'])->name('get-data');
    });

    // Grafik Mesin Grinding
    Route::prefix('GPS/InformasiPengerjaan/GrafikMesinGrinding')->name('GPS.InfoPengerjaanGrinding.')->group(function () {
        Route::get('/', [InfoPengerjaanGrindingController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoPengerjaanGrindingController::class, 'getData'])->name('get-data');
    });

    // Grafik Mesin Las
    Route::prefix('GPS/InformasiPengerjaan/GrafikMesinLas')->name('GPS.InfoPengerjaanLas.')->group(function () {
        Route::get('/', [InfoPengerjaanLasController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoPengerjaanLasController::class, 'getData'])->name('get-data');
    });

    // Grafik Mesin Punch/Inject/Casting
    Route::prefix('GPS/InformasiPengerjaan/GrafikMesinPunchInjectCasting')->name('GPS.InfoPengerjaanPunchInjectCasting.')->group(function () {
        Route::get('/', [InfoPengerjaanPunchInjectCastingController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoPengerjaanPunchInjectCastingController::class, 'getData'])->name('get-data');
    });

    // Grafik Mesin Turning
    Route::prefix('GPS/InformasiPengerjaan/GrafikMesinTurning')->name('GPS.InfoPengerjaanTurning.')->group(function () {
        Route::get('/', [InfoPengerjaanTurningController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoPengerjaanTurningController::class, 'getData'])->name('get-data');
    });

    // Grafik Mesin Finishing
    Route::prefix('GPS/InformasiPengerjaan/GrafikMesinFinishing')->name('GPS.InfoPengerjaanFinishing.')->group(function () {
        Route::get('/', [InfoPengerjaanFinishingController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoPengerjaanFinishingController::class, 'getData'])->name('get-data');
    });

    // Grafik Mesin Makloon
    Route::prefix('GPS/InformasiPengerjaan/GrafikProsesMakloon')->name('GPS.InfoPengerjaanMakloon.')->group(function () {
        Route::get('/', [InfoPengerjaanMakloonController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoPengerjaanMakloonController::class, 'getData'])->name('get-data');
    });

    // Grafik Pengerjaan Per Order
    Route::prefix('GPS/InformasiPengerjaan/GrafikPengerjaanPerOrder')->name('GPS.InfoPengerjaanGrafikOrder.')->group(function () {
        Route::get('/', [InfoPengerjaanGrafikOrderController::class, 'index'])->name('index');
        Route::get('/get-order', [InfoPengerjaanGrafikOrderController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [InfoPengerjaanGrafikOrderController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-jadwal', [InfoPengerjaanGrafikOrderController::class, 'getJadwal'])->name('get-jadwal');
    });

    // Jadawal Pengerjaan Per Bulan
    Route::prefix('GPS/InformasiPengerjaan/JadwalPengerjaanperbulan')->name('GPS.InfoPengerjaanBulanan.')->group(function () {
        Route::get('/', [InfoPengerjaanBulananController::class, 'index'])->name('index');
        Route::post('/get-data', [InfoPengerjaanBulananController::class, 'getData'])->name('get-data');
    });

    // Histori Proses Pengerjaan
    Route::prefix('GPS/InformasiPengerjaan/HistoriProsesPengerjaan')->name('GPS.InfoPengerjaanHistori.')->group(function () {
        Route::get('/', [InfoPengerjaanHistoriController::class, 'index'])->name('index');
        Route::get('/get-user-type', [InfoPengerjaanHistoriController::class, 'getUserType'])->name('get-user-type');
        Route::get('/get-data', [InfoPengerjaanHistoriController::class, 'getData'])->name('get-data');
        Route::get('/get-detail', [InfoPengerjaanHistoriController::class, 'getDetail'])->name('get-detail');
        Route::get('/get-material-detail', [InfoPengerjaanHistoriController::class, 'getHistoriMaterial'])->name('get-material-detail');
        Route::get('/get-spart-detail', [InfoPengerjaanHistoriController::class, 'getHistoriSpart'])->name('get-spart-detail');
        Route::get('/get-makloon-detail', [InfoPengerjaanHistoriController::class, 'getHistoriMakloon'])->name('get-makloon-detail');
        Route::get('/get-bagian-list', [InfoPengerjaanHistoriController::class, 'getBagianList'])->name('get-bagian-list');
    });

    // Daftar Spare Part Per Order
    Route::prefix('GPS/InformasiPengerjaan/DaftarSparePartPerOrder')->name('GPS.InfoPengerjaanSparePart.')->group(function () {
        Route::get('/', [InfoPengerjaanSparePartController::class, 'index'])->name('index');
        Route::get('/get-order', [InfoPengerjaanSparePartController::class, 'getOrder'])->name('get-order');
        Route::get('/get-bagian-list', [InfoPengerjaanSparePartController::class, 'getBagianList'])->name('get-bagian-list');
        Route::get('/get-spart-list', [InfoPengerjaanSparePartController::class, 'getSpartList'])->name('get-spart-list');
    });
    #endregion

    #region GPS - Laporan
    // Order Gambar Masuk
    Route::prefix('GPS/Laporan/OrderGambarMasuk')->group(function () {
        Route::get('/', function () {
            return "
        <script>
            alert('Fitur ini belum tersedia, silakan kembali nanti!');
            window.history.back(); // Kembali ke halaman sebelumnya setelah klik OK
        </script>
        ";
        });
    });


    // Order Pengerjaan Masuk
    Route::prefix('GPS/Laporan/OrderPengerjaanMasuk')->name('GPS.LaporanOrderPengerjaan.')->group(function () {
        Route::get('/', [LaporanOrderPengerjaanController::class, 'index'])->name('index');
        Route::get('/get-data', [LaporanOrderPengerjaanController::class, 'getData'])->name('get-data');
    });

    // Hasil Pengerjaan
    Route::prefix('GPS/Laporan/HasilPengerjaan')->name('GPS.LaporanHasilPengerjaan.')->group(function () {
        Route::get('/', [LaporanHasilPengerjaanController::class, 'index'])->name('index');
        Route::get('/get-data', [LaporanHasilPengerjaanController::class, 'getData'])->name('get-data');
    });
    #endregion

    #region Workshop
    Route::get('Workshop', 'App\Http\Controllers\HomeController@Workshop');

    // Workshop - Master
    Route::resource('MaintenanceDivisi', App\Http\Controllers\WORKSHOP\Workshop\Master\MaintenanceDivisiController::class);
    Route::resource('MaintenanceDrafter', App\Http\Controllers\WORKSHOP\Workshop\Master\MaintenanceDrafterController::class);
    Route::resource('UpdateNoGambar', App\Http\Controllers\WORKSHOP\Workshop\Master\UpdateNoGambarController::class);
    Route::resource('MaintenanceMesin', App\Http\Controllers\WORKSHOP\Workshop\Master\MaintenanceMesinController::class);

    Route::get('getdata/{id}', 'App\Http\Controllers\WORKSHOP\Workshop\Master\UpdateNoGambarController@Getdata');
    Route::get('getmesin/{id}', 'App\Http\Controllers\WORKSHOP\Workshop\Master\MaintenanceMesinController@getmesin');

    // Workshop - Transaksi
    Route::resource('MaintenanceOrderGambar', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderGambarController::class);
    Route::get('getalldata/{tgl_awal}/{tgl_akhir}/{divisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderGambarController@GetDataAll');
    Route::get('GatDataForUserOrder/{tgl_awal}/{tgl_akhir}/{iduserOrder}/{divisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderGambarController@GatDataForUserOrder');
    Route::get('mesin/{idDivisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderGambarController@mesin');
    Route::get('GetBarang/{KdBrg}/{IdDiv}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderGambarController@GetBarang');

    Route::resource('ACCManagerGambar', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCManagerGambarController::class);
    Route::get('getalldatamanager/{divisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCManagerGambarController@GetDataAll');

    Route::resource('ACCDirekturGambar', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCDirekturGambarController::class);
    Route::get('getalldataDirektur/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCDirekturGambarController@GetAllData');

    Route::resource('PenerimaOrderGambar', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderGambarController::class);
    Route::get('getalldataPenerimaGambar/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderGambarController@GetAllData');
    Route::get('cekuser/{user}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderGambarController@cekuser');
    Route::get('cekuserkoreksi/{user}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderGambarController@cekuserkoreksi');
    Route::get('cekuserprosesmodal/{user}/{kode}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderGambarController@cekuserprosesmodal');
    Route::get('ceknomorGambar/{nogambar}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderGambarController@ceknomorGambar');
    Route::get('GetUserDrafterPenerimaOrderGambar/{noOd}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderGambarController@GetUserDrafter');

    Route::resource('ProsesPembeliGambar', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ProsesPembeliGambarController::class);
    Route::get('getalldataPembeliGambar/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ProsesPembeliGambarController@GetAllData');
    Route::get('GetDataModalPembeliGambar/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ProsesPembeliGambarController@GetDataModal');
    Route::get('getdataprintGambar/{idorder}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ProsesPembeliGambarController@getdataprint');
    Route::post('UpdateCetakpembeligambar', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ProsesPembeliGambarController@updatedatacetak');

    Route::resource('StatusOrderGambar', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\StatusOrderGambarController::class);
    Route::get('getalldataStatusOrderGambar/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\StatusOrderGambarController@GetAllData');

    Route::resource('MaintenanceKodeGambar', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceKodeBarangController::class);
    Route::get('getbarangkodeGambar/{noOd}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceKodeBarangController@getbarang');
    Route::get('selectnoGambar/{noOd}/{kode}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceKodeBarangController@selectnoGambar');

    Route::resource('MaintenanceOrderKerja', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController::class);
    Route::get('getalldatakerja/{tgl_awal}/{tgl_akhir}/{divisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController@GetDataAll');
    Route::get('GatDataForUserOrderkerja/{tgl_awal}/{tgl_akhir}/{iduserOrder}/{divisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController@GatDataForUserOrder');
    Route::get('LoadData1/{noGambar}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController@LoadData1');
    Route::get('LoadData2/{kdbarang}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController@LoadData2');
    Route::get('LoadData/{kdBarang}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController@LoadData');
    Route::get('Mesinmodal/{idDivisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController@mesin');
    Route::post('inputfile', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController@inputfile');
    Route::get('selectpdf/{kdBarang}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController@selectpdf');
    Route::post('updatefile', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\MaintenanceOrderKerjaController@updatepdf');
    Route::post('/MaintenanceOrderKerja/uploadDokumentasi', [MaintenanceOrderKerjaController::class, 'uploadDokumentasi']);
    Route::get('/MaintenanceOrderKerja/getDokumentasi/{noOrder}', [MaintenanceOrderKerjaController::class, 'getDokumentasi']);
    Route::delete('/MaintenanceOrderKerja/deleteDokumentasi/{noOrder}', [MaintenanceOrderKerjaController::class, 'deleteDokumentasi']);
    Route::get('MaintenanceOrderKerja/checkDokumentasi/{noOrder}', [MaintenanceOrderKerjaController::class, 'checkDokumentasi']);

    Route::resource('ACCManagerKerja', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCManagerKerjaController::class);
    Route::get('getalldataACCManagerKerja/{divisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCManagerKerjaController@GetDataAll');
    Route::get('LoaddataACCManagerKerja/{id}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCManagerKerjaController@Loaddata');
    Route::get('getsaldoACCManagerKerja/{kodebarang}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCManagerKerjaController@getsaldo');

    Route::resource('ACCDirekturKerja', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCDirekturKerjaController::class);
    Route::get('getalldataACCDirekturKerja/{tglawal}/{tglakhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCDirekturKerjaController@getalldata');
    Route::get('getsaldoACCDirekturKerja/{kode}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCDirekturKerjaController@getdatasaldo');

    Route::resource('ACCPPIC', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCPPICController::class);
    Route::get('ACCCPPIC/{user}/{nomorOrder}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\ACCPPICController@ACCCPPIC');

    Route::resource('PenerimaOrderKerja', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderKerjaController::class);
    Route::get('getalldataPenerimaOrderKerja/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderKerjaController@GetAllData');
    Route::get('cekuserPenerimaOrderKerja/{user}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderKerjaController@cekuser');
    Route::get('cekuserkoreksiOrderKerja/{user}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderKerjaController@cekuserkoreksi');
    Route::get('namauserPenerimaOrderKerja/{user}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderKerjaController@namauserPenerimaOrderKerja');
    Route::get('LoadStokPenerimaOrderKerja/{kdbarang}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\PenerimaOrderKerjaController@LoadStok');

    Route::resource('CetakSuratOrderKerja', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\CetakOrderKerjaController::class);
    Route::get('getalldataCetakSuratOrderKerja/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\CetakOrderKerjaController@GetAllData');
    Route::get('getdataprintCetakOrderKerja/{idorder}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\CetakOrderKerjaController@getdataprint');
    Route::post('UpdateCetakSuratOrderKerja', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\CetakOrderKerjaController@updatedatacetak');

    Route::resource('StatusOrderKerja', App\Http\Controllers\WORKSHOP\Workshop\Transaksi\StatusOrderKerjaController::class);
    Route::get('getalldataStatusOrderKerja/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Transaksi\StatusOrderKerjaController@GetAllData');

    // Workshop - Proyek
    Route::resource('MaintenanceOrderProyek', App\Http\Controllers\WORKSHOP\Workshop\Proyek\MaintenanceOrderProyekController::class);
    Route::get('GetDataAllMaintenanceOrderProyek/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\MaintenanceOrderProyekController@GetDataAll');
    Route::get('GatDataForUserOrderMaintenanceOrderKerja/{tgl_awal}/{tgl_akhir}/{iduserOrder}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\MaintenanceOrderProyekController@GatDataForUserOrder');
    Route::get('GetMesinMaintenanceOrderProyek/{idDivisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\MaintenanceOrderProyekController@GetMesin');
    Route::get('GetDataTableMaintenanceOrderProyek/{noOrder}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\MaintenanceOrderProyekController@GetDataTable');
    Route::post('/MaintenanceOrderProyek/uploadDokumentasi', [MaintenanceOrderProyekController::class, 'uploadDokumentasi']);
    Route::get('/MaintenanceOrderProyek/getDokumentasi/{noOrder}', [MaintenanceOrderProyekController::class, 'getDokumentasi']);
    Route::delete('/MaintenanceOrderProyek/deleteDokumentasi/{noOrder}', [MaintenanceOrderProyekController::class, 'deleteDokumentasi']);
    Route::get('MaintenanceOrderProyek/checkDokumentasi/{noOrder}', [MaintenanceOrderProyekController::class, 'checkDokumentasi']);

    Route::resource('ACCManagerProyek', App\Http\Controllers\WORKSHOP\Workshop\Proyek\ACCManagerProyekController::class);
    Route::get('GetDataAllACCManagerProyek/{divisi}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\ACCManagerProyekController@GetDataAll');
    Route::get('GetDataTableACCManagerProyek/{idOrder}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\ACCManagerProyekController@GetDataTable');

    Route::resource('ACCDirekturProyek', App\Http\Controllers\WORKSHOP\Workshop\Proyek\ACCDirekturProyekController::class);
    Route::get('GetDataAllACCDirekturProyek/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\ACCDirekturProyekController@GetAllData');

    Route::resource('PenerimaOrderProyek', App\Http\Controllers\WORKSHOP\Workshop\Proyek\PenerimaOrderProyekController::class);
    Route::get('GetDataAllPenerimaOrderProyek/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\PenerimaOrderProyekController@GetAllData');
    Route::get('cekuserPenerimaOrderGambar/{user}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\PenerimaOrderProyekController@cekuser');
    Route::get('namauserPenerimaOrderProyek/{user}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\PenerimaOrderProyekController@namauserPenerimaOrderProyek');
    Route::get('cekuserkoreksiPenerimaOrderProyek/{user}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\PenerimaOrderProyekController@cekuserkoreksi');

    Route::resource('CetakSuratOrderProyek', App\Http\Controllers\WORKSHOP\Workshop\Proyek\CetakOrderProyekController::class);
    Route::get('GetAllDataCetakOrderProyek/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\CetakOrderProyekController@GetAllData');
    Route::get('getdataprintCetakOrderProyek/{idorder}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\CetakOrderProyekController@getdataprint');
    Route::post('updatedatacetakOrderProyek', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\CetakOrderProyekController@updatedatacetak');

    Route::resource('StatusOrderProyek', App\Http\Controllers\WORKSHOP\Workshop\Proyek\StatusOrderProyekController::class);
    Route::get('GetAllDataStatusOrderProyek/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Proyek\StatusOrderProyekController@GetAllData');

    // Workshop - Informasi

    Route::resource('OrderGambarSelesai', App\Http\Controllers\WORKSHOP\Workshop\Informasi\LacakOrderGambar::class);
    Route::get('GetAllDataPengorder/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\LacakOrderGambar@GetAllDataPengorder');
    Route::get('GetAllDataPenerima/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\LacakOrderGambar@GetAllDataPenerima');

    Route::resource('OrderKerjaSelesai', App\Http\Controllers\WORKSHOP\Workshop\Informasi\LacakOrderKerja::class);
    Route::get('GetAllDataPengorderKerja/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\LacakOrderKerja@GetAllDataPengorder');
    Route::get('GetAllDataPenerimaKerja/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\LacakOrderKerja@GetAllDataPenerima');

    Route::resource('OrderProyekSelesai', App\Http\Controllers\WORKSHOP\Workshop\Informasi\LacakOrderProyek::class);
    Route::get('GetAllDataPengorderProyek/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\LacakOrderProyek@GetAllDataPengorder');
    Route::get('GetAllDataPenerimaProyek/{tgl_awal}/{tgl_akhir}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\LacakOrderProyek@GetAllDataPenerima');

    Route::resource('NomorGambar', App\Http\Controllers\WORKSHOP\Workshop\Informasi\NomorGambar::class);
    Route::get('getdataNomorGambar/{kdbarang}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\NomorGambar@getdata');

    Route::resource('OrderGambar', App\Http\Controllers\WORKSHOP\Workshop\Informasi\OrderGambar::class);
    Route::get('GetAllDataPengorderGambar/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\OrderGambar@GetAllDataPengorder');

    Route::resource('OrderKerja', App\Http\Controllers\WORKSHOP\Workshop\Informasi\OrderKerja::class);
    Route::get('GetAllDataPengorderKerja/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\OrderKerja@GetAllDataPengorder');
    Route::get('/OrderKerja/getDokumentasi/{id}', [OrderKerja::class, 'getDokumentasi']);
    Route::get('/OrderKerja/checkDokumentasi/{id}', [OrderKerja::class, 'checkDokumentasi']);

    Route::resource('OrderProyek', App\Http\Controllers\WORKSHOP\Workshop\Informasi\OrderProyek::class);
    Route::get('GetAllDataPengorderProyek/{tgl_awal}/{tgl_akhir}/{div}', 'App\Http\Controllers\WORKSHOP\Workshop\Informasi\OrderProyek@GetAllDataPengorder');
    Route::get('/OrderProyek/getDokumentasi/{id}', [OrderProyek::class, 'getDokumentasi']);
    Route::get('/OrderProyek/checkDokumentasi/{id}', [OrderProyek::class, 'checkDokumentasi']);
    #endregion

    #region Ad Star
    Route::get('AD Star', 'App\Http\Controllers\HomeController@ADS')->name('AdStar.Home');
    Route::resource('KebutuhanKomponenAdStar', App\Http\Controllers\AdStarController\KebutuhanKomponenADStarController::class);
    Route::resource('MaintenanceOrderKerjaADS', App\Http\Controllers\AdStarController\MaintenanceOrderKerjaADSController::class);
    Route::resource('AdStarOpenTop', App\Http\Controllers\AdStarController\OpenTop::class);
    Route::resource('AdStarCloseTop', App\Http\Controllers\AdStarController\CloseTop::class);
    Route::resource('CetakTabelHitunganAdStar', App\Http\Controllers\AdStarController\CetakTabelHitunganAdStarController::class);
    Route::resource('CopyTableHitunganAdStar', App\Http\Controllers\AdStarController\CopyTableHitunganAdStarController::class);
    #endregion

    #region Utility
    Route::get('Utility', 'App\Http\Controllers\HomeController@Utility');

    //elektrik
    Route::resource('InputGangguanElektrik', App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController::class);
    Route::get('/getUpdatedData', [App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController::class, 'getUpdatedData']);
    Route::post('/postData', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController@postData');
    Route::post('/postDataGambar', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController@postDataGambar');
    Route::get('/selectImage/{id}/{imageName}', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController@selectImage');
    Route::post('/updateDataElektrik', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController@updateDataElektrik');
    Route::post('/gangguanBulanan', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikBulananController@gangguanBulanan');
    Route::post('/upload-image', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController@uploadImage')->name('uploadImage');
    Route::get('/getData', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController@getData');
    Route::delete('/deleteData', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController@deleteData');
    Route::get('/getUserId', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController@getUserId');
    Route::get('/getDataElektrikId', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController@getDataElektrikId');
    Route::resource('InputGangguanBulananElektrik', App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikBulananController::class);
    Route::get('/getDataBulanan', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikBulananController@getDataBulanan');
    Route::get('/getDataBulananId', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikBulananController@getDataBulananId');
    Route::get('/selectImageBulanan/{id}/{imageName}', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikBulananController@selectImageBulanan');
    Route::post('/postDataBulanan', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikBulananController@postDataBulanan');
    Route::post('/updateDataBulanan', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikBulananController@updateDataBulanan');
    Route::delete('/deleteDataBulanan', 'App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikBulananController@deleteDataBulanan');
    Route::get('/reloadTipeKeterangan', [App\Http\Controllers\Utility\Elektrik\InputGangguanElektrikController::class, 'reloadTipeKeterangan'])->name('reloadTipeKeterangan');


    //Tipe Gangguan Elektrik
    Route::get('/get-tipegangguan', [App\Http\Controllers\Utility\Elektrik\TipeGangguan\TipeGangguanElektrikController::class, 'getTipeGangguan'])->name('get-tipegangguan');
    Route::get('/reload-tipegangguan', [App\Http\Controllers\Utility\Elektrik\TipeGangguan\TipeGangguanElektrikController::class, 'reloadTipeGangguan'])->name('reload-tipegangguan');
    Route::post('/save-tipegangguan', [App\Http\Controllers\Utility\Elektrik\TipeGangguan\TipeGangguanElektrikController::class, 'saveTipeGangguan'])->name('save-tipegangguan');
    Route::put('/update-tipegangguan', [App\Http\Controllers\Utility\Elektrik\TipeGangguan\TipeGangguanElektrikController::class, 'updateTipeGangguan'])->name('update-tipegangguan');
    Route::delete('/delete-tipegangguan', [App\Http\Controllers\Utility\Elektrik\TipeGangguan\TipeGangguanElektrikController::class, 'deleteTipeGangguan'])->name('delete-tipegangguan');

    // Tambah Gambar Elektrik
    Route::resource('TambahGambarElektrik', App\Http\Controllers\Utility\Elektrik\TambahGambarElektrikController::class);
    Route::post('/postTambahGambar', 'App\Http\Controllers\Utility\Elektrik\TambahGambarElektrikController@postDataGambar');
    Route::post('/updateTambahGambar', 'App\Http\Controllers\Utility\Elektrik\TambahGambarElektrikController@updateDataGambar');
    Route::get('/SelectImages/{id}/{imageName}', 'App\Http\Controllers\Utility\Elektrik\TambahGambarElektrikController@SelectImages');
    Route::get('checkData', 'App\Http\Controllers\Utility\Elektrik\TambahGambarElektrikController@checkData');
    Route::resource('PrintElektrik', App\Http\Controllers\Utility\Elektrik\PrintElektrikController::class);


    //project
    Route::resource('InputProject', App\Http\Controllers\Utility\Project\InputProjectController::class);
    Route::post('/postDataProject', 'App\Http\Controllers\Utility\Project\InputProjectController@postDataProject');
    Route::get('/selectImageProject/{id}/{imageName}', 'App\Http\Controllers\Utility\Project\InputProjectController@selectImage');
    Route::get('/getDataProject', 'App\Http\Controllers\Utility\Project\InputProjectController@getDataProject');
    Route::delete('/deleteDataProject', 'App\Http\Controllers\Utility\Project\InputProjectController@deleteDataProject');
    Route::get('/getDataProjectId', 'App\Http\Controllers\Utility\Project\InputProjectController@getDataProjectId');
    Route::get('/getDataUserId', 'App\Http\Controllers\Utility\Project\InputProjectController@getDataUserId');
    Route::get('/getNamaUser', 'App\Http\Controllers\Utility\Project\InputProjectController@getNamaUser');
    Route::post('/updateDataProject', 'App\Http\Controllers\Utility\Project\InputProjectController@updateDataProject');
    Route::delete('/deleteDataProject', 'App\Http\Controllers\Utility\Project\InputProjectController@deleteDataProject');

    // Tambah Gambar Project
    Route::resource('TambahGambarProject', App\Http\Controllers\Utility\Project\TambahGambarProjectController::class);
    Route::post('/postTambahGambarProject', 'App\Http\Controllers\Utility\Project\TambahGambarProjectController@postDataGambarProject');
    Route::post('/updateTambahGambarProject', 'App\Http\Controllers\Utility\Project\TambahGambarProjectController@updateDataGambarProject');
    Route::get('/SelectImagesProject/{id}/{imageName}', 'App\Http\Controllers\Utility\Project\TambahGambarProjectController@SelectImagesProject');
    Route::get('checkDataProject', 'App\Http\Controllers\Utility\Project\TambahGambarProjectController@checkDataProject');

    // Print Project
    Route::resource('PrintProject', App\Http\Controllers\Utility\Project\PrintProjectController::class);


    // Compressor
    Route::resource('addCompressor', App\Http\Controllers\Utility\Compressor\InputPerawatanController::class);
    Route::get('/get-keterangan', [App\Http\Controllers\Utility\Compressor\InputPerawatanController::class, 'getKeterangan'])->name('get-keterangan');
    Route::get('/get-perawatan', [App\Http\Controllers\Utility\Compressor\InputPerawatanController::class, 'getPerawatan'])->name('get-perawatan');
    Route::get('/get-perawatan-compressor', [App\Http\Controllers\Utility\Compressor\InputPerawatanController::class, 'getPerawatanById'])->name('get-perawatan-compressor');
    Route::post('/save-perawatan', [App\Http\Controllers\Utility\Compressor\InputPerawatanController::class, 'savePerawatan'])->name('save-perawatan');
    Route::put('/update-perawatan', [App\Http\Controllers\Utility\Compressor\InputPerawatanController::class, 'updatePerawatan'])->name('update-perawatan');
    //Route::put('/update-perawatan2', [App\Http\Controllers\Utility\Compressor\InputPerawatanController::class, 'updatePerawatan2'])->name('update-perawatan');
    Route::delete('/delete-perawatan', [App\Http\Controllers\Utility\Compressor\InputPerawatanController::class, 'hapusPerawatan'])->name('delete-perawatan');

    //LogSheet
    Route::resource('LogSheet', App\Http\Controllers\Utility\Compressor\LogSheetController::class);
    Route::get('/get-logsheet', [App\Http\Controllers\Utility\Compressor\LogSheetController::class, 'getDataLogSheet'])->name('get-logsheet');
    Route::get('/get-logsheet-compressor', [App\Http\Controllers\Utility\Compressor\LogSheetController::class, 'getDataLogSheetById'])->name('get-logsheet-compressor');
    Route::post('/save-logsheet', [App\Http\Controllers\Utility\Compressor\LogSheetController::class, 'saveDataLogSheet'])->name('save-logsheet');
    Route::put('/update-logsheet', [App\Http\Controllers\Utility\Compressor\LogSheetController::class, 'updateDataLogSheet'])->name('update-logsheet');
    Route::delete('/delete-logsheet', [App\Http\Controllers\Utility\Compressor\LogSheetController::class, 'deleteDataLogSheet'])->name('delete-logsheet');

    // Genzet
    Route::resource('InputOperasional', App\Http\Controllers\Utility\Genzet\InputOperasionalController::class);
    Route::get('/get-genzet', [App\Http\Controllers\Utility\Genzet\InputOperasionalController::class, 'getGenzet'])->name('get-genzet');
    Route::get('/getstatus', [App\Http\Controllers\Utility\Genzet\InputOperasionalController::class, 'statusLog'])->name('getstatus');
    Route::get('/get-operational-genzet', [App\Http\Controllers\Utility\Genzet\InputOperasionalController::class, 'getById'])->name('get-operational-genzet');
    Route::post('/save-genzet', [App\Http\Controllers\Utility\Genzet\InputOperasionalController::class, 'createGenzet'])->name('save-genzet');
    Route::put('/update-genzet', [App\Http\Controllers\Utility\Genzet\InputOperasionalController::class, 'updateGenzet'])->name('update-genzet');
    Route::delete('/delete-genzet', [App\Http\Controllers\Utility\Genzet\InputOperasionalController::class, 'deleteGenzet'])->name('delete-genzet');

    // Status Log Genzet
    Route::get('/get-statuslog', [App\Http\Controllers\Utility\Genzet\StatusLog\StatusLogController::class, 'getStatusLog'])->name('get-statuslog');
    Route::get('/reloadStatus', [App\Http\Controllers\Utility\Genzet\StatusLog\StatusLogController::class, 'reloadStatus'])->name('reloadStatus');
    Route::post('/save-statuslog', [App\Http\Controllers\Utility\Genzet\StatusLog\StatusLogController::class, 'savestatuslog'])->name('save-statuslog');
    Route::put('/update-statuslog', [App\Http\Controllers\Utility\Genzet\StatusLog\StatusLogController::class, 'updatestatuslog'])->name('update-statuslog');
    Route::delete('/delete-statuslog', [App\Http\Controllers\Utility\Genzet\StatusLog\StatusLogController::class, 'deletestatuslog'])->name('delete-statuslog');
    // Panel Induk
    Route::resource('InputGangguanPanel', App\Http\Controllers\Utility\PanelInduk\InputGangguanPanelController::class);
    Route::put('/update-panel', [App\Http\Controllers\Utility\PanelInduk\InputGangguanPanelController::class, 'updatePANEL'])->name('update-panel');
    Route::post('/save-panel', [App\Http\Controllers\Utility\PanelInduk\InputGangguanPanelController::class, 'createPANEL'])->name('save-panel');
    Route::get('/get-panel', [App\Http\Controllers\Utility\PanelInduk\InputGangguanPanelController::class, 'getPANEL'])->name('get-panel');
    Route::get('/get-panel-id', [App\Http\Controllers\Utility\PanelInduk\InputGangguanPanelController::class, 'getPANELById'])->name('get-panel-id');
    Route::get('/reloadKeterangan', [App\Http\Controllers\Utility\PanelInduk\InputGangguanPanelController::class, 'reloadKeterangan'])->name('reloadKeterangan');
    Route::delete('/delete-panel', [App\Http\Controllers\Utility\PanelInduk\InputGangguanPanelController::class, 'deletePANEL'])->name('delete-panel');

    //Keterangan Gangguan Panel Induk
    Route::get('/get-keterangangangguan', [App\Http\Controllers\Utility\PanelInduk\KetGangguan\InputKeteranganGangguanController::class, 'getKeteranganGangguan'])->name('get-keterangangangguan');
    Route::post('/save-keterangangangguan', [App\Http\Controllers\Utility\PanelInduk\KetGangguan\InputKeteranganGangguanController::class, 'saveKeteranganGangguan'])->name('save-keterangangangguan');
    Route::put('/update-keterangangangguan', [App\Http\Controllers\Utility\PanelInduk\KetGangguan\InputKeteranganGangguanController::class, 'updateKeteranganGangguan'])->name('update-keterangangangguan');
    Route::delete('/delete-keterangangangguan', [App\Http\Controllers\Utility\PanelInduk\KetGangguan\InputKeteranganGangguanController::class, 'deleteKeteranganGangguan'])->name('delete-keterangangangguan');

    //PLN
    Route::resource('InputPLN', App\Http\Controllers\Utility\PLN\InputPLNController::class);
    Route::post('/save-pln', [App\Http\Controllers\Utility\PLN\InputPLNController::class, 'createPLN'])->name('save-pln');
    Route::get('/get-pln', [App\Http\Controllers\Utility\PLN\InputPLNController::class, 'getPLN'])->name('get-pln');
    Route::get('/get-pln-id', [App\Http\Controllers\Utility\PLN\InputPLNController::class, 'getPLNId'])->name('get-pln-id');
    Route::delete('/delete-pln', [App\Http\Controllers\Utility\PLN\InputPLNController::class, 'deletePLN'])->name('delete-pln');

    //Panel sdp
    Route::get('/get-sdp', [App\Http\Controllers\Utility\PLN\PanelSDPController::class, 'getsdp'])->name('get-sdp');
    Route::get('/get-sdp-id', [App\Http\Controllers\Utility\PLN\PanelSDPController::class, 'getsdpById'])->name('get-sdp-id');
    Route::put('/update-sdp', [App\Http\Controllers\Utility\PLN\PanelSDPController::class, 'updatesdp'])->name('update-sdp');
    Route::post('/save-sdp', [App\Http\Controllers\Utility\PLN\PanelSDPController::class, 'createsdp'])->name('save-sdp');
    Route::delete('/delete-sdp', [App\Http\Controllers\Utility\PLN\PanelSDPController::class, 'deletesdp'])->name('delete-sdp');

    //Berita Acara
    Route::get('/get-ba', [App\Http\Controllers\Utility\PLN\BeritaAcaraController::class, 'getBA'])->name('get-ba');
    Route::get('/get-ba-id', [App\Http\Controllers\Utility\PLN\BeritaAcaraController::class, 'getBAById'])->name('get-ba-id');
    Route::put('/update-ba', [App\Http\Controllers\Utility\PLN\BeritaAcaraController::class, 'updateBA'])->name('update-ba');
    Route::post('/save-ba', [App\Http\Controllers\Utility\PLN\BeritaAcaraController::class, 'createBA'])->name('save-ba');
    Route::delete('/delete-ba', [App\Http\Controllers\Utility\PLN\BeritaAcaraController::class, 'deleteBA'])->name('delete-ba');

    //Master
    Route::resource('MaintenanceTeknisi', App\Http\Controllers\Utility\Master\MaintenanceTeknisi::class);
    Route::resource('MaintenanceTipeGangguan', App\Http\Controllers\Utility\Master\MaintenanceTipeGangguan::class);
    Route::get('/get-teknisi', [App\Http\Controllers\Utility\Master\MaintenanceTeknisi::class, 'getTeknisi'])->name('get-teknisi');
    Route::get('/get-teknisi-id', [App\Http\Controllers\Utility\Master\MaintenanceTeknisi::class, 'getTeknisiById'])->name('get-teknisi-id');
    Route::get('/search-teknisi', [App\Http\Controllers\Utility\Master\MaintenanceTeknisi::class, 'searchTeknisi'])->name('search-teknisi');
    Route::post('/save-teknisi', [App\Http\Controllers\Utility\Master\MaintenanceTeknisi::class, 'saveTeknisi'])->name('save-teknisi');
    Route::post('/update-teknisi', [App\Http\Controllers\Utility\Master\MaintenanceTeknisi::class, 'updateTeknisi'])->name('update-teknisi');
    Route::delete('/delete-teknisi', [App\Http\Controllers\Utility\Master\MaintenanceTeknisi::class, 'deleteTeknisi'])->name('delete-teknisi');
    Route::get('/AllLokasiTeknisi/{IdTeknisi}', [App\Http\Controllers\Utility\Master\MaintenanceTeknisi::class, 'AllLokasiTeknisi'])->name('All-Lokasi-Teknisi');

    #endRegion

    #region Jumbo Bag
    Route::get('JumboBag', 'App\Http\Controllers\HomeController@JumboBag');
    //informasi
    Route::resource('TabelHitunganInformasi', App\Http\Controllers\JumboBag\TabelHitunganInformasi::class);
    Route::resource('EstimasiHarga', App\Http\Controllers\JumboBag\EstimasiHarga::class);
    //Master
    Route::resource('MaintenanceCustomer', App\Http\Controllers\JumboBag\MaintenanceCustomerJBB::class);
    Route::get('/api/customers', [App\Http\Controllers\JumboBag\MaintenanceCustomerJBB::class, 'getCustomers']);
    Route::delete('/delete-customer/{idCustomer}', [App\Http\Controllers\JumboBag\MaintenanceCustomerJBB::class, 'deleteCustomer']);
    Route::put('/update-customer/{id}', [App\Http\Controllers\JumboBag\MaintenanceCustomerJBB::class, 'updateCustomer']);
    Route::resource('MaintenanceMesinJBB', App\Http\Controllers\JumboBag\MaintenanceMesinJBBController::class);
    //Transaksi
    Route::resource('MaintKegiatanMesinPotongJBB', App\Http\Controllers\JumboBag\MaintenanceKegiatanMesinPotongJBBController::class);
    Route::resource('MaintKegiatanMesinPrintingJBB', App\Http\Controllers\JumboBag\MaintenanceKegiatanMesinPrintingJBBController::class);
    Route::resource('MaintKegiatanMesinRBJBB', App\Http\Controllers\JumboBag\MaintenanceKegiatanMesinRBJBBController::class);
    Route::resource('MaintKegiatanJahitJBB', App\Http\Controllers\JumboBag\MaintenanceKegiatanJahitJBB::class);
    //Tabel Hitungan
    Route::resource('CopyKodeBarang', App\Http\Controllers\JumboBag\CopyKodeBarang::class);
    Route::resource('KebutuhanKomponenJBB', App\Http\Controllers\JumboBag\KebutuhanKomponenJBBController::class);
    Route::resource('TabelHitunganJBB', App\Http\Controllers\JumboBag\TabelHitunganJumboBag::class);
    Route::post('getDataCustomerJBB', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@getDataCustomerJBB');
    Route::post('getDataTambahKomponenJBB', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@getDataTambahKomponenJBB');
    Route::post('getDataNamaBarangJBB', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@getDataNamaBarangJBB');
    Route::post('getDataModelBodyJBB', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@getDataModelBodyJBB');
    Route::post('getDataModelCerobongAtasJBB', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@getDataModelCerobongAtasJBB');
    Route::post('getDataModelCerobongBawahJBB', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@getDataModelCerobongBawahJBB');
    Route::post('getDataWarnaBeltReinforcedJBB', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@getDataWarnaBeltReinforcedJBB');
    Route::post('getDataLamiReinforcedJBB', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@getDataLamiReinforcedJBB');
    Route::get('loadDataRincianTableHitunganJumboBag/{KodeBarang}/{NamaCustomer}', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@loadDataRincianTableHitunganJumboBag');
    Route::get('GetDataKoreksiJBB/{kodeBarang}/{namaCustomer}', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@GetDataKoreksi');
    Route::get('GetDataTotalJBB/{kodeBarang}', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@GetDataTotal');
    // Route::get('GetDataTglUpdateTH/{kodeBarang}', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@GetDataTglUpdateTH');
    // Route::get('GetDataHeadTH/{kodeBarang}', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@GetDataHeadTH');
    // Route::get('GetDataRincianTH/{kodeBarang}/{namaCustomer}', 'App\Http\Controllers\JumboBag\TabelHitunganJumboBag@GetDataRincianTH');
    Route::resource('UbahKodeBarang', App\Http\Controllers\JumboBag\UbahKodeBarang::class);
    //Tabel Order
    Route::resource('CopyTabelOrder', App\Http\Controllers\JumboBag\CopyTabelOrder::class);
    Route::resource('MaintenanceOrderPress', App\Http\Controllers\JumboBag\MaintenanceOrderPress::class);
    Route::resource('MaintenanceTabelOrder', App\Http\Controllers\JumboBag\MaintenanceTabelOrder::class);
    Route::resource('OrderJahit', App\Http\Controllers\JumboBag\OrderJahit::class); // tidak digunakan
    Route::resource('OrderPotong', App\Http\Controllers\JumboBag\OrderPotong::class); // tidak digunakan
    Route::resource('OrderPress', App\Http\Controllers\JumboBag\OrderPress::class);
    Route::resource('PermohonanRetur', App\Http\Controllers\JumboBag\PermohonanRetur::class);
    Route::resource('ReturPengganti', App\Http\Controllers\JumboBag\ReturPengganti::class);
    #endregion

    #region Woven Bag
    Route::get('WovenBag', 'App\Http\Controllers\HomeController@WovenBag')->name('WovenBag.Home');
    Route::resource('TabelHitungan', App\Http\Controllers\WovenBag\TabelHitunganWovenBag::class);
    Route::resource('TabelHitunganTubingOPP', App\Http\Controllers\WovenBag\TableHitunganTubingOPPController::class);
    Route::resource('TabelHitunganSandwich', App\Http\Controllers\WovenBag\TableHitunganSandwichController::class);
    Route::resource('CopyTableHitunganWoven', App\Http\Controllers\WovenBag\CopyTableHitunganWovenController::class);
    Route::resource('CetakTabelHitunganWovenBag', App\Http\Controllers\WovenBag\CetakTabelHitunganWovenBagController::class);

    #endregion

    #region Accounting
    Route::get('Accounting', 'App\Http\Controllers\HomeController@Accounting');

    //Master
    Route::resource('MaintenanceBank', App\Http\Controllers\Accounting\Master\MaintenanceBankController::class);
    Route::resource('MaintenanceMataUang', App\Http\Controllers\Accounting\Master\MaintenanceMataUangController::class);
    Route::resource('MaintenanceStatusSupplier', App\Http\Controllers\Accounting\Master\MaintenanceStatusSupplierController::class);
    Route::resource('CounterFaktur', App\Http\Controllers\Accounting\Master\CounterFakturController::class);

    Route::resource('MPIsiDetail', App\Http\Controllers\Accounting\Hutang\MPIsiDetailController::class);
    // Route::post('handle_form_submission_faktur', 'IsiDeatilFakturPajak@handleFormSubmission');
    Route::get('detaildivisi/{idDivisi}', 'App\Http\Controllers\Accounting\Hutang\MPIsiDetailController@getDataDivisi');
    Route::get('detailtabelpo/{noPO}', 'App\Http\Controllers\Accounting\Hutang\MPIsiDetailController@getTabelPO');
    Route::resource('MaintenancePenagihan', App\Http\Controllers\Accounting\Hutang\MaintenancePenagihanController::class);

    Route::resource('BatalPenagihan', App\Http\Controllers\Accounting\Hutang\BatalPenagihanController::class);
    Route::get('detailpenagihan/{idPenagihan}', 'App\Http\Controllers\Accounting\Hutang\BatalPenagihanController@getDataPenagihan');

    Route::resource('UpdatePIB', App\Http\Controllers\Accounting\Hutang\UpdatePIBController::class);
    Route::resource('ACCSerahTerimaPenagihan', App\Http\Controllers\Accounting\Hutang\ACCSerahTerimaPenagihanController::class);
    Route::resource('MaintenancePenagihandiRETUR', App\Http\Controllers\Accounting\Hutang\PenagihandiRETURController::class);
    Route::resource('MaintenancePelunasanHutang', App\Http\Controllers\Accounting\Hutang\PelunasanHutangController::class);
    // Route::get('MaintenancePelunasanHutang', 'App\Http\Controllers\Accounting\Hutang\PelunasanHutangController@PelunasanHutang');
    Route::resource('MaintenanceJurnal', App\Http\Controllers\Accounting\Hutang\MaintenanceJurnalBeliController::class);
    Route::resource('RekapHutang', App\Http\Controllers\Accounting\Hutang\RekapHutangController::class);
    Route::resource('PenyesuaianSaldoSupplier', App\Http\Controllers\Accounting\Hutang\PenyesuaianSaldoSupplierController::class);
    Route::resource('MaintenancePengajuanBKK', App\Http\Controllers\Accounting\Hutang\PengajuanBKKController::class);
    Route::resource('MaintenanceACCBKK', App\Http\Controllers\Accounting\Hutang\ACCBKKController::class);
    Route::post('/MaintenanceBKKKRR2/getGroup', [App\Http\Controllers\Accounting\Hutang\MaintenanceBKKController::class, 'getGroup']);
    Route::resource('MaintenanceBKKKRR2', App\Http\Controllers\Accounting\Hutang\MaintenanceBKKController::class);
    Route::get('getBankSelect', 'App\Http\Controllers\Accounting\Hutang\MaintenanceBKKController@getBankSelect');
    Route::get('MaintenanceBKKKRR2Print', 'App\Http\Controllers\Accounting\Hutang\MaintenanceBKKController@print');

    Route::resource('MaintenanceKurs', App\Http\Controllers\Accounting\Hutang\MaintenanceKursController::class);

    Route::resource('MaintenanceTTKRR1', App\Http\Controllers\Accounting\Hutang\MaintenanceTTKRR1Controller::class);
    Route::resource('MaintenanceACCBayarTTKRR1', App\Http\Controllers\Accounting\Hutang\MaintenanceACCBayarTTKRR1Controller::class);
    Route::get('getSupplierTTKRR1', 'App\Http\Controllers\Accounting\Hutang\MaintenanceTTKRR1Controller@getSupplierTTKRR1');
    Route::get('getTabelListDetailBrg/{idSupplier}', 'App\Http\Controllers\Accounting\Hutang\MaintenanceTTKRR1Controller@getTabelListDetailBrg');

    Route::get('ACCBayarTT', 'App\Http\Controllers\Accounting\Hutang\ACCBayarTTController@ACCBayarTT');
    Route::resource('MaintenanceBKKKRR1', App\Http\Controllers\Accounting\Hutang\MaintenanceBKKKRR1Controller::class);
    Route::resource('MaintenanceBKMKRR1', App\Http\Controllers\Accounting\Hutang\MaintenanceBKMKRR1Controller::class);

    Route::resource('MaintenanceKodePerkiraanBKK', App\Http\Controllers\Accounting\Hutang\KodePerkiraanBKKController::class);
    Route::get('getIdBKKKdPrk/{BlnThn}', 'App\Http\Controllers\Accounting\Hutang\KodePerkiraanBKKController@getIdBKKKdPrk');
    Route::get('getIdBKKKdPrk2/{BlnThn}', 'App\Http\Controllers\Accounting\Hutang\KodePerkiraanBKKController@getIdBKKKdPrk2');
    Route::get('getTabelRincianBKK/{idBKK}', 'App\Http\Controllers\Accounting\Hutang\KodePerkiraanBKKController@getTabelRincianBKK');

    Route::resource('MaintenanceKursBKK', App\Http\Controllers\Accounting\Hutang\MaintenanceKursBKKController::class);

    Route::resource('BatalBKK', App\Http\Controllers\Accounting\Hutang\BatalBKKController::class);
    Route::get('getIdBKKBesar/{bulanTahun}', 'App\Http\Controllers\Accounting\Hutang\BatalBKKController@getIdBKKBesar');
    Route::get('getIdBKKKecil/{bulanTahun}', 'App\Http\Controllers\Accounting\Hutang\BatalBKKController@getIdBKKKecil');
    Route::get('getListBKKBtlBKK/{idBKKSelect}', 'App\Http\Controllers\Accounting\Hutang\BatalBKKController@getListBKKBtlBKK');
    Route::get('getCheckBtlBKK/{idBKKSelect}', 'App\Http\Controllers\Accounting\Hutang\BatalBKKController@getCheckBtlBKK');

    Route::resource('MaintenanceUraianBKK', App\Http\Controllers\Accounting\Hutang\UraianBKKController::class);
    Route::get('getCheckBKKIdBKK/{idBKK}', 'App\Http\Controllers\Accounting\Hutang\UraianBKKController@getCheckBKKIdBKK');
    Route::get('getListBKK/{idBKK}', 'App\Http\Controllers\Accounting\Hutang\UraianBKKController@getListBKK');
    Route::get('getListBKKTotalIdBKK/{idBKK}', 'App\Http\Controllers\Accounting\Hutang\UraianBKKController@getListBKKTotalIdBKK');

    //Piutang
    Route::resource('MaintenanceBKMTransistorisBank', MaintenanceBKMTransistorisBankController::class);
    Route::resource('BatalBKMTransistoris', BatalBKMTransistorisController::class);

    Route::resource('MaintenanceFakturPajakPenjualan', App\Http\Controllers\Accounting\Piutang\MaintenanceFakturPajakPenjualanController::class);
    Route::resource('MaintenanceBKMPenagihan', App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController::class);
    Route::get('detailtabelpenagihan/{bulan}/{tahun}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@getTabelPelunasan');
    Route::get('detailbank', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@getDataBank');
    Route::get('tabeldetailpelunasan/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@getTabelDetailPelunasan');
    Route::get('detailkodeperkiraan/{kode}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@getKodePerkiraan');
    Route::get('tabelkuranglebih/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@getTabelKurangLebih');
    Route::get('getTabelTampilBKMPenagihan/{tanggalInputTampil}/{tanggalInputTampil2}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@getTabelTampilBKMPenagihan');
    Route::get('tabelbiaya/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@getTabelBiaya');
    Route::get('cekNoPelunasanBKMPenagihan/{idPelunasan}/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@cekNoPelunasanBKMPenagihan');
    Route::get('cekJumlahRincianBKMPenagihan/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@cekJumlahRincianBKMPenagihan');
    Route::post('insertUpdateBKMPenagihan/groupbkm', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@insertUpdateBKMPenagihan');
    Route::get('getCetakBKMNoPenagihan/{idBKMInput}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@getCetakBKMNoPenagihan');
    Route::get('getCetakBKMJumlahPelunasan/{idBKMInput}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@getCetakBKMJumlahPelunasan');
    // Route::get('prosesSisaPiutang/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@prosesSisaPiutang');

    Route::resource('MaintenanceBKMNoPenagihan', App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController::class);
    Route::get('detailcustomer/{kode?}', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@getNamaCustomer');
    Route::get('detailmatauang/', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@getMataUang');
    Route::get('detailbank', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@getDataBank');
    Route::get('jenispembayaran', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@getJenisPembayaran');
    Route::get('detailkodeperkiraan/{kode}', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@getKodePerkiraan');
    Route::get('detailjenisbank/{idBank}', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@getJenisBank');
    Route::get('getidbkm/{idBank}/{tanggalInput}', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@getUraianEnter');
    Route::get('tabeltampilbkm/{tanggalInputTampil}/{tanggalInputTampil2}', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@getTabelTampilBKM');
    //Route::get('BKMNoPenagihan', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@BKMNoPenagihan');

    Route::resource('CreateBKM', App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\CreateBKMController::class);
    Route::get('detailtabelpelunasan2/{bulan}/{tahun}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\CreateBKMController@getTabelPelunasan');
    Route::get('detailkodeperkiraan/{kode}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\CreateBKMController@getKodePerkiraan');
    Route::get('detailjenisbankk/{idBank}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\CreateBKMController@getJenisBank');
    Route::get('tabeltampilbkm/{tanggalInputTampil}/{tanggalInputTampil2}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\CreateBKMController@getTabelTampilBKM');
    Route::get('getJenisBankCreateBKM/{idBank}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\CreateBKMController@getJenisBankCreateBKM');
    Route::post('insertUpdateCreateBKM', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\CreateBKMController@insertUpdateCreateBKM');
    Route::post('insertUpdateCreateBKM2', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\CreateBKMController@insertUpdateCreateBKM2');
    Route::get('getCetak/{idBKMInput}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\CreateBKMController@getCetak');

    Route::resource('UpdateDetailBKM', App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\UpdateDetailBKMController::class);
    Route::get('tabeldatapelunasan/{bulan}/{tahun}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\UpdateDetailBKMController@getTabelPelunasan');
    Route::get('cektabelpelunasan/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\UpdateDetailBKMController@cekTabelPelunasan');
    Route::get('tabeldetpelunasan/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\UpdateDetailBKMController@getTabelDetailPelunasan');
    Route::get('tabeldetkuranglebih/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\UpdateDetailBKMController@getTabelKurangLebih');
    Route::get('dettabelkuranglebih/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\UpdateDetailBKMController@getTabelKurangLebih');
    Route::get('dettabelbiaya/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\UpdateDetailBKMController@getTabelBiaya');
    Route::get('tabeltampilbkmcashadv/{tanggalInputTampil}/{tanggalInputTampil2}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\UpdateDetailBKMController@getTabelTampilBKM');
    Route::get('getCetakUpdateDetailBKM/{idBKMInput}', 'App\Http\Controllers\Accounting\Piutang\BKMCashAdvance\UpdateDetailBKMController@getCetakUpdateDetailBKM');

    Route::resource('BKMTransitorisBank', App\Http\Controllers\Accounting\Piutang\BKMTransitorisBankController::class);
    Route::get('getmatauang', 'App\Http\Controllers\Accounting\Piutang\BKMTransitorisBankController@getMataUang');
    Route::get('getbank', 'App\Http\Controllers\Accounting\Piutang\BKMTransitorisBankController@getBank');
    Route::get('getjenispembayaran', 'App\Http\Controllers\Accounting\Piutang\BKMTransitorisBankController@getJenisPembayaran');
    Route::get('getkodeperkiraan', 'App\Http\Controllers\Accounting\Piutang\BKMTransitorisBankController@getKodePerkiraan');
    Route::get('getidbkk/{idBank}/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\BKMTransitorisBankController@getUraianEnter');
    Route::get('getidbkmtransitoris/{idBank}/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\BKMTransitorisBankController@getUraianEnterBKM');
    Route::get('tabeltampilbkmtransitoris/{tanggalInputTampilBKM}/{tanggalInputTampilBKM2}', 'App\Http\Controllers\Accounting\Piutang\BKMTransitorisBankController@getTabelTampilBKM');
    Route::get('tabeltampilbkktransitoris/{tanggalInputTampilBKK}/{tanggalInputTampilBKK2}', 'App\Http\Controllers\Accounting\Piutang\BKMTransitorisBankController@getTabelTampilBKK');

    Route::resource('BatalBKMTransitoris', App\Http\Controllers\Accounting\Piutang\BatalBKMTransitorisController::class);
    Route::get('getIdBKMBatal3/{bulanTahun}', 'App\Http\Controllers\Accounting\Piutang\BatalBKMTransitorisController@getIdBKM3');
    Route::get('getIdBKMBatal4/{bulanTahun}', 'App\Http\Controllers\Accounting\Piutang\BatalBKMTransitorisController@getIdBKM4');
    Route::get('getDataBatalBKM/{idBKM}', 'App\Http\Controllers\Accounting\Piutang\BatalBKMTransitorisController@getDataBKM');
    Route::get('cekBatalBKK/{idBKM}', 'App\Http\Controllers\Accounting\Piutang\BatalBKMTransitorisController@cekBatalBKK');
    Route::delete('deletedata/{idBKM}/{alasan}', 'App\Http\Controllers\Accounting\Piutang\BatalBKMTransitorisController@hapus');

    Route::resource('MaintenanceBKMxBKKPembulatan', BKMBKKPembulatanController::class);
    Route::get('tabeldetailbkmbkk/{bulan}/{tahun}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKPembulatanController@getTabelPelunasan');
    Route::get('tabeldetbiayabkmbkk/{idBKM}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKPembulatanController@getTabelDetailBiaya');
    Route::get('getBankPembulatan', 'App\Http\Controllers\Accounting\Piutang\BKMBKKPembulatanController@getBankPembulatan');
    Route::get('getJenisBankPembulatan/{idBank}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKPembulatanController@getJenisBankPembulatan');
    Route::get('getIDBKK/{idBank}/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKPembulatanController@getIDBKK');
    Route::get('getTabelTampilBKKPembulatan/{tanggalInputTampilBKK}/{tanggalInputTampilBKK2}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKPembulatanController@getTabelTampilBKKPembulatan');
    Route::post('insertUpdate', 'App\Http\Controllers\Accounting\Piutang\BKMBKKPembulatanController@insertUpdate');
    Route::get('getCetakBKMBKKPembulatan/{idBKKTampil}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKPembulatanController@getCetakBKMBKKPembulatan');

    Route::resource('MaintenanceBKMUntukDPPelunasan', BKMDPPelunasanController::class);
    Route::get('getcust/', 'App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController@getNamaCustomer');
    Route::get('getTabelPelunasanBKMDP/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController@getTabelDataPelunasan');
    Route::get('getidbkmBKMDP/{idBank}/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController@getUraianEnterBKM');
    Route::get('getTabelTampilBKMDP/{tanggalTampilBKM}/{tanggalTampilBKM2}', 'App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController@getTabelTampilBKM');
    Route::get('getTabelTampilBKKDP/{tanggalTampilBKK}/{tanggalTampilBKK2}', 'App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController@getTabelTampilBKK');
    Route::get('getidbkmBKMDP/{idBank}/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController@getUraianEnterBKM');
    Route::get('getIdPembayaran', 'App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController@getIdPembayaran');
    Route::get('getIdPelunasan', 'App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController@getIdPelunasan');
    Route::get('getidbkmBKKDP/{idBankBKK}/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\BKMDPPelunasanController@getUraianEnterBKK');

    Route::resource('MaintenanceBKMxBKKNotaKredit', BKMBKKNotaKreditController::class);
    Route::get('getmatauang', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getMataUang');
    Route::get('getDataNotaKredit', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getDataNotaKredit');
    // Route::get('getUraianEnterBKM/{idBank}/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getUraianEnterBKM');
    Route::get('getidBKKNota/{idBank}/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getUraianEnterBKK');
    Route::get('getTabelTampilBKKNota/{tanggalTampilBKK}/{tanggalTampilBKK2}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getTabelTampilBKK');
    Route::get('getTabelTampilBKMNota/{tanggalTampilBKM}/{tanggalTampilBKM2}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getTabelTampilBKM');
    Route::get('getIdPelunasanNota', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getIdPelunasan');
    Route::get('getIdPembayaranNota', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getIdPembayaran');
    Route::get('getCetakBKMBKKNotaKredit/{idBKMTampil}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getCetakBKMBKKNotaKredit');

    Route::resource('BKMLC', App\Http\Controllers\Accounting\Piutang\BKMLCController::class);
    Route::get('getListPelunasanDollar/{bulan}/{tahun}', 'App\Http\Controllers\Accounting\Piutang\BKMLCController@getListPelunasanDollar');

    Route::resource('BKMPengembalianKE', App\Http\Controllers\Accounting\Piutang\BKMPengembalianKEController::class);
    Route::get('getcustomer/', 'App\Http\Controllers\Accounting\Piutang\BKMPengembalianKEController@getNamaCustomer');
    Route::get('getjenispembayaran', 'App\Http\Controllers\Accounting\Piutang\BKMPengembalianKEController@getJenisPembayaran');
    Route::get('getidbkmke/{idBank}/{tanggalInput}', 'App\Http\Controllers\Accounting\Piutang\BKMPengembalianKEController@getUraianBKMEnter');
    Route::get('getidbkkke/{idBank}/{tanggalInput}', 'App\Http\Controllers\Accounting\Piutang\BKMPengembalianKEController@getUraianBKKEnter');
    Route::get('getTabelTampilBKMKE/{tanggalTampilBKM}/{tanggalTampilBKM2}', 'App\Http\Controllers\Accounting\Piutang\BKMPengembalianKEController@getTabelTampilBKM');
    Route::get('getTabelTampilBKKKE/{tanggalTampilBKK}/{tanggalTampilBKK2}', 'App\Http\Controllers\Accounting\Piutang\BKMPengembalianKEController@getTabelTampilBKK');
    Route::get('getIdPembayaranKE', 'App\Http\Controllers\Accounting\Piutang\BKMPengembalianKEController@getIdPembayaran');
    Route::get('getCetakPengembalianKE/{idBKMTampil}', 'App\Http\Controllers\Accounting\Piutang\BKMPengembalianKEController@getCetakPengembalianKE');

    Route::resource('MaintenanceUpdateKursBKM', UpdateKursBKMController::class);

    Route::resource('MaintenanceKodePerkiraanBKM', App\Http\Controllers\Accounting\Piutang\KodePerkiraanBKMController::class);
    Route::get('getIdBKMBatal5/{BlnThn}', 'App\Http\Controllers\Accounting\Piutang\KodePerkiraanBKMController@getIdBKM5');
    Route::get('getIdBKMBatal6/{BlnThn}', 'App\Http\Controllers\Accounting\Piutang\KodePerkiraanBKMController@getIdBKM6');
    Route::get('getlistrincian/{idBKM}', 'App\Http\Controllers\Accounting\Piutang\KodePerkiraanBKMController@getTabelRincian');

    Route::resource('MaintenanceInformasiBank', App\Http\Controllers\Accounting\Piutang\InformasiBank\MaintenanceInformasiBankController::class);
    Route::get('getTabelInformasiBank/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\InformasiBank\MaintenanceInformasiBankController@getTabelInfoBank');

    Route::resource('AnalisaInformasiBank', App\Http\Controllers\Accounting\Piutang\InformasiBank\AnalisaInformasiBankController::class);
    Route::get('getTabelAnalisis/{tanggal}/{tanggal2}/{radiogrup}', 'App\Http\Controllers\Accounting\Piutang\InformasiBank\AnalisaInformasiBankController@getTabelAnalisis');

    Route::resource('FakturUangMuka', App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController::class);
    Route::get('getNoPenagihan/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController@getNoPenagihan');
    Route::get('getJenisCustomer/{idJenisCustomer}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController@getJenisCustomer');
    Route::get('getAlamatCust/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController@getAlamatCust');
    Route::get('getNoSP/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController@getNomorSP');
    Route::get('getNomorPO/{noSP}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController@getNomorPO');
    Route::get('getUserPenagih', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController@getUserPenagih');
    Route::get('getJenisPajak', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController@getJenisPajak');
    Route::get('getDokumen/{kode}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController@getDokumen');
    Route::get('DataPenagihanF/{IdPenagihan}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\FakturUangMukaController@getDataPenagihan');

    Route::resource('PenagihanPenjualanLokal', App\Http\Controllers\Accounting\Piutang\PenjualanLokal\PenagihanPenjualanController::class);
    Route::get('getCustomerr', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\PenagihanPenjualanController@getCustomer');
    Route::get('getCustomer', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\PenagihanPenjualanController@getCustomerKoreksi');
    Route::get('getNoPenagihanUM/{noSP}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\PenagihanPenjualanController@getNoPenagihanUM');
    Route::get('getSuratJalan/{noSP}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\PenagihanPenjualanController@getSuratJalan');
    Route::get('getNoPenagihanPenjualan/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\PenagihanPenjualanController@getNoPenagihan');
    Route::get('DataPenagihanPenjualan/{IdPenagihan}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\PenagihanPenjualanController@getDataPenagihan');
    Route::get('LihatPenagihan/{idJenisPajak}/{IdPenagihan}', 'App\Http\Controllers\Accounting\Piutang\PenjualanLokal\PenagihanPenjualanController@LihatPenagihan');

    Route::resource('MaintenanceNotaPenjualanTunai', App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController::class);
    Route::get('getLihatPesanan/{noSP}', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getLihatPesanan');
    Route::get('getNotaJualTunai/{noSP}', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getNotaJualTunai');
    Route::get('getNotaJualTunai2/{noSP}', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getNotaJualTunai2');
    Route::get('getUserPenagihNota', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getUserPenagihNota');
    Route::get('getJenisPajakNota', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getJenisPajakNota');
    Route::get('getNoPenagihanUMNota/{noSP}', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getNoPenagihanUMNota');
    Route::get('getNoPenagihanNota', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getNoPenagihan');
    Route::get('getJenisCust/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getJenisCust');
    Route::get('getJnsCust/{idJenisCustomer}', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getJnsCust');
    Route::get('getLihatSP/{idNoPenagihan}', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getLihatSP');
    Route::get('getDataSP/{noSP}', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getDataSP');
    Route::get('getLihatPenagihan/{idNoPenagihan}', 'App\Http\Controllers\Accounting\Piutang\NotaPenjualanTunaiController@getLihatPenagihan');

    Route::resource('UpdateSuratJalanUntukJualTunai', App\Http\Controllers\Accounting\Piutang\UpdateSuratJalanController::class);
    Route::get('getTabelSuratJalan', 'App\Http\Controllers\Accounting\Piutang\UpdateSuratJalanController@getTabelSuratJalan');

    Route::resource('ACCPenagihanPenjualan', App\Http\Controllers\Accounting\Piutang\ACCPenagihanPenjualanController::class);
    Route::get('getDisplayHeader', 'App\Http\Controllers\Accounting\Piutang\ACCPenagihanPenjualanController@getDisplayHeader');
    Route::get('getDisplayDetail/{idPenagihan}', 'App\Http\Controllers\Accounting\Piutang\ACCPenagihanPenjualanController@getDisplayDetail');
    Route::get('getDisplaySuratJalan/{idPenagihan}', 'App\Http\Controllers\Accounting\Piutang\ACCPenagihanPenjualanController@getDisplaySuratJalan');
    Route::get('accCheckCtkSJ/{idPenagihan}', 'App\Http\Controllers\Accounting\Piutang\ACCPenagihanPenjualanController@accCheckCtkSJ');
    Route::get('accCheckCtkSP/{idPenagihan}', 'App\Http\Controllers\Accounting\Piutang\ACCPenagihanPenjualanController@accCheckCtkSP');

    Route::resource('StatusDokumenTagihan', App\Http\Controllers\Accounting\Piutang\StatusDokumenTagihanController::class);
    Route::get('getCust', 'App\Http\Controllers\Accounting\Piutang\StatusDokumenTagihanController@getCust');
    Route::get('getTabelStatusDokumen/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\StatusDokumenTagihanController@getTabelStatusDokumen');
    Route::get('getDataStatusDokumen', 'App\Http\Controllers\Accounting\Piutang\StatusDokumenTagihanController@getDataStatusDokumen');

    Route::resource('ACCPenagihanPenjualanEksport', App\Http\Controllers\Accounting\Piutang\ACCPenagihanPenjualanExportController::class);
    Route::get('getTabelPenagihanEx', 'App\Http\Controllers\Accounting\Piutang\ACCPenagihanPenjualanExportController@getTabelPenagihanEx');
    Route::get('getDetailPenagihanEx/{idPenagihan}', 'App\Http\Controllers\Accounting\Piutang\ACCPenagihanPenjualanExportController@getDetailPenagihanEx');

    Route::resource('PenagihanPenjualanEksport', App\Http\Controllers\Accounting\Piutang\PenagihanPenjualanExportController::class);
    Route::get('getCustomerEx', 'App\Http\Controllers\Accounting\Piutang\PenagihanPenjualanExportController@getCustomerEx');
    Route::get('getSuratJalanEx/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\PenagihanPenjualanExportController@getSuratJalanEx');

    Route::resource('MaintenancePelunasanPenjualan', App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController::class);
    Route::get('getCustIsi', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getCustIsi');
    Route::get('getCustKoreksi', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getCustKoreksi');
    Route::get('getJenisPembayaran', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getJenisPembayaran');
    Route::get('getReferensiBank/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getReferensiBank');
    Route::get('getDataRefBank/{idReferensi}', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getDataRefBank');
    Route::get('getListPenagihanSJ/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getListPenagihanSJ');
    Route::get('getListPelunasanTagihan/{noPen}', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getListPelunasanTagihan');
    Route::get('getKdPerkiraan', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getKdPerkiraan');
    Route::get('getListPelunasan/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getListPelunasan');
    Route::get('getDataPelunasanTagihan/{IdPelunasan}', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getDataPelunasanTagihan');
    Route::get('LihatDetailPelunasan/{IdPelunasan}', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@LihatDetailPelunasan');
    Route::get('getCekReferensiPelunasan/{IdPelunasan}', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getCekReferensiPelunasan');

    Route::resource('PelunasanPenjualanCashAdvance', App\Http\Controllers\Accounting\Piutang\PelunasanPenjualanCashAdvanceController::class);
    Route::get('getCustIsiCashAdvance', 'App\Http\Controllers\Accounting\Piutang\PelunasanPenjualanCashAdvanceController@getCustIsiCashAdvance');
    Route::get('getNoPelunasanCashAdvance/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\PelunasanPenjualanCashAdvanceController@getNoPelunasanCashAdvance');
    Route::get('LihatHeaderPelunasanCashAdvance/{noPelunasan}', 'App\Http\Controllers\Accounting\Piutang\PelunasanPenjualanCashAdvanceController@LihatHeaderPelunasanCashAdvance');
    Route::get('LihatDetailPelunasanCashAdvance/{noPelunasan}', 'App\Http\Controllers\Accounting\Piutang\PelunasanPenjualanCashAdvanceController@LihatDetailPelunasanCashAdvance');
    Route::get('getLihat_PenagihanCashAdvance/{noPen}', 'App\Http\Controllers\Accounting\Piutang\PelunasanPenjualanCashAdvanceController@getLihat_PenagihanCashAdvance');
    Route::get('getLihat_PenagihanCashAdvance2/{noPen}', 'App\Http\Controllers\Accounting\Piutang\PelunasanPenjualanCashAdvanceController@getLihat_PenagihanCashAdvance2');
    Route::get('getNoPenagihanCashAdvance/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\MaintenancePelunasanPenjualanController@getListPenagihanSJ');

    Route::resource('AnalisaStatusPelunasan', App\Http\Controllers\Accounting\Piutang\AnalisaStatusPenjualanController::class);
    Route::get('getDisplaySuratJalan/{tanggal}/{tanggal2}', 'App\Http\Controllers\Accounting\Piutang\AnalisaStatusPenjualanController@getDisplaySuratJalan');

    Route::resource('NotaKreditRetur', App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\NotaKreditReturController::class);
    Route::get('getCustNotaKredit', 'App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\NotaKreditReturController@getCustNotaKredit');
    Route::get('getListSJNotaKredit/{idCustomer}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\NotaKreditReturController@getListSJNotaKredit');
    Route::get('getLihat_PenagihanNotaKredit/{idCustomer}/{MIdRetur}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\NotaKreditReturController@getLihat_PenagihanNotaKredit');

    Route::resource('PotHarga', App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\PotHargaController::class);
    Route::resource('Free', App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\FreeController::class);

    Route::resource('KelebihanBayarUntukJualTunai', App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\KelebihanBayarJualTunaiController::class); //Kode 9 SP
    Route::get('getCustKelebihanBayar', 'App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\KelebihanBayarJualTunaiController@getCustKelebihanBayar');
    Route::get('getListNotaKreditKelebihanBayar', 'App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\KelebihanBayarJualTunaiController@getListNotaKreditKelebihanBayar');

    Route::resource('SelisihTimbang', App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\SelisihTimbangController::class); //Kode 9 SP
    // Route::get('SelisihTimbang', 'App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\SelisihTimbangController@SelisihTimbang');

    Route::resource('ACCNotaKredit', App\Http\Controllers\Accounting\Piutang\ACCNotaKreditController::class);

    Route::get('getTabelHeaderACCNotaKredit', 'App\Http\Controllers\Accounting\Piutang\ACCNotaKreditController@getTabelHeaderACCNotaKredit');
    Route::get('getDetailHeaderACCNotaKredit/{idNotaKredit}', 'App\Http\Controllers\Accounting\Piutang\ACCNotaKreditController@getDetailHeaderACCNotaKredit');
    Route::get('getDetailHeaderACCNotaKredit2/{idNotaKredit}', 'App\Http\Controllers\Accounting\Piutang\ACCNotaKreditController@getDetailHeaderACCNotaKredit2');

    Route::resource('Pengajuan', App\Http\Controllers\Accounting\Piutang\MaintenanceBKKNotaKredit\PengajuanController::class); //sp bank gaada
    Route::get('loadDataNotaK', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKKNotaKredit\PengajuanController@loadDataNotaK');
    Route::get('getJenisBayarPenagajuan', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKKNotaKredit\PengajuanController@getJenisBayarPenagajuan');
    Route::get('getBankPengajuan', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKKNotaKredit\PengajuanController@getBankPengajuan');

    Route::resource('BKK', App\Http\Controllers\Accounting\TransBank\BKKController::class);
    Route::resource('BKM', App\Http\Controllers\Accounting\TransBank\BKMController::class);
    // Route::get('BKM', 'App\Http\Controllers\Accounting\TransBank\BKMController@BKM');

    // Route::get('CekNotadanFaktur', 'App\Http\Controllers\Accounting\Informasi\CekNotadanFakturController@CekNotadanFaktur');

    Route::resource('CetakNotaKredit', App\Http\Controllers\Accounting\Informasi\CetakNotaKreditController::class);
    Route::get('getListCetakNotaKredit/{tanggal}', 'App\Http\Controllers\Accounting\Informasi\CetakNotaKreditController@getListCetakNotaKredit');
    Route::get('getIdSuratJalanNotaKredit/{notaKredit}', 'App\Http\Controllers\Accounting\Informasi\CetakNotaKreditController@getIdSuratJalanNotaKredit');
    Route::get('getDisplayDetailNotaKredit/{notaKredit}', 'App\Http\Controllers\Accounting\Informasi\CetakNotaKreditController@getDisplayDetailNotaKredit');
    Route::get('getSFilter1/{notaKredit}', 'App\Http\Controllers\Accounting\Informasi\CetakNotaKreditController@getSFilter1');
    Route::get('getSFilter2/{notaKredit}', 'App\Http\Controllers\Accounting\Informasi\CetakNotaKreditController@getSFilter2');
    Route::get('getSFilter3/{notaKredit}', 'App\Http\Controllers\Accounting\Informasi\CetakNotaKreditController@getSFilter3');
    Route::get('getSFilter4/{notaKredit}', 'App\Http\Controllers\Accounting\Informasi\CetakNotaKreditController@getSFilter4');

    Route::resource('Soplang', App\Http\Controllers\Accounting\Informasi\SoplangController::class);

    Route::resource('RekapPiutang', App\Http\Controllers\Accounting\Informasi\RekapPiutangController::class);
    Route::get('getCekRekPiutang/{tglAkhirLaporan}', 'App\Http\Controllers\Accounting\Informasi\RekapPiutangController@getCekRekPiutang');

    Route::resource('KartuHutang', App\Http\Controllers\Accounting\Informasi\KartuHutangController::class);
    Route::get('KartuHutang', 'App\Http\Controllers\Accounting\Informasi\KartuHutangController@KartuHutang');

    Route::resource('CetakNotaDanFaktur', CetakNotaDanFakturController::class);
    Route::resource('CetakNotaKredit', CetakNotaKreditController::class);
    #endregion

    #region Multiple Program PermohonanKonversiBarcodeJBBPotongController
    Route::get('KonversiRollBarcode/getDataPermohonan/{id}', [App\Http\Controllers\MultipleProgram\KonversiRollBarcodeController::class, 'getDataPermohonan']);
    Route::resource('KonversiRollBarcode', App\Http\Controllers\MultipleProgram\KonversiRollBarcodeController::class)->except(['create']);
    Route::get('KonversiSetengahJadi/getDataPermohonan/{id}', [App\Http\Controllers\MultipleProgram\KonversiSetengahJadiController::class, 'getDataPermohonan']);
    Route::resource('KonversiSetengahJadi', App\Http\Controllers\MultipleProgram\KonversiSetengahJadiController::class);
    #endregion

    #region Circular B
    Route::get('CircularB', 'App\Http\Controllers\HomeController@CircularB');
    Route::resource('HapusHistoryB', App\Http\Controllers\CircularB\HapusHistoryB::class);
    Route::resource('TransferHasilMeterB', App\Http\Controllers\CircularB\TransferHasilMeterBController::class);
    Route::resource('MaintenanceJamGangguanB', App\Http\Controllers\CircularB\MaintenanceJamGangguanBController::class);
    Route::resource('GantiRPMShutleB', App\Http\Controllers\CircularB\GantiRPMShutleBController::class);
    Route::resource('GantiNamaKaryawanB', App\Http\Controllers\CircularB\GantiNamaKaryawanBController::class);
    Route::resource('GantiIdOrderB', App\Http\Controllers\CircularB\GantiIdOrderBController::class);
    Route::resource('HapusKegiatanMesinB', App\Http\Controllers\CircularB\HapusKegiatanMesinBController::class);
    Route::resource('JamKerjaB', App\Http\Controllers\CircularB\JamKerjaBController::class);
    Route::resource('HistorySalahB', App\Http\Controllers\CircularB\HistorySalahBController::class);
    Route::resource('ProsesAfalanB', App\Http\Controllers\CircularB\ProsesAfalanBController::class);
    Route::resource('AfalanKarungB', App\Http\Controllers\CircularB\AfalanKarungBController::class);

    Route::get('/informasiB/{form_name}', [App\Http\Controllers\CircularB\InformasiCircularBController::class, 'index'])->name('informasiB.index');
    Route::get('/informasiB/show/{id}', [App\Http\Controllers\CircularB\InformasiCircularBController::class, 'show'])->name('informasiB.show');
    Route::get('/sp-informasiB/{sp_str}/{sp_data?}', [App\Http\Controllers\CircularB\InformasiCircularBController::class, 'spInformasi']);
    Route::post('/data-table/get-history-cirB', [App\Http\Controllers\CircularB\InformasiCircularBController::class, 'getLaporanHistory']);
    Route::resource('HasilMeterB', App\Http\Controllers\Circular\HasilMeterController::class);
    Route::resource('JamPanenB', App\Http\Controllers\CircularB\JamPanenBController::class);
    Route::resource('EffisiensiB', App\Http\Controllers\CircularB\EffisiensiBController::class);
    Route::resource('EffRataPeriodeB', App\Http\Controllers\CircularB\EffRataPeriodeBController::class);
    Route::get('/getMesinSelectCirB/{idTypeMesin}', [App\Http\Controllers\CircularB\EffRataPeriodeBController::class, 'getMesinSelect']);
    Route::resource('PenyelesaianMesinB', App\Http\Controllers\CircularB\PenyelesaianMesinBController::class);

    Route::get('/masterB/{form_name}', [App\Http\Controllers\CircularB\MasterCircularGedungBController::class, 'index'])->name('masterB.index');
    Route::post('/proses-mesinB', [App\Http\Controllers\CircularB\MasterCircularGedungBController::class, 'prosesMesin']);
    Route::get('/sp-mesinB/{sp_str}/{sp_data?}', [App\Http\Controllers\CircularB\MasterCircularGedungBController::class, 'spMesin']);
    Route::resource('MaintenanceJenisGangguanB', App\Http\Controllers\CircularB\MaintenanceJenisGangguanController::class);

    Route::get('/orderB/{form_name}', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'index'])->name('orderB.index');
    Route::get('/orderB/show/{id}', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'show'])->name('orderB.show');
    Route::post('/orderB/store', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'store'])->name('orderB.store');
    Route::post('/proses-orderB', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'prosesOrder']);
    Route::get('/sp-orderB/{sp_str}/{sp_data?}', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'spOrder']);

    //Form Kegiatan Mesin
    Route::get('/paginationB/get-mesin-order', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'getMesinOrder']);
    Route::get('/paginationB/get-pegawai', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'getDaftarPegawai']);
    Route::get('/paginationB/get-log-mesin', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'getLogMesin']);

    //Form Order Master
    Route::get('/paginationB/get-id-order', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'getIdOrder']); // juga dipakai pada formOrderStop
    Route::get('/paginationB/get-barang', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'getBarang']);
    Route::get('/paginationB/get-benang-warp', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'getBenangWarp']);
    Route::get('/paginationB/get-benang-strip', [App\Http\Controllers\CircularB\OrderCircularGedungBController::class, 'getBenangStrip']);

    Route::resource('HasilMeterB', App\Http\Controllers\CircularB\HasilMeterBController::class);
    #endregion

    #region Circular D
    Route::get('CircularD', 'App\Http\Controllers\HomeController@CircularD');

    Route::get('/masterD/{form_name}', [App\Http\Controllers\CircularD\MasterCircularGedungDController::class, 'index'])->name('masterD.index');
    Route::post('/proses-mesinD', [App\Http\Controllers\CircularD\MasterCircularGedungDController::class, 'prosesMesin']);
    Route::get('/sp-mesinD/{sp_str}/{sp_data?}', [App\Http\Controllers\CircularD\MasterCircularGedungDController::class, 'spMesin']);
    Route::resource('MaintenanceJenisGangguanD', App\Http\Controllers\CircularD\MaintenanceJenisGangguanDController::class);
    Route::resource('ProsesAfalanD', App\Http\Controllers\CircularD\ProsesAfalanDController::class);
    Route::resource('AfalanKarungD', App\Http\Controllers\CircularD\AfalanKarungDController::class);
    Route::resource('EffRataPeriodeD', App\Http\Controllers\CircularD\EffRataPeriodeDController::class);
    Route::get('/getMesinSelectCirD/{idTypeMesin}', [App\Http\Controllers\CircularD\EffRataPeriodeDController::class, 'getMesinSelect']);
    Route::resource('MaintenanceJamGangguanD', App\Http\Controllers\CircularD\MaintenanceJamGangguanDController::class);
    Route::resource('TransferHasilMeterD', App\Http\Controllers\CircularD\TransferHasilMeterDController::class);

    Route::get('/informasiD/{form_name}', [App\Http\Controllers\CircularD\InformasiCircularDController::class, 'index'])->name('informasiD.index');
    Route::get('/informasiD/show/{id}', [App\Http\Controllers\CircularD\InformasiCircularDController::class, 'show'])->name('informasiD.show');
    Route::get('/sp-informasiD/{sp_str}/{sp_data?}', [App\Http\Controllers\CircularD\InformasiCircularDController::class, 'spInformasi']);
    Route::post('/data-table/get-history-cirD', [App\Http\Controllers\CircularD\InformasiCircularDController::class, 'getLaporanHistory']);
    Route::resource('JamPanenD', App\Http\Controllers\CircularD\JamPanenDController::class);
    Route::resource('EffisiensiD', App\Http\Controllers\CircularD\EffisiensiDController::class);
    Route::resource('PenyelesaianMesinD', App\Http\Controllers\CircularD\PenyelesaianMesinDController::class);

    Route::get('/orderD/{form_name}', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'index'])->name('orderD.index');
    Route::get('/orderD/show/{id}', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'show'])->name('orderD.show');
    Route::post('/orderD/store', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'store'])->name('orderD.store');
    Route::post('/proses-orderD', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'prosesOrder']);
    Route::get('/sp-orderD/{sp_str}/{sp_data?}', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'spOrder']);

    Route::resource('GantiIdOrderD', App\Http\Controllers\CircularD\GantiIdOrderDController::class);
    Route::resource('GantiNamaKaryawanD', App\Http\Controllers\CircularD\GantiNamaKaryawanDController::class);
    Route::resource('GantiRPMShutleD', App\Http\Controllers\CircularD\GantiRPMShutleDController::class);
    Route::resource('HapusHistoryD', App\Http\Controllers\CircularD\HapusHistoryDController::class);
    Route::resource('HapusKegiatanMesinD', App\Http\Controllers\CircularD\HapusKegiatanMesinDController::class);
    Route::resource('HistorySalahD', App\Http\Controllers\CircularD\HistorySalahDController::class);
    Route::resource('JamKerjaD', App\Http\Controllers\CircularD\JamKerjaDController::class);

    //Form Kegiatan Mesin
    Route::get('/paginationD/get-mesin-order', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'getMesinOrder']);
    Route::get('/paginationD/get-pegawai', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'getDaftarPegawai']);
    Route::get('/paginationD/get-log-mesin', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'getLogMesin']);

    //Form Order Master
    Route::get('/paginationD/get-id-order', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'getIdOrder']); // juga dipakai pada formOrderStop
    Route::get('/paginationD/get-barang', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'getBarang']);
    Route::get('/paginationD/get-benang-warp', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'getBenangWarp']);
    Route::get('/paginationD/get-benang-strip', [App\Http\Controllers\CircularD\OrderCircularGedungDController::class, 'getBenangStrip']);

    Route::resource('HasilMeterD', App\Http\Controllers\CircularD\HasilMeterDController::class);
    #endregion

    #region Circular M
    Route::get('CircularM', 'App\Http\Controllers\HomeController@CircularM');

    Route::get('/orderM/{form_name}', [App\Http\Controllers\CircularM\OrderCircularMlorahController::class, 'index'])->name('orderM.index');
    Route::get('/orderM/show/{id}', [App\Http\Controllers\CircularM\OrderCircularMlorahController::class, 'show'])->name('orderM.show');
    Route::post('/orderM/store', [App\Http\Controllers\CircularM\OrderCircularMlorahController::class, 'store'])->name('orderM.store');
    Route::post('/proses-orderM', [App\Http\Controllers\CircularM\OrderCircularMlorahController::class, 'prosesOrder']);
    Route::get('/sp-orderM/{sp_str}/{sp_data?}', [App\Http\Controllers\CircularM\OrderCircularMlorahController::class, 'spOrder']);

    Route::get('/paginationM/get-mesin-order', [App\Http\Controllers\CircularM\OrderCircularMlorahController::class, 'getMesinOrder']);
    Route::get('/paginationM/get-pegawai', [App\Http\Controllers\CircularM\OrderCircularMlorahController::class, 'getDaftarPegawai']);
    Route::get('/paginationM/get-log-mesin', [App\Http\Controllers\CircularM\OrderCircularMlorahController::class, 'getLogMesin']);

    Route::resource('HasilMeterM', App\Http\Controllers\CircularM\HasilMeterMController::class);
    #endregion

    #region Circular
    Route::get('Circular', 'App\Http\Controllers\HomeController@Circular');

    Route::resource('MaintenanceLogSparepartMesin', App\Http\Controllers\Circular\MaintenanceLogSparepartMesinController::class);
    Route::resource('MaintenanceAllJenisSparepart', App\Http\Controllers\Circular\MaintenanceAllJenisSparepartController::class);
    Route::resource('MaintenanceSparepartPerMesin', App\Http\Controllers\Circular\MaintenanceSparepartPerMesinController::class);
    Route::resource('HapusHistory', App\Http\Controllers\Circular\HapusHistoryController::class);
    Route::resource('GantiRPMShutle', App\Http\Controllers\Circular\GantiRPMShutleController::class);
    Route::resource('GantiNamaKaryawan', App\Http\Controllers\Circular\GantiNamaKaryawanController::class);
    Route::resource('GantiIdOrder', App\Http\Controllers\Circular\GantiIdOrderController::class);
    Route::resource('HapusKegiatanMesin', App\Http\Controllers\Circular\HapusKegiatanMesinController::class);
    Route::resource('JamKerja', App\Http\Controllers\Circular\JamKerjaController::class);
    Route::resource('HistorySalah', App\Http\Controllers\Circular\HistorySalahController::class);
    Route::resource('TransferHasilMeter', App\Http\Controllers\Circular\TransferHasilMeterController::class);
    Route::resource('MaintenanceJamGangguan', App\Http\Controllers\Circular\MaintenanceJamGangguanController::class);
    Route::resource('AfalanBenang', App\Http\Controllers\Circular\AfalanBenangController::class);
    Route::resource('ProsesAfalan', App\Http\Controllers\Circular\ProsesAfalanController::class);
    Route::resource('AfalanKarung', App\Http\Controllers\Circular\AfalanKarungController::class);
    Route::resource('MaintenancePGU', App\Http\Controllers\Circular\MaintenancePemeriksaanGantiUkuranController::class);
    Route::resource('ACCGantiUkuran', App\Http\Controllers\Circular\ACCGantiUkuranController::class);

    Route::resource('Effisiensi', App\Http\Controllers\Circular\EffisiensiController::class);
    Route::resource('EffRataPeriode', App\Http\Controllers\Circular\EffRataPeriodeController::class);
    Route::get('/getMesinSelectCir/{idTypeMesin}', [App\Http\Controllers\Circular\EffRataPeriodeController::class, 'getMesinSelect']);

    Route::get('/master/{form_name}', [MasterCircularController::class, 'index'])->name('master.index');
    Route::post('/proses-mesin', [MasterCircularController::class, 'prosesMesin']);
    Route::get('/sp-mesin/{sp_str}/{sp_data?}', [MasterCircularController::class, 'spMesin']);
    Route::resource('MaintenanceJenisGangguan', App\Http\Controllers\Circular\MaintenanceJenisGangguanController::class);

    Route::get('/order/{form_name}', [OrderCircularController::class, 'index'])->name('order.index');
    Route::get('/order/show/{id}', [OrderCircularController::class, 'show'])->name('order.show');
    Route::post('/order/store', [OrderCircularController::class, 'store'])->name('order.store');
    Route::post('/proses-order', [OrderCircularController::class, 'prosesOrder']);
    Route::get('/sp-order/{sp_str}/{sp_data?}', [OrderCircularController::class, 'spOrder']);

    Route::get('/proses/{form_name}', [ProsesCircularController::class, 'index'])->name('proses.index');
    Route::get('/sp-proses/{sp_str}/{sp_data?}', [ProsesCircularController::class, 'spProses']);
    Route::get('/proses/formHasilMeter', [ProsesCircularController::class, 'index'])->name('proses.formHasilMeter');

    Route::get('/informasi/{form_name}', [InformasiCircularController::class, 'index'])->name('informasi.index');
    Route::get('/informasi/show/{id}', [InformasiCircularController::class, 'show'])->name('informasi.show');
    Route::get('/sp-informasi/{sp_str}/{sp_data?}', [InformasiCircularController::class, 'spInformasi']);
    Route::resource('HasilMeter', App\Http\Controllers\Circular\HasilMeterController::class);
    Route::resource('JamPanen', App\Http\Controllers\Circular\JamPanenController::class);
    Route::resource('PenyelesaianMesin', App\Http\Controllers\Circular\PenyelesaianMesinController::class);

    //Form Order Aktif
    Route::get('getOrderBaruSelect/', 'App\Http\Controllers\Circular\OrderCircularController@getOrderBaruSelect');
    Route::get('/pagination/get-mesin-aktif', [OrderCircularController::class, 'getMesinAktif']);
    Route::get('/pagination/get-order-baru', [OrderCircularController::class, 'getOrderBaru']);
    Route::post('/data-table/get-order-barang', [OrderCircularController::class, 'getOrderBarang']);
    Route::post('/data-table/get-mesin-order-barang', [OrderCircularController::class, 'get_Mesin_Order_Barang']);

    //Form Order Master
    Route::get('/pagination/get-id-order', [OrderCircularController::class, 'getIdOrder']); // juga dipakai pada formOrderStop
    Route::get('/pagination/get-barang', [OrderCircularController::class, 'getBarang']);
    Route::get('/pagination/get-benang-warp', [OrderCircularController::class, 'getBenangWarp']);
    Route::get('/pagination/get-benang-strip', [OrderCircularController::class, 'getBenangStrip']);

    //Form Kegiatan Mesin
    Route::get('/pagination/get-mesin-order', [OrderCircularController::class, 'getMesinOrder']);
    Route::get('/pagination/get-pegawai', [OrderCircularController::class, 'getDaftarPegawai']);
    Route::get('/pagination/get-log-mesin', [OrderCircularController::class, 'getLogMesin']);

    //Form Transfer Hasil Meter
    // Route::post('/hasil-konversi', [ProsesController::class, 'hasilKonversi']);
    // Route::post('/data-table/get-hasil-meter', [ProsesController::class, 'getHasilMeter']);
    // Route::get('/pagination/get-sub-kelompok', [ProsesController::class, 'getSubKelompok']);

    Route::get('/sp-informasi/SP_1273_CIR_CEK_MesinTidakAktif/{tgl_awal}/{tgl_akhir}', [InformasiCircularController::class, 'getMesinTidakAktif']);
    Route::post('/data-table/get-history-cir', [InformasiCircularController::class, 'getLaporanHistory']);

    //Form Job Assignment
    Route::post('/data-table/get-pending-order', [ProsesCircularController::class, 'getPendingOrder']);
    Route::post('/data-table/get-order-history', [ProsesCircularController::class, 'getOrderHistory']);
    Route::post('/saw-order/get-avg-kecepatan-group', [ProsesCircularController::class, 'getKecepatanGroup']);
    Route::post('/saw-mesin/get-avg-kecepatan-mesin', [ProsesCircularController::class, 'getKecepatanMesin']);
    Route::post('/saw-mesin/get-umur-mesin', [ProsesCircularController::class, 'getUmurMesin']);

    Route::get('/print/surat-perintah-kerja', function () {
        return view('transaksi.printJobAssignment');
    });

    #region Inventory
    Route::get('Inventory', 'App\Http\Controllers\HomeController@Inventory');
    Route::resource('AccKeluarPenjualan', KeluarBarangUntukPenjualanController::class);
    Route::resource('AccKonversiBarang', AccKonversiBarangController::class);
    Route::resource('AccMhnMasukKeluar', AccMhnMasukKeluarController::class);
    Route::resource('AccMhnPenerima', AccMhnPenerimaController::class);
    Route::resource('AccPascaKirim', PengembalianPascaPenjualanController::class);
    Route::resource('AccPemberiBarang', AccPemberiBarangController::class);
    Route::resource('AccPenghangusanBarang', AccPenghangusanBarangController::class);
    Route::resource('AccPenyesuaianBarang', AccPenyesuaianBarangController::class);
    Route::resource('AccPermohonanHibah', AccHibahController::class);
    Route::resource('AccReturPenjualan', ReturPenjualanController::class);
    Route::resource('AccSatuDivisi', AccSatuDivisiController::class);
    Route::resource('CariKodeBarang', CariKodeBarangController::class);
    Route::resource('KartuStok', KartuStokController::class);
    Route::resource('KodePerkiraan', KodePerkiraanController::class);
    Route::resource('KonversiBarang', KonversiBarangController::class);
    Route::get('getObjekSelect/{divisi}', 'App\Http\Controllers\Inventory\Transaksi\Konversi\KonversiBarangController@getObjekSelect');
    Route::get('getKelompokUtamaSelect/{objek}', 'App\Http\Controllers\Inventory\Transaksi\Konversi\KonversiBarangController@getKelompokUtamaSelect');
    Route::get('getKelompokSelect/{kelompokUtama}', 'App\Http\Controllers\Inventory\Transaksi\Konversi\KonversiBarangController@getKelompokSelect');
    Route::get('getSubKelompokSelect/{kelompok}', 'App\Http\Controllers\Inventory\Transaksi\Konversi\KonversiBarangController@getSubKelompokSelect');
    Route::get('getIdTypeSelect/{subKelompok}', 'App\Http\Controllers\Inventory\Transaksi\Konversi\KonversiBarangController@getIdTypeSelect');
    Route::get('getTypeABMSelect/{subKelompok}', 'App\Http\Controllers\Inventory\Transaksi\Konversi\KonversiBarangController@getTypeABMSelect');
    Route::get('getTypeCIRSelect', 'App\Http\Controllers\Inventory\Transaksi\Konversi\KonversiBarangController@getTypeCIRSelect');
    Route::resource('LacakTransaksi', LacakTransaksiController::class);
    Route::resource('ListDetailTransaksi', ListDetailTransaksiController::class);
    Route::resource('MaintenanceObjek', MaintenanceObjekController::class);
    Route::resource('MaintenanceType', MaintenanceTypeController::class);
    Route::resource('MhnMasukKeluar', MhnMasukKeluarController::class);
    Route::resource('MhnPemberi', MhnPemberiController::class);
    Route::resource('MhnPenerima', MhnPenerimaController::class);
    Route::resource('PemakaianGelondongan', PemakaianGelondonganController::class);
    Route::resource('PemberiBarang', PemberiBarangController::class);
    Route::resource('PemberiBarangAss', PemberiBarangAssController::class);
    Route::resource('PenerimaHibah', PenerimaHibahController::class);
    Route::resource('PenghangusanBarang', PenghangusanBarangController::class);
    Route::resource('PenyesuaianBarang', PenyesuaianBarangController::class);
    Route::resource('PermohonanHibah', PermohonanHibahController::class);
    Route::resource('PermohonanPenerima', PermohonanPenerimaController::class);
    Route::resource('PermohonanPenerimaBenang', PermohonanPenerimaBenangController::class);
    Route::resource('PermohonanSatuDivisi', PermohonanSatuDivisiController::class);
    Route::resource('StokBarang', StokBarangController::class);
    Route::resource('TerimaBenangGedungD', TerimaBenangGedungDController::class);
    Route::resource('TerimaBenangTropodo', TerimaBenangTropodoController::class);
    Route::resource('TerimaPurchasing', TerimaPurchasingController::class);
    Route::get('/TerimaPurchasing/downloadPdf/{no_po}', [TerimaPurchasingController::class, 'downloadPdf'])->name('TerimaPurchasing.downloadPdf');
    Route::resource('TransaksiBulanan', TransaksiBulananController::class);
    Route::resource('TransaksiHarian', TransaksiHarianController::class);
    #endregion

    #region QC
    Route::get('QC', 'App\Http\Controllers\HomeController@QC');
    Route::resource('QCFitur', QCController::class);

    Route::resource('InputAfalanQC', QCInputAfalanController::class);
    Route::resource('KoreksiAfalan', QCKoreksiAfalanController::class);
    Route::resource('CircularTropodo', QCCircularTropodoController::class);
    Route::resource('CircularMojosari', QCCircularMojosariController::class);
    Route::resource('CircularMojosariD', App\Http\Controllers\QC\Circular\CircularMojosariD::class);
    Route::resource('ExtruderTropodo', QCExtruderTropodoController::class);
    Route::resource('ExtruderB', QCExtruderBController::class);
    Route::resource('ExtruderD', QCExtruderDController::class);
    Route::resource('CekKainCircular', App\Http\Controllers\QC\Circular\CekKainCircularController::class);
    Route::resource('GelondonganCircular', App\Http\Controllers\QC\Circular\GelondonganCircularController::class);
    Route::resource('CekGantiUkuranCL', App\Http\Controllers\QC\Circular\CekGantiUkuranCLController::class);
    Route::resource('PemberhentianMesinCL', App\Http\Controllers\QC\Circular\PemberhentianMesinCLController::class);
    Route::resource('ACCCekGantiUkuranCL', App\Http\Controllers\QC\Circular\ACCCekGantiUkuranCLController::class);
    Route::resource('CekLogCircular', App\Http\Controllers\QC\Circular\CekLogCircularController::class);
    Route::resource('VerifikasiSM', App\Http\Controllers\QC\Extruder\VerifikasiSMController::class);
    Route::resource('PengecekanMB', App\Http\Controllers\QC\Extruder\PengecekanMBController::class);
    Route::resource('BenangNG', App\Http\Controllers\QC\Extruder\BenangNGController::class);
    Route::resource('ACCVSM', App\Http\Controllers\QC\Extruder\ACCVSMController::class);

    Route::get('getMesinSelect/{idTypeMesin}', 'App\Http\Controllers\QC\Circular\CekKainCircularController@getMesinSelect');

    #region Guard
    Route::get('Guard', 'App\Http\Controllers\HomeController@Guard');
    Route::resource('PemeriksaanBarang', App\Http\Controllers\Guard\Pemeriksaan\PemeriksaanBarangController::class);
    Route::resource('ACCGudangPB', App\Http\Controllers\Guard\Pemeriksaan\ACCGudangPBController::class);
    Route::resource('ViewPemeriksaanBarang', App\Http\Controllers\Guard\Pemeriksaan\ViewPemeriksaanBarangController::class);
    Route::resource('SJSudahKirimCustomer', App\Http\Controllers\Guard\Pemeriksaan\SJSudahKirimCustomerController::class);
    Route::get('PemeriksaanBarang/download/{id}', [App\Http\Controllers\Guard\Pemeriksaan\PemeriksaanBarangController::class, 'downloadPdf']);
    Route::resource('FormDaftarTamu', App\Http\Controllers\Guard\DaftarTamu\FormDaftarTamuController::class);
    Route::resource('ListDaftarTamu', App\Http\Controllers\Guard\DaftarTamu\ListDaftarTamuController::class);
    Route::get('/daftar-tamu/foto/{id}/{jenis}', [App\Http\Controllers\Guard\DaftarTamu\ListDaftarTamuController::class,'foto'])->name('daftar-tamu.foto');

    #region COA
    Route::get('COA', 'App\Http\Controllers\HomeController@COA');
    Route::resource('FrmInputFIBC', InputDetailController::class);
    Route::resource('FrmInputTest', InputTestController::class);
    Route::resource('FrmACCMng_FIBC', ACCQCManController::class);
    Route::resource('FrmACCFIBC', ACCQCSpvController::class);
    Route::resource('FrmPrintFIBC', FIBCPrintController::class);
    //tidak dipake
    Route::resource('FrmMasterPart', MasterPartController::class);
    Route::resource('FrmMasterMaterial', MasterMaterialController::class);
    Route::resource('FrmMasterType', MasterTypeController::class);
    Route::resource('FrmResult', ResultController::class);
    Route::resource('FrmPrintResult', PrintController::class);
    Route::resource('FrmACCResult', ACCController::class);

    #region ABM
    Route::get('ABM', 'App\Http\Controllers\HomeController@ABM')->name('ABM.Home');
    Route::resource('MaintenanceMesinABM', App\Http\Controllers\ABM\Master\MaintenanceMesinABMController::class);
    Route::resource('OrderKerjaYangAktifPadaMesin', App\Http\Controllers\ABM\Transaksi\OrderKerjaYangAktifPadaMesinABMController::class);
    Route::resource('MaintenanceOrderKerjaABM', App\Http\Controllers\ABM\Transaksi\MaintenanceOrderKerjaABMController::class);
    Route::resource('KegiatanMesinRTRPerHariABM', App\Http\Controllers\ABM\Transaksi\KegiatanMesinRTRPerHariABMController::class);
    Route::resource('KegiatanMesinMPJPerHariABM', App\Http\Controllers\ABM\Transaksi\KegiatanMesinMPJPerHariABMController::class);
    // Route::resource('ScheduleBarcodeABM', App\Http\Controllers\ABM\Barcode\ScheduleBarcodeABMController::class);
    Route::resource('RekapHarianABM', App\Http\Controllers\ABM\Report\RekapHarianABMController::class);
    Route::resource('LaporanPotongJahitABM', App\Http\Controllers\ABM\Report\LaporanPotongJahitABMController::class);
    Route::resource('KonversiPotongJahitABM', App\Http\Controllers\ABM\Konversi\KonversiPotongJahitABMController::class);
    Route::resource('KonversiPrintingABM', App\Http\Controllers\ABM\Konversi\KonversiPrintingABMController::class);
    Route::resource('KonversiBalikLami', App\Http\Controllers\ABM\Konversi\KonversiBalikLamiController::class);
    #endregion

    #region PDAM
    Route::get('PDAM', 'App\Http\Controllers\HomeController@PDAM')->name('PDAM.Home');
    Route::resource('InputPDAM', App\Http\Controllers\PDAM\InputPDAMController::class);
    Route::resource('InputSumberAir', App\Http\Controllers\PDAM\InputSumberAirController::class);
    #endregion

    #region Kencana Beli
    Route::get('Kencana', 'App\Http\Controllers\HomeController@Kencana')->name('Kencana.Home');
    Route::put('/Kencana/BttbPembelian/updateFlag', [App\Http\Controllers\Kencana\BttbPembelianController::class, 'updateFlag']);
    Route::resource('Kencana/PermohonanPembelian', App\Http\Controllers\Kencana\PermohonanPembelianController::class);
    Route::get('/Kencana/AccPermohonan/dokumentasi/{noTrans}', [App\Http\Controllers\Kencana\AccPermohonanController::class, 'downloadDokumentasi'])->name('AccPermohonan.downloadDokumentasi');
    Route::resource('Kencana/AccPermohonan', App\Http\Controllers\Kencana\AccPermohonanController::class);
    Route::get('/Kencana/AccPembelian/dokumentasi/{noTrans}', [App\Http\Controllers\Kencana\AccPembelianController::class, 'downloadDokumentasi'])->name('AccPembelian.downloadDokumentasi');
    Route::resource('Kencana/AccPembelian', App\Http\Controllers\Kencana\AccPembelianController::class);
    Route::get('/Kencana/SppbPembelian/print', [App\Http\Controllers\Kencana\SppbPembelianController::class, 'print']);
    Route::post('/Kencana/SppbPembelian/sendEmailSupplier', [App\Http\Controllers\Kencana\SppbPembelianController::class, 'sendEmailSupplier'])->name('SppbPembelian.sendEmailSupplier');
    Route::resource('Kencana/SppbPembelian', App\Http\Controllers\Kencana\SppbPembelianController::class);
    Route::resource('Kencana/BttbPembelian', App\Http\Controllers\Kencana\BttbPembelianController::class);
    Route::get('Kencana/TransferBarang/action/{action}', [App\Http\Controllers\Kencana\TransferBarangController::class, 'show'])->name('Kencana.TransferBarang.action');
    Route::resource('Kencana/TransferBarang', App\Http\Controllers\Kencana\TransferBarangController::class);
    Route::get('/Kencana/FinalApproveKencana/dokumentasi/{noTrans}', [App\Http\Controllers\Kencana\FinalApproveKencanaController::class, 'downloadDokumentasi'])->name('FinalApprove.downloadDokumentasi');
    Route::resource('Kencana/FinalApprove', App\Http\Controllers\Kencana\FinalApproveKencanaController::class);
    Route::get('/Kencana/CetakPembelian/print', [App\Http\Controllers\Kencana\CetakPembelianKencanaController::class, 'print'])->name('Kencana.CetakPembelian.print');
    Route::post('/Kencana/CetakPembelian/sendEmailSupplier', [App\Http\Controllers\Kencana\CetakPembelianKencanaController::class, 'sendEmailSupplier'])->name('Kencana.CetakPembelian.sendEmailSupplier');
    Route::get('/Kencana/CetakPembelian/getData', [App\Http\Controllers\Kencana\CetakPembelianKencanaController::class, 'getData'])->name('Kencana.CetakPembelian.getData');
    Route::resource('Kencana/Cetak', App\Http\Controllers\Kencana\CetakPembelianKencanaController::class);
    Route::resource('Kencana/Supplier', App\Http\Controllers\Kencana\SupplierKencanaController::class);


    #region Kencana Sales
    Route::resource('Kencana/Billing', App\Http\Controllers\Kencana\BillingKencanaController::class)->names('Kencana.Billing');
    Route::resource('Kencana/Customer', App\Http\Controllers\Kencana\CustomerKencanaController::class)->names('Kencana.Customer');
    Route::resource('Kencana/Expeditor', App\Http\Controllers\Kencana\ExpeditorKencanaController::class)->names('Kencana.Expeditor');
    Route::resource('Kencana/DaftarHarga', App\Http\Controllers\Kencana\DaftarHargaKencanaController::class)->names('Kencana.DaftarHarga');
    Route::post('/Kencana/DeliveryOrder/{id}', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@destroy')->name('deliveryorder.destroy');
    Route::post('/Kencana/DeliveryOrder/{id}/up', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@update')->name('deliveryorder.update');
    Route::get('/Kencana/options/nomorsp/{customer}', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@getSuratPesanan');
    Route::get('/Kencana/options/id_pesanan/{nomor_sp}', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@getIdPesanan');
    Route::get('/Kencana/options/barang/{id_pesanan}', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@getBarang');
    Route::get('/Kencana/options/kelompokutama/{kodeBarang}', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@getKelompokUtama');
    Route::get('/Kencana/options/kelompok/{kelompokUtama}/{kodeBarang}', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@getKelompok');
    Route::get('/Kencana/options/subkelompok/{kelompokUtama}/{kodeBarang}', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@getSubKelompok');
    Route::get('/Kencana/options/saldo/{subKelompok}/{kodeBarang}', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@getSaldo');
    Route::get('/Kencana/options/nomorDO', 'App\Http\Controllers\Kencana\DeliveryOrderKencanaController@getNomorDeliveryOrder');
    Route::resource('Kencana/DeliveryOrder', App\Http\Controllers\Kencana\DeliveryOrderKencanaController::class);
    Route::post('/Kencana/DeliveryOrderManager/up', 'App\Http\Controllers\Kencana\DeliveryOrderManagerKencanaController@update')->name('deliveryordermanager.update');
    Route::get('/Kencana/DeliveryOrderManager/BatalDo/index', 'App\Http\Controllers\Kencana\DeliveryOrderManagerKencanaController@indexDestroy')->name('deliveryordermanager.destroy');
    Route::post('/Kencana/DeliveryOrderManager/destroy', 'App\Http\Controllers\Kencana\DeliveryOrderManagerKencanaController@destroy');
    Route::resource('Kencana/DeliveryOrderManager', App\Http\Controllers\Kencana\DeliveryOrderManagerKencanaController::class);
    Route::get('/Kencana/dosudahacc/{tanggal}', 'App\Http\Controllers\Kencana\CetakDOKencanaController@getDeliveryOrderSudahACC');
    Route::get('/Kencana/dobelumacc/{tanggal}', 'App\Http\Controllers\Kencana\CetakDOKencanaController@getDeliveryOrderBelumACC');
    Route::get('/Kencana/doall/{tanggal}', [App\Http\Controllers\Kencana\CetakDOKencanaController::class, 'getDeliveryOrderAll']);
    Route::resource('Kencana/CetakDO', App\Http\Controllers\Kencana\CetakDOKencanaController::class);
    Route::get('/Kencana/SuratPesanan/{id}/show', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@show')->name('suratpesanan.show');
    Route::post('/Kencana/SuratPesanan/{id}/up', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@update')->name('suratpesanan.update');
    Route::get('/Kencana/editSP/{id}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@edit')->name('suratpesanan.edit');
    Route::get('/Kencana/SuratPesanan/createRobby', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@createRobby');
    Route::post('/Kencana/SuratPesanan/{id}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@destroy')->name('suratpesanan.destroy');
    Route::get('Kencana/options/kategori/{kategoriUtama}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@getKategori');
    Route::get('Kencana/options/subKategori/{kategori}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@getSubKategori');
    Route::get('Kencana/options/namaBarang/{subKategori}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@getNamaBarang');
    Route::get('Kencana/options/namaBarangExport/{subKategori}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@getNamaBarangExport');
    Route::get('Kencana/satuan/{kode_barang}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@getSatuanBarang');
    Route::get('Kencana/satuan1/{kode_barang}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@getSatuanBarang1');
    Route::get('Kencana/displaybarang/{kode_barang}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@getDisplayBarang');
    Route::get('Kencana/saldoinventory/{kode_barang}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@getSaldoInventory');
    Route::get('Kencana/beratstandard/{kode_barang}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@getBeratStandard');
    Route::get('Kencana/deletedetail/{id_pesanan}', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@deleteDetailPesanan');
    Route::post('/Kencana/splokal', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@splokal')->name('splokal');
    Route::post('/Kencana/penyesuaiansp/koreksi', 'App\Http\Controllers\Kencana\SuratPesananKencanaController@update')->name('suratpesanan.koreksi');
    Route::resource('Kencana/SuratPesanan', App\Http\Controllers\Kencana\SuratPesananKencanaController::class);
    Route::post('/Kencana/SuratPesananManager/{id}/up', 'App\Http\Controllers\Kencana\SuratPesananManagerKencanaController@update')->name('suratpesananmanager.update');
    Route::post('/Kencana/SuratPesananManager/{id}/del', 'App\Http\Controllers\Kencana\SuratPesananManagerKencanaController@destroy')->name('suratpesananmanager.destroy');
    Route::post('/Kencana/SuratPesananManager/upall', 'App\Http\Controllers\Kencana\SuratPesananManagerKencanaController@updateAll');
    Route::get('/Kencana/SuratPesananManager/penyesuaian/suratpesanan', 'App\Http\Controllers\Kencana\SuratPesananManagerKencanaController@penyesuaian');
    Route::get('/Kencana/penyesuaian/{suratPesanan}', 'App\Http\Controllers\Kencana\SuratPesananManagerKencanaController@getPenyesuaianSP');
    Route::post('/Kencana/penyesuaiansp/koreksi-manager', 'App\Http\Controllers\Kencana\SuratPesananManagerKencanaController@koreksiPenyesuaianSPManager')->name('suratpesananmanager.koreksi');
    Route::post('/Kencana/penyesuaiansp/batalsp', 'App\Http\Controllers\Kencana\SuratPesananManagerKencanaController@batalspPenyesuaianSP');
    Route::post('/Kencana/batalsplokal/{nosp}', 'App\Http\Controllers\Kencana\SuratPesananManagerKencanaController@batalspPenyesuaianSP');
    Route::post('/Kencana/SuratPesananManager/upPenyesuaian', 'App\Http\Controllers\Kencana\SuratPesananManagerKencanaController@updatePenyesuaian');
    Route::resource('Kencana/SuratPesananManager', App\Http\Controllers\Kencana\SuratPesananManagerKencanaController::class);
    Route::resource('Kencana/SuratPesananDirektur', App\Http\Controllers\Kencana\SuratPesananDirekturKencanaController::class);
    Route::get('/Kencana/CetakSP', 'App\Http\Controllers\Kencana\CetakSPKencanaController@index')->name('kencana.cetaksp');
    Route::get('/Kencana/viewprint/{nosp}', 'App\Http\Controllers\Kencana\CetakSPKencanaController@getViewPrint');
    Route::get('/Kencana/options/jenissp/{nosp}', 'App\Http\Controllers\Kencana\CetakSPKencanaController@getJenisSp');
    Route::get('/Kencana/nosp/{tanggal}', 'App\Http\Controllers\Kencana\CetakSPKencanaController@getSuratPesananSelect');
    Route::resource('Kencana/SuratJalan', App\Http\Controllers\Kencana\SuratJalanKencanaController::class);
    Route::post('/Kencana/SuratJalanManager/up', 'App\Http\Controllers\Kencana\SuratJalanManagerKencanaController@update')->name('suratjalanmanager.update');
    Route::get('/Kencana/options/suratpesanan/{customer}', 'App\Http\Controllers\Kencana\SuratJalanKencanaController@getSuratPesanan');
    Route::get('/Kencana/options/deliveryorder/{suratpesanan}', 'App\Http\Controllers\Kencana\SuratJalanKencanaController@getDeliveryOrder');
    Route::get('/Kencana/options/selecteddeliveryorder/{deliveryorder}', 'App\Http\Controllers\Kencana\SuratJalanKencanaController@getDataDeliveryOrder');
    Route::get('/Kencana/options/getdatadeliveryorder/{idtransaksi}', 'App\Http\Controllers\Kencana\SuratJalanKencanaController@getDetailDataDeliveryOrder');
    Route::get('/Kencana/options/editSJ/{id}', 'App\Http\Controllers\Kencana\SuratJalanKencanaController@getDetailSuratJalan');
    Route::get('/Kencana/options/nomorSJ', 'App\Http\Controllers\Kencana\SuratJalanKencanaController@getNomorSuratJalan');
    Route::get('/Kencana/options/loadliststokqtydo/{idtype}', 'App\Http\Controllers\Kencana\SuratJalanKencanaController@getDataListStokQtyDO');
    Route::get('/Kencana/options/loadlistjualqtydo/{idtransaksi}', 'App\Http\Controllers\Kencana\SuratJalanKencanaController@getDataListJualQtyDO');
    Route::get('/Kencana/options/qtyDO/{idtransaksi}', 'App\Http\Controllers\Kencana\SuratJalanKencanaController@getDataQtyDeliveryOrder');
    Route::resource('Kencana/SuratJalanManager', App\Http\Controllers\Kencana\SuratJalanManagerKencanaController::class);
    Route::resource('Kencana/BatalSJ', App\Http\Controllers\Kencana\BatalSuratJalanKencanaController::class);
    Route::get('/Kencana/cetak-sj/download-pdf/{no_sj}', [App\Http\Controllers\Kencana\CetakSJKencanaController::class, 'downloadPdf'])->name('cetaksj.download.pdf');
    Route::get('/Kencana/optionsCetakSuratJalan/{tanggal}', 'App\Http\Controllers\Kencana\CetakSJKencanaController@getSuratJalan');
    Route::get('/Kencana/cetakSuratJalanPPN/{tanggal}/{nosj}/{jenissj}', 'App\Http\Controllers\Kencana\CetakSJKencanaController@getDataCetakSuratJalan');
    Route::resource('Kencana/CetakSJ', App\Http\Controllers\Kencana\CetakSJKencanaController::class);
    Route::resource('Kencana/AccPenjualanTanpaBarcodeKencana', App\Http\Controllers\Kencana\AccPenjualanTanpaBarcodeKencanaController::class);

    #region Kencana Accounting
    Route::resource('Kencana/MaintenanceBank', App\Http\Controllers\Kencana\Accounting\MaintenanceBankKencanaController::class);
    Route::resource('Kencana/MaintenanceMataUang', App\Http\Controllers\Kencana\Accounting\MaintenanceMataUangKencanaController::class);
    Route::resource('Kencana/MaintenanceStatusSupplier', App\Http\Controllers\Kencana\Accounting\MaintenanceStatusSupplierKencanaController::class);
    // Hutang
    Route::resource('Kencana/MaintenancePenagihanKencana', App\Http\Controllers\Kencana\Accounting\MaintenancePenagihanKencanaController::class);
    Route::resource('Kencana/BatalPenagihanKencana', App\Http\Controllers\Kencana\Accounting\BatalPenagihanKencanaController::class);
    // Route::get('detailpenagihan/{idPenagihan}', 'App\Http\Controllers\Accounting\Hutang\BatalPenagihanController@getDataPenagihan');
    Route::resource('Kencana/ACCSerahTerimaPenagihanKencana', App\Http\Controllers\Kencana\Accounting\ACCSerahTerimaPenagihanKencanaController::class);
    Route::resource('Kencana/PenagihandiRETURKencana', App\Http\Controllers\Kencana\Accounting\PenagihandiRETURKencanaController::class);
    Route::resource('Kencana/PelunasanHutangKencana', App\Http\Controllers\Kencana\Accounting\PelunasanHutangKencanaController::class);
    Route::resource('Kencana/MaintenanceJurnalKencana', App\Http\Controllers\Kencana\Accounting\MaintenanceJurnalBeliKencanaController::class);
    Route::resource('Kencana/RekapHutangKencana', App\Http\Controllers\Kencana\Accounting\RekapHutangKencanaController::class);
    Route::resource('Kencana/PenyesuaianSaldoSupplierKencana', App\Http\Controllers\Kencana\Accounting\PenyesuaianSaldoSupplierKencanaController::class);
    Route::resource('Kencana/MaintenancePengajuanBKKKencana', App\Http\Controllers\Kencana\Accounting\PengajuanBKKKencanaController::class);
    Route::resource('Kencana/MaintenanceACCBKKKencana', App\Http\Controllers\Kencana\Accounting\ACCBKKKencanaController::class);
    Route::post('/Kencana/MaintenanceBKKKRR2Kencana/getGroupKencana', [App\Http\Controllers\Kencana\Accounting\MaintenanceBKKKencanaController::class, 'getGroupKencana']);
    Route::resource('Kencana/MaintenanceBKKKRR2Kencana', App\Http\Controllers\Kencana\Accounting\MaintenanceBKKKencanaController::class);
    Route::get('/Kencana/getBankKencanaSelectKencana', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKKKencanaController@getBankSelectKencana');
    Route::get('/Kencana/MaintenanceBKKKRR2PrintKencana', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKKKencanaController@printKencana');
    Route::resource('/Kencana/MaintenanceTTKRR1Kencana', App\Http\Controllers\Kencana\Accounting\MaintenanceTTKRR1KencanaController::class);
    Route::resource('/Kencana/MaintenanceACCBayarTTKRR1Kencana', App\Http\Controllers\Kencana\Accounting\MaintenanceACCBayarTTKRR1KencanaController::class);
    Route::get('/Kencana/getSupplierTTKRR1Kencana', 'App\Http\Controllers\Kencana\Accounting\MaintenanceTTKRR1KencanaController@getSupplierTTKRR1Kencana');
    Route::get('/Kencana/getTabelListDetailBrgKencana/{idSupplier}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceTTKRR1KencanaController@getTabelListDetailBrgKencana');
    Route::resource('/Kencana/MaintenanceBKKKRR1Kencana', App\Http\Controllers\Kencana\Accounting\MaintenanceBKKKRR1KencanaController::class);
    Route::resource('/Kencana/MaintenanceBKMKRR1Kencana', App\Http\Controllers\Kencana\Accounting\MaintenanceBKMKRR1KencanaController::class);
    Route::resource('/Kencana/KodePerkiraanBKKKencana', App\Http\Controllers\Kencana\Accounting\KodePerkiraanBKKKencanaController::class);
    Route::get('/Kencana/getIdBKKKdPrkKencana/{BlnThn}', 'App\Http\Controllers\Kencana\Accounting\KodePerkiraanBKKKencanaController@getIdBKKKdPrkKencana');
    Route::get('/Kencana/getIdBKKKdPrk2Kencana/{BlnThn}', 'App\Http\Controllers\Kencana\Accounting\KodePerkiraanBKKKencanaController@getIdBKKKdPrk2Kencana');
    Route::get('/Kencana/getTabelRincianBKKKencana/{idBKK}', 'App\Http\Controllers\Kencana\Accounting\KodePerkiraanBKKKencanaController@getTabelRincianBKKKencana');
    Route::resource('/Kencana/MaintenanceKursBKKKencana', App\Http\Controllers\Kencana\Accounting\MaintenanceKursBKKKencanaController::class);
    Route::resource('/Kencana/BatalBKKKencana', App\Http\Controllers\Kencana\Accounting\BatalBKKKencanaController::class);
    Route::get('/Kencana/getIdBKKBesarKencana/{bulanTahun}', 'App\Http\Controllers\Kencana\Accounting\BatalBKKKencanaController@getIdBKKBesarKencana');
    Route::get('/Kencana/getIdBKKKecilKencana/{bulanTahun}', 'App\Http\Controllers\Kencana\Accounting\BatalBKKKencanaController@getIdBKKKecilKencana');
    Route::get('/Kencana/getListBKKBtlBKKKencana/{idBKKSelect}', 'App\Http\Controllers\Kencana\Accounting\BatalBKKKencanaController@getListBKKBtlBKKKencana');
    Route::get('/Kencana/getCheckBtlBKKKencana/{idBKKSelect}', 'App\Http\Controllers\Kencana\Accounting\BatalBKKKencanaController@getCheckBtlBKKKencana');
    Route::resource('/Kencana/MaintenanceUraianBKKKencana', App\Http\Controllers\Kencana\Accounting\UraianBKKKencanaController::class);
    Route::get('/Kencana/getCheckBKKIdBKKKencana/{idBKK}', 'App\Http\Controllers\Kencana\Accounting\UraianBKKKencanaController@getCheckBKKIdBKKKencana');
    Route::get('/Kencana/getListBKKKencana/{idBKK}', 'App\Http\Controllers\Kencana\Accounting\UraianBKKKencanaController@getListBKKKencana');
    Route::get('/Kencana/getListBKKTotalIdBKKKencana/{idBKK}', 'App\Http\Controllers\Kencana\Accounting\UraianBKKKencanaController@getListBKKTotalIdBKKKencana');
    Route::resource('/Kencana/MaintenanceKursKencana', App\Http\Controllers\Kencana\Accounting\MaintenanceKursKencanaController::class);
    // Piutang
    Route::resource('/Kencana/MaintenanceBKMPenagihanKencana', App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController::class);
    Route::get('/Kencana/detailtabelpenagihanKencana/{bulan}/{tahun}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@getTabelPelunasanKencana');
    Route::get('/Kencana/detailbankKencana', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@getDataBankKencana');
    Route::get('/Kencana/tabeldetailpelunasanKencana/{idPelunasan}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@getTabelDetailPelunasanKencana');
    Route::get('/Kencana/detailkodeperkiraanKencana/{kode}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@getKodePerkiraanKencana');
    Route::get('/Kencana/tabelkuranglebihKencana/{idPelunasan}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@getTabelKurangLebihKencana');
    Route::get('/Kencana/getTabelTampilBKMPenagihanKencana/{tanggalInputTampil}/{tanggalInputTampil2}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@getTabelTampilBKMPenagihanKencana');
    Route::get('/Kencana/tabelbiayaKencana/{idPelunasan}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@getTabelBiayaKencana');
    Route::get('/Kencana/cekNoPelunasanBKMPenagihanKencana/{idPelunasan}/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@cekNoPelunasanBKMPenagihanKencana');
    Route::get('/Kencana/cekJumlahRincianBKMPenagihanKencana/{idPelunasan}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@cekJumlahRincianBKMPenagihanKencana');
    Route::post('/Kencana/insertUpdateBKMPenagihanKencana/groupbkm', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@insertUpdateBKMPenagihanKencana');
    Route::get('/Kencana/getCetakBKMNoPenagihanKencana/{idBKMInput}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@getCetakBKMNoPenagihanKencana');
    Route::get('/Kencana/getCetakBKMJumlahPelunasanKencana/{idBKMInput}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceBKMPenagihanKencanaController@getCetakBKMJumlahPelunasanKencana');
    // Route::get('prosesSisaPiutang/{idPelunasan}', 'App\Http\Controllers\Accounting\Piutang\MaintenanceBKMPenagihanController@prosesSisaPiutang');

    Route::resource('/Kencana/MaintenanceBKMNoPenagihanKencana', App\Http\Controllers\Kencana\Accounting\BKMNoPenagihanKencanaController::class);
    Route::get('/Kencana/detailcustomerKencana/{kode?}', 'App\Http\Controllers\Kencana\Accounting\BKMNoPenagihanKencanaController@getNamaCustomerKencana');
    Route::get('/Kencana/detailmatauangKencana/', 'App\Http\Controllers\Kencana\Accounting\BKMNoPenagihanKencanaController@getMataUangKencana');
    Route::get('/Kencana/detailbankKencana', 'App\Http\Controllers\Kencana\Accounting\BKMNoPenagihanKencanaController@getDataBankKencana');
    Route::get('/Kencana/jenispembayaranKencana', 'App\Http\Controllers\Kencana\Accounting\BKMNoPenagihanKencanaController@getJenisPembayaranKencana');
    Route::get('/Kencana/detailkodeperkiraanKencana/{kode}', 'App\Http\Controllers\Kencana\Accounting\BKMNoPenagihanKencanaController@getKodePerkiraanKencana');
    Route::get('/Kencana/detailjenisbankKencana/{idBank}', 'App\Http\Controllers\Kencana\Accounting\BKMNoPenagihanKencanaController@getJenisBankKencana');
    Route::get('/Kencana/getidbkmKencana/{idBank}/{tanggalInput}', 'App\Http\Controllers\Kencana\Accounting\BKMNoPenagihanKencanaController@getUraianEnterKencana');
    Route::get('/Kencana/tabeltampilbkmKencana/{tanggalInputTampil}/{tanggalInputTampil2}', 'App\Http\Controllers\Kencana\Accounting\BKMNoPenagihanKencanaController@getTabelTampilBKMKencana');
    //Route::get('BKMNoPenagihan', 'App\Http\Controllers\Accounting\Piutang\BKMNoPenagihanController@BKMNoPenagihan');

    Route::resource('/Kencana/CreateBKMKencana', App\Http\Controllers\Kencana\Accounting\CreateBKMKencanaController::class);
    Route::get('/Kencana/detailtabelpelunasan2Kencana/{bulan}/{tahun}', 'App\Http\Controllers\Kencana\Accounting\CreateBKMKencanaController@getTabelPelunasanKencana');
    Route::get('/Kencana/detailkodeperkiraanKencana/{kode}', 'App\Http\Controllers\Kencana\Accounting\CreateBKMKencanaController@getKodePerkiraanKencana');
    Route::get('/Kencana/detailjenisbankkKencana/{idBank}', 'App\Http\Controllers\Kencana\Accounting\CreateBKMKencanaController@getJenisBankKencana');
    Route::get('/Kencana/tabeltampilbkmKencana/{tanggalInputTampil}/{tanggalInputTampil2}', 'App\Http\Controllers\Kencana\Accounting\CreateBKMKencanaController@getTabelTampilBKMKencana');
    Route::get('/Kencana/getJenisBankCreateBKMKencana/{idBank}', 'App\Http\Controllers\Kencana\Accounting\CreateBKMKencanaController@getJenisBankCreateBKMKencana');
    Route::post('/Kencana/insertUpdateCreateBKMKencana', 'App\Http\Controllers\Kencana\Accounting\CreateBKMKencanaController@insertUpdateCreateBKMKencana');
    Route::post('/Kencana/insertUpdateCreateBKM2Kencana', 'App\Http\Controllers\Kencana\Accounting\CreateBKMKencanaController@insertUpdateCreateBKM2Kencana');
    Route::get('/Kencana/getCetakKencana/{idBKMInput}', 'App\Http\Controllers\Kencana\Accounting\CreateBKMKencanaController@getCetakKencana');

    Route::resource('/Kencana/UpdateDetailBKMKencana', App\Http\Controllers\Kencana\Accounting\UpdateDetailBKMKencanaController::class);
    Route::get('/Kencana/tabeldatapelunasanKencana/{bulan}/{tahun}', 'App\Http\Controllers\Kencana\Accounting\UpdateDetailBKMKencanaController@getTabelPelunasanKencana');
    Route::get('/Kencana/cektabelpelunasanKencana/{idPelunasan}', 'App\Http\Controllers\Kencana\Accounting\UpdateDetailBKMKencanaController@cekTabelPelunasanKencana');
    Route::get('/Kencana/tabeldetpelunasanKencana/{idPelunasan}', 'App\Http\Controllers\Kencana\Accounting\UpdateDetailBKMKencanaController@getTabelDetailPelunasanKencana');
    Route::get('/Kencana/tabeldetkuranglebihKencana/{idPelunasan}', 'App\Http\Controllers\Kencana\Accounting\UpdateDetailBKMKencanaController@getTabelKurangLebihKencana');
    Route::get('/Kencana/dettabelkuranglebihKencana/{idPelunasan}', 'App\Http\Controllers\Kencana\Accounting\UpdateDetailBKMKencanaController@getTabelKurangLebihKencana');
    Route::get('/Kencana/dettabelbiayaKencana/{idPelunasan}', 'App\Http\Controllers\Kencana\Accounting\UpdateDetailBKMKencanaController@getTabelBiayaKencana');
    Route::get('/Kencana/tabeltampilbkmcashadvKencana/{tanggalInputTampil}/{tanggalInputTampil2}', 'App\Http\Controllers\Kencana\Accounting\UpdateDetailBKMKencanaController@getTabelTampilBKMKencana');
    Route::get('/Kencana/getCetakUpdateDetailBKMKencana/{idBKMInput}', 'App\Http\Controllers\Kencana\Accounting\UpdateDetailBKMKencanaController@getCetakUpdateDetailBKMKencana');

    Route::resource('/Kencana/BKMTransistorisBankKencana', BKMTransistorisBankKencanaController::class);
    Route::resource('/Kencana/BKMLCKencana', App\Http\Controllers\Kencana\Accounting\BKMLCKencanaController::class);
    Route::get('/Kencana/getListPelunasanDollarKencana/{bulan}/{tahun}', 'App\Http\Controllers\Kencana\Accounting\BKMLCKencanaController@getListPelunasanDollarKencana');
    Route::resource('/Kencana/BatalBKMTransistorisKencana', BatalBKMTransistorisKencanaController::class);

    Route::resource('/Kencana/BKMxBKKPembulatanKencana', BKMBKKPembulatanKencanaController::class);
    Route::get('/Kencana/tabeldetailbkmbkkKencana/{bulan}/{tahun}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKPembulatanKencanaController@getTabelPelunasanKencana');
    Route::get('/Kencana/tabeldetbiayabkmbkkKencana/{idBKM}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKPembulatanKencanaController@getTabelDetailBiayaKencana');
    Route::get('/Kencana/getBankPembulatanKencana', 'App\Http\Controllers\Kencana\Accounting\BKMBKKPembulatanKencanaController@getBankPembulatanKencana');
    Route::get('/Kencana/getJenisBankPembulatanKencana/{idBank}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKPembulatanKencanaController@getJenisBankPembulatanKencana');
    Route::get('/Kencana/getIDBKKKencana/{idBank}/{tanggal}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKPembulatanKencanaController@getIDBKKKencana');
    Route::get('/Kencana/getTabelTampilBKKPembulatanKencana/{tanggalInputTampilBKK}/{tanggalInputTampilBKK2}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKPembulatanKencanaController@getTabelTampilBKKPembulatanKencana');
    Route::post('/Kencana/insertUpdateKencana', 'App\Http\Controllers\Kencana\Accounting\BKMBKKPembulatanKencanaController@insertUpdateKencana');
    Route::get('/Kencana/getCetakBKMBKKPembulatanKencana/{idBKKTampil}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKPembulatanKencanaController@getCetakBKMBKKPembulatanKencana');

    Route::resource('/Kencana/BKMUntukDPPelunasanKencana', BKMDPPelunasanKencanaController::class);
    Route::get('/Kencana/getcustKencana/', 'App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController@getNamaCustomerKencana');
    Route::get('/Kencana/getTabelPelunasanBKMDPKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController@getTabelDataPelunasanKencana');
    Route::get('/Kencana/getidbkmBKMDPKencana/{idBank}/{tanggal}', 'App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController@getUraianEnterBKMKencana');
    Route::get('/Kencana/getTabelTampilBKMDPKencana/{tanggalTampilBKM}/{tanggalTampilBKM2}', 'App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController@getTabelTampilBKMKencana');
    Route::get('/Kencana/getTabelTampilBKKDPKencana/{tanggalTampilBKK}/{tanggalTampilBKK2}', 'App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController@getTabelTampilBKKKencana');
    Route::get('/Kencana/getidbkmBKMDPKencana/{idBank}/{tanggal}', 'App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController@getUraianEnterBKMKencana');
    Route::get('/Kencana/getIdPembayaranKencana', 'App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController@getIdPembayaranKencana');
    Route::get('/Kencana/getIdPelunasanKencana', 'App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController@getIdPelunasanKencana');
    Route::get('/Kencana/getidbkmBKKDPKencana/{idBankBKK}/{tanggal}', 'App\Http\Controllers\Kencana\Accounting\BKMDPPelunasanKencanaController@getUraianEnterBKKKencana');

    Route::resource('/Kencana/BKMxBKKNotaKreditKencana', BKMBKKNotaKreditKencanaController::class);
    Route::get('/Kencana/getmatauangKencana', 'App\Http\Controllers\Kencana\Accounting\BKMBKKNotaKreditKencanaController@getMataUangKencana');
    Route::get('/Kencana/getDataNotaKreditKencana', 'App\Http\Controllers\Kencana\Accounting\BKMBKKNotaKreditKencanaController@getDataNotaKreditKencana');
    // Route::get('getUraianEnterBKM/{idBank}/{tanggal}', 'App\Http\Controllers\Accounting\Piutang\BKMBKKNotaKreditController@getUraianEnterBKM');
    Route::get('/Kencana/getidBKKNotaKencana/{idBank}/{tanggal}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKNotaKreditKencanaController@getUraianEnterBKKKencana');
    Route::get('/Kencana/getTabelTampilBKKNotaKencana/{tanggalTampilBKK}/{tanggalTampilBKK2}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKNotaKreditKencanaController@getTabelTampilBKKKencana');
    Route::get('/Kencana/getTabelTampilBKMNotaKencana/{tanggalTampilBKM}/{tanggalTampilBKM2}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKNotaKreditKencanaController@getTabelTampilBKMKencana');
    Route::get('/Kencana/getIdPelunasanNotaKencana', 'App\Http\Controllers\Kencana\Accounting\BKMBKKNotaKreditKencanaController@getIdPelunasanKencana');
    Route::get('/Kencana/getIdPembayaranNotaKencana', 'App\Http\Controllers\Kencana\Accounting\BKMBKKNotaKreditKencanaController@getIdPembayaranKencana');
    Route::get('/Kencana/getCetakBKMBKKNotaKreditKencana/{idBKMTampil}', 'App\Http\Controllers\Kencana\Accounting\BKMBKKNotaKreditKencanaController@getCetakBKMBKKNotaKreditKencana');

    Route::resource('/Kencana/UpdateKursBKMKencana', UpdateKursBKMKencanaController::class);

    Route::resource('/Kencana/KodePerkiraanBKMKencana', App\Http\Controllers\Kencana\Accounting\KodePerkiraanBKMKencanaController::class);
    Route::get('/Kencana/getIdBKMBatal5Kencana/{BlnThn}', 'App\Http\Controllers\Kencana\Accounting\KodePerkiraanBKMKencanaController@getIdBKM5Kencana');
    Route::get('/Kencana/getIdBKMBatal6Kencana/{BlnThn}', 'App\Http\Controllers\Kencana\Accounting\KodePerkiraanBKMKencanaController@getIdBKM6Kencana');
    Route::get('/Kencana/getlistrincianKencana/{idBKM}', 'App\Http\Controllers\Kencana\Accounting\KodePerkiraanBKMKencanaController@getTabelRincianKencana');

    Route::resource('/Kencana/MaintenanceInformasiBankKencana', App\Http\Controllers\Kencana\Accounting\MaintenanceInformasiBankKencanaController::class);
    Route::get('/Kencana/getTabelInformasiBankKencana/{tanggal}', 'App\Http\Controllers\Kencana\Accounting\MaintenanceInformasiBankKencanaController@getTabelInfoBankKencana');

    Route::resource('/Kencana/AnalisaInformasiBankKencana', App\Http\Controllers\Kencana\Accounting\AnalisaInformasiBankKencanaController::class);
    Route::get('/Kencana/getTabelAnalisisKencana/{tanggal}/{tanggal2}/{radiogrup}', 'App\Http\Controllers\Kencana\Accounting\AnalisaInformasiBankKencanaController@getTabelAnalisisKencana');

    Route::resource('/Kencana/FakturUangMukaKencana', App\Http\Controllers\Kencana\Accounting\FakturUangMukaKencanaController::class);
    Route::get('/Kencana/getNoPenagihanKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\FakturUangMukaController@getNoPenagihanKencana');
    Route::get('/Kencana/getJenisCustomerKencana/{idJenisCustomer}', 'App\Http\Controllers\Kencana\Accounting\FakturUangMukaController@getJenisCustomerKencana');
    Route::get('/Kencana/getAlamatCustKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\FakturUangMukaController@getAlamatCustKencana');
    Route::get('/Kencana/getNoSPKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\FakturUangMukaController@getNomorSPKencana');
    Route::get('/Kencana/getNomorPOKencana/{noSP}', 'App\Http\Controllers\Kencana\Accounting\FakturUangMukaController@getNomorPOKencana');
    Route::get('/Kencana/getUserPenagihKencana', 'App\Http\Controllers\Kencana\Accounting\FakturUangMukaController@getUserPenagihKencana');
    Route::get('/Kencana/getJenisPajakKencana', 'App\Http\Controllers\Kencana\Accounting\FakturUangMukaController@getJenisPajakKencana');
    Route::get('/Kencana/getDokumenKencana/{kode}', 'App\Http\Controllers\Kencana\Accounting\FakturUangMukaController@getDokumenKencana');
    Route::get('/Kencana/DataPenagihanFKencana/{IdPenagihan}', 'App\Http\Controllers\Kencana\Accounting\FakturUangMukaController@getDataPenagihanKencana');

    Route::resource('/Kencana/PenagihanPenjualanLokalKencana', App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanKencanaController::class);
    Route::get('/Kencana/getCustomerrKencana', 'App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanKencanaController@getCustomerKencana');
    Route::get('/Kencana/getCustomerKencana', 'App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanKencanaController@getCustomerKoreksiKencana');
    Route::get('/Kencana/getNoPenagihanUMKencana/{noSP}', 'App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanKencanaController@getNoPenagihanUMKencana');
    Route::get('/Kencana/getSuratJalanKencana/{noSP}', 'App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanKencanaController@getSuratJalanKencana');
    Route::get('/Kencana/getNoPenagihanPenjualanKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanKencanaController@getNoPenagihanKencana');
    Route::get('/Kencana/DataPenagihanPenjualanKencana/{IdPenagihan}', 'App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanKencanaController@getDataPenagihanKencana');
    Route::get('/Kencana/LihatPenagihanKencana/{idJenisPajak}/{IdPenagihan}', 'App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanKencanaController@LihatPenagihanKencana');

    Route::resource('/Kencana/NotaPenjualanTunaiKencana', App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController::class);
    Route::get('/Kencana/getLihatPesananKencana/{noSP}', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getLihatPesananKencana');
    Route::get('/Kencana/getNotaJualTunaiKencana/{noSP}', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getNotaJualTunaiKencana');
    Route::get('/Kencana/getNotaJualTunai2Kencana/{noSP}', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getNotaJualTunai2Kencana');
    Route::get('/Kencana/getUserPenagihNotaKencana', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getUserPenagihNotaKencana');
    Route::get('/Kencana/getJenisPajakNotaKencana', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getJenisPajakNotaKencana');
    Route::get('/Kencana/getNoPenagihanUMNotaKencana/{noSP}', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getNoPenagihanUMNotaKencana');
    Route::get('/Kencana/getNoPenagihanNotaKencana', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getNoPenagihanKencana');
    Route::get('/Kencana/getJenisCustKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getJenisCustKencana');
    Route::get('/Kencana/getJnsCustKencana/{idJenisCustomer}', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getJnsCustKencana');
    Route::get('/Kencana/getLihatSPKencana/{idNoPenagihan}', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getLihatSPKencana');
    Route::get('/Kencana/getDataSPKencana/{noSP}', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getDataSPKencana');
    Route::get('/Kencana/getLihatPenagihanKencana/{idNoPenagihan}', 'App\Http\Controllers\Kencana\Accounting\NotaPenjualanTunaiKencanaController@getLihatPenagihanKencana');

    Route::resource('/Kencana/UpdateSuratJalanUJTKencana', App\Http\Controllers\Kencana\Accounting\UpdateSuratJalanKencanaController::class);
    Route::get('/Kencana/getTabelSuratJalanKencana', 'App\Http\Controllers\Kencana\Accounting\UpdateSuratJalanKencanaController@getTabelSuratJalanKecana');

    Route::resource('/Kencana/ACCPenagihanPenjualanKencana', App\Http\Controllers\Kencana\Accounting\ACCPenagihanPenjualanKencanaController::class);
    Route::get('/Kencana/getDisplayHeaderKencana', 'App\Http\Controllers\Kencana\Accounting\ACCPenagihanPenjualanKencanaController@getDisplayHeaderKencana');
    Route::get('/Kencana/getDisplayDetailKencana/{idPenagihan}', 'App\Http\Controllers\Kencana\Accounting\ACCPenagihanPenjualanKencanaController@getDisplayDetailKencana');
    Route::get('/Kencana/getDisplaySuratJalanKencana/{idPenagihan}', 'App\Http\Controllers\Kencana\Accounting\ACCPenagihanPenjualanKencanaController@getDisplaySuratJalanKencana');
    Route::get('/Kencana/accCheckCtkSJKencana/{idPenagihan}', 'App\Http\Controllers\Kencana\Accounting\ACCPenagihanPenjualanKencanaController@accCheckCtkSJKencana');
    Route::get('/Kencana/accCheckCtkSPKencana/{idPenagihan}', 'App\Http\Controllers\Kencana\Accounting\ACCPenagihanPenjualanKencanaController@accCheckCtkSPKencana');

    Route::resource('/Kencana/StatusDokumenTagihanKencana', App\Http\Controllers\Kencana\Accounting\StatusDokumenTagihanKencanaController::class);
    Route::get('/Kencana/getCustKencana', 'App\Http\Controllers\Kencana\Accounting\StatusDokumenTagihanKencanaController@getCustKencana');
    Route::get('/Kencana/getTabelStatusDokumenKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\StatusDokumenTagihanKencanaController@getTabelStatusDokumenKencana');
    Route::get('/Kencana/getDataStatusDokumenKencana', 'App\Http\Controllers\Kencana\Accounting\StatusDokumenTagihanKencanaController@getDataStatusDokumenKencana');

    Route::resource('/Kencana/PenagihanPenjualanEksportKencana', App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanExportKencanaController::class);
    Route::get('/Kencana/getCustomerExKencana', 'App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanExportKencanaController@getCustomerExKencana');
    Route::get('/Kencana/getSuratJalanExKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\PenagihanPenjualanExportKencanaController@getSuratJalanExKencana');

    Route::resource('/Kencana/ACCPenagihanPenjualanEksporKCN', App\Http\Controllers\Kencana\Accounting\ACCPenagihanPenjualanExportKencanaController::class);
    Route::get('/Kencana/getTabelPenagihanExKencana', 'App\Http\Controllers\Kencana\Accounting\ACCPenagihanPenjualanExportKencanaController@getTabelPenagihanExKencana');
    Route::get('/Kencana/getDetailPenagihanExKencana/{idPenagihan}', 'App\Http\Controllers\Kencana\Accounting\ACCPenagihanPenjualanExportKencanaController@getDetailPenagihanExKencana');

    Route::resource('/Kencana/MaintenancePelunasanPenjualanKCN', App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController::class);
    Route::get('/Kencana/getCustIsiKencana', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getCustIsiKencana');
    Route::get('/Kencana/getCustKoreksiKencana', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getCustKoreksiKencana');
    Route::get('/Kencana/getJenisPembayaranKencana', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getJenisPembayaranKencana');
    Route::get('/Kencana/getReferensiBankKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getReferensiBankKencana');
    Route::get('/Kencana/getDataRefBankKencana/{idReferensi}', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getDataRefBankKencana');
    Route::get('/Kencana/getListPenagihanSJKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getListPenagihanSJKencana');
    Route::get('/Kencana/getListPelunasanTagihanKencana/{noPen}', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getListPelunasanTagihanKencana');
    Route::get('/Kencana/getKdPerkiraanKencana', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getKdPerkiraanKencana');
    Route::get('/Kencana/getListPelunasanKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getListPelunasanKencana');
    Route::get('/Kencana/getDataPelunasanTagihanKencana/{IdPelunasan}', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getDataPelunasanTagihanKencana');
    Route::get('/Kencana/LihatDetailPelunasanKencana/{IdPelunasan}', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@LihatDetailPelunasanKencana');
    Route::get('/Kencana/getCekReferensiPelunasanKencana/{IdPelunasan}', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getCekReferensiPelunasanKencana');

    Route::resource('/Kencana/PelunasanPenjualanCashAdvanceKCN', App\Http\Controllers\Kencana\Accounting\PelunasanPenjualanCashAdvanceKencanaController::class);
    Route::get('/Kencana/getCustIsiCashAdvanceKencana', 'App\Http\Controllers\Kencana\Accounting\PelunasanPenjualanCashAdvanceKencanaController@getCustIsiCashAdvanceKencana');
    Route::get('/Kencana/getNoPelunasanCashAdvanceKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\PelunasanPenjualanCashAdvanceKencanaController@getNoPelunasanCashAdvanceKencana');
    Route::get('/Kencana/LihatHeaderPelunasanCashAdvanceKencana/{noPelunasan}', 'App\Http\Controllers\Kencana\Accounting\PelunasanPenjualanCashAdvanceKencanaController@LihatHeaderPelunasanCashAdvanceKencana');
    Route::get('/Kencana/LihatDetailPelunasanCashAdvanceKencana/{noPelunasan}', 'App\Http\Controllers\Kencana\Accounting\PelunasanPenjualanCashAdvanceKencanaController@LihatDetailPelunasanCashAdvanceKencana');
    // Route::get('getLihat_PenagihanCashAdvance/{noPen}', 'App\Http\Controllers\Accounting\Piutang\PelunasanPenjualanCashAdvanceController@getLihat_PenagihanCashAdvance');
    // Route::get('getLihat_PenagihanCashAdvance2/{noPen}', 'App\Http\Controllers\Accounting\Piutang\PelunasanPenjualanCashAdvanceController@getLihat_PenagihanCashAdvance2');
    Route::get('/Kencana/getNoPenagihanCashAdvanceKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\MaintenancePelunasanPenjualanKencanaController@getListPenagihanSJKencana');

    Route::resource('/Kencana/AnalisaStatusPelunasanKCN', App\Http\Controllers\Kencana\Accounting\AnalisaStatusPenjualanKencanaController::class);
    Route::get('/KencanagetDisplaySuratJalanKencana/{tanggal}/{tanggal2}', 'App\Http\Controllers\Accounting\Piutang\AnalisaStatusPenjualanKencanaController@getDisplaySuratJalanKencana');

    Route::resource('/Kencana/NotaKreditReturKCN', App\Http\Controllers\Kencana\Accounting\NotaKreditReturKencanaController::class);
    Route::get('/Kencana/getCustNotaKreditKencana', 'App\Http\Controllers\Kencana\Accounting\NotaKreditReturKencanaController@getCustNotaKreditKencana');
    Route::get('/Kencana/getListSJNotaKreditKencana/{idCustomer}', 'App\Http\Controllers\Kencana\Accounting\NotaKreditReturKencanaController@getListSJNotaKreditKencana');
    Route::get('/Kencana/getLihat_PenagihanNotaKreditKencana/{idCustomer}/{MIdRetur}', 'App\Http\Controllers\Kencana\Accounting\NotaKreditReturKencanaController@getLihat_PenagihanNotaKreditKencana');

    Route::resource('/Kencana/PotHargaKCN', App\Http\Controllers\Kencana\Accounting\PotHargaKencanaController::class);
    Route::resource('/Kencana/FreeKCN', App\Http\Controllers\Kencana\Accounting\FreeKencanaController::class);

    Route::resource('/Kencana/KelebihanBayarUntukJualTunaiKCN', App\Http\Controllers\Kencana\Accounting\KelebihanBayarJualTunaiKencanaController::class); //Kode 9 SP
    Route::get('/Kencana/getCustKelebihanBayarKencana', 'App\Http\Controllers\Kencana\Accounting\KelebihanBayarJualTunaiKencanaController@getCustKelebihanBayarKencana');
    Route::get('/Kencana/getListNotaKreditKelebihanBayarKencana', 'App\Http\Controllers\Kencana\Accounting\KelebihanBayarJualTunaiKencanaController@getListNotaKreditKelebihanBayarKencana');

    Route::resource('/Kencana/SelisihTimbangKCN', App\Http\Controllers\Kencana\Accounting\SelisihTimbangKencanaController::class); //Kode 9 SP
    // Route::get('SelisihTimbang', 'App\Http\Controllers\Accounting\Piutang\MaintenanceNotaKredit\SelisihTimbangController@SelisihTimbang');

    Route::resource('/Kencana/ACCNotaKreditKCN', App\Http\Controllers\Kencana\Accounting\ACCNotaKreditKencanaController::class);
    Route::resource('/Kencana/FakturPajakPenjualanKCN', App\Http\Controllers\Kencana\Accounting\MaintenanceFakturPajakPenjualanKencanaController::class);
    Route::resource('/Kencana/PengajuanKCN', App\Http\Controllers\Kencana\Accounting\PengajuanKencanaController::class);

    Route::resource('/Kencana/BKKKencana', App\Http\Controllers\Kencana\Accounting\BKKKencanaController::class);
    Route::resource('/Kencana/BKMKencana', App\Http\Controllers\Kencana\Accounting\BKMKencanaController::class);

    Route::resource('/Kencana/CetakBKKKencana', App\Http\Controllers\Kencana\Accounting\CetakBKKKencanaController::class);
    Route::resource('/Kencana/CetakBKMKencana', App\Http\Controllers\Kencana\Accounting\CetakBKMKencanaController::class);
    Route::resource('/Kencana/CetakNotaFakturKencana', App\Http\Controllers\Kencana\Accounting\CetakNotaFakturKencanaController::class);

    Route::resource('/Kencana/CounterFakturPenagihanKencana', App\Http\Controllers\Kencana\Accounting\CounterFakturKencanaController::class);

    #region Kencana Inventory
    Route::resource('Kencana/TerimaBarangKencana', TerimaPurchasingKencanaController::class);
    Route::get('Kencana/TerimaBarangKencana/downloadPdf/{no_po}', [TerimaPurchasingKencanaController::class, 'downloadPdf'])->name('Kencana/TerimaBarangKencana.downloadPdf');
    Route::resource('Kencana/KonversiBarangKencana', KonversiBarangKencanaController::class);
    Route::get('getObjekSelectKCN/{divisi}', 'App\Http\Controllers\Kencana\Inventory\KonversiBarangKencanaController@getObjekSelectKCN');
    Route::get('getKelompokUtamaSelectKCN/{objek}', 'App\Http\Controllers\Kencana\Inventory\KonversiBarangKencanaController@getKelompokUtamaSelectKCN');
    Route::get('getKelompokSelectKCN/{kelompokUtama}', 'App\Http\Controllers\Kencana\Inventory\KonversiBarangKencanaController@getKelompokSelectKCN');
    Route::get('getSubKelompokSelectKCN/{kelompok}', 'App\Http\Controllers\Kencana\Inventory\KonversiBarangKencanaController@getSubKelompokSelectKCN');
    Route::get('getIdTypeSelectKCN/{subKelompok}', 'App\Http\Controllers\Kencana\Inventory\KonversiBarangKencanaController@getIdTypeSelectKCN');
    Route::get('getTypeABMSelectKCN/{subKelompok}', 'App\Http\Controllers\Kencana\Inventory\KonversiBarangKencanaController@getTypeABMSelectKCN');
    Route::get('getTypeCIRSelectKCN', 'App\Http\Controllers\Kencana\Inventory\KonversiBarangKencanaController@getTypeCIRSelectKCN');
    Route::resource('Kencana/AccKonversiBarangKencana', AccKonversiBarangKencanaController::class);
    Route::resource('Kencana/PenyesuaianBarangKencana', PenyesuaianBarangKencanaController::class);
    Route::resource('Kencana/PenghangusanBarangKencana', PenghangusanBarangKencanaController::class);
    Route::resource('Kencana/PermohonanSatuDivisiKencana', PermohonanSatuDivisiKencanaController::class);
    Route::resource('Kencana/AccSatuDivisiKencana', AccSatuDivisiKencanaController::class);
    Route::resource('Kencana/MhnPenerimaKencana', MhnPenerimaKencanaController::class);
    Route::resource('Kencana/AccMhnPenerimaKencana', AccMhnPenerimaKencanaController::class);
    Route::resource('Kencana/AccPemberiBarangKencana', AccPemberiBarangKencanaController::class);
    Route::resource('Kencana/PemberiBarangKencana', PemberiBarangKencanaController::class);
    Route::resource('Kencana/MhnPemberiKencana', MhnPemberiKencanaController::class);
    Route::resource('Kencana/PermohonanPenerimaKencana', PermohonanPenerimaKencanaController::class);
    Route::resource('Kencana/PermohonanPenerimaBenangKencana', PermohonanPenerimaBenangKencanaController::class);
    Route::resource('Kencana/KodePerkiraanKencana', KodePerkiraanKencanaController::class);
    Route::resource('Kencana/MaintenanceObjekKencana', MaintenanceObjekKencanaController::class);
    Route::resource('Kencana/MaintenanceTypeKencana', MaintenanceTypeKencanaController::class);
    Route::resource('Kencana/StokBarangKencana', StokBarangKencanaController::class);
    Route::resource('Kencana/CariKodeBarangKencana', CariKodeBarangKencanaController::class);
    Route::resource('Kencana/KartuStokKencana', KartuStokKencanaController::class);
    Route::resource('Kencana/ListDetailTransaksiKencana', ListDetailTransaksiKencanaController::class);
    Route::resource('Kencana/LacakTransaksiKencana', LacakTransaksiKencanaController::class);
    Route::resource('Kencana/TransaksiBulananKencana', TransaksiBulananKencanaController::class);
    Route::resource('Kencana/TransaksiHarianKencana', TransaksiHarianKencanaController::class);
    #endregion

    #region Company Profile
    Route::get('/company-profile', [HomeComProController::class, 'index'])
        ->name('company.profile');

    Route::get('/language/{locale}', function ($locale) {
        if (!in_array($locale, ['id', 'en'])) {
            abort(400);
        }

        Session::put('locale', $locale);

        return redirect()->back();
    })->name('language.switch');

    Route::get('/product/block-bottom', function () {
        return view('Product.blockBottom');
    })->name('product.blockBottom');

    Route::get('/product/block-fibc', function () {
        return view('Product.fibc');
    })->name('product.fibc');

    Route::get('/product/block-woven', function () {
        return view('Product.woven');
    })->name('product.woven');

    Route::view('/catalogue', 'Catalogue.indexCatalogue')
        ->name('catalogue.index');

    Route::view('/sertifikasi', 'Sertifikasi.indexSertifikasi')
        ->name('sertifikasi.index');
    #endregion
});
