<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class UserTicketController extends Controller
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
     * List ticket milik user
     */
    public function index()
    {	$menu="Ticket";
     	$submenu="";
        $tickets = Ticket::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.ticket.index', compact('tickets', 'menu', 'submenu'));
    }

    /**
     * Simpan ticket baru
     */
    /**
 * Simpan ticket baru
 */
public function store(Request $request)
{
    Log::info('=== START STORE TICKET ===');

    Log::info('REQUEST DATA', [
        'all'      => $request->all(),
        'hasFile'  => $request->hasFile('foto'),
        '_FILES'   => $_FILES ?? null,
    ]);

    $validated = $request->validate([
        'judul' => 'required|string|max:191',
        'pesan' => 'required|string',
        'foto'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $fotoPath = null;

    if ($request->hasFile('foto')) {

        Log::info('Foto terdeteksi', [
            'name' => $_FILES['foto']['name'],
            'tmp'  => $_FILES['foto']['tmp_name'],
            'err'  => $_FILES['foto']['error'],
            'size' => $_FILES['foto']['size'],
        ]);

        $root = dirname(base_path(), 1);
        $dir  = $root . '/image/upload/tickets';

        Log::info('Upload path', [
            'root'     => $root,
            'dir'      => $dir,
            'exists'   => File::exists($dir),
            'writable' => File::isWritable($dir),
        ]);

        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0777, true, true);
            Log::info('Directory dibuat');
        }

        $file = $request->file('foto');
        $ext = strtolower($file->getClientOriginalExtension());
        $namaFile = 'ticket_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;

        $file->move($dir, $namaFile);
        $move = File::exists($dir . '/' . $namaFile);

        Log::info('Hasil upload file', [
            'success' => $move,
            'target'  => $dir . '/' . $namaFile,
        ]);

        if ($move) {
            $fotoPath = 'image/upload/tickets/' . $namaFile;

            // LOG SUCCESS UPLOAD
            $this->logActivityDB(
                'Upload Lampiran Ticket',
                'User "' . auth()->user()->name . '" upload file "' . $namaFile . '"'
            );

        } else {

            // LOG GAGAL UPLOAD
            $this->logActivityDB(
                'Gagal Upload Ticket',
                'User "' . auth()->user()->name . '" gagal upload file'
            );
        }
    } else {
        Log::warning('Foto tidak ada di $_FILES');
    }

    Log::info('Final fotoPath', [
        'fotoPath' => $fotoPath,
    ]);

    $data = [
        'user_id'   => Auth::id(),
        'judul'     => $validated['judul'],
        'pesan'     => $validated['pesan'],
        'foto'      => $fotoPath,
        'status'    => 'open',
        'prioritas' => 'medium',
    ];

    Log::info('DATA INSERT', $data);

    $ticket = Ticket::create($data);

    // LOG UTAMA
    $this->logActivityDB(
        'Buat Ticket',
        'User "' . auth()->user()->name . '" membuat ticket #' . $ticket->id .
        ' | Judul: "' . $validated['judul'] . '"' .
        ($fotoPath ? ' | Dengan lampiran' : '')
    );

    Log::info('=== END STORE TICKET ===');

    return redirect()
        ->back()
        ->with('success', 'Ticket berhasil dikirim');
}
}
