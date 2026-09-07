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
<h1 class="m-0">Master Ticket</h1>
@endsection

@section('content')
<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-12">

<div class="card">
<div class="card-body">

<table id="tabledata" class="table table-bordered table-striped">
<thead>
<tr>
    <th width="4%">No</th>
    <th>Judul</th>
    <th>User</th>
    <th>Jenis</th>
  <th>Foto</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th width="18%" class="text-center">Aksi</th>
</tr>
</thead>
<tbody>
@foreach($tickets as $row)
<tr>
    <td class="text-center">{{ $loop->iteration }}</td>

    <td>
        <strong>{{ $row->judul }}</strong><br>
        <small class="text-muted">{{ Str::limit($row->pesan, 60) }}</small>
    </td>

    <td>{{ $row->user->name ?? '-' }}</td>

    <td>
        <span class="badge badge-info">{{ ucfirst($row->jenis) }}</span>
    </td>

                                            <!-- FOTO -->
                                            <td class="text-center">
                                                <img src="{{ $row->foto ? asset($row->foto) : asset('image/default-avatar.png') }}"
                                                     class="img-circle elevation-2"
                                                     style="width:45px; height:45px; object-fit:cover;">
                                            </td>

    <td>
        @if($row->status == 'open')
            <span class="badge badge-danger">Open</span>
        @elseif($row->status == 'progress')
            <span class="badge badge-warning">Progress</span>
        @elseif($row->status == 'resolved')
            <span class="badge badge-success">Resolved</span>
        @else
            <span class="badge badge-secondary">Closed</span>
        @endif
    </td>

    <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>

    <td class="text-center">
        <button
            class="btn btn-sm btn-outline-primary btn-respon"
            data-toggle="modal"
            data-target="#modal-respon"
            data-id="{{ $row->id }}"
            data-judul="{{ $row->judul }}"
            data-pesan="{{ e($row->pesan) }}"
            data-response="{{ e($row->response) }}"
            data-status="{{ $row->status }}"
        >
            <i class="fas fa-reply"></i>
        </button>

        <form action="{{ route('admin.ticket.destroy', $row->id) }}"
              method="POST"
              class="d-inline"
              onsubmit="return confirm('Hapus ticket ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">
                <i class="far fa-trash-alt"></i>
            </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>

</div>
</div>

</div>
</div>
</div>
</section>

{{-- ================= MODAL RESPON ================= --}}
<div class="modal fade" id="modal-respon">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<form method="POST" id="form-respon">
@csrf

<div class="modal-header">
<h4 class="modal-title">Respon Ticket</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

<div class="form-group">
<label>Judul</label>
<input type="text" class="form-control" id="modal-judul" readonly>
</div>

<div class="form-group">
<label>Pesan User</label>
<textarea class="form-control" rows="4" id="modal-pesan" readonly></textarea>
</div>

<div class="form-group">
<label>Respon *</label>
<textarea name="response" id="modal-response" rows="4" class="form-control" required></textarea>
</div>

<div class="form-group">
<label>Status *</label>
<select name="status" id="modal-status" class="form-control" required>
    <option value="progress">Progress</option>
    <option value="resolved">Resolved</option>
    <option value="closed">Closed</option>
</select>
</div>

</div>

<div class="modal-footer justify-content-between">
<button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
<button type="submit" class="btn btn-primary">Simpan Respon</button>
</div>

</form>
</div>
</div>
</div>
@endsection

@section('footer')

  <!-- Custom Input File -->
  <script src="{{ asset('layout/adminlte3/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
  <!-- jQuery -->
  <script src="{{ asset('layout/adminlte3/plugins/jquery/jquery.min.js') }}"></script>
  <!-- Bootstrap 4 -->
  <script src="{{ asset('layout/adminlte3/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <!-- jquery-validation -->
  <script src="{{ asset('layout/adminlte3/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/jquery-validation/additional-methods.min.js') }}"></script>
  <!-- Loading Overlay -->
  <script src='https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.6/dist/loadingoverlay.min.js'></script>
  <!-- SweetAlert2 -->
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables & Plugins -->
  <script src="{{ asset('layout/adminlte3/plugins/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/jszip/jszip.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/pdfmake/pdfmake.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/pdfmake/vfs_fonts.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
  <!-- AdminLTE App -->
  <script src="{{ asset('layout/adminlte3/dist/js/adminlte.min.js') }}"></script>
<script>
$(function () {

    $('#tabledata').DataTable({
        paging: false,
        searching: false,
        info: false,
        responsive: true,
        autoWidth: false,
        columnDefs: [
            { orderable: false, targets: [6] }
        ]
    });

    $('#tabledata_wrapper').contents().unwrap();

    $('.btn-respon').on('click', function () {
        const id       = $(this).data('id');
        const judul    = $(this).data('judul');
        const pesan    = $(this).data('pesan');
        const response = $(this).data('response');
        const status   = $(this).data('status');

        $('#modal-judul').val(judul);
        $('#modal-pesan').val(pesan);
        $('#modal-response').val(response ?? '');
        $('#modal-status').val(status === 'open' ? 'progress' : status);

        $('#form-respon').attr(
            'action',
            "{{ url('/ticket') }}/" + id + "/respond"
        );
    });

});
</script>
@endsection
