@extends('layouts.Skydash')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ url('home') }}">
                                    <i class="fas fa-home"></i> Beranda
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Ticket Saran / Keluhan
                            </li>
                        </ol>
                    </nav>

                    <!-- Header -->
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3">
                        <h4 class="card-title mb-0 font-weight-bold">
                            Ticket Saya
                        </h4>
                        <button class="btn btn-primary btn-sm" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modal-ticket">
                            <i class="fas fa-plus me-1"></i> Buat Ticket Baru
                        </button>
                    </div>

                    <!-- List Ticket -->
                    @forelse($tickets as $item)
                        <div class="card mb-3 border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="card-subtitle mb-1 font-weight-bold">
                                            {{ $item->judul }}
                                        </h6>
                                        <small class="text-muted">
                                            Dibuat: {{ $item->created_at->format('d M Y • H:i') }}
                                        </small>
                                    </div>
                                    <div>
                                        @if($item->status == 'open')
                                            <span class="badge bg-danger">Open</span>
                                        @elseif($item->status == 'progress')
                                            <span class="badge bg-warning text-dark">Diproses</span>
                                        @elseif($item->status == 'resolved')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-secondary">Ditutup</span>
                                        @endif
                                    </div>
                                </div>

                                <p class="mb-3 text-dark">
                                    {{ $item->pesan }}
                                </p>

                                @if($item->response)
                                    <div class="alert alert-light border mt-3 mb-0">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-headset text-primary me-2"></i>
                                            <small class="text-muted fw-bold">Respon Admin</small>
                                        </div>
                                        <div class="small">
                                            {{ $item->response }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-ticket-alt fa-3x mb-3 opacity-50"></i>
                            <h6 class="mb-1">Belum ada ticket</h6>
                            <p class="small">Silakan buat ticket baru jika ada saran atau keluhan</p>
                        </div>
                    @endforelse

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Ticket -->
<div class="modal fade" id="modal-ticket" tabindex="-1" aria-labelledby="modalTicketLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <form method="POST" action="{{ route('user.ticket.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="modalTicketLabel">
                        Buat Ticket Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" 
                               placeholder="Judul singkat masalah atau saran" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-select" required>
                            <option value="">-- Pilih jenis --</option>
                            <option value="saran">Saran</option>
                            <option value="keluhan">Keluhan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pesan <span class="text-danger">*</span></label>
                        <textarea name="pesan" rows="5" class="form-control" 
                                  placeholder="Jelaskan secara detail..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Lampiran (opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text text-muted mt-1">
                            Format yang diizinkan: jpg, png, webp (maks. 2MB direkomendasikan)
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-paper-plane me-1"></i> Kirim Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('footer')
<script>
$(document).ready(function () {
    $('#modal-ticket').appendTo('body');
});
</script>
<style>
/* Pastikan modal selalu di atas */
.modal {
    z-index: 1055 !important;
}

.modal-backdrop {
    z-index: 1050 !important;
}

/* Modal benar-benar center */
.modal-dialog {
    margin: 1.75rem auto;
}

/* Ukuran modal desktop */
@media (min-width: 992px) {
    .modal-lg {
        max-width: 800px;
    }
}

/* Mobile fix */
@media (max-width: 576px) {
    .modal-dialog {
        margin: 0.75rem;
    }
}

/* Cegah body geser */
body.modal-open {
    padding-right: 0 !important;
    overflow: hidden;
}
@media (min-width: 992px) {
    .modal-lg {
        max-width: 800px;
    }
}

/* Card ticket lebih rapi */
.card.border-0.shadow-sm {
    border-radius: 10px;
    transition: all 0.2s;
}

.card.border-0.shadow-sm:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
}

/* Badge status lebih konsisten */
.badge {
    font-size: 0.75rem;
    padding: 0.4em 0.8em;
}
</style>
@endsection