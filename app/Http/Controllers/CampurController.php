<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterProvinsi;
use App\Models\MasterKabupaten;
use App\Models\MasterKecamatan;
use App\Models\PaketSubkategori;
use App\Models\UserAlamat;
use App\Models\User;
use App\Models\Template;
use Carbon\Carbon;
use Auth;
use App\Mail\RegisterEmailAwal;
use App\Mail\RegisterEmail;
use App\Mail\ResetPassword;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Kavist\RajaOngkir\Facades\RajaOngkir;
use DB;

class CampurController extends Controller
{
    public function index()
    {
        return view('utama.Home');
    }
public function storeregister(Request $request)
{
    DB::beginTransaction();

    try {

        $template = Template::where('id','<>','~')->first();

        /* ===============================
         * 1. VALIDASI EMAIL
         * =============================== */
        if (User::where('username', $request->email)->exists()) {
            return response()->json([
                'status'  => false,
                'message' => 'Email sudah digunakan'
            ], 422);
        }

        /* ===============================
         * 2. SIAPKAN DATA USER
         * =============================== */
        $data = [
            'username'   => $request->email,
            'name'       => $request->name,
            'email'      => $request->email,
            'no_wa'      => $request->no_wa,
            'provinsi'   => $request->provinsi,
            'kabupaten'  => $request->kabupaten,
            'nik'        => $request->nik,
            'user_level' => 2,
            'is_active'  => 1,
            'univ_tujuan'=> $request->univ_tujuan,
            'nama_kampus'=> $request->nama_kampus,
            'password'   => bcrypt($request->password),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];

        /* ===============================
         * 3. AFFILIATE FROM
         * =============================== */
        $data['affiliate_from_user_id'] = null;
        if (!empty($request->affiliate_code)) {
            $referrer = User::where('affiliate_code', $request->affiliate_code)->first();
            if ($referrer) {
                $data['affiliate_from_user_id'] = $referrer->id;
            }
        }

        $data['affiliate_status']     = 'active';
        $data['affiliate_commission'] = 0.00;
        $data['affiliate_balance']    = 0.00;

        /* ===============================
         * 4. CREATE USER
         * =============================== */
        $user = User::create($data);

        if (!$user) {
            throw new \Exception('Gagal menyimpan data user');
        }

        /* ===============================
         * 5. GENERATE AFFILIATE CODE
         * =============================== */
        do {
            $affiliateCode = 'AFFU' . Carbon::now()->timestamp . rand(100, 999);
        } while (User::where('affiliate_code', $affiliateCode)->exists());

        $user->update([
            'affiliate_code' => $affiliateCode,
            'affiliate_link' => url('/buatakun/' . $affiliateCode),
        ]);

        /* ===============================
         * 6. AUTO LOGIN
         * =============================== */
        Auth::login($user);

        DB::commit();

        $intended = session()->pull('url.intended', url('/home'));

        return response()->json([
            'status'   => true,
            'message'  => 'Registrasi berhasil. Mengalihkan...',
            'redirect' => $intended
        ]);

    } catch (\Throwable $e) {

        DB::rollBack();

        // Logging (opsional tapi sangat disarankan)
        \Log::error('REGISTER ERROR', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'status'  => false,
            'message' => 'Terjadi kesalahan sistem. Silakan coba kembali.'
        ], 500);
    }
}

    public function lupapassword()
    {
        $user = "";
        $data_param = [
            'user'
        ];  
        return view('auth/lupapassword')->with(compact($data_param));
    }
    public function aktivasi($id)
    {
        $iduser = Crypt::decrypt($id);
        $data['is_active'] = 1;
        $data['email_verified_at'] = Carbon::now()->toDateTimeString();
        $data['updated_by'] = $iduser;
        $data['updated_at'] = Carbon::now()->toDateTimeString();

        User::find($iduser)->update($data);

        return view('utama/Aktivasi');
    }
    
    public function getsubkategori(Request $request)
    {
        $datasub = PaketSubkategori::where('fk_paket_kategori',$request->val)->get(['id AS id', 'judul as text'])->toArray();
        return response()->json([
            'status' => true,
            'datasub' => $datasub
        ]);
    }

    public function getKabupaten(Request $request)
    {
        $provinsiId = $request->valProvinsi ?? $request->provinsi ?? $request->id_prov ?? $request->id;
        $kabupaten = MasterKabupaten::where('id_prov', $provinsiId)->get(['id_kab AS id', 'nama as text'])->toArray();

        return response()->json([
            'status' => true,
            'kabupaten' => $kabupaten
        ]);
    }
    public function getKecamatan(Request $request)
    {
        $kabupatenId = $request->valKab ?? $request->kabupaten ?? $request->id_kab ?? $request->id;
        $kecamatan = MasterKecamatan::where('id_kab', $kabupatenId)->get(['id_kec AS id', 'nama as text'])->toArray();

        return response()->json([
            'status' => true,
            'kecamatan' => $kecamatan
        ]);
    }
    public function cekusername(Request $request)
    { 
        $cekUsername = User::where('username','=',$request->username)->get();
        $jumlah = count($cekUsername); 
        if ($jumlah>0) {
            return response()->json([
                'status' => false
            ]);
        }else{
            return response()->json([
                'status' => true
            ]);
        }
    }
    public function resetpassword(Request $request)
    {
        $template = Template::where('id','<>','~')->first();
        $random   = Str::random(6);
        $user     = User::where('username', $request->username)->first();

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User tidak ditemukan!'
            ]);
        }

        if ($user->is_active != 1) {
            return response()->json([
                'status'  => false,
                'message' => 'User belum aktif!'
            ]);
        }

        $updatedata = User::find($user->id)->update([
            'password'   => bcrypt($random),
            'updated_by' => Auth::id(),
            'updated_at' => now(),
        ]);

        if ($updatedata) {

            // kirim email
            $dataemail = [
                'nama'     => $user->name,
                'email'    => $request->username,
                'password' => $random,
                'namaweb'  => $template->nama,
                'emailweb' => $template->email,
                'notlp'    => $template->no_hp
            ];

            $mail = new ResetPassword($dataemail);
            Mail::to($request->username)->send($mail);

            // ✅ LOG HANYA BERHASIL
            DB::table('activity_logs')->insert([
                'user_id'    => $user->id,
                'user_name'  => $user->name,
                'activity'   => 'Reset Password',
                'description'=> 'User melakukan reset password via email',
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Berhasil reset password. Silahkan cek email inbox/spam'
            ]);

        } else {

            return response()->json([
                'status'  => false,
                'message' => 'Gagal. Mohon coba kembali!'
            ]);
        }
    }

    public function getalamat(Request $request)
    {
        $search = $request->search;

        if($search == ''){
            $data = UserAlamat::select('id', DB::raw('CONCAT(alamat_lengkap, " [", nama_penerima,"-",no_hp_penerima,"]") AS text'))->where('fk_user_id',Auth::id())->where('status',1)->orderBy('created_at','desc')->get()->toArray();
        }else{
            $data = UserAlamat::where('fk_user_id',Auth::id())->where('status',1)->where('alamat_lengkap', 'like', '%' .$search . '%')->orderBy('alamat_lengkap','asc')->get(['id AS id', 'alamat_lengkap as text'])->toArray();
        }
        
        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    public function getprovinsiro(Request $request)
    {
        $search = $request->search;

        if($search == ''){
            $provinsi = RajaOngkir::provinsi()->all();
        }else{
            $provinsi = RajaOngkir::provinsi()->search($search)->get();
        }
  
        return response()->json([
            'status' => true,
            'data' => $provinsi
        ]);
    }

    public function getkabupatenro(Request $request)
    {
        if($request->provid){

            $search = $request->search;

            if($search == ''){
                $kabupaten = RajaOngkir::kota()->dariProvinsi($request->provid)->get();
            }else{
                $kabupaten = RajaOngkir::kota()->dariProvinsi($request->provid)->search($search)->get();
            }

        }else{
            $kabupaten = "";
        }

        return response()->json([
            'status' => true,
            'data' => $kabupaten
        ]);
    }
    
}