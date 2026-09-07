<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
public function login(Request $request)
{
    $input = $request->all();

    $cekusername = User::where('username', $input['username'])->first();

    if ($cekusername) {

        if ($cekusername->is_active != 1) {
            return response()->json([
                'status'  => false,
                'message' => 'Akun belum aktif, harap cek inbox/spam email untuk aktivasi akun!'
            ]);
        }

        if (auth()->attempt([
            'username' => $input['username'],
            'password' => $input['password']
        ])) {

            $user = auth()->user();

            // ✅ LOG HANYA YANG BERHASIL
            DB::table('activity_logs')->insert([
                'user_id' => $user->id,
                'user_name' => $user->name, // atau $user->username
                'activity' => 'Login Berhasil',
                'description' => 'User login ke sistem',
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);

            // optional debug log (boleh dihapus kalau tidak perlu)
            Log::info('LOGIN SUCCESS', [
                'user_id' => $user->id
            ]);

            $intended = session()->pull('url.intended', url('/home'));

            return response()->json([
                'status'   => true,
                'message'  => 'Login berhasil!',
                'redirect' => $intended
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Password salah!'
            ]);
        }

    } else {
        return response()->json([
            'status'  => false,
            'message' => 'User belum terdaftar!'
        ]);
    }
}

public function logout(Request $request)
{
    $user = Auth::user();

    if ($user) {
        DB::table('activity_logs')->insert([
            'user_id' => $user->id,
            'user_name' => $user->name, // atau username
            'activity' => 'Logout',
            'description' => 'User logout dari sistem',
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);
    }

    Auth::logout();

    return redirect('https://apps.utbk.or.id/');
}
}
