@extends('layouts.Skydash')
@section('content')
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="cardx card-border w-100">
                    <div class="card-bodyx">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="fas fa-home"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="{{ url('belipaketktg') }}">Beli Paket</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <a
                                        href="{{ url('belipaketsubktg') }}/{{ Crypt::encrypt($subkategori->fk_paket_kategori) }}">
                                        {{ $subkategori->kategori_r->judul }}
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $subkategori->judul }}</li>
                            </ol>
                        </nav>
                        <p class="card-description">
                        <h3 class="font-weight-bold"><b>Pilih Paket</b></h3>
                        </p>

                        <!-- Input Search -->
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <input id="searchInput" type="text" class="form-control" placeholder="Cari Paket...">
                            </div>
                        </div>

                        <!-- Container Paket (diupdate via Ajax) -->
                        <div class="row" id="paketContainer">
                            @include('user._paket_list', ['paket' => $paket])
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <!-- SweetAlert2 -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        $(document).ready(function () {
            $("#paket{{ $subkategori->fk_paket_kategori }}").addClass("active");

            // Event listener untuk search
            $("#searchInput").on("keyup", function () {
                var query = $(this).val();

                $.ajax({
                    url: "{{ url('belipaket/search') }}/{{ Crypt::encrypt($subkategori->id) }}",
                    type: "GET",
                    data: { search: query },
                    success: function (data) {
                        $("#paketContainer").html(data);
                    },
                    error: function (xhr, status, error) {
                        console.error("Terjadi kesalahan: ", error);
                    }
                });
            });
        });
    </script>
    <!-- Loading Overlay -->
@endsection