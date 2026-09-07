<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterSoal;
use App\Models\KategoriSoal;
use App\Models\PaketSoalDtl;
use App\Imports\SoalImport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Auth;
use DB;

class MasterSoalController extends Controller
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

    public function index($idkategori)
    {
        $menu = 'master';
        $submenu = 'kategorisoal';

        $data = MasterSoal::where('fk_kategori_soal',$idkategori)->get();
        $datakategori = KategoriSoal::find($idkategori);

        return view('master/mastersoal', compact('menu','submenu','data','idkategori','datakategori'));
    }
  
  
    public function edit($idkategori,$idsoal)
    {
        $menu = 'master';
        $submenu='kategorisoal';
        $data = MasterSoal::find($idsoal);
        $datakategori = KategoriSoal::find($idkategori);
        $data_param = [
            'menu','submenu','data','idkategori','datakategori'
        ];

        return view('master/editsoal')->with(compact($data_param));
    }


    public function store(Request $request)
    {
        $kategori = KategoriSoal::find($request->fk_kategori_soal_add);

        $data = [
            'fk_kategori_soal' => $request->fk_kategori_soal_add,
            'soal' => $request->soal_add,
            'a' => $request->a_add,
            'b' => $request->b_add,
            'c' => $request->c_add,
            'd' => $request->d_add,
            'e' => $request->e_add,
            'point_a' => $request->point_a_add,
            'point_b' => $request->point_b_add,
            'point_c' => $request->point_c_add,
            'point_d' => $request->point_d_add,
            'point_e' => $request->point_e_add,
            'jawaban' => $request->jawaban_add,
            'pembahasan' => $request->pembahasan_add,
            'created_by' => Auth::id(),
            'created_at' => now(),
            'updated_by' => Auth::id(),
            'updated_at' => now(),
        ];

        $created = MasterSoal::create($data);

        if ($created) {
            $this->logActivityDB(
                'Tambah Soal',
                'Menambahkan soal baru pada kategori "' . ($kategori->judul ?? '-') . '"'
            );
        }

        return response()->json(['status'=>true,'message'=>'Berhasil menambahkan data']);
    }

    public function update(Request $request, $id)
    {
        $soalLama = MasterSoal::findOrFail($id);
        $kategori = KategoriSoal::find($soalLama->fk_kategori_soal);

        $data = [
            'soal' => $request->soal[0],
            'a' => $request->a[0],
            'b' => $request->b[0],
            'c' => $request->c[0],
            'd' => $request->d[0],
            'e' => $request->e[0],
            'point_a' => $request->point_a[0],
            'point_b' => $request->point_b[0],
            'point_c' => $request->point_c[0],
            'point_d' => $request->point_d[0],
            'point_e' => $request->point_e[0],
            'jawaban' => $request->jawaban[0],
            'pembahasan' => $request->pembahasan[0],
            'updated_by' => Auth::id(),
            'updated_at' => now(),
        ];

        $soalLamaClone = clone $soalLama;

        $soalLama->update($data);

        $changes = $this->generateLogChanges($soalLamaClone, $data);

        $this->logActivityDB(
            'Update Soal',
            'Mengubah soal pada kategori "' . ($kategori->judul ?? '-') . '" | ' . $changes
        );

        return response()->json(['status'=>true,'message'=>'Data berhasil diubah']);
    }

    public function destroy($id)
    {
        $soal = MasterSoal::findOrFail($id);
        $kategori = KategoriSoal::find($soal->fk_kategori_soal);

        $soal->update([
            'deleted_by' => Auth::id(),
            'deleted_at' => now(),
        ]);

        $this->logActivityDB(
            'Hapus Soal',
            'Menghapus soal pada kategori "' . ($kategori->judul ?? '-') . '" (ID: ' . $id . ')'
        );

        return response()->json(['status'=>true,'message'=>'Data berhasil dihapus']);
    }

    public function destroyall(Request $request)
    {
        $deleted = 0;
        $skipped = 0;

        foreach($request->idsoal as $key){

            $soal = MasterSoal::find($key);

            if (!$soal) continue;

            $cek = PaketSoalDtl::where('fk_master_soal',$key)->first();

            if(!$cek){
                $soal->update([
                    'deleted_by' => Auth::id(),
                    'deleted_at' => now(),
                ]);
                $deleted++;
            } else {
                $skipped++;
            }
        }

        $this->logActivityDB(
            'Bulk Delete Soal',
            'Hapus massal soal | Berhasil: ' . $deleted . ' | Gagal (dipakai paket): ' . $skipped
        );

        return response()->json(['status'=>true,'message'=>'Data berhasil dihapus']);
    }

    public function importsoal(Request $request)
    {
        $idkategori = $request->idkategori;
        $kategori = KategoriSoal::find($idkategori);

        Excel::import(new SoalImport([
            'fk_kategori_soal' => $idkategori
        ]), request()->file('fileexcel'));

        $this->logActivityDB(
            'Import Soal',
            'Import soal ke kategori "' . ($kategori->judul ?? '-') . '"'
        );

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diimport'
        ]);
    }
}