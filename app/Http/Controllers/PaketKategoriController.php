<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketKategori;
use App\Models\PaketSubkategori;
use Carbon\Carbon;
use Auth;
use DB;

class PaketKategoriController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Helper: Generate perubahan field (before -> after)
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
     * Helper: Simpan log ke database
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
        $submenu = 'paketkategori';

        $data = PaketKategori::orderBy('created_at','desc')->get();

        $data_param = [
            'menu','submenu','data'
        ];

        return view('master/paketkategori')->with(compact($data_param));
    }

    public function store(Request $request)
    {
        $data = [
            'judul'      => $request->judul_add,
            'ket'        => $request->ket_add,
            'created_by' => Auth::id(),
            'created_at' => Carbon::now()->toDateTimeString(),
            'updated_by' => Auth::id(),
            'updated_at' => Carbon::now()->toDateTimeString(),
        ];

        $createdata = PaketKategori::create($data);

        if ($createdata) {

            $this->logActivityDB(
                'Tambah Kategori Paket',
                'Admin "' . auth()->user()->name . '" menambahkan kategori "' . $data['judul'] . '"'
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
        $kategoriLama = PaketKategori::find($id);

        $data = [
            'judul'      => $request->judul[0],
            'ket'        => $request->ket[0],
            'updated_by' => Auth::id(),
            'updated_at' => Carbon::now()->toDateTimeString(),
        ];

        $updatedata = PaketKategori::find($id)->update($data);

        if ($updatedata) {

            $changes = $this->generateLogChanges($kategoriLama, $data);

            $this->logActivityDB(
                'Update Kategori Paket',
                'Admin "' . auth()->user()->name . '" mengubah kategori "' . $kategoriLama->judul . '" | Perubahan: ' . $changes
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
        $kategori = PaketKategori::find($id);

        if (!$kategori) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        $cekdata = PaketSubkategori::where('fk_paket_kategori', $id)->first();

        if (!$cekdata) {

            $data = [
                'deleted_by' => Auth::id(),
                'deleted_at' => Carbon::now()->toDateTimeString(),
            ];

            PaketKategori::find($id)->update($data);

            $this->logActivityDB(
                'Hapus Kategori Paket',
                'Admin "' . auth()->user()->name . '" menghapus kategori "' . $kategori->judul . '" (ID: ' . $id . ')'
            );

            return response()->json([
                'status' => true,
                'message' => 'Data berhasil dihapus'
            ]);
        }

        // gagal hapus karena masih dipakai
        $this->logActivityDB(
            'Gagal Hapus Kategori Paket',
            'Gagal menghapus kategori "' . $kategori->judul . '" karena masih memiliki subkategori'
        );

        return response()->json([
            'status' => false,
            'message' => 'Kategori masih memiliki subkategori'
        ]);
    }
}