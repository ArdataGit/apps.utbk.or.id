@extends('layouts.Skydash')
@section('content')
<style>
/* GLOBAL MOBILE FIX */
@media(max-width:576px){
    .content-wrapper{padding-left:12px !important;padding-right:12px !important}
    .row{margin-left:0 !important;margin-right:0 !important}
    .row>*{padding-left:6px !important;padding-right:6px !important}
}
/* SLICK ESSENTIAL */
.slick-slider{position:relative;display:block;box-sizing:border-box;-webkit-user-select:none;user-select:none;touch-action:pan-y}
.slick-list{position:relative;display:block;overflow:hidden;margin:0;padding:0}
.slick-track{position:relative;top:0;left:0;display:flex}
.slick-slide{display:none;float:left;height:auto;min-height:1px}
.slick-slide img{display:block}
.slick-initialized .slick-slide{display:block}
.slick-dots{position:absolute;bottom:-25px;display:block;width:100%;padding:0;margin:0;list-style:none;text-align:center}
.slick-dots li{position:relative;display:inline-block;width:20px;height:20px;margin:0 5px;padding:0;cursor:pointer}
.slick-dots li button{font-size:0;line-height:0;display:block;width:20px;height:20px;padding:5px;cursor:pointer;color:transparent;border:0;outline:none;background:transparent}
.slick-dots li button:before{font-size:6px;line-height:20px;position:absolute;top:0;left:0;width:20px;height:20px;content:'•';text-align:center;opacity:.25;color:#000}
.slick-prev,.slick-next{font-size:0;line-height:0;position:absolute;top:50%;display:block;width:20px;height:20px;padding:0;transform:translate(0,-50%);cursor:pointer;color:transparent;border:none;outline:none;background:transparent}
.slick-prev:before,.slick-next:before{font-family:'slick';font-size:20px;line-height:1;opacity:.75;color:#fff;-webkit-font-smoothing:antialiased}
.slick-prev{left:-25px}.slick-next{right:-25px}
.slick-prev:before{content:'←'}.slick-next:before{content:'→'}
a{text-decoration:none;color:inherit}
a:hover{text-decoration:none;color:inherit}

/* PAGE */
.home-page{padding:16px;background:#f5f7ff;min-height:100vh}
@media(min-width:992px){.home-page{padding:20px 28px;max-width:1200px;margin:0 auto}}

/* SLIDER */
.slider-wrap{border-radius:18px;overflow:hidden;box-shadow:0 4px 24px rgba(37,99,235,0.15)}
.slider-wrap img{width:100%;height:33.33vw;max-height:400px;object-fit:cover;object-position:center;display:block}
@media(max-width:768px){
    .slider-wrap{border-radius:0;margin:0 -16px}
    .slider-wrap img{height:33.33vw}
}
.slider-wrap .slick-dots{bottom:12px}
.slider-wrap .slick-dots li button:before{color:#fff;font-size:8px;opacity:0.5}
.slider-wrap .slick-dots li.slick-active button:before{opacity:1;color:#fff}
.slider-wrap .slick-prev,.slider-wrap .slick-next{z-index:10}
.slider-wrap .slick-prev{left:14px}
.slider-wrap .slick-next{right:14px}
.slider-wrap .slick-prev:before,.slider-wrap .slick-next:before{font-size:28px}
.slider-placeholder{height:33.33vw;max-height:400px;background:linear-gradient(135deg,#2563eb,#7c3aed);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);font-size:14px}
@media(max-width:768px){.slider-placeholder{border-radius:0;margin:0 -16px}}

/* SEARCH */
.search-wrap{background:#fff;border-radius:16px;padding:16px;margin-top:14px;box-shadow:0 2px 12px rgba(0,0,0,0.06)}
.search-wrap .form-control{border-radius:12px;border:2px solid #e8ecff;padding:11px 16px;font-size:15px;background:#f8f9ff;color:#111}
.search-wrap .form-control:focus{border-color:#2563eb;background:#fff;box-shadow:none;outline:none}
#searchSuggestion{border-radius:12px;border:1.5px solid #e8ecff;box-shadow:0 8px 24px rgba(0,0,0,0.10);overflow:hidden;top:calc(100% + 6px);background:#fff}
#searchSuggestion .list-group-item{font-size:14px;padding:11px 16px;border:none;border-bottom:1px solid #f3f4f6;cursor:pointer}
#searchSuggestion .list-group-item:hover{background:#f0f4ff;color:#2563eb}

/* STAT CARDS */
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-top:14px}
@media(max-width:600px){.stats-row{grid-template-columns:repeat(2,1fr)}}
.stat-card{border-radius:16px;padding:14px 12px;display:flex;align-items:center;gap:12px;text-decoration:none;transition:transform 0.2s,box-shadow 0.2s}
.stat-card:hover{transform:translateY(-3px);box-shadow:0 10px 28px rgba(0,0,0,0.12)}
.stat-card.c1{background:linear-gradient(135deg,#2563eb,#1d4ed8);box-shadow:0 4px 16px rgba(37,99,235,0.30)}
.stat-card.c2{background:linear-gradient(135deg,#059669,#047857);box-shadow:0 4px 16px rgba(5,150,105,0.30)}
.stat-card.c3{background:linear-gradient(135deg,#d97706,#b45309);box-shadow:0 4px 16px rgba(217,119,6,0.30)}
.stat-card.c4{background:linear-gradient(135deg,#7c3aed,#6d28d9);box-shadow:0 4px 16px rgba(124,58,237,0.30)}
.stat-ico{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,0.20);display:flex;align-items:center;justify-content:center;font-size:20px;color:#fff;flex-shrink:0}
.stat-lbl{font-size:11px;color:rgba(255,255,255,0.80);font-weight:500;margin-bottom:2px;line-height:1.2}
.stat-val{font-size:22px;font-weight:800;color:#fff;line-height:1}
@media(max-width:480px){
    .stat-ico{width:36px;height:36px;font-size:17px;border-radius:10px}
    .stat-val{font-size:18px}
    .stat-lbl{font-size:10px}
    .stat-card{padding:12px 10px;gap:9px;border-radius:14px}
}

/* BANNER PAIR */
/* BANNER PAIR */
.banner-pair{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:14px}
@media(max-width:500px){.banner-pair{grid-template-columns:1fr}}
.banner-item{border-radius:14px;display:block;overflow:hidden;background-color:#c7d2fe;transition:transform 0.2s,box-shadow 0.2s}
.banner-item img{width:100%;height:auto;aspect-ratio:3/1;object-fit:cover;object-position:center;display:block}
.banner-item:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(0,0,0,0.15)}

/* SECTION HEADER */
.sec-hd{display:flex;align-items:center;justify-content:space-between;margin:22px 0 14px}
.sec-title{font-size:17px;font-weight:700;color:#111827}
.sec-title span{color:#2563eb}
.btn-all{font-size:13px;font-weight:600;color:#2563eb;background:#eef2ff;border:none;border-radius:10px;padding:7px 14px;white-space:nowrap;transition:background 0.15s}
.btn-all:hover{background:#e0e7ff;color:#1d4ed8}

/* PAKET SCROLL ROW */
.paket-scroll-outer{position:relative;margin:0 -16px}
.paket-scroll{display:flex;gap:12px;overflow-x:auto;padding:4px 16px 16px;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch}
.paket-scroll::-webkit-scrollbar{height:4px}
.paket-scroll::-webkit-scrollbar-track{background:#f0f0f8;border-radius:4px}
.paket-scroll::-webkit-scrollbar-thumb{background:#c7d2fe;border-radius:4px}
.paket-scroll::-webkit-scrollbar-thumb:hover{background:#818cf8}

/* card lebar tetap, tidak mleyot */
.pk-card{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;border:none;box-shadow:0 2px 12px rgba(0,0,0,0.08);transition:transform 0.2s,box-shadow 0.2s;text-decoration:none;color:inherit;flex:0 0 185px;scroll-snap-align:start}
@media(min-width:768px){.pk-card{flex:0 0 200px}}
@media(min-width:1200px){.pk-card{flex:0 0 210px}}
.pk-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(37,99,235,0.15);color:inherit;text-decoration:none}

/* accent bar warna atas, gantikan thumbnail */
.pk-accent{height:6px;flex-shrink:0}
.pk-accent.t0{background:linear-gradient(90deg,#3b82f6,#6366f1)}
.pk-accent.t1{background:linear-gradient(90deg,#8b5cf6,#ec4899)}
.pk-accent.t2{background:linear-gradient(90deg,#f59e0b,#f97316)}
.pk-accent.t3{background:linear-gradient(90deg,#10b981,#06b6d4)}
.pk-accent.t4{background:linear-gradient(90deg,#ef4444,#f97316)}
.pk-accent.t5{background:linear-gradient(90deg,#06b6d4,#3b82f6)}

.pk-body{padding:14px;flex:1;display:flex;flex-direction:column;gap:6px}
.pk-badge{font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;background:#eef2ff;color:#4338ca;display:inline-block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
.pk-title{font-size:13px;font-weight:700;color:#111827;line-height:1.4;flex:1;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.pk-meta{font-size:11px;color:#9ca3af}
.pk-price-row{display:flex;align-items:baseline;gap:6px;margin-top:2px}
.pk-price{font-size:15px;font-weight:800;color:#2563eb}
.pk-coret{font-size:11px;color:#9ca3af;text-decoration:line-through}
.pk-btn{display:block;margin:0 14px 14px;background:linear-gradient(135deg,#2563eb,#4f46e5);color:#fff;border:none;border-radius:10px;padding:9px;font-size:12px;font-weight:700;text-align:center;cursor:pointer;transition:opacity 0.15s}
.pk-btn:hover{opacity:0.88;color:#fff}

.no-paket{background:#fff;border-radius:16px;padding:40px 20px;text-align:center}
.no-paket p{color:#9ca3af;font-size:14px;margin-top:10px}

/* AKTIVITAS */
.activity-card{background:#fff;border-radius:16px;padding:18px;box-shadow:0 2px 12px rgba(0,0,0,0.06);margin-top:0}
.activity-head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px}
.activity-title{font-size:15px;font-weight:700;color:#111827}
.activity-sub{font-size:12px;color:#9ca3af;margin-top:2px}
.activity-nums{text-align:right}
.activity-nums .num{font-size:18px;font-weight:800;line-height:1}
.activity-nums .lbl{font-size:10px;color:#9ca3af}
.chart-wrap{height:120px;position:relative}
@media(max-width:480px){.activity-card{padding:14px}.chart-wrap{height:100px}}

/* TESTIMONI */
/* DESKTOP: aktivitas kiri, testimoni kanan */
.bottom-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;align-items:start}
@media(max-width:768px){.bottom-row{grid-template-columns:1fr}}
.testi-grid{display:grid;grid-template-columns:1fr;gap:10px}
@media(min-width:992px){.testi-grid{grid-template-columns:1fr}}
@media(max-width:560px){.testi-grid{grid-template-columns:1fr;gap:10px}}

.testi-card{background:#fff;border-radius:16px;padding:18px;box-shadow:0 2px 12px rgba(0,0,0,0.06);display:flex;flex-direction:column;gap:12px}
.testi-quote{font-size:13px;color:#374151;line-height:1.65;position:relative;padding-left:16px}
.testi-quote::before{content:'"';position:absolute;left:-2px;top:-6px;font-size:40px;color:#c7d2fe;font-family:Georgia,serif;line-height:1}
.testi-foot{display:flex;align-items:center;justify-content:space-between}
.testi-ava{width:38px;height:38px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid #e0e7ff}
.testi-ava-fallback{width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex-shrink:0;border:2px solid #e0e7ff}
.testi-name{font-size:13px;font-weight:700;color:#111827}
.testi-role{font-size:11px;color:#9ca3af}
.stars{color:#f59e0b;font-size:12px;letter-spacing:1px}
@media(max-width:480px){
    .testi-card{padding:14px}
    .testi-quote{font-size:12px}
}

/* SPACING */
.mt14{margin-top:14px}
.mb20{margin-bottom:20px}
</style>

<div class="home-page">

    {{-- MARQUEE RUNNING TEXT --}}
    @php
        $marquees = App\Models\Marquee::where('status', 1)->get();
    @endphp
    @if($marquees->count() > 0)
    <div class="marquee-wrap mb-4" style="background: linear-gradient(90deg, #4f46e5, #7c3aed); color: #fff; display: flex; align-items: center; position: relative; overflow: hidden; box-shadow: 0 4px 20px rgba(99, 102, 241, 0.25); border-bottom: 2px solid #818cf8; margin-left: -16px; margin-right: -16px; margin-top: -16px; height: 42px; border-radius: 0;">
        <!-- Fixed Info Badge -->
        <div style="background: #ef4444; color: #fff; padding: 0 24px 0 16px; height: 100%; display: flex; align-items: center; font-weight: 800; font-size: 12px; letter-spacing: 1px; text-transform: uppercase; z-index: 2; position: relative; clip-path: polygon(0 0, 85% 0, 100% 100%, 0 100%); box-shadow: 4px 0 15px rgba(0,0,0,0.15); text-shadow: 0 1px 2px rgba(0,0,0,0.2);">
            INFO 📢
        </div>
        <!-- Scrolling announcements -->
        <div style="flex: 1; overflow: hidden; display: flex; align-items: center; z-index: 1;">
            <marquee behavior="scroll" direction="left" scrollamount="6" onmouseover="this.stop();" onmouseout="this.start();" style="font-weight: 600; font-size: 13.5px; line-height: 42px; white-space: nowrap; margin: 0; padding: 0;">
                @foreach($marquees as $mq)
                    @if($mq->url)
                        <a href="{{ $mq->url }}" target="_blank" style="margin-right: 80px; display: inline-flex; align-items: center; letter-spacing: 0.3px; color: #fff; text-decoration: none;">
                            <span style="background: rgba(255, 255, 255, 0.20); border-radius: 4px; padding: 1px 6px; font-size: 10.5px; margin-right: 8px; font-weight: 800; cursor: pointer;">BARU</span>
                            {!! $mq->text !!}
                        </a>
                    @else
                        <span style="margin-right: 80px; display: inline-flex; align-items: center; letter-spacing: 0.3px;">
                            <span style="background: rgba(255, 255, 255, 0.20); border-radius: 4px; padding: 1px 6px; font-size: 10.5px; margin-right: 8px; font-weight: 800;">BARU</span>
                            {!! $mq->text !!}
                        </span>
                    @endif
                @endforeach
            </marquee>
        </div>
    </div>
    <style>
    @media(min-width:992px){
        .home-page > .marquee-wrap {
            margin-left: -28px;
            margin-right: -28px;
            margin-top: -20px;
        }
    }
    </style>
    @endif

    {{-- BANNER SLIDER --}}
    @php
        $slider = \App\Models\HomeSection::where('type','slider')
                    ->where('is_active',1)
                    ->orderBy('sort_order')->get();
    @endphp
    @if($slider->count())
    <div class="slider-wrap">
        @foreach($slider as $item)
            <div><img src="{{ asset($item->image) }}" alt="{{ $item->title }}"></div>
        @endforeach
    </div>
    @else
    <div class="slider-placeholder">Belum ada banner — tambahkan di Master Home Section</div>
    @endif

    {{-- SEARCH --}}
    <div class="search-wrap">
        <div class="position-relative">
            <input type="text" id="searchPaketDashboard" class="form-control"
                   placeholder="🔍  Cari paket soal, instansi...">
            <div id="searchLoading" class="position-absolute"
                 style="right:14px;top:50%;transform:translateY(-50%);display:none">
                <div class="spinner-border spinner-border-sm text-primary"></div>
            </div>
            <div id="searchSuggestion" class="list-group position-absolute w-100"
                 style="z-index:1000;display:none"></div>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="stats-row">
        <a href="{{ url('allpaket') }}" class="stat-card c1">
            <div class="stat-ico"><i class="fas fa-box-open"></i></div>
            <div>
                <div class="stat-lbl">Semua Paket</div>
                <div class="stat-val">{{ $paketall }}</div>
            </div>
        </a>
        <a href="{{ url('paketsayaktg') }}" class="stat-card c2">
            <div class="stat-ico"><i class="fas fa-folder-open"></i></div>
            <div>
                <div class="stat-lbl">Paket Saya</div>
                <div class="stat-val">{{ $pdn }}</div>
            </div>
        </a>
        <div class="stat-card c3">
            <div class="stat-ico"><i class="fas fa-book"></i></div>
            <div>
                <div class="stat-lbl">Bank Soal</div>
                <div class="stat-val">{{ $pln >= 1000 ? number_format(floor($pln/1000),0).'K+' : $pln }}</div>
            </div>
        </div>
        <div class="stat-card c4">
            <div class="stat-ico"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-lbl">Total Siswa</div>
                <div class="stat-val">{{ $users >= 1000 ? number_format(floor($users/1000),0).'K+' : $users }}</div>
            </div>
        </div>
    </div>

    {{-- BANNER PAIR --}}
    @php
        $banner1 = \App\Models\HomeSection::where('type','banner1')->where('is_active',1)->first();
        $banner2 = \App\Models\HomeSection::where('type','banner2')->where('is_active',1)->first();
    @endphp
    @if($banner1 || $banner2)
    <div class="banner-pair">
        @if($banner1)
        <a href="{{ $banner1->button_link }}" target="_blank" class="banner-item">
            <img src="{{ asset($banner1->image) }}" alt="{{ $banner1->title }}" loading="lazy">
        </a>
        @endif
        @if($banner2)
        <a href="{{ $banner2->button_link }}" target="_blank" class="banner-item">
            <img src="{{ asset($banner2->image) }}" alt="{{ $banner2->title }}" loading="lazy">
        </a>
        @endif
    </div>
    @endif

    {{-- PAKET TERBARU --}}
    <div class="sec-hd">
        <div class="sec-title">Paket <span>Terbaru</span></div>
        <a href="{{ url('allpaket') }}" class="btn-all">Lihat Semua →</a>
    </div>

    @php $colors = ['t0','t1','t2','t3','t4','t5']; @endphp
    @if($paketTerbaru->count() > 0)
    <div class="paket-scroll-outer">
        <div class="paket-scroll">
        @foreach($paketTerbaru as $i => $paket)
        <a href="{{ url('paketdetail') }}/{{ Crypt::encrypt($paket->id) }}" class="pk-card">
            <div class="pk-accent {{ $colors[$i % 6] }}"></div>
            <div class="pk-body">
                <span class="pk-badge">{{ optional($paket->kategori_r)->judul ?? 'Paket' }}</span>
                <div class="pk-title">{{ $paket->judul }}</div>
                <div class="pk-meta"><i class="fas fa-layer-group" style="font-size:10px"></i> {{ count($paket->paket_dtl_r) }} Paket Soal</div>
                <div class="pk-price-row">
                    <span class="pk-price">{{ formatRupiah($paket->harga) }}</span>
                    @if(formatCoret($paket->harga))
                    <span class="pk-coret">{{ formatCoret($paket->harga) }}</span>
                    @endif
                </div>
            </div>
            <div class="pk-btn">Lihat Paket</div>
        </a>
        @endforeach
        </div>
    </div>
    @else
    <div class="no-paket">
        <i class="fas fa-box-open" style="font-size:40px;color:#c7d2fe"></i>
        <p>Belum ada paket tersedia saat ini</p>
    </div>
    @endif

    {{-- AKTIVITAS + TESTIMONI (desktop: 2 kolom) --}}
    @if(auth()->check() || $testimoni->count() > 0)
    <div class="bottom-row">
    @if(auth()->check())
    <div>
    <div class="sec-hd">
        <div class="sec-title">Aktivitas <span>Belajar</span></div>
        <div style="font-size:12px;color:#9ca3af">7 hari terakhir</div>
    </div>
    <div class="activity-card">
        <div class="activity-head">
            <div>
                <div class="activity-title">Minggu Ini</div>
                <div class="activity-sub">Monitoring waktu belajar harian</div>
            </div>
            <div class="activity-nums">
                <div class="num" style="color:#2563eb">{{ $totalAktivitasMingguan }}x</div>
                <div class="lbl">Total</div>
                <div class="num mt-1" style="color:#ef4444">{{ $rataRataHarian }}x</div>
                <div class="lbl">Rata-rata/hari</div>
            </div>
        </div>
        <div class="chart-wrap">
            <canvas id="chartAktivitas"></canvas>
        </div>
    </div>
    @endif
    </div>{{-- /col aktivitas --}}
    <div>
    @if($testimoni->count() > 0)
    <div class="sec-hd mt14">
        <div class="sec-title">Kata <span>Mereka</span></div>
    </div>
    <div class="testi-grid mb20">
        @foreach($testimoni as $item)
        <div class="testi-card">
            <p class="testi-quote">{{ $item->testimoni }}</p>
            <div class="testi-foot">
                <div class="d-flex align-items-center gap-2">
                    @if($item->foto)
                    <img src="{{ asset($item->foto) }}" class="testi-ava" loading="lazy" alt="{{ $item->nama }}">
                    @else
                    <div class="testi-ava-fallback" style="background:#eef2ff;color:#2563eb">
                        {{ strtoupper(substr($item->nama,0,1)) }}
                    </div>
                    @endif
                    <div>
                        <div class="testi-name">{{ $item->nama }}</div>
                        <div class="testi-role">{{ $item->peran }}{{ $item->asal ? ' · '.$item->asal : '' }}</div>
                    </div>
                </div>
                <div class="stars">{{ str_repeat('★',$item->rating) }}</div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
    </div>{{-- /col testimoni --}}
    </div>{{-- /bottom-row --}}
    @endif

</div>
@endsection

@section('footer')
<script src="//cdn.jsdelivr.net/jquery.slick/1.5.9/slick.min.js"></script>
<script>
$(function(){
    if($('.slider-wrap').length){
        $('.slider-wrap').slick({infinite:true,slidesToShow:1,dots:true,speed:700,autoplay:true,autoplaySpeed:3500,arrows:true,swipe:true,pauseOnHover:true});
    }

    let t, lastQ='';
    $('#searchPaketDashboard').on('input',function(){
        clearTimeout(t);
        let q=$(this).val().trim();
        if(q.length<2){$('#searchSuggestion,#searchLoading').hide();lastQ='';return;}
        if(q===lastQ)return;
        t=setTimeout(()=>{
            lastQ=q;
            $('#searchLoading').show();$('#searchSuggestion').hide();
            $.get("{{ route('search.paket.suggest') }}",{q},function(res){
                let h='';
                if(!res.length){h=`<div class="list-group-item text-center py-3"><small class="text-muted d-block mb-2">Tidak ditemukan</small><a href="{{ url('allpaket') }}" class="btn btn-sm btn-primary">Lihat Semua</a></div>`;}
                else{res.forEach(r=>{h+=`<a href="#" class="list-group-item list-group-item-action suggestion-item"><i class="fas fa-search me-2 text-muted" style="font-size:11px"></i>${r}</a>`;});}
                $('#searchSuggestion').html(h).show();
            }).always(()=>$('#searchLoading').hide());
        },500);
    });
    $(document).on('click','.suggestion-item',function(e){
        e.preventDefault();
        let v=$(this).text().trim();
        $('#searchPaketDashboard').val(v);$('#searchSuggestion').hide();
        location.href="{{ url('allpaket') }}?search="+encodeURIComponent(v);
    });
    $(document).click(e=>{if(!$(e.target).closest('#searchPaketDashboard').length)$('#searchSuggestion').hide();});
});
</script>
@if(auth()->check())
<script>
document.addEventListener('DOMContentLoaded',()=>{
    var dataGrafik = @json($dataGrafik);
    var todayIdx = new Date().getDay() === 0 ? 6 : new Date().getDay() - 1;
    var bgColors = dataGrafik.map(function(_,i){ return i===todayIdx ? '#2563eb' : '#c7d2fe'; });
    new Chart(document.getElementById('chartAktivitas').getContext('2d'),{
        type:'bar',
        data:{
            labels:['Sen','Sel','Rab','Kam','Jum','Sab','Min'],
            datasets:[{data:dataGrafik,backgroundColor:bgColors}]
        },
        options:{
            responsive:true,
            maintainAspectRatio:false,
            legend:{display:false},
            scales:{
                yAxes:[{ticks:{beginAtZero:true,precision:0,callback:function(v){return v+'x'}},gridLines:{color:'rgba(0,0,0,0.04)'}}],
                xAxes:[{gridLines:{display:false}}]
            }
        }
    });
});
</script>
@endif
@endsection