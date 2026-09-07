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
  <!-- Summernote -->
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
@endsection

@section('contentheader')
<h1 class="m-0">Manajemen Running Text (Marquee)</h1>
@endsection

@section('contentheadermenu')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item active">Marquee</li>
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
              <span data-toggle="tooltip" data-placement="left" title="Tambah Running Text">
                <button data-toggle="modal" data-target="#modal-tambah" type="button" class="btn btn-sm btn-primary btn-add-absolute">
                  <i class="fa fa-plus" aria-hidden="true"></i>
                </button>
              </span>
                <table id="tabledata" class="table table-striped">
                  <thead>
                  <tr>
                    <th>No</th>
                    <th>Teks Kalimat Marquee</th>
                    <th>URL Tautan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                  @foreach($data as $key)
                  <tr>
                    <td width="5%">{{$loop->iteration}}</td>
                    <td>{!! $key->text !!}</td>
                    <td>@if($key->url)<a href="{{$key->url}}" target="_blank">{{$key->url}}</a>@else - @endif</td>
                    <td>
                      @if($key->status == 1)
                        <span class="badge badge-success">Aktif</span>
                      @else
                        <span class="badge badge-danger">Nonaktif</span>
                      @endif
                    </td>
                    <td width="1%" class="_align_center">
                      <div class="btn-group">
                        <span data-toggle="tooltip" data-placement="left" title="Ubah Data">
                          <button data-toggle="modal" data-target="#modal-edit-{{$key->id}}" type="button" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></button>
                        </span>
                        <span data-toggle="tooltip" data-placement="left" title="Hapus Data">
                          <button data-toggle="modal" data-target="#modal-hapus-{{$key->id}}" type="button" class="btn btn-sm btn-outline-danger"><i class="far fa-trash-alt"></i></button>
                        </span>
                      </div>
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

    <!-- Modal Edit / Hapus loops -->
    @foreach($data as $key)
      <!-- Modal Edit -->
      <div class="modal fade" id="modal-edit-{{$key->id}}">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Ubah Data Running Text</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="post" id="formData_{{$key->id}}" class="form-horizontal">
              @csrf
              <div class="modal-body">
                <div class="form-group">
                    <label for="text_{{$key->id}}">Teks Kalimat<span class="bintang">*</span></label>
                    <textarea class="form-control summernote" id="text_{{$key->id}}" name="text[]" required>{{$key->text}}</textarea>
                </div>
                <div class="form-group">
                    <label for="url_{{$key->id}}">URL Tautan (Opsional)</label>
                    <input type="text" class="form-control" id="url_{{$key->id}}" name="url[]" value="{{$key->url}}" placeholder="Contoh: https://apps.utbk.or.id/belipaket">
                </div>
                <div class="form-group">
                    <label for="status_{{$key->id}}">Status</label>
                    <select class="form-control" id="status_{{$key->id}}" name="status[]" required>
                      <option value="1" {{$key->status == 1 ? 'selected' : ''}}>Aktif</option>
                      <option value="0" {{$key->status == 0 ? 'selected' : ''}}>Nonaktif</option>
                    </select>
                </div>
              </div>
              <div class="modal-footer justify-content-between">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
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
              <h4 class="modal-title">Konfirmasi Hapus</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="post" id="formHapus_{{$key->id}}" class="form-horizontal">
              @csrf
              <div class="modal-body">
                  <h6>Apakah anda yakin ingin menghapus running text <strong>"{{$key->text}}"</strong>?</h6>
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

    <!-- Modal Tambah -->
    <div class="modal fade" id="modal-tambah">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Tambah Running Text</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="post" id="_formData" class="form-horizontal">
              @csrf
              <div class="modal-body">
                  <div class="form-group">
                    <label for="text_add">Teks Kalimat<span class="bintang">*</span></label>
                    <textarea class="form-control summernote" id="text_add" name="text_add" placeholder="Masukkan pengumuman atau informasi berjalan..." required></textarea>
                  </div>
                  <div class="form-group">
                    <label for="url_add">URL Tautan (Opsional)</label>
                    <input type="text" class="form-control" id="url_add" name="url_add" placeholder="Contoh: https://apps.utbk.or.id/belipaket">
                  </div>
                  <div class="form-group">
                    <label for="status_add">Status</label>
                    <select class="form-control" id="status_add" name="status_add" required>
                      <option value="1">Aktif</option>
                      <option value="0">Nonaktif</option>
                    </select>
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
<!-- jQuery -->
<script src="{{ asset('layout/adminlte3/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<script src="{{ asset('layout/adminlte3/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- jquery-validation -->
<script src="{{ asset('layout/adminlte3/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/jquery-validation/additional-methods.min.js') }}"></script>
<!-- DataTables  & Plugins -->
<script src="{{ asset('layout/adminlte3/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('layout/adminlte3/dist/js/adminlte.min.js') }}"></script>
<!-- Summernote -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>
  $(document).ready(function(){
    $('#tabledata').DataTable({
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": false,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });

    // Initialize Summernote
    $('.summernote').summernote({
        height: 150,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });

    // Hapus Data
    $(document).on('click', '.btn-hapus', function (e) {
        var idform = $(this).attr('idform');
        var formData = new FormData($('#formHapus_' + idform)[0]);
        var url = "{{ url('/master/marquee/delete') }}/" + idform;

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
                    reload(1000);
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

    // Ubah Data
    $(document).on('click', '.btn-submit-data', function (e) {
        var idform = $(this).attr('idform');
        $('#formData_' + idform).validate({
          submitHandler: function () {
            var formData = new FormData($('#formData_' + idform)[0]);
            var url = "{{ url('/master/marquee/update') }}/" + idform;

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
                        reload(1000);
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
    });

    // Tambah Data
    $('#_formData').validate({
          submitHandler: function () {
            var formData = new FormData($('#_formData')[0]);
            var url = "{{ url('/master/marquee/store') }}";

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
                        reload(1000);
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
  });
</script>
@endsection
