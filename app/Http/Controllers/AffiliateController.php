<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AffiliateWithdrawal;
use App\Models\MasterProvinsi;
use App\Models\Transaksi; // Jika diperlukan untuk hitung komisi dari transaksi
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use File;
use Auth;
use DB;
use Illuminate\Support\Facades\Crypt;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AffiliateExport; // Asumsikan ada export khusus untuk affiliate

class AffiliateController extends Controller
{
    private $menubar;

    public function __construct()
    {
        $this->middleware('auth');
    }
	
   /* =========================
     * HELPER
     * ========================= */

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
  
     public function index(Request $request)
    {
        $caridata = $request->caridata;
        $filter_status = $request->filter_status;
        $filter_start_date = $request->filter_start_date;
        $filter_end_date = $request->filter_end_date;

        // Mulai dengan query base untuk semua user (exclude admin user_level 1)
        $query = User::query()->where('user_level', '!=', 1);

        // Filter pencarian
        if ($caridata) {
            $query->where(function ($q) use ($caridata) {
                $q->where('username', 'LIKE', '%' . $caridata . '%')
                  ->orWhere('name', 'LIKE', '%' . $caridata . '%')
                  ->orWhere('affiliate_code', 'LIKE', '%' . $caridata . '%');
            });
        }

        // Filter tanggal created_at
        if ($filter_start_date) {
            $query->whereDate('created_at', '>=', $filter_start_date);
        }
        if ($filter_end_date) {
            $query->whereDate('created_at', '<=', $filter_end_date);
        }

        // Tambah hitungan total dicairkan (dinamis dari tabel withdrawals, hanya jika punya affiliate)
        $query->addSelect([
            'total_withdrawn' => AffiliateWithdrawal::selectRaw('COALESCE(SUM(amount), 0)')
                ->whereColumn('user_id', 'users.id')
                ->where('status', 'approved')
        ]);

        // Filter status affiliate (hanya jika punya affiliate_status)
        if ($filter_status === 'active') {
            $query->where('affiliate_status', 'active');
        } elseif ($filter_status === 'inactive') {
            $query->where('affiliate_status', 'inactive');
        }

        $data = $query->orderBy('created_at', 'desc')->paginate(20);

        $data->appends([
            'caridata' => $caridata, 
            'filter_status' => $filter_status,
            'filter_start_date' => $filter_start_date,
            'filter_end_date' => $filter_end_date
        ]);

        $menu = "affiliate";
        $submenu = "affiliate";
        $judul = "Daftar User (Affiliate)";

        $data_param = [
            'submenu', 'menu', 'data', 'judul'
        ];

        return view('master/afiliasi')->with(compact($data_param));
    }
  
    public function historyWithdrawals(Request $request)
      {
          try {
              $query = AffiliateWithdrawal::with('user'); // Eager load user relation

              // Optional filters (e.g., status, date range) can be added here
              if ($request->has('status') && $request->status !== '') {
                  $query->where('status', $request->status);
              }

              if ($request->has('start_date') && $request->start_date) {
                  $query->whereDate('created_at', '>=', $request->start_date);
              }

              if ($request->has('end_date') && $request->end_date) {
                  $query->whereDate('created_at', '<=', $request->end_date);
              }

              $withdrawals = $query->orderBy('created_at', 'desc')->get();
           

              return response()->json([
                  'status' => true,
                  'data' => $withdrawals
              ]);

          } catch (\Exception $e) {
              return response()->json([
                  'status' => false,
                  'message' => 'Error retrieving history: ' . $e->getMessage()
              ], 500);
          }
      }
  
  public function commissionIndex(Request $request)
{
    $caridata = $request->caridata ?? null; // Opsional filter nama atau code

    // Query base: Hanya user affiliate (exclude admin, punya code)
    $query = User::query()
                 ->where('user_level', '!=', 1)
                 ->whereNotNull('affiliate_code')
                 ->where('affiliate_status', 'active'); // Default active only

    // Filter sederhana berdasarkan nama atau code
    if ($caridata) {
        $query->where(function ($q) use ($caridata) {
            $q->where('name', 'LIKE', '%' . $caridata . '%')
              ->orWhere('affiliate_code', 'LIKE', '%' . $caridata . '%');
        });
    }

    

    $data = $query->orderBy('affiliate_commission', 'desc') // Urut berdasarkan commission tertinggi
                  ->paginate(20);

    $data->appends(['caridata' => $caridata]);

    $menu = "affiliate";
    $submenu = "comission";
    $judul = "Daftar Commission Affiliate";

    $data_param = [
        'submenu', 'menu', 'data', 'judul'
    ];
    
      //dd($data);

    return view('master/afiliasikomisi') // Atau gunakan view yang sama 'master/afiliasi' jika mau reuse
           ->with(compact($data_param));
}

    // Method untuk generate massal kode affiliate
    public function generateAll(Request $request)
    {
        // Ambil semua user tanpa affiliate_code (exclude admin)
        $users = User::where('user_level', '!=', 1)
                     ->whereNull('affiliate_code')
                     ->get();

        $generated = 0;
        $errors = [];

        foreach ($users as $user) {
            // Generate kode unik
            do {
                $affiliateCode = 'AFFU' . Carbon::now()->timestamp . rand(100, 999);
            } while (User::where('affiliate_code', $affiliateCode)->exists());

            // Update user
            $updated = $user->update([
                'affiliate_code' => $affiliateCode,
                'affiliate_link' => 'https://apps.utbk.or.id/buatakun/' . $affiliateCode,
                'affiliate_status' => 'active',
                'affiliate_commission' => 0, // Default 0 (bisa persen atau nominal, sesuai logic view)
                'affiliate_balance' => 0.00,
            ]);

            if ($updated) {
                $generated++;
            } else {
                $errors[] = $user->name;
            }
        }

        if ($generated > 0) {
          
            $this->logActivityDB(
                'Generate Affiliate',
                'Generate massal ' . $generated . ' user affiliate'
            );
            return response()->json([
                'status' => true,
                'message' => "Berhasil generate {$generated} kode affiliate baru."
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Tidak ada user yang perlu generate atau gagal proses.'
            ]);
        }
    }

    public function indexjson()
    {
        $data = User::whereNotNull('affiliate_code')
                    ->whereIn('user_level', [3, 4])
                    ->orderBy('created_at', 'desc')
                    ->limit(1)
                    ->get();

        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data){
                $id = $data->id;
                $data_param = ['id'];
                $btn = view('include/affiliateaction')->with(compact($data_param))->render();
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function subaffiliate($id)
    {
        $userid = Crypt::decrypt($id);
        $adminaffiliate = User::find($userid);
        $menu = "affiliate";
        $submenu = "subaffiliate";
        $judul = "Sub-Affiliate " . $adminaffiliate->name;

        // Ambil sub-affiliate (user dengan affiliate_from_user_id = $userid)
        $data = User::where('affiliate_from_user_id', $userid)
                    ->whereNotNull('affiliate_code')
                    ->orderBy('created_at', 'desc')
                    ->get();

        // Tambah hitungan saldo dan dicairkan untuk sub-affiliate
        foreach ($data as $aff) {
            $aff->affiliate_balance = AffiliateWithdrawal::where('user_id', $aff->id)
                                                          ->where('status', 'approved')
                                                          ->sum('amount');
            $aff->total_withdrawn = $aff->affiliate_balance; // Atau hitung terpisah jika perlu
        }

        $data_param = [
            'submenu', 'menu', 'data', 'judul'
        ];

        return view('master/affiliatelist')->with(compact($data_param));
    }

    public function store(Request $request)
    {
        // Validasi email unik
        $cekemail = User::where('username', $request->email_add)->get();
        if (count($cekemail) > 0) {
            return response()->json([
                'status' => false,
                'message' => 'Email sudah digunakan'
            ]);
        }

        $userlevel = auth()->user()->user_level;

        if ($userlevel == 1) {
            $data['user_level'] = 3; // Affiliate utama
            $data['affiliate_from_user_id'] = null;
        } else {
            $data['user_level'] = 4; // Sub-affiliate
            $data['affiliate_from_user_id'] = Auth::id();
        }

        // Generate kode affiliate unik
        $affiliateCode = 'AFF' . Carbon::now()->timestamp . rand(100, 999);
        $data['affiliate_code'] = $affiliateCode;
        $data['affiliate_link'] = 'https://apps.utbk.or.id/buatakun/' . $affiliateCode;
        $data['affiliate_status'] = 'active';
        $data['affiliate_commission'] = 0; // Default 0 (bisa persen atau nominal)
        $data['affiliate_balance'] = 0.00;

        $data['username'] = $request->email_add;
        $data['name'] = $request->name_add;
        $data['email'] = $request->email_add;
        $data['no_wa'] = $request->no_wa_add;
        $data['jenis_kelamin'] = $request->jenis_kelamin_add;
        $data['alamat'] = $request->alamat_add;
        $data['provinsi'] = $request->provinsi_add;
        $data['kabupaten'] = $request->kabupaten_add;
        $data['kecamatan'] = $request->kecamatan_add;

        $data['password'] = bcrypt($request->email_add); 
        $data['is_active'] = 1;
        $data['created_at'] = Carbon::now()->toDateTimeString();
        $data['updated_at'] = Carbon::now()->toDateTimeString();

        $createdata = User::create($data);

        if ($createdata) {
          
            $this->logActivityDB(
                'Tambah Affiliate',
                'Membuat affiliate "' . $user->name . '" | Code: ' . $code
            );
            return response()->json([
                'status' => true,
                'message' => 'Berhasil tambah affiliate'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal. Mohon coba kembali!'
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        $data['name'] = $request->name[0];
        $data['no_wa'] = $request->no_wa[0];
        $data['jenis_kelamin'] = $request->jenis_kelamin[0];
        $data['alamat'] = $request->alamat[0];
        $data['provinsi'] = $request->provinsi[0];
        $data['kabupaten'] = $request->kabupaten[0];
        $data['kecamatan'] = $request->kecamatan[0];

        // Update kode dan link affiliate
        $newCode = $request->affiliate_code[0] ?? null;
        if (empty($newCode)) {
            // Generate ulang jika kosong
            $newCode = 'AFF' . Carbon::now()->timestamp . rand(100, 999);
        }
        $data['affiliate_code'] = $newCode;
        $data['affiliate_link'] = 'https://apps.utbk.or.id/buatakun/' . $newCode;
        $data['affiliate_status'] = $request->affiliate_status[0] ?? 'active';

        $data['updated_by'] = Auth::id();
        $data['updated_at'] = Carbon::now()->toDateTimeString();

        User::find($id)->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Data affiliate berhasil diubah'
        ]);
    }

    /**
     * Method baru: Update komisi affiliate untuk user tertentu
     * Input: user_id (encrypted), commission_value (float), commission_type ('percent' atau 'nominal')
     * Logic: Update affiliate_commission dengan value. Jika 'nominal' >100, tampilkan sebagai Rp di view.
     *        Opsional: Recalculate balance berdasarkan transaksi jika diperlukan.
     */
    public function updateCommission(Request $request, $encryptedId)
    {
        try {
            $userId = Crypt::decrypt($encryptedId);
            $user = User::find($userId);
            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User tidak ditemukan'
                ]);
            }

            $commissionValue = floatval($request->commission_value);
            $commissionType = $request->commission_type ?? 'percent'; // Default persen

            // Validasi: Jika persen, max 100%; jika nominal, min 0
            if ($commissionType === 'percent' && $commissionValue > 100) {
                return response()->json([
                    'status' => false,
                    'message' => 'Komisi persen tidak boleh lebih dari 100%'
                ]);
            }
            if ($commissionType === 'nominal' && $commissionValue < 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Komisi nominal tidak boleh negatif'
                ]);
            }

            // Update commission (simpan sebagai float; logic tampilan di view bedakan berdasarkan value atau type)
            // Untuk simplicity, simpan value langsung; gunakan threshold <=100 = %, >100 = nominal
            // Atau tambah field 'commission_type' jika ingin eksplisit (asumsi existing field)
            $user->affiliate_commission = $commissionValue;
            $user->affiliate_type = $commissionType;
            $user->save();
          
            $this->logActivityDB(
                'Update Komisi',
                'User "' . $user->name . '" → ' . $commissionValue . ' (' . $commissionType . ')'
            );


            // Opsional: Recalculate balance berdasarkan transaksi referral
            // Contoh: Jika ada transaksi baru, hitung ulang balance
            // $this->recalculateBalance($userId);

            return response()->json([
                'status' => true,
                'message' => 'Komisi berhasil diupdate. Nilai: ' . $commissionValue . ' (' . ucfirst($commissionType) . ')'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Method opsional: Recalculate balance berdasarkan komisi dan transaksi referral
     * Panggil ini di updateCommission jika perlu auto-update balance
     */
    private function recalculateBalance($userId)
    {
        $user = User::find($userId);
        $commissionRate = $user->affiliate_commission;
        $isPercent = ($commissionRate <= 100);

        // Ambil transaksi dari referral (asumsi model Transaksi punya relasi)
        $referralTransactions = Transaksi::whereHas('user', function($q) use ($userId) {
            $q->where('affiliate_from_user_id', $userId);
        })->sum('total_harga'); // Asumsi field total_harga untuk base komisi

        if ($isPercent) {
            $newBalance = ($referralTransactions * ($commissionRate / 100));
        } else {
            $newBalance = $commissionRate; // Atau logic lain untuk nominal fixed
        }

        $user->affiliate_balance = $newBalance;
        $user->save();
    }

    public function destroy($id)
    {
        $updateData = User::find($id)->forceDelete();

        return response()->json([
            'status' => true,
            'message' => 'Affiliate berhasil dihapus'
        ]);
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
            'payout_destination' => 'required|string|max:255', // tujuan pencairan
            'notes' => 'nullable|string'
        ]);

        $userId = $request->user_id;
        $amount = $request->amount;
        $notes = $request->notes;
        $destination = $request->payout_destination;

        // Ambil user + saldo affiliate
        $user = User::find($userId);

        // Validasi saldo cukup 
        if ($user->affiliate_balance < $amount) {
            return response()->json([
                'status' => false,
                'message' => 'Saldo tidak cukup'
            ]);
        }

        // Buat request withdrawal
        $withdrawal = AffiliateWithdrawal::create([
            'user_id' => $userId,
            'amount' => $amount,
            'payout_destination' => $destination, // ⬅️ simpan tujuan pencairan
            'status' => 'pending',
            'notes' => $notes,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($withdrawal) {
          
            $this->logActivityDB(
                'Request Withdraw',
                'User "' . $user->name . '" request withdraw Rp ' . number_format($amount) .
                ' ke "' . $destination . '"'
            );

            return response()->json([
                'status' => true,
                'message' => 'Permintaan pencairan berhasil diajukan'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal ajukan pencairan'
        ]);
    }


    public function history($id)
    {
        $userid = Crypt::decrypt($id);
        $user = User::find($userid);
        $menu = "affiliate";
        $submenu = "history";
        $judul = "Riwayat Komisi " . $user->name;

        // Ambil riwayat komisi (dari transaksi referral, asumsikan ada logika)
        // Contoh: Transaksi dari referral
        $data = Transaksi::whereHas('user_r', function($q) use ($userid) {
            $q->where('affiliate_from_user_id', $userid);
        })->orderBy('created_at', 'desc')->get();

        // Ambil riwayat pencairan
        $withdrawals = AffiliateWithdrawal::where('user_id', $userid)->orderBy('created_at', 'desc')->get();

        $data_param = [
            'submenu', 'menu', 'data', 'withdrawals', 'judul', 'user'
        ];

        return view('master/affiliatehistory')->with(compact($data_param));
    }

    public function approveWithdraw($id)
    {
        $withdrawal = AffiliateWithdrawal::find($id);
        if ($withdrawal) {
            $withdrawal->status = 'approved';
            $withdrawal->processed_at = Carbon::now()->toDateTimeString();
            $withdrawal->save();

            // Decrement balance hanya saat approve
            $user = User::find($withdrawal->user_id);
            if ($user) {
                $user->decrement('affiliate_balance', $withdrawal->amount);
            }
            $this->logActivityDB(
                'Approve Withdraw',
                'Admin "' . auth()->user()->name . '" approve withdraw user "' . 
                ($user->name ?? '-') . '" sebesar Rp ' . number_format($withdrawal->amount)
            );
            return response()->json([
                'status' => true,
                'message' => 'Pencairan disetujui'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal approve pencairan'
        ]);
    }

    public function rejectWithdraw($id, Request $request)
    {
        $withdrawal = AffiliateWithdrawal::find($id);
        if ($withdrawal) {
            $withdrawal->status = 'rejected';
            $withdrawal->notes = $request->notes ?? '';
            $withdrawal->processed_at = Carbon::now()->toDateTimeString();
            $withdrawal->save();

            // Tidak perlu increment balance karena belum didecrement saat request
            $this->logActivityDB(
                'Reject Withdraw',
                'Admin "' . auth()->user()->name . '" reject withdraw user "' . 
                ($withdrawal->user->name ?? '-') . '" | Alasan: ' . ($request->notes ?? '-')
            );
            return response()->json([
                'status' => true,
                'message' => 'Pencairan ditolak'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Gagal tolak pencairan'
        ]);
    }
  
    public function withdrawals($userId)
    {
        $withdrawals = AffiliateWithdrawal::where('user_id', $userId)
            ->with('user') // Asumsi ada relasi 'user' di model AffiliateWithdrawal
            ->orderBy('created_at', 'desc')
            ->get();

        // Transform untuk frontend: format amount dan status
        $withdrawals->transform(function ($item) {
            $item->amount_formatted = number_format($item->amount, 0, ',', '.');
            $item->created_at_formatted = $item->created_at->format('d/m/Y H:i');
            $item->status_label = $item->status; // Bisa ditambahkan badge logic jika perlu
            return $item;
        });

        return response()->json($withdrawals);
    }
  
    public function getHistory($userId)
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json(['error' => 'User tidak ditemukan'], 404);
        }

        $history = Transaksi::where('affiliate_user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $history->transform(function ($item) {

            $item->harga_formatted = number_format($item->harga, 0, ',', '.');

            // ambil langsung komisi dan tipe dari database
            $item->komisi = (float) $item->affiliate_commission_amount;
            $item->komisi_formatted = number_format($item->affiliate_commission_amount, 0, ',', '.');

            $item->commission_type = $item->affiliate_commission_type ?? '-';

            $item->status_label = $this->getStatusLabel($item->status);

            $item->created_at_formatted = $item->created_at->format('d/m/Y H:i');

            return $item;
        });

        return response()->json($history);
    }



  
    /**
     * Helper method untuk label status transaksi
     */
    private function getStatusLabel($status)
    {
        switch ($status) {
            case 0:
                return 'Pending';
            case 1:
                return 'Success';
            case 2:
                return 'Failed';
            case 3:
                return 'Expired';
            default:
                return 'Unknown';
        }
    }
    public function massUpdateCommission(Request $request)
    {
        $commissionValue = floatval($request->commission_value);
        $commissionType = $request->commission_type ?? 'percent'; // Default persen

        // Validasi global
        if ($commissionType === 'percent' && $commissionValue > 100) {
            return response()->json([
                'status' => false,
                'message' => 'Komisi persen tidak boleh lebih dari 100%'
            ]);
        }
        if ($commissionType === 'nominal' && $commissionValue < 0) {
            return response()->json([
                'status' => false,
                'message' => 'Komisi nominal tidak boleh negatif'
            ]);
        }

        // Query base: Semua affiliate (exclude admin, punya code)
        $query = User::query()
                     ->where('user_level', '!=', 1)
                     ->whereNotNull('affiliate_code');

        // Filter opsional mirip index/commissionIndex
        $caridata = $request->caridata ?? null;
        $filter_status = $request->filter_status ?? null;
        $filter_start_date = $request->filter_start_date ?? null;
        $filter_end_date = $request->filter_end_date ?? null;

        if ($caridata) {
            $query->where(function ($q) use ($caridata) {
                $q->where('name', 'LIKE', '%' . $caridata . '%')
                  ->orWhere('affiliate_code', 'LIKE', '%' . $caridata . '%')
                  ->orWhere('username', 'LIKE', '%' . $caridata . '%');
            });
        }

        if ($filter_status === 'active') {
            $query->where('affiliate_status', 'active');
        } elseif ($filter_status === 'inactive') {
            $query->where('affiliate_status', 'inactive');
        }

        if ($filter_start_date) {
            $query->whereDate('created_at', '>=', $filter_start_date);
        }
        if ($filter_end_date) {
            $query->whereDate('created_at', '<=', $filter_end_date);
        }

        // Ambil users yang akan diupdate
        $users = $query->get();
        $totalUpdated = 0;

        // Bulk update atau loop untuk update (gunakan loop jika perlu recalculateBalance)
        foreach ($users as $user) {
            $user->affiliate_commission = $commissionValue;
            $user->affiliate_type = $commissionType;
            $user->save(); // Simpan value; type ditangani di view atau logic lain

            // Opsional: Recalculate balance (uncomment jika diperlukan, tapi bisa lambat untuk massal)
            // $this->recalculateBalance($user->id);

            $totalUpdated++;
        }

        // Jika ingin bulk update tanpa loop (lebih cepat, tapi skip recalculate)
        // User::whereIn('id', $users->pluck('id'))->update(['affiliate_commission' => $commissionValue]);
          $this->logActivityDB(
              'Mass Update Komisi',
              'Admin "' . auth()->user()->name . '" update komisi ' . $totalUpdated . 
              ' user menjadi ' . $commissionValue . ' (' . $commissionType . ')'
          );
        return response()->json([
            'status' => true,
            'message' => "Berhasil update komisi untuk {$totalUpdated} user. Nilai: {$commissionValue} ({$commissionType})"
        ]);
    }

    // public function export(Request $request)
    // {
    //     $caridata = $request->caridata;
    //     $filter_status = $request->filter_status;
    //     $filter_start_date = $request->filter_start_date;
    //     $filter_end_date = $request->filter_end_date;

    //     // Query mirip index
    //     $query = User::query()->whereNotNull('affiliate_code')->whereIn('user_level', [3, 4]);

    //     if ($caridata) {
    //         $query->where(function ($q) use ($caridata) {
    //             $q->where('username', 'LIKE', '%' . $caridata . '%')
    //               ->orWhere('name', 'LIKE', '%' . $caridata . '%')
    //               ->orWhere('affiliate_code', 'LIKE', '%' . $caridata . '%');
    //         });
    //     }

    //     if ($filter_start_date) {
    //         $query->whereDate('created_at', '>=', $filter_start_date);
    //     }
    //     if ($filter_end_date) {
    //         $query->whereDate('created_at', '<=', $filter_end_date);
    //     }

    //     if ($filter_status === 'active') {
    //         $query->where('affiliate_status', 'active');
    //     } elseif ($filter_status === 'inactive') {
    //         $query->where('affiliate_status', 'inactive');
    //     }

    //     // Tambah saldo dan withdrawn
    //     $query->addSelect([
    //         'affiliate_balance' => AffiliateWithdrawal::selectRaw('COALESCE(SUM(amount), 0)')
    //             ->whereColumn('user_id', 'users.id')
    //             ->where('status', 'approved'),
    //     ]);

    //     $affiliates = $query->orderBy('created_at', 'desc')->get();

    //     return Excel::download(new AffiliateExport($affiliates), 'affiliates.xlsx');
    // }
}