@php
    // Pastikan parameter search tetap ada di semua link pagination
    $data->appends(request()->query());
@endphp

@extends('layouts.Adminlte3')

@section('header')
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('layout/adminlte3/dist/css/adminlte.min.css') }}">
@endsection

@section('contentheader')
    <h1 class="m-0">Bank Soal [Kategori]</h1>
@endsection

@section('contentheadermenu')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item active">Bank Soal [Kategori]</li>
    </ol>
@endsection

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <!-- Header Card + Form Pencarian -->
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                
                        <!-- Tombol Tambah -->
                        <span data-toggle="tooltip" data-placement="left" title="Tambah Kategori">
                            <button data-toggle="modal" data-target="#modal-tambah" type="button" 
                                    class="btn btn-sm btn-primary btn-add-absolute mb-3">
                                <i class="fa fa-plus"></i>
                            </button>
                        </span>
                            </div>
                            <div class="col-md-6">
                                <form method="GET" action="{{ route('kategorisoal.index') }}">
                                    <div class="input-group input-group-sm float-right" style="width: 250px;">
                                        <input type="text" name="search" class="form-control float-right" 
                                               placeholder="Cari judul..." value="{{ request('search') }}">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-default">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">

                        <table id="tabledata" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Judul Kategori</th>
                                    <th>Keterangan</th>
                                    <th width="10%">Total Soal</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $key)
                                <tr>
                                    <!-- Nomor urut yang benar untuk pagination -->
                                    <td class="text-center">
                                        {{ $data->firstItem() + $loop->index }}
                                    </td>
                                    <td>{{ $key->judul }}</td>
                                    <td>{{ $key->ket ?? '-' }}</td>
                                    <td class="text-center">
                                        @php
                                            $cekjumlahsoal = App\Models\MasterSoal::where('fk_kategori_soal', $key->id)->count();
                                        @endphp
                                        {{ $cekjumlahsoal }}
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ url('mastersoal') }}/{{ $key->id }}" 
                                               class="btn btn-sm btn-outline-info" title="Bank Soal">
                                                <i class="fas fa-th-list"></i>
                                            </a>

                                            <button data-toggle="modal" data-target="#modal-edit-{{ $key->id }}"
                                                    class="btn btn-sm btn-outline-warning" title="Ubah">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            @php
                                                $cekdata = App\Models\PaketSoalKtg::where('fk_kategori_soal', $key->id)->exists();
                                            @endphp
                                            @if(!$cekdata)
                                                <button data-toggle="modal" data-target="#modal-hapus-{{ $key->id }}"
                                                        class="btn btn-sm btn-outline-danger" title="Hapus">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            @else
                                                <button class="btn btn-sm btn-outline-danger" disabled title="Digunakan di paket soal">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data kategori soal</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Pagination Laravel -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $data->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Edit & Hapus (sama seperti sebelumnya) -->
@foreach($data as $key)
    <!-- Modal Edit -->
    <div class="modal fade" id="modal-edit-{{ $key->id }}">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Ubah Data</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form method="POST" action="{{ route('kategorisoal.update', $key->id) }}" id="form-edit-{{ $key->id }}"> 
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Judul Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="judul[]" value="{{ $key->judul }}" required>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="ket[]" rows="5" class="form-control">{{ $key->ket }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger btn-submit-data" idform="{{ $key->id }}">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="modal-hapus-{{ $key->id }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Konfirmasi Hapus</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form method="post" id="formHapus_{{ $key->id }}">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah anda yakin ingin menghapus kategori <strong>{{ $key->judul }}</strong>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger btn-hapus" idform="{{ $key->id }}">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- Modal Tambah -->
<div class="modal fade" id="modal-tambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Kategori</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="{{ route('kategorisoal.store') }}" id="form-tambah">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="judul_add" name="judul_add" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="ket_add" id="ket_add" rows="5" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


@section('footer')
<script src="{{ asset('layout/adminlte3/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/dist/js/adminlte.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Inisialisasi DataTable (hanya styling)
    $('#tabledata').DataTable({
        "paging": false,
        "info": false,
        "searching": false,
        "ordering": true,
        "responsive": true,
        "language": { "emptyTable": "Tidak ada data yang ditampilkan" }
    });

    // Reload halaman dengan mempertahankan search & page
    function reloadTable() {
        const url = new URL(window.location.href);
        window.location.href = url.toString();
        // atau paling simpel: window.location.reload();
    }

    /* ======================== TAMBAH ======================== */
    $('#form-tambah').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: () => {
                $(this).find('button[type="submit"]').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');
            },
            success: function(res) {
                if (res.status === true) {
                    $('#modal-tambah').modal('hide');
                    $('#form-tambah')[0].reset();
                    Swal.fire('Sukses!', res.message || 'Kategori berhasil ditambahkan', 'success');
                    reloadTable();
                } else {
                    Swal.fire('Gagal', res.message || 'Terjadi kesalahan', 'error');
                }
            },
            error: function(xhr) {
                let msg = 'Terjadi kesalahan server';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                Swal.fire('Error!', msg, 'error');
            },
            complete: () => {
                $('#form-tambah').find('button[type="submit"]').prop('disabled', false).html('Simpan');
            }
        });
    });

    /* ======================== EDIT ======================== */
    // Tombol "Simpan" di modal edit punya class btn-submit-data
    $(document).on('click', '.btn-submit-data', function(e) {
        e.preventDefault();
        const btn     = $(this);
        const form    = btn.closest('form');
        const modalId = form.closest('.modal').attr('id'); // modal-edit-XX
        const id      = modalId.split('-')[2];

        const formData = new FormData(form[0]);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',                       // tetap POST
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: () => {
                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memperbarui...');
            },
            success: function(res) {
                if (res.status === true) {
                    $('#' + modalId).modal('hide');
                    Swal.fire('Sukses!', res.message || 'Kategori berhasil diubah', 'success');
                    reloadTable();
                } else {
                    Swal.fire('Gagal', res.message || 'Gagal mengubah data', 'error');
                }
            },
            error: function(xhr) {
                let msg = 'Terjadi kesalahan server';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                Swal.fire('Error!', msg, 'error');
            },
            complete: () => {
                btn.prop('disabled', false).html('Simpan');
            }
        });
    });

    /* ======================== HAPUS ======================== */
    $(document).on('click', '.btn-hapus', function(e) {
        e.preventDefault();

        const btn       = $(this);
        const form      = btn.closest('form');
        const modal     = btn.closest('.modal');
        const modalId   = modal.attr('id');           // modal-hapus-XX
        const id        = btn.attr('idform');         // dari attribute idform
        const judul     = modal.find('strong').text();

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: `Kategori "${judul}" akan dihapus permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("hapuskategorisoal") }}/' + id,   // route destroy kamu
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'POST'
                    },
                    beforeSend: () => {
                        Swal.fire({ title: 'Menghapus...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    },
                    success: function(res) {
                        Swal.close();
                        if (res.status === true) {
                            modal.modal('hide');
                            Swal.fire('Terhapus!', res.message || 'Kategori berhasil dihapus', 'success');
                            reloadTable();
                        } else {
                            Swal.fire('Gagal', res.message || 'Tidak dapat menghapus', 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        let msg = 'Gagal menghapus';
                        if (xhr.status === 419) msg = 'Token CSRF expired, refresh halaman';
                        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        Swal.fire('Error!', msg, 'error');
                    }
                });
            }
        });
    });

    // Tooltip init
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@endsection