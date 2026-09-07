<?php

namespace App\Http\Controllers;

use App\Models\TestimoniMst;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use DB;

class TestimoniController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Helper: perubahan data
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
     * Helper: simpan log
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
        $menu = "master";
        $submenu = "testimoni";

        $testimoni = TestimoniMst::orderBy('urutan', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('master.testimoni.index', compact('testimoni','menu','submenu'));
    }

    public function create()
    {
        return view('master.testimoni.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:191',
            'peran'     => 'nullable|string|max:191',
            'asal'      => 'nullable|string|max:191',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rating'    => 'required|integer|min:1|max:5',
            'testimoni' => 'required|string',
            'is_active' => 'required|in:0,1',
            'urutan'    => 'nullable|integer',
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $root = dirname(base_path(), 1);
            $dir  = $root . '/image/upload/testimoni';

            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0777, true, true);
            }

            $file = $request->file('foto');
            $ext = strtolower($file->getClientOriginalExtension());
            $namaFile = 'testimoni_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;

            $file->move($dir, $namaFile);

            $fotoPath = 'image/upload/testimoni/' . $namaFile;
        }

        $created = TestimoniMst::create([
            'nama'       => $validated['nama'],
            'peran'      => $validated['peran'] ?? null,
            'asal'       => $validated['asal'] ?? null,
            'foto'       => $fotoPath,
            'rating'     => $validated['rating'],
            'testimoni'  => $validated['testimoni'],
            'is_active'  => $validated['is_active'],
            'urutan'     => $validated['urutan'] ?? 0,
            'created_by' => Auth::id(),
        ]);

        if ($created) {
            $this->logActivityDB(
                'Tambah Testimoni',
                'Admin "' . auth()->user()->name . '" menambahkan testimoni dari "' . $validated['nama'] .
                '" | Rating: ' . $validated['rating']
            );
        }

        return redirect()->route('testimoni.index')->with('success', 'Testimoni berhasil ditambahkan');
    }

    public function edit($id)
    {
        $testimoni = TestimoniMst::findOrFail($id);
        return view('master.testimoni.edit', compact('testimoni'));
    }

    public function update(Request $request, $id)
    {
        $testimoni = TestimoniMst::findOrFail($id);

        $validated = $request->validate([
            'nama'      => 'required|string|max:191',
            'peran'     => 'nullable|string|max:191',
            'asal'      => 'nullable|string|max:191',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'rating'    => 'required|integer|min:1|max:5',
            'testimoni' => 'required|string',
            'is_active' => 'required|in:0,1',
            'urutan'    => 'nullable|integer',
        ]);

        $data = [
            'nama'       => $validated['nama'],
            'peran'      => $validated['peran'] ?? null,
            'asal'       => $validated['asal'] ?? null,
            'rating'     => $validated['rating'],
            'testimoni'  => $validated['testimoni'],
            'is_active'  => $validated['is_active'],
            'urutan'     => $validated['urutan'] ?? 0,
            'updated_by' => Auth::id(),
        ];

        $root = dirname(base_path(), 1);

        if ($request->hasFile('foto')) {

            if ($testimoni->foto && File::exists($root . '/' . $testimoni->foto)) {
                File::delete($root . '/' . $testimoni->foto);
            }

            $dir  = $root . '/image/upload/testimoni';

            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0777, true, true);
            }

            $file = $request->file('foto');
            $ext = strtolower($file->getClientOriginalExtension());
            $namaFile = 'testimoni_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;

            $file->move($dir, $namaFile);

            $data['foto'] = 'image/upload/testimoni/' . $namaFile;
        }

        $oldData = clone $testimoni;

        $testimoni->update($data);

        $changes = $this->generateLogChanges($oldData, $data);

        $this->logActivityDB(
            'Update Testimoni',
            'Admin "' . auth()->user()->name . '" mengubah testimoni "' . $oldData->nama . '" | ' . $changes
        );

        return redirect()->route('testimoni.index')->with('success', 'Testimoni berhasil diperbarui');
    }

    public function destroy($id)
    {
        $testimoni = TestimoniMst::findOrFail($id);

        $nama = $testimoni->nama;

        $testimoni->update([
            'deleted_by' => Auth::id(),
        ]);

        $testimoni->delete();

        $this->logActivityDB(
            'Hapus Testimoni',
            'Admin "' . auth()->user()->name . '" menghapus testimoni dari "' . $nama . '" (ID: ' . $id . ')'
        );

        return redirect()->route('testimoni.index')->with('success', 'Testimoni berhasil dihapus');
    }

    public function toggle($id)
    {
        $testimoni = TestimoniMst::findOrFail($id);

        $oldStatus = $testimoni->is_active;

        $testimoni->update([
            'is_active'  => $oldStatus ? 0 : 1,
            'updated_by' => Auth::id(),
        ]);

        $this->logActivityDB(
            'Toggle Testimoni',
            'Admin "' . auth()->user()->name . '" mengubah status testimoni "' . $testimoni->nama .
            '" dari ' . ($oldStatus ? 'Aktif' : 'Nonaktif') .
            ' menjadi ' . ($testimoni->is_active ? 'Aktif' : 'Nonaktif')
        );

        return redirect()->route('testimoni.index')->with('success', 'Status testimoni diperbarui');
    }
}