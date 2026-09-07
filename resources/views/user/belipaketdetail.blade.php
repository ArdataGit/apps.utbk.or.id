@extends('layouts.Skydash')

@section('content')
    @if (env('DUITKU_SANDBOX_MODE'))
        <script src="https://app-sandbox.duitku.com/lib/js/duitku.js"></script>
    @else
        <script src="https://app-prod.duitku.com/lib/js/duitku.js"></script>
    @endif

    <style>
        .bg-harga-beli {
            background: #effff1;
            align-items: center;
            text-align: center;
            border-radius: 8px;
        }

        .custom-buttom:hover {
            cursor: pointer;
        }

        .bg-primary-custom {
            background: #fea31d;
        }

        .img-lock {
            width: 50px;
            border-top-left-radius: 5px;
            border-bottom-left-radius: 5px;
            padding: 12px;
        }

        .img-btn-beli {
            width: 100%;
        }

        .border-top {
            border: 1px solid #cccccc;
            border-top: 6px solid #0290A7 !important;
        }

        .btn-beli-css {
            display: block;
            width: 100%;
            padding: 14px 20px;
            font-size: 16px;
            font-weight: 700;
            color: #fff !important;
            background-color: #0290A7;
            border: none;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            text-decoration: none !important;
        }
        .btn-beli-css:hover {
            background-color: #017a8e;
            color: #fff !important;
            text-decoration: none !important;
            transform: scale(1.02);
        }
        .btn-beli-css:disabled, .btn-beli-css.disabled {
            background-color: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }
        .btn-upgrade {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            color: #fff;
            background-color: #0290A7;
            border: none;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: block;
            width: 100%;
            text-align: center;
        }

        .btn-upgrade:hover {
            background-color: #017a8e;
            transform: scale(1.02);
            color: #fff;
            text-decoration: none;
        }

        .modal-dialog.modal-sm {
            max-width: 400px;
            margin: 1.75rem auto;
        }

        @media(max-width: 768px) {
            .img-btn-beli {
                width: 100%;
            }
        }
    </style>

    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card card-border">
                    <div class="card-body">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ url('home') }}"><i class="fas fa-home"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <a href="{{ url('belipaketktg') }}">Beli Paket</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <a href="{{ url('belipaketsubktg') }}/{{ Crypt::encrypt($paket->fk_paket_kategori) }}">
                                        {{ $paket->kategori_r->judul }}
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <a href="{{ url('belipaket') }}/{{ Crypt::encrypt($paket->fk_paket_subkategori) }}">
                                        {{ $paket->subkategori_r->judul }}
                                    </a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $paket->judul }}</li>
                            </ol>
                        </nav>

                        <p class="card-description">
                            <h3 class="font-weight-bold">
                                <b>{{ $paket->judul }}</b>
                            </h3>
                            <h6 class="txt-abu">{!! $paket->ket !!}</h6>
                        </p>

                        <div class="row mt-4">
                            <!-- BAGIAN HARGA BELI DISEBELAH KIRI -->
                            <div class="col-md-4">
                                <div class="bg-harga-beli p-4">
                                    <h3>HARGA SPESIAL</h3>
                                    <h6 class="txt-merah" style="text-decoration: line-through;">
                                        {{ formatCoret($paket->harga) }}
                                    </h6>
                                    <h2 class="mb-3">
                                        <b>{{ formatRupiah($paket->harga) }}</b>
                                    </h2>

                                    @if (!$ceksudahbeli)
                                        @if (!$ceksudahbeli)
                                            @guest
                                                {{-- BELUM LOGIN --}}
                                                <a href="{{ route('login') }}"
                                                   class="btn-beli-css"
                                                   onclick="localStorage.setItem('redirect_after_login','{{ url('checkout') }}/{{ Crypt::encrypt($paket->id) }}')">
                                                    <i class="fas fa-shopping-cart me-2"></i> Beli Sekarang
                                                </a>
                                            @endguest

                                            @auth
                                                {{-- SUDAH LOGIN --}}
                                                <a href="{{ url('checkout') }}/{{ Crypt::encrypt($paket->id) }}"
                                                   class="btn-beli-css">
                                                    <i class="fas fa-shopping-cart me-2"></i> Beli Sekarang
                                                </a>
                                            @endauth
                                        @endif
                                    @else
                                        <span data-bs-toggle="tooltip"
                                              data-bs-placement="left"
                                              title="Anda sudah membeli paket ini!"
                                              class="custom-buttom disabled">
                                            <span class="btn-beli-css disabled">
                                                <i class="fas fa-check-circle me-2"></i> Sudah Dibeli
                                            </span>
                                        </span>
                                     <a href="{{ url('paketsayadetail') }}/{{ Crypt::encrypt($paket->id) }}" class="btn-upgrade mt-3 d-inline-block text-center text-white">
    Lihat Paket Saya
</a>


                                    @endif

                                    <h6 class="mt-3">
                                        Ekstra diskon tambahan dengan voucher
                                    </h6>
                                </div>
                            </div>

                            <!-- BAGIAN DETAIL PAKET DISEBELAH KANAN -->
                            <div class="col-md-8">
                                <div class="row">
                                    @forelse($paketdtl as $key)
                                        <div class="col-md-6 mt-3">
                                            <div class="row" style="align-items:center">
                                                <div class="col-12">
                                                    <div style="border: 1px solid #106571;border-radius:8px;overflow: hidden;">
                                                        <div class="row">
                                                            <div class="col-4 col-lg-3 col-md-4 bg-primary-custom"
                                                                 style="justify-content: center;padding-right:0px;display: flex;align-items: center;">
                                                                <img class="img-lock"
                                                                     src="{{ asset('image/global/lock-white.png') }}"
                                                                     alt="">
                                                            </div>
                                                            <div class="col-8 col-lg-9 col-md-8"
                                                                 style="align-items:center;display: grid;">
                                                                <h5 style="margin-bottom:0px">
                                                                    <b>{{ optional($key->paket_mst_r)->judul }}</b>
                                                                </h5>
                                                                <span>
                                                                    {{ optional($key->paket_mst_r)->total_soal ?? '0' }} Soal
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <center>
                                            <img class="mb-3 img-no"
                                                 src="{{ asset('image/global/no-paket.png') }}"
                                                 alt="">
                                        </center>
                                        <br>
                                        <center>Belum Ada Data</center>
                                    @endforelse
                                </div>

                                <div class="row mt-3">
                                    @foreach ($paket->fitur_r as $keydata)
                                        <div class="col-md-6 mt-3">
                                            <div class="row" style="align-items:center">
                                                <div class="col-2 col-md-1 pr-0">
                                                    <img src="{{ asset('image/global/check.png') }}"
                                                         alt="check"
                                                         width="100%">
                                                </div>
                                                <div class="col-10 col-md-11">
                                                    <span>{{ $keydata->judul }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <!-- /row mt-4 -->
                    </div>
                </div>
            </div>
        </div>

      
        @if (!$ceksudahbeli)
            <!-- The Modal -->
            <div class="modal fade" id="myModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <!-- Modal Header (Opsional) -->

                        <!-- Modal body -->
                        <div class="modal-body">
                        </div>

                        <!-- Modal footer -->
                        <div class="modal-footer" id="modal-footer-beli">
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@section('footer')
    <!-- jquery-validation -->
    <script src="{{ asset('layout/adminlte3/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('layout/adminlte3/plugins/jquery-validation/additional-methods.min.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const btns = document.querySelectorAll(".btn-beli-paket");

        btns.forEach(btn => {
            btn.addEventListener("click", function () {
                const targetUrl = this.getAttribute("data-url");

                // Simpan URL terakhir
                localStorage.setItem("redirect_after_login", targetUrl);

                // Arahkan ke login
                window.location.href = "{{ route('login') }}";
            });
        });
    });
    </script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })

        $(document).ready(function() {
            // Validasi kode voucher
            $('#_formData').validate({
                rules: {
                    kode: {
                        required: true
                    }
                },
                messages: {
                    kode: {
                        required: "Kode voucher harus diisi"
                    }
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },

                submitHandler: function() {
                    var formData = new FormData($('#_formData')[0]);
                    var url = "{{ url('cekkode') }}";

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        url: url,
                        type: 'POST',
                        dataType: "JSON",
                        data: formData,
                        contentType: false,
                        processData: false,
                        beforeSend: function() {
                            $.LoadingOverlay("show");
                        },
                        success: function(response) {
                            if (response.status == true) {
                                Swal.fire({
                                    title: response.message,
                                    html: "Anda mendapat potongan " + formatRupiah(response.promo),
                                    icon: 'success',
                                    showConfirmButton: true
                                });
                                $("#jumlahdiskon").html(formatRupiah(response.promo));
                                $("#jumlahtotal").html(formatRupiah(response.total));
                                $("#idpromo").val(response.idpromo);
                            } else {
                                Swal.fire({
                                    html: response.message,
                                    icon: 'error',
                                    confirmButtonText: 'Ok'
                                });
                            }
                        },
                        error: function(xhr, status) {
                            alert('Error!!!');
                        },
                        complete: function() {
                            $.LoadingOverlay("hide");
                        }
                    });
                }
            });

            // Beli dengan Tripay
            $("#btn-beli-duitku").click(function() {
                let idpaket = "{{ Crypt::encrypt($paket->id) }}";
                let idpromo = $("#idpromo").val();

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    data: {
                        idpaket: idpaket,
                        idpromo: idpromo,
                        urlpaket: "{{ url()->full() }}"
                    },
                    url: '{{ url('createordertripay') }}',
                    dataType: "json",
                    cache: false,
                    beforeSend: function() {
                        $.LoadingOverlay("show", {
                            image: "{{ asset('/image/global/loading.gif') }}"
                        });
                    },
                    success: function(response) {
                        if (response.success == true) {
                            Swal.fire({
                                html: response.message,
                                icon: 'success',
                                showConfirmButton: false
                            });
                            reload_url(1500, response.url);
                        } else {
                            Swal.fire({
                                html: response.message,
                                icon: 'error',
                                confirmButtonText: 'Ok'
                            });
                        }
                    },
                    error: function(xhr, status) {
                        alert('Error! Please Try Again');
                    },
                    complete: function() {
                        $.LoadingOverlay("hide");
                    }
                });
            });
        });
    </script>
    <!-- Loading Overlay -->
@endsection