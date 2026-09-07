<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomeSection;
use Carbon\Carbon;
use Auth;
use DB;

class HomeSectionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // =========================
    // HELPER LOG DB
    // =========================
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

    // =========================
    // HELPER DETECT CHANGES
    // =========================
    private function generateLogChanges($old, $new)
    {
        $changes = [];

        foreach ($new as $field => $value) {
            if (isset($old->$field) && $old->$field != $value) {
                $changes[] = ucfirst($field) . ': "' . ($old->$field ?? '-') . '" → "' . ($value ?? '-') . '"';
            }
        }

        return count($changes) ? implode(', ', $changes) : 'Tidak ada perubahan';
    }

    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $menu = "homesection";
        $submenu = "";

        $data = HomeSection::orderBy('type')
                ->orderBy('sort_order')
                ->get();

        return view('master.homesection', compact('data','menu','submenu'));
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $data['type'] = $request->type_add;
        $data['title'] = $request->title_add;
        $data['description'] = $request->description_add;
        $data['button_text'] = $request->button_text_add;
        $data['button_link'] = $request->button_link_add;
        $data['is_active'] = 1;
        $data['sort_order'] = $request->sort_order_add ?? 0;

        // UPLOAD IMAGE
        if($request->hasFile('image_add')){
            $file = $request->file('image_add');
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) || !@getimagesize($file->getRealPath())) {
                return response()->json(['status'=>false,'message'=>'File gambar harus berupa JPG, PNG, atau WEBP yang valid']);
            }
            $filename = 'HomeSection_'.time().'_'.bin2hex(random_bytes(6)).'.'.$extension;

            $destinationPath = base_path('../upload');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);

            $data['image'] = 'upload/'.$filename;

            $this->logActivityDB(
                'Upload Gambar Home Section',
                'Upload gambar "' . $filename . '"'
            );
        }

        $data['created_by'] = Auth::id();
        $data['created_at'] = Carbon::now();
        $data['updated_by'] = Auth::id();
        $data['updated_at'] = Carbon::now();

        $create = HomeSection::create($data);

        // LOG CREATE
        $this->logActivityDB(
            'Tambah Home Section',
            'Menambahkan section "' . $data['title'] . '" (ID: ' . $create->id . ')' .
            ' | Type: ' . $data['type'] .
            ' | Status: Aktif'
        );

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil ditambahkan'
        ]);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $old = HomeSection::find($id);

        $data['type'] = $request->type[0];
        $data['title'] = $request->title[0];
        $data['description'] = $request->description[0];
        $data['button_text'] = $request->button_text[0];
        $data['button_link'] = $request->button_link[0];
        $data['is_active'] = $request->is_active[0] ?? 1;
        $data['sort_order'] = $request->sort_order[0] ?? 0;

        // UPLOAD IMAGE
        if($request->hasFile('image')){
            $file = $request->file('image')[0];
            $extension = strtolower($file->getClientOriginalExtension());
            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) || !@getimagesize($file->getRealPath())) {
                return response()->json(['status'=>false,'message'=>'File gambar harus berupa JPG, PNG, atau WEBP yang valid']);
            }
            $filename = 'HomeSection_'.time().'_'.bin2hex(random_bytes(6)).'.'.$extension;

            $destinationPath = base_path('../upload');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $filename);

            $data['image'] = 'upload/'.$filename;

            $this->logActivityDB(
                'Update Gambar Home Section',
                'Mengubah gambar section "' . ($old->title ?? '-') . '" menjadi "' . $filename . '"'
            );
        }

        $data['updated_by'] = Auth::id();
        $data['updated_at'] = Carbon::now();

        HomeSection::find($id)->update($data);

        // GENERATE CHANGE LOG
        $changes = $this->generateLogChanges($old, $data);

        // LOG UPDATE
        $this->logActivityDB(
            'Update Home Section',
            'Mengubah section "' . ($old->title ?? '-') . '" (ID: ' . $id . ')' .
            ' | Perubahan: ' . $changes
        );

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diubah'
        ]);
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $data = HomeSection::find($id);

        $title = $data->title ?? '-';

        $data->delete();

        // LOG DELETE
        $this->logActivityDB(
            'Hapus Home Section',
            'Menghapus section "' . $title . '" (ID: ' . $id . ')'
        );

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}