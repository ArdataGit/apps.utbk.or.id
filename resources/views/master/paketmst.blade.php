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
    <h1 class="m-0">Paket</h1>
@endsection

@section('contentheadermenu')
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item active">Paket</li>
    </ol>
@endsection

@section('content')
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <!-- Tombol Tambah -->
                        <span data-toggle="tooltip" data-placement="left" title="Tambah Data">
                            <button data-toggle="modal" data-target="#modal-tambah" type="button" class="btn btn-sm btn-primary mb-3">
                                <i class="fa fa-plus" aria-hidden="true"></i>
                            </button>
                        </span>
                      
                      <div class="row mb-3" style="justify-content:end;">
                        <div class="col-sm-4">
                            <form method="GET" action="{{ url()->current() }}">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari judul paket..." 
                                           value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                        <!-- Tabel -->
                        <table id="tabledata" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th width="4%">No</th>
                                    <th>Judul</th>
                                    <th>Keterangan</th>
                                    <th>Harga</th>
                                    <th>Masa Aktif</th>
                                    <!-- <th>Limit</th> -->
                                    <th>Jumlah Terjual</th>
                                    <th>Jumlah Paket</th>
                                    <th>Jumlah Materi</th>
                                    <th width="18%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $key)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $key->judul }}</td>
                                        <td>{!! $key->ket !!}</td>
                                        <td class="_bold _align_right">
                                            <span class="d-none">{{ $key->harga }}</span>
                                            {{ $key->is_gratis == 1 ? 'Gratis' : formatRupiah($key->harga) }}
                                        </td>
                                      <td class="text-center">
                                          @if($key->satuan_masa_aktif == 'unlimited')
                                              <span class="badge badge-success">Unlimited</span>
                                          @elseif($key->masa_aktif)
                                              <span class="badge badge-info">
                                                  {{ $key->masa_aktif }}
                                                  {{ ucfirst($key->satuan_masa_aktif) }}
                                              </span>
                                          @else
                                              -
                                          @endif
                                      </td>
                                       <!-- <td class="text-center">{{ $key->limit }}</td> -->

                                        @php
                                            $cekdata = App\Models\Transaksi::where('fk_paket_mst', $key->id)
                                                                          ->where('status', 1)
                                                                          ->get();
                                        @endphp

                                        <td class="text-center">{{ $cekdata->count() }}</td>
                                        <td class="text-center">{{ $key->paket_dtl_r()->count() }}</td>
                                        <td class="text-center">{{ $key->video_r()->count() }}</td>

                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-info copy-paket-url" 
                                                        data-url="{{ url('paketdetail') }}/{{ Crypt::encrypt($key->id) }}" 
                                                        title="Salin URL Paket">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                                <a href="{{ url('paketfitur') }}/{{ $key->id }}" class="btn btn-sm btn-outline-primary" title="Fitur">
                                                    <i class="fas fa-list-ol"></i>
                                                </a>
                                                <a href="{{ url('paketmateri') }}/{{ $key->id }}" class="btn btn-sm btn-outline-primary" title="Materi">
                                                    <i class="far fa-newspaper"></i>
                                                </a>
                                                <a href="{{ url('paketzoom') }}/{{ $key->id }}" class="btn btn-sm btn-outline-primary" title="Zoom">
                                                    <i class="fas fa-chalkboard-teacher"></i>
                                                </a>
                                                <a href="{{ url('paketdtl') }}/{{ $key->id }}" class="btn btn-sm btn-outline-success" title="Detail Paket">
                                                    <i class="fas fa-th-list"></i>
                                                </a>
                                                <button data-toggle="modal" data-target="#modal-edit-{{ $key->id }}"
                                                        class="btn btn-sm btn-outline-warning" title="Ubah Data">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                @if(count($cekdata) <= 0)
                                                    <button data-toggle="modal" data-target="#modal-hapus-{{ $key->id }}"
                                                            class="btn btn-sm btn-outline-danger" title="Hapus Data">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-outline-danger" disabled
                                                            title="Data tidak bisa dihapus karena sudah ada yang membeli paket ini">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
              
                        </table>
          <div class="d-flex justify-content-center mt-4">
    {{ $data->appends(request()->query())->links() }}
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ======================================== MODAL EDIT & HAPUS ======================================== --}}
@foreach($data as $key)
    <!-- Modal Edit -->
    <div class="modal fade" id="modal-edit-{{ $key->id }}">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Ubah Data</h4>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formData_{{ $key->id }}" class="form-horizontal">
                    @csrf
                    <div class="modal-body">

                        <div class="form-group">
                            <label>Kategori Paket<span class="bintang">*</span></label>
                            <select class="form-control fk_paket_kategori_edit"
                                    name="fk_paket_kategori"
                                    id="fk_paket_kategori_{{ $key->id }}"
                                    data-idsub="fk_paket_subkategori_{{ $key->id }}"
                                    required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategori as $keydata)
                                    <option value="{{ $keydata->id }}"
                                        {{ $keydata->id == $key->fk_paket_kategori ? 'selected' : '' }}>
                                        {{ $keydata->judul }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="invalid-feedback d-block err-fk_paket_kategori_{{ $key->id }}"></span>
                        </div>

                        @php
                            $subkategori = App\Models\PaketSubkategori::where('fk_paket_kategori', $key->fk_paket_kategori)->get();
                        @endphp
                        <div class="form-group">
                            <label>Subkategori Paket<span class="bintang">*</span></label>
                            <select class="form-control"
                                    name="fk_paket_subkategori"
                                    id="fk_paket_subkategori_{{ $key->id }}"
                                    required>
                                <option value="">-- Pilih Subkategori --</option>
                                @foreach($subkategori as $keydata)
                                    <option value="{{ $keydata->id }}"
                                        {{ $keydata->id == $key->fk_paket_subkategori ? 'selected' : '' }}>
                                        {{ $keydata->judul }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="invalid-feedback d-block err-fk_paket_subkategori_{{ $key->id }}"></span>
                        </div>

                        <div class="form-group">
                            <label>Judul<span class="bintang">*</span></label>
                            <input type="text" class="form-control"
                                   id="judul_{{ $key->id }}"
                                   name="judul"
                                   placeholder="Judul"
                                   value="{{ $key->judul }}"
                                   required>
                            <span class="invalid-feedback d-block err-judul_{{ $key->id }}"></span>
                        </div>

                        <div class="form-group">
                            <label>Paket Gratis<span class="bintang">*</span></label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input is_gratis_edit"
                                       type="radio"
                                       name="is_gratis_{{ $key->id }}"
                                       value="1"
                                       data-harga="form-harga-{{ $key->id }}"
                                       {{ $key->is_gratis == 1 ? 'checked' : '' }}>
                                <label class="form-check-label">Ya</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input is_gratis_edit"
                                       type="radio"
                                       name="is_gratis_{{ $key->id }}"
                                       value="0"
                                       data-harga="form-harga-{{ $key->id }}"
                                       {{ $key->is_gratis == 0 ? 'checked' : '' }}>
                                <label class="form-check-label">Tidak</label>
                            </div>
                        </div>

                        <div class="form-group {{ $key->is_gratis == 1 ? 'd-none' : '' }}"
                             id="form-harga-{{ $key->id }}">
                            <label>Harga<span class="bintang">*</span></label>
                            <input type="number" class="form-control"
                                   id="harga_{{ $key->id }}"
                                   name="harga"
                                   placeholder="Harga"
                                   value="{{ $key->harga }}"
                                   min="20000">
                            <span class="invalid-feedback d-block err-harga_{{ $key->id }}"></span>
                        </div>

                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="ket"
                                      id="ket_{{ $key->id }}"
                                      rows="5"
                                      class="form-control content_"
                                      placeholder="Keterangan">{{ $key->ket }}</textarea>
                        </div>
						<div class="form-group">
                          <label>Masa Aktif<span class="bintang">*</span></label>
                          <div class="row">
                              <div class="col-md-6">
                                  <input type="number"
                                         class="form-control"
                                         name="masa_aktif"
                                         id="masa_aktif_{{ $key->id }}"
                                         value="{{ $key->masa_aktif }}"
                                         min="1">
                              </div>
                              <div class="col-md-6">
                                  <select class="form-control"
                                          name="satuan_masa_aktif"
                                          id="satuan_masa_aktif_{{ $key->id }}">
                                      <option value="hari" {{ $key->satuan_masa_aktif=='hari'?'selected':'' }}>Hari</option>
                                      <option value="bulan" {{ $key->satuan_masa_aktif=='bulan'?'selected':'' }}>Bulan</option>
                                      <option value="tahun" {{ $key->satuan_masa_aktif=='tahun'?'selected':'' }}>Tahun</option>
                                      <option value="jam" {{ $key->satuan_masa_aktif=='jam'?'selected':'' }}>Jam</option>
                                      <option value="unlimited" {{ $key->satuan_masa_aktif=='unlimited'?'selected':'' }}>Unlimited</option>
                                  </select>
                              </div>
                          </div>
                      </div>
                        <div class="form-group">
                            <label>Tampil</label>
                            <select name="status" id="status_{{ $key->id }}" class="form-control">
                                <option value="0" {{ $key->status == 0 ? 'selected' : '' }}>Tidak</option>
                                <option value="1" {{ $key->status == 1 ? 'selected' : '' }}>Ya</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <label class="ket-bintang">Bertanda <span class="bintang">*</span> Wajib diisi</label>
                        <button type="button"
                                class="btn btn-danger btn-submit-edit"
                                data-id="{{ $key->id }}">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="modal-hapus-{{ $key->id }}">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Konfirmasi</h4>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h6>Apakah anda ingin menghapus paket {{ $key->judul }}?</h6>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="button"
                            class="btn btn-danger btn-hapus"
                            data-id="{{ $key->id }}">Hapus</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

{{-- Modal Tambah --}}
<div class="modal fade" id="modal-tambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Data</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="_formData" class="form-horizontal">
                @csrf
                <div class="modal-body">

                    <div class="form-group">
                        <label>Kategori Paket<span class="bintang">*</span></label>
                        <select class="form-control"
                                name="fk_paket_kategori_add"
                                id="fk_paket_kategori_add"
                                required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $keydata)
                                <option value="{{ $keydata->id }}">{{ $keydata->judul }}</option>
                            @endforeach
                        </select>
                        <span class="invalid-feedback d-block" id="err-fk_paket_kategori_add"></span>
                    </div>

                    <div class="form-group">
                        <label>Subkategori Paket<span class="bintang">*</span></label>
                        <select class="form-control"
                                name="fk_paket_subkategori_add"
                                id="fk_paket_subkategori_add"
                                required>
                            <option value="">-- Pilih Subkategori --</option>
                        </select>
                        <span class="invalid-feedback d-block" id="err-fk_paket_subkategori_add"></span>
                    </div>

                    <div class="form-group">
                        <label>Judul<span class="bintang">*</span></label>
                        <input type="text" class="form-control"
                               id="judul_add"
                               name="judul_add"
                               placeholder="Judul"
                               required>
                        <span class="invalid-feedback d-block" id="err-judul_add"></span>
                    </div>

                    <div class="form-group">
                        <label>Paket Gratis<span class="bintang">*</span></label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input is_gratis_add"
                                   type="radio"
                                   name="is_gratis_add"
                                   value="1"
                                   data-harga="form-harga-add">
                            <label class="form-check-label">Ya</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input is_gratis_add"
                                   type="radio"
                                   name="is_gratis_add"
                                   value="0"
                                   data-harga="form-harga-add">
                            <label class="form-check-label">Tidak</label>
                        </div>
                        <span class="invalid-feedback d-block" id="err-is_gratis_add"></span>
                    </div>

                    <div class="form-group d-none" id="form-harga-add">
                        <label>Harga<span class="bintang">*</span></label>
                        <input type="number" class="form-control"
                               id="harga_add"
                               name="harga_add"
                               placeholder="Harga"
                               value="0"
                               min="20000">
                        <span class="invalid-feedback d-block" id="err-harga_add"></span>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="ket_add"
                                  id="ket_add"
                                  rows="5"
                                  class="form-control content_"
                                  placeholder="Keterangan"></textarea>
                    </div>
                  	<div class="form-group">
                    <label>Masa Aktif<span class="bintang">*</span></label>
                    <div class="row">
                        <div class="col-md-6">
                            <input type="number"
                                   class="form-control"
                                   name="masa_aktif_add"
                                   id="masa_aktif_add"
                                   placeholder="Contoh: 30"
                                   min="1">
                        </div>
                        <div class="col-md-6">
                            <select class="form-control"
                                    name="satuan_masa_aktif_add"
                                    id="satuan_masa_aktif_add">
                                <option value="hari">Hari</option>
                                <option value="bulan">Bulan</option>
                                <option value="tahun">Tahun</option>
                                <option value="jam">Jam</option>
                                <option value="unlimited">Unlimited</option>
                            </select>
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" id="err-masa_aktif_add"></span>
                </div>

                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <label class="ket-bintang">Bertanda <span class="bintang">*</span> Wajib diisi</label>
                    <button type="button" class="btn btn-danger" id="btn-tambah-submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('footer')
<script src="{{ asset('layout/adminlte3/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/jquery-validation/additional-methods.min.js') }}"></script>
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
<script src="{{ asset('layout/adminlte3/dist/js/adminlte.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.2.3/flatpickr.js"></script>
<script src="{{ asset('plugins/ckeditor/ckeditor.js') }}" referrerpolicy="origin"></script>
<script src="{{ asset('layout/adminlte3/plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}"></script>

<script>
// ============================================================
// HELPER FUNCTIONS
// ============================================================
function showLoading() {
    // Sesuaikan jika kamu pakai LoadingOverlay versi non-jQuery
    if (typeof $.LoadingOverlay === 'function') $.LoadingOverlay("show");
}
function hideLoading() {
    if (typeof $.LoadingOverlay === 'function') $.LoadingOverlay("hide");
}

function reloadPage(delay = 1000) {
    setTimeout(() => location.reload(), delay);
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

// ============================================================
// CLEAR ERROR MESSAGES
// ============================================================
function clearErrors(formId) {
    document.querySelectorAll(`#${formId} .invalid-feedback`).forEach(el => el.textContent = '');
    document.querySelectorAll(`#${formId} .is-invalid`).forEach(el => el.classList.remove('is-invalid'));
}

function showError(elId, message) {
    const el = document.getElementById(elId);
    if (el) {
        el.classList.add('is-invalid');
        const err = document.querySelector(`.err-${elId}`) || document.getElementById(`err-${elId}`);
        if (err) err.textContent = message;
    }
}

// ============================================================
// FETCH SUBKATEGORI
// ============================================================
function fetchSubkategori(kategoriId, targetSelectId, selectedId = null) {
    fetch("{{ url('getsubkategori') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken()
        },
        body: JSON.stringify({ val: kategoriId })
    })
    .then(res => res.json())
    .then(response => {
        const select = document.getElementById(targetSelectId);
        select.innerHTML = '<option value="">-- Pilih Subkategori --</option>';
        if (response.status && response.datasub) {
            response.datasub.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.text;
                if (selectedId && item.id == selectedId) opt.selected = true;
                select.appendChild(opt);
            });
        }
    })
    .catch(err => console.error('Fetch subkategori error:', err));
}

// ============================================================
// TOGGLE HARGA
// ============================================================
function initGratisToggle() {
    // Tambah
    document.querySelectorAll('.is_gratis_add').forEach(radio => {
        radio.addEventListener('change', function () {
            const hargaBox = document.getElementById(this.dataset.harga);
            if (this.value === '1') hargaBox.classList.add('d-none');
            else hargaBox.classList.remove('d-none');
        });
    });

    // Edit
    document.querySelectorAll('.is_gratis_edit').forEach(radio => {
        radio.addEventListener('change', function () {
            const hargaBox = document.getElementById(this.dataset.harga);
            if (this.value === '1') hargaBox.classList.add('d-none');
            else hargaBox.classList.remove('d-none');
        });
    });
}

// ============================================================
// KATEGORI CHANGE → LOAD SUBKATEGORI
// ============================================================
function initKategoriChange() {
    // Tambah
    const katAdd = document.getElementById('fk_paket_kategori_add');
    if (katAdd) {
        katAdd.addEventListener('change', function () {
            fetchSubkategori(this.value, 'fk_paket_subkategori_add');
        });
    }

    // Edit (semua modal edit)
    document.querySelectorAll('.fk_paket_kategori_edit').forEach(select => {
        select.addEventListener('change', function () {
            const subId = this.dataset.idsub;
            fetchSubkategori(this.value, subId);
        });
    });
}

// ============================================================
// VALIDASI TAMBAH
// ============================================================
function validateTambah() {
    clearErrors('_formData');
    let valid = true;
    const masaAktif = document.getElementById('masa_aktif_add');
    const satuan = document.getElementById('satuan_masa_aktif_add');

    if (satuan.value !== 'unlimited') {
        if (!masaAktif.value || parseInt(masaAktif.value) <= 0) {
            showError('masa_aktif_add', 'Masa aktif harus diisi');
            valid = false;
        }
    }
    const kategori = document.getElementById('fk_paket_kategori_add');
    const subkategori = document.getElementById('fk_paket_subkategori_add');
    const judul = document.getElementById('judul_add');
    const isGratis = document.querySelector('input[name="is_gratis_add"]:checked');
    const harga = document.getElementById('harga_add');
    const hargaBox = document.getElementById('form-harga-add');

    if (!kategori.value) {
        showError('fk_paket_kategori_add', 'Kategori paket tidak boleh kosong');
        valid = false;
    }
    if (!subkategori.value) {
        showError('fk_paket_subkategori_add', 'Subkategori paket tidak boleh kosong');
        valid = false;
    }
    if (!judul.value.trim()) {
        showError('judul_add', 'Judul tidak boleh kosong');
        valid = false;
    }
    if (!isGratis) {
        const errEl = document.getElementById('err-is_gratis_add');
        if (errEl) errEl.textContent = 'Paket gratis harus dipilih';
        valid = false;
    }
    if (isGratis && isGratis.value === '0' && !hargaBox.classList.contains('d-none')) {
        if (!harga.value || parseInt(harga.value) < 20000) {
            showError('harga_add', 'Harga minimal 20000');
            valid = false;
        }
    }

    return valid;
}

// ============================================================
// VALIDASI EDIT
// ============================================================
function validateEdit(id) {
    clearErrors(`formData_${id}`);
    let valid = true;
    const masaAktif = document.getElementById(`masa_aktif_${id}`);
    const satuan = document.getElementById(`satuan_masa_aktif_${id}`);

    if (satuan.value !== 'unlimited') {
        if (!masaAktif.value || parseInt(masaAktif.value) <= 0) {
            showError(`masa_aktif_${id}`, 'Masa aktif harus diisi');
            valid = false;
        }
    }
    const kategori = document.getElementById(`fk_paket_kategori_${id}`);
    const subkategori = document.getElementById(`fk_paket_subkategori_${id}`);
    const judul = document.getElementById(`judul_${id}`);
    const harga = document.getElementById(`harga_${id}`);
    const hargaBox = document.getElementById(`form-harga-${id}`);

    if (!kategori.value) {
        showError(`fk_paket_kategori_${id}`, 'Kategori paket tidak boleh kosong');
        valid = false;
    }
    if (!subkategori.value) {
        showError(`fk_paket_subkategori_${id}`, 'Subkategori paket tidak boleh kosong');
        valid = false;
    }
    if (!judul.value.trim()) {
        showError(`judul_${id}`, 'Judul tidak boleh kosong');
        valid = false;
    }
    if (!hargaBox.classList.contains('d-none')) {
        if (!harga.value || parseInt(harga.value) < 20000) {
            showError(`harga_${id}`, 'Harga minimal 20000');
            valid = false;
        }
    }

    return valid;
}

// ============================================================
// AJAX TAMBAH
// ============================================================
function initTambah() {
    document.getElementById('btn-tambah-submit').addEventListener('click', function () {
        if (!validateTambah()) return;

        // Ambil nilai CKEditor jika ada
        if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['ket_add']) {
            document.getElementById('ket_add').value = CKEDITOR.instances['ket_add'].getData();
        }

        const formData = new FormData(document.getElementById('_formData'));

        showLoading();
        fetch("{{ url('storeeventmst') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': getCsrfToken() },
            body: formData
        })
        .then(res => res.json())
        .then(response => {
            if (response.status === true) {
                Swal.fire({ html: response.message, icon: 'success', showConfirmButton: false });
                reloadPage(1000);
            } else {
                Swal.fire({ html: response.message, icon: 'error', confirmButtonText: 'Ok' });
            }
        })
        .catch(() => alert('Error!!!'))
        .finally(() => hideLoading());
    });
}

// ============================================================
// AJAX EDIT
// ============================================================
function initEdit() {
    document.querySelectorAll('.btn-submit-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            if (!validateEdit(id)) return;

            // Ambil nilai CKEditor jika ada
            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[`ket_${id}`]) {
                document.getElementById(`ket_${id}`).value = CKEDITOR.instances[`ket_${id}`].getData();
            }

            const formData = new FormData(document.getElementById(`formData_${id}`));

            // Tambahkan is_gratis karena name-nya unik per ID
            const isGratis = document.querySelector(`input[name="is_gratis_${id}"]:checked`);
            if (isGratis) formData.append('is_gratis', isGratis.value);

            showLoading();
            fetch(`{{ url('/updateeventmst') }}/${id}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': getCsrfToken() },
                body: formData
            })
            .then(res => res.json())
            .then(response => {
                if (response.status === true) {
                    Swal.fire({ html: response.message, icon: 'success', showConfirmButton: false });
                    reloadPage(1000);
                } else {
                    Swal.fire({ html: response.message, icon: 'error', confirmButtonText: 'Ok' });
                }
            })
            .catch(() => alert('Error!!!'))
            .finally(() => hideLoading());
        });
    });
}

// ============================================================
// AJAX HAPUS (tetap pakai event delegation vanilla JS)
// ============================================================
function initHapus() {
    document.querySelectorAll('.btn-hapus').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            showLoading();
            fetch(`{{ url('/hapuseventmst') }}/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': getCsrfToken(),
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(res => res.json())
            .then(response => {
                if (response.status === true) {
                    Swal.fire({ html: response.message, icon: 'success', showConfirmButton: false });
                    reloadPage(1000);
                } else {
                    Swal.fire({ html: response.message, icon: 'error', confirmButtonText: 'Ok' });
                }
            })
            .catch(() => alert('Error!!!'))
            .finally(() => hideLoading());
        });
    });
}

// ============================================================
// INIT SEMUA
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
    initGratisToggle();
    initKategoriChange();
    initTambah();
    initEdit();
    initHapus();

    // Salin URL Paket
    document.querySelectorAll('.copy-paket-url').forEach(btn => {
        btn.addEventListener('click', function() {
            const url = this.getAttribute('data-url');
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(() => {
                    Swal.fire({ html: 'URL Paket berhasil disalin!', icon: 'success', timer: 1500, showConfirmButton: false });
                }).catch(() => {
                    fallbackCopyTextToClipboard(url);
                });
            } else {
                fallbackCopyTextToClipboard(url);
            }
        });
    });

    function fallbackCopyTextToClipboard(text) {
        var textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.top = "0";
        textArea.style.left = "0";
        textArea.style.position = "fixed";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        try {
            document.execCommand('copy');
            Swal.fire({ html: 'URL Paket berhasil disalin!', icon: 'success', timer: 1500, showConfirmButton: false });
        } catch (err) {
            Swal.fire({ html: 'Gagal menyalin URL Paket', icon: 'error' });
        }
        document.body.removeChild(textArea);
    }

    // CKEditor untuk semua textarea .content_
    if (typeof CKEDITOR !== 'undefined') {
        document.querySelectorAll('.content_').forEach(el => {
            CKEDITOR.replace(el.id);
        });
    }
});
</script>
@endsection