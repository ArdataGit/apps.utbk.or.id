<?php







use Illuminate\Support\Facades\Route;



use App\Http\Controllers\PDFController;

use App\Http\Controllers\ProfilController;




use App\Http\Middleware\IsAdmin;



use App\Http\Middleware\IsAdminOrAff;



use App\Http\Middleware\IsUser;



use App\Http\Middleware\IsUserUmum;



use App\Http\Middleware\IsAff;
use App\Http\Controllers\UserListController;
  use App\Http\Controllers\AffiliateController;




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







  // Route::get('login')->uses('App\Http\Controllers\Auth\LoginController@showLoginForm')->name('login');

  // Rate limiting untuk halaman publik - 100 request per menit
  Route::middleware('throttle:100,1')->group(function () {
      Route::get('/faq', [App\Http\Controllers\FaqController::class, 'index'])->name('faq');
      Route::get('/', [App\Http\Controllers\CampurController::class, 'index']);
  });

  // Rate limiting untuk authentication - 10 request per menit untuk mencegah brute force
  Route::middleware('throttle:10,1')->group(function () {
      Route::get('logout', '\App\Http\Controllers\Auth\LoginController@logout');
      Route::get('auth/google', [App\Http\Controllers\GoogleController::class, 'index']);
      Route::get('auth/google/callback', [App\Http\Controllers\GoogleController::class, 'callback']);
      Route::post('userauth', [App\Http\Controllers\Auth\LoginController::class, 'login']);
      Route::get('buatakun/{ref?}', [App\Http\Controllers\Auth\RegisterController::class, 'index']);
      Route::get('lupapassword', [App\Http\Controllers\CampurController::class, 'lupapassword']);
      Route::post('storeregister', [App\Http\Controllers\CampurController::class, 'storeregister']);
      Route::post('resetpassword', [App\Http\Controllers\CampurController::class, 'resetpassword']);
      Route::get('aktivasi/{id}', [App\Http\Controllers\CampurController::class, 'aktivasi']);
  });







  Route::get('/home', [App\Http\Controllers\ProfilController::class, 'index'])->name('home');

  // Rate limiting untuk route ranking dan hasil - 30 request per menit
  Route::middleware('throttle:30,1')->group(function () {
      Route::get('rankingtryout/{id}', [App\Http\Controllers\UserController::class, 'rankingtryout']);
      Route::get('rankingpaket/{id}', [App\Http\Controllers\UserController::class, 'rankingpaket']);
      Route::get('rankingpaketkec/{id}', [App\Http\Controllers\UserController::class, 'rankingpaketkec']);
      Route::get('detailhasil/{id}', [App\Http\Controllers\UserController::class, 'detailhasil']);
      Route::get('detailhasilkecermatan/{id}', [App\Http\Controllers\UserController::class, 'detailhasilkecermatan']);
      Route::get('sertifikat/{idmapel}/{iduser}', [App\Http\Controllers\PDFController::class, 'sertifikat']);
      Route::get('piagam/{idmapel}/{iduser}', [App\Http\Controllers\PDFController::class, 'piagam']);
  });







  Route::post('/updateUserAkun', [App\Http\Controllers\ProfilController::class, 'updateakun']);



  Route::post('/updateUserProfil', [App\Http\Controllers\ProfilController::class, 'updateprofil']);



  Route::post('/updateUserPassword', [App\Http\Controllers\ProfilController::class, 'updatepassword']);







  Route::middleware([IsAff::class])->group(function () {



      Route::get('/dashboard', [App\Http\Controllers\ProfilController::class, 'dashboard'])->name('dashboard');
  });







  Route::get('/userjson', [App\Http\Controllers\UserListController::class, 'indexjson']);







  Route::middleware([IsAdminOrAff::class])->group(function () {







      Route::get('paketuser/{id}', [App\Http\Controllers\PaketUserController::class, 'index']);



      Route::post('storepaketuser', [App\Http\Controllers\PaketUserController::class, 'store']);



      Route::post('/hapuspaketuser/{id}', [App\Http\Controllers\PaketUserController::class, 'destroy']);



      Route::post('getPaketSoalUser', [App\Http\Controllers\PaketUserController::class, 'getPaketSoalUser']);







      Route::get('memberuser/{id}', [App\Http\Controllers\MemberUserController::class, 'index']);



      Route::post('storememberuser', [App\Http\Controllers\MemberUserController::class, 'store']);



      Route::post('/hapusmemberuser/{id}', [App\Http\Controllers\MemberUserController::class, 'destroy']);



      Route::post('getPaketSoalUser', [App\Http\Controllers\MemberUserController::class, 'getPaketSoalUser']);







      Route::get('/profil', [App\Http\Controllers\ProfilController::class, 'profil']);







      Route::get('/affiliate', [App\Http\Controllers\UserListController::class, 'affiliate']);



      Route::get('/affiliatedtl/{id}', [App\Http\Controllers\UserListController::class, 'affiliatedtl']);



      Route::get('/user', [App\Http\Controllers\UserListController::class, 'index']);
      Route::get('/user/export', [App\Http\Controllers\UserListController::class, 'export'])->name('users.export');


      Route::post('/storeuserlist', [App\Http\Controllers\UserListController::class, 'store']);



      Route::post('/updateuserlist/{id}', [App\Http\Controllers\UserListController::class, 'update']);



      Route::post('/hapususerlist/{id}', [App\Http\Controllers\UserListController::class, 'destroy']);



      Route::post('/resetuserpass', [App\Http\Controllers\UserListController::class, 'reset']);







      Route::get('/lihathasilujian/{id}', [App\Http\Controllers\UserListController::class, 'lihathasilujian']);
      Route::get('lihattransaksi/{id}', [App\Http\Controllers\UserListController::class, 'lihattransaksi']);


      // Route::get('lihatdetailhasil/{id}', [App\Http\Controllers\UserListController::class, 'lihatdetailhasil']);



      // Route::get('lihatdetailhasilkecermatan/{id}', [App\Http\Controllers\UserListController::class, 'lihatdetailhasilkecermatan']);







      // PDF



      Route::get('/exportsoal/{jns}/{id}', [App\Http\Controllers\PDFController::class, 'exportsoal']);

// ===== USER ACTIVITY TRACKING API =====
Route::get('/api/user-activity/online', [ProfilController::class, 'getOnlineUsers']);
Route::get('/api/user-activity/stats', [ProfilController::class, 'getActivityStats']);

  });



  Route::middleware([IsAdmin::class])->group(function () {
	
    //ACTIVITY LOGS
    // PAGE
    Route::get('/activity-log', [App\Http\Controllers\ActivityLogController::class, 'index']);

    // AJAX DATA
    Route::get('/activity-log/data', [App\Http\Controllers\ActivityLogController::class, 'getLogs']);

    // CLEAR
    Route::delete('/activity-log/clear', [App\Http\Controllers\ActivityLogController::class, 'clear']);
    
    // SIDEBAR MENUS
    Route::prefix('master/sidebarmenu')->group(function() {
        Route::get('/', [App\Http\Controllers\SidebarMenuController::class, 'index'])->name('sidebarmenu.index');
        Route::post('/store', [App\Http\Controllers\SidebarMenuController::class, 'store'])->name('sidebarmenu.store');
        Route::post('/update/{id}', [App\Http\Controllers\SidebarMenuController::class, 'update'])->name('sidebarmenu.update');
        Route::post('/delete/{id}', [App\Http\Controllers\SidebarMenuController::class, 'destroy'])->name('sidebarmenu.destroy');
    });
    
    // MARQUEE RUNNING TEXT
    Route::prefix('master/marquee')->group(function() {
        Route::get('/', [App\Http\Controllers\MarqueeController::class, 'index'])->name('marquee.index');
        Route::post('/store', [App\Http\Controllers\MarqueeController::class, 'store'])->name('marquee.store');
        Route::post('/update/{id}', [App\Http\Controllers\MarqueeController::class, 'update'])->name('marquee.update');
        Route::post('/delete/{id}', [App\Http\Controllers\MarqueeController::class, 'destroy'])->name('marquee.destroy');
    });
    
    Route::prefix('affiliate')->name('affiliate.')->group(function () {
        // Resource route untuk CRUD dasar
        Route::get('/', [AffiliateController::class, 'index'])->name('index');
        Route::get('/json', [AffiliateController::class, 'indexjson'])->name('json');
        Route::post('/', [AffiliateController::class, 'store'])->name('store');
        Route::put('/{id}', [AffiliateController::class, 'update'])->name('update');
        Route::delete('/{id}', [AffiliateController::class, 'destroy'])->name('destroy');

        // Route khusus
        Route::get('/sub/{id}', [AffiliateController::class, 'subaffiliate'])->name('subaffiliate'); // Lihat sub-affiliate
        Route::get('/histories/{id}', [AffiliateController::class, 'getHistory'])->name('getHistory'); // Riwayat komisi
        Route::get('/withdrawals/{id}', [AffiliateController::class, 'withdrawals'])->name('withdrawals'); // Ajukan pencairan
        Route::post('/withdraw', [AffiliateController::class, 'withdraw'])->name('withdraw'); // Ajukan pencairan
        Route::post('/withdraw/approve/{id}', [AffiliateController::class, 'approveWithdraw'])->name('approveWithdraw'); // Approve
        Route::post('/withdraw/reject/{id}', [AffiliateController::class, 'rejectWithdraw'])->name('rejectWithdraw'); // Reject
      	Route::post('/generate-all', [AffiliateController::class, 'generateAll'])->name('generateAll');
      	Route::get('/comission', [AffiliateController::class, 'commissionIndex'])->name('comission');
      	Route::post('/commission/update/{id}', [AffiliateController::class, 'updateCommission'])->name('comission.update');
      	Route::post('/comission-all', [AffiliateController::class, 'massUpdateCommission'])->name('massUpdateCommission');
    });
    
    Route::prefix('master/homesection')->middleware('auth')->group(function(){

        Route::get('/', [App\Http\Controllers\HomeSectionController::class,'index']);
        Route::post('/store', [App\Http\Controllers\HomeSectionController::class,'store']);
        Route::post('/update/{id}', [App\Http\Controllers\HomeSectionController::class,'update']);
        Route::post('/delete/{id}', [App\Http\Controllers\HomeSectionController::class,'destroy']);

    });


        Route::get('/withdraw/history', [AffiliateController::class, 'historyWithdrawals'])->name('historyWithdrawals'); // Riwayat komisi

    // Kategori Soal



    Route::get('kategorisoal', [App\Http\Controllers\KategoriSoalController::class, 'index'])->name('kategorisoal.index');



    Route::post('storekategorisoal', [App\Http\Controllers\KategoriSoalController::class, 'store'])->name('kategorisoal.store');



    Route::post('/updatekategorisoal/{id}', [App\Http\Controllers\KategoriSoalController::class, 'update'])->name('kategorisoal.update');



    Route::post('/hapuskategorisoal/{id}', [App\Http\Controllers\KategoriSoalController::class, 'destroy']);







    // Paket Kategori



    Route::get('paketkategori', [App\Http\Controllers\PaketKategoriController::class, 'index']);



    Route::post('storepaketkategori', [App\Http\Controllers\PaketKategoriController::class, 'store']);



    Route::post('/updatepaketkategori/{id}', [App\Http\Controllers\PaketKategoriController::class, 'update']);



    Route::post('/hapuspaketkategori/{id}', [App\Http\Controllers\PaketKategoriController::class, 'destroy']);







    // Paket Kategori



    Route::get('paketsubkategori/{id}', [App\Http\Controllers\PaketSubkategoriController::class, 'index']);



    Route::post('storepaketsubkategori', [App\Http\Controllers\PaketSubkategoriController::class, 'store']);



    Route::post('/updatepaketsubkategori/{id}', [App\Http\Controllers\PaketSubkategoriController::class, 'update']);



    Route::post('/hapuspaketsubkategori/{id}', [App\Http\Controllers\PaketSubkategoriController::class, 'destroy']);







    // Kategori Soal Kecermatan



    Route::get('kategorisoalkecermatan', [App\Http\Controllers\KategoriSoalKecermatanController::class, 'index']);



    Route::post('storekategorisoalkecermatan', [App\Http\Controllers\KategoriSoalKecermatanController::class, 'store']);



    Route::post('/updatekategorisoalkecermatan/{id}', [App\Http\Controllers\KategoriSoalKecermatanController::class, 'update']);



    Route::post('/hapuskategorisoalkecermatan/{id}', [App\Http\Controllers\KategoriSoalKecermatanController::class, 'destroy']);



    // Kategori Soal



    Route::get('masterrekening', [App\Http\Controllers\MasterRekeningController::class, 'index']);



    Route::post('storemasterrekening', [App\Http\Controllers\MasterRekeningController::class, 'store']);



    Route::post('/updatemasterrekening/{id}', [App\Http\Controllers\MasterRekeningController::class, 'update']);



    Route::post('/hapusmasterrekening/{id}', [App\Http\Controllers\MasterRekeningController::class, 'destroy']);



    // Master Soal



    Route::get('mastersoal/{idkategori}', [App\Http\Controllers\MasterSoalController::class, 'index']);



    Route::post('storemastersoal', [App\Http\Controllers\MasterSoalController::class, 'store']);



    Route::get('editmastersoal/{idkategori}/{id}', [App\Http\Controllers\MasterSoalController::class, 'edit']);



    Route::post('/updatemastersoal/{id}', [App\Http\Controllers\MasterSoalController::class, 'update']);



    Route::post('/hapusmastersoal/{id}', [App\Http\Controllers\MasterSoalController::class, 'destroy']);



    Route::post('/hapusmastersoalall', [App\Http\Controllers\MasterSoalController::class, 'destroyall']);



    Route::post('importsoal', [App\Http\Controllers\MasterSoalController::class, 'importsoal']);



    // Master Soal Kecermatan



    Route::get('mastersoalkecermatan/{idkategori}', [App\Http\Controllers\MasterSoalKecermatanController::class, 'index']);



    Route::post('storemastersoalkecermatan', [App\Http\Controllers\MasterSoalKecermatanController::class, 'store']);



    Route::post('/updatemastersoalkecermatan/{id}', [App\Http\Controllers\MasterSoalKecermatanController::class, 'update']);



    Route::post('/hapusmastersoalkecermatan/{id}', [App\Http\Controllers\MasterSoalKecermatanController::class, 'destroy']);



    // Dtl Soal Kecermatan



    Route::get('dtlsoalkecermatan/{idmaster}', [App\Http\Controllers\DtlSoalKecermatanController::class, 'index']);



    Route::post('storedtlsoalkecermatan', [App\Http\Controllers\DtlSoalKecermatanController::class, 'store']);



    Route::post('/updatedtlsoalkecermatan/{id}', [App\Http\Controllers\DtlSoalKecermatanController::class, 'update']);



    Route::post('/hapusdtlsoalkecermatan/{id}', [App\Http\Controllers\DtlSoalKecermatanController::class, 'destroy']);



    // Paket Soal Pilihan Ganda



    Route::get('paketsoalmst', [App\Http\Controllers\PaketSoalMstController::class, 'index']);



    Route::post('storepaketsoalmst', [App\Http\Controllers\PaketSoalMstController::class, 'store']);



    Route::post('/updatepaketsoalmst/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'update']);



    Route::post('/hapuspaketsoalmst/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'destroy']);



    Route::get('rankingpeserta/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'rankingpeserta']);



    Route::post('/updateranking/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'updateranking']);







    Route::get('pakethadiah/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'pakethadiah']);



    Route::post('storepakethadiah', [App\Http\Controllers\PaketSoalMstController::class, 'storehadiah']);



    Route::post('updatepakethadiah', [App\Http\Controllers\PaketSoalMstController::class, 'updatehadiah']);



    Route::post('hapuspakethadiah', [App\Http\Controllers\PaketSoalMstController::class, 'destroyhadiah']);







    // Paket Soal Kecermatan



    Route::get('paketsoalkecermatan', [App\Http\Controllers\PaketSoalKecermatanController::class, 'index']);



    Route::post('storepaketsoalkecermatan', [App\Http\Controllers\PaketSoalKecermatanController::class, 'store']);



    Route::post('/updatepaketsoalkecermatan/{id}', [App\Http\Controllers\PaketSoalKecermatanController::class, 'update']);



    Route::post('/hapuspaketsoalkecermatan/{id}', [App\Http\Controllers\PaketSoalKecermatanController::class, 'destroy']);







    Route::get('paketsoalktg/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'indexktg']);



    Route::post('storepaketsoalktg', [App\Http\Controllers\PaketSoalMstController::class, 'storektg']);



    Route::post('/updatepaketsoalktg/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'updatektg']);



    Route::post('/hapuspaketsoalktg/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'destroyktg']);







    Route::get('paketsoaldtl/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'indexdtl']);



    Route::post('storepaketsoaldtl/{idmst}/{idktg}', [App\Http\Controllers\PaketSoalMstController::class, 'storedtl']);



    Route::post('/updatepaketsoaldtl/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'updatedtl']);



    Route::post('/hapuspaketsoaldtl/{id}', [App\Http\Controllers\PaketSoalMstController::class, 'destroydtl']);







    Route::get('paketsoalkecermatandtl/{id}', [App\Http\Controllers\PaketSoalKecermatanController::class, 'indexdtl']);



    Route::post('storepaketsoalkecermatandtl/{idmst}', [App\Http\Controllers\PaketSoalKecermatanController::class, 'storedtl']);



    Route::post('/updatepaketsoalkecermatandtl/{id}', [App\Http\Controllers\PaketSoalKecermatanController::class, 'updatedtl']);



    Route::post('/hapuspaketsoalkecermatandtl/{id}', [App\Http\Controllers\PaketSoalKecermatanController::class, 'destroydtl']);







    // Event Mst



    Route::get('paketmst', [App\Http\Controllers\PaketMstController::class, 'index']);



    Route::post('storeeventmst', [App\Http\Controllers\PaketMstController::class, 'store']);



    Route::post('/updateeventmst/{id}', [App\Http\Controllers\PaketMstController::class, 'update']);



    Route::post('/hapuseventmst/{id}', [App\Http\Controllers\PaketMstController::class, 'destroy']);







    // Kode Potongan



    Route::get('kodepotongan', [App\Http\Controllers\KodePotonganController::class, 'index']);



    Route::post('storekodepotongan', [App\Http\Controllers\KodePotonganController::class, 'store']);



    Route::post('/updatekodepotongan', [App\Http\Controllers\KodePotonganController::class, 'update']);



    Route::post('/hapuskodepotongan', [App\Http\Controllers\KodePotonganController::class, 'destroy']);







    // Informasi



    Route::get('informasi', [App\Http\Controllers\InformasiController::class, 'index']);



    Route::post('storeinformasi', [App\Http\Controllers\InformasiController::class, 'store']);



    Route::post('/updateinformasi', [App\Http\Controllers\InformasiController::class, 'update']);



    Route::post('/hapusinformasi', [App\Http\Controllers\InformasiController::class, 'destroy']);







    Route::get('pesertaevent/{id}', [App\Http\Controllers\PaketMstController::class, 'pesertaevent']);



    Route::post('ingatkanpeserta', [App\Http\Controllers\PaketMstController::class, 'ingatkanpeserta']);



    // Role
    Route::get('role', [App\Http\Controllers\RoleController::class, 'index']);
    Route::post('storerole', [App\Http\Controllers\RoleController::class, 'store']);
    Route::post('updaterole/{id}', [App\Http\Controllers\RoleController::class, 'update']);
    Route::post('/hapusrole/{id}', [App\Http\Controllers\RoleController::class, 'destroy']);

    //  Role menu
    Route::get('role-menu', [App\Http\Controllers\RoleMenuController::class, 'index']);
    Route::post('storerolemenu', [App\Http\Controllers\RoleMenuController::class, 'store']);
    Route::post('updaterolemenu/{id}', [App\Http\Controllers\RoleMenuController::class, 'update']);
    Route::post('hapusrolemenu/{id}', [App\Http\Controllers\RoleMenuController::class, 'destroy']);
    // Event Dtl



    Route::get('paketdtl/{idpaket}', [App\Http\Controllers\PaketMstController::class, 'indexdtl']);



    Route::post('storeeventdtl', [App\Http\Controllers\PaketMstController::class, 'storedtl']);



    Route::post('/updateeventdtl/{id}', [App\Http\Controllers\PaketMstController::class, 'updatedtl']);



    Route::post('/hapuseventdtl/{id}', [App\Http\Controllers\PaketMstController::class, 'destroydtl']);



    // Route::post('getPaketSoal/{idevent}', [App\Http\Controllers\PaketMstController::class, 'getPaketSoal']);







    // Event Syarat



    Route::get('paketfitur/{idpaket}', [App\Http\Controllers\PaketMstController::class, 'indexfitur']);



    Route::post('storepaketfitur', [App\Http\Controllers\PaketMstController::class, 'storefitur']);



    Route::post('/updatepaketfitur/{id}', [App\Http\Controllers\PaketMstController::class, 'updatefitur']);



    Route::post('/hapuspaketfitur/{id}', [App\Http\Controllers\PaketMstController::class, 'destroyfitur']);







    // Paket Video



    Route::get('paketmateri/{idpaket}', [App\Http\Controllers\PaketMateriController::class, 'index']);



    Route::post('storepaketmateri', [App\Http\Controllers\PaketMateriController::class, 'store']);



    Route::post('/updatepaketmateri/{id}', [App\Http\Controllers\PaketMateriController::class, 'update']);



    Route::post('/hapuspaketmateri/{id}', [App\Http\Controllers\PaketMateriController::class, 'destroy']);







    // Paket Zoom



    Route::get('paketzoom/{idpaket}', [App\Http\Controllers\PaketZoomController::class, 'index']);



    Route::post('storepaketzoom', [App\Http\Controllers\PaketZoomController::class, 'store']);



    Route::post('/updatepaketzoom/{id}', [App\Http\Controllers\PaketZoomController::class, 'update']);



    Route::post('/hapuspaketzoom/{id}', [App\Http\Controllers\PaketZoomController::class, 'destroy']);





    Route::get('lihatsyarat/{userid}/{id}', [App\Http\Controllers\UserListController::class, 'lihatsyarat']);



    Route::post('/updatestatuspembayaran/{id}', [App\Http\Controllers\UserListController::class, 'updatestatuspembayaran']);



    Route::post('/updatestatushadiah/{id}', [App\Http\Controllers\UserListController::class, 'updatestatushadiah']);







    Route::get('listtransaksi/{jenis}', [App\Http\Controllers\UserListController::class, 'listtransaksi']);



    Route::post('/hapustransaksi/{jenis}/{id}', [App\Http\Controllers\UserListController::class, 'hapustransaksi']);







    Route::get('template', [App\Http\Controllers\AdminController::class, 'tmp']);



    Route::post('/updatetemplate/{id}', [App\Http\Controllers\AdminController::class, 'updatetmp']);
    
    Route::get('/testimoni', [App\Http\Controllers\TestimoniController::class, 'index'])
        ->name('testimoni.index');

    Route::get('/testimoni/create', [App\Http\Controllers\TestimoniController::class, 'create'])
        ->name('testimoni.create');

    Route::post('/testimoni', [App\Http\Controllers\TestimoniController::class, 'store'])
        ->name('testimoni.store');

    Route::get('/testimoni/{id}/edit', [App\Http\Controllers\TestimoniController::class, 'edit'])
        ->name('testimoni.edit');

    Route::put('/testimoni/{id}', [App\Http\Controllers\TestimoniController::class, 'update'])
        ->name('testimoni.update');

    Route::delete('/testimoni/{id}', [App\Http\Controllers\TestimoniController::class, 'destroy'])
        ->name('testimoni.destroy');

    Route::patch('/testimoni/{id}/toggle', [App\Http\Controllers\TestimoniController::class, 'toggle'])
        ->name('testimoni.toggle');
    
    
    Route::get('/ticket', [App\Http\Controllers\Admin\AdminTicketController::class, 'index'])->name('admin.ticket.index');
    Route::get('/ticket/{id}', [App\Http\Controllers\Admin\AdminTicketController::class, 'show'])->name('admin.ticket.show');
    Route::post('/ticket/{id}/respond', [App\Http\Controllers\Admin\AdminTicketController::class, 'respond'])->name('admin.ticket.respond');
    Route::delete('/ticket/{id}', [App\Http\Controllers\Admin\AdminTicketController::class, 'destroy'])->name('admin.ticket.destroy');
    
});

    Route::middleware([IsUser::class, 'throttle:60,1', 'throttle.subnet:15,1'])->group(function () {
        Route::get('allpaket', [App\Http\Controllers\UserController::class, 'belipaketall']);
        Route::get('allpaket/search', [App\Http\Controllers\UserController::class, 'searchPaketAll'])->name('searchPaketAll');
        Route::get('belipaketktg', [App\Http\Controllers\UserController::class, 'belipaketktg']);
        Route::get('belipaketsubktg/{id}', [App\Http\Controllers\UserController::class, 'belipaketsubktg']);
        Route::post('caripaketsubktg', [App\Http\Controllers\UserController::class, 'caripaketsubktg']);
        Route::get('belipaket/{id}', [App\Http\Controllers\UserController::class, 'belipaket']);
        Route::get('belipaket/search/{id}', [App\Http\Controllers\UserController::class, 'searchPaket'])->name('searchPaket');
        Route::get('/search-paket-suggestion', [App\Http\Controllers\PaketMstController::class, 'suggest'])->name('search.paket.suggest');
    });

Route::middleware([IsUser::class])->group(function () {
	
    Route::get('/my-activity', [App\Http\Controllers\ActivityLogController::class, 'indexUser']);
    Route::get('/my-activity/data', [App\Http\Controllers\ActivityLogController::class, 'getMyLogs']);
    Route::delete('/user/clearactivity', [App\Http\Controllers\ActivityLogController::class, 'clear']);
  
  
  
	// Route dengan rate limiting untuk user yang sudah login
	Route::middleware('throttle:120,1')->group(function () {
		Route::get('paketdetail/{id}', [App\Http\Controllers\UserController::class, 'index']);
		Route::get('belipaket/{id}', [App\Http\Controllers\UserController::class, 'belipaket']);
	});
  
  
  	Route::post('/cek-limit-transaksi', [App\Http\Controllers\UserController::class, 'cekLimitTransaksi'])->name('cek.limit.transaksi');

  
    Route::get('/tickets', [App\Http\Controllers\User\UserTicketController::class, 'index'])->name('user.ticket.index');
    Route::post('/tickets', [App\Http\Controllers\User\UserTicketController::class, 'store'])->name('user.ticket.store');


    // User
  
     Route::prefix('affiliate')->name('affiliate.')->group(function () {

        // Route khusus
        Route::get('/sub/{id}', [AffiliateController::class, 'subaffiliate'])->name('subaffiliate'); // Lihat sub-affiliate
        Route::get('/history/{id}', [AffiliateController::class, 'history'])->name('history'); // Riwayat komisi
        Route::post('/withdraw', [AffiliateController::class, 'withdraw'])->name('withdraw'); // Ajukan pencairan
    });

    Route::get('/affiliate/withdraw/history', [App\Http\Controllers\UserController::class, 'historyWithdrawals']);



    Route::get('tambahalamat', [App\Http\Controllers\UserController::class, 'tambahalamat']);



    Route::post('getalamat', [App\Http\Controllers\CampurController::class, 'getalamat']);



    Route::get('ubahalamat/{id}', [App\Http\Controllers\UserController::class, 'ubahalamat']);



    Route::get('listalamat', [App\Http\Controllers\UserController::class, 'listalamat']);



    Route::post('simpanalamat', [App\Http\Controllers\UserController::class, 'simpanalamat']);



    Route::post('updatealamat', [App\Http\Controllers\UserController::class, 'updatealamat']);



    Route::post('hapusalamat', [App\Http\Controllers\UserController::class, 'hapusalamat']);



    Route::post('getprovinsiro', [App\Http\Controllers\CampurController::class, 'getprovinsiro']);



    Route::post('daftar/{id}', [App\Http\Controllers\UserController::class, 'daftar']);



    Route::post('cekongkir', [App\Http\Controllers\UserController::class, 'cekongkir']);





    Route::get('checkout/{id}', [App\Http\Controllers\UserController::class, 'checkout']);



    Route::get('paketsayadetail/{id}', [App\Http\Controllers\UserController::class, 'paketsayadtl']);



    Route::post('cekkode', [App\Http\Controllers\UserController::class, 'cekkode']);



    Route::get('tryout', [App\Http\Controllers\UserController::class, 'tryout']);



    Route::get('profileuser', [App\Http\Controllers\UserController::class, 'profileuser']);



    Route::post('updateBuktiBayar', [App\Http\Controllers\UserController::class, 'updatebuktibayar']);



    Route::post('createorder', [App\Http\Controllers\PaymentController::class, 'createorder']);



    Route::post('createorderipaymu', [App\Http\Controllers\PaymentController::class, 'createorderipaymu']);



    Route::post('createordertripay', [App\Http\Controllers\PaymentController::class, 'createordertripay']);



    // Route::post('createorderhadiah', [App\Http\Controllers\PaymentController::class, 'createorderhadiah']);



    Route::get('detailbayar/{id}', [App\Http\Controllers\PaymentController::class, 'detailbayar']);



    Route::get('pembelian', [App\Http\Controllers\UserController::class, 'pembelian']);



    Route::get('jadwal', [App\Http\Controllers\UserController::class, 'jadwal']);

    Route::get('paketsayaktg', [App\Http\Controllers\UserController::class, 'paketsayaktg']);




    Route::get('paketsayasubktg/{id}', [App\Http\Controllers\UserController::class, 'paketsayasubktg']);



    Route::get('informasidtl/{id}', [App\Http\Controllers\UserController::class, 'informasidtl']);



    Route::get('voucherdtl/{id}', [App\Http\Controllers\UserController::class, 'voucherdtl']);



    Route::get('paketsaya/{id}', [App\Http\Controllers\UserController::class, 'paketsaya']);



    Route::get('paketgratis', [App\Http\Controllers\UserController::class, 'paketgratis']);



    Route::post('cekujian', [App\Http\Controllers\UserController::class, 'cekujian']);



    Route::post('/mulaiujian/{id}', [App\Http\Controllers\UserController::class, 'mulaiujian']);



    Route::get('/klaimhadiah/{id}', [App\Http\Controllers\UserController::class, 'klaimhadiah']);



    Route::post('batalkanpesanan', [App\Http\Controllers\UserController::class, 'batalkanpesanan']);



    Route::post('hapuskeranjang', [App\Http\Controllers\UserController::class, 'hapuskeranjang']);



    Route::get('keranjangku', [App\Http\Controllers\UserController::class, 'keranjangku']);



    Route::post('/mulaiujiankecermatan/{id}', [App\Http\Controllers\UserController::class, 'mulaiujiankecermatan']);



    Route::get('ujian/{id}', [App\Http\Controllers\UserController::class, 'ujian']);



    // Route::get('ujiankecermatan/{id}', [App\Http\Controllers\UserController::class, 'ujiankecermatan']);



    Route::post('updatejawaban', [App\Http\Controllers\UserController::class, 'updatejawaban']);



    Route::post('updatejawabankecermatan', [App\Http\Controllers\UserController::class, 'updatejawabankecermatan']);



    Route::get('hasilujian', [App\Http\Controllers\UserController::class, 'hasilujian']);



    Route::post('selesaiujian', [App\Http\Controllers\UserController::class, 'selesaiujian']);



    Route::post('lanjutsesi', [App\Http\Controllers\UserController::class, 'lanjutsesi']);



    Route::post('selesaiujiankecermatan', [App\Http\Controllers\UserController::class, 'selesaiujiankecermatan']);



    Route::post('selesaiujiankecermatanfix', [App\Http\Controllers\UserController::class, 'selesaiujiankecermatanfix']);
});











// User List



// Route::get('/userlist', [App\Http\Controllers\UserListController::class, 'index']);



// Route::post('/storeuserlist', [App\Http\Controllers\UserListController::class, 'store']);



// Route::post('/updateuserlist/{id}', [App\Http\Controllers\UserListController::class, 'update']);



// Route::post('/hapususerlist/{id}', [App\Http\Controllers\UserListController::class, 'destroy']);



// Route::post('/resetuserpass', [App\Http\Controllers\UserListController::class, 'reset']);







// User Role



// Route::get('/userrole', [App\Http\Controllers\UserRoleController::class, 'index']);



// Route::post('/storeuserrole', [App\Http\Controllers\UserRoleController::class, 'store']);



// Route::post('/updateuserrole/{id}', [App\Http\Controllers\UserRoleController::class, 'update']);



// Route::post('/hapususerrole/{id}', [App\Http\Controllers\UserRoleController::class, 'destroy']);



Route::post('getkabupatenro', [App\Http\Controllers\CampurController::class, 'getkabupatenro']);



Route::any('getKabupaten', [App\Http\Controllers\CampurController::class, 'getKabupaten']);



Route::any('getKecamatan', [App\Http\Controllers\CampurController::class, 'getKecamatan']);



Route::post('getsubkategori', [App\Http\Controllers\CampurController::class, 'getsubkategori']);



// Auth::routes();



// Auth::routes(['login' => false]);



Auth::routes(['register' => false]);







// Route::group(['middleware' => 'IsAdmin'], function () {







// });
