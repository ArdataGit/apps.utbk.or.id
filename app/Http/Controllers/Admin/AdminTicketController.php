<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminTicketController extends Controller
{
  
    private function logActivityDB($activity, $description)
    {
        \DB::table('activity_logs')->insert([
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
    /**
     * List semua ticket
     */
    public function index()
    {	$menu="ticket";
     	$submenu="";
        $tickets = Ticket::orderByRaw("
                CASE status
                    WHEN 'open' THEN 1
                    WHEN 'progress' THEN 2
                    WHEN 'resolved' THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('master.ticket.index', compact('tickets','menu', 'submenu'));
    }

    /**
     * Detail ticket
     */
    public function show($id)
    {
        $ticket = Ticket::findOrFail($id);

        return view('master.ticket.show', compact('ticket'));
    }

    /**
     * Respon ticket
     */
    public function respond(Request $request, $id)
    {
        $request->validate([
            'response' => 'required|string',
            'status'   => 'required|in:progress,resolved,closed',
        ]);

        $ticket = Ticket::findOrFail($id);

        $ticket->update([
            'response'     => $request->response,
            'status'       => $request->status,
            'responded_by' => Auth::id(),
            'responded_at' => now(),
        ]);
          $this->logActivityDB(
              'Respond Ticket',
              'Admin "' . auth()->user()->name . '" merespon ticket #' . $ticket->id .
              ' | Status: "' . $oldStatus . '" → "' . $request->status . '"' .
              ' | Response: "' . ($oldResponse ?? '-') . '" → "' . $request->response . '"'
          );


        return redirect()
            ->back()
            ->with('success', 'Ticket berhasil direspon');
    }

    /**
     * Hapus ticket (soft delete)
     */
    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);

        $ticket->delete();
        $this->logActivityDB(
            'Hapus Ticket',
            'Admin "' . auth()->user()->name . '" menghapus ticket #' . $id .
            ' | Judul: "' . $judul . '"' .
            ' | User ID: ' . $userId
        );

        return redirect()
            ->back()
            ->with('success', 'Ticket berhasil dihapus');
    }
}
