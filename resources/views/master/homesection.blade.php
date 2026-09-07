@extends('layouts.Adminlte3')

@section('header')
<link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/fontawesome-free/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('layout/adminlte3/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('layout/adminlte3/dist/css/adminlte.min.css') }}">
<style>
.type-badge {
    font-size: 11px; font-weight: 600; padding: 3px 10px;
    border-radius: 20px; display: inline-block;
}
.type-slider  { background: #eff6ff; color: #1d4ed8; }
.type-banner1 { background: #f0fdf4; color: #15803d; }
.type-banner2 { background: #fff7ed; color: #b45309; }

.status-badge {
    font-size: 11px; font-weight: 600; padding: 3px 10px;
    border-radius: 20px; display: inline-block;
}
.status-aktif    { background: #f0fdf4; color: #15803d; }
.status-nonaktif { background: #fef2f2; color: #b91c1c; }

.img-preview-thumb {
    width: 80px; height: 50px; object-fit: cover;
    border-radius: 6px; border: 1px solid #e5e7eb;
    cursor: pointer;
}

.preview-container {
    margin-top: 8px; display: none;
}
.preview-container img {
    max-width: 100%; border-radius: 8px;
    border: 1px solid #e5e7eb;
}

.current-img-wrap {
    margin-bottom: 10px; padding: 10px;
    background: #f9fafb; border-radius: 8px;
    border: 1px dashed #d1d5db;
}
.current-img-wrap img {
    max-height: 120px; border-radius: 6px;
    border: 1px solid #e5e7eb;
}
.current-img-label {
    font-size: 11px; color: #6b7280; margin-top: 6px;
}

.form-label-custom {
    font-size: 13px; font-weight: 600; color: #374151;
    margin-bottom: 6px; display: block;
}
.form-help {
    font-size: 11px; color: #9ca3af; margin-top: 4px;
}

.card-table { border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border: none; }
.card-table .card-body { padding: 20px; }

.btn-tambah {
    background: #2563eb; color: #fff; border: none;
    border-radius: 8px; padding: 8px 16px;
    font-size: 13px; font-weight: 600;
    display: inline-flex; align-items: center; gap: 6px;
    cursor: pointer;
}
.btn-tambah:hover { background: #1d4ed8; color: #fff; }

.sort-badge {
    width: 26px; height: 26px; border-radius: 6px;
    background: #f3f4f6; color: #374151;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700;
}

.modal-header-custom {
    background: #2563eb; color: #fff;
    border-radius: 8px 8px 0 0; padding: 14px 20px;
    display: flex; align-items: center; justify-content: space-between;
}
.modal-header-custom .modal-title { font-size: 15px; font-weight: 600; margin: 0; }
.modal-header-custom .close { color: #fff; opacity: 0.8; font-size: 20px; background: none; border: none; cursor: pointer; }
.modal-header-custom .close:hover { opacity: 1; }
</style>
@endsection

@section('contentheader')
<h1 class="m-0" style="font-size:20px;font-weight:600">Master Home Section</h1>
@endsection

@section('contentheadermenu')
<ol class="breadcrumb float-sm-right" style="font-size:13px">
    <li class="breadcrumb-item active">Home Section</li>
</ol>
@endsection

@section('content')
<section class="content">
<div class="container-fluid">

    {{-- INFO BOX --}}
    <div class="alert" style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:12px 16px;font-size:13px;color:#1e40af;margin-bottom:16px">
        <i class="fas fa-info-circle me-2"></i>
        <strong>Panduan:</strong>
        Tipe <b>Slider</b> akan tampil sebagai banner utama yang bisa scroll otomatis (bisa lebih dari satu).
        Tipe <b>Banner 1</b> dan <b>Banner 2</b> tampil berdampingan di bawah statistik (masing-masing hanya 1 yang aktif).
        Ukuran gambar yang direkomendasikan: <b>1200×400px</b> untuk Slider, <b>600×200px</b> untuk Banner.
    </div>

    <div class="card card-table">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div style="font-size:14px;font-weight:600;color:#1f2937">
                    <i class="fas fa-images" style="color:#3b82f6"></i>
                    Daftar Home Section
                </div>
                <button class="btn-tambah" data-toggle="modal" data-target="#modal-tambah">
                    <i class="fas fa-plus"></i> Tambah Section
                </button>
            </div>

            <table id="tabledata" class="table table-hover" style="font-size:13px">
                <thead>
                    <tr style="background:#f9fafb">
                        <th style="width:40px">No</th>
                        <th style="width:100px">Tipe</th>
                        <th>Judul</th>
                        <th style="width:120px">Gambar</th>
                        <th style="width:60px">Urutan</th>
                        <th style="width:90px">Status</th>
                        <th style="width:100px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $key)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @php $t = $key->type; @endphp
                            <span class="type-badge {{ $t == 'slider' ? 'type-slider' : ($t == 'banner1' ? 'type-banner1' : 'type-banner2') }}">
                                {{ $t == 'slider' ? 'Slider' : ($t == 'banner1' ? 'Banner 1' : 'Banner 2') }}
                            </span>
                        </td>
                        <td>
                            <div style="font-weight:600;color:#1f2937">{{ $key->title ?: '-' }}</div>
                            @if($key->button_link)
                            <div style="font-size:11px;color:#9ca3af;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:200px">
                                <i class="fas fa-link" style="font-size:10px"></i> {{ $key->button_link }}
                            </div>
                            @endif
                        </td>
                        <td>
                            @if($key->image)
                                <img src="{{ asset($key->image) }}"
                                     class="img-preview-thumb"
                                     onclick="showImgModal('{{ asset($key->image) }}', '{{ $key->title }}')"
                                     title="Klik untuk preview">
                            @else
                                <span style="font-size:11px;color:#9ca3af">Tidak ada gambar</span>
                            @endif
                        </td>
                        <td><span class="sort-badge">{{ $key->sort_order ?? 0 }}</span></td>
                        <td>
                            <span class="status-badge {{ $key->is_active ? 'status-aktif' : 'status-nonaktif' }}">
                                {{ $key->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning" style="border-radius:6px;padding:4px 8px"
                                    data-toggle="modal" data-target="#modal-edit-{{ $key->id }}"
                                    title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" style="border-radius:6px;padding:4px 8px"
                                    data-toggle="modal" data-target="#modal-hapus-{{ $key->id }}"
                                    title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</div>
</section>

{{-- ==================== MODAL TAMBAH ==================== --}}
<div class="modal fade" id="modal-tambah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:10px;overflow:hidden">
            <div class="modal-header-custom">
                <span class="modal-title"><i class="fas fa-plus-circle me-2"></i> Tambah Home Section</span>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="formAdd" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding:20px">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label-custom">Tipe <span class="text-danger">*</span></label>
                                <select name="type_add" class="form-control" style="border-radius:8px;font-size:13px">
                                    <option value="slider">Slider (Banner Utama)</option>
                                    <option value="banner1">Banner 1 (Kiri bawah statistik)</option>
                                    <option value="banner2">Banner 2 (Kanan bawah statistik)</option>
                                </select>
                                <div class="form-help">Slider bisa lebih dari satu, Banner 1 & 2 masing-masing hanya 1 aktif</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label-custom">Urutan</label>
                                <input type="number" name="sort_order_add" class="form-control" style="border-radius:8px;font-size:13px" value="0" min="0">
                                <div class="form-help">Angka lebih kecil tampil lebih dulu</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Judul</label>
                        <input type="text" name="title_add" class="form-control" style="border-radius:8px;font-size:13px" placeholder="Contoh: Promo Akhir Tahun">
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Deskripsi</label>
                        <textarea name="description_add" class="form-control" rows="2" style="border-radius:8px;font-size:13px" placeholder="Deskripsi singkat (opsional)"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label-custom">Teks Tombol</label>
                                <input type="text" name="button_text_add" class="form-control" style="border-radius:8px;font-size:13px" placeholder="Contoh: Lihat Paket">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label-custom">Link Tombol</label>
                                <input type="text" name="button_link_add" class="form-control" style="border-radius:8px;font-size:13px" placeholder="https://...">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Gambar <span class="text-danger">*</span></label>
                        <input type="file" name="image_add" id="image_add" class="form-control" accept="image/*" style="border-radius:8px;font-size:13px">
                        <div class="form-help">Format: JPG, PNG, WEBP. Rekomendasi ukuran: <b>1200×400px</b> (Slider) / <b>600×200px</b> (Banner)</div>
                        <div class="preview-container" id="preview_add">
                            <img id="preview_add_img" src="" alt="Preview">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label-custom">Status</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active_add" value="1" id="add_aktif" checked>
                                <label class="form-check-label" for="add_aktif" style="font-size:13px">Aktif</label>
                            </div>
                            <div class="form-check" style="margin-left:16px">
                                <input class="form-check-input" type="radio" name="is_active_add" value="0" id="add_nonaktif">
                                <label class="form-check-label" for="add_nonaktif" style="font-size:13px">Nonaktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="padding:14px 20px;background:#f9fafb">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius:8px;font-size:13px">Batal</button>
                    <button type="submit" class="btn btn-primary" style="border-radius:8px;font-size:13px;background:#2563eb;border-color:#2563eb">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== MODAL EDIT ==================== --}}
@foreach($data as $key)
<div class="modal fade" id="modal-edit-{{ $key->id }}">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:10px;overflow:hidden">
            <div class="modal-header-custom" style="background:#f59e0b">
                <span class="modal-title"><i class="fas fa-edit me-2"></i> Edit: {{ $key->title ?: 'Section #'.$key->id }}</span>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="formEdit_{{ $key->id }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding:20px">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label-custom">Tipe <span class="text-danger">*</span></label>
                                <select name="type[]" class="form-control" style="border-radius:8px;font-size:13px">
                                    <option value="slider"  {{ $key->type=='slider'  ? 'selected' : '' }}>Slider (Banner Utama)</option>
                                    <option value="banner1" {{ $key->type=='banner1' ? 'selected' : '' }}>Banner 1 (Kiri bawah statistik)</option>
                                    <option value="banner2" {{ $key->type=='banner2' ? 'selected' : '' }}>Banner 2 (Kanan bawah statistik)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label-custom">Urutan</label>
                                <input type="number" name="sort_order[]" class="form-control" style="border-radius:8px;font-size:13px" value="{{ $key->sort_order ?? 0 }}" min="0">
                                <div class="form-help">Angka lebih kecil tampil lebih dulu</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Judul</label>
                        <input type="text" name="title[]" class="form-control" style="border-radius:8px;font-size:13px" value="{{ $key->title }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Deskripsi</label>
                        <textarea name="description[]" class="form-control" rows="2" style="border-radius:8px;font-size:13px">{{ $key->description }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label-custom">Teks Tombol</label>
                                <input type="text" name="button_text[]" class="form-control" style="border-radius:8px;font-size:13px" value="{{ $key->button_text }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label-custom">Link Tombol</label>
                                <input type="text" name="button_link[]" class="form-control" style="border-radius:8px;font-size:13px" value="{{ $key->button_link }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label-custom">Gambar</label>
                        @if($key->image)
                        <div class="current-img-wrap">
                            <div style="font-size:11px;color:#6b7280;margin-bottom:6px"><i class="fas fa-image"></i> Gambar saat ini:</div>
                            <img src="{{ asset($key->image) }}" alt="{{ $key->title }}">
                            <div class="current-img-label">Biarkan kosong jika tidak ingin mengganti gambar</div>
                        </div>
                        @endif
                        <input type="file" name="image[]" id="image_edit_{{ $key->id }}" class="form-control" accept="image/*" style="border-radius:8px;font-size:13px"
                               data-preview="preview_edit_{{ $key->id }}">
                        <div class="form-help">Format: JPG, PNG, WEBP. Rekomendasi: <b>1200×400px</b> (Slider) / <b>600×200px</b> (Banner)</div>
                        <div class="preview-container" id="preview_edit_{{ $key->id }}">
                            <img id="preview_edit_img_{{ $key->id }}" src="" alt="Preview baru">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label-custom">Status</label>
                        <div class="d-flex">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active[]" value="1" id="edit_aktif_{{ $key->id }}" {{ $key->is_active ? 'checked' : '' }}>
                                <label class="form-check-label" for="edit_aktif_{{ $key->id }}" style="font-size:13px">Aktif</label>
                            </div>
                            <div class="form-check" style="margin-left:16px">
                                <input class="form-check-input" type="radio" name="is_active[]" value="0" id="edit_nonaktif_{{ $key->id }}" {{ !$key->is_active ? 'checked' : '' }}>
                                <label class="form-check-label" for="edit_nonaktif_{{ $key->id }}" style="font-size:13px">Nonaktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="padding:14px 20px;background:#f9fafb">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius:8px;font-size:13px">Batal</button>
                    <button type="button" class="btn btn-warning btn-update" data-id="{{ $key->id }}" style="border-radius:8px;font-size:13px;color:#fff">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- ==================== MODAL HAPUS ==================== --}}
@foreach($data as $key)
<div class="modal fade" id="modal-hapus-{{ $key->id }}">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius:10px;overflow:hidden">
            <div class="modal-header-custom" style="background:#ef4444">
                <span class="modal-title"><i class="fas fa-trash me-2"></i> Hapus Section</span>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="padding:20px;text-align:center">
                @if($key->image)
                <img src="{{ asset($key->image) }}" style="max-width:100%;border-radius:8px;margin-bottom:12px;max-height:80px;object-fit:cover">
                @endif
                <p style="font-size:14px;color:#374151;margin:0">
                    Hapus section <strong>{{ $key->title ?: 'ini' }}</strong>?
                </p>
                <p style="font-size:12px;color:#9ca3af;margin-top:4px">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer" style="padding:12px 20px;background:#f9fafb;justify-content:center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius:8px;font-size:13px">Batal</button>
                <button type="button" class="btn btn-danger btn-hapus" data-id="{{ $key->id }}" style="border-radius:8px;font-size:13px">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach

{{-- ==================== MODAL PREVIEW GAMBAR ==================== --}}
<div class="modal fade" id="modal-img-preview">
    <div class="modal-dialog modal-lg" style="display:flex;align-items:center;justify-content:center">
        <div class="modal-content" style="border-radius:10px;overflow:hidden;background:#000">
            <div class="modal-header" style="background:#1f2937;border:none;padding:10px 16px">
                <h6 class="modal-title" id="imgPreviewTitle" style="color:#fff;margin:0;font-size:14px"></h6>
                <button data-dismiss="modal" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer">&times;</button>
            </div>
            <div class="modal-body" style="padding:0;text-align:center;background:#111">
                <img id="imgPreviewSrc" src="" style="max-width:100%;max-height:70vh;object-fit:contain">
            </div>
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
$(document).ready(function () {

    // ======== DATATABLE ========
    $('#tabledata').DataTable({
        responsive: true,
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            paginate: { previous: 'Prev', next: 'Next' },
            emptyTable: 'Tidak ada data',
            zeroRecords: 'Data tidak ditemukan'
        },
        columnDefs: [
            { orderable: false, targets: [3, 6] }
        ]
    });

    // ======== PREVIEW GAMBAR SAAT PILIH FILE ========
    $(document).on('change', 'input[type=file][accept="image/*"]', function () {
        const file = this.files[0];
        if (!file) return;

        const previewId = $(this).data('preview') || 'preview_add';
        const imgId = previewId.replace('preview_', 'preview_img_').replace('preview_add', 'preview_add_img');

        const reader = new FileReader();
        reader.onload = function (e) {
            $('#' + previewId).show();
            $('#' + imgId).attr('src', e.target.result);
        };
        reader.readAsDataURL(file);
    });

    // ======== AJAX ADD ========
    $('#formAdd').submit(function (e) {
        e.preventDefault();
        const btn = $(this).find('[type=submit]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: "{{ url('master/homesection/store') }}",
            type: "POST",
            data: new FormData(this),
            contentType: false,
            processData: false,
            success: function (res) {
                if (res.status) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: res.message });
                    btn.prop('disabled', false).html('<i class="fas fa-save"></i> Simpan');
                }
            },
            error: function () {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan, coba lagi.' });
                btn.prop('disabled', false).html('<i class="fas fa-save"></i> Simpan');
            }
        });
    });

    // ======== AJAX UPDATE ========
    $(document).on('click', '.btn-update', function () {
        const id = $(this).data('id');
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

        $.ajax({
            url: "{{ url('master/homesection/update') }}/" + id,
            type: "POST",
            data: new FormData($('#formEdit_' + id)[0]),
            contentType: false,
            processData: false,
            success: function (res) {
                if (res.status) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: res.message });
                    btn.prop('disabled', false).html('<i class="fas fa-save"></i> Simpan Perubahan');
                }
            },
            error: function () {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan, coba lagi.' });
                btn.prop('disabled', false).html('<i class="fas fa-save"></i> Simpan Perubahan');
            }
        });
    });

    // ======== AJAX DELETE ========
    $(document).on('click', '.btn-hapus', function () {
        const id = $(this).data('id');
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.ajax({
            url: "{{ url('master/homesection/delete') }}/" + id,
            type: "POST",
            data: { _token: "{{ csrf_token() }}" },
            success: function (res) {
                if (res.status) {
                    Swal.fire({ icon: 'success', title: 'Dihapus!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                }
            },
            error: function () {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal menghapus data.' });
                btn.prop('disabled', false).html('Ya, Hapus');
            }
        });
    });

});

// ======== PREVIEW GAMBAR BESAR ========
function showImgModal(src, title) {
    $('#imgPreviewSrc').attr('src', src);
    $('#imgPreviewTitle').text(title || 'Preview Gambar');
    $('#modal-img-preview').modal('show');
}
</script>
@endsection