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
  <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('contentheader')
<h1 class="m-0">Activity Log</h1>
@endsection

@section('contentheadermenu')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item active">Activity Log</li>
</ol>
@endsection

@section('content')
<section class="content">
  <div class="container-fluid">

    <div class="card">

      <!-- HEADER -->
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">User Activity Log</h3>

        <div class="d-flex" style="gap:10px;">
          <input type="text" id="searchLog" class="form-control form-control-sm" placeholder="Search...">

          <select id="sortLog" class="form-control form-control-sm">
            <option value="desc">Terbaru</option>
            <option value="asc">Terlama</option>
          </select>

          <button class="btn btn-danger btn-sm" onclick="clearLogs()">Clear</button>
        </div>
      </div>

      <!-- TABLE -->
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
          <thead>
            <tr>
              <th style="width:180px">Tanggal</th>
              <th>User</th>
              <th>Activity</th>
              <th>Description</th>
              <th>IP</th>
            </tr>
          </thead>
          <tbody id="activityTable"></tbody>
        </table>
      </div>

      <!-- PAGINATION -->
      <div class="card-footer clearfix">
        <ul class="pagination pagination-sm m-0 float-right" id="pagination"></ul>
      </div>

    </div>

  </div>
</section>
@endsection

@section('footer')
<script src="{{ asset('layout/adminlte3/plugins/jquery/jquery.min.js') }}"></script>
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
let currentPage = 1;
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
// LOAD DATA
function loadActivity(page = 1) {

    currentPage = page;

    $('#activityTable').html('<tr><td colspan="5">Loading...</td></tr>');

    $.get('/activity-log/data', {
        search: $('#searchLog').val(),
        sort: $('#sortLog').val(),
        page: page
    }, function(res) {

        let html = '';

        res.data.forEach(item => {

            let tanggal = '-';

            if (item.created_at) {
                const date = new Date(item.created_at);
                tanggal = date.toLocaleString('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit'
                });
            }

            html += `
                <tr>
                    <td>${tanggal}</td>
                    <td>${item.user_name ?? '-'}</td>
                    <td><span class="badge badge-info">${item.activity}</span></td>
                    <td>${item.description ?? '-'}</td>
                    <td>${item.ip_address ?? '-'}</td>
                </tr>
            `;
        });

        $('#activityTable').html(html);

        // ===== PAGINATION =====
        let pag = '';

        // PREV
        pag += `
        <li class="page-item ${res.prev_page_url ? '' : 'disabled'}">
            <a class="page-link" href="#" onclick="${res.prev_page_url ? `loadActivity(${res.current_page - 1})` : 'return false'}">
                &laquo;
            </a>
        </li>
        `;

        // NUMBER
        res.links.forEach(link => {

            if (link.label.includes('Previous') || link.label.includes('Next')) return;

            pag += `
                <li class="page-item ${link.active ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="loadActivity(${link.label})">
                        ${link.label}
                    </a>
                </li>
            `;
        });

        // NEXT
        pag += `
        <li class="page-item ${res.next_page_url ? '' : 'disabled'}">
            <a class="page-link" href="#" onclick="${res.next_page_url ? `loadActivity(${res.current_page + 1})` : 'return false'}">
                &raquo;
            </a>
        </li>
        `;

        $('#pagination').html(pag);
    });
}

// SEARCH
$('#searchLog').on('keyup', function(){
    loadActivity(1);
});

// SORT
$('#sortLog').on('change', function(){
    loadActivity(1);
});

// CLEAR LOG
function clearLogs(){
    if(confirm('Yakin hapus semua log?')){
        $.ajax({
            url: '/activity-log/clear',
            type: 'DELETE',
            success: function(){
                loadActivity(1);
            }
        });
    }
}

// AUTO LOAD
loadActivity();
</script>
@endsection