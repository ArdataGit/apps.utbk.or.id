@extends('layouts.Skydash')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="cardx card-border w-100">
                <div class="card-bodyx">

                    <!-- BREADCRUMB -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ url('home') }}"><i class="fas fa-home"></i></a>
                            </li>
                            <li class="breadcrumb-item active">Activity Saya</li>
                        </ol>
                    </nav>

                    <!-- TITLE -->
                    <h3 class="font-weight-bold mb-3"><b>Activity Log Saya</b></h3>

                    <!-- SEARCH & SORT -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input id="searchInput" type="text" class="form-control" placeholder="Cari aktivitas...">
                        </div>
                        <div class="col-md-3">
                            <select id="sortLog" class="form-control">
                                <option value="desc">Terbaru</option>
                                <option value="asc">Terlama</option>
                            </select>
                        </div>
                        <div class="col-md-3 text-right">
                            <button class="btn btn-danger btn-sm" onclick="clearLogs()">
                                Hapus Activity Saya
                            </button>
                        </div>
                    </div>

                    <!-- TABLE -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="170">Tanggal</th>
                                    <th>Aktivitas</th>
                                    <th>Detail</th>
                                    <th>IP</th>
                                </tr>
                            </thead>
                            <tbody id="activityTable">
                                <tr><td colspan="4">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- PAGINATION -->
                    <div class="mt-3">
                        <ul class="pagination justify-content-end" id="pagination"></ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer')
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let currentPage = 1;

// LOAD DATA
function loadActivity(page = 1) {

    currentPage = page;

    $('#activityTable').html('<tr><td colspan="4">Loading...</td></tr>');

    $.get('/my-activity/data', {
        search: $('#searchInput').val(),
        sort: $('#sortLog').val(),
        page: page
    }, function(res) {

        let html = '';

        if (res.data.length === 0) {
            html = `<tr><td colspan="4">Tidak ada aktivitas</td></tr>`;
        } else {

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

                // BADGE COLOR
                let badge = 'badge-secondary';
                if(item.activity.includes('Login')) badge = 'badge-success';
                if(item.activity.includes('Hapus')) badge = 'badge-danger';
                if(item.activity.includes('Update')) badge = 'badge-warning';
                if(item.activity.includes('ujian')) badge = 'badge-info';

                html += `
                    <tr>
                        <td>${tanggal}</td>
                        <td><span class="badge ${badge}">${item.activity}</span></td>
                        <td>${item.description ?? '-'}</td>
                        <td>${item.ip_address ?? '-'}</td>
                    </tr>
                `;
            });
        }

        $('#activityTable').html(html);

        // PAGINATION
        let pag = '';

        pag += `
        <li class="page-item ${res.prev_page_url ? '' : 'disabled'}">
            <a class="page-link" href="#" onclick="${res.prev_page_url ? `loadActivity(${res.current_page - 1})` : 'return false'}">
                &laquo;
            </a>
        </li>
        `;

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
$('#searchInput').on('keyup', function(){
    loadActivity(1);
});

// SORT
$('#sortLog').on('change', function(){
    loadActivity(1);
});

// CLEAR
function clearLogs(){
    Swal.fire({
        title: 'Yakin?',
        text: 'Semua aktivitas Anda akan dihapus!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
    }).then((result) => {
        if (result.isConfirmed) {

            $.ajax({
                url: '/user/clearactivity',
                type: 'DELETE',
                success: function(){
                    loadActivity(1);
                    Swal.fire('Berhasil', 'Activity berhasil dihapus', 'success');
                }
            });

        }
    });
}

// INIT
loadActivity();
</script>
@endsection