<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketKategori;
use App\Models\PaketSubkategori;
use App\Models\PaketMst;
use Carbon\Carbon;
use Auth;
use DB;

class PaketSubkategoriController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Helper: perubahan before → after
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
     * Helper: insert log ke database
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

    public function index($id)
    {
        $menu = 'master';
        $submenu = 'paketkategori';

        $kategori = PaketKategori::find($id);
        $data = PaketSubkategori::where('fk_paket_kategori',$id)
                    ->orderBy('created_at','desc')
                    ->get();

        $data_param = [
            'menu','submenu','data','id','kategori'
        ];

        return view('master/paketsubkategori')->with(compact($data_param));
    }

    public function store(Request $request)
    {
        $kategori = PaketKategori::find($request->fk_paket_kategori);

        $data = [
            'fk_paket_kategori' => $request->fk_paket_kategori,
            'judul'             => $request->judul_add,
            'ket'               => $request->ket_add,
            'created_by'        => Auth::id(),
            'created_at'        => Carbon::now()->toDateTimeString(),
            'updated_by'        => Auth::id(),
            'updated_at'        => Carbon::now()->toDateTimeString(),
        ];

        $createdata = PaketSubkategori::create($data);

        if ($createdata) {

            $this->logActivityDB(
                'Tambah Subkategori Paket',
                'Admin "' . auth()->user()->name . '" menambahkan subkategori "' . $data['judul'] . 
                '" pada kategori "' . ($kategori->judul ?? '-') . '"'
            );

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menambahkan data'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal. Mohon coba kembali!'
        ]);
    }

    public function update(Request $request, $id)
    {
        $subkategoriLama = PaketSubkategori::find($id);
        $kategori = PaketKategori::find($subkategoriLama->fk_paket_kategori ?? null);

        $data = [
            'judul'      => $request->judul[0],
            'ket'        => $request->ket[0],
            'updated_by' => Auth::id(),
            'updated_at' => Carbon::now()->toDateTimeString(),
        ];

        $updatedata = PaketSubkategori::find($id)->update($data);

        if ($updatedata) {

            $changes = $this->generateLogChanges($subkategoriLama, $data);

            $this->logActivityDB(
                'Update Subkategori Paket',
                'Admin "' . auth()->user()->name . '" mengubah subkategori "' . $subkategoriLama->judul . 
                '" (Kategori: ' . ($kategori->judul ?? '-') . ') | Perubahan: ' . $changes
            );

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil diubah'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal. Mohon coba kembali!'
        ]);
    }

    public function destroy($id)
    {
        $subkategori = PaketSubkategori::find($id);
        $kategori = PaketKategori::find($subkategori->fk_paket_kategori ?? null);

        if (!$subkategori) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        $cekdata = PaketMst::where('fk_paket_subkategori',$id)->first();

        if ($cekdata) {

            $this->logActivityDB(
                'Gagal Hapus Subkategori Paket',
                'Gagal menghapus subkategori "' . $subkategori->judul . 
                '" karena masih digunakan pada paket'
            );

            return response()->json([
                'status' => false,
                'message' => 'Subkategori masih digunakan pada paket'
            ]);
        }

        $data = [
            'deleted_by' => Auth::id(),
            'deleted_at' => Carbon::now()->toDateTimeString(),
        ];

        PaketSubkategori::find($id)->update($data);

        $this->logActivityDB(
            'Hapus Subkategori Paket',
            'Admin "' . auth()->user()->name . '" menghapus subkategori "' . $subkategori->judul . 
            '" dari kategori "' . ($kategori->judul ?? '-') . '" (ID: ' . $id . ')'
        );

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}