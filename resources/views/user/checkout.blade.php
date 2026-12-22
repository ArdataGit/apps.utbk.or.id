@extends('layouts.Skydash')

@section('content')
<style>

/* ===============================
   GENERAL
================================ */
.border-top {
    border: 1px solid #e5e7eb;
    border-top: 6px solid #3185fc !important;
}

.row-atas {
    margin-left: 0;
}

/* ===============================
   DESKTOP PAYMENT CARD
================================ */
.hover-box {
    cursor: pointer;
    transition: all .2s ease;
}

.hover-box .card {
    border-radius: 16px;
    border: 2px solid transparent;
    transition: all .2s ease;
}

.hover-box.active .card {
    border-color: #3185fc;
    background: #f4f8ff;
}

.hover-box .checkmark-desktop {
    display: none;
    position: absolute;
    top: 12px;
    right: 18px;
    color: #3185fc;
    font-size: 18px;
}

.hover-box.active .checkmark-desktop {
    display: block;
}

/* ===============================
   MOBILE DROPDOWN
================================ */
.mobile-dropdown-wrapper {
    display: none;
    position: relative;
}

.mobile-dropdown-selected {
    border: 2px solid #e5e7eb;
    border-radius: 16px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
    transition: all .2s ease;
    background: #fff;
}

.mobile-dropdown-selected.active {
    border-color: #3185fc;
    background: #eef5ff;
}

.mobile-selected-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.mobile-selected-logo {
    width: 36px;
    height: 36px;
    object-fit: contain;
}

.mobile-selected-title {
    font-weight: 600;
}

.mobile-selected-fee {
    font-size: 13px;
    color: #6b7280;
}

.mobile-dropdown-selected.active .mobile-selected-fee {
    color: #16a34a;
    font-weight: 600;
}

.mobile-dropdown-arrow {
    font-size: 16px;
    color: #6b7280;
}

.mobile-dropdown-menu {
    position: absolute;
    width: 100%;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
    margin-top: 10px;
    padding: 8px 0;
    display: none;
    z-index: 999;
}

.mobile-dropdown-item {
    padding: 12px 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: background .2s ease;
}

.mobile-dropdown-item:hover {
    background: #f3f4f6;
}

.mobile-dropdown-item img {
    width: 32px;
    height: 32px;
    object-fit: contain;
}

/* ===============================
   RESPONSIVE
================================ */
@media (max-width: 768px) {

    .payment-card-wrapper {
        display: none;
    }

    .mobile-dropdown-wrapper {
        display: block;
        margin-top: 16px;
    }

    .col-bawah {
        padding-left: 0;
        padding-right: 0;
        margin-top: 20px;
    }

    .row-atas {
        margin-right: 0;
    }
}
</style>


<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <!-- ================= BREADCRUMB ================= -->
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ url('home') }}">
                                    <i class="fas fa-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                <a href="{{ url('belipaketktg') }}">Beli Paket</a>
                            </li>
                            <li class="breadcrumb-item active">
                                <a href="{{ url('belipaketsubktg') }}/{{ Crypt::encrypt($paket->fk_paket_kategori) }}">
                                    {{ $paket->kategori_r->judul }}
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                <a href="{{ url('belipaket') }}/{{ Crypt::encrypt($paket->fk_paket_subkategori) }}">
                                    {{ $paket->subkategori_r->judul }}
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                Checkout & Pembayaran
                            </li>
                        </ol>
                    </nav>

                    <h3 class="font-weight-bold mb-2">Checkout & Pembayaran</h3>

                    <h6 class="text-danger mb-4">
                        Untuk menggunakan e-wallet, silakan update nomor HP dahulu di
                        <a href="{{ url('profileuser') }}">
                            <b>halaman profile</b>
                        </a>
                    </h6>

                    <div class="row row-atas">

                        <!-- ================= METODE PEMBAYARAN ================= -->
                        <div class="col-md-7 pb-3"
                             style="border:1px solid #e5e7eb;border-radius:20px;padding:20px">

                            <h4 class="mb-4">
                                <b>Pilih Metode Pembayaran</b>
                            </h4>

                            <!-- DESKTOP -->
                            <div class="row payment-card-wrapper">
                                @foreach($channel as $key)
                                    <div class="col-12 col-md-4 mb-4 position-relative hover-box"
                                         channel="{{ $key->kode }}"
                                         namachannel="{{ $key->nama }}">

                                        <i class="fas fa-check-circle checkmark-desktop"></i>

                                        <div class="card shadow-sm p-3 text-center">
                                            <div class="mb-2 font-weight-bold">
                                                {{ $key->nama }}
                                            </div>

                                            <img src="{{ $key->img }}"
                                                 style="height:38px;object-fit:contain;margin:auto">

                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- MOBILE -->
                            <div class="mobile-dropdown-wrapper">

                                <div class="mobile-dropdown-selected" id="mobileSelected">
                                    <div class="mobile-selected-left">
                                        <img src=""
                                             class="mobile-selected-logo d-none"
                                             id="mobileLogo">
                                        <div>
                                            <div class="mobile-selected-title" id="mobileTitle">
                                                Pilih metode pembayaran
                                            </div>
                                            <div class="mobile-selected-fee d-none" id="mobileFee"></div>
                                        </div>
                                    </div>
                                    <i class="fas fa-chevron-down mobile-dropdown-arrow"></i>
                                </div>

                                <div class="mobile-dropdown-menu" id="mobileDropdownMenu">
                                    @foreach($channel as $key)
                                        <div class="mobile-dropdown-item"
                                             data-channel="{{ $key->kode }}"
                                             data-nama="{{ $key->nama }}"
                                             data-img="{{ $key->img }}"
                                             data-fee="{{ $key->biaya }}">
                                            <img src="{{ $key->img }}">
                                            <div>
                                                <div style="font-weight:600">
                                                    {{ $key->nama }}
                                                </div>
                                                <div style="font-size:13px;color:#6b7280">
                                                    Fee: {{ $key->biaya }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>

                        <!-- ================= RINCIAN ================= -->
                        <div class="col-md-5 col-bawah">

                            <div class="card border-top mb-3">
                                <div class="card-body">

                                    <form method="post" id="_formData">
                                        @csrf

                                        <h5 class="mb-3">
                                            <b>Kode Voucher</b>
                                        </h5>

                                        <div class="form-group mb-3">
                                            <input type="text"
                                                   name="kode"
                                                   id="kode"
                                                   class="form-control"
                                                   placeholder="Masukkan Kode Voucher">

                                            <input type="hidden"
                                                   name="idpaket"
                                                   value="{{ Crypt::encrypt($paket->id) }}">
                                        </div>

                                        <button type="submit"
                                                class="btn btn-primary btn-block">
                                            Gunakan
                                        </button>
                                    </form>

                                </div>
                            </div>

                            <div class="card border-top">
                                <div class="card-body">

                                    <h5 class="mb-3">
                                        <b>Rincian Pembelian</b>
                                    </h5>

                                    <input type="text"
                                           class="form-control mb-3"
                                           value="{{ $paket->judul }}"
                                           readonly>

                                    <table class="table table-borderless">
                                        <tbody>
                                            <tr>
                                                <td>Harga</td>
                                                <td class="text-right">
                                                    <span style="text-decoration:line-through">
                                                        {{ formatCoret($paket->harga) }}
                                                    </span><br>
                                                    {{ formatRupiah($paket->harga) }}
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>Diskon Promo</td>
                                                <td class="text-right" id="jumlahdiskon">
                                                    {{ formatRupiah(0) }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td><b>Total</b></td>
                                                <td class="text-right">
                                                    <b id="jumlahtotal">
                                                        {{ formatRupiah($paket->harga) }}
                                                    </b>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <input type="hidden" id="idpromo">

                                    <button id="btn-beli-duitku"
                                            class="btn btn-primary btn-block mt-3">
                                        <i class="fas fa-lock me-2"></i> Lanjutkan Pembayaran
                                    </button>

                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer')

@section('footer')

<script>
$(document).ready(function () {

    /* =========================================
       CSRF SETUP
    ========================================= */
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
  
  $("#_formData").on("submit", function(e){

    e.preventDefault();

    $.ajax({
        type: "POST",
        url: "{{ url('cekkode') }}",
        data: $(this).serialize(),
        dataType: "json",

        beforeSend: function(){
            $.LoadingOverlay("show");
        },

        success: function(res){

            if(res.status){

                $("#jumlahdiskon").html("Rp " + res.promo.toLocaleString());
                $("#jumlahtotal").html("Rp " + res.total.toLocaleString());
                $("#idpromo").val(res.idpromo);

                Swal.fire({
                    icon:"success",
                    html:res.message
                });

            }else{

                Swal.fire({
                    icon:"warning",
                    html:res.message
                });

            }

        },

        complete:function(){
            $.LoadingOverlay("hide");
        }

    });

});


    /* =========================================
       DESKTOP PAYMENT SELECT
    ========================================= */
    $(".hover-box").on("click", function () {

        $(".hover-box").removeClass("active");
        $(this).addClass("active");

        let channel = $(this).attr("channel");
        let nama    = $(this).attr("namachannel");

        let mobileItem = $('.mobile-dropdown-item[data-channel="' + channel + '"]');

        if (mobileItem.length) {
            $("#mobileTitle").text(nama);
            $("#mobileFee")
                .text("Fee: " + mobileItem.data("fee"))
                .removeClass("d-none");

            $("#mobileLogo")
                .attr("src", mobileItem.data("img"))
                .removeClass("d-none");

            $("#mobileSelected").addClass("active");
        }

    });


    /* =========================================
       MOBILE DROPDOWN TOGGLE
    ========================================= */
    $("#mobileSelected").on("click", function () {
        $("#mobileDropdownMenu").slideToggle(150);
    });


    /* =========================================
       MOBILE PAYMENT SELECT
    ========================================= */
    $(".mobile-dropdown-item").on("click", function () {

        let channel = $(this).data("channel");
        let nama    = $(this).data("nama");
        let img     = $(this).data("img");
        let fee     = $(this).data("fee");

        // Update mobile view
        $("#mobileTitle").text(nama);

        $("#mobileFee")
            .text("Fee: " + fee)
            .removeClass("d-none");

        $("#mobileLogo")
            .attr("src", img)
            .removeClass("d-none");

        $("#mobileSelected").addClass("active");
        $("#mobileDropdownMenu").slideUp(150);

        // Sync desktop selection
        $(".hover-box").removeClass("active");
        $('.hover-box[channel="' + channel + '"]').addClass("active");

    });


    /* =========================================
       CLOSE DROPDOWN IF CLICK OUTSIDE
    ========================================= */
    $(document).on("click", function (e) {
        if (!$(e.target).closest(".mobile-dropdown-wrapper").length) {
            $("#mobileDropdownMenu").slideUp(150);
        }
    });


    /* =========================================
       BELI PAKET BUTTON
    ========================================= */
    $("#btn-beli-duitku").on("click", function () {

        let idpaket     = "{{ Crypt::encrypt($paket->id) }}";
        let idpromo     = $("#idpromo").val();
        let channel     = $(".hover-box.active").attr("channel");
        let namachannel = $(".hover-box.active").attr("namachannel");

        if (!channel) {
            Swal.fire({
                html: "Harap pilih metode pembayaran terlebih dahulu",
                icon: "warning"
            });
            return;
        }

        let total = $("#jumlahtotal").html();

        Swal.fire({
            title: "Konfirmasi Pembelian",
            html:
                "Paket : <b>{{ $paket->judul }}</b><br>" +
                "Total : <b>" + total + "</b><br>" +
                "Metode : <b>" + namachannel + "</b>",
            showCancelButton: true,
            confirmButtonText: "Beli Paket"
        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    type: "POST",
                    url: '{{ url("createordertripay") }}',
                    data: {
                        idpaket: idpaket,
                        idpromo: idpromo,
                        channel: channel,
                        urlpaket: "{{ url()->full() }}"
                    },
                    dataType: "json",

                    beforeSend: function () {
                        $.LoadingOverlay("show");
                    },

                    success: function (res) {

                        if (res.success) {
                            Swal.fire({
                                html: res.message,
                                icon: "success",
                                showConfirmButton: false
                            });

                            reload_url(1500, res.url);
                        } else {
                            Swal.fire({
                                html: res.message,
                                icon: "error"
                            });
                        }

                    },

                    error: function (xhr, status, error) {
                        let errMsg = "Terjadi gangguan koneksi atau server saat memproses checkout.";
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errMsg = xhr.responseJSON.message;
                        } else if (xhr.status === 502) {
                            errMsg = "Server sedang mengalami lonjakan beban (502 Bad Gateway), mohon coba sesaat lagi.";
                        }
                        Swal.fire({
                            html: errMsg,
                            icon: "error"
                        });
                    },

                    complete: function () {
                        $.LoadingOverlay("hide");
                    }

                });

            }

        });

    });

});
</script>

@endsection