@extends('layouts.Adminlte3')

@section('header')
<link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/fontawesome-free/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
<link rel="stylesheet" href="{{ asset('layout/adminlte3/dist/css/adminlte.min.css') }}">
<style>
.stat-card {
    border-radius: 12px;
    border: none;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    transition: transform 0.2s, box-shadow 0.2s;
    overflow: hidden;
}
.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}
.stat-card .card-body {
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
}
.stat-icon {
    width: 56px; height: 56px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; flex-shrink: 0;
}
.stat-label { font-size: 12px; color: #6b7280; font-weight: 500; margin-bottom: 3px; }
.stat-value { font-size: 24px; font-weight: 700; color: #111827; line-height: 1; }
.stat-footer { font-size: 11px; color: #9ca3af; margin-top: 2px; }

.section-title {
    font-size: 15px; font-weight: 600; color: #1f2937;
    padding: 0 0 12px 0; border-bottom: 1.5px solid #f3f4f6;
    margin-bottom: 16px; display: flex; align-items: center; gap: 8px;
}
.section-title i { color: #3b82f6; font-size: 16px; }

.online-badge {
    display: inline-flex; align-items: center; gap: 5px;
    background: #f0fdf4; color: #15803d;
    font-size: 12px; font-weight: 600; padding: 3px 10px;
    border-radius: 20px;
}
.online-badge::before {
    content: ''; display: block; width: 7px; height: 7px;
    background: #22c55e; border-radius: 50%;
    animation: pulse 1.5s infinite;
}
@keyframes pulse {
    0%,100%{opacity:1} 50%{opacity:0.4}
}

.table-clean { font-size: 13px; }
.table-clean th {
    font-size: 11px; font-weight: 600; text-transform: uppercase;
    letter-spacing: 0.5px; color: #9ca3af; background: #f9fafb;
    border-bottom: 1px solid #e5e7eb; padding: 10px 14px;
}
.table-clean td { padding: 11px 14px; vertical-align: middle; border-bottom: 1px solid #f3f4f6; color: #374151; }
.table-clean tbody tr:hover { background: #f9fafb; }
.table-clean tbody tr:last-child td { border-bottom: none; }

.user-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 600; flex-shrink: 0;
    background: #eff6ff; color: #2563eb;
}

.badge-status {
    font-size: 11px; font-weight: 600; padding: 3px 10px;
    border-radius: 20px; display: inline-block;
}
.badge-success { background: #f0fdf4; color: #15803d; }
.badge-warning { background: #fffbeb; color: #b45309; }
.badge-danger  { background: #fef2f2; color: #b91c1c; }

.chart-wrap { position: relative; height: 200px; }

.page-card {
    background: #fff; border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    border: none; margin-bottom: 20px;
}
.page-card .card-body { padding: 20px; }

.pagination .page-item.active .page-link { background: #2563eb; border-color: #2563eb; }
.pagination .page-link { color: #374151; font-size: 13px; }

.url-cell { max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
</style>
@endsection

@section('contentheader')
<h1 class="m-0" style="font-size:20px;font-weight:600">Dashboard Admin</h1>
@endsection

@section('contentheadermenu')
<ol class="breadcrumb float-sm-right" style="font-size:13px">
    <li class="breadcrumb-item active">
        {{ Auth::user()->user_level == 1 ? "Super Admin" : "Admin Affiliate" }}
    </li>
</ol>
@endsection

@section('content')
<section class="content">
<div class="container-fluid">

    {{-- ==================== STAT CARDS ==================== --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="stat-icon" style="background:#eff6ff;color:#2563eb">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <div class="stat-label">Total User</div>
                        <div class="stat-value">{{ number_format($totalUser) }}</div>
                        <div class="stat-footer">User terdaftar</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="stat-icon" style="background:#f0fdf4;color:#16a34a">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div>
                        <div class="stat-label">Total Paket</div>
                        <div class="stat-value">{{ $totalPaket }}</div>
                        <div class="stat-footer">Paket aktif</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="stat-icon" style="background:#fff7ed;color:#ea580c">
                        <i class="fas fa-book"></i>
                    </div>
                    <div>
                        <div class="stat-label">Bank Soal</div>
                        <div class="stat-value">{{ $totalSoal >= 1000 ? number_format(floor($totalSoal/1000),0).'K+' : $totalSoal }}</div>
                        <div class="stat-footer">Total soal tersedia</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="stat-icon" style="background:#faf5ff;color:#7c3aed">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div>
                        <div class="stat-label">Pendapatan</div>
                        <div class="stat-value" style="font-size:18px">{{ 'Rp '.number_format($pendapatanTotal,0,',','.') }}</div>
                        <div class="stat-footer">{{ $totalTransaksi }} transaksi sukses</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== GRAFIK + USER ONLINE ==================== --}}
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card page-card mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0 border-0 pb-0">
                            <i class="fas fa-chart-line"></i> Pendapatan 7 Hari Terakhir
                        </div>
                    </div>
                    <div class="chart-wrap">
                        <canvas id="chartPendapatan"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 mb-4">
            <div class="card page-card mb-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="section-title mb-0 border-0 pb-0">
                            <i class="fas fa-circle" style="color:#22c55e;font-size:10px"></i> User Online
                        </div>
                        <span class="online-badge" id="onlineBadge">0 online</span>
                    </div>
                    <div style="max-height:220px;overflow-y:auto">
                        <table class="table table-clean w-100 mb-0">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Halaman</th>
                                    <th>Aktif</th>
                                </tr>
                            </thead>
                            <tbody id="onlineTbody">
                                <tr><td colspan="3" class="text-center text-muted py-3" style="font-size:13px">Memuat...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== TRANSAKSI TERBARU ==================== --}}
    <div class="card page-card">
        <div class="card-body">
            <div class="section-title">
                <i class="fas fa-credit-card"></i> Transaksi Terbaru
            </div>
            <div class="table-responsive">
                <table class="table table-clean w-100">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Paket</th>
                            <th>Nominal</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $t)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar">{{ strtoupper(substr(optional($t->user_r)->name ?? 'U', 0, 1)) }}</div>
                                    <div>
                                        <div style="font-weight:600;font-size:13px">{{ optional($t->user_r)->name ?? '-' }}</div>
                                        <div style="font-size:11px;color:#9ca3af">{{ optional($t->user_r)->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-size:13px">{{ optional($t->paket_mst_r)->judul ?? '-' }}</td>
                            <td style="font-weight:600;color:#2563eb;font-size:13px">{{ formatRupiah($t->harga) }}</td>
                            <td style="font-size:12px;color:#6b7280">{{ \Carbon\Carbon::parse($t->created_at)->format('d M Y') }}</td>
                            <td>
                                @if($t->status == 1)
                                    <span class="badge-status badge-success">Sukses</span>
                                @elseif($t->status == 0)
                                    <span class="badge-status badge-warning">Pending</span>
                                @else
                                    <span class="badge-status badge-danger">Gagal</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ==================== USER TERBARU ==================== --}}
    <div class="card page-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-0">
                <div class="section-title mb-0 border-0 pb-0">
                    <i class="fas fa-user-plus"></i> User Terbaru
                </div>
                <a href="{{ url('user') }}" class="btn btn-sm btn-outline-primary" style="font-size:12px;border-radius:8px">
                    Lihat Semua
                </a>
            </div>
            <hr style="margin:12px 0 16px">
            <div class="row g-3">
                @forelse($userTerbaru as $u)
                <div class="col-12 col-md-6 col-lg-4">
                    <div style="display:flex;align-items:center;gap:12px;padding:12px;background:#f9fafb;border-radius:10px">
                        <div class="user-avatar" style="width:40px;height:40px;font-size:14px">
                            {{ strtoupper(substr($u->name, 0, 1)) }}
                        </div>
                        <div style="min-width:0">
                            <div style="font-weight:600;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $u->name }}</div>
                            <div style="font-size:11px;color:#9ca3af;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $u->email }}</div>
                            <div style="font-size:11px;color:#9ca3af">{{ \Carbon\Carbon::parse($u->created_at)->diffForHumans() }}</div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center text-muted py-3" style="font-size:13px">Belum ada user</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- ==================== USER ONLINE TABLE (full) ==================== --}}
    <div class="card page-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-0">
                <div class="section-title mb-0 border-0 pb-0">
                    <i class="fas fa-eye"></i> Detail Aktivitas User Online
                </div>
                <span class="online-badge" id="onlineBadge2">0 online</span>
            </div>
            <hr style="margin:12px 0 16px">
            <div class="table-responsive">
                <table class="table table-clean w-100" id="onlineTable">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Halaman</th>
                            <th>IP</th>
                            <th>Terakhir Aktif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5" class="text-center text-muted py-4" style="font-size:13px">Memuat data...</td></tr>
                    </tbody>
                </table>
            </div>
            <ul class="pagination pagination-sm mt-3 mb-0 justify-content-end" id="pagination"></ul>
        </div>
    </div>

</div>
</section>
@endsection

@section('footer')
<script src="{{ asset('layout/adminlte3/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/dist/js/adminlte.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// ======== GRAFIK PENDAPATAN ========
const grafikData = @json($grafikTransaksi);
const ctx = document.getElementById('chartPendapatan').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: grafikData.map(d => d.label),
        datasets: [{
            label: 'Pendapatan',
            data: grafikData.map(d => d.total),
            backgroundColor: 'rgba(37,99,235,0.15)',
            borderColor: '#2563eb',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: c => 'Rp ' + c.parsed.y.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: v => v >= 1000000 ? 'Rp '+(v/1000000).toFixed(1)+'jt' : 'Rp '+v.toLocaleString('id-ID')
                },
                grid: { color: 'rgba(0,0,0,0.04)' }
            },
            x: { grid: { display: false } }
        }
    }
});

// ======== USER ONLINE (mini & full table) ========
let currentPage = 1;

function timeAgo(dateStr) {
    if (!dateStr) return '-';
    const date = new Date(dateStr);
    const diff = Math.floor((new Date() - date) / 1000);
    if (diff < 60) return diff + 'd lalu';
    if (diff < 3600) return Math.floor(diff/60) + 'm lalu';
    return Math.floor(diff/3600) + 'j lalu';
}

function truncate(str, n) {
    if (!str) return '-';
    return str.length > n ? str.substring(0, n) + '...' : str;
}

function loadStats() {
    $.get('/api/user-activity/stats', function(res) {
        const txt = res.total_online + ' online';
        $('#onlineBadge, #onlineBadge2').text(txt);
    });
}

function loadOnlineMini() {
    $.get('/api/user-activity/online?page=1&per_page=5', function(res) {
        let html = '';
        if (!res.data || res.data.length === 0) {
            html = '<tr><td colspan="3" class="text-center text-muted py-2" style="font-size:12px">Tidak ada user online</td></tr>';
        } else {
            res.data.forEach(u => {
                html += `<tr>
                    <td style="font-size:12px;font-weight:600">${u.name || 'Guest'}</td>
                    <td style="font-size:11px;color:#6b7280;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${truncate(u.url,25)}</td>
                    <td style="font-size:11px;color:#9ca3af">${timeAgo(u.last_activity)}</td>
                </tr>`;
            });
        }
        $('#onlineTbody').html(html);
    });
}

function loadOnlineFull(page = 1) {
    $.get('/api/user-activity/online?page=' + page, function(res) {
        currentPage = res.current_page;
        let html = '';
        if (!res.data || res.data.length === 0) {
            html = '<tr><td colspan="5" class="text-center text-muted py-4" style="font-size:13px">Tidak ada user online saat ini</td></tr>';
        } else {
            res.data.forEach(u => {
                const lastActivity = u.last_activity
                    ? new Date(u.last_activity).toLocaleString('id-ID', { timeZone:'Asia/Jakarta', year:'numeric', month:'2-digit', day:'2-digit', hour:'2-digit', minute:'2-digit', second:'2-digit' })
                    : '-';
                html += `<tr>
                    <td style="font-weight:600;font-size:13px">${u.name || 'Guest'}</td>
                    <td style="font-size:12px;color:#6b7280">${u.email || '-'}</td>
                    <td class="url-cell" style="font-size:12px;color:#6b7280">${u.url || '-'}</td>
                    <td style="font-size:12px;color:#6b7280">${u.ip_address || '-'}</td>
                    <td style="font-size:12px;color:#6b7280">${lastActivity}</td>
                </tr>`;
            });
        }
        $('#onlineTable tbody').html(html);

        let pag = '';
        for (let i = 1; i <= res.last_page; i++) {
            pag += `<li class="page-item ${i == res.current_page ? 'active' : ''}">
                <a class="page-link" href="#" onclick="loadOnlineFull(${i});return false;">${i}</a>
            </li>`;
        }
        $('#pagination').html(pag);
    });
}

// Auto refresh tiap 30 detik
setInterval(() => {
    loadStats();
    loadOnlineMini();
    loadOnlineFull(currentPage);
}, 30000);

loadStats();
loadOnlineMini();
loadOnlineFull(1);
</script>
@endsection