<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PaketMst;
use App\Models\PaketDtl;
use App\Models\MasterSoal;
use App\Models\PaketSoalMst;
use App\Models\UEventSyarat;
use App\Models\EventSyarat;
use App\Models\PaketSoalKtg;
use App\Models\PaketSoalDtl;
use App\Models\KategoriSoal;
use App\Models\PaketKategori;
use App\Models\AffiliateWithdrawal;
use App\Models\PaketSubkategori;
use App\Models\UMapelMst;
use App\Models\PaketMateri;
use App\Models\PaketZoom;
use App\Models\Informasi;
use App\Models\KodePotongan;
use App\Models\UPaketSoalDtl;
use App\Models\UPaketSoalKtg;
use App\Models\ChannelTripay;
use App\Models\PaketSoalKecermatanMst;
use App\Models\UPaketSoalKecermatanMst;
use App\Models\PaketSoalKecermatanDtl;
use App\Models\MasterSoalKecermatan;
use App\Models\KategoriSoalKecermatan;
use App\Models\UPaketSoalKecermatanSoalMst;
use App\Models\DtlSoalKecermatan;
use App\Models\UPaketSoalKecermatanSoalDtl;
use App\Models\Transaksi;
use App\Models\UserAlamat;
use App\Models\MasterProvinsi;
use App\Models\Template;
use Kavist\RajaOngkir\Facades\RajaOngkir;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Hash;
use DB;
use File;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except([
            // ===== PUBLIK =====
            'belipaketktg',
            'belipaketsubktg',
            'belipaket',
            'searchPaket',
            'searchPaketAll',
            'belipaketall',
            'informasiDtl',
            'voucherdtl',
            'index', // detail paket (kalau mau publik)
        ]);
    }


    public function index($id)
    {
        try {
            $id = Crypt::decrypt($id);
        } catch (\Exception $e) {
            if (preg_match('/^PROD-(\d+)$/i', $id, $matches)) {
                $id = (int) $matches[1];
            }
        }
        $menu = "belipaketktg";
        $submenu = "";
        $paket = PaketMst::findOrFail($id);
        $paketdtl = PaketDtl::where('fk_paket_mst', $id)->get();
        $ceksudahbeli = Transaksi::where('fk_paket_mst', $id)->where('status', 1)->where('aktif_sampai', '>=', Carbon::now())->where('fk_user_id', Auth::id())->first();
        $data_param = [
            'submenu',
            'menu',
            'paket',
            'paketdtl',
            'ceksudahbeli'
        ];
        return view('user/belipaketdetail')->with(compact($data_param));
    }

    public function historyWithdrawals()
    {
        $userId = auth()->id();

        $withdrawals = AffiliateWithdrawal::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
            return [
            'amount' => $item->amount,
            'amount_formatted' => 'Rp ' . number_format($item->amount, 0, ',', '.'),
            'status' => $item->status,
            'notes' => $item->notes ?? '-',
            'payout_destination' => $item->payout_destination ?? '-',
            'created_at' => $item->created_at->format('d/m/Y H:i'),
            'processed_at' => $item->processed_at ? $item->processed_at->format('d/m/Y H:i') : '-'
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $withdrawals
        ]);
    }


    protected function buildSmartPaketQuery(?string $search, $kategori_id)
    {
        $query = PaketMst::with(['kategori_r', 'fitur_r', 'paket_dtl_r']);
        if ($kategori_id) {
            $query->where('fk_paket_kategori', $kategori_id);
        }

        $search = trim((string) $search);
        if ($search === '') {
            return $query->orderBy('created_at', 'desc');
        }

        $synonyms = [
            'smas' => ['SMAS', 'SMA Swasta', 'Masuk SMA Swasta'],
            'sman' => ['SMAN', 'SMA Negeri', 'Masuk SMA Negeri'],
            'smkn' => ['SMKN', 'SMK Negeri', 'Masuk SMK Negeri'],
            'smks' => ['SMKS', 'SMK Swasta', 'Masuk SMK Swasta'],
            'smk' => ['SMK', 'SMK Negeri', 'SMK Swasta'],
            'sma' => ['SMA', 'SMA Negeri', 'SMA Swasta'],
            'man' => ['MAN', 'Madrasah Aliyah Negeri'],
            'binus' => ['BINUS', 'Bina Nusantara'],
            'unpad' => ['UNPAD', 'Padjadjaran', 'Padjajaran'],
            'padjadjaran' => ['Padjadjaran', 'Padjajaran', 'UNPAD'],
            'unhan' => ['UNHAN', 'Pertahanan'],
            'uii' => ['UII', 'Islam Indonesia'],
            'ums' => ['UMS', 'Muhammadiyah Surakarta'],
            'unissula' => ['UNISSULA', 'UNISULA', 'Sultan Agung'],
            'unisula' => ['UNISULA', 'UNISSULA', 'Sultan Agung'],
            'ubaya' => ['UBAYA', 'Universitas Surabaya'],
            'ukwms' => ['UKWMS', 'Widyamandala', 'Widya Mandala'],
            'smakbo' => ['SMAKBO', 'SMAK - SMK BOGOR', 'SMAK'],
            'tel-u' => ['Telkom', 'Tel-U'],
            'telkom' => ['Telkom', 'Tel-U'],
            'astratech' => ['ASTRAtech', 'Astra', 'Politeknik'],
            'astra' => ['Astra', 'Politeknik'],
            'tbs' => ['TBS', 'Bakat Skolastik'],
            'garuda' => ['Garuda', 'Bakat Skolastik', 'LPDP'],
            'lpdp' => ['LPDP', 'Bakat Skolastik'],
            'taruna' => ['Taruna', 'SMA Negeri', 'SMA Swasta'],
            'kedinasan' => ['Kedinasan', 'STAN', 'IPDN', 'STIS', 'Poltek'],
            'dikdin' => ['Kedinasan', 'STAN', 'IPDN', 'STIS', 'Poltek'],
            'fk' => ['Kedokteran', 'Dokter'],
            'fkg' => ['Kedokteran Gigi', 'Dokter Gigi'],
            'ui' => ['UI', 'Universitas Indonesia', 'SIMAK UI'],
            'itb' => ['ITB', 'Institut Teknologi Bandung'],
            'ugm' => ['UGM', 'Gadjah Mada'],
            'ipb' => ['IPB', 'Institut Pertanian Bogor'],
            'its' => ['ITS', 'Sepuluh Nopember'],
            'unair' => ['UNAIR', 'Airlangga'],
            'undip' => ['UNDIP', 'Diponegoro'],
            'ub' => ['UB', 'Brawijaya', 'UNIBRAW'],
            'uns' => ['UNS', 'Sebelas Maret'],
        ];

        $rawWords = array_values(array_filter(preg_split('/\s+/', strtolower($search))));

        // Layer 1: All tokens match (each token expanded with its familiar synonyms)
        $strictQuery = (clone $query);
        foreach ($rawWords as $w) {
            $terms = $synonyms[$w] ?? [$w];
            $strictQuery->where(function ($q) use ($terms) {
                foreach ($terms as $t) {
                    $q->orWhere('judul', 'like', '%' . $t . '%');
                }
            });
        }
        if ((clone $strictQuery)->exists()) {
            return $strictQuery->orderBy('created_at', 'desc');
        }

        // Layer 2: Broad OR match across expanded synonyms & non-stopword tokens (in judul or kategori)
        $stopwords = ['masuk', 'soal', 'tes', 'paket', 'ujian', 'seleksi', 'dan', 'atau', 'universitas', 'sekolah', 'plus', 'kota'];
        $expandedTerms = [];
        foreach ($rawWords as $w) {
            if (isset($synonyms[$w])) {
                foreach ($synonyms[$w] as $t) {
                    $expandedTerms[] = $t;
                }
            } elseif (!in_array($w, $stopwords) && strlen($w) >= 2) {
                $expandedTerms[] = $w;
            }
        }
        $expandedTerms = array_values(array_unique($expandedTerms));

        if (!empty($expandedTerms)) {
            $broadQuery = (clone $query)->where(function ($q) use ($expandedTerms) {
                foreach ($expandedTerms as $t) {
                    $q->orWhere('judul', 'like', '%' . $t . '%')
                      ->orWhereHas('kategori_r', function ($kq) use ($t) {
                          $kq->where('judul', 'like', '%' . $t . '%');
                      });
                }
            });
            if ((clone $broadQuery)->exists()) {
                return $broadQuery->orderBy('created_at', 'desc');
            }
        }

        // Layer 3: Similarity scoring fallback (similar_text & token overlap)
        $searchNorm = strtolower(implode(' ', !empty($expandedTerms) ? $expandedTerms : $rawWords));
        $candidates = (clone $query)->get(['id', 'judul']);
        $scored = [];
        foreach ($candidates as $item) {
            $titleLower = strtolower($item->judul);
            $pct = 0.0;
            similar_text($searchNorm, $titleLower, $pct);
            $fullPct = 0.0;
            similar_text(strtolower($search), $titleLower, $fullPct);
            $best = max($pct, $fullPct);
            foreach ($rawWords as $w) {
                if (strlen($w) >= 3 && strpos($titleLower, substr($w, 0, 3)) !== false) {
                    $best += 15;
                }
            }
            $scored[$item->id] = $best;
        }
        arsort($scored);
        $topIds = array_slice(array_keys($scored), 0, 12);
        if (!empty($topIds)) {
            $idsStr = implode(',', array_map('intval', $topIds));
            return (clone $query)->whereIn('id', $topIds)->orderByRaw("FIELD(id, $idsStr)");
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function belipaketall(Request $request)
    {
        $menu = "allpaket";
        $submenu = "";
        $search = $request->get('search');
        $kategori_id = $request->get('kategori_id');
        $paket = $this->buildSmartPaketQuery($search, $kategori_id)
            ->paginate(12)
            ->appends($request->query());
        $prioritas = ['Perguruan Tinggi', 'Paket Masuk Perguruan Tinggi', 'Jurusan', 'Paket Jurusan'];
        $kategori = \App\Models\PaketKategori::orderBy('judul')->get()
            ->sortBy(function($k) use ($prioritas) {
                foreach ($prioritas as $i => $p) {
                    if (stripos($k->judul, $p) !== false) return $i;
                }
                return 99;
            })->values();
        return view('user.semuapaketpembelian', compact('paket', 'menu', 'submenu', 'kategori'));
    }

    public function searchPaketAll(Request $request)
    {
        $search = $request->get('search');
        $kategori_id = $request->get('kategori_id');

        $paket = $this->buildSmartPaketQuery($search, $kategori_id)->paginate(12);

        if (request()->ajax()) {
            $html       = view('user._paket_list_kategori', compact('paket'))->render();
            $pagination = $paket->appends(request()->query())->links('pagination::bootstrap-4')->toHtml();
            return response()->json([
                'html'       => $html,
                'pagination' => $pagination,
                'has_more'   => $paket->hasMorePages(),
                'total'      => $paket->total(),
                'count'      => $paket->count(),
                'page'       => $paket->currentPage(),
            ]);
        }

        return $this->belipaketall($request);
    }


    public function checkout($id)
    {
        try {
            $id = Crypt::decrypt($id);
        } catch (\Exception $e) {
            if (preg_match('/^PROD-(\d+)$/i', $id, $matches)) {
                $id = (int) $matches[1];
            }
        }
        $menu = "belipaketktg";
        $submenu = "";
        $paket = PaketMst::findOrFail($id);
        $channel = ChannelTripay::where('status', 1)->get();
        $paketdtl = PaketDtl::where('fk_paket_mst', $id)->get();
        $ceksudahbeli = Transaksi::where('fk_paket_mst', $id)->where('status', 1)->where('aktif_sampai', '>=', Carbon::now())->where('fk_user_id', Auth::id())->first();
        $data_param = [
            'submenu',
            'menu',
            'paket',
            'paketdtl',
            'ceksudahbeli',
            'channel'
        ];
        if ($ceksudahbeli) {
            return view('user/belipaketdetail')->with(compact($data_param));
        }
        else {
            return view('user/checkout')->with(compact($data_param));
        }
    }
    public function cekkode(Request $request)
    {
        $idpaket = Crypt::decrypt($request->idpaket);
        $paket = PaketMst::findOrFail($idpaket);
        $kode = $request->kode;
        $cekkode = KodePotongan::where('kode', $kode)->where('status', 1)->first();
        if ($cekkode) {
            if ($cekkode->tipe == 2) {
                $potongan = $paket->harga * $cekkode->jumlah / 100;
            }
            else {
                $potongan = $cekkode->jumlah;
            }
            $total = $paket->harga - $potongan;
            if ($total < 20000) {
                $total = 20000;
            }
            else {
                $total = $total;
            }
            $promo = $paket->harga - $total;
            return response()->json([
                'idpromo' => Crypt::encrypt($cekkode->id),
                'promo' => $promo,
                'total' => $total,
                'cekkode' => $cekkode,
                'status' => true,
                'message' => 'Kode voucher berhasil digunakan'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Kode voucher tidak ditemukan'
            ]);
        }
    }
    public function belipaketktg()
    {
        $menu = "belipaketktg";
        $submenu = "";
        $kategori = PaketKategori::orderBy('judul', 'asc')->get();
        $data_param = [
            'submenu',
            'menu',
            'kategori'
        ];
        return view('user/belipaketktg')->with(compact($data_param));
    }
    public function paketsayaktg()
    {
        $menu = "paketsayaktg";
        $submenu = "";
        $paket = Transaksi::where('fk_user_id', Auth::id())->where('status', 1)->where('aktif_sampai', '>=', Carbon::now())->pluck('fk_paket_kategori')->all();
        $kategori = PaketKategori::whereIn('id', $paket)->orderBy('judul', 'asc')->get();
        $data_param = [
            'submenu',
            'menu',
            'kategori'
        ];
        return view('user/paketsayaktg')->with(compact($data_param));
    }
    public function paketsayadtl($idpaketdtl)
    {
        $id = Crypt::decrypt($idpaketdtl);
        $data = PaketMst::find($id);
        if ($data->is_gratis != 1) {
            $cekpaket = Transaksi::where('fk_user_id', Auth::id())->where('status', 1)->where('aktif_sampai', '>=', Carbon::now())->where('fk_paket_mst', $id)->first();
            if (!$cekpaket) {
                return Redirect::to(url('paketsayaktg'));
            }
        }
        $menu = "paketsayaktg";
        $submenu = "";
        $paketdtl = PaketDtl::where('fk_paket_mst', $id)->get();
        $paketvideo = PaketMateri::where('fk_paket_mst', $id)->where('jenis', 1)->get();
        $paketpdf = PaketMateri::where('fk_paket_mst', $id)->where('jenis', 2)->get();
        $paketzoom = PaketZoom::where('fk_paket_mst', $id)->get();
        $hasilujian = UMapelMst::where('fk_user_id', Auth::user()->id)->where('is_mengerjakan', 0)->orderBy('created_at', 'desc')->get();

        $data_param = [
            'submenu',
            'menu',
            'data',
            'paketdtl',
            'paketvideo',
            'paketpdf',
            'hasilujian',
            'idpaketdtl',
            'paketzoom'
        ];
        return view('user/paketsayadtl')->with(compact($data_param));
    }
    public function belipaketsubktg($id)
    {
        try {
            $id = Crypt::decrypt($id);
        } catch (\Exception $e) {
            // fallback plain ID
        }
        $menu = "belipaketktg";
        $submenu = "";
        $kategori = PaketKategori::findOrFail($id);
        $subkategori = PaketSubkategori::where('fk_paket_kategori', $id)->get();
        $data_param = [
            'submenu',
            'menu',
            'kategori',
            'subkategori'
        ];
        return view('user/belipaketsubktg')->with(compact($data_param));
    }
    public function caripaketsubktg(Request $request)
    {
        $kategoriid = $request->kategoriid;
        $datacari = $request->datacari;
        $subkategori = PaketSubkategori::where('fk_paket_kategori', $kategoriid)->where('judul', 'LIKE', '%' . $datacari . '%')->get();
        $data_param = [
            'subkategori',
            'datacari'
        ];
        $data = view('include/belipaketsubktg')->with(compact($data_param))->render();
        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }
    public function paketsayasubktg($id)
    {
        try {
            $id = Crypt::decrypt($id);
        } catch (\Exception $e) {
            // fallback plain ID
        }
        $menu = "paketsayaktg";
        $submenu = "";
        $kategori = PaketKategori::findOrFail($id);
        $paket = Transaksi::where('fk_user_id', Auth::id())->where('status', 1)->where('aktif_sampai', '>=', Carbon::now())->pluck('fk_paket_subkategori')->all();
        $subkategori = PaketSubkategori::whereIn('id', $paket)->where('fk_paket_kategori', $id)->get();
        $data_param = [
            'submenu',
            'menu',
            'kategori',
            'subkategori'
        ];
        return view('user/paketsayasubktg')->with(compact($data_param));
    }
    public function belipaket($id)
    {
        try {
            $id = Crypt::decrypt($id);
        } catch (\Exception $e) {
            // fallback plain ID
        }
        $menu = "belipaketktg";
        $submenu = "";
        $subkategori = PaketSubkategori::find($id);
        $paket = PaketMst::where('fk_paket_subkategori', $id)->get();
        $data_param = [
            'submenu',
            'menu',
            'paket',
            'subkategori'
        ];
        return view('user/belipaket')->with(compact($data_param));
    }
    public function searchPaket(Request $request, $id)
    {
        // Dekripsi id subkategori
        $subkategoriId = Crypt::decrypt($id);

        // Ambil term pencarian
        $searchTerm = $request->input('search');

        // Filter paket berdasarkan fk_paket_subkategori dan judul (ubah filter sesuai kebutuhan)
        $paket = PaketMst::where('fk_paket_subkategori', $subkategoriId)
            ->where('judul', 'LIKE', '%' . $searchTerm . '%')
            ->get();

        // Render partial view dengan data paket yang telah difilter
        return view('user._paket_list', compact('paket'))->render();
    }

    public function paketsaya($id)
    {
        $id = Crypt::decrypt($id);
        $menu = "paketsayaktg";
        $submenu = "";
        $paket = Transaksi::where('fk_user_id', Auth::id())->where('status', 1)->where('aktif_sampai', '>=', Carbon::now())->pluck('fk_paket_mst')->all();
        $subkategori = PaketSubkategori::find($id);
        $paket = PaketMst::whereIn('id', $paket)->where('fk_paket_subkategori', $id)->get();
        $data_param = [
            'submenu',
            'menu',
            'paket',
            'subkategori'
        ];
        return view('user/paketsaya')->with(compact($data_param));
    }
    public function paketgratis()
    {
        $menu = "paketsayaktg";
        $submenu = "";
        $paket = PaketMst::where('is_gratis', 1)->get();
        $data_param = [
            'submenu',
            'menu',
            'paket'
        ];
        return view('user/paketgratis')->with(compact($data_param));
    }

public function profileuser()
{
    $voucher  = KodePotongan::where('status', 1)->get();
    $provinsi = MasterProvinsi::all();
    $menu     = "profiluser";
    $submenu  = "";

    $currentUserId = Auth::id();

    // ── Referral data ──────────────────────────────────────────────────────
    $referrals = User::where('affiliate_from_user_id', $currentUserId)
        ->select('id', 'name', 'email', 'created_at')
        ->withCount(['transaksi as pembelian_count' => function ($query) {
            $query->where('status', '1');
        }])
        ->get()
        ->map(function ($user) use ($currentUserId) {

            $transaksis = Transaksi::where('affiliate_user_id', $currentUserId)
                ->where('fk_user_id', $user->id)
                ->where('status', 1)
                ->get(['harga', 'affiliate_commission_amount', 'affiliate_commission_type']);

            $user->komisi_all = $transaksis->sum(function ($trx) {
                return $trx->affiliate_commission_type === 'percent'
                    ? ($trx->harga * ($trx->affiliate_commission_amount / 100))
                    : $trx->affiliate_commission_amount;
            });

            return $user;
        });

    // ── Affiliate withdrawals ──────────────────────────────────────────────
    $pendingWithdrawals = AffiliateWithdrawal::forUser($currentUserId)
        ->byStatus('pending')
        ->get();

    $total_withdrawn = AffiliateWithdrawal::forUser($currentUserId)
        ->byStatus('approved')
        ->sum('amount');

    // ── Activity log user ──────────────────────────────────────────────────
    $activityLogs = DB::table('activity_logs')
        ->where('user_id', $currentUserId)
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    // ──────────────────────────────────────────────────────────────────────
    $data_param = [
        'submenu',
        'menu',
        'provinsi',
        'voucher',
        'referrals',
        'pendingWithdrawals',
        'total_withdrawn',
        'activityLogs',          // ← variabel baru
    ];

    return view('user/profileuser')->with(compact($data_param));
}

    public function tambahalamat()
    {
        $provinsi = RajaOngkir::provinsi()->all();
        $menu = "";
        $submenu = "";
        $data_param = [
            'submenu',
            'menu',
            'provinsi'
        ];
        return view('user/tambahalamat')->with(compact($data_param));
    }
    public function ubahalamat($id)
    {
        $id = Crypt::decrypt($id);
        $alamat = UserAlamat::where('id', $id)->where('fk_user_id', Auth::id())->firstOrFail();
        $provinsi = RajaOngkir::provinsi()->all();
        $kabupaten = RajaOngkir::kota()->dariProvinsi($alamat->fk_provinsi)->get();
        $menu = "";
        $submenu = "";
        $data_param = [
            'submenu',
            'menu',
            'alamat',
            'provinsi',
            'kabupaten'
        ];
        return view('user/ubahalamat')->with(compact($data_param));
    }
    public function simpanalamat(Request $request)
    {
        $data['fk_user_id'] = Auth::id();
        $data['nama_penerima'] = $request->nama_penerima;
        $data['no_hp_penerima'] = $request->no_hp_penerima;
        $data['fk_provinsi'] = $request->provinsi;
        $data['fk_kabupaten'] = $request->kabupaten;
        $data['kode_pos'] = $request->kode_pos;
        $data['alamat_lengkap'] = $request->alamat_lengkap;
        $data['created_by'] = Auth::id();
        $data['created_at'] = Carbon::now()->toDateTimeString();
        $data['updated_by'] = Auth::id();
        $data['updated_at'] = Carbon::now()->toDateTimeString();
        $usoaldtl = UserAlamat::create($data);
        return response()->json([
            'status' => true,
            'message' => 'Alamat berhasil ditambahkan'
        ]);
    }
    public function updatealamat(Request $request)
    {
        $id = Crypt::decrypt($request->id_data);
        $alamat = UserAlamat::where('id', $id)->where('fk_user_id', Auth::id())->first();
        if (!$alamat) {
            return response()->json(['status' => false, 'message' => 'Alamat tidak ditemukan'], 403);
        }
        $data['nama_penerima'] = $request->nama_penerima;
        $data['no_hp_penerima'] = $request->no_hp_penerima;
        $data['fk_provinsi'] = $request->provinsi;
        $data['fk_kabupaten'] = $request->kabupaten;
        $data['kode_pos'] = $request->kode_pos;
        $data['alamat_lengkap'] = $request->alamat_lengkap;
        $data['created_by'] = Auth::id();
        $data['created_at'] = Carbon::now()->toDateTimeString();
        $data['updated_by'] = Auth::id();
        $data['updated_at'] = Carbon::now()->toDateTimeString();
        $usoaldtl = $alamat->update($data);
        return response()->json([
            'status' => true,
            'message' => 'Alamat berhasil diubah'
        ]);
    }
    public function hapusalamat(Request $request)
    {
        $id = Crypt::decrypt($request->id_data[0]);
        $alamat = UserAlamat::where('id', $id)->where('fk_user_id', Auth::id())->first();
        if (!$alamat) {
            return response()->json(['status' => false, 'message' => 'Alamat tidak ditemukan'], 403);
        }
        $data['status'] = 0;
        $usoaldtl = $alamat->update($data);
        return response()->json([
            'status' => true,
            'message' => 'Alamat berhasil dihapus'
        ]);
    }
    public function pembelian()
    {
        $template = Template::where('id', '<>', '~')->first();
        $menu = "pembelian";
        $submenu = "";
        $data = Transaksi::where('fk_user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
        $data_param = [
            'submenu',
            'menu',
            'data',
            'template'
        ];
        return view('user/pembelian')->with(compact($data_param));
    }
    public function updatebuktibayar(Request $request)
    {
        $id = Crypt::decrypt($request->id_transaksi);
        $transaksi = Transaksi::where('id', $id)->where('fk_user_id', Auth::id())->first();
        if (!$transaksi) {
            return response()->json(['status' => false, 'message' => 'Data transaksi tidak ditemukan'], 403);
        }
        if ($files = $request->file("photo")) {
            $data['bukti'] = $this->storeUploadedFile($files, 'upload/user/bukti/', 'Bukti', ['jpg', 'jpeg', 'png', 'webp', 'pdf']);
        }
        $transaksi->update($data);
        return response()->json([
            'status' => true,
            'message' => 'Terima kasih. Bukti bayar akan dicek terlebih dahulu. Jika ada kendala hubungin admin untuk informasi lebih lanjut'
        ]);
    }
    public function daftar(Request $request, $id)
    {
        $id = Crypt::decrypt($id);
        $mastermember = PaketMst::find($id);
        $now = Carbon::now()->toDateTimeString();
        if ($now < $mastermember->mulai_daftar) {
            return response()->json([
                'status' => false,
                'message' => 'Pendaftaran belum dimulai!'
            ]);
            dd('Error');
        }
        else {
            if ($now > $mastermember->selesai_daftar) {
                return response()->json([
                    'status' => false,
                    'message' => 'Pendaftaran sudah berakhir!'
                ]);
                dd('Error');
            }
        }
        $cek = Transaksi::where('fk_user_id', Auth::id())->where('fk_event_mst_id', $id)->first();
        if ($cek) {
            return response()->json([
                'status' => false,
                'message' => 'Anda sudah mendaftar event ini, hubungi admin untuk konfirmasi!'
            ]);
            dd('Error');
        }
        $merchantOrderId = time();
        $responcreate['merchant_order_id'] = $merchantOrderId;
        $responcreate['fk_user_id'] = Auth::id();
        $responcreate['fk_event_mst_id'] = $mastermember->id;
        $responcreate['fk_mapel_mst'] = json_encode($request->id_active);
        $responcreate['harga'] = $mastermember->harga;
        $responcreate['status'] = 0;
        $responcreate['expired'] = Carbon::now()->addMinutes(180)->toDateTimeString();
        $responcreate['created_by'] = Auth::id();
        $responcreate['created_at'] = Carbon::now()->toDateTimeString();
        $responcreate['updated_by'] = Auth::id();
        $responcreate['updated_at'] = Carbon::now()->toDateTimeString();
        $createdata = Transaksi::create($responcreate);
        if ($createdata) {
            $jumlah_syarat = $request->jumlah_syarat;
            if ($jumlah_syarat > 0) {
                for ($i = 1; $i <= $jumlah_syarat; $i++) {
                    $data['created_by'] = Auth::id();
                    $data['created_at'] = Carbon::now()->toDateTimeString();
                    $data['updated_by'] = Auth::id();
                    $data['updated_at'] = Carbon::now()->toDateTimeString();
                    $data['fk_users'] = Auth::user()->id;
                    $data['fk_event_mst'] = $id;
                    $x = "id_syarat_" . $i;
                    $data['fk_event_syarat'] = $request->$x;
                    $eventsyarat = EventSyarat::find($data['fk_event_syarat']);
                    $data['judul'] = $eventsyarat->judul;
                    $data['ket'] = $eventsyarat->ket;
                    $x = "photo_" . $i;
                    if ($files = $request->file($x)) {
                        $data['foto'] = $this->storeUploadedFile($files, 'upload/' . $id . '/syaratuser/' . Auth::id() . '/', 'Syarat', ['jpg', 'jpeg', 'png', 'webp', 'pdf']);
                    }
                    UEventSyarat::create($data);
                }
            }
            return response()->json([
                'status' => true,
                'message' => 'Halaman akan diarahakan otomatis. Mohon Tunggu...',
                'id' => Crypt::encrypt($createdata->id)
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal, mohon coba kembali !'
            ]);
        }
    }
    public function rankingtryout($id)
    {
        $id = Crypt::decrypt($id);
        $menu = "tryout";
        $submenu = "";
        $datapaket = PaketSoalMst::find($id);
        if (Auth::user()->user_level == 1) {
            $extend = "layouts.SkydashAdmin";
        }
        else {
            $extend = "layouts.Skydash";
        }
        $udatapaket = UMapelMst::where('fk_mapel_mst', $id)->where('is_mengerjakan', 0)->orderBy('set_nilai', 'desc')->get();
        // $udatapaket = UMapelMst::where('fk_paket_soal_mst',$id)->get();
        $data_param = [
            'submenu',
            'menu',
            'datapaket',
            'udatapaket',
            'extend'
        ];
        return view('user/rankingtryout')->with(compact($data_param));
    }
    public function rankingpaket($id)
    {
        $id = Crypt::decrypt($id);
        $menu = "";
        $submenu = "";
        $datapaket = PaketSoalMst::find($id);
        if (Auth::user()->user_level == 1) {
            $extend = "layouts.SkydashAdmin";
        }
        else {
            $extend = "layouts.Skydash";
        }
        $udatapaket = UMapelMst::where('fk_mapel_mst', $id)->where('is_mengerjakan', 0)->orderBy('created_at', 'desc')->get()->unique('fk_user_id');
        // $udatapaket = UMapelMst::where('fk_paket_soal_mst',$id)->get();
        $data_param = [
            'submenu',
            'menu',
            'datapaket',
            'udatapaket',
            'extend'
        ];
        return view('user/rankingpaket')->with(compact($data_param));
    }
    public function rankingpaketkec($id)
    {
        $id = Crypt::decrypt($id);
        $menu = "kerjakansoal";
        $submenu = "";
        $datapaket = PaketSoalKecermatanMst::find($id);
        $udatapaket = UPaketSoalKecermatanMst::select('*', DB::raw('AVG(nilai) as totalnilai'))->where('fk_paket_soal_kecermatan_mst', $id)->where('is_mengerjakan', 2)->groupBy('fk_user_id')->orderBy('totalnilai', 'desc')->get();
        if (Auth::user()->user_level == 1) {
            $extend = "layouts.SkydashAdmin";
        }
        else {
            $extend = "layouts.Skydash";
        }
        // $udatapaket = UMapelMst::where('fk_paket_soal_mst',$id)->get();
        $data_param = [
            'submenu',
            'menu',
            'datapaket',
            'udatapaket',
            'extend'
        ];
        return view('user/rankingpaketkec')->with(compact($data_param));
    }
    public function klaimhadiah($id)
    {
        $id = Crypt::decrypt($id);
        $menu = "klaimkadiah";
        $submenu = "";
        $cekdata = UMapelMst::where('fk_mapel_mst', $id)->where('fk_user_id', Auth::id())->where('is_mengerjakan', 0)->get();
        if ($cekdata) {
            $paket = PaketHadiah::where('fk_mapel_mst', $id)->get();
            $data_param = [
                'submenu',
                'menu',
                'paket'
            ];
            return view('user/klaimhadiah')->with(compact($data_param));
            dd('Error');
        }
        else {
            return Redirect::to(url('jadwal'));
        }
    }
    public function batalkanpesanan(Request $request)
    {
        $id = Crypt::decrypt($request->idtransaksi[0]);
        $transaksi = Transaksi::where('id', $id)->where('fk_user_id', Auth::id())->where('status', '!=', 1)->first();
        if (!$transaksi) {
            return response()->json(['status' => false, 'message' => 'Transaksi tidak ditemukan atau tidak dapat dibatalkan'], 403);
        }
        $data['status'] = 2;
        $cek = $transaksi->update($data);
        if ($cek) {
            return response()->json([
                'status' => true,
                'message' => 'Transaksi berhasil dibatalkan!'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal!'
            ]);
        }
    }
    public function hapuskeranjang(Request $request)
    {
        $id = Crypt::decrypt($request->id_data[0]);
        $keranjang = Keranjang::where('id', $id)->where('fk_user_id', Auth::id())->first();
        if (!$keranjang) {
            return response()->json(['status' => false, 'message' => 'Data keranjang tidak ditemukan'], 403);
        }
        $data['deleted_by'] = Auth::id();
        $data['deleted_at'] = Carbon::now()->toDateTimeString();
        $updateData = $keranjang->update($data);
        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
    public function keranjangku()
    {
        $menu = "klaimkadiah";
        $submenu = "";
        $template = Template::where('id', '<>', '~')->first();
        $data = Keranjang::where('fk_user_id', Auth::id())->where('status', 0)->get();
        $data_param = [
            'submenu',
            'menu',
            'data',
            'template'
        ];
        return view('user/keranjang')->with(compact($data_param));
    }
    public function cekongkir(Request $request)
    {
        $template = Template::where('id', '<>', '~')->first();
        $idpaket = $request->id_paket;
        $idkurir = $request->id_kurir;
        $idalamat = $request->id_alamat;
        if (!$idkurir) {
            return response()->json([
                'status' => false,
                'data' => ""
            ]);
            dd('Error');
        }
        if (!$idalamat) {
            return response()->json([
                'status' => false,
                'data' => ""
            ]);
            dd('Error');
        }
        if (!$template->fk_kabupaten) {
            return response()->json([
                'status' => false,
                'data' => ""
            ]);
            dd('Error');
        }
        $berat = 0;
        foreach ($idpaket as $key) {
            $id = Crypt::decrypt($key);
            $data = PaketHadiah::find($id);
            $berat += $data ? $data->berat : 0;
        }
        $dataalamat = UserAlamat::find($request->id_alamat);
        $dataongkir = RajaOngkir::ongkosKirim([
            'origin' => $template->fk_kabupaten, // ID kota/kabupaten asal
            'destination' => $dataalamat->fk_kabupaten, // ID kota/kabupaten tujuan
            'weight' => $berat, // berat barang dalam gram
            'courier' => $idkurir // kode kurir pengiriman: ['jne', 'tiki', 'pos'] untuk starter
        ])->get();
        return response()->json([
            'status' => true,
            'data' => $dataongkir
        ]);
    }
    public function cekujian()
    {
        $ceksedangmengerjakan = UMapelMst::where('fk_user_id', Auth::id())->where('is_mengerjakan', 1)->first();
        if ($ceksedangmengerjakan) {
            return response()->json([
                'idpaket' => Crypt::encrypt($ceksedangmengerjakan->id),
                'status' => false,
                'message' => 'Ada ujian yang sedang dikerjakan! <b>' . $ceksedangmengerjakan->judul . '.</b><br>Apakah anda ingin melanjutkan ujiannya?'
            ]);
        }
        else {
            return response()->json([
                'status' => true,
                'message' => 'Tidak ada ujian yang sedang dikerjakan'
            ]);
        }
    }
    public function listalamat()
    {
        $menu = "listalamat";
        $submenu = "";
        $data = UserAlamat::where('fk_user_id', Auth::id())->where('status', 1)->get();
        $data_param = [
            'submenu',
            'menu',
            'data'
        ];
        return view('user/listalamat')->with(compact($data_param));
    }
    public function jadwal()
    {
        $menu = "jadwal";
        $submenu = "";
        $paket = PaketSoalMst::all();
        $paketkecermatan = PaketSoalKecermatanMst::all();
        $ceksedangmengerjakan = UMapelMst::where('fk_user_id', Auth::id())->where('is_mengerjakan', 1)->first();
        if ($ceksedangmengerjakan) {
            $upaketsoalmst = UMapelMst::find($ceksedangmengerjakan->id);
            $now = Carbon::now()->toDateTimeString();
            $data_param = [
                'submenu',
                'menu',
                'upaketsoalmst',
                'now'
            ];
            return view('user/ujian')->with(compact($data_param));
            dd('Error');
        }
        $ceksedangmengerjakan = UPaketSoalKecermatanMst::where('fk_user_id', Auth::id())->where('is_mengerjakan', 1)->first();
        if ($ceksedangmengerjakan) {
            $upaketsoalmst = UPaketSoalKecermatanMst::find($ceksedangmengerjakan->id);
            $upaketsoaldtl = UPaketSoalKecermatanSoalDtl::where('fk_u_paket_soal_kecermatan_mst', $ceksedangmengerjakan->id)->get();
            $soalmst = UPaketSoalKecermatanSoalMst::where('fk_u_paket_soal_kecermatan_mst', $ceksedangmengerjakan->id)->where('is_mengerjakan', 1)->first();
            if (!$soalmst) {
                $soalmst = UPaketSoalKecermatanSoalMst::where('fk_u_paket_soal_kecermatan_mst', $ceksedangmengerjakan->id)->where('is_mengerjakan', 0)->first();
                if ($soalmst) {
                    $dataupdate['mulai'] = Carbon::now()->toDateTimeString();
                    $dataupdate['selesai'] = Carbon::now()->addSeconds($soalmst->waktu)->toDateTimeString();
                    $dataupdate['is_mengerjakan'] = 1;
                    UPaketSoalKecermatanSoalMst::find($soalmst->id)->update($dataupdate);
                    $soalmst = UPaketSoalKecermatanSoalMst::find($soalmst->id);
                }
                else {
                    $data_param = [
                        'submenu',
                        'menu',
                        'paket',
                        'paketkecermatan'
                    ];
                    if (Auth::user()->user_level == 4) {
                        return view('user/kerjakansoaluser')->with(compact($data_param));
                    }
                    else {
                        return view('user/kerjakansoal')->with(compact($data_param));
                    }
                    dd('Error');
                }
            }
            $now = Carbon::now()->toDateTimeString();
            $data_param = [
                'submenu',
                'menu',
                'upaketsoalmst',
                'soalmst',
                'upaketsoaldtl',
                'now'
            ];
            return view('user/ujiankecermatan')->with(compact($data_param));
            dd('Error');
        }
        $data_param = [
            'submenu',
            'menu',
            'paket',
            'paketkecermatan'
        ];
        if (Auth::user()->user_level == 4) {
            return view('user/kerjakansoal')->with(compact($data_param));
        }
        else {
            return view('user/kerjakansoal')->with(compact($data_param));
        }
    }
    public function mulaiujian(Request $request, $id)
    {
        $ceksedangmengerjakan = UMapelMst::where('fk_user_id', Auth::id())->where('is_mengerjakan', 1)->first();
        if ($ceksedangmengerjakan) {
            return response()->json([
                'idpaket' => Crypt::encrypt($ceksedangmengerjakan->id),
                'status' => false,
                'cek' => 'ada',
                'message' => 'Ada ujian yang sedang dikerjakan! <b>' . $ceksedangmengerjakan->judul . '.</b><br>Apakah anda ingin melanjutkan ujiannya?'
            ]);
            dd('Error');
        }
        $idpaketdtl = $request->idpaketdtl;
        try {
            $idpaketsoalmst = Crypt::decrypt($request->id_paket_soal_mst[0]);
        }
        catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json([
                'status' => false,
                'message' => 'Data sesi ujian tidak valid atau kadaluarsa. Silakan refresh halaman dan coba lagi.'
            ], 400);
        }
        $paketsoalmst = PaketSoalMst::find($idpaketsoalmst);
        if ($paketsoalmst->tryout == 1) {
            $ceksudahmengerjakan = UMapelMst::where('fk_user_id', Auth::id())->where('fk_mapel_mst', $idpaketsoalmst)->first();
            if ($ceksudahmengerjakan) {
                return response()->json([
                    'status' => false,
                    'message' => 'Anda sudah mengerjakan ujian ini!'
                ]);
                dd('Error');
            }
            $now = Carbon::now()->toDateTimeString();
            if ($now < $paketsoalmst->mulai) {
                return response()->json([
                    'status' => false,
                    'message' => 'Ujian belum dimulai!'
                ]);
                dd('Error');
            }
            else {
                if ($now > $paketsoalmst->selesai) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Ujian sudah berakhir!'
                    ]);
                    dd('Error');
                }
            }
        }
        if ($paketsoalmst) {
            $data1['fk_user_id'] = Auth::id();
            $data1['fk_mapel_mst'] = $paketsoalmst->id;
            $data1['tryout'] = $paketsoalmst->tryout;
            $data1['judul'] = $paketsoalmst->judul;
            $data1['nilai'] = 0;
            $data1['set_nilai'] = 0;
            $data1['kkm'] = $paketsoalmst->kkm;
            $data1['jenis_waktu'] = $paketsoalmst->jenis_waktu;
            $data1['is_kkm'] = $paketsoalmst->is_kkm;
            $data1['is_acak'] = $paketsoalmst->is_acak;
            $data1['bagi_jawaban'] = $paketsoalmst->bagi_jawaban;
            $data1['jenis_pembahasan'] = $paketsoalmst->jenis_pembahasan;
            $data1['pembahasan'] = $paketsoalmst->pembahasan;
            $data1['sertifikat'] = $paketsoalmst->sertifikat;
            $data1['jenis_penilaian'] = $paketsoalmst->jenis_penilaian;
            $data1['waktu'] = $paketsoalmst->waktu;
            $data1['mulai'] = Carbon::now()->toDateTimeString();
            if ($paketsoalmst->tryout == 1) {
                $data1['selesai'] = $paketsoalmst->selesai;
            }
            else {
                $data1['selesai'] = Carbon::now()->addMinutes($paketsoalmst->waktu)->toDateTimeString();
            }
            $data1['is_mengerjakan'] = 1;
            $data1['status'] = 0;
            $data1['total_soal'] = $paketsoalmst->total_soal;
            $data1['ket'] = $paketsoalmst->ket;
            $data1['created_by'] = Auth::id();
            $data1['created_at'] = Carbon::now()->toDateTimeString();
            $data1['updated_by'] = Auth::id();
            $data1['updated_at'] = Carbon::now()->toDateTimeString();
            $upaketsoalmst = UMapelMst::create($data1);
            if ($paketsoalmst->is_acak == 1) {
                $paketsoalktg = PaketSoalKtg::where('fk_paket_soal_mst', $idpaketsoalmst)->inRandomOrder()->get();
            }
            else {
                $paketsoalktg = PaketSoalKtg::where('fk_paket_soal_mst', $idpaketsoalmst)->get();
            }
            $nomor = 1;
            $hitungwaktu = 0;
            foreach ($paketsoalktg as $key) {
                $data2['fk_user_id'] = Auth::id();
                $data2['fk_u_paket_soal_mst'] = $upaketsoalmst->id;
                $data2['nilai'] = 0;
                $ktgsoal = KategoriSoal::find($key->fk_kategori_soal);
                $data2['judul'] = $ktgsoal->judul;
                $data2['ket'] = $ktgsoal->ket;
                $data2['kkm'] = $key->kkm;
                $data2['waktu'] = $key->waktu;
                $data2['jumlah_soal'] = $key->jumlah_soal;
                if ($paketsoalmst->jenis_waktu == 1) {
                    $data2['is_mengerjakan'] = 1;
                }
                elseif ($paketsoalmst->jenis_waktu == 2) {
                    if ($nomor == 1) {
                        $data2['is_mengerjakan'] = 1;
                    }
                    else {
                        $data2['is_mengerjakan'] = 0;
                    }
                    // $data2['mulai'] = Carbon::now()->addSeconds($hitungselesaicountdown)->addMinutes($hitungwaktu)->toDateTimeString();
                    $data2['mulai'] = Carbon::now()->addMinutes($hitungwaktu)->toDateTimeString();
                    $hitungwaktu = $hitungwaktu + $key->waktu;
                    $data2['selesai'] = Carbon::now()->addMinutes($hitungwaktu)->toDateTimeString();
                }
                $data2['created_by'] = Auth::id();
                $data2['created_at'] = Carbon::now()->toDateTimeString();
                $data2['updated_by'] = Auth::id();
                $data2['updated_at'] = Carbon::now()->toDateTimeString();
                $upaketsoalktg = UPaketSoalKtg::create($data2);
                if ($paketsoalmst->is_acak == 1) {
                    $paketsoaldtl = PaketSoalDtl::where('fk_paket_soal_mst', $idpaketsoalmst)->where('fk_paket_soal_ktg', $key->id)->inRandomOrder()->get();
                }
                else {
                    $paketsoaldtl = PaketSoalDtl::where('fk_paket_soal_mst', $idpaketsoalmst)->where('fk_paket_soal_ktg', $key->id)->get();
                }
                foreach ($paketsoaldtl as $key2) {
                    $data3['fk_user_id'] = Auth::id();
                    $data3['fk_u_paket_soal_ktg'] = $upaketsoalktg->id;
                    $data3['fk_u_paket_soal_mst'] = $upaketsoalmst->id;
                    $mastersoal = MasterSoal::find($key2->fk_master_soal);
                    $data3['no_soal'] = $nomor;
                    $data3['soal'] = $mastersoal->soal;
                    $data3['a'] = $mastersoal->a;
                    $data3['b'] = $mastersoal->b;
                    $data3['c'] = $mastersoal->c;
                    $data3['d'] = $mastersoal->d;
                    $data3['e'] = $mastersoal->e;
                    $data3['point_a'] = $mastersoal->point_a;
                    $data3['point_b'] = $mastersoal->point_b;
                    $data3['point_c'] = $mastersoal->point_c;
                    $data3['point_d'] = $mastersoal->point_d;
                    $data3['point_e'] = $mastersoal->point_e;
                    $maxpoint = max($mastersoal->point_a, $mastersoal->point_b, $mastersoal->point_c, $mastersoal->point_d, $mastersoal->point_e);
                    $data3['max_point'] = $maxpoint;
                    $data3['jawaban'] = $mastersoal->jawaban;
                    $data3['pembahasan'] = $mastersoal->pembahasan;
                    $data3['created_by'] = Auth::id();
                    $data3['created_at'] = Carbon::now()->toDateTimeString();
                    $data3['updated_by'] = Auth::id();
                    $data3['updated_at'] = Carbon::now()->toDateTimeString();
                    $upaketsoaldtl = UPaketSoalDtl::create($data3);
                    $nomor++;
                }
            }
            logActivity(
                'Mulai Ujian',
                'Mengerjakan Paket Soal "' . $paketsoalmst->judul
            );

            return response()->json([
                'status' => true,
                'idpaketdtl' => $idpaketdtl,
                'id' => Crypt::encrypt($upaketsoalmst->id),
                'message' => 'Halaman akan diarahkan otomatis'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }
    }
    public function cekLimitTransaksi(Request $request)    {
        $transactionId = $request->input('transaction_id');

        if (!$transactionId) {
            return response()->json([
                'status' => false,
                'message' => 'Transaction ID tidak ditemukan.'
            ]);
        }

        $transaksi = Transaksi::where('id', $transactionId)->first(); // Sesuaikan field

        if (!$transaksi) {
            return response()->json([
                'status' => false,
                'message' => 'Transaksi tidak ditemukan.'
            ]);
        }

        $limitTersisa = $transaksi->limit; // Gunakan field 'limit' yang merupakan limit sisa

        if ($limitTersisa <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Limit kerjakan soal sudah habis. Silakan upgrade paket.',
                'limit_tersisa' => 0
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Limit tersisa: ' . $limitTersisa . ' kali.',
            'limit_tersisa' => $limitTersisa
        ]);    }
    public function mulaiujiankecermatan(Request $request, $id)
    {
        $ceksedangmengerjakan = UPaketSoalKecermatanMst::where('fk_user_id', Auth::id())->where('is_mengerjakan', 1)->first();
        if ($ceksedangmengerjakan) {
            return response()->json([
                'status' => false,
                'message' => 'Harap refresh halaman terlebih dahulu'
            ]);
            dd('Error');
        }
        $idpaketsoalmst = Crypt::decrypt($request->id_paket_soal_mst[0]);
        $paketsoalmst = PaketSoalKecermatanMst::find($idpaketsoalmst);
        $paketsoaldtl = PaketSoalKecermatanDtl::where('fk_paket_soal_kecermatan_mst', $idpaketsoalmst)->inRandomOrder()->get();
        if ($paketsoalmst) {
            $data1['fk_user_id'] = Auth::id();
            $data1['fk_paket_soal_kecermatan_mst'] = $paketsoalmst->id;
            $data1['judul'] = $paketsoalmst->judul;
            $data1['kkm'] = $paketsoalmst->kkm;
            $data1['nilai'] = 0;
            $data1['mulai'] = Carbon::now()->toDateTimeString();
            $data1['is_mengerjakan'] = 1;
            $data1['total_soal'] = $paketsoalmst->total_soal;
            $data1['ket'] = $paketsoalmst->ket;
            $data1['created_by'] = Auth::id();
            $data1['created_at'] = Carbon::now()->toDateTimeString();
            $data1['updated_by'] = Auth::id();
            $data1['updated_at'] = Carbon::now()->toDateTimeString();
            $upaketsoalmst = UPaketSoalKecermatanMst::create($data1);
            foreach ($paketsoaldtl as $key) {
                $mastersoal = MasterSoalKecermatan::find($key->fk_master_soal_kecermatan);
                $dtlsoal = DtlSoalKecermatan::where('fk_master_soal_kecermatan', $key->fk_master_soal_kecermatan)->inRandomOrder()->get();
                $ktgsoal = KategoriSoalKecermatan::find($mastersoal->fk_kategori_soal_kecermatan);
                $data2['fk_u_paket_soal_kecermatan_mst'] = $upaketsoalmst->id;
                $data2['fk_kategori_soal_kecermatan'] = $key->fk_kategori_soal_kecermatan;
                $data2['judul_kategori'] = $ktgsoal->judul;
                $data2['karakter'] = $mastersoal->karakter;
                $data2['kiasan'] = $mastersoal->kiasan;
                $data2['waktu'] = $mastersoal->waktu;
                $data2['created_by'] = Auth::id();
                $data2['created_at'] = Carbon::now()->toDateTimeString();
                $data2['updated_by'] = Auth::id();
                $data2['updated_at'] = Carbon::now()->toDateTimeString();
                $usoalmst = UPaketSoalKecermatanSoalMst::create($data2);
                $detik_mulai = $mastersoal->waktu;
                foreach ($dtlsoal as $key2) {
                    $data3['fk_u_paket_soal_kecermatan_mst'] = $upaketsoalmst->id;
                    $data3['fk_u_paket_soal_kecermatan_soal_mst'] = $usoalmst->id;
                    $data3['soal'] = $key2->soal;
                    $data3['jawaban'] = $key2->jawaban;
                    $data3['waktu'] = $key2->waktu;
                    $data3['detik_mulai'] = $detik_mulai;
                    $detik_mulai = $detik_mulai - $key2->waktu;
                    $data3['detik_akhir'] = $detik_mulai + 1;
                    $data3['created_by'] = Auth::id();
                    $data3['created_at'] = Carbon::now()->toDateTimeString();
                    $data3['updated_by'] = Auth::id();
                    $data3['updated_at'] = Carbon::now()->toDateTimeString();
                    $usoaldtl = UPaketSoalKecermatanSoalDtl::create($data3);
                }
            }
            logActivity(
                'Mulai Ujian Kecermatan',
                'Memulai ujian kecermatan "' . $paketsoalmst->judul . '", KKM ' . $paketsoalmst->kkm
                . ', pada ' . now()->format('d/m/Y H:i')
            );
            return response()->json([
                'status' => true,
                'id' => Crypt::encrypt($upaketsoalmst->id),
                'message' => 'Halaman akan diarahkan otomatis, mohon tunggu...'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }
    }
    public function ujian($id)
    {
        $idupaketsoalmst = Crypt::decrypt($id);
        $upaketsoalmst = UMapelMst::with([
            'u_paket_soal_dtl_r',
            'u_paket_soal_dtl_r.u_paket_soal_ktg_r'
        ])->find($idupaketsoalmst);
        if (!$upaketsoalmst || (int) $upaketsoalmst->fk_user_id !== (int) Auth::id()) {
            abort(403);
        }
        if ($upaketsoalmst->tryout == 1) {
            $menu = "tryout";
        }
        else {
            $menu = "paketsayaktg";
        }
        $submenu = "";
        $now = Carbon::now()->toDateTimeString();
        if ($upaketsoalmst->is_mengerjakan == 0) {
            return Redirect::to(url('paketsayaktg'));
        }
        else {
            $data_param = [
                'submenu',
                'menu',
                'upaketsoalmst',
                'now'
            ];
            if ($upaketsoalmst->jenis_waktu == 1) {
                return view('user/ujian')->with(compact($data_param));
            }
            else {
                return view('user/ujianpersesi')->with(compact($data_param));
            }
        }
    }
    // public function ujiankecermatan($id)
    // {
    //     $idupaketsoalmst = Crypt::decrypt($id);
    //     $menu = "kerjakansoal";
    //     $submenu="";
    //     $upaketsoalmst = UPaketSoalKecermatanMst::find($idupaketsoalmst);
    //     if ($upaketsoalmst->is_mengerjakan==0) {
    //         return Redirect::to(url('hasilujian'));
    //     }else{
    //         $data_param = [
    //             'submenu','menu','upaketsoalmst'
    //         ];
    //         return view('user/ujiankecermatan')->with(compact($data_param));
    //     }
    // }
    public function updatejawaban(Request $request)
    {
        // Gabungkan 3 query menjadi 1 dengan eager load
        $upaketsoaldtl = UPaketSoalDtl::select(
                'id','fk_user_id','fk_u_paket_soal_mst','jawaban',
                'tingkat','point_a','point_b','point_c','point_d','point_e'
            )->find($request->idpaketdl);

        if (!$upaketsoaldtl || (int) $upaketsoaldtl->fk_user_id !== (int) Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Data soal tidak ditemukan'], 403);
        }

        $cekismengerjakan = UMapelMst::select('id','fk_user_id','is_mengerjakan','jenis_penilaian')
            ->find($upaketsoaldtl->fk_u_paket_soal_mst);

        if (!$cekismengerjakan || (int) $cekismengerjakan->fk_user_id !== (int) Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Data sesi ujian tidak ditemukan'], 403);
        }

        if ($cekismengerjakan->is_mengerjakan == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Tidak dapat menyimpan jawaban karena ujian telah selesai'
            ]);
        }
        if ($cekismengerjakan->jenis_penilaian == 1) {
            $data['jawaban_user'] = $request->jawaban;
            $datapoint = "point_" . $request->jawaban;
            $data['benar_salah'] = $upaketsoaldtl->$datapoint; // pakai objek yang sudah ada, tidak query ulang
            $updateJawaban = UPaketSoalDtl::where('id', $request->idpaketdl)->update($data);
        // $upaketsoalktg = UPaketSoalKtg::where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->get();
        // foreach ($upaketsoalktg as $key) {
        //     $jumlahbenar = UPaketSoalDtl::where('fk_u_paket_soal_ktg',$key->id)->where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->where('benar_salah',1)->get();
        //     if($key->jumlah_soal==0){
        //         $nilai = 0;
        //     }else{
        //         $nilai = (count($jumlahbenar)/$key->jumlah_soal)*100;
        //     }
        //     $datanilai['nilai'] = (int)$nilai;
        //     if($datanilai['nilai']>100){
        //         $datanilai['nilai']=100;
        //     }
        //     UPaketSoalKtg::find($key->id)->update($datanilai);
        // }
        // $totalsoal = UPaketSoalDtl::where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->get();
        // $totalbenar = UPaketSoalDtl::where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->where('benar_salah',1)->get();
        // $nilaiakhir = count($totalbenar) / count($totalsoal) * 100;
        // $datanilaiakhir['nilai'] = (int) $nilaiakhir;
        // $datanilaiakhir['set_nilai'] = (int) $nilaiakhir;
        // UMapelMst::find($upaketsoaldtl->fk_u_paket_soal_mst)->update($datanilaiakhir);
        }
        elseif ($cekismengerjakan->jenis_penilaian == 2) {
            $data['jawaban_user'] = $request->jawaban;
            $tingkat = (int)$upaketsoaldtl->tingkat;
            if ($upaketsoaldtl->jawaban == $request->jawaban) {
                $data['benar_salah'] = $tingkat;
            }
            else {
                $data['benar_salah'] = 0;
            }
            $updateJawaban = UPaketSoalDtl::find($request->idpaketdl)->update($data);
        // $upaketsoalktg = UPaketSoalKtg::where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->get();
        // foreach ($upaketsoalktg as $key) {
        //     $jumlahbenar = UPaketSoalDtl::where('fk_u_paket_soal_ktg',$key->id)->where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->get();
        //     if(count($jumlahbenar)>0){
        //         $jumlahpoint = $jumlahbenar->sum("benar_salah");
        //         $maxhpoint = $jumlahbenar->sum("tingkat");
        //         if($maxhpoint==0){
        //             $nilaipoint = 0;
        //         }else{
        //             $nilaipoint = $jumlahpoint/$maxhpoint*100;
        //         }
        //         $nilaipoint = (int)$nilaipoint;
        //         if($nilaipoint<0){
        //             $nilaipoint = 0;
        //         }
        //         $datanilai['nilai'] = $nilaipoint;
        //         $datanilai['point'] = $jumlahbenar->sum('benar_salah');
        //         UPaketSoalKtg::find($key->id)->update($datanilai);
        //     }
        // }
        // $totalbenar = UPaketSoalDtl::where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->get();
        // $pointtotalbenar = $totalbenar->sum('benar_salah');
        // $pointmax = $totalbenar->sum('tingkat');
        // if($pointmax==0){
        //     $nilai_point = 0;
        // }else{
        //     $nilai_point = $pointtotalbenar/$pointmax*100;
        // }
        // $nilai_point = (int) $nilai_point;
        // if ($nilai_point<0) {
        //     $nilai_point = 0;
        // }
        // $datanilaiakhir['nilai'] = (int) $nilai_point;
        // $datanilaiakhir['set_nilai'] = $totalbenar->sum('benar_salah');
        // $datanilaiakhir['point'] = $totalbenar->sum('benar_salah');
        // UMapelMst::find($upaketsoaldtl->fk_u_paket_soal_mst)->update($datanilaiakhir);
        }
        if ($updateJawaban) {
            return response()->json([
                'status' => true,
                'message' => 'Berhasil simpan jawaban'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal simpan, harap coba lagi'
            ]);
        }
    }
    public function updatejawabankecermatan(Request $request)
    {
        $upaketsoaldtl = UPaketSoalKecermatanSoalDtl::select('id', 'fk_u_paket_soal_kecermatan_mst', 'jawaban')
            ->find($request->idpaketdl);
        if (!$upaketsoaldtl) {
            return response()->json(['status' => false, 'message' => 'Data soal tidak ditemukan'], 403);
        }

        $cekismengerjakan = UPaketSoalKecermatanMst::select('id', 'fk_user_id', 'is_mengerjakan')
            ->find($upaketsoaldtl->fk_u_paket_soal_kecermatan_mst);
        if (!$cekismengerjakan || (int) $cekismengerjakan->fk_user_id !== (int) Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Data sesi ujian tidak ditemukan'], 403);
        }

        if ($cekismengerjakan->is_mengerjakan != 1) {
            return response()->json([
                'status' => false,
                'message' => 'Tidak dapat menyimpan jawaban karena ujian telah selesai'
            ]);
        }

        $data['jawaban_user'] = $request->jawaban;
        $data['benar_salah'] = $upaketsoaldtl->jawaban == $request->jawaban ? 1 : 0;
        $updateJawaban = UPaketSoalKecermatanSoalDtl::where('id', $request->idpaketdl)->update($data);

        $jumlahsoal = UPaketSoalKecermatanSoalDtl::where('fk_u_paket_soal_kecermatan_mst', $upaketsoaldtl->fk_u_paket_soal_kecermatan_mst)->count();
        $jumlahbenar = UPaketSoalKecermatanSoalDtl::where('fk_u_paket_soal_kecermatan_mst', $upaketsoaldtl->fk_u_paket_soal_kecermatan_mst)
            ->where('benar_salah', 1)
            ->count();
        $nilai = $jumlahsoal > 0 ? ($jumlahbenar / $jumlahsoal * 100) : 0;

        UPaketSoalKecermatanMst::where('id', $upaketsoaldtl->fk_u_paket_soal_kecermatan_mst)->update([
            'nilai' => (int) $nilai,
        ]);
        // $upaketsoalktg = UPaketSoalKtg::where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->get();
        // foreach ($upaketsoalktg as $key) {
        //     $jumlahbenar = UPaketSoalDtl::where('fk_u_paket_soal_ktg',$key->id)->where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->where('benar_salah',1)->get();
        //     if($key->jumlah_soal==0){
        //         $nilai = 0;
        //     }else{
        //         $nilai = (count($jumlahbenar)/$key->jumlah_soal)*100;
        //     }
        //     $datanilai['nilai'] = (int)$nilai;
        //     if($datanilai['nilai']>100){
        //         $datanilai['nilai']=100;
        //     }
        //     UPaketSoalKtg::find($key->id)->update($datanilai);
        // }
        // $totalsoal = UPaketSoalDtl::where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->get();
        // $totalbenar = UPaketSoalDtl::where('fk_u_paket_soal_mst',$upaketsoaldtl->fk_u_paket_soal_mst)->where('benar_salah',1)->get();
        // $nilaiakhir = count($totalbenar) / count($totalsoal) * 100;
        // $datanilaiakhir['nilai'] = (int) $nilaiakhir;
        // UMapelMst::find($upaketsoaldtl->fk_u_paket_soal_mst)->update($datanilaiakhir);
        if ($updateJawaban) {
            return response()->json([
                'status' => true,
                'message' => 'Berhasil simpan jawaban'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal simpan, harap coba lagi'
            ]);
        }
    }
    public function hasilujian()
    {
        // return Redirect::to(url('jadwal'));
        $menu = "hasilujian";
        $submenu = "";
        $data = UMapelMst::where('fk_user_id', Auth::user()->id)->where('is_mengerjakan', 0)->orderBy('created_at', 'desc')->get();
        $datakecermatan = UPaketSoalKecermatanMst::where('fk_user_id', Auth::user()->id)->where('is_mengerjakan', 2)->orderBy('created_at', 'desc')->get();
        $data_param = [
            'submenu',
            'menu',
            'data',
            'datakecermatan'
        ];
        return view('user/hasilujian')->with(compact($data_param));
    }
    public function selesaiujian(Request $request)
    {
        $id = Crypt::decrypt($request->idpaketmst);
        $dataupaketsoalmst = UMapelMst::find($id);
        if (!$dataupaketsoalmst || (int) $dataupaketsoalmst->fk_user_id !== (int) Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Data sesi ujian tidak ditemukan'], 403);
        }
        if ($dataupaketsoalmst->tryout == 1) {
            $menu = "tryout";
        }
        else {
            $menu = url("detailhasil") . "/" . $request->idpaketmst;
        }
        if ($dataupaketsoalmst->jenis_penilaian == 1) {
            // Load semua dtl sekali, group by kategori - hindari N+1
            $allDtl = UPaketSoalDtl::select('fk_u_paket_soal_ktg', 'benar_salah', 'tingkat')
                ->where('fk_u_paket_soal_mst', $id)
                ->get()
                ->groupBy('fk_u_paket_soal_ktg');

            $upaketsoalktg = UPaketSoalKtg::select('id')
                ->where('fk_u_paket_soal_mst', $id)
                ->get();

            // Hitung nilai per kategori dan bulk update
            foreach ($upaketsoalktg as $key) {
                $dtlKtg = $allDtl->get($key->id);
                if ($dtlKtg && $dtlKtg->count() > 0) {
                    $jumlahpoint = $dtlKtg->sum('benar_salah');
                    $maxhpoint   = $dtlKtg->sum('tingkat');
                    $nilaipoint  = $maxhpoint > 0 ? (int)max(0, $jumlahpoint / $maxhpoint * 100) : 0;
                    UPaketSoalKtg::where('id', $key->id)->update([
                        'nilai' => $nilaipoint,
                        'point' => $jumlahpoint,
                    ]);
                }
            }

            // Hitung nilai akhir dari data yang sudah diload
            $allDtlFlat     = $allDtl->flatten();
            $pointtotalbenar = $allDtlFlat->sum('benar_salah');
            $pointmax        = $allDtlFlat->sum('tingkat');
            $nilai_point     = $pointmax > 0 ? (int)max(0, $pointtotalbenar / $pointmax * 100) : 0;

            UMapelMst::where('id', $id)->update([
                'nilai'    => $nilai_point,
                'set_nilai'=> $pointtotalbenar,
                'point'    => $pointtotalbenar,
            ]);
        // $upaketsoalktg = UPaketSoalKtg::where('fk_u_paket_soal_mst',$id)->get();
        // foreach ($upaketsoalktg as $key) {
        //     $jumlahbenar = UPaketSoalDtl::where('fk_u_paket_soal_ktg',$key->id)->where('fk_u_paket_soal_mst',$id)->where('benar_salah',1)->get();
        //     if($key->jumlah_soal==0){
        //         $nilai = 0;
        //     }else{
        //         $nilai = (count($jumlahbenar)/$key->jumlah_soal)*100;
        //     }
        //     $datanilai['nilai'] = (int)$nilai;
        //     if($datanilai['nilai']>100){
        //         $datanilai['nilai']=100;
        //     }
        //     UPaketSoalKtg::find($key->id)->update($datanilai);
        // }
        // $totalsoal = UPaketSoalDtl::where('fk_u_paket_soal_mst',$id)->get();
        // $totalbenar = UPaketSoalDtl::where('fk_u_paket_soal_mst',$id)->where('benar_salah',1)->get();
        // $nilaiakhir = count($totalbenar) / count($totalsoal) * 100;
        // $datanilaiakhir['nilai'] = (int) $nilaiakhir;
        // UMapelMst::find($id)->update($datanilaiakhir);
        }
        elseif ($dataupaketsoalmst->jenis_penilaian == 2) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal simpan, harap coba lagi'
            ]);
        }
        $data['is_mengerjakan'] = 0;
        $updateselesai = UMapelMst::find($id)->update($data);
        $paket = $dataupaketsoalmst->judul;
        $nilai = $dataupaketsoalmst->nilai;
        $total_soal = $dataupaketsoalmst->total_soal;
        $durasi = $dataupaketsoalmst->waktu;

        logActivity(
            'Selesai Ujian',
            'Menyelesaikan ujian "' . $paket
            . 'durasi ' . $durasi . ' menit, dan memperoleh nilai akhir ' . $nilai
        );

        if ($updateselesai) {
            $oldAttemptIds = UMapelMst::where('fk_user_id', $dataupaketsoalmst->fk_user_id)
                ->where('fk_mapel_mst', $dataupaketsoalmst->fk_mapel_mst)
                ->where('id', '!=', $id)
                ->pluck('id');

            if ($oldAttemptIds->isNotEmpty()) {
                UPaketSoalDtl::withTrashed()
                    ->whereIn('fk_u_paket_soal_mst', $oldAttemptIds)
                    ->forceDelete();
            }

            return response()->json([
                'menu' => url($menu),
                'status' => true,
                'message' => 'Jawaban telah tersimpan. Ujian selesai!'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal simpan, harap coba lagi'
            ]);
        }
    }
    public function lanjutsesi(Request $request)
    {
        $id = Crypt::decrypt($request->idpaketmst);
        $idktg = Crypt::decrypt($request->idupaketsoalktg);
        $dataupaketsoalmst = UMapelMst::find($id);
        if (!$dataupaketsoalmst || (int) $dataupaketsoalmst->fk_user_id !== (int) Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Data sesi ujian tidak ditemukan'], 403);
        }
        $upaketsoalktgAktif = UPaketSoalKtg::where('id', $idktg)->where('fk_u_paket_soal_mst', $id)->first();
        if (!$upaketsoalktgAktif) {
            return response()->json(['status' => false, 'message' => 'Data sesi soal tidak ditemukan'], 403);
        }
        $updateselesai['is_mengerjakan'] = 2;
        $upaketsoalktgAktif->update($updateselesai);
        $cekkategori = UPaketSoalKtg::where('fk_u_paket_soal_mst', $id)->where('is_mengerjakan', 0)->orderBy('id', 'asc')->first();
        $selesai = Carbon::now()->addMinutes($cekkategori->waktu);
        if ($selesai < $cekkategori->selesai) {
            $updatemulai['mulai'] = Carbon::now()->toDateTimeString();
            $updatemulai['selesai'] = Carbon::now()->addMinutes($cekkategori->waktu)->toDateTimeString();
        }
        $updatemulai['is_mengerjakan'] = 1;
        $update = UPaketSoalKtg::find($cekkategori->id)->update($updatemulai);
        if ($update) {
            return response()->json([
                'status' => true,
                'message' => 'Silahkan Mempersiapkan Diri Untuk Sesi Selanjutnya'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal, harap coba lagi'
            ]);
        }
    }
    public function selesaiujiankecermatan(Request $request)
    {
        $id = Crypt::decrypt($request->idsoalmst);
        $data['is_mengerjakan'] = 2;
        $updateselesai = UPaketSoalKecermatanSoalMst::find($id)->update($data);
        $cekdata = UPaketSoalKecermatanSoalMst::find($id);
        $idpaketmst = $cekdata->fk_u_paket_soal_kecermatan_mst;
        $cekdataterakhir = UPaketSoalKecermatanSoalMst::where('fk_u_paket_soal_kecermatan_mst', $idpaketmst)->where('is_mengerjakan', 0)->get();
        $jumlah = count($cekdataterakhir);
        if ($jumlah > 0) {
            $isterakhir = 'tidak';
        }
        else {
            $isterakhir = 'ya';
            $data['is_mengerjakan'] = 2;
            $data['selesai'] = Carbon::now()->toDateTimeString();
            $cekdataterakhir = UPaketSoalKecermatanMst::find($idpaketmst)->update($data);
        }
        if ($updateselesai) {
            return response()->json([
                'status' => true,
                'isterakhir' => $isterakhir,
                'message' => 'Jawaban telah tersimpan. Ujian selesai!'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal memuat soal, harap coba lagi!'
            ]);
        }
    }
    public function selesaiujiankecermatanfix(Request $request)
    {
        $id = Crypt::decrypt($request->idpaketmst);
        $paketKecermatan = UPaketSoalKecermatanMst::find($id);
        if (!$paketKecermatan || (int) $paketKecermatan->fk_user_id !== (int) Auth::id()) {
            return response()->json(['status' => false, 'message' => 'Data sesi ujian tidak ditemukan'], 403);
        }
        $datamst['is_mengerjakan'] = 2;
        $datamst['selesai'] = Carbon::now()->toDateTimeString();
        $datasoal['is_mengerjakan'] = 2;
        $upaketsoalmst = UPaketSoalKecermatanMst::find($id)->update($datamst);
        $upaketsoalmstsoal = UPaketSoalKecermatanSoalMst::where('fk_u_paket_soal_kecermatan_mst', $id)->update($datasoal);
        if ($upaketsoalmst) {
            return response()->json([
                'status' => true,
                'message' => 'Jawaban telah tersimpan. Ujian selesai!'
            ]);
        }
        else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal, harap coba lagi!'
            ]);
        }
    }
    public function detailhasil($id)
    {
        $id = Crypt::decrypt($id);
        $menu = "";
        $submenu = "";
        $upaketsoalmst = UMapelMst::select('id', 'fk_user_id', 'is_mengerjakan', 'jenis_waktu', 'jenis_pembahasan', 'pembahasan', 'judul', 'point', 'kkm', 'is_kkm', 'bagi_jawaban', 'jenis_penilaian')->find($id);
        if (!$upaketsoalmst || (Auth::user()->user_level != 1 && (int) $upaketsoalmst->fk_user_id !== (int) Auth::id())) {
            abort(403);
        }
        // $cekbenar = UPaketSoalDtl::where('fk_u_paket_soal_mst',$upaketsoalmst->id)->where('benar_salah',1)->get();
        // $ceksalah = UPaketSoalDtl::where('fk_u_paket_soal_mst',$upaketsoalmst->id)->where('benar_salah',0)->get();
        if (Auth::user()->user_level == 1) {
            $extend = "layouts.SkydashAdmin";
        }
        else {
            $extend = "layouts.Skydash";
        }
        if ($upaketsoalmst->is_mengerjakan == 1) {
            return Redirect::to(url('hasilujian'));
        }
        else {
            $data_param = [
                'submenu',
                'menu',
                'upaketsoalmst',
                'extend'
            ];
            if ($upaketsoalmst->jenis_waktu == 1) {
                return view('user/detailhasil')->with(compact($data_param));
            }
            elseif ($upaketsoalmst->jenis_waktu == 2) {
                return view('user/detailhasilpersesi')->with(compact($data_param));
            }
        }
    }
    public function detailhasilkecermatan($id)
    {
        $id = Crypt::decrypt($id);
        $menu = "hasilujian";
        $submenu = "";
        $upaketsoalmst = UPaketSoalKecermatanMst::find($id);
        if (!$upaketsoalmst || (Auth::user()->user_level != 1 && (int) $upaketsoalmst->fk_user_id !== (int) Auth::id())) {
            abort(403);
        }
        $soalmst = UPaketSoalKecermatanSoalMst::where('fk_u_paket_soal_kecermatan_mst', $id)->get();
        if (Auth::user()->user_level == 1) {
            $extend = "layouts.SkydashAdmin";
        }
        else {
            $extend = "layouts.Skydash";
        }
        $cekbenar = UPaketSoalKecermatanSoalDtl::where('fk_u_paket_soal_kecermatan_mst', $upaketsoalmst->id)->where('benar_salah', 1)->get();
        $ceksalah = UPaketSoalKecermatanSoalDtl::where('fk_u_paket_soal_kecermatan_mst', $upaketsoalmst->id)->where('benar_salah', 0)->get();
        $hitungsoaldtl = UPaketSoalKecermatanSoalDtl::where('fk_u_paket_soal_kecermatan_mst', $upaketsoalmst->id)->get();
        if ($upaketsoalmst->is_mengerjakan == 1) {
            return Redirect::to(url('hasilujian'));
        }
        else {
            $data_param = [
                'submenu',
                'menu',
                'upaketsoalmst',
                'soalmst',
                'cekbenar',
                'ceksalah',
                'hitungsoaldtl',
                'extend'
            ];
            return view('user/detailhasilkecermatan')->with(compact($data_param));
        }
    }
    public function tryout()
    {
        $menu = "tryout";
        $submenu = "";
        $now = Carbon::now()->toDateTimeString();
        $paket = PaketSoalMst::where('tryout', 1)->get();
        $data_param = [
            'submenu',
            'menu',
            'paket',
            'now'
        ];
        return view('user/tryout')->with(compact($data_param));
    }
    public function informasidtl($id)
    {
        $id = Crypt::decrypt($id);
        $menu = "home";
        $submenu = "";
        $data = Informasi::find($id);
        $data_param = [
            'submenu',
            'menu',
            'data'
        ];
        return view('user/informasidtl')->with(compact($data_param));
    }
    public function voucherdtl($id)
    {
        $id = Crypt::decrypt($id);
        $menu = "home";
        $submenu = "";
        $data = KodePotongan::find($id);
        $data_param = [
            'submenu',
            'menu',
            'data'
        ];
        return view('user/voucherdtl')->with(compact($data_param));
    }
}