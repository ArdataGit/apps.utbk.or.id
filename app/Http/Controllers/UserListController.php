<?php



namespace App\Http\Controllers;



use Illuminate\Http\Request;

use App\Models\User;

use App\Models\MasterProvinsi;

use App\Models\UMapelMst;

use App\Models\UPaketSoalKecermatanMst;

use App\Models\Transaksi;

use App\Models\UEventSyarat;

use Yajra\DataTables\Facades\DataTables;

use Illuminate\Support\Facades\Log;

use Carbon\Carbon;

use File;

use Auth;

use DB;

use Illuminate\Support\Facades\Crypt;
use App\Models\Role;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;




class UserListController extends Controller

{

    private $menubar;



    public function __construct()

    {

        $this->middleware('auth');
        $this->middleware('IsAdminOrAff');

    }



   public function index(Request $request)
    {
        $caridata = $request->caridata;
        $filter_status = $request->filter_status;
        $filter_start_date = $request->filter_start_date;
        $filter_end_date = $request->filter_end_date;

        // Mulai dengan query base yang benar
        $query = User::query();

        // Filter user level dan role
        $query->where(function($q) {
            $q->where('user_level', '<>', 1)
              ->orWhere('role_id', '!=', null);
        });

        // Filter pencarian
        if ($caridata) {
            $query->where(function ($q) use ($caridata) {
                $q->where('username', 'LIKE', '%' . $caridata . '%')
                  ->orWhere('name', 'LIKE', '%' . $caridata . '%');
            });
        }

        // Filter tanggal created_at
        if ($filter_start_date) {
            $query->whereDate('created_at', '>=', $filter_start_date);
        }
        if ($filter_end_date) {
            $query->whereDate('created_at', '<=', $filter_end_date);
        }

        // Tambah count transaksi
        $query->withCount(['transaksi as paid_transactions' => function ($q) {
            $q->where('status', 1);
        }]);

        // Filter status pembayaran
        if ($filter_status === 'paid') {
            $query->having('paid_transactions', '>', 0);
        } elseif ($filter_status === 'unpaid') {
            $query->having('paid_transactions', '=', 0);
        }

        $data = $query->orderBy('user_level', 'asc')->paginate(20);

        $data->appends([
            'caridata' => $caridata, 
            'filter_status' => $filter_status,
            'filter_start_date' => $filter_start_date,
            'filter_end_date' => $filter_end_date
        ]);

        $menu = "user";
        $submenu="user";
        $judul = "User";
        $provinsi = MasterProvinsi::all();
        $role = Role::all();
     	// if($userlevel==1){
        // }else{
        //     $data = User::where('user_level','=',4)->where('fk_affiliate',$userid)->orderBy('created_at','desc')->get();
        // }

        $data_param = [
            'submenu','menu','data','provinsi','judul', 'role'
        ];

        return view('master/userlist')->with(compact($data_param));
    }



    public function indexjson()

    {

        // $menu = "user";

        // $submenu="user";

        // $judul = "User";

        // $provinsi = MasterProvinsi::all();

        // $userlevel = auth()->user()->user_level;

        // $userid = auth()->user()->id;

        $data = User::where('user_level','<>',1)->orderBy('user_level','asc')->limit(1)->get();

        return Datatables::of($data)

        ->addIndexColumn()

        ->addColumn('action', function($data){

            $id=$data->id;

            $data_param = [

                'id'

            ];

            $btn =  view('include/useraction')->with(compact($data_param))->render();

            return $btn;

        })

        ->rawColumns(['action'])

        ->make(true);

        // return DataTables::of(User::query())->toJson();

        // if($userlevel==1){

        // }else{

        //     $data = User::where('user_level','=',4)->where('fk_affiliate',$userid)->orderBy('created_at','desc')->get();

        // }

        // $data_param = [

        //     'submenu','menu','data','provinsi','judul'

        // ];



        // return view('master/userlist')->with(compact($data_param));



    }



    public function affiliate()

    {

        $menu = "affiliate";

        $submenu="affiliate";

        $judul = "User Affiliate";

        $provinsi = MasterProvinsi::all();

        $userlevel = auth()->user()->user_level;

        $userid = auth()->user()->id;

        if($userlevel==1){

            $data = User::where('user_level','=',3)->orderBy('user_level','asc')->orderBy('created_at','desc')->get();

        }else{

            $data = User::where('user_level','=',4)->where('fk_affiliate',$userid)->orderBy('created_at','desc')->get();

        }

        $data_param = [

            'submenu','menu','data','provinsi','judul'

        ];



        return view('master/userlist')->with(compact($data_param));



    }



    public function affiliatedtl($id)

    {

        $userid = Crypt::decrypt($id);

        $adminaffiliate = User::find($userid);

        $menu = "affiliate";

        $submenu="affiliatedtl";

        $judul = "Affiliate ".$adminaffiliate->name;

        $provinsi = MasterProvinsi::all();

        $data = User::where('user_level','=',4)->where('fk_affiliate',$userid)->orderBy('created_at','desc')->get();

        $data_param = [

            'submenu','menu','data','provinsi','judul'

        ];



        return view('master/userlist')->with(compact($data_param));



    }



    public function store(Request $request)
{
    $cekemail = User::where('username',$request->email_add)->get();
    if (count($cekemail)>0) {
        return response()->json([
            'status' => false,
            'message' => 'Email sudah digunakan'
        ]);
    }
    
    $userlevel = auth()->user()->user_level;
    
    if($userlevel==1){
        if ($request->role_id) {
            $data['user_level'] = 1;
        }else{
            $data['user_level'] = $request->user_level_add;
        }
        $data['fk_affiliate'] = null; // UBAH dari 0 ke null
    }else{
        $data['user_level'] = 4;
        $data['fk_affiliate'] = Auth::id();
    }
    
    $data['username'] = $request->email_add;
    $data['name'] = $request->name_add;
    $data['email'] = $request->email_add;
    $data['no_wa'] = $request->no_wa_add;
    $data['jenis_kelamin'] = $request->jenis_kelamin_add;
    $data['alamat'] = $request->alamat_add;
    $data['provinsi'] = $request->provinsi_add;
    $data['kabupaten'] = $request->kabupaten_add;
    $data['kecamatan'] = $request->kecamatan_add;
    $data['role_id'] = $request->role_id;
    
    if ($files = $request->file("scan_add")) {
        $data['scan'] = $this->storeUploadedFile($files, 'upload/user/scan/', 'Scan', ['jpg', 'jpeg', 'png', 'webp', 'pdf']);
    }
    
    $data['password'] = bcrypt($request->email_add); 
    $data['is_active'] = 1;
    $data['created_at'] = Carbon::now()->toDateTimeString();
    $data['updated_at'] = Carbon::now()->toDateTimeString();
    
    // Tambahkan field affiliate default
    $data['affiliate_status'] = 'active';
    $data['affiliate_commission'] = 0.00;
    $data['affiliate_balance'] = 0.00;
    $data['affiliate_from_user_id'] = null; // UBAH: Default NULL bukan 0
    
    // Cek kode affiliate jika ada input
    if (!empty($request->affiliate_code)) {
        $referrerUser = User::where('affiliate_code', $request->affiliate_code)->first();
        if ($referrerUser) {
            $data['affiliate_from_user_id'] = $referrerUser->id;
        }
    }
    
    // PERBAIKAN: Set dari fk_affiliate jika ada
    if (isset($data['fk_affiliate']) && $data['fk_affiliate'] !== null) {
        $data['affiliate_from_user_id'] = $data['fk_affiliate'];
    }
    
    $createdata = User::create($data);
    
    if($createdata){
      
        logActivity(
            'Tambah User',
            'Menambahkan user "' . $data['name'] . '" dengan email ' . $data['email']
        );
        // Generate kode affiliate unik untuk user baru
        do {
            $affiliateCode = 'AFFU' . Carbon::now()->timestamp . rand(100, 999);
        } while (User::where('affiliate_code', $affiliateCode)->exists());
        
        // Update user dengan kode dan link affiliate
        $createdata->update([
            'affiliate_code' => $affiliateCode,
            'affiliate_link' => 'https://apps.utbk.or.id/buatakun/' . $affiliateCode,
        ]);
        
        return response()->json([
            'status' => true,
            'message' => 'Berhasil tambah user'
        ]);
    }else{
        return response()->json([
            'status' => false,
            'message' => 'Gagal. Mohon coba kembali!'
        ]);
    }
}



    public function update(Request $request, $id)

    {

        $data['name'] = $request->name[0];

        $data['no_wa'] = $request->no_wa[0];

        $data['jenis_kelamin'] = $request->jenis_kelamin[0];

        // $data['asal'] = $request->asal[0];

        // $data['jenjang'] = $request->jenjang[0];

        $data['alamat'] = $request->alamat[0];

        $data['provinsi'] = $request->provinsi[0];

        $data['kabupaten'] = $request->kabupaten[0];

        $data['kecamatan'] = $request->kecamatan[0];
        $data['role_id'] = $request->role_id;

        // $data['is_active'] = $request->is_active[0];

        if($request->file("scan")){

            if ($files = $request->file("scan")[0]) {

                $data['scan'] = $this->storeUploadedFile($files, 'upload/user/scan/', 'scan', ['jpg', 'jpeg', 'png', 'webp', 'pdf']);

            }

        }



        $data['updated_by'] = Auth::id();

        $data['updated_at'] = Carbon::now()->toDateTimeString();



        User::find($id)->update($data);
        $userLama = User::find($id);
        $perubahan = [];

        if ($userLama->name != $data['name']) {
            $perubahan[] = 'Nama: "' . $userLama->name . '" → "' . $data['name'] . '"';
        }

        if ($userLama->no_wa != $data['no_wa']) {
            $perubahan[] = 'No WA: "' . $userLama->no_wa . '" → "' . $data['no_wa'] . '"';
        }

        if ($userLama->jenis_kelamin != $data['jenis_kelamin']) {
            $perubahan[] = 'Jenis Kelamin: "' . $userLama->jenis_kelamin . '" → "' . $data['jenis_kelamin'] . '"';
        }

        if ($userLama->alamat != $data['alamat']) {
            $perubahan[] = 'Alamat: "' . $userLama->alamat . '" → "' . $data['alamat'] . '"';
        }

        if ($userLama->provinsi != $data['provinsi']) {
            $perubahan[] = 'Provinsi: "' . $userLama->provinsi . '" → "' . $data['provinsi'] . '"';
        }

        if ($userLama->kabupaten != $data['kabupaten']) {
            $perubahan[] = 'Kabupaten: "' . $userLama->kabupaten . '" → "' . $data['kabupaten'] . '"';
        }

        if ($userLama->kecamatan != $data['kecamatan']) {
            $perubahan[] = 'Kecamatan: "' . $userLama->kecamatan . '" → "' . $data['kecamatan'] . '"';
        }

        if ($userLama->role_id != $data['role_id']) {
            $perubahan[] = 'Role ID: "' . $userLama->role_id . '" → "' . $data['role_id'] . '"';
        }
      
      	$deskripsi = count($perubahan) > 0 
          ? implode(', ', $perubahan) 
          : 'Tidak ada perubahan data';
      
        logActivity(
            'Update User',
            'Admin "' . auth()->user()->name . '" mengubah user ID ' . $id . ' (' . $userLama->name . ') dengan perubahan: ' . $deskripsi
        );

        return response()->json([

            'status' => true,

            'message' => 'Data berhasil diubah'

        ]);

    }



    public function destroy($id)

    {
      
      logActivity(
          'Hapus User',
          'Menghapus user ID ' . $id
      );

        // $data['deleted_by'] = Auth::id();

        // $data['deleted_at'] = Carbon::now()->toDateTimeString();

        $updateData = User::find($id)->forceDelete();

        return response()->json([

            'status' => true,

            'message' => 'Data berhasil dihapus'

        ]);

    }



    public function reset(Request $request)

    {
      

        $user = User::find($request->iduser);

        $dataUpdate['password'] = bcrypt($user->username); 

        $updatePwdUser = User::find($request->iduser)->update($dataUpdate);

      logActivity(
          'Reset Password',
          'Reset password user "' . $user->username . '" oleh admin'
      );
        if($updatePwdUser){

            return response()->json([

                'status' => true,

                'message' => 'Password '.$user->username.' berhasil direset'

            ]);

        }else{

            return response()->json([

                'status' => false,

                'message' => 'Password gagal direset, silahkan coba lagi!'

            ]);

        }



    }

    public function lihathasilujian($id)

    {

        $id = Crypt::decrypt($id);

        $menu = "user";

        $submenu="";

        $user = User::find($id);

        $data = UMapelMst::where('fk_user_id',$id)->where('is_mengerjakan',0)->orderBy('created_at','desc')->get();

        $datakecermatan = UPaketSoalKecermatanMst::where('fk_user_id',$id)->where('is_mengerjakan',2)->orderBy('created_at','desc')->get();

        $data_param = [

            'submenu','menu','data','user','datakecermatan'

        ];



        return view('master/lihathasilujian')->with(compact($data_param));

    }



    // public function lihatdetailhasil($id)

    // {

    //     $id = Crypt::decrypt($id);

    //     $menu = "user";

    //     $submenu="";

    //     $UMapelMst = UMapelMst::find($id);

    //     $user = User::find($UMapelMst->fk_user_id);

    //     $data_param = [

    //         'submenu','menu','UMapelMst','user'

    //     ];

    //     return view('master/detailhasil')->with(compact($data_param)); 

    // }



    // public function lihatdetailhasilkecermatan($id)

    // {

    //     $id = Crypt::decrypt($id);

    //     $menu = "hasilujian";

    //     $submenu="";

    //     $UMapelMst = UPaketSoalKecermatanMst::find($id);

    //     $soalmst = UPaketSoalKecermatanSoalMst::where('fk_u_paket_soal_kecermatan_mst',$id)->get();

        

    //     $cekbenar = UPaketSoalKecermatanSoalDtl::where('fk_u_paket_soal_kecermatan_mst',$UMapelMst->id)->where('benar_salah',1)->get();

    //     $ceksalah = UPaketSoalKecermatanSoalDtl::where('fk_u_paket_soal_kecermatan_mst',$UMapelMst->id)->where('benar_salah',0)->get();

    //     $hitungsoaldtl = UPaketSoalKecermatanSoalDtl::where('fk_u_paket_soal_kecermatan_mst',$UMapelMst->id)->get();



    //     $data_param = [

    //         'submenu','menu','UMapelMst','soalmst','cekbenar','ceksalah','hitungsoaldtl'

    //     ];

    //     return view('master/detailhasilkecermatan')->with(compact($data_param)); 

        

    // }



    public function lihattransaksi($id)

    {
        
        $id = Crypt::decrypt($id);

        $menu = "user";

        $submenu="";

        $user=User::find($id);

        $data = Transaksi::where('fk_user_id',$id)->orderBy('expired','desc')->get();

      

        $data_param = [

            'submenu','menu','data','user'

        ];

        return view('master/lihattransaksi')->with(compact($data_param)); 

    }



   public function listtransaksi(Request $request, $jenis)
{
    $menu = "transaksi";
    $submenu = $jenis;

    if ($jenis == "paket") {

        $caridata = $request->caridata;
        $filter_status = $request->filter_status;

        // Base query
        $query = Transaksi::with(['user_r', 'paket_mst_r']);

        // Filter Status
if ($filter_status !== null && $filter_status !== '') {
    if ($filter_status == '0') {
        // Belum Bayar → status 0 atau 2
        $query->whereIn('status', [0, 2]);
    } else {
        $query->where('status', $filter_status);
    }
}

        // Pencarian
        if ($caridata) {
    $query->where(function ($q) use ($caridata) {
        $q->whereHas('user_r', function ($query) use ($caridata) {
            $query->where('name', 'LIKE', "%{$caridata}%")
                  ->orWhere('email', 'LIKE', "%{$caridata}%");
        })
        ->orWhere('merchant_order_id', 'LIKE', "%{$caridata}%")
        ->orWhereHas('paket_mst_r', function ($query) use ($caridata) {
            $query->where('judul', 'LIKE', "%{$caridata}%");
        });
    });
}

        // Ambil data
        $data = $query->orderBy('created_at', 'desc')->paginate(20);

        $datahadiah = "";

    } else {

        $data = "";
        $datahadiah = "";

    }

    $data_param = [
        'submenu', 'menu', 'data', 'datahadiah', 'jenis'
    ];
    
    // dd($data);

    return view('master/listtransaksi')->with(compact($data_param));
}



    public function hapustransaksi($jenis,$id)

    {

        $data['deleted_by'] = Auth::id();

        $data['deleted_at'] = Carbon::now()->toDateTimeString();

        $updateData = Transaksi::find($id)->update($data);
        logActivity(
            'Hapus Transaksi',
            'Menghapus transaksi #' . $id . ' oleh admin'
        );
        return response()->json([

            'status' => true,

            'message' => 'Transaksi berhasil dihapus'

        ]);

    }



    public function lihatsyarat($userid,$id)

    {

        $userid = Crypt::decrypt($userid);

        $id = Crypt::decrypt($id);

        $transaksi = Transaksi::find($id);

        $user=User::find($userid);

        $data = UEventSyarat::where('fk_event_mst',$transaksi->fk_event_mst_id)->where('fk_users',$userid)->get();

        $menu = "user";

        $submenu="";

        $data_param = [

            'submenu','menu','data','user'

        ];

        return view('master/lihatsyarat')->with(compact($data_param)); 

    }



    public function updatestatuspembayaran(Request $request, $id)
    {
        $data['status'] = $request->status[0];
        $data['updated_by'] = Auth::id();
        $data['updated_at'] = Carbon::now()->toDateTimeString();

        // Jika di-approve manual (status 1), set aktif_sampai berdasarkan masa aktif paket
        if ($request->status[0] == 1) {
            $trans = Transaksi::with('paket_mst_r')->find($id);
            if ($trans && $trans->paket_mst_r) {
                $paket = $trans->paket_mst_r;
                $now = Carbon::now();
                if (isset($paket->satuan_masa_aktif) && $paket->satuan_masa_aktif === 'unlimited') {
                    $data['aktif_sampai'] = null; // unlimited
                } elseif (isset($paket->masa_aktif) && isset($paket->satuan_masa_aktif)) {
                    switch ($paket->satuan_masa_aktif) {
                        case 'hari':
                            $data['aktif_sampai'] = $now->copy()->addDays($paket->masa_aktif)->toDateTimeString();
                            break;
                        case 'bulan':
                            $data['aktif_sampai'] = $now->copy()->addMonths($paket->masa_aktif)->toDateTimeString();
                            break;
                        case 'tahun':
                            $data['aktif_sampai'] = $now->copy()->addYears($paket->masa_aktif)->toDateTimeString();
                            break;
                        default:
                            $data['aktif_sampai'] = $now->copy()->addYears(1)->toDateTimeString();
                    }
                } else {
                    // Default 1 tahun jika tidak ada setting masa aktif
                    $data['aktif_sampai'] = Carbon::now()->addYears(1)->toDateTimeString();
                }
            } else {
                $data['aktif_sampai'] = Carbon::now()->addYears(1)->toDateTimeString();
            }
        }

        Transaksi::find($id)->update($data);
        $trans = Transaksi::with(['user_r','paket_mst_r'])->find($id);
        logActivity(
            'Update Status Pembayaran',
            auth()->user()->name . ' mengubah status transaksi #' . $id .
            ' milik user "' . ($trans->user_r->name ?? '-') . '" untuk paket "' . ($trans->paket_mst_r->judul ?? '-') . '" ' .
            'dengan nominal Rp ' . number_format($trans->harga, 0, ',', '.') .
            ' menjadi status ' . $request->status[0]
        );
        // Jika status diupdate ke 1 (success), proses komisi affiliate
        if ($request->status[0] == 1) {
            $trans = Transaksi::find($id);
            if ($trans) {
                $affiliateUserId = $trans->affiliate_user_id;
                if ($affiliateUserId) {
                    $affiliateUser = User::find($affiliateUserId);
                    if ($affiliateUser && $affiliateUser->affiliate_status == 'active') {
                        $commissionRate = $affiliateUser->affiliate_commission ?? 0;
                        $harga = $trans->harga;
                        $komisi = ($commissionRate <= 100) ? ($harga * $commissionRate / 100) : $commissionRate;

                        $affiliateUser->affiliate_balance += $komisi;
                        $affiliateUser->updated_at = Carbon::now()->toDateTimeString();
                        $affiliateUser->save();

                        // Opsional: Log atau notifikasi, misal kirim email ke affiliate
                         Log::info("Komisi ditambahkan: {$komisi} untuk user {$affiliateUserId} dari transaksi {$id}");
                    }
                }
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Status berhasil diperbarui'
        ]);
    }



    // public function updatestatushadiah(Request $request, $id)

    // {

    //     $data['no_resi'] = $request->no_resi[0];

    //     $data['status_kirim'] = $request->status_kirim[0];

    //     $data['status'] = $request->status[0];

    //     $data['updated_by'] = Auth::id();

    //     $data['updated_at'] = Carbon::now()->toDateTimeString();



    //     TransaksiHadiah::find($id)->update($data);



    //     return response()->json([

    //         'status' => true,

    //         'message' => 'Status berhasil diperbarui'

    //     ]);

    // }



    // public function rankingpaket($id){

    //     $id = Crypt::decrypt($id);

    //     $menu = "kerjakansoal";

    //     $submenu="";

    //     $datapaket = PaketSoalMst::find($id);



    //     $extend = "layouts.SkydashAdmin";



    //     $udatapaket =UMapelMst::select('*', DB::raw('AVG(nilai) as totalnilai'))->where('fk_paket_soal_mst',$id)->where('is_mengerjakan',0)->groupBy('fk_user_id')->orderBy('totalnilai','desc')->get();

                 

    //     $data_param = [

    //         'submenu','menu','datapaket','udatapaket','extend'

    //     ];

    //     return view('user/rankingpaket')->with(compact($data_param)); 

    // }

    // public function rankingpaketkec($id){

    //     $id = Crypt::decrypt($id);

    //     $menu = "kerjakansoal";

    //     $submenu="";

    //     $datapaket = PaketSoalKecermatanMst::find($id);

    //     $extend = "layouts.SkydashAdmin";



    //     $udatapaket =UPaketSoalKecermatanMst::select('*', DB::raw('AVG(nilai) as totalnilai'))->where('fk_paket_soal_kecermatan_mst',$id)->where('is_mengerjakan',2)->groupBy('fk_user_id')->orderBy('totalnilai','desc')->get();

                 

    //     $data_param = [

    //         'submenu','menu','datapaket','udatapaket','extend'

    //     ];

    //     return view('user/rankingpaketkec')->with(compact($data_param)); 

    // }

   public function export(Request $request)
  {
      $caridata = $request->caridata;
      $filter_status = $request->filter_status;
      $filter_start_date = $request->filter_start_date;
      $filter_end_date = $request->filter_end_date;

      // Gunakan query yang sama dengan index
      $query = User::query();

      // Filter user level dan role
      $query->where(function($q) {
          $q->where('user_level', '<>', 1)
            ->orWhere('role_id', '!=', null);
      });

      // Filter pencarian
      if ($caridata) {
          $query->where(function ($q) use ($caridata) {
              $q->where('username', 'LIKE', '%' . $caridata . '%')
                ->orWhere('name', 'LIKE', '%' . $caridata . '%');
          });
      }

      // Filter tanggal created_at
      if ($filter_start_date) {
          $query->whereDate('created_at', '>=', $filter_start_date);
      }
      if ($filter_end_date) {
          $query->whereDate('created_at', '<=', $filter_end_date);
      }

      // Tambah count transaksi
      $query->withCount(['transaksi as paid_transactions' => function ($q) {
          $q->where('status', 1);
      }]);

      // Filter status pembayaran
      if ($filter_status === 'paid') {
          $query->having('paid_transactions', '>', 0);
      } elseif ($filter_status === 'unpaid') {
          $query->having('paid_transactions', '=', 0);
      }

      $users = $query->orderBy('user_level', 'asc')->get();

      return Excel::download(new \App\Exports\UserExport($users), 'users.xlsx');
  }
}