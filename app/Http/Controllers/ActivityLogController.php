<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    /**
     * PAGE VIEW (untuk blade)
     */
      public function index()
      {
          $menu = "activity";
          $submenu = "";

          return view('master.activity.index', compact('menu', 'submenu'));
      }

    /**
     * GET DATA (AJAX)
     */
    public function getLogs(Request $request)
    {
        $search  = $request->search;
        $sort    = $request->sort ?? 'desc';
        $perPage = $request->per_page ?? 10;

        $query = DB::table('activity_logs');

        // SEARCH
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('activity', 'like', "%$search%")
                  ->orWhere('user_name', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
            });
        }

        // SORT
        $query->orderBy('created_at', $sort);

        return response()->json(
            $query->paginate($perPage)
        );
    }

    /**
     * CLEAR LOGS
     */
    public function clear()
    {
        // 🔥 ADMIN → hapus semua
        if (Auth::user()->user_level == 1) {

            DB::table('activity_logs')->truncate();

            return response()->json([
                'status' => true,
                'message' => 'Semua activity log berhasil dihapus'
            ]);
        }

        // 🔥 USER → hapus log sendiri saja
        DB::table('activity_logs')
            ->where('user_id', Auth::id())
            ->delete();

        return response()->json([
            'status' => true,
            'message' => 'Activity log Anda berhasil dihapus'
        ]);
    }
  
  	public function getMyLogs(Request $request)
    {
        $search  = $request->search;
        $sort    = $request->sort ?? 'desc';
        $perPage = $request->per_page ?? 10;

        $query = DB::table('activity_logs')
            ->where('user_id', Auth::id()); // 🔥 FILTER USER

        // SEARCH
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('activity', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
            });
        }

        // SORT
        $query->orderBy('created_at', $sort);

        return response()->json(
            $query->paginate($perPage)
        );
    }
  
  	public function indexUser()
    {
        $menu = "activity";
        $submenu = "my_activity";

        return view('user.activity.index', compact('menu', 'submenu'));
    }
}