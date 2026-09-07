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
<h1 class="m-0">Sidebar Menu Settings</h1>
@endsection

@section('contentheadermenu')
<ol class="breadcrumb float-sm-right">
    <li class="breadcrumb-item active">Sidebar Menu</li>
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
              <span data-toggle="tooltip" data-placement="left" title="Tambah Menu">
                <button data-toggle="modal" data-target="#modal-tambah" type="button" class="btn btn-sm btn-primary btn-add-absolute">
                  <i class="fa fa-plus" aria-hidden="true"></i>
                </button>
              </span>
                <table id="tabledata" class="table table-striped">
                  <thead>
                  <tr>
                    <th>Urutan</th>
                    <th>Nama Menu</th>
                    <th>Parent Menu</th>
                    <th>URL / Route</th>
                    <th>Icon</th>
                    <th>NEW?</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                  </thead>
                  <tbody>
                  @php
                    $allMenusSorted = [];
                    foreach($data as $parent) {
                        $allMenusSorted[] = [
                            'item' => $parent,
                            'parent_nama' => '-'
                        ];
                        foreach($parent->children as $child) {
                            $allMenusSorted[] = [
                                'item' => $child,
                                'parent_nama' => $parent->nama
                            ];
                        }
                    }
                  @endphp
                  @foreach($allMenusSorted as $row)
                    @php 
                      $key = $row['item']; 
                    @endphp
                  <tr>
                    <td width="5%">{{$key->urutan}}</td>
                    <td>
                      @if($key->parent_id)
                        <span style="padding-left: 20px;">— {{$key->nama}}</span>
                      @else
                        <strong>{{$key->nama}}</strong>
                      @endif
                    </td>
                    <td>{{$row['parent_nama']}}</td>
                    <td><code>{{$key->url}}</code></td>
                    <td><i class="{{$key->icon}}"></i> <code>{{$key->icon}}</code></td>
                    <td>
                      @if($key->is_new == 1)
                        <span class="badge badge-danger">NEW</span>
                      @else
                        <span class="badge badge-secondary">No</span>
                      @endif
                    </td>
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
    @foreach($allMenusSorted as $row)
      @php $key = $row['item']; @endphp
      <!-- Modal Edit -->
      <div class="modal fade" id="modal-edit-{{$key->id}}">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Ubah Data Menu</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="post" id="formData_{{$key->id}}" class="form-horizontal">
              @csrf
              <div class="modal-body">
                <div class="form-group">
                    <label for="nama_{{$key->id}}">Nama Menu<span class="bintang">*</span></label>
                    <input type="text" class="form-control" id="nama_{{$key->id}}" name="nama[]" value="{{$key->nama}}" required>
                </div>
                <div class="form-group">
                    <label for="parent_id_{{$key->id}}">Parent Menu (Kosongkan jika menu utama)</label>
                    <select class="form-control" id="parent_id_{{$key->id}}" name="parent_id[]">
                      <option value=""></option>
                      @foreach($parents as $p)
                        @if($p->id != $key->id)
                          <option value="{{$p->id}}" {{$key->parent_id == $p->id ? 'selected' : ''}}>{{$p->nama}}</option>
                        @endif
                      @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="url_{{$key->id}}">URL / Route Tautan</label>
                    <input type="text" class="form-control" id="url_{{$key->id}}" name="url[]" value="{{$key->url}}">
                </div>
                <div class="form-group">
                    <label for="icon_{{$key->id}}">Class Icon (Themify / FontAwesome)</label>
                    <input type="text" class="form-control" id="icon_{{$key->id}}" name="icon[]" value="{{$key->icon}}">
                </div>
                <div class="form-group">
                    <label for="swap_with_{{$key->id}}">Tukar Posisi Dengan Menu (Saat ini di Urutan: {{$key->urutan}})</label>
                    <select class="form-control" id="swap_with_{{$key->id}}" name="swap_with[]">
                      <option value="">-- Tetap di Urutan {{ $key->urutan }} --</option>
                      @foreach($allMenusSorted as $otherRow)
                        @php $other = $otherRow['item']; @endphp
                        @if($other->id != $key->id)
                          <option value="{{$other->id}}">
                            {{ $other->parent_id ? '— ' : '' }}{{$other->nama}} (Urutan: {{$other->urutan}})
                          </option>
                        @endif
                      @endforeach
                    </select>
                    <input type="hidden" name="urutan[]" value="{{$key->urutan}}">
                </div>
                <div class="form-group">
                    <label for="is_new_{{$key->id}}">Menu Baru? (Label NEW)</label>
                    <select class="form-control" id="is_new_{{$key->id}}" name="is_new[]" required>
                      <option value="1" {{$key->is_new == 1 ? 'selected' : ''}}>Ya (Tampilkan Badge NEW)</option>
                      <option value="0" {{$key->is_new == 0 ? 'selected' : ''}}>Tidak</option>
                    </select>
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
                  <h6>Apakah anda yakin ingin menghapus menu <strong>{{$key->nama}}</strong>?</h6>
                  @if(!$key->parent_id && count($key->children) > 0)
                    <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Menghapus menu utama ini juga akan menghapus semua submenunya!</p>
                  @endif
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
              <h4 class="modal-title">Tambah Menu Baru</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="post" id="_formData" class="form-horizontal">
              @csrf
              <div class="modal-body">
                  <div class="form-group">
                    <label for="nama_add">Nama Menu<span class="bintang">*</span></label>
                    <input type="text" class="form-control" id="nama_add" name="nama_add" placeholder="Nama Menu" required>
                  </div>
                  <div class="form-group">
                    <label for="parent_id_add">Parent Menu (Kosongkan jika menu utama)</label>
                    <select class="form-control" id="parent_id_add" name="parent_id_add">
                      <option value=""></option>
                      @foreach($parents as $p)
                        <option value="{{$p->id}}">{{$p->nama}}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="url_add">URL / Route Tautan</label>
                    <input type="text" class="form-control" id="url_add" name="url_add" placeholder="Contoh: home, allpaket, atau DYNAMIC_PAKET_SAYA">
                  </div>
                  <div class="form-group">
                    <label for="icon_add">Class Icon (Themify / FontAwesome)</label>
                    <input type="text" class="form-control" id="icon_add" name="icon_add" placeholder="Contoh: ti-home, icon-grid">
                  </div>
                  <div class="form-group">
                    <label for="urutan_add">Nomor Urutan</label>
                    <input type="number" class="form-control" id="urutan_add" name="urutan_add" placeholder="Urutan" value="0" required>
                  </div>
                  <div class="form-group">
                    <label for="is_new_add">Menu Baru? (Label NEW)</label>
                    <select class="form-control" id="is_new_add" name="is_new_add" required>
                      <option value="0">Tidak</option>
                      <option value="1">Ya (Tampilkan Badge NEW)</option>
                    </select>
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

    // Hapus Data
    $(document).on('click', '.btn-hapus', function (e) {
        var idform = $(this).attr('idform');
        var formData = new FormData($('#formHapus_' + idform)[0]);
        var url = "{{ url('/master/sidebarmenu/delete') }}/" + idform;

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
            var url = "{{ url('/master/sidebarmenu/update') }}/" + idform;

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
            var url = "{{ url('/master/sidebarmenu/store') }}";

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
