<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\KodePotongan;
use App\Models\Transaksi;
use Carbon\Carbon;
use Auth;
use DB;

class KodePotonganController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Helper perubahan
     */
    private function generateLogChanges($old, $new)
    {
        $changes = [];

        foreach ($new as $field => $value) {
            if (isset($old->$field) && $old->$field != $value) {
                $changes[] = ucfirst($field) . ': "' . $old->$field . '" → "' . $value . '"';
            }
        }

        return count($changes) ? implode(', ', $changes) : 'Tidak ada perubahan';
    }

    /**
     * Helper log DB
     */
    private function logActivityDB($activity, $description)
    {
        DB::table('activity_logs')->insert([
            'user_id'    => auth()->id(),
            'user_name'  => auth()->user()->name ?? 'System',
            'activity'   => $activity,
            'description'=> $description,
            'ip_address' => request()->ip(),
            'url'        => request()->fullUrl(),
            'method'     => request()->method(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function index()
    {
        $menu = 'master';
        $submenu='kodepotongan';

        $datauser = User::where('user_level',2)
            ->where('is_active',1)
            ->orderBy('name','asc')->get();

        $data = KodePotongan::orderBy('status','desc')
            ->orderBy('jenis','desc')
            ->orderBy('created_at','desc')->get();

        return view('master/kodepotongan', compact('menu','submenu','data','datauser'));
    }

    public function store(Request $request)
    {
        // CEK DUPLIKAT KODE
        $cekkode = KodePotongan::where('kode',$request->kode_add)->first();
        if($cekkode){

            $this->logActivityDB(
                'Gagal Tambah Voucher',
                'Kode "' . $request->kode_add . '" sudah digunakan'
            );

            return response()->json([
                'status' => false,
                'message' => 'Kode sudah ada'
            ]);
        }

        // VALIDASI USER
        if($request->jenis_add == 1){
            $data['fk_user'] = null;
        } else {
            $cekuser = KodePotongan::where('fk_user',$request->fk_user_add)->first();
            if($cekuser){

                $this->logActivityDB(
                    'Gagal Tambah Voucher',
                    'User sudah memiliki voucher khusus (User ID: ' . $request->fk_user_add . ')'
                );

                return response()->json([
                    'status' => false,
                    'message' => 'User sudah punya voucher'
                ]);
            }
            $data['fk_user'] = $request->fk_user_add;
        }

        // UPLOAD GAMBAR
        if ($request->file("gambar_add")) {
            $files = $request->file("gambar_add");
            $data['gambar'] = $this->storeUploadedFile($files, 'image/upload/voucher/', 'Voucher', ['jpg', 'jpeg', 'png', 'webp']);
        }

        $data['jenis'] = $request->jenis_add;
        $data['kode'] = $request->kode_add;
        $data['tipe'] = $request->tipe_add;

        if($request->tipe_add == 1){
            $data['jumlah'] = $request->harga_add;
        } else {
            $data['jumlah'] = $request->persen_add;
        }

        $data['ket'] = $request->ket_add;
        $data['created_by'] = Auth::id();
        $data['created_at'] = now();
        $data['updated_by'] = Auth::id();
        $data['updated_at'] = now();

        $created = KodePotongan::create($data);

        if($created){
            $this->logActivityDB(
                'Tambah Voucher',
                'Admin "' . auth()->user()->name . '" membuat kode "' . $data['kode'] . 
                '" | Tipe: ' . ($data['tipe']==1 ? 'Nominal' : 'Persen') .
                ' | Nilai: ' . $data['jumlah']
            );
        }

        return response()->json(['status'=>true,'message'=>'Berhasil']);
    }

    public function update(Request $request)
    {
        $id = $request->iddata[0];

        $voucher = KodePotongan::findOrFail($id);

        // CEK DUPLIKAT
        $cekkode = KodePotongan::where('id','<>',$id)
            ->where('kode',$request->kode[0])->first();

        if($cekkode){

            $this->logActivityDB(
                'Gagal Update Voucher',
                'Kode "' . $request->kode[0] . '" sudah digunakan'
            );

            return response()->json(['status'=>false,'message'=>'Kode sudah ada']);
        }

        $data = [];

        if($request->file("gambar")){
            $files = $request->file("gambar")[0];
            $data['gambar'] = $this->storeUploadedFile($files, 'image/upload/voucher/', 'Voucher', ['jpg', 'jpeg', 'png', 'webp']);
        }

        $data['kode'] = $request->kode[0];
        $data['tipe'] = $request->tipe[0];
        $data['status'] = $request->status[0];

        if($request->tipe[0] == 1){
            $data['jumlah'] = $request->harga[0];
        } else {
            $data['jumlah'] = $request->persen[0];
        }

        $data['ket'] = $request->ket[0];
        $data['updated_by'] = Auth::id();
        $data['updated_at'] = now();

        $old = clone $voucher;

        $voucher->update($data);

        $changes = $this->generateLogChanges($old, $data);

        $this->logActivityDB(
            'Update Voucher',
            'Admin "' . auth()->user()->name . '" mengubah voucher "' . $old->kode . '" | ' . $changes
        );

        return response()->json(['status'=>true,'message'=>'Berhasil diubah']);
    }

    public function destroy(Request $request)
    {
        $id = $request->iddata[0];

        $voucher = KodePotongan::findOrFail($id);

        $cek = Transaksi::where('fk_promo_id',$id)->first();

        if($cek){

            $this->logActivityDB(
                'Gagal Hapus Voucher',
                'Voucher "' . $voucher->kode . '" tidak bisa dihapus karena sudah digunakan transaksi'
            );

            return response()->json([
                'status'=>false,
                'message'=>'Sudah digunakan'
            ]);
        }

        $voucher->update([
            'deleted_by' => Auth::id(),
            'deleted_at' => now(),
        ]);

        $this->logActivityDB(
            'Hapus Voucher',
            'Admin "' . auth()->user()->name . '" menghapus voucher "' . $voucher->kode . '" (ID: '.$id.')'
        );

        return response()->json([
            'status'=>true,
            'message'=>'Berhasil dihapus'
        ]);
    }
}