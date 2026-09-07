@php
$accentColors = ['acc-0','acc-1','acc-2','acc-3','acc-4','acc-5'];
$colorIndex = 0;
$colorMap = [];
foreach($paket as $p){
    $kat = optional($p->kategori_r)->judul ?? 'Lainnya';
    if(!isset($colorMap[$kat])){
        $colorMap[$kat] = $accentColors[$colorIndex % 6];
        $colorIndex++;
    }
}
@endphp

@forelse($paket as $key)
    @php $accent = $colorMap[optional($key->kategori_r)->judul ?? 'Lainnya']; @endphp
    <a href="{{ url('paketdetail') }}/{{ Crypt::encrypt($key->id) }}" class="ap-card">
        <div class="ap-card-acc {{ $accent }}"></div>
        <div class="ap-card-body">
            <div class="ap-card-cat">{{ optional($key->kategori_r)->judul ?? 'Paket' }}</div>
            <div class="ap-card-title">{{ $key->judul }}</div>
            @if(count($key->paket_dtl_r) > 0)
            <div class="ap-card-soal">
                <i class="fas fa-layer-group" style="font-size:10px"></i>
                {{ count($key->paket_dtl_r) }} Paket Soal
            </div>
            @endif
            @if($key->fitur_r->count())
            <div class="ap-fitur">
                @foreach($key->fitur_r->take(3) as $fitur)
                <div class="ap-fitur-item">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ $fitur->judul }}</span>
                </div>
                @endforeach
                @if($key->fitur_r->count() > 3)
                <div class="ap-fitur-item" style="color:#9ca3af">
                    <i class="fas fa-plus" style="color:#9ca3af"></i>
                    <span>{{ $key->fitur_r->count() - 3 }} fitur lainnya</span>
                </div>
                @endif
            </div>
            @endif
            <hr class="ap-divider">
            <div class="ap-price-row">
                <span class="ap-price">{{ formatRupiah($key->harga) }}</span>
                @if(formatCoret($key->harga))
                <span class="ap-coret">{{ formatCoret($key->harga) }}</span>
                @endif
            </div>
        </div>
        <div class="d-flex align-items-center w-100" style="gap:6px; padding: 0 15px 15px 15px;">
            <div class="ap-card-btn flex-grow-1 text-center" style="margin:0;">Lihat Paket</div>
            <button type="button" class="btn btn-outline-primary py-2 px-3 copy-paket-url-user" 
                data-url="{{ url('paketdetail') }}/{{ Crypt::encrypt($key->id) }}" 
                title="Bagikan Link Paket"
                style="border-radius: 8px;"
                onclick="event.preventDefault(); event.stopPropagation(); copyPaketUrlUser(this);">
                <i class="fas fa-share-alt"></i>
            </button>
        </div>
    </a>
@empty
@endforelse