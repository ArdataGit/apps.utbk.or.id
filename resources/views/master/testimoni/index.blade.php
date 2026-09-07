@extends('layouts.Adminlte3')

@section('header')
    <link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/adminlte3/dist/css/adminlte.min.css') }}">
@endsection

@section('contentheader')
    <h1 class="m-0">Master Testimoni</h1>
@endsection

@section('contentheadermenu')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item active">Testimoni</li>
    </ol>
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

                            <!-- BUTTON TAMBAH -->
                            <button class="btn btn-sm btn-primary mb-3" 
                                    data-toggle="modal" 
                                    data-target="#modal-tambah">
                                <i class="fa fa-plus"></i> Tambah Testimoni
                            </button>

                            <!-- TABLE -->
                            <table id="tabledata" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="4%">No</th>
                                        <th width="8%">Foto</th>
                                        <th>Nama</th>
                                        <th>Peran / Asal</th>
                                        <th class="text-center">Rating</th>
                                        <th>Testimoni</th>
                                        <th class="text-center">Urutan</th>
                                        <th class="text-center">Status</th>
                                        <th width="18%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($testimoni as $row)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>

                                            <!-- FOTO -->
                                            <td class="text-center">
                                                <img src="{{ $row->foto ? asset($row->foto) : asset('image/default-avatar.png') }}"
                                                     class="img-circle elevation-2"
                                                     style="width:45px; height:45px; object-fit:cover;">
                                            </td>

                                            <td>{{ $row->nama }}</td>
                                            <td>
                                                {{ $row->peran }}<br>
                                                <small class="text-muted">{{ $row->asal }}</small>
                                            </td>

                                            <!-- RATING -->
                                            <td class="text-center">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $row->rating ? 'text-warning' : 'text-muted' }}"></i>
                                                @endfor
                                            </td>

                                            <!-- TESTIMONI -->
                                            <td>{{ Str::limit(strip_tags($row->testimoni), 80) }}</td>

                                            <td class="text-center">{{ $row->urutan }}</td>

                                            <!-- STATUS -->
                                            <td class="text-center">
                                                @if($row->is_active)
                                                    <span class="badge badge-success">Aktif</span>
                                                @else
                                                    <span class="badge badge-secondary">Nonaktif</span>
                                                @endif
                                            </td>

                                            <!-- AKSI -->
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <button class="btn btn-sm btn-outline-warning btn-edit"
                                                            data-toggle="modal"
                                                            data-target="#modal-edit"
                                                            data-id="{{ $row->id }}"
                                                            data-nama="{{ $row->nama }}"
                                                            data-peran="{{ $row->peran }}"
                                                            data-asal="{{ $row->asal }}"
                                                            data-rating="{{ $row->rating }}"
                                                            data-testimoni="{{ htmlspecialchars($row->testimoni) }}"
                                                            data-urutan="{{ $row->urutan }}"
                                                            data-is_active="{{ $row->is_active }}"
                                                            data-foto="{{ $row->foto }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>

                                                    <form action="{{ route('testimoni.toggle', $row->id) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-toggle-on"></i>
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('testimoni.destroy', $row->id) }}" 
                                                          method="POST"
                                                          onsubmit="return confirm('Hapus testimoni ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger">
                                                            <i class="far fa-trash-alt"></i>
                                                        </button>
                                                    </form>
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

    <!-- ================= MODAL EDIT ================= -->
    <div class="modal fade" id="modal-edit">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" id="form-edit" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h4 class="modal-title">Edit Testimoni</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama *</label>
                            <input type="text" name="nama" id="edit-nama" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Peran</label>
                            <input type="text" name="peran" id="edit-peran" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Asal</label>
                            <input type="text" name="asal" id="edit-asal" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Foto (kosongkan jika tidak diganti)</label>
                            <input type="file" name="foto" class="form-control">
                            <div class="mt-2">
                                <img id="edit-preview" 
                                     src="" 
                                     style="width:60px; height:60px; object-fit:cover;" 
                                     class="img-circle elevation-2 d-none">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Rating *</label>
                            <select name="rating" id="edit-rating" class="form-control" required>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }} Bintang</option>
                                @endfor
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Testimoni *</label>
                            <textarea name="testimoni" id="edit-testimoni" rows="4" class="form-control" required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Urutan</label>
                            <input type="number" name="urutan" id="edit-urutan" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_active" id="edit-is_active" class="form-control">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL TAMBAH ================= -->
    <div class="modal fade" id="modal-tambah">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('testimoni.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-header">
                        <h4 class="modal-title">Tambah Testimoni</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama *</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Peran</label>
                            <input type="text" name="peran" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Asal</label>
                            <input type="text" name="asal" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Foto</label>
                            <input type="file" name="foto" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Rating *</label>
                            <select name="rating" class="form-control" required>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }} Bintang</option>
                                @endfor
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Testimoni *</label>
                            <textarea name="testimoni" rows="4" class="form-control" required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Urutan</label>
                            <input type="number" name="urutan" class="form-control" value="0">
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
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
    <script src="{{ asset('layout/adminlte3/dist/js/adminlte.min.js') }}"></script>

    <script>
        $(document).on('click', '.btn-edit', function () {
            let id        = $(this).data('id');
            let nama      = $(this).data('nama');
            let peran     = $(this).data('peran');
            let asal      = $(this).data('asal');
            let rating    = $(this).data('rating');
            let testimoni = $(this).data('testimoni');
            let urutan    = $(this).data('urutan');
            let isActive  = $(this).data('is_active');
            let foto      = $(this).data('foto');

            // set action form
            $('#form-edit').attr('action', "{{ url('testimoni') }}/" + id);

            // isi field
            $('#edit-nama').val(nama);
            $('#edit-peran').val(peran);
            $('#edit-asal').val(asal);
            $('#edit-rating').val(rating);
            $('#edit-testimoni').val(testimoni);
            $('#edit-urutan').val(urutan);
            $('#edit-is_active').val(isActive);

            // preview foto lama
            if (foto) {
                $('#edit-preview')
                    .attr('src', "{{ asset('') }}" + foto)
                    .removeClass('d-none');
            } else {
                $('#edit-preview').addClass('d-none');
            }
        });
    </script>

    <script>
        $('#tabledata').DataTable({
            paging: false,
            searching: false,
            info: false,
            responsive: true,
            autoWidth: false,
            columnDefs: [
                { orderable: false, targets: [1, 8] }
            ]
        });

        $('#tabledata_wrapper').contents().unwrap();
    </script>
@endsection