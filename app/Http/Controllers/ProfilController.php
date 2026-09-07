<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PaketMst;
use App\Models\MasterSoal;
use App\Models\Informasi;
use App\Models\Transaksi;
use App\Models\TestimoniMst;
use App\Models\KodePotongan;
use App\Http\Middleware\TrackUserActivity;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Auth;
use Hash;
use File;
use Illuminate\Support\Facades\Log;

class ProfilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $menu = "home";
        $submenu = "";

        $userlevel = auth()->user()->user_level;

        // ================= ADMIN =================
        if ($userlevel == 1) {
            $user = User::where('user_level','<>',1)->get();

            $onlineUsers   = TrackUserActivity::getOnlineUsers();
            $activityStats = TrackUserActivity::getActivityStats();

            $totalUser       = User::where('user_level', 2)->count();
            $totalPaket      = PaketMst::where('status', 1)->count();
            $totalSoal       = MasterSoal::count();
            $totalTransaksi  = Transaksi::where('status', 1)->count();
            $pendapatanTotal = Transaksi::where('status', 1)->sum('harga');

            $transaksiTerbaru = Transaksi::with(['user_r', 'paket_mst_r'])
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->limit(8)
                ->get();

            $userTerbaru = User::where('user_level', 2)
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();

            $grafikTransaksi = [];
            for ($i = 6; $i >= 0; $i--) {
                $tanggal = Carbon::now()->subDays($i)->format('Y-m-d');
                $label   = Carbon::now()->subDays($i)->locale('id')->isoFormat('D MMM');
                $total   = Transaksi::where('status', 1)
                    ->whereDate('created_at', $tanggal)
                    ->sum('harga');
                $grafikTransaksi[] = ['label' => $label, 'total' => (int) $total];
            }

            return view('home/admin', compact(
                'menu', 'submenu',
                'user', 'onlineUsers', 'activityStats',
                'totalUser', 'totalPaket', 'totalSoal', 'totalTransaksi', 'pendapatanTotal',
                'transaksiTerbaru', 'userTerbaru', 'grafikTransaksi'
            ));
        }

        // ================= USER =================
        if ($userlevel == 2) {

            $startOfWeek = Carbon::now()->startOfWeek();
            $endOfWeek   = Carbon::now()->endOfWeek();

            $totalAktivitasMingguan = DB::table('u_mapel_mst')
                ->where('fk_user_id', auth()->id())
                ->where('is_mengerjakan', 0)
                ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                ->count();

            $hariAktif = DB::table('u_mapel_mst')
                ->where('fk_user_id', auth()->id())
                ->where('is_mengerjakan', 0)
                ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                ->select(DB::raw('DATE(created_at) as tanggal'))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->count();

            $rataRataHarian = $hariAktif > 0
                ? (int) round($totalAktivitasMingguan / $hariAktif)
                : 0;

            $grafikMingguan = DB::table('u_mapel_mst')
                ->select(
                    DB::raw('DAYOFWEEK(created_at) as hari'),
                    DB::raw('COUNT(*) as total_aktivitas')
                )
                ->where('fk_user_id', auth()->id())
                ->where('is_mengerjakan', 0)
                ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                ->groupBy(DB::raw('DAYOFWEEK(created_at)'))
                ->pluck('total_aktivitas', 'hari');

            $hariMap = [2=>'Sen',3=>'Sel',4=>'Rab',5=>'Kam',6=>'Jum',7=>'Sab',1=>'Min'];
            $dataGrafik = [];

            foreach ($hariMap as $dayNum => $label) {
                $dataGrafik[] = (int) ($grafikMingguan[$dayNum] ?? 0);
            }

            $paketall = PaketMst::where('status',1)->count();
            $voucher  = KodePotongan::orderBy('created_at','desc')->get();
            $informasi = Informasi::orderBy('created_at','desc')->get();
            $users = User::count();

            $pdn = Transaksi::where('fk_user_id', auth()->id())
                ->where('status', 1)->count();

            $pln = MasterSoal::count();

            $ppm = PaketMst::whereHas('subkategori_r', fn ($q) =>
                $q->where('judul', 'Paket Pendalaman'))->count();

            $pj = PaketMst::whereHas('subkategori_r', fn ($q) =>
                $q->where('judul', 'Paket Jurusan'))->count();

            $tka = PaketMst::whereHas('subkategori_r', fn ($q) =>
                $q->where('judul', 'Paket TKA'))->count();

            $transaksi = Transaksi::where('status',1)
                ->where('aktif_sampai','>=',Carbon::now())
                ->where('fk_user_id',Auth::id())
                ->get();

            $testimoni = TestimoniMst::where('is_active', 1)
                ->orderBy('urutan', 'asc')
                ->limit(6)
                ->get();

            $paketTerbaru = PaketMst::where('status', 1)
                ->where('is_gratis', '!=', 1)
                ->orderBy('created_at', 'desc')
                ->limit(6)
                ->get();

            return view('home/user', compact(
                'menu','submenu','pdn','pln','ppm','pj','tka',
                'transaksi','voucher','informasi','paketall','users',
                'totalAktivitasMingguan','rataRataHarian','dataGrafik','testimoni',
                'paketTerbaru'
            ));
        }

        // ================= AFFILIATE =================
        if ($userlevel == 3) {
            $user = User::where('user_level',4)
                ->where('fk_affiliate',Auth::id())
                ->get();

            $onlineUsers   = TrackUserActivity::getOnlineUsers();
            $activityStats = TrackUserActivity::getActivityStats();

            return view('home/admin', compact(
                'menu',
                'submenu',
                'user',
                'onlineUsers',
                'activityStats'
            ));
        }
    }

    // ================= API =================

    public function getOnlineUsers(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $page    = $request->get('page', 1);

        return response()->json(
            TrackUserActivity::getPaginatedOnlineUsers($perPage, $page)
        );
    }

    public function getActivityStats()
    {
        return response()->json(
            TrackUserActivity::getActivityStats()
        );
    }
  
  
  	
    public function updateakun(Request $request)
    {
        $iduser=Auth::user()->id;
      
        $data['name'] = $request->input('name');

        User::find($iduser)->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil disimpan'
        ]);
    }

    public function updateprofil(Request $request)
{
    $iduser = Auth::user()->id;

    Log::info('=== UPDATE PROFIL START ===');
    Log::info('User ID: '.$iduser);

    $data = [];

    $data['jenis_kelamin'] = $request->input('jenis_kelamin');
    $data['pendidikan'] = $request->input('pendidikan');
    $data['jurusan'] = $request->input('jurusan');

    if ($request->input('ttl')) {
        try {
            $data['ttl'] = Carbon::createFromFormat('d-m-Y', $request->input('ttl'))->isoFormat('YYYY-MM-DD');
        } catch (\Exception $e) {
            Log::error('Format TTL salah: '.$e->getMessage());
        }
    }

    if ($request->input('no_wa')) $data['no_wa'] = $request->input('no_wa');
    if ($request->input('provinsi')) $data['provinsi'] = $request->input('provinsi');
    if ($request->input('kabupaten')) $data['kabupaten'] = $request->input('kabupaten');
    if ($request->input('kecamatan')) $data['kecamatan'] = $request->input('kecamatan');

    // =========================
    // DEBUG PHOTO UPLOAD
    // =========================
    Log::info('Has File photo? '.($request->hasFile('photo') ? 'YES' : 'NO'));

    if ($request->hasFile('photo')) {

        $file = $request->file('photo');

        Log::info('Original Name: '.$file->getClientOriginalName());
        Log::info('Size: '.$file->getSize());
        Log::info('Mime: '.$file->getMimeType());
        Log::info('Is Valid: '.($file->isValid() ? 'YES' : 'NO'));

        if (!$file->isValid()) {
            Log::error('Upload error code: '.$file->getError());
            return response()->json(['status'=>false,'message'=>'File tidak valid']);
        }
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, $allowedExtensions, true) || !@getimagesize($file->getRealPath())) {
            Log::warning('Upload photo ditolak: '.$file->getClientOriginalName());
            return response()->json(['status'=>false,'message'=>'File foto harus berupa JPG, PNG, atau WEBP yang valid']);
        }

        $filename = 'Photo_Profil_'.time().'_'.bin2hex(random_bytes(6)).'.'.$extension;

        $destinationPath = base_path('../upload');

        Log::info('Destination Path: '.$destinationPath);

        if (!File::exists($destinationPath)) {
            Log::warning('Folder upload belum ada, mencoba membuat...');
            File::makeDirectory($destinationPath, 0755, true);
        }

        if (!is_writable($destinationPath)) {
            Log::error('Folder tidak writable!');
        } else {
            Log::info('Folder writable OK');
        }

        $dataUser = User::find($iduser);

        if ($dataUser->photo) {
            $oldPath = base_path('../'.$dataUser->photo);
            Log::info('Old Photo Path: '.$oldPath);

            if (File::exists($oldPath)) {
                File::delete($oldPath);
                Log::info('Old photo deleted');
            } else {
                Log::warning('Old photo not found');
            }
        }

        try {
            $file->move($destinationPath, $filename);
            Log::info('File moved successfully');
            $data['photo'] = 'upload/'.$filename;
        } catch (\Exception $e) {
            Log::error('Move gagal: '.$e->getMessage());
        }
    }

    $update = User::find($iduser)->update($data);

    Log::info('Update result: '.($update ? 'SUCCESS' : 'FAILED'));
    Log::info('=== UPDATE PROFIL END ===');

    return response()->json([
        'status' => true,
        'message' => 'Data berhasil diubah'
    ]);
}


    public function updatepassword(Request $request)
    {
        $oldPassword     = $request->input('password');
        $newPassword     = bcrypt($request->input('passwordbaru'));
        $hashedPassword  = Auth::user()->password;
        $user            = Auth::user();
        $iduser          = $user->id;

        if ($hashedPassword == "") {

            User::find($iduser)->update([
                'password' => $newPassword
            ]);

            // ✅ LOG
            DB::table('activity_logs')->insert([
                'user_id'    => $user->id,
                'user_name'  => $user->name,
                'activity'   => 'Update Password',
                'description'=> 'User pertama kali set password',
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Password berhasil diubah'
            ]);

        } else {

            if (Hash::check($oldPassword, $hashedPassword)) {

                User::find($iduser)->update([
                    'password' => $newPassword
                ]);

                // ✅ LOG
                DB::table('activity_logs')->insert([
                    'user_id'    => $user->id,
                    'user_name'  => $user->name,
                    'activity'   => 'Update Password',
                    'description'=> 'User mengganti password',
                    'ip_address' => $request->ip(),
                    'created_at' => now(),
                ]);

                return response()->json([
                    'status'  => true,
                    'message' => 'Password berhasil diubah'
                ]);

            } else {

                // ❗ OPTIONAL: log gagal (recommended untuk security)
                DB::table('activity_logs')->insert([
                    'user_id'    => $user->id,
                    'user_name'  => $user->name,
                    'activity'   => 'Gagal Update Password',
                    'description'=> 'Password lama tidak sesuai',
                    'ip_address' => $request->ip(),
                    'created_at' => now(),
                ]);

                return response()->json([
                    'status'  => false,
                    'message' => 'Password sekarang tidak sesuai!'
                ]);
            }
        }
    }
}