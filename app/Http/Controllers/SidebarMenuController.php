<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SidebarMenu;
use Carbon\Carbon;
use Auth;
use DB;

class SidebarMenuController extends Controller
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
        $submenu = 'sidebarmenu';

        // Load all menus (parents first, sorted by urutan)
        $data = SidebarMenu::with('children')->whereNull('parent_id')->orderBy('urutan', 'asc')->get();
        // Load parent options for select dropdown (only top level menus)
        $parents = SidebarMenu::whereNull('parent_id')->orderBy('urutan', 'asc')->get();

        $data_param = [
            'menu', 'submenu', 'data', 'parents'
        ];

        return view('master/sidebarmenu')->with(compact($data_param));
    }

    public function store(Request $request)
    {
        $data = [
            'nama'       => $request->nama_add,
            'parent_id'  => $request->parent_id_add ?: null,
            'url'        => $request->url_add,
            'icon'       => $request->icon_add,
            'urutan'     => $request->urutan_add ?? 0,
            'status'     => $request->status_add ?? 1,
            'is_new'     => $request->is_new_add ?? 0,
            'created_by' => Auth::id(),
            'created_at' => Carbon::now()->toDateTimeString(),
            'updated_by' => Auth::id(),
            'updated_at' => Carbon::now()->toDateTimeString(),
        ];

        $createdata = SidebarMenu::create($data);

        if ($createdata) {
            $this->logActivityDB(
                'Tambah Sidebar Menu',
                'Admin "' . auth()->user()->name . '" menambahkan menu "' . $data['nama'] . '"'
            );

            return response()->json([
                'status' => true,
                'message' => 'Berhasil menambahkan data menu'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal. Mohon coba kembali!'
        ]);
    }

    public function update(Request $request, $id)
    {
        $menuLama = SidebarMenu::find($id);

        $swapWithId = $request->swap_with[0] ?? null;
        $newUrutan = $request->urutan[0] ?? 0;

        if ($swapWithId) {
            $menuTarget = SidebarMenu::find($swapWithId);
            if ($menuTarget) {
                $newUrutan = $menuTarget->urutan;
                $menuTarget->urutan = $menuLama->urutan;
                $menuTarget->save();
            }
        }

        $data = [
            'nama'       => $request->nama[0],
            'parent_id'  => $request->parent_id[0] ?: null,
            'url'        => $request->url[0],
            'icon'       => $request->icon[0],
            'urutan'     => $newUrutan,
            'status'     => $request->status[0] ?? 1,
            'is_new'     => $request->is_new[0] ?? 0,
            'updated_by' => Auth::id(),
            'updated_at' => Carbon::now()->toDateTimeString(),
        ];

        $updatedata = SidebarMenu::find($id)->update($data);

        if ($updatedata) {
            $changes = $this->generateLogChanges($menuLama, $data);

            $this->logActivityDB(
                'Update Sidebar Menu',
                'Admin "' . auth()->user()->name . '" mengubah menu "' . $menuLama->nama . '" | Perubahan: ' . $changes
            );

            return response()->json([
                'status' => true,
                'message' => 'Data menu berhasil diubah'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal. Mohon coba kembali!'
        ]);
    }

    public function destroy($id)
    {
        $menuItem = SidebarMenu::find($id);

        if (!$menuItem) {
            return response()->json([
                'status' => false,
                'message' => 'Data menu tidak ditemukan'
            ]);
        }

        $deleted = $menuItem->delete();

        if ($deleted) {
            $this->logActivityDB(
                'Hapus Sidebar Menu',
                'Admin "' . auth()->user()->name . '" menghapus menu "' . $menuItem->nama . '" (ID: ' . $id . ')'
            );

            return response()->json([
                'status' => true,
                'message' => 'Menu berhasil dihapus'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal menghapus menu'
        ]);
    }
}
