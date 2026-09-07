<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriSoal;
use App\Models\PaketSoalKtg;
use Carbon\Carbon;
use Auth;
use DB;

class KategoriSoalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Helper perubahan data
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
     * Helper log ke DB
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
        $menu    = 'master';
        $submenu = 'kategorisoal';

        $data = KategoriSoal::orderBy('created_at', 'desc')
            ->when(request('search'), function($q){
                return $q->where('judul', 'like', '%'.request('search').'%');
            })
            ->paginate(10);

        $data->appends(request()->query());

        return view('master.kategorisoal', compact('menu','submenu','data'));
    }

    public function store(Request $request)
    {
        $data = [
            'judul' => $request->judul_add,
            'ket'   => $request->ket_add,
            'created_by' => Auth::id(),
            'created_at' => now(),
            'updated_by' => Auth::id(),
            'updated_at' => now(),
        ];

        $created = KategoriSoal::create($data);

        if ($created) {
            $this->logActivityDB(
                'Tambah Kategori Soal',
                'Admin "' . auth()->user()->name . '" menambahkan kategori soal "' . $data['judul'] . '"'
            );
        }

        return response()->json(['status'=>true,'message'=>'Berhasil menambahkan data']);
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriSoal::findOrFail($id);

        $data = [
            'judul' => $request->judul[0],
            'ket'   => $request->ket[0],
            'updated_by' => Auth::id(),
            'updated_at' => now(),
        ];

        $oldData = clone $kategori;

        $kategori->update($data);

        $changes = $this->generateLogChanges($oldData, $data);

        $this->logActivityDB(
            'Update Kategori Soal',
            'Admin "' . auth()->user()->name . '" mengubah kategori "' . $oldData->judul . '" | ' . $changes
        );

        return response()->json(['status'=>true,'message'=>'Data berhasil diubah']);
    }

    public function destroy($id)
    {
        $kategori = KategoriSoal::findOrFail($id);

        $cekdata = PaketSoalKtg::where('fk_kategori_soal',$id)->first();

        if ($cekdata) {

            $this->logActivityDB(
                'Gagal Hapus Kategori Soal',
                'Admin "' . auth()->user()->name . '" gagal menghapus kategori "' . $kategori->judul . 
                '" karena masih digunakan di paket soal'
            );

            return response()->json([
                'status' => false,
                'message' => 'Kategori masih digunakan pada paket soal'
            ]);
        }

        $kategori->update([
            'deleted_by' => Auth::id(),
            'deleted_at' => now(),
        ]);

        $this->logActivityDB(
            'Hapus Kategori Soal',
            'Admin "' . auth()->user()->name . '" menghapus kategori "' . $kategori->judul . '" (ID: ' . $id . ')'
        );

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}