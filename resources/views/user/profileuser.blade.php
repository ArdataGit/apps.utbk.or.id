@extends('layouts.Skydash')
<!-- partial -->
@section('content')
<style>
  .select2-container--default .select2-selection--single {
      border: 1px solid #CED4DA !important;
  }
  .select2-container .select2-selection--single .select2-selection__rendered {
    padding-left: 0px !important;
  }
  .custom-file-label {
    padding: 0.375rem 20px;
  }
  .akun-saya .nav-item{
    width:100%;
    margin-right:0px;
  }
  .akun-saya .nav-item .btn{
    text-align:left;
    border-radius:0px;
    border:0px;
    padding: 1rem 1.75rem;
  }
  .akun-saya .nav-pills{
    border-bottom:unset;
  }
  .akun-saya .nav-link.active {
    background: #e2f8f7 !important;
    color: #49c1bf !important;
    font-weight: bold;
  }
  .akun-saya .nav-link:hover{
    background: #e2f8f7 !important;
    color: #49c1bf !important;
  }
  .akun-saya .nav-link:focus{
    box-shadow:unset !important;
  }
</style>

<!-- CSS Eksternal -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.2.3/flatpickr.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.2.3/themes/dark.css">

<div class="content-wrapper">
  <div class="row">
    <div class="col-md-12 grid-margin stretch-card">
      <div class="cardx card-border w-100">
        <div class="card-bodyx">
          <div class="row">
            <div class="col-md-12 mb-4">
              <div class="card card-border profile-cover">
                <div class="card-body">
                  <div class="d-flex align-items-end" style="">
                    <a target="_blank" href="{{ Auth::user()->photo ? asset(Auth::user()->photo) : asset('image/global/unknown_user.png') }}">
                      <img class="img-sm rounded-circle" src="{{ Auth::user()->photo ? asset(Auth::user()->photo) : asset('image/global/unknown_user.png') }}" alt="profile">
                    </a>
                    <div class="ms-4 pb-4">
                      <h6 class="mb-1 text-blackgreen fs-3 fw-bold">{{ Auth::user()->name }}</h6>
                      <div class="text-muted mb-0 text-sm">{{ Auth::user()->username }}</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Sidebar Menu -->
            <div class="col-md-3 mb-3 mb-sm-0">
              <div class="card card-border">
                <div class="card-body" style="padding: 0px;">
                  <div class="akun-saya">
                    <ul class="nav nav-pills py-3" role="tablist">
                      <li class="nav-item">
                        <a class="btn btn-sm btn-light nav-link active" data-toggle="pill" href="#akuntab"><i class="fa fa-address-book-o me-2"></i> Akun</a>
                      </li>
                      <li class="nav-item">
                        <a class="btn btn-sm btn-light nav-link" data-toggle="pill" href="#profiltab"><i class="fa fa-user-o me-2"></i> Profil</a>
                      </li>
                      <li class="nav-item">
                        <a class="btn btn-sm btn-light nav-link" data-toggle="pill" href="#passwordtab"><i class="ti-key me-2"></i> Ubah Password</a>
                      </li>
                      <li class="nav-item">
                        <a class="btn btn-sm btn-light nav-link" data-toggle="pill" href="#vouchertab"><i class="ti-credit-card me-2"></i> Voucher</a>
                      </li>
                      <li class="nav-item">
                        <a class="btn btn-sm btn-light nav-link" data-toggle="pill" href="#activitytab">
                          <i class="fa fa-history me-2"></i> Activity
                        </a>
                      </li>
                      <li class="nav-item">
                        <a class="btn btn-sm btn-light nav-link" data-toggle="pill" href="#affiliatetab"><i class="fa fa-share-alt me-2"></i> Affiliate</a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>

            <!-- Tab Content -->
            <div class="col-md-9 grid-margin transparent">
              <div class="tab-content tab-hasil-ujian">
                <div id="activitytab" class="tab-pane">
                  <div class="card card-border w-100">
                    <div class="card-header bg-white fw-bold py-3 fs-5">
                      Activity Log Saya
                    </div>

                    <div class="card-body">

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
                          <tbody>
                          @if($activityLogs->count() > 0)
                              @foreach($activityLogs as $log)
                                  <tr>
                                      <td style="white-space:nowrap">
                                          {{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}
                                      </td>
                                      <td>
                                          <span class="badge 
                                              @if(str_contains($log->activity, 'Login')) badge-success
                                              @elseif(str_contains($log->activity, 'Hapus')) badge-danger
                                              @elseif(str_contains($log->activity, 'Update')) badge-warning
                                              @elseif(str_contains($log->activity, 'Upload')) badge-primary
                                              @else badge-secondary
                                              @endif
                                          ">
                                              {{ $log->activity }}
                                          </span>
                                      </td>
                                      <td>{{ $log->description ?? '-' }}</td>
                                      <td>{{ $log->ip_address ?? '-' }}</td>
                                  </tr>
                              @endforeach
                          @else
                              <tr>
                                  <td colspan="4" class="text-center text-muted py-3">
                                      Tidak ada aktivitas
                                  </td>
                              </tr>
                          @endif
                          </tbody>
                        </table>
                      </div>

                      <!-- PAGINATION -->
                      <div class="d-flex justify-content-end mt-3">
                            {{ $activityLogs->links() }}
                        </div>

                    </div>
                  </div>
                </div>
                <!-- Tab Akun -->
                <div id="akuntab" class="tab-pane active">
                  <div class="card card-border w-100">
                    <div class="card-header bg-white fw-bold py-3 fs-5">Detail Akun</div>
                    <div class="card-body">
                      <form id="formAkun" class="form-horizontal" method="post">
                        @csrf
                        <div class="form-group">
                          <label for="name"><b>Nama</b></label>
                          <input name="name" type="text" class="form-control" id="name" placeholder="Nama" value="{{ Auth::user()->name }}">
                        </div>
                        <div class="form-group">
                          <label for="username"><b>Username/Email</b></label>
                          <input readonly type="text" name="username" class="form-control" id="username" placeholder="Username" value="{{ Auth::user()->username }}">
                        </div>
                        <button type="submit" class="btn btn-primary bg-blue text-white">Simpan Perubahan</button>
                      </form>
                    </div>
                  </div>
                </div>

                <!-- Tab Profil -->
                <div id="profiltab" class="tab-pane">
                  <div class="card card-border w-100">
                    <div class="card-header bg-white fw-bold py-3 fs-5">Detail Profil</div>
                    <div class="card-body">
                      <form id="formProfil" class="form-horizontal" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label for="no_wa"><b>Telepon</b></label>
                              <input name="no_wa" type="text" class="form-control int" id="no_wa" placeholder="Telepon" value="{{ Auth::user()->no_wa }}">
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="form-group">
                              <label for="jurusan"><b>Jurusan</b></label>
                              <input name="jurusan" type="text" class="form-control" id="jurusan" placeholder="Jurusan" value="{{ Auth::user()->jurusan }}">
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="ttl"><b>Tanggal Lahir</b></label>
                          <input type="text" class="form-control" name="ttl" id="ttl" placeholder="Tanggal Lahir" value="{{ tglEdit(Auth::user()->ttl) }}">
                        </div>
                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label for="provinsi"><b>Provinsi</b></label><br>
                              <select class="form-control form-control-lg _select2" id="provinsi" name="provinsi" style="width:100%">
                                <option value=""></option>
                                @foreach($provinsi as $data)
                                  <option value="{{ $data->id_prov }}" {{ Auth::user()->provinsi == $data->id_prov ? 'selected' : '' }}>{{ $data->nama }}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="form-group">
                              <label for="kabupaten"><b>Kabupaten</b></label><br>
                              <select class="form-control form-control-lg _select2" id="kabupaten" name="kabupaten" style="width:100%">
                                @php
                                  $kab = App\Models\MasterKabupaten::where('id_prov', Auth::user()->provinsi)->get();
                                @endphp
                                <option value=""></option>
                                @foreach($kab as $data)
                                  <option value="{{ $data->id_kab }}" {{ Auth::user()->kabupaten == $data->id_kab ? 'selected' : '' }}>{{ ucwords(strtolower($data->nama)) }}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-6">
                            <div class="form-group">
                              <label for="kecamatan"><b>Kecamatan</b></label><br>
                              <select class="form-control form-control-lg _select2" id="kecamatan" name="kecamatan" style="width:100%">
                                @php
                                  $kec = App\Models\MasterKecamatan::where('id_kab', Auth::user()->kabupaten)->get();
                                @endphp
                                <option value=""></option>
                                @foreach($kec as $data)
                                  <option value="{{ $data->id_kec }}" {{ Auth::user()->kecamatan == $data->id_kec ? 'selected' : '' }}>{{ $data->nama }}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="form-group">
                              <label for="jenis_kelamin">Jenis Kelamin</label>
                              <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" style="width:100%">
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option {{ Auth::user()->jenis_kelamin == 'l' ? 'selected' : '' }} value="l">Laki-laki</option>
                                <option {{ Auth::user()->jenis_kelamin == 'p' ? 'selected' : '' }} value="p">Perempuan</option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                          <label>Photo <span class="input-keterangan">(jpg/jpeg/png)</span></label>
                          <div class="input-group">
                            <div class="custom-file">
                              <input type="file" class="input-foto" id="photo" name="photo" idlabel="label-photo">
                              <label id="label-photo" class="custom-file-label" style="border-radius: .25rem;" for="photo">Choose file</label>
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="pendidikan"><b>Pendidikan</b></label>
                          <textarea name="pendidikan" class="form-control" cols="30" rows="10" placeholder="Pendidikan">{{ Auth::user()->pendidikan }}</textarea>
                        </div>
                        <div class="form-group">
                          <label for="nama_kampus"><b>Nama kampus</b></label>
                          <input name="nama_kampus" class="form-control" placeholder="nama kampus" value="{{ Auth::user()->nama_kampus }}">
                        </div>
                        <button type="submit" class="btn btn-primary bg-blue text-white">Simpan Perubahan</button>
                      </form>
                    </div>
                  </div>
                </div>

                <!-- Tab Password -->
                <div id="passwordtab" class="tab-pane">
                  <div class="card card-border w-100">
                    <div class="card-header bg-white fw-bold py-3 fs-5">Ubah Password</div>
                    <div class="card-body">
                      <form method="post" id="formPassword" class="form-horizontal">
                        @csrf
                        <div class="form-group">
                          <label for="password"><b>Password Sekarang</b></label>
                          <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password Sekarang" style="border-top-right-radius:0px !important;border-bottom-right-radius:0px !important">
                            <div class="input-group-append showpassword" idpassword="password">
                              <span class="input-group-text"><i id="iconpassword" class="icon-circle-minus"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="passwordbaru"><b>Password Baru</b></label>
                          <div class="input-group">
                            <input type="password" class="form-control" id="passwordbaru" name="passwordbaru" placeholder="Password Baru" style="border-top-right-radius:0px !important;border-bottom-right-radius:0px !important">
                            <div class="input-group-append showpassword" idpassword="passwordbaru">
                              <span class="input-group-text"><i id="iconpasswordbaru" class="icon-circle-minus"></i></span>
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                          <label for="ulangipassword"><b>Ulangi Password Baru</b></label>
                          <div class="input-group">
                            <input type="password" class="form-control" name="ulangipassword" id="ulangipassword" placeholder="Ulangi Password Baru" style="border-top-right-radius:0px !important;border-bottom-right-radius:0px !important">
                            <div class="input-group-append showpassword" idpassword="ulangipassword">
                              <span class="input-group-text"><i id="iconulangipassword" class="icon-circle-minus"></i></span>
                            </div>
                          </div>
                        </div>
                        <button type="submit" class="btn btn-primary bg-blue text-white">Simpan Perubahan</button>
                      </form>
                    </div>
                  </div>
                </div>

                <!-- Tab Voucher -->
                <div id="vouchertab" class="tab-pane">
                  <div class="card card-border w-100">
                    <div class="card-header bg-white fw-bold py-3 fs-5">Voucher</div>
                    <div class="card-body">
                      <div class="accordion accordion-multi-colored" id="accordion" role="tablist">
                        @forelse($voucher as $key)
                          <div class="card">
                            <div class="card-header p-3 bg-green" role="tab" id="heading-{{ $key->id }}">
                              <h6 class="mb-0">
                                <a class="collapsed text-white" data-bs-toggle="collapse" href="#collapse-{{ $key->id }}" aria-expanded="false">
                                  <b style="font-size:30px;font-weight:bold">{{ $key->kode }}</b> (Voucher promo {{ $key->tipe == 1 ? formatRupiah($key->jumlah) : $key->jumlah."%" }})
                                </a>
                              </h6>
                            </div>
                            <div id="collapse-{{ $key->id }}" class="collapse bg-green text-white" role="tabpanel" data-parent="#accordion">
                              <div class="card-body">
                                {{ $key->ket }}
                              </div>
                            </div>
                          </div>
                        @empty
                          <center><img class="mb-3 img-no" src="{{ asset('image/global/no-voucher.png') }}" alt=""></center>
                          <center>Tidak ada voucher promo yang tersedia</center>
                        @endforelse
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Tab Affiliate -->
                <div id="affiliatetab" class="tab-pane">
                  <div class="card card-border w-100">
                    <div class="card-header bg-white fw-bold py-3 fs-5">Affiliate Saya</div>
                    <div class="card-body">
                      @if(Auth::user()->affiliate_code)
                        @php
                          $commission = Auth::user()->affiliate_commission ?? 0;
                          $isPercent = ($commission <= 100);
                          $displayValue = $isPercent ? $commission . '%' : 'Rp ' . number_format($commission, 0, ',', '.');
                        @endphp

                        @if(Auth::user()->affiliate_status == 'active')
                          <div class="alert alert-warning mb-4">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Status Affiliate Anda Aktif!</strong> Anda bisa mendapat komisi <strong>{{ $displayValue }}</strong> setiap paket yang dibeli oleh affiliate Anda.
                          </div>
                        @endif

                        <div class="alert alert-info mb-4">
                          <h6><i class="fas fa-info-circle me-2"></i> Kode Affiliate Anda:</h6>
                          <div class="row">
                            <div class="col-md-8">
                              <code class="bg-light p-2 d-inline-block mb-2">{{ Auth::user()->affiliate_code }}</code>
                            </div>
                            <div class="col-md-4">
                              <button class="btn btn-sm btn-outline-secondary copy-code-btn" data-code="{{ Auth::user()->affiliate_code }}">Copy Kode</button>
                            </div>
                          </div>
                          <h6><i class="fas fa-link me-2"></i> Link Affiliate:</h6>
                          <div class="row">
                            <div class="col-md-8">
                              <code class="bg-light p-2 d-inline-block mb-2" style="word-break: break-all;">{{ Auth::user()->affiliate_link }}</code>
                            </div>
                            <div class="col-md-4">
                              <button class="btn btn-sm btn-primary copy-link-btn" data-link="{{ Auth::user()->affiliate_link }}">Copy Link</button>
                            </div>
                          </div>
                        </div>

                        <div class="row mb-4">
                          <div class="col-md-6">
                            <div class="card bg-success text-white">
                              <div class="card-body text-center">
                                <h5>Total Saldo Komisi</h5>
                                <h3>Rp {{ number_format(Auth::user()->total_komisi, 0, ',', '.') }}</h3>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div class="card bg-info text-white">
                              <div class="card-body text-center">
                                <h5>Total Sudah Dicairkan</h5>
                                <h3>Rp {{ number_format($total_withdrawn ?? 0, 0, ',', '.') }}</h3>
                              </div>
                            </div>
                          </div>
                        </div>

                        <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#modal-withdraw">
                          <i class="fas fa-money-bill-wave me-2"></i> Ajukan Pencairan
                        </button>
                        <button type="button" class="btn btn-info mb-3" data-toggle="modal" data-target="#modal-history-withdraw">
                          <i class="fas fa-history me-2"></i> Lihat History
                        </button>

                        <div class="alert alert-warning mb-3">
                          <i class="fas fa-exclamation-triangle me-2"></i> Saldo komisi Anda Rp {{ number_format(Auth::user()->affiliate_balance, 0, ',', '.') }}. Minimal Rp 50.000 untuk pencairan.
                        </div>

                        @if(count($referrals) > 0)
                          <div class="table-responsive">
                            <table class="table table-striped">
                              <thead>
                                <tr>
                                  <th>No</th>
                                  <th>Nama User</th>
                                  <th>Email</th>
                                  <th>Tanggal</th>
                                  <th>Pembelian</th>
                                  <th>Komisi</th>
                                </tr>
                              </thead>
                              <tbody>
                                @foreach($referrals as $key => $referral)
                                  <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $referral->name }}</td>
                                    <td>{{ $referral->email }}</td>
                                    <td>{{ $referral->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $referral->pembelian_count ?? 0 }}</td>
                                    <td>Rp {{ number_format($referral->komisi_all ?? 0, 0, ',', '.') }}</td>
                                  </tr>
                                @endforeach
                              </tbody>
                            </table>
                          </div>
                        @else
                          <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i> Belum ada user yang menggunakan affiliate Anda.
                          </div>
                        @endif
                      @else
                        <div class="alert alert-warning">
                          <i class="fas fa-exclamation-triangle me-2"></i> Anda belum memiliki kode affiliate.
                          <a href="{{ url('/generate-affiliate') }}" class="btn btn-sm btn-warning">Generate Sekarang</a>
                        </div>
                      @endif
                    </div>
                  </div>

                  <!-- Modal Withdraw -->
                  <div class="modal fade" id="modal-withdraw">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h4 class="modal-title">Ajukan Pencairan Komisi</h4>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <form id="form-withdraw">
                          @csrf
                          <div class="modal-body">
                            <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                            <p>Saldo saat ini: <strong>Rp {{ number_format(Auth::user()->affiliate_balance, 0, ',', '.') }}</strong></p>

                            @if(isset($pendingWithdrawals) && $pendingWithdrawals->count() > 0)
                              <div class="alert alert-warning mb-3">
                                <h6><i class="fas fa-clock me-2"></i> Permintaan Pending:</h6>
                                <ul class="list-group list-group-flush">
                                  @foreach($pendingWithdrawals as $withdrawal)
                                    <li class="list-group-item d-flex justify-content-between">
                                      <div>
                                        <strong>Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</strong><br>
                                        <small class="text-muted">{{ $withdrawal->notes ?? 'Tidak ada' }}</small><br>
                                        <small class="text-muted">{{ $withdrawal->created_at->format('d/m/Y H:i') }}</small>
                                      </div>
                                    </li>
                                  @endforeach
                                </ul>
                              </div>
                            @endif

                            <div class="form-group">
                              <label for="amount">Jumlah Pencairan (Rp) <span class="text-danger">*</span></label>
                              <input type="number" class="form-control" id="amount" name="amount" step="1000" required>
                            </div>
                            <div class="form-group">
                              <label for="payout_destination">Tujuan Pencairan <span class="text-danger">*</span></label>
                              <input type="text" class="form-control" id="payout_destination" name="payout_destination" placeholder="Contoh: BCA - 1234567890 - Budi" required>
                            </div>
                            <div class="form-group">
                              <label for="notes">Catatan (Opsional)</label>
                              <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            @if(isset($pendingWithdrawals) && $pendingWithdrawals->count() > 0)
                              <button type="button" class="btn btn-success" disabled>Menunggu</button>
                            @else
                              <button type="submit" class="btn btn-success">Kirim</button>
                            @endif
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>

                  <!-- Modal History Withdraw -->
                  <div class="modal fade" id="modal-history-withdraw" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                          <h4 class="modal-title"><i class="fas fa-history me-2"></i> History Penarikan Komisi</h4>
                          <button type="button" class="close text-white" data-dismiss="modal">
                            <span>&times;</span>
                          </button>
                        </div>
                        <div class="modal-body" style="min-height: 300px;">
                          <div id="history-loading" class="text-center py-5">
                            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;"></div>
                            <p class="mt-3 text-muted">Memuat history...</p>
                          </div>
                          <div id="history-content" style="display: none;">
                            <div id="pending-section" style="display: none;">
                              <div class="alert alert-warning">
                                <h6><i class="fas fa-clock me-2"></i> Permintaan Pending:</h6>
                                <ul class="list-group list-group-flush" id="pending-list"></ul>
                              </div>
                            </div>
                            <div class="table-responsive">
                              <table class="table table-striped table-bordered">
                                <thead class="thead-light">
                                  <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Jumlah</th>
                                    <th width="25%">Tujuan</th>
                                    <th width="10%">Status</th>
                                    <th width="15%">Tanggal</th>
                                    <th width="30%">Catatan</th>
                                  </tr>
                                </thead>
                                <tbody id="history-tbody"></tbody>
                              </table>
                            </div>
                          </div>
                          <div id="no-history" class="text-center py-5" style="display: none;">
                            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum Ada History</h5>
                          </div>
                          <div id="error-history" class="alert alert-danger" style="display: none;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <span id="error-message"></span>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('footer')
<!-- jQuery & Bootstrap 4 -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jQuery Validation -->
<script src="{{ asset('layout/adminlte3/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('layout/adminlte3/plugins/jquery-validation/additional-methods.min.js') }}"></script>

<!-- Custom File Input -->
<script src="{{ asset('layout/adminlte3/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Flatpickr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.2.3/flatpickr.js"></script>

<script>
$(document).ready(function () {

  // ===============================
  // ACTIVITY LOG
  // ===============================

  let activityPage = 1;
  let activityLoaded = false;

  // Load saat tab activity diklik
  $('a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
    if ($(e.target).attr('href') === '#activitytab') {
      activityLoaded = false; // reset agar reload tiap buka tab
      loadActivity(1);
    }
  });

  // Search
  $('#searchInput').on('keyup', function () {
    loadActivity(1);
  });

  // Sort
  $('#sortLog').on('change', function () {
    loadActivity(1);
  });

  // Load Activity Function
  window.loadActivity = function (page) {
    page = page || 1;
    activityPage = page;

    $('#activityTable').html(`
      <tr>
        <td colspan="4" class="text-center py-3">
          <div class="spinner-border spinner-border-sm text-primary me-2"></div> Memuat data...
        </td>
      </tr>
    `);
    $('#pagination').html('');

    $.ajax({
      url: '{{ url("/my-activity/data") }}',
      type: 'GET',
      data: {
        search : $('#searchInput').val(),
        sort   : $('#sortLog').val(),
        page   : page,
        _token : '{{ csrf_token() }}'
      },
      success: function (res) {
        let html = '';

        if (!res.data || res.data.length === 0) {
          html = `<tr><td colspan="4" class="text-center text-muted py-3">Tidak ada aktivitas ditemukan.</td></tr>`;
        } else {
          res.data.forEach(function (item) {
            html += `
              <tr>
                <td style="white-space:nowrap">${item.created_at ?? '-'}</td>
                <td>${item.activity ?? '-'}</td>
                <td>${item.description ?? '-'}</td>
                <td>${item.ip_address ?? '-'}</td>
              </tr>
            `;
          });
        }

        $('#activityTable').html(html);
        renderPagination(res);
        activityLoaded = true;
      },
      error: function (xhr) {
        console.error('Activity fetch error:', xhr.responseText);
        $('#activityTable').html(`
          <tr>
            <td colspan="4" class="text-center text-danger py-3">
              <i class="fa fa-exclamation-triangle me-1"></i>
              Gagal memuat data. Silakan coba lagi.
            </td>
          </tr>
        `);
      }
    });
  };

  // Render Pagination
  function renderPagination(res) {
    if (!res.last_page || res.last_page <= 1) {
      $('#pagination').html('');
      return;
    }

    let html = '';

    // Prev
    html += `
      <li class="page-item ${res.current_page <= 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="loadActivity(${res.current_page - 1}); return false;">&laquo;</a>
      </li>
    `;

    // Pages — tampilkan maksimal 5 halaman di sekitar current
    let start = Math.max(1, res.current_page - 2);
    let end   = Math.min(res.last_page, res.current_page + 2);

    if (start > 1) {
      html += `<li class="page-item"><a class="page-link" href="#" onclick="loadActivity(1); return false;">1</a></li>`;
      if (start > 2) html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    }

    for (let i = start; i <= end; i++) {
      html += `
        <li class="page-item ${i === res.current_page ? 'active' : ''}">
          <a class="page-link" href="#" onclick="loadActivity(${i}); return false;">${i}</a>
        </li>
      `;
    }

    if (end < res.last_page) {
      if (end < res.last_page - 1) html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
      html += `<li class="page-item"><a class="page-link" href="#" onclick="loadActivity(${res.last_page}); return false;">${res.last_page}</a></li>`;
    }

    // Next
    html += `
      <li class="page-item ${res.current_page >= res.last_page ? 'disabled' : ''}">
        <a class="page-link" href="#" onclick="loadActivity(${res.current_page + 1}); return false;">&raquo;</a>
      </li>
    `;

    $('#pagination').html(html);
  }

  // Clear Logs
  window.clearLogs = function () {
    Swal.fire({
      title: 'Hapus semua activity?',
      text: 'Tindakan ini tidak dapat dibatalkan.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#d33',
    }).then(function (result) {
      if (result.isConfirmed) {
        $.ajax({
          url: '{{ url("/user/clearactivity") }}',
          type: 'DELETE',
          data: { _token: '{{ csrf_token() }}' },
          success: function (res) {
            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message ?? 'Activity dihapus.', timer: 1800, showConfirmButton: false });
             setTimeout(function () {
                location.reload();
              }, 1500);
          },
          error: function () {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat menghapus activity.' });
          }
        });
      }
    });
  };


  // ===============================
  // UPDATE AKUN
  // ===============================
  $('#formAkun').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: '{{ url("/updateUserAkun") }}',
      type: 'POST',
      data: $(this).serialize(),
      success: function (response) {
        Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message, timer: 1800, showConfirmButton: false });
      },
      error: function (xhr) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message ?? 'Terjadi kesalahan.' });
      }
    });
  });


  // ===============================
  // UPDATE PROFIL
  // ===============================
  $('#formProfil').submit(function (e) {
    e.preventDefault();
    var formData = new FormData(this);
    $.ajax({
      url: '{{ url("/updateUserProfil") }}',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message, timer: 1800, showConfirmButton: false })
          .then(function () { location.reload(); });
      },
      error: function (xhr) {
        console.error(xhr.responseText);
        Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message ?? 'Terjadi kesalahan.' });
      }
    });
  });


  // ===============================
  // UPDATE PASSWORD
  // ===============================
  $('#formPassword').submit(function (e) {
    e.preventDefault();
    $.ajax({
      url: '{{ url("/updateUserPassword") }}',
      type: 'POST',
      data: $(this).serialize(),
      success: function (response) {
        Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message, timer: 1800, showConfirmButton: false });
      },
      error: function (xhr) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message ?? 'Terjadi kesalahan.' });
      }
    });
  });


  // ===============================
  // INISIALISASI PLUGIN
  // ===============================
  bsCustomFileInput.init();
  $('#ttl').flatpickr({ dateFormat: 'd-m-Y', disableMobile: true });
  $('#jenis_kelamin').select2({ placeholder: 'Jenis Kelamin' });

  getKabupaten('provinsi', 'kabupaten', 'kecamatan', '{{ url("/getKabupaten") }}', '{{ asset("/image/global/loading.gif") }}');
  getKecamatan('kabupaten', 'kecamatan', '{{ url("/getKecamatan") }}', '{{ asset("/image/global/loading.gif") }}');

  // Hanya angka
  $('.int').on('input paste', function () { hanyaAngka(this); });

  // Toggle password
  $('.showpassword').click(function () {
    var id = $(this).attr('idpassword');
    var type = $('#' + id).attr('type');
    if (type === 'password') {
      $('#' + id).attr('type', 'text');
      $('#icon' + id).attr('class', 'icon-eye');
    } else {
      $('#' + id).attr('type', 'password');
      $('#icon' + id).attr('class', 'icon-circle-minus');
    }
  });

  // File photo validation
  $(document).on('change', '.input-foto', function () {
    onlyPhoto($(this).attr('id'));
  });

  // Copy kode affiliate
  $('.copy-code-btn').click(function () {
    navigator.clipboard.writeText($(this).data('code')).then(function () {
      Swal.fire({ icon: 'success', title: 'Copied!', text: 'Kode disalin.', timer: 1500, showConfirmButton: false });
    });
  });

  // Copy link affiliate
  $('.copy-link-btn').click(function () {
    navigator.clipboard.writeText($(this).data('link')).then(function () {
      Swal.fire({ icon: 'success', title: 'Copied!', text: 'Link disalin.', timer: 1500, showConfirmButton: false });
    });
  });


  // ===============================
  // HISTORY WITHDRAW MODAL
  // ===============================
  $('#modal-history-withdraw').on('shown.bs.modal', function () {
    $('#history-loading').show();
    $('#history-content').hide();
    $('#no-history').hide();
    $('#error-history').hide();
    $('#pending-section').hide();

    $.ajax({
      url: '{{ url("/affiliate/withdraw/history") }}',
      type: 'GET',
      dataType: 'json',
      timeout: 10000,
      success: function (response) {
        $('#history-loading').hide();

        if (response.status && response.data && response.data.length > 0) {
          var tbody      = $('#history-tbody');
          var pendingList = $('#pending-list');
          var hasPending = false;

          tbody.empty();
          pendingList.empty();

          $.each(response.data, function (i, item) {
            var statusBadge = '';
            var rowClass    = '';

            if (item.status === 'pending') {
              statusBadge = '<span class="badge badge-warning">Pending</span>';
              rowClass    = 'table-warning';
              hasPending  = true;
              pendingList.append(`
                <li class="list-group-item d-flex justify-content-between">
                  <div>
                    <strong>Rp ${formatRupiah(item.amount)}</strong><br>
                    <small class="text-muted">${item.payout_destination || '-'}</small><br>
                    <small class="text-muted">${formatDate(item.created_at)}</small>
                  </div>
                </li>
              `);
            } else if (item.status === 'approved') {
              statusBadge = '<span class="badge badge-success">Disetujui</span>';
              rowClass    = 'table-success';
            } else if (item.status === 'rejected') {
              statusBadge = '<span class="badge badge-danger">Ditolak</span>';
              rowClass    = 'table-danger';
            }

            tbody.append(`
              <tr class="${rowClass}">
                <td>${i + 1}</td>
                <td><strong>Rp ${formatRupiah(item.amount)}</strong></td>
                <td>${item.payout_destination || '-'}</td>
                <td class="text-center">${statusBadge}</td>
                <td>${formatDate(item.created_at)}</td>
                <td>${item.notes || '-'}</td>
              </tr>
            `);
          });

          if (hasPending) $('#pending-section').show();
          $('#history-content').show();

        } else {
          $('#no-history').show();
        }
      },
      error: function (xhr) {
        $('#history-loading').hide();
        var msg = 'Gagal memuat data.';
        if (xhr.responseJSON && xhr.responseJSON.message) msg += ' ' + xhr.responseJSON.message;
        $('#error-message').text(msg);
        $('#error-history').show();
      }
    });
  });


  // ===============================
  // HELPERS
  // ===============================
  function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID').format(number || 0);
  }

  function formatDate(dateString) {
    if (!dateString) return '-';
    try {
      var date = new Date(dateString);
      return date.toLocaleString('id-ID', {
        day: '2-digit', month: '2-digit', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
      });
    } catch (e) {
      return dateString;
    }
  }

});
</script>
@endsection