<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Template;
use Kavist\RajaOngkir\Facades\RajaOngkir;
use Carbon\Carbon;
use Auth;
use Hash;
use DB;
use File;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function tmp()
    {
        $template = Template::where('id', '<>', '~')->get();
        try {
            $provinsi = RajaOngkir::provinsi()->all();
        } catch (\Kavist\RajaOngkir\Exceptions\BasicHttpClientException $e) {
            $provinsi = [];
        }
        $kabupaten = [];
        if ($template->isNotEmpty() && !empty($template[0]->fk_provinsi)) {
            try {
                $kabupaten = RajaOngkir::kota()->dariProvinsi($template[0]->fk_provinsi)->get();
            } catch (\Kavist\RajaOngkir\Exceptions\BasicHttpClientException $e) {
                \Log::error('RajaOngkir City Error: ' . $e->getMessage());
            }
        }
        $menu = "template";
        $submenu = "";
        $data_param = [
            'submenu', 'menu', 'template', 'provinsi', 'kabupaten'
        ];

        return view('master/template')->with(compact($data_param));
    }
  
  	/*public function tmp()
    {
        $template = Template::where('id','<>','~')->get();
        $provinsi = RajaOngkir::provinsi()->all();
        if($template[0]->fk_provinsi){
            $kabupaten = RajaOngkir::kota()->dariProvinsi($template[0]->fk_provinsi)->get();
        }else{
            $kabupaten = "";
        }
        $menu = "template";
        $submenu="";
        $data_param = [
            'submenu','menu','template','provinsi','kabupaten'
        ];

        return view('master/template')->with(compact($data_param));
    }*/

   public function updatetmp(Request $request, $id)
  {
      $old = Template::find($id);

      $data['nama'] = $request->nama[0];
      $data['email'] = $request->email[0];
      $data['no_hp'] = $request->no_hp[0];
      $data['alamat'] = $request->alamat[0];
      $data['fk_provinsi'] = $request->fk_provinsi ?: null;
      $data['fk_kabupaten'] = $request->fk_kabupaten ?: null;
      $data['copyright'] = $request->copyright[0];

      // ======================
      // LOGO BESAR
      // ======================
      if($request->file("logo_besar")){
          if ($files = $request->file("logo_besar")[0]) {

              if ($old->logo_besar) {
                  File::delete($old->logo_besar);
              }

              $data['logo_besar'] = $this->storeUploadedFile($files, 'image/upload/logo/', 'Logo_Besar', ['jpg', 'jpeg', 'png', 'webp']);

              DB::table('activity_logs')->insert([
                  'user_id'    => auth()->id(),
                  'user_name'  => auth()->user()->name,
                  'activity'   => 'Update Logo Besar',
                  'description'=> 'Mengubah logo besar dari "' . ($old->logo_besar ?? '-') . '" menjadi "' . $data['logo_besar'] . '"',
                  'ip_address' => request()->ip(),
                  'url'        => request()->fullUrl(),
                  'method'     => request()->method(),
                  'user_agent' => request()->userAgent(),
                  'created_at' => now(),
                  'updated_at' => now(),
              ]);
          }
      }

      // ======================
      // LOGO KECIL
      // ======================
      if($request->file("logo_kecil")){
          if ($files = $request->file("logo_kecil")[0]) {

              if ($old->logo_kecil) {
                  File::delete($old->logo_kecil);
              }

              $data['logo_kecil'] = $this->storeUploadedFile($files, 'image/upload/logo/', 'Logo_Kecil', ['jpg', 'jpeg', 'png', 'webp']);

              DB::table('activity_logs')->insert([
                  'user_id'    => auth()->id(),
                  'user_name'  => auth()->user()->name,
                  'activity'   => 'Update Logo Kecil',
                  'description'=> 'Mengubah logo kecil dari "' . ($old->logo_kecil ?? '-') . '" menjadi "' . $data['logo_kecil'] . '"',
                  'ip_address' => request()->ip(),
                  'url'        => request()->fullUrl(),
                  'method'     => request()->method(),
                  'user_agent' => request()->userAgent(),
                  'created_at' => now(),
                  'updated_at' => now(),
              ]);
          }
      }

      // ======================
      // GENERATE CHANGE FIELD
      // ======================
      $changes = [];
      foreach ($data as $field => $value) {
          if (isset($old->$field) && $old->$field != $value) {
              $changes[] = ucfirst($field) . ': "' . ($old->$field ?? '-') . '" → "' . ($value ?? '-') . '"';
          }
      }

      $data['updated_by'] = Auth::id();
      $data['updated_at'] = Carbon::now()->toDateTimeString();

      $updatedata = Template::find($id)->update($data);

      if($updatedata){

          // LOG UTAMA
          DB::table('activity_logs')->insert([
              'user_id'    => auth()->id(),
              'user_name'  => auth()->user()->name,
              'activity'   => 'Update Template',
              'description'=> 'Mengubah data template ID ' . $id .
                              ' | Perubahan: ' . (count($changes) ? implode(', ', $changes) : 'Tidak ada perubahan'),
              'ip_address' => request()->ip(),
              'url'        => request()->fullUrl(),
              'method'     => request()->method(),
              'user_agent' => request()->userAgent(),
              'created_at' => now(),
              'updated_at' => now(),
          ]);

          return response()->json([
              'status' => true,
              'message' => 'Data berhasil diubah'
          ]);
      }else{
          return response()->json([
              'status' => false,
              'message' => 'Gagal. Mohon coba kembali!'
          ]);
      }
  }
    // public function index()
    // {
    //     $menu = "adminhome";
    //     $submenu="";
    //     $user = User::where('user_level',2)->get();
    //     $data_param = [
    //         'submenu','menu','user'
    //     ];

    //     return view('admin/AdminHome')->with(compact($data_param));
    // }
}
