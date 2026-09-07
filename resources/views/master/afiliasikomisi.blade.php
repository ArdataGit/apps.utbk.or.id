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
              <div class="card-body">
                <div class="row">
                  <div class="col-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#modal-generate">
                      <i class="fa fa-magic" aria-hidden="true"></i> Generate Semua Kode
                    </button>
                  </div>
                  <div class="col-2">
                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modal-mass-commission">
                      <i class="fas fa-users-cog" aria-hidden="true"></i> Update Semua Komisi
                    </button>
                  </div>
                  <!-- <div class="col-1">
                    <input type="date" class="form-control" id="filter_start_date" name="filter_start_date" 
                           value="{{ request('filter_start_date') }}">
                  </div>
                  <div class="col-1">
                    <input type="date" class="form-control" id="filter_end_date" name="filter_end_date" 
                           value="{{ request('filter_end_date') }}">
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
                  </div> -->
                  <div class="col-3">
                    <form method="get" action="{{ route('affiliate.comission') }}" class="form-horizontal">
                      <div class="input-group">
                        <input name="caridata" type="text" class="form-control" placeholder="Cari Affiliate" value="{{ app('request')->input('caridata') }}">
                        <button type="submit" class="btn btn-info">Cari</button>
                        <a href="{{ route('affiliate.comission') }}" class="btn btn-warning">Reset</a>
                      </div>
                    </form>
                  </div>
                </div>

                @if(count($data)>0)
                  <!-- Tabel Data Affiliate Sederhana -->
                  <table id="tabledata" class="table table-striped">
                    <thead>
                      <tr>
                        <th class="text-left">No</th>
                        <th class="text-left">Nama User</th>
                        <th class="text-left">Komisi</th>
                        <th class="text-left" width="15%">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                    @foreach($data as $key)
                    <tr>
                      <td width="1%">{{$loop->iteration + ($data->currentPage() - 1) * $data->perPage()  }}</td>
                      <td width="45%">{{$key->name}}</td>
                      <td width="39%">
                        @php
                          // Asumsi: affiliate_commission adalah rate komisi.
                          // Jika > 100, anggap nominal (Rp), else persen (%).
                          // Sesuaikan logic ini di controller/model jika perlu field type terpisah.
                          $commission = $key->affiliate_commission ?? 0;
                          $isPercent = ($commission <= 100); // Threshold sederhana: <=100 = %, >100 = Rp
                          $displayValue = $isPercent ? $commission . '%' : 'Rp ' . number_format($commission, 0, ',', '.');
                          $label = $isPercent ? 'persen' : 'rupiah';
                        @endphp
                        <strong>{{ $displayValue }}</strong> ({{ $label }})
                      </td>
                      <td style="text-align: right;">
                        <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#modal-edit-commission-{{$key->id}}" title="Edit Komisi">
                          <i class="fas fa-edit"></i>
                        </button>
                      </td>
                    </tr>
                    @endforeach
                    </tbody>
                  </table>
                  <!-- Paginator -->
                  {{ $data->links() }}
                @else
                  <br>
                  <center>Belum Ada Affiliate</center>
                @endif

              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->

    {{-- Modal Konfirmasi Generate --}}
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

    {{-- Modal Update Komisi Semua --}}
    <div class="modal fade" id="modal-mass-commission">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Update Komisi Semua Affiliate</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form method="post" id="form-mass-commission" class="form-horizontal">
            @csrf
            <div class="modal-body">
              {{-- Hidden fields untuk filter current --}}
              <input type="hidden" name="caridata" value="{{ request('caridata') }}">
              <input type="hidden" name="filter_status" value="{{ request('filter_status') }}">
              <input type="hidden" name="filter_start_date" value="{{ request('filter_start_date') }}">
              <input type="hidden" name="filter_end_date" value="{{ request('filter_end_date') }}">
              
              <div class="alert alert-info">
                <small>Update akan diterapkan pada data yang difilter saat ini ({{ $data->total() }} affiliate).</small>
              </div>
              
              <div class="form-group">
                <label for="commission_value_mass">Nilai Komisi <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="commission_value_mass" name="commission_value" step="0.01" min="0" value="" required>
                <small class="form-text text-muted">Masukkan nilai (untuk persen: 0-100, untuk nominal: >100)</small>
              </div>
              <div class="form-group">
                <label for="commission_type_mass">Tipe Komisi <span class="text-danger">*</span></label>
                <select class="form-control" id="commission_type_mass" name="commission_type" required>
                  <option value="">Pilih Tipe</option>
                  <option value="percent">Persen (%)</option>
                  <option value="nominal">Nominal (Rp)</option>
                </select>
              </div>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary btn-mass-update-commission">Update Semua</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- Modal Edit Komisi (per user) --}}
    @foreach($data as $key)
    <div class="modal fade" id="modal-edit-commission-{{$key->id}}">
      <div class="modal-dialog modal-sm">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Edit Komisi - {{$key->name}}</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form method="post" id="form-edit-commission-{{$key->id}}" class="form-horizontal">
            @csrf
            <div class="modal-body">
              {{-- FIX: Kembalikan Crypt::encrypt untuk keamanan --}}
              <input type="hidden" name="user_id" value="{{ Crypt::encrypt($key->id) }}">
              <div class="form-group">
                <label for="commission_value_{{$key->id}}">Nilai Komisi <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="commission_value_{{$key->id}}" name="commission_value" step="0.01" min="0" value="{{ $key->affiliate_commission ?? 0 }}" required>
                <small class="form-text text-muted">Masukkan nilai (untuk persen: 0-100, untuk nominal: >100)</small>
              </div>
              <div class="form-group">
                <label for="commission_type_{{$key->id}}">Tipe Komisi <span class="text-danger">*</span></label>
                <select class="form-control" id="commission_type_{{$key->id}}" name="commission_type" required>
                  <option value="percent" {{ ($key->affiliate_commission ?? 0) <= 100 ? 'selected' : '' }}>Persen (%)</option>
                  <option value="nominal">Nominal (Rp)</option>
                </select>
              </div>
              
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary btn-update-commission" iduser="{{ $key->id }}">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    @endforeach

@endsection

@section('footer')
<!-- jQuery -->
<script src="{{ asset('layout/adminlte3/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('layout/adminlte3/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- jquery-validation -->
<script src="{{ asset('layout/adminlte3/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<!-- Loading Overlay (asumsi sudah ada, jika belum tambah CDN) -->
<script src='https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.6/dist/loadingoverlay.min.js'></script>
<!-- SweetAlert2 -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- DataTables & Plugins -->
<script src="{{ asset('layout/adminlte3/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('layout/adminlte3/dist/js/adminlte.min.js') }}"></script>

<script>
  $(document).ready(function(){
    // Generate All Kode
    $(document).on('click', '.btn-generate-all', function (e) {
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });
      $.ajax({
          url: "{{ route('affiliate.generateAll') }}",
          type: 'POST',
          dataType: "JSON",
          beforeSend: function () {
              $.LoadingOverlay("show");
          },
          success: function (response) {
              if (response.status == true) {
                Swal.fire({
                    html: response.message,
                    icon: 'success',
                    showConfirmButton: false
                  });
                  reload(2000); // Reload setelah 2 detik untuk lihat update
              } else {
                Swal.fire({
                    html: response.message,
                    icon: 'error',
                    confirmButtonText: 'Ok'
                });
              }
          },
          error: function () {
              alert('Error!!!');
          },
          complete: function () {
              $.LoadingOverlay("hide");
          }
      });
    });

    // Mass Update Komisi
    $(document).on('click', '.btn-mass-update-commission', function (e) {
      $('#form-mass-commission').validate({
          rules: {
            'commission_value': {
              required: true,
              min: 0
            },
            'commission_type': {
              required: true
            }
          },
          messages: {
            'commission_value': {
              required: "Nilai komisi tidak boleh kosong",
              min: "Nilai komisi minimal 0"
            },
            'commission_type': {
              required: "Pilih tipe komisi"
            }
          },
          errorElement: 'span',
          errorPlacement: function (error, element) {
              error.addClass('invalid-feedback');
              element.closest('.form-group').append(error);
          },
          highlight: function (element) {
            $(element).addClass('is-invalid');
          },
          unhighlight: function (element) {
            $(element).removeClass('is-invalid');
          },
          submitHandler: function () {
            var formData = new FormData($('#form-mass-commission')[0]);
            var url = "{{ route('affiliate.massUpdateCommission') }}";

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
                beforeSend: function () {
                    $.LoadingOverlay("show");
                },
                success: function (response) {
                    if (response.status == true) {
                      Swal.fire({
                          html: response.message,
                          icon: 'success',
                          showConfirmButton: false
                        });
                        reload(2000); // Reload untuk update tampilan
                    } else {
                      Swal.fire({
                          html: response.message,
                          icon: 'error',
                          confirmButtonText: 'Ok'
                      });
                    }
                },
                error: function () {
                    alert('Error!!!');
                },
                complete: function () {
                    $.LoadingOverlay("hide");
                }
            });
          }
      });
      $('#form-mass-commission').submit(); // Trigger validation and submit
    });

    // Update Komisi per User
    $(document).on('click', '.btn-update-commission', function (e) {
      let iduser = $(this).attr('iduser');
      let $form = $('#form-edit-commission-' + iduser); // Scope ke form spesifik

      $form.validate({
          rules: {
            'commission_value': {
              required: true,
              min: 0
            },
            'commission_type': {
              required: true
            }
          },
          messages: {
            'commission_value': {
              required: "Nilai komisi tidak boleh kosong",
              min: "Nilai komisi minimal 0"
            },
            'commission_type': {
              required: "Pilih tipe komisi"
            }
          },
          errorElement: 'span',
          errorPlacement: function (error, element) {
              error.addClass('invalid-feedback');
              element.closest('.form-group').append(error);
          },
          highlight: function (element) {
            $(element).addClass('is-invalid');
          },
          unhighlight: function (element) {
            $(element).removeClass('is-invalid');
          },
          submitHandler: function () {
            var formData = new FormData($form[0]);
            
            // FIX: Scope selector ke $form, ambil encrypted ID dari modal ini
            var encryptedUserId = $form.find('input[name="user_id"]').val();
            var url = "{{ url('affiliate/commission/update') }}/" + encryptedUserId;
            
            console.log('Updating user ID:', iduser, 'URL:', url); // Debug: Cek console browser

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
                beforeSend: function () {
                    $.LoadingOverlay("show");
                },
                success: function (response) {
                    if (response.status == true) {
                      Swal.fire({
                          html: response.message,
                          icon: 'success',
                          showConfirmButton: false
                        });
                        reload(1000); // Reload untuk update tampilan
                        $('#modal-edit-commission-' + iduser).modal('hide'); // Tutup modal
                    } else {
                      Swal.fire({
                          html: response.message,
                          icon: 'error',
                          confirmButtonText: 'Ok'
                      });
                    }
                },
                error: function (xhr, status, error) {
                    console.error('AJAX Error Details:', xhr.responseText); // Debug lebih baik
                    Swal.fire({
                        html: 'Terjadi kesalahan: ' + (xhr.responseJSON?.message || 'Unknown error'),
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    });
                },
                complete: function () {
                    $.LoadingOverlay("hide");
                }
            });
          }
      });
      $form.submit(); // Trigger validation and submit
    });
  });

  function applyFilter() {
      var filterStatus = document.getElementById('filter_status').value;
      var startDate = document.getElementById('filter_start_date').value;
      var endDate = document.getElementById('filter_end_date').value;
      var caridata = "{{ request('caridata') }}";
      var url = "{{ route('affiliate.comission') }}?filter_status=" + filterStatus;

      if (startDate) {
          url += "&filter_start_date=" + startDate;
      }
      if (endDate) {
          url += "&filter_end_date=" + endDate;
      }
      if (caridata) {
          url += "&caridata=" + encodeURIComponent(caridata);
      }
      window.location.href = url;
  }

  function reload(delay) {
    setTimeout(function() {
      window.location.reload();
    }, delay);
  }
</script>
@endsection