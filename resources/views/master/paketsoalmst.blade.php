@extends('layouts.Adminlte3')
@section('header')
<!-- Google Font: Source Sans Pro -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<!-- Font Awesome -->
<link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/fontawesome-free/css/all.min.css') }}">
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<!-- Theme style -->
<link rel="stylesheet" href="{{ asset('layout/adminlte3/dist/css/adminlte.min.css') }}">
@endsection
@section('contentheader')
<h1 class="m-0">Paket Latihan</h1>
@endsection
@section('contentheadermenu')
<ol class="breadcrumb float-sm-right">
  <!-- <li class="breadcrumb-item">Master</li> -->
  <li class="breadcrumb-item active">Paket Latihan</li>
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
            <div class="d-flex justify-content-between align-items-start mb-3">

                <!-- Tombol Tambah -->
                <span data-toggle="tooltip" data-placement="left" title="Tambah Data">
                    <button data-toggle="modal" data-target="#modal-tambah" type="button" class="btn btn-sm btn-primary btn-add-absolute">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                    </button>
                </span>

                <!-- Form Search -->
                <form method="GET" action="{{ url()->current() }}" class="w-50">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Cari judul..." name="search" value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">Cari</button>
                            @if(request('search'))
                                <a href="{{ url()->current() }}" class="btn btn-secondary">Reset</a>
                            @endif
                        </div>
                    </div>
                </form>

            </div>

            <!-- <button data-toggle="modal" data-target="#modal-tambah" type="button" class="btn btn-md btn-primary btn-absolute">Tambah</button> -->
            <table id="tabledata" class="table table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Judul</th>
                  <th>Jenis</th>
                  <th>Waktu Pengerjaan</th>
                  <th>Total Soal</th>
                  <th>Limit Pengerjaan</th>
                  <!-- <th>KKM</th> -->
                  <!-- <th>Keterangan</th> -->
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($data as $key)
                <tr>
                  <td width="1%">{{ (($data->currentPage() - 1) * $data->perPage()) + $loop->iteration }}</td>
                  <td width="20%">{{$key->judul}}</td>
                  <td width="5%" class="_align_center">{{$key->tryout==1 ? "Tryout" : "Umum"}}</td>
                  <td width="1%" class="_align_center">{{$key->waktu}} Menit</td>
                  <td width="1%" class="_align_center">{{$key->total_soal}} Butir</td>
                  <td width="1%" class="_align_center">
                      {{ $key->limit ? $key->limit . ' x' : 'Unlimited' }}
                  </td>                  <!-- <td width="1%" class="_align_center">{{$key->kkm}}</td> -->
                  <!-- <td>{{$key->ket}}</td> -->
                  <td width="1%" class="_align_center">
                    <div class="btn-group">
                      <!-- <span data-toggle="tooltip" data-placement="left" title="Paket Hadiah">
                          <a href="{{url('pakethadiah')}}/{{Crypt::encrypt($key->id)}}" class="btn btn-sm btn-outline-success"><i class="fas fa-gift"></i></a>
                        </span> -->
                      <span data-toggle="tooltip" data-placement="left" title="Ranking Peserta">
                        <a href="{{url('rankingpeserta')}}/{{Crypt::encrypt($key->id)}}" class="btn btn-sm btn-outline-primary"><i class="fas fa-trophy"></i></a>
                      </span>
                      <span data-toggle="tooltip" data-placement="left" title="Download Soal">
                        <a target="_blank" href="{{url('exportsoal/pilgan')}}/{{Crypt::encrypt($key->id)}}" class="btn btn-sm btn-outline-success"><i class="fas fa-download"></i></a>
                      </span>
                      <span data-toggle="tooltip" data-placement="left" title="Soal [Kategori]">
                        <a href="{{url('paketsoalktg')}}/{{$key->id}}" class="btn btn-sm btn-outline-info"><i class="fas fa-th-list"></i></a>
                      </span>
                      <span data-toggle="tooltip" data-placement="left" title="Ubah Data">
                        <button data-toggle="modal" data-target="#modal-edit-{{$key->id}}" type="button" class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></button>
                      </span>
                      @php
                      $cekdata = App\Models\PaketDtl::where('fk_mapel_mst',$key->id)->where('jenis',1)->get();
                      @endphp
                      @if(count($cekdata)<=0) <span data-toggle="tooltip" data-placement="left" title="Hapus Data">
                        <button data-toggle="modal" data-target="#modal-hapus-{{$key->id}}" type="button" class="btn btn-sm btn-outline-danger"><i class="far fa-trash-alt"></i></button>
                        </span>
                        @else
                        <span data-toggle="tooltip" data-placement="left" title="Harap hapus data pada paket terlebih dahulu">
                          <button type="button" class="btn btn-sm btn-outline-danger disabled"><i class="far fa-trash-alt"></i></button>
                        </span>
                        @endif
                        <!-- <span data-toggle="tooltip" data-placement="left" title="Hapus Data">
                          <button data-toggle="modal" data-target="#modal-hapus-{{$key->id}}" type="button" class="btn btn-sm btn-outline-danger"><i class="far fa-trash-alt"></i></button>
                        </span> -->
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
              <!-- <tfoot>
                  <tr>
                    <th>Rendering engine</th>
                    <th>Browser</th>
                    <th>Platform(s)</th>
                    <th>Engine version</th>
                    <th>CSS grade</th>
                  </tr>
                  </tfoot> -->
            </table>
            {!! $data->appends(request()->query())->links() !!}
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
@foreach($data as $key)
<!-- Modal Edit - STRUKTUR DIPERBAIKI -->
<div class="modal fade" id="modal-edit-{{$key->id}}">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Ubah Data</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="post" id="formData_{{$key->id}}" class="form-horizontal">
        @csrf
        <div class="modal-body">
         
          <!-- Judul -->
          <div class="form-group">
            <label for="judul_{{$key->id}}">Judul<span class="bintang">*</span></label>
            <input type="text" class="form-control" id="judul_{{$key->id}}" name="judul[]" placeholder="Judul" value="{{$key->judul}}">
          </div>
          <!-- Jenis Paket -->
          <div class="form-group">
            <label for="tryout_{{$key->id}}">Jenis Paket</label>
            <select name="tryout[]" id="tryout_{{$key->id}}" class="jenistryout form-control" idwaktu="{{$key->id}}">
              <option value="0" {{$key->tryout==0 ? "selected" : ""}}>Biasa</option>
              <option value="1" {{$key->tryout==1 ? "selected" : ""}}>Tryout Akbar</option>
            </select>
          </div>
          <!-- Waktu Pengerjaan (untuk paket biasa) -->
          <div class="waktu_pengerjaan_{{$key->id}} {{$key->tryout==1 ? 'hide' : ''}}">
            <div class="form-group">
              <label for="jenis_waktu_{{$key->id}}">Jenis Waktu</label>
              <select name="jenis_waktu[]" id="jenis_waktu_{{$key->id}}" class="jeniswaktu form-control" idwaktu="{{$key->id}}">
                <option value="1" {{$key->jenis_waktu==1 ? "selected" : ""}}>Perpaket</option>
                <option value="2" {{$key->jenis_waktu==2 ? "selected" : ""}}>Persesi</option>
              </select>
            </div>
            <div class="waktu_paket_{{$key->id}} form-group {{$key->jenis_waktu==2 ? 'hide' : ''}}">
              <label for="waktu_{{$key->id}}">Waktu Pengerjaan (Menit)<span class="bintang">*</span></label>
              <input type="text" class="form-control int" id="waktu_{{$key->id}}" name="waktu[]" placeholder="Waktu Pengerjaan" value="{{$key->waktu}}">
            </div>
          </div>
          <!-- Waktu Tryout (untuk tryout akbar) -->
          <div class="waktu_tryout_{{$key->id}} {{$key->tryout==0 ? 'hide' : ''}}">
            <label>Waktu<span class="bintang">*</span></label>
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <input value="{{datetimeedit($key->mulai)}}" type="text" class="form-control waktu" name="mulai[]" id="mulai_{{$key->id}}" placeholder="Mulai">
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <input value="{{datetimeedit($key->selesai)}}" type="text" class="form-control waktu" name="selesai[]" id="selesai_{{$key->id}}" placeholder="Selesai">
                </div>
              </div>
            </div>
          </div>
          <!-- KKM -->
          <div class="form-group">
            <label for="kkm_{{$key->id}}">KKM<span class="bintang">*</span></label>
            <input type="text" class="form-control int" id="kkm_{{$key->id}}" name="kkm[]" placeholder="KKM" value="{{$key->kkm}}">
          </div>
          <!-- Limit -->
          <div class="form-group">
              <label for="limit_{{$key->id}}">Limit Pengerjaan</label>
              <small class="form-text text-muted">Kosongkan = tanpa batas (Unlimited)</small>
              <input type="number" 
                     class="form-control" 
                     id="limit_{{$key->id}}" 
                     name="limit[]" 
                     min="1"
                     placeholder="Kosongkan jika tidak dibatasi"
                     value="{{ $key->limit > 0 ? $key->limit : '' }}">
          </div>

          <!-- Tampilkan KKM PerKategori -->
          <div class="form-group">
            <label>Tampilkan KKM PerKategori<span class="bintang">*</span></label>
            <br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_kkm[]" value="1" {{$key->is_kkm==1 ? "checked" : ""}}>
              <label class="form-check-label">Tampil</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_kkm[]" value="0" {{$key->is_kkm==0 ? "checked" : ""}}>
              <label class="form-check-label">Jangan Tampil</label>
            </div>
          </div>
          <!-- Acak Soal -->
          <div class="form-group">
            <label>Acak Soal<span class="bintang">*</span></label>
            <br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_acak[]" value="1" {{$key->is_acak==1 ? "checked" : ""}}>
              <label class="form-check-label">Ya</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_acak[]" value="0" {{$key->is_acak==0 ? "checked" : ""}}>
              <label class="form-check-label">Tidak</label>
            </div>
          </div>
          <!-- Bagi Kunci Jawaban -->
          <div class="form-group">
            <label>Bagi Kunci Jawaban & Pembahasan<span class="bintang">*</span></label>
            <br>
            <div class="form-check form-check-inline">
              <input class="form-check-input bagi_jawaban" type="radio" idpembahasan="f_pembahasan_{{$key->id}}" jenis="jenis_pembahasan_{{$key->id}}" name="bagi_jawaban[]" value="1" {{$key->bagi_jawaban==1 ? "checked" : ""}}>
              <label class="form-check-label">Bagi</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input bagi_jawaban" type="radio" idpembahasan="f_pembahasan_{{$key->id}}" jenis="jenis_pembahasan_{{$key->id}}" name="bagi_jawaban[]" value="0" {{$key->bagi_jawaban==0 ? "checked" : ""}}>
              <label class="form-check-label">Jangan Bagi</label>
            </div>
          </div>
          <!-- Jenis Pembahasan -->
          <div class="form-group {{$key->bagi_jawaban==0 ? 'd-none' : ''}}" id="jenis_pembahasan_{{$key->id}}">
            <label>Jenis Pembahasan<span class="bintang">*</span></label>
            <br>
            <div class="form-check form-check-inline">
              <input class="form-check-input jenis_pembahasan" idpembahasan="f_pembahasan_{{$key->id}}" type="radio" name="jenis_pembahasan[]" value="1" {{$key->jenis_pembahasan==1 ? 'checked' : ''}}>
              <label class="form-check-label">Personal</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input jenis_pembahasan" idpembahasan="f_pembahasan_{{$key->id}}" type="radio" name="jenis_pembahasan[]" value="2" {{$key->jenis_pembahasan==2 ? 'checked' : ''}}>
              <label class="form-check-label">Sekaligus</label>
            </div>
          </div>
          <!-- Pembahasan -->
          <div class="form-group {{$key->jenis_pembahasan==1 ? 'd-none' : ''}}" id="f_pembahasan_{{$key->id}}">
            <label for="pembahasan_{{$key->id}}">Pembahasan</label>
            <textarea name="pembahasan[]" id="pembahasan_{{$key->id}}" rows="5" class="form-control content_" placeholder="Pembahasan">{{$key->pembahasan}}</textarea>
          </div>
          <!-- Keterangan -->
          <div class="form-group">
            <label for="ket_{{$key->id}}">Keterangan</label>
            <textarea name="ket[]" id="ket_{{$key->id}}" rows="5" class="form-control content_" placeholder="Keterangan">{{$key->ket}}</textarea>
          </div>
        </div>
        <!-- /.modal-body -->
       
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <label class="ket-bintang">Bertanda <span class="bintang">*</span> Wajib diisi</label>
          <button type="submit" class="btn btn-danger btn-submit-data" idform="{{$key->id}}">Simpan</button>
        </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal edit -->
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
          <h6> Apakah anda ingin menghapus paket latihan {{$key->judul}}?</h6>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-danger btn-hapus" idform="{{$key->id}}">Hapus</button>
        </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.Modal Hapus -->
@endforeach
<!-- Modal Tambah - STRUKTUR DIPERBAIKI -->
<div class="modal fade" id="modal-tambah">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Tambah Data</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="post" id="_formData" class="form-horizontal">
        @csrf
        <div class="modal-body">
         
          <!-- Judul -->
          <div class="form-group">
            <label for="judul_add">Judul<span class="bintang">*</span></label>
            <input type="text" class="form-control" id="judul_add" name="judul_add" placeholder="Judul">
          </div>
          <!-- Jenis Paket -->
          <div class="form-group">
            <label for="tryout_add">Jenis Paket</label>
            <select name="tryout_add" id="tryout_add" class="jenistryout form-control" idwaktu="add">
              <option value=""></option>
              <option value="0">Biasa</option>
              <option value="1">Tryout Akbar</option>
            </select>
          </div>
          <!-- Waktu Tryout (untuk tryout akbar) -->
          <div class="waktu_tryout_add hide">
            <label>Waktu<span class="bintang">*</span></label>
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <input type="text" class="form-control waktu" name="mulai_add" id="mulai_add" placeholder="Mulai">
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <input type="text" class="form-control waktu" name="selesai_add" id="selesai_add" placeholder="Selesai">
                </div>
              </div>
            </div>
          </div>
          <!-- Waktu Pengerjaan (untuk paket biasa) -->
          <div class="waktu_pengerjaan_add hide">
            <div class="form-group">
              <label for="jenis_waktu_add">Jenis Waktu</label>
              <select name="jenis_waktu_add" id="jenis_waktu_add" class="jeniswaktu form-control" idwaktu="add">
                <option value=""></option>
                <option value="1">Perpaket</option>
                <option value="2">Persesi</option>
              </select>
            </div>
            <div class="waktu_paket_add form-group hide">
              <label for="waktu_add">Waktu Pengerjaan (Menit)<span class="bintang">*</span></label>
              <input type="text" class="form-control int" id="waktu_add" name="waktu_add" placeholder="Waktu Pengerjaan" value="0">
            </div>
          </div>
          <!-- KKM -->
          <div class="form-group">
            <label for="kkm_add">KKM<span class="bintang">*</span></label>
            <input type="text" class="form-control int" id="kkm_add" name="kkm_add" placeholder="KKM" value="0">
          </div>
          <!-- Limit -->
         <div class="form-group">
              <label for="limit_add">Limit Pengerjaan</label>
              <small class="form-text text-muted">Kosongkan = tanpa batas (Unlimited)</small>
              <input type="number" 
                     class="form-control" 
                     id="limit_add" 
                     name="limit_add" 
                     min="1"
                     placeholder="Kosongkan jika tidak dibatasi"
                     value="">
          </div>

          <!-- Tampilkan KKM PerKategori -->
          <div class="form-group">
            <label>Tampilkan KKM PerKategori<span class="bintang">*</span></label>
            <br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_kkm_add" value="1">
              <label class="form-check-label">Tampil</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_kkm_add" value="0">
              <label class="form-check-label">Jangan Tampil</label>
            </div>
          </div>
          <!-- Acak Soal -->
          <div class="form-group">
            <label>Acak Soal<span class="bintang">*</span></label>
            <br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_acak_add" value="1">
              <label class="form-check-label">Ya</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="is_acak_add" value="0">
              <label class="form-check-label">Tidak</label>
            </div>
          </div>
          <!-- Bagi Kunci Jawaban -->
          <div class="form-group">
            <label>Bagi Kunci Jawaban & Pembahasan<span class="bintang">*</span></label>
            <br>
            <div class="form-check form-check-inline">
              <input class="form-check-input bagi_jawaban" idpembahasan="f_pembahasan_add" jenis="jenis_pembahasan_add" type="radio" name="bagi_jawaban_add" value="1">
              <label class="form-check-label">Bagi</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input bagi_jawaban" idpembahasan="f_pembahasan_add" jenis="jenis_pembahasan_add" type="radio" name="bagi_jawaban_add" value="0">
              <label class="form-check-label">Jangan Bagi</label>
            </div>
          </div>
          <!-- Jenis Pembahasan -->
          <div class="form-group d-none" id="jenis_pembahasan_add">
            <label>Jenis Pembahasan<span class="bintang">*</span></label>
            <br>
            <div class="form-check form-check-inline">
              <input class="form-check-input jenis_pembahasan" idpembahasan="f_pembahasan_add" type="radio" name="jenis_pembahasan_add" value="1">
              <label class="form-check-label">Personal</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input jenis_pembahasan" idpembahasan="f_pembahasan_add" type="radio" name="jenis_pembahasan_add" value="2">
              <label class="form-check-label">Sekaligus</label>
            </div>
          </div>
          <!-- Pembahasan -->
          <div class="form-group d-none" id="f_pembahasan_add">
            <label for="pembahasan_add">Pembahasan</label>
            <textarea name="pembahasan_add" id="pembahasan_add" rows="5" class="form-control content_" placeholder="Pembahasan"></textarea>
          </div>
          <!-- Keterangan -->
          <div class="form-group">
            <label for="ket_add">Keterangan</label>
            <textarea name="ket_add" id="ket_add" rows="5" class="form-control content_" placeholder="Keterangan"></textarea>
          </div>
        </div>
        <!-- /.modal-body -->
       
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <label class="ket-bintang">Bertanda <span class="bintang">*</span> Wajib diisi</label>
          <button type="submit" class="btn btn-danger">Simpan</button>
        </div>
      </form>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal tambah -->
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
<!-- DataTables & Plugins -->
<script src="{{ asset('layout/adminlte3/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('layout/adminlte3/dist/js/adminlte.min.js') }}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ asset('layout/adminlte3/dist/js/demo.js') }}"></script>
<!-- Page specific script -->
<!-- DatePicker -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.2.3/flatpickr.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.2.3/themes/dark.css">
<!-- Flatpickr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.2.3/flatpickr.js"></script>
<!-- Tinymce -->
<script src="{{ asset('plugins/ckeditor/ckeditor.js') }}" referrerpolicy="origin"></script>
<script>
  $(document).ready(function() {
    $('.content_').each(
      function(){
        CKEDITOR.replace($(this).attr('id'));
      }
    );
    $('.jenistryout').select2({
      placeholder: "Pilih Jenis Paket"
    });
    $(".int").on('input', function() {
      if ($(this).val() == 0) $(this).val('');
    });
    // === HANDLE LIMIT KOSONG → NULL (baik tambah maupun edit) ===
    function handleEmptyLimit(form) {
        const limitInput = form.find('input[name="limit_add"], input[name="limit[]"]');
        if (limitInput.length) {
            const val = limitInput.val().trim();
            if (val === '' || val === '0') {
                limitInput.val(''); // kirim string kosong → Laravel akan simpan NULL
            }
        }
    }

    // Hook ke submit tambah data
    $('#_formData').on('submit', function() {
        handleEmptyLimit($(this));
    });

    // Hook ke submit edit data (semua modal edit)
    $(document).on('submit', 'form[id^="formData_"]', function() {
        handleEmptyLimit($(this));
    });
    $('.jeniswaktu').select2({
      placeholder: "Pilih Jenis Waktu"
    });
    $(".hide").hide();
    $(document).on('change', '.bagi_jawaban', function(e) {
      val = $(this).val();
      jenis = $(this).attr('jenis');
      idpembahasan = $(this).attr('idpembahasan');
      $("#" + idpembahasan).addClass('d-none');
      $('#'+jenis+' input[type="radio"] ').prop('checked', false);
      if (val == 1) {
        $("#" + jenis).removeClass('d-none');
      } else {
        $("#" + jenis).addClass('d-none');
      }
    });
    $(document).on('change', '.jenis_pembahasan', function(e) {
      val = $(this).val();
      jenis = $(this).attr('idpembahasan');
      if (val == 2) {
        $("#" + jenis).removeClass('d-none');
      } else {
        $("#" + jenis).addClass('d-none');
      }
    });
    $(document).on('change', '.jeniswaktu', function(e) {
      jenis = $(this).val();
      idwaktu = $(this).attr('idwaktu');
      $(".waktu_paket_" + idwaktu).hide();
      if (jenis == 1) {
        $(".waktu_paket_" + idwaktu).show();
      } else {
        $(".waktu_paket_" + idwaktu).hide();
      }
    });
    $(document).on('change', '.jenistryout', function(e) {
      jenis = $(this).val();
      idwaktu = $(this).attr('idwaktu');
      $(".waktu_tryout_" + idwaktu).hide();
      $(".waktu_pengerjaan_" + idwaktu).hide();
      if (jenis == 1) {
        $(".waktu_tryout_" + idwaktu).show();
      } else {
        $(".waktu_pengerjaan_" + idwaktu).show();
      }
    });
    // bsCustomFileInput.init();
    bsCustomFileInput.init();
    $(document).on('change', '.input-foto', function(e) {
      var idphoto = $(this).attr('id');
      onlyPhoto(idphoto);
    });
    $(".waktu").flatpickr({
      enableTime: true,
      dateFormat: "d-m-Y H:i",
      disableMobile: "true",
      time_24hr: true
    });
    $(".int").on('input paste', function() {
      hanyaInteger(this);
    });
    $(".jenis_penilaian").on('change', function() {
      value = $(this).val();
      idkkm = $(this).attr('idkkm');
      if (value == 1) {
        $("#" + idkkm).attr('max', '100');
      } else {
        $("#" + idkkm).removeAttr('max');
      }
    });
    // Initialize DataTable without buttons and with server-side search handling (disable client-side search/paging)
    $('#tabledata').DataTable({
      "responsive": true,
      "autoWidth": false,
      "searching": false,
      "paging": false,
      "info": false,
      "lengthChange": false,
      "ordering": true
    });
    //Fungsi Hapus Data
    $(document).on('click', '.btn-hapus', function(e) {
      idform = $(this).attr('idform');
      var formData = new FormData($('#formHapus_' + idform)[0]);
      var url = "{{ url('/hapuspaketsoalmst') }}/" + idform;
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
        beforeSend: function() {
          $.LoadingOverlay("show");
        },
        success: function(response) {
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
        error: function(xhr, status) {
          alert('Error!!!');
        },
        complete: function() {
          $.LoadingOverlay("hide");
        }
      });
    });
    // Fungsi Ubah Data
    $(document).on('click', '.btn-submit-data', function(e) {
      idform = $(this).attr('idform');
      $('#formData_' + idform).validate({
        rules: {
          'judul[]': {
            required: true
          },
          'bagi_jawaban[]': {
            required: true
          },
          'jenis_pembahasan[]': {
            required: true
          },
          'sertifikat[]': {
            required: true
          },
          'mulai[]': {
            required: true
          },
          'selesai[]': {
            required: true
          },
          'waktu[]': {
            required: true,
            min: 1
          },
          'kkm[]': {
            required: true,
            min: 1
          },
          'tryout[]': {
            required: true
          }
        },
        messages: {
          'judul[]': {
            required: "Judul tidak boleh kosong"
          },
          'bagi_jawaban[]': {
            required: "Bagi jawaban tidak boleh kosong"
          },
          'jenis_pembahasan[]': {
            required: "Jenis pembahasan tidak boleh kosong"
          },
          'sertifikat[]': {
            required: "Sertifikat tidak boleh kosong"
          },
          'mulai[]': {
            required: "Mulai tidak boleh kosong"
          },
          'selesai[]': {
            required: "Selesai tidak boleh kosong"
          },
          'waktu[]': {
            required: "Waktu pengerjaan tidak boleh kosong",
            min: "Waktu pengerjaan tidak boleh kosong"
          },
          'kkm[]': {
            required: "KKM tidak boleh kosong",
            min: "KKM tidak boleh kosong",
            max: "Maximal 100"
          },
          'tryout[]': {
            required: "Jenis paket tidak boleh kosong"
          },
        },
        errorPlacement: function(error, element) {
          if (element.hasClass('_select2')) {
            element.parent().addClass('select2-error');
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
          } else {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
          }
        },
        highlight: function(element, errorClass, validClass) {
          $(element).addClass('is-invalid');
          if (element.tagName.toLowerCase() == 'select') {
            var x = element.getAttribute('id');
            y = $('#' + x).parent().addClass('select2-error');
          }
        },
        unhighlight: function(element, errorClass, validClass) {
          $(element).removeClass('is-invalid');
          if (element.tagName.toLowerCase() == 'select') {
            var x = element.getAttribute('id');
            y = $('#' + x).parent().removeClass('select2-error');
          }
        },
        submitHandler: function() {
          var formData = new FormData($('#formData_' + idform)[0]);
          var url = "{{ url('/updatepaketsoalmst') }}/" + idform;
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
            beforeSend: function() {
              $.LoadingOverlay("show");
            },
            success: function(response) {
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
            error: function(xhr, status) {
              alert('Error!!!');
            },
            complete: function() {
              $.LoadingOverlay("hide");
            }
          });
        }
      });
    });
    // Fungsi Add Data
    $('#_formData').validate({
      rules: {
        judul_add: {
          required: true
        },
        is_kkm_add: {
          required: true
        },
        is_acak_add: {
          required: true
        },
        bagi_jawaban_add: {
          required: true
        },
        jenis_pembahasan_add: {
          required: true
        },
        sertifikat_add: {
          required: true
        },
        waktu_add: {
          required: true,
          min: 1
        },
        kkm_add: {
          required: true,
          min: 1
        },
        mulai_add: {
          required: true
        },
        selesai_add: {
          required: true
        },
        tryout_add: {
          required: true
        }
      },
      messages: {
        judul_add: {
          required: "Judul tidak boleh kosong"
        },
        is_kkm_add: {
          required: "Tampilkan KKM harus dipilih"
        },
        is_acak_add: {
          required: "Acak soal harus dipilih"
        },
        bagi_jawaban_add: {
          required: "Bagi jawaban tidak boleh kosong"
        },
        jenis_pembahasan_add: {
          required: "Jenis pembahasan tidak boleh kosong"
        },
        sertifikat_add: {
          required: "Sertifikat tidak boleh kosong"
        },
        waktu_add: {
          required: "Waktu tidak boleh kosong",
          min: "Waktu pengerjaan tidak boleh kosong"
        },
        kkm_add: {
          required: "KKM tidak boleh kosong",
          min: "KKM tidak boleh kosong",
          max: "Maximal 100"
        },
        mulai_add: {
          required: "Mulai tidak boleh kosong"
        },
        selesai_add: {
          required: "Selesai tidak boleh kosong"
        },
        tryout_add: {
          required: "Jenis paket tidak boleh kosong"
        }
      },
      errorElement: 'span',
      errorPlacement: function(error, element) {
        if (element.hasClass('_select2')) {
          element.parent().addClass('select2-error');
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
        } else {
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
        }
      },
      highlight: function(element, errorClass, validClass) {
        $(element).addClass('is-invalid');
        if (element.tagName.toLowerCase() == 'select') {
          var x = element.getAttribute('id');
          y = $('#' + x).parent().addClass('select2-error');
        }
      },
      unhighlight: function(element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
        if (element.tagName.toLowerCase() == 'select') {
          var x = element.getAttribute('id');
          y = $('#' + x).parent().removeClass('select2-error');
        }
      },
      submitHandler: function() {
        var formData = new FormData($('#_formData')[0]);
        var url = "{{ url('storepaketsoalmst') }}";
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
          beforeSend: function() {
            $.LoadingOverlay("show");
          },
          success: function(response) {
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
          error: function(xhr, status) {
            alert('Error!!!');
          },
          complete: function() {
            $.LoadingOverlay("hide");
          }
        });
      }
    });
  });
</script>
@endsection