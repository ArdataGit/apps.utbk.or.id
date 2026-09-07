<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Marquee;
use Carbon\Carbon;
use Auth;
use DB;

class MarqueeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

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
        $submenu = 'marquee';

        $data = Marquee::orderBy('created_at', 'desc')->get();

        $data_param = [
            'menu', 'submenu', 'data'
        ];

        return view('master/marquee')->with(compact($data_param));
    }

    public function store(Request $request)
    {
        $data = [
            'text'       => $request->text_add,
            'url'        => $request->url_add,
            'status'     => $request->status_add ?? 1,
            'created_by' => Auth::id(),
            'created_at' => Carbon::now()->toDateTimeString(),
            'updated_by' => Auth::id(),
            'updated_at' => Carbon::now()->toDateTimeString(),
        ];

        $createdata = Marquee::create($data);

        if ($createdata) {
            $this->logActivityDB(
                'Tambah Marquee Text',
                'Admin "' . auth()->user()->name . '" menambahkan teks berjalan "' . $data['text'] . '"'
            );

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menambahkan teks berjalan baru'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal. Mohon coba kembali!'
        ]);
    }

    public function update(Request $request, $id)
    {
        $marqueeLama = Marquee::find($id);

        $data = [
            'text'       => $request->text[0],
            'url'        => $request->url[0],
            'status'     => $request->status[0] ?? 1,
            'updated_by' => Auth::id(),
            'updated_at' => Carbon::now()->toDateTimeString(),
        ];

        $updatedata = Marquee::find($id)->update($data);

        if ($updatedata) {
            $changes = $this->generateLogChanges($marqueeLama, $data);

            $this->logActivityDB(
                'Update Marquee Text',
                'Admin "' . auth()->user()->name . '" mengubah teks berjalan "' . $marqueeLama->text . '" | Perubahan: ' . $changes
            );

            return response()->json([
                'status' => true,
                'message' => 'Teks berjalan berhasil diubah'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal. Mohon coba kembali!'
        ]);
    }

    public function destroy($id)
    {
        $marqueeItem = Marquee::find($id);

        if (!$marqueeItem) {
            return response()->json([
                'status' => false,
                'message' => 'Teks berjalan tidak ditemukan'
            ]);
        }

        $deleted = $marqueeItem->delete();

        if ($deleted) {
            $this->logActivityDB(
                'Hapus Marquee Text',
                'Admin "' . auth()->user()->name . '" menghapus teks berjalan "' . $marqueeItem->text . '" (ID: ' . $id . ')'
            );

            return response()->json([
                'status' => true,
                'message' => 'Teks berjalan berhasil dihapus'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal menghapus teks berjalan'
        ]);
    }
}
