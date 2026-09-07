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
  <h1 class="m-0">{{$judul}}</h1>
@endsection

@section('contentheadermenu')
  <ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item active">{{$judul}}</li>
  </ol>
@endsection

@section('content')
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <ul class="nav nav-tabs" id="affiliateTabs" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active" id="daftar-tab" data-toggle="tab" href="#daftar" role="tab">Daftar Affiliate</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" id="riwayat-tab" data-toggle="tab" href="#riwayat" role="tab">Riwayat Pencairan</a>
                </li>
              </ul>
            </div>

            <div class="card-body">
              <div class="tab-content" id="affiliateTabContent">

                <!-- TAB DAFTAR AFFILIATE -->
                <div class="tab-pane fade show active" id="daftar" role="tabpanel">
                  @if($submenu=="subaffiliate" && Auth::user()->user_level=='1')
                  @else
                  <div class="row mb-3">
                    <div class="col-3">
                      <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#modal-generate">
                        <i class="fa fa-magic" aria-hidden="true"></i> Generate Semua Kode
                      </button>
                    </div>
                    <div class="col-1">
                      <input type="date" class="form-control" id="filter_start_date" name="filter_start_date" value="{{ request('filter_start_date') }}">
                    </div>
                    <div class="col-1">
                      <input type="date" class="form-control" id="filter_end_date" name="filter_end_date" value="{{ request('filter_end_date') }}">
                    </div>
                    <div class="col-2">
                      <select class="form-control" id="filter_status" name="filter_status" onchange="applyFilter()">
                        <option value="" {{ request('filter_status') == '' ? 'selected' : '' }}>Semua Status</option>
                        <option value="active" {{ request('filter_status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('filter_status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                      </select>
                    </div>
                    <div class="col-1">
                      <button type="button" class="btn btn-info" onclick="applyFilter()">Filter</button>
                    </div>
                    <div class="col-4">
                      <form method="get" action="{{ route('affiliate.index') }}" class="form-horizontal">
                        <div class="input-group">
                          <input name="caridata" type="text" class="form-control" placeholder="Cari Affiliate" value="{{ app('request')->input('caridata') }}">
                          <button type="submit" class="btn btn-info">Cari</button>
                          <a href="{{ route('affiliate.index') }}" class="btn btn-warning">Reset</a>
                        </div>
                      </form>
                    </div>
                  </div>
                  @endif

                  @if(count($data)>0)
                  <table id="tabledata" class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Nama User</th>
                        <th>Kode Affiliate</th>
                        <th>Link Affiliate</th>
                        <th>Saldo</th>
                        <th>Sudah Dicairkan</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($data as $key)
                      <tr>
                        <td width="1%">{{$loop->iteration + ($data->currentPage() - 1) * $data->perPage() }}</td>
                        <td width="20%">{{$key->name}}</td>
                        <td width="15%">{{$key->affiliate_code}}</td>
                        <td width="25%">{{$key->affiliate_link}}</td>
                        <td width="10%">{{ number_format($key->affiliate_balance ?? 0, 0, ',', '.') }} IDR</td>
                        <td width="10%">{{ number_format($key->total_withdrawn ?? 0, 0, ',', '.') }} IDR</td>
                        <td width="19%" style="text-align:right">
                          <div class="btn-group">
                            <span data-toggle="tooltip" data-placement="left" title="History Komisi">
                              <button type="button" data-toggle="modal" data-target="#modal-history" data-user-id="{{$key->id}}" class="btn btn-sm btn-outline-info load-history"><i class="fas fa-history"></i></button>
                            </span>
                            @if(($key->affiliate_balance ?? 0) > 0)
                            <span data-toggle="tooltip" data-placement="left" title="Lihat Pengajuan Pencairan">
                              <button data-toggle="modal" data-target="#modal-withdrawals" data-user-id="{{$key->id}}" type="button" class="btn btn-sm btn-outline-success load-withdrawals"><i class="fas fa-money-bill-wave"></i></button>
                            </span>
                            @endif
                          </div>
                        </td>
                      </tr>
                      @endforeach
                    </tbody>
                  </table>
                  {{ $data->links() }}
                  @else
                  <br>
                  <center>Belum Ada Affiliate</center>
                  @endif
                </div>

                <!-- TAB RIWAYAT PENCAIRAN -->
                <div class="tab-pane fade" id="riwayat" role="tabpanel">
                  <div id="history-withdrawal-loading" class="text-center py-5">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p>Memuat riwayat pencairan...</p>
                  </div>
                  <div id="history-withdrawal-content" style="display: none;">
                    <table id="table-history-withdrawal" class="table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>User</th>
                          <th>Jumlah (Rp)</th>
                          <th>Tanggal Ajukan</th>
                          <th>Tanggal Diproses</th>
                          <th>Status</th>
                          <th>Tujuan</th>
                          <th>Catatan</th>
                          <th>Admin</th>
                        </tr>
                      </thead>
                      <tbody>
                        <!-- Data diisi via AJAX -->
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MODALS -->

  @foreach($data as $key)
  <!-- Modal Edit -->
  <div class="modal fade" id="modal-edit-{{$key->id}}">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Ubah Data Affiliate</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="post" id="formData_{{$key->id}}" class="form-horizontal">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label for="name_{{$key->id}}">Nama Lengkap<span class="bintang">*</span></label>
              <input type="text" class="form-control" id="name_{{$key->id}}" name="name[]" placeholder="Nama Lengkap" value="{{$key->name}}">
            </div>
            <div class="form-group">
              <label for="affiliate_code_{{$key->id}}">Kode Affiliate<span class="bintang">*</span></label>
              <input type="text" class="form-control" id="affiliate_code_{{$key->id}}" name="affiliate_code[]" placeholder="Kode Affiliate" value="{{$key->affiliate_code}}">
            </div>
            <div class="form-group">
              <label for="affiliate_link_{{$key->id}}">Link Affiliate<span class="bintang">*</span></label>
              <input type="url" class="form-control" id="affiliate_link_{{$key->id}}" name="affiliate_link[]" placeholder="Link Affiliate" value="{{$key->affiliate_link}}">
            </div>
            <div class="form-group">
              <label for="no_wa_{{$key->id}}">Nomor Whatsapp<span class="bintang">*</span></label>
              <input type="text" class="form-control int" id="no_wa_{{$key->id}}" name="no_wa[]" placeholder="Nomor Whatsapp" value="{{$key->no_wa}}">
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            <label class="ket-bintang">Bertanda <span class="bintang">*</span> Wajib diisi</label>
            <button type="submit" class="btn btn-danger btn-submit-data" idform="{{$key->id}}">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Hapus -->
  <div class="modal fade" id="modal-hapus-{{$key->id}}">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Konfirmasi</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="post" id="formHapus_{{$key->id}}" class="form-horizontal">
          @csrf
          <div class="modal-body">
            <h6>Apakah anda ingin menghapus affiliate {{$key->name}}?</h6>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-danger btn-hapus" idform="{{$key->id}}">Hapus</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endforeach

  <!-- Modal History Komisi -->
  <div class="modal fade" id="modal-history">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">History Komisi Affiliate</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div id="history-loading" class="text-center py-3">
            <i class="fas fa-spinner fa-spin"></i> Memuat data...
          </div>
          <div id="history-content" style="display: none;">
            <div class="table-responsive">
              <table class="table table-striped" id="table-history">
                <thead>
                  <tr>
                    <th>ID Transaksi</th>
                    <th>Merchant Order ID</th>
                    <th>Harga Transaksi (Rp)</th>
                    <th>Komisi (Rp)</th>
                    <th>Status Transaksi</th>
                    <th>Tanggal Transaksi</th>
                    <th>Channel</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Pengajuan Pencairan -->
  <div class="modal fade" id="modal-withdrawals">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Pengajuan Pencairan Komisi</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div id="withdrawals-loading" class="text-center py-3">
            <i class="fas fa-spinner fa-spin"></i> Memuat data...
          </div>
          <div id="withdrawals-content" style="display: none;">
            <div class="table-responsive">
              <table class="table table-striped" id="table-withdrawals">
                <thead>
                  <tr>
                    <th>ID Pengajuan</th>
                    <th>User</th>
                    <th>Jumlah (Rp)</th>
                    <th>Tanggal Ajukan</th>
                    <th>Status</th>
                    <th>Tujuan Penarikan</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah -->
  <div class="modal fade" id="modal-tambah">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Tambah Affiliate</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form method="post" id="_formData" class="form-horizontal">
          @csrf
          <div class="modal-body">
            <div class="form-group">
              <label for="name_add">Nama Lengkap<span class="bintang">*</span></label>
              <input type="text" class="form-control" id="name_add" name="name_add" placeholder="Nama Lengkap">
            </div>
            <div class="form-group">
              <label for="email_add">Email<span class="bintang">*</span></label>
              <input type="email" class="form-control" id="email_add" name="email_add" placeholder="Email">
            </div>
            <div class="form-group">
              <label for="affiliate_code_add">Kode Affiliate<span class="bintang">*</span></label>
              <input type="text" class="form-control" id="affiliate_code_add" name="affiliate_code_add" placeholder="Kode Affiliate (unik)">
            </div>
            <div class="form-group">
              <label for="affiliate_link_add">Link Affiliate<span class="bintang">*</span></label>
              <input type="url" class="form-control" id="affiliate_link_add" name="affiliate_link_add" placeholder="Link Affiliate">
            </div>
            <div class="form-group">
              <label for="no_wa_add">Nomor Whatsapp<span class="bintang">*</span></label>
              <input type="text" class="form-control int" id="no_wa_add" name="no_wa_add" placeholder="Nomor Whatsapp">
            </div>
            <br>
            <div class="form-group">
              <label for="provinsi_add">Password<span class="bintang">*</span> sama dengan email</label>
            </div>
          </div>
          <div class="modal-footer justify-content-between">
            <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
            <label class="ket-bintang">Bertanda <span class="bintang">*</span> Wajib diisi</label>
            <button type="submit" class="btn btn-danger">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Generate All -->
  <div class="modal fade" id="modal-generate">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Konfirmasi Generate</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <h6>Apakah Anda yakin ingin generate kode affiliate untuk semua user yang belum punya?</h6>
          <p>Ini akan membuat kode unik dan link untuk mereka.</p>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary btn-generate-all">Ya, Generate</button>
        </div>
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
    $(document).ready(function(){
      // Input hanya angka
      $(".int").on('input paste', function () {
        hanyaAngka(this);
      });
      bsCustomFileInput.init();

      // Load Riwayat Pencairan saat tab dibuka
      $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        if ($(e.target).attr('href') === '#riwayat') {
          loadWithdrawalHistory();
        }
      });

      // Jika URL mengandung #riwayat
      if (window.location.hash === '#riwayat') {
        $('#riwayat-tab').tab('show');
        loadWithdrawalHistory();
      }

      // Generate All
      $(document).on('click', '.btn-generate-all', function () {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
          url: "{{ route('affiliate.generateAll') }}",
          type: 'POST',
          dataType: "JSON",
          beforeSend: function () { $.LoadingOverlay("show"); },
          success: function (response) {
            Swal.fire({ html: response.message, icon: response.status ? 'success' : 'error', showConfirmButton: !response.status });
            if (response.status) reload(2000);
          },
          error: function () { alert('Error!!!'); },
          complete: function () { $.LoadingOverlay("hide"); }
        });
      });

      // Load History Komisi
      $(document).on('click', '.load-history', function () {
        var userId = $(this).data('user-id');
        var url = "{{ url('affiliate/histories') }}/" + userId;
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
          url: url,
          type: 'GET',
          dataType: "JSON",
          beforeSend: function () {
            $('#history-loading').show();
            $('#history-content').hide();
          },
          success: function (response) {
            var tbody = $('#table-history tbody');
            tbody.empty();
            if (response.length > 0) {
              $.each(response, function(i, item) {
                var statusBadge = item.status == 0 ? '<span class="badge badge-secondary">Pending</span>' :
                                 item.status == 1 ? '<span class="badge badge-success">Success</span>' :
                                 item.status == 2 ? '<span class="badge badge-danger">Failed</span>' :
                                 '<span class="badge badge-warning">Expired</span>';
                var row = `<tr>
                  <td>${item.id}</td>
                  <td>${item.merchant_order_id}</td>
                  <td>Rp ${parseFloat(item.harga).toLocaleString('id-ID')}</td>
                  <td>Rp ${parseFloat(item.komisi).toLocaleString('id-ID')}</td>
                  <td>${statusBadge}</td>
                  <td>${new Date(item.created_at).toLocaleDateString('id-ID')}</td>
                  <td>${item.channel || '-'}</td>
                </tr>`;
                tbody.append(row);
              });
            } else {
              tbody.html('<tr><td colspan="7" class="text-center">Belum ada transaksi komisi.</td></tr>');
            }
            $('#history-loading').hide();
            $('#history-content').show();
          },
          error: function () { alert('Error loading data!'); }
        });
      });

      // Load Pengajuan Pencairan
      $(document).on('click', '.load-withdrawals', function () {
        var userId = $(this).data('user-id');
        var url = "{{ url('affiliate/withdrawals') }}/" + userId;
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
          url: url,
          type: 'GET',
          dataType: "JSON",
          beforeSend: function () {
            $('#withdrawals-loading').show();
            $('#withdrawals-content').hide();
          },
          success: function (response) {
            var tbody = $('#table-withdrawals tbody');
            tbody.empty();
            if (response.length > 0) {
              $.each(response, function(i, item) {
                var statusBadge = item.status === 'pending' ? '<span class="badge badge-warning">Pending</span>' :
                                 item.status === 'approved' ? '<span class="badge badge-success">Approved</span>' :
                                 '<span class="badge badge-danger">Rejected</span>';
                var row = `<tr>
                  <td>${item.id}</td>
                  <td>${item.user.name}</td>
                  <td>Rp ${parseFloat(item.amount).toLocaleString('id-ID')}</td>
                  <td>${new Date(item.created_at).toLocaleDateString('id-ID')}</td>
                  <td>${statusBadge}</td>
                  <td>${item.payout_destination || '-'}</td>
                  <td>${item.notes || '-'}</td>
                  <td>
                    ${item.status === 'pending' ? 
                      `<button class="btn btn-sm btn-success approve-btn" data-id="${item.id}">Approve</button> 
                       <button class="btn btn-sm btn-danger reject-btn" data-id="${item.id}" data-toggle="modal" data-target="#modal-reject-${item.id}">Reject</button>` 
                      : 'Tidak dapat diubah'}
                  </td>
                </tr>`;
                tbody.append(row);

                if (item.status === 'pending') {
                  var rejectModal = `
                    <div class="modal fade" id="modal-reject-${item.id}">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h4 class="modal-title">Tolak Pengajuan #${item.id}</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                          </div>
                          <form id="form-reject-${item.id}">
                            @csrf
                            <input type="hidden" name="id" value="${item.id}">
                            <div class="modal-body">
                              <div class="form-group">
                                <label for="reject-notes-${item.id}">Alasan Penolakan</label>
                                <textarea class="form-control" id="reject-notes-${item.id}" name="notes" rows="3" placeholder="Masukkan alasan..."></textarea>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                              <button type="submit" class="btn btn-danger">Tolak</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>`;
                  $('body').append(rejectModal);
                }
              });
            } else {
              tbody.html('<tr><td colspan="8" class="text-center">Belum ada pengajuan pencairan.</td></tr>');
            }
            $('#withdrawals-loading').hide();
            $('#withdrawals-content').show();
          },
          error: function () { alert('Error loading data!'); }
        });
      });

      // Approve
      $(document).on('click', '.approve-btn', function () {
        if (!confirm('Yakin approve pengajuan ini?')) return;
        var id = $(this).data('id');
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
          url: "{{ url('affiliate/withdraw/approve') }}/" + id,
          type: 'POST',
          dataType: "JSON",
          beforeSend: function () { $.LoadingOverlay("show"); },
          success: function (r) {
            Swal.fire({ html: r.message, icon: r.status ? 'success' : 'error', showConfirmButton: !r.status });
            if (r.status) reload(1000);
          },
          error: function () { alert('Error!!!'); },
          complete: function () { $.LoadingOverlay("hide"); }
        });
      });

      // Reject
      $(document).on('submit', '[id^="form-reject-"]', function (e) {
        e.preventDefault();
        var id = $(this).find('input[name="id"]').val();
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
          url: "{{ url('affiliate/withdraw/reject') }}/" + id,
          type: 'POST',
          data: $(this).serialize(),
          dataType: "JSON",
          beforeSend: function () { $.LoadingOverlay("show"); },
          success: function (r) {
            Swal.fire({ html: r.message, icon: r.status ? 'success' : 'error', showConfirmButton: !r.status });
            if (r.status) { $('#modal-reject-' + id).modal('hide'); reload(1000); }
          },
          error: function () { alert('Error!!!'); },
          complete: function () { $.LoadingOverlay("hide"); }
        });
      });

      // Hapus
      $(document).on('click', '.btn-hapus', function () {
        let id = $(this).attr('idform');
        var formData = new FormData($('#formHapus_' + id)[0]);
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        $.ajax({
          url: "{{ route('affiliate.destroy', '') }}/" + id,
          type: 'POST',
          data: formData,
          contentType: false,
          processData: false,
          dataType: "JSON",
          beforeSend: function () { $.LoadingOverlay("show"); },
          success: function (r) {
            Swal.fire({ html: r.message, icon: r.status ? 'success' : 'error', showConfirmButton: !r.status });
            if (r.status) reload(1000);
          },
          error: function () { alert('Error!!!'); },
          complete: function () { $.LoadingOverlay("hide"); }
        });
      });

      // Edit
      $(document).on('click', '.btn-submit-data', function () {
        let id = $(this).attr('idform');
        $('#formData_'+id).validate({
          rules: { 'name[]': 'required', 'affiliate_code[]': 'required', 'affiliate_link[]': { required: true, url: true }, 'no_wa[]': 'required' },
          messages: { 'name[]': "Nama wajib diisi", 'affiliate_code[]': "Kode wajib diisi", 'affiliate_link[]': { required: "Link wajib diisi", url: "URL tidak valid" }, 'no_wa[]': "WA wajib diisi" },
          errorElement: 'span',
          errorPlacement: (error, el) => el.closest('.form-group').append(error),
          highlight: el => $(el).addClass('is-invalid'),
          unhighlight: el => $(el).removeClass('is-invalid'),
          submitHandler: function () {
            var formData = new FormData($('#formData_'+id)[0]);
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            $.ajax({
              url: "{{ route('affiliate.update', '') }}/" + id,
              type: 'POST',
              data: formData,
              contentType: false,
              processData: false,
              dataType: "JSON",
              beforeSend: function () { $.LoadingOverlay("show"); },
              success: function (r) {
                Swal.fire({ html: r.message, icon: r.status ? 'success' : 'error', showConfirmButton: !r.status });
                if (r.status) reload(1000);
              },
              error: function () { alert('Error!!!'); },
              complete: function () { $.LoadingOverlay("hide"); }
            });
          }
        });
      });

      // Tambah
      $('#_formData').validate({
        rules: { name_add: 'required', email_add: { required: true, email: true }, affiliate_code_add: 'required', affiliate_link_add: { required: true, url: true }, no_wa_add: 'required' },
        messages: { name_add: "Nama wajib diisi", email_add: { required: "Email wajib diisi", email: "Email tidak valid" }, affiliate_code_add: "Kode wajib diisi", affiliate_link_add: { required: "Link wajib diisi", url: "URL tidak valid" }, no_wa_add: "WA wajib diisi" },
        errorElement: 'span',
        errorPlacement: (error, el) => el.closest('.form-group').append(error),
        highlight: el => $(el).addClass('is-invalid'),
        unhighlight: el => $(el).removeClass('is-invalid'),
        submitHandler: function () {
          var formData = new FormData($('#_formData')[0]);
          $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
          $.ajax({
            url: "{{ route('affiliate.store') }}",
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            beforeSend: function () { $.LoadingOverlay("show"); },
            success: function (r) {
              Swal.fire({ html: r.message, icon: r.status ? 'success' : 'error', showConfirmButton: !r.status });
              if (r.status) reload(1000);
            },
            error: function () { alert('Error!!!'); },
            complete: function () { $.LoadingOverlay("hide"); }
          });
        }
      });
    });

    function applyFilter() {
      var status = $('#filter_status').val();
      var start = $('#filter_start_date').val();
      var end = $('#filter_end_date').val();
      var search = "{{ request('caridata') }}";
      var url = "{{ route('affiliate.index') }}?filter_status=" + status;
      if (start) url += "&filter_start_date=" + start;
      if (end) url += "&filter_end_date=" + end;
      if (search) url += "&caridata=" + encodeURIComponent(search);
      window.location.href = url;
    }

    function loadWithdrawalHistory() {
  if ($('#history-withdrawal-content').is(':visible')) return;

  $.ajax({
    url: "{{ route('historyWithdrawals') }}",
    type: 'GET',
    dataType: 'JSON',
    beforeSend: function () {
      $('#history-withdrawal-loading').show();
      $('#history-withdrawal-content').hide();
    },
    success: function (response) {
      var tbody = $('#table-history-withdrawal tbody');
      tbody.empty();

      // Pastikan data ada di response.data
      if (response.status && response.data && response.data.length > 0) {
        $.each(response.data, function(i, item) {
          // Status Badge
          var statusBadge = '';
          if (item.status === 'approved') {
            statusBadge = '<span class="badge badge-success">Approved</span>';
          } else if (item.status === 'rejected') {
            statusBadge = '<span class="badge badge-danger">Rejected</span>';
          } else {
            statusBadge = '<span class="badge badge-warning">Pending</span>';
          }

          // Tanggal Diproses
          var processedAt = item.processed_at 
            ? new Date(item.processed_at).toLocaleDateString('id-ID') 
            : '-';

          // Nama Admin (tidak ada di response, jadi '-')
          var adminName = '-';

          // Format Rupiah
          var amountFormatted = parseFloat(item.amount).toLocaleString('id-ID');

          // Baris tabel
          var row = `
            <tr>
              <td>${item.id}</td>
              <td>${item.user.name}</td>
              <td>Rp ${amountFormatted}</td>
              <td>${new Date(item.created_at).toLocaleDateString('id-ID')}</td>
              <td>${processedAt}</td>
              <td>${statusBadge}</td>
              <td>${item.payout_destination || '-'}</td>
              <td>${item.notes || '-'}</td>
              <td>${adminName}</td>
            </tr>`;
          tbody.append(row);
        });
      } else {
        tbody.html('<tr><td colspan="9" class="text-center">Belum ada riwayat pencairan.</td></tr>');
      }

      $('#history-withdrawal-loading').hide();
      $('#history-withdrawal-content').show();
    },
    error: function () {
      $('#table-history-withdrawal tbody').html(
        '<tr><td colspan="9" class="text-center text-danger">Gagal memuat data.</td></tr>'
      );
      $('#history-withdrawal-loading').hide();
      $('#history-withdrawal-content').show();
    }
  });
}

    function reload(delay = 0) {
      setTimeout(() => location.reload(), delay);
    }

    function hanyaAngka(input) {
      input.value = input.value.replace(/[^0-9]/g, '');
    }
  </script>
@endsection