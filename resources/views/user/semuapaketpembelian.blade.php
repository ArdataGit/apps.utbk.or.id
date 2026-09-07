@extends('layouts.Skydash')
@section('content')
<style>
.allpaket-page{padding:20px;background:#f0f7f9;min-height:100vh}
@media(max-width:576px){.allpaket-page{padding:12px}}

/* HEADER */
.ap-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px}
.ap-title{font-size:20px;font-weight:700;color:#111827}
.ap-breadcrumb{font-size:12px;color:#9ca3af;display:flex;align-items:center;gap:4px}

/* SEARCH */
.ap-search-wrap{position:relative;margin-bottom:12px}
.ap-search-wrap input{width:100%;background:#fff;border:1.5px solid #E6F1F4;border-radius:14px;padding:10px 16px 10px 40px;font-size:13px;color:#111827;outline:none;transition:border-color 0.2s;box-shadow:0 2px 8px rgba(0,0,0,0.05)}
.ap-search-wrap input:focus{border-color:#0290A7}
.ap-search-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:18px;color:#9ca3af}
.ap-search-clear{position:absolute;right:14px;top:50%;transform:translateY(-50%);font-size:16px;color:#9ca3af;cursor:pointer;display:none}

/* FILTER CHIPS */
.ap-filter-row{display:flex;gap:8px;overflow-x:auto;padding-bottom:4px;margin-bottom:12px}
.ap-filter-row::-webkit-scrollbar{display:none}
.ap-chip{flex-shrink:0;font-size:12px;font-weight:600;padding:6px 14px;border-radius:20px;border:1.5px solid #e5e7eb;background:#fff;color:#6b7280;cursor:pointer;white-space:nowrap;transition:all 0.15s}
.ap-chip.active{background:#0290A7;border-color:#0290A7;color:#fff}
.ap-chip:hover:not(.active){background:#E6F1F4;border-color:#0290A7;color:#0290A7}

/* RESULT BAR */
.ap-result-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.ap-result-info{font-size:13px;color:#9ca3af}
.ap-result-info b{color:#374151;font-weight:600}
.ap-loading{display:none;font-size:13px;color:#9ca3af;align-items:center;gap:6px}

/* GRID */
.ap-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
@media(max-width:768px){.ap-grid{grid-template-columns:repeat(2,1fr);gap:10px}}
@media(max-width:400px){.ap-grid{grid-template-columns:1fr}}

/* CARD */
.ap-card{background:#fff;border-radius:16px;border:1.5px solid #f3f4f6;overflow:hidden;display:flex;flex-direction:column;text-decoration:none;color:inherit;transition:transform 0.2s,box-shadow 0.2s,border-color 0.2s;box-shadow:0 2px 8px rgba(0,0,0,0.06)}
.ap-card:hover{transform:translateY(-4px);box-shadow:0 8px 24px rgba(2,144,167,0.13);border-color:#0290A7;text-decoration:none;color:inherit}
.ap-card-acc{height:5px;flex-shrink:0}
.acc-0{background:#0290A7}
.acc-1{background:#017a8e}
.acc-2{background:#f59e0b}
.acc-3{background:#10b981}
.acc-4{background:#ef4444}
.acc-5{background:#0290A7}
.ap-card-body{padding:14px;flex:1;display:flex;flex-direction:column;gap:5px}
.ap-card-cat{font-size:10px;font-weight:700;color:#6b7280;text-transform:uppercase;letter-spacing:0.3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ap-card-title{font-size:15px;font-weight:700;color:#111827;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.ap-card-soal{font-size:11px;color:#9ca3af;margin-top:2px}
.ap-fitur{display:flex;flex-direction:column;gap:3px;margin:6px 0}
.ap-fitur-item{display:flex;align-items:flex-start;gap:5px;font-size:11px;color:#4b5563;line-height:1.4}
.ap-fitur-item i{font-size:12px;color:#0290A7;flex-shrink:0;margin-top:1px}
.ap-divider{border:none;border-top:1px solid #f3f4f6;margin:6px 0}
.ap-price-row{display:flex;align-items:baseline;gap:6px}
.ap-price{font-size:15px;font-weight:800;color:#0290A7}
.ap-coret{font-size:11px;color:#9ca3af;text-decoration:line-through}
.ap-card-btn{display:block;background:#0290A7;color:#fff;border:none;padding:10px;font-size:12px;font-weight:700;text-align:center;cursor:pointer;transition:background 0.15s;flex-shrink:0}
.ap-card-btn:hover{background:#017a8e}

/* EMPTY */
.ap-empty{text-align:center;padding:60px 20px;grid-column:1/-1}
.ap-empty i{font-size:48px;color:#e0e7ff;display:block;margin-bottom:12px}
.ap-empty p{font-size:14px;color:#9ca3af}

/* PAGINATION */
.ap-pagination{display:flex;justify-content:center;gap:6px;margin-top:6px;flex-wrap:wrap}
.ap-pagination .page-item .page-link{border-radius:8px !important;font-size:12px;font-weight:600;border:1.5px solid #e5e7eb;color:#374151;padding:5px 11px;transition:all 0.15s}
.ap-pagination .page-item.active .page-link{background:#0290A7;border-color:#0290A7;color:#fff}
.ap-pagination .page-item .page-link:hover{background:#E6F1F4;border-color:#0290A7;color:#0290A7}
.ap-pagination{display:none}
.ap-load-more{display:none;width:100%;background:#fff;border:1.5px solid #e5e7eb;border-radius:12px;padding:12px;font-size:13px;font-weight:600;color:#374151;cursor:pointer;align-items:center;justify-content:center;gap:8px;margin-top:8px;transition:background 0.15s}
.ap-load-more:hover{background:#E6F1F4;border-color:#0290A7;color:#0290A7}
.ap-load-more .spinner-border{width:16px;height:16px;border-width:2px;display:none;color:#0290A7}
.ap-end-msg{display:none;text-align:center;font-size:12px;color:#9ca3af;padding:12px;margin-top:4px}
.ap-end-msg.show{display:block}
</style>

<div class="content-wrapper">
<div class="allpaket-page">

    <div class="ap-header">
        <div class="ap-title">Semua Paket</div>
        <div class="ap-breadcrumb">
            <a href="{{ url('home') }}" style="color:#9ca3af"><i class="fas fa-home"></i></a>
            <i class="fas fa-chevron-right" style="font-size:10px"></i>
            <span>Semua Paket</span>
        </div>
    </div>

    <div class="ap-search-wrap">
        <i class="fas fa-search ap-search-icon"></i>
        <input type="text" id="searchInput" placeholder="Cari nama paket atau instansi..." value="{{ request('search') }}">
        <i class="fas fa-times ap-search-clear" id="clearBtn"></i>
    </div>

    <div class="ap-filter-row" id="filterRow">
        <div class="ap-chip active" data-id="">Semua</div>
        @foreach($kategori as $kat)
        <div class="ap-chip" data-id="{{ $kat->id }}">{{ $kat->judul }}</div>
        @endforeach
    </div>

    <div class="ap-result-bar">
        <div class="ap-result-info" id="resultInfo">
            Menampilkan <b>{{ $paket->count() }}</b> dari <b>{{ $paket->total() }}</b> paket
        </div>
        <div class="ap-loading" id="loadingIndicator">
            <div class="spinner-border spinner-border-sm text-primary"></div>
            Memuat...
        </div>
    </div>

    <div class="ap-grid" id="paketContainer">
        @include('user._paket_list_kategori', ['paket' => $paket])
    </div>

    <button class="ap-load-more" id="loadMoreBtn">
        <div class="spinner-border text-primary" id="loadSpinner"></div>
        <i class="fas fa-arrow-down" id="loadIcon"></i>
        <span id="loadText">Muat lebih banyak</span>
    </button>
    <div class="ap-end-msg" id="endMsg">Semua paket sudah ditampilkan</div>

    <div class="ap-pagination mt-4" id="paginationContainer">
        {{ $paket->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>

</div>
</div>
@endsection

@section('footer')
<script>
$(function(){
    let searchTimer, activeKategori='', currentPage=1, hasMore={{ $paket->hasMorePages() ? 'true' : 'false' }}, loading=false;

    // Clear button
    $('#searchInput').on('input', function(){
        $('#clearBtn').toggle(!!$(this).val());
        clearTimeout(searchTimer);
        searchTimer = setTimeout(()=>doSearch(true), 400);
    });
    $('#clearBtn').click(function(){
        $('#searchInput').val('').trigger('input');
    });

    // Chip filter
    $(document).on('click', '.ap-chip', function(){
        $('.ap-chip').removeClass('active');
        $(this).addClass('active');
        activeKategori = $(this).data('id');
        doSearch(true);
    });

    function doSearch(reset=false){
        if(loading) return;
        if(reset){ currentPage=1; hasMore=true; $('#endMsg').removeClass('show'); }
        if(!hasMore) return;

        loading=true;
        const q = $('#searchInput').val();
        $('#loadingIndicator').css('display','flex');
        if(!reset){ $('#loadSpinner').show(); $('#loadIcon').hide(); $('#loadText').text('Memuat...'); }

        $.ajax({
            url: "{{ route('searchPaketAll') }}",
            type: "GET",
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            data: { search: q, kategori_id: activeKategori, page: currentPage },
            success: function(res){
                if(reset){
                    $('#paketContainer').html(res.html);
                    $('#resultInfo').html('Menampilkan <b>'+res.count+'</b> dari <b>'+res.total+'</b> paket');
                    // Update pagination desktop
                    $('#paginationContainer').html(res.pagination);
                } else {
                    $('#paketContainer').append(res.html);
                }
                hasMore = res.has_more;
                currentPage++;
                if(!hasMore){
                    $('#loadMoreBtn').hide();
                    $('#endMsg').addClass('show');
                } else {
                    $('#loadMoreBtn').show();
                    $('#endMsg').removeClass('show');
                }
            },
            complete: function(){
                loading=false;
                $('#loadingIndicator').hide();
                $('#loadSpinner').hide(); $('#loadIcon').show(); $('#loadText').text('Muat lebih banyak');
            }
        });
    }

    // Tombol load more (mobile)
    $('#loadMoreBtn').click(function(){ doSearch(false); });



    // Init - auto trigger search jika ada keyword dari URL
    if("{{ request('search') }}"){
        $('#clearBtn').show();
        doSearch(true);
    } else {
        if({{ $paket->hasMorePages() ? 'true' : 'false' }}){ $('#loadMoreBtn').show(); }
    }
});
</script>
@endsection