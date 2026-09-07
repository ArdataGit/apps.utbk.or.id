@extends('layouts.Skydash')
<!-- partial -->
@section('content')
<div class="content-wrapper">
  <div class="row">
    <div class="col-md-12">
      <div class="row">
        <div class="col-xl-9 col-md-9 col-sm-9 col-xs-9">
          <h2 class="font-weight-bold text-primary" style="text-align:center;margin-bottom:15px">{{$upaketsoalmst->judul}}</h2>
          <table class="table table-sm">
            <tbody>
              <tr style="border-style: hidden;">
                <td width="40%">Total Soal</td>
                <td>: {{$upaketsoalmst->total_soal}} Butir</td>
              </tr>
              @foreach($upaketsoalmst->u_paket_soal_ktg_r as $key)
              <!-- <tr style="border-style: hidden;">
                <td>{{$key->judul}}</td>
                <td>: {{$key->jumlah_soal}} Butir</td>
              </tr> -->
              @endforeach
              <tr style="border-style: hidden;">
                <td>Waktu</td>
                <td>: {{waktuIndo($upaketsoalmst->mulai)}} s/d {{waktuIndo($upaketsoalmst->selesai)}}</td>
              </tr>
            </tbody>
          </table>
          <br>
        </div>
        <div class="col-xl-3 col-md-3 col-sm-3 col-xs-3">
            <button type="button" class="btn btn-outline-primary btn-sm _btn-waktu">
              <h6 id="end">Waktu Tersisa<br><span id="hours"></span><span id="mins"></span><span id="secs"></span></h6>
            </button>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-xl-9 col-md-9 col-sm-9 col-xs-9">
    <div class="_soal_content tab-content" id="pills-tabContent">
      @foreach($upaketsoalmst->u_paket_soal_dtl_r as $key)
      <div class="tab-pane fade {{$key->no_soal==1 ? 'show active' : ''}}" id="pills-{{$key->id}}" role="tabpanel">
          <h6><b>[{{$key->nama_tingkat}}]</b></h6>
          <div class="_nosoal">{{$key->no_soal}})</div><div class="_soal">{!!$key->soal!!}</div>
          <div class="form-group">
            <div class="form-check">
              <label class="form-check-label">
                <input type="radio" class="form-check-input _radio" idpaketdtl="{{$key->id}}" name="radio_{{$key->id}}" value="a" {{$key->jawaban_user=="a" ? "checked='checked'" : ""}}>
                <i class="input-helper"></i></label>
                <div class="_pilihan">
                  <span><b>a.</b> </span>
                  <div class="_pilihan_isi">
                    {!!$key->a!!}
                  </div>
                </div>
            </div>
            <div class="form-check">
              <label class="form-check-label">
                <input type="radio" class="form-check-input _radio" idpaketdtl="{{$key->id}}" name="radio_{{$key->id}}" value="b" {{$key->jawaban_user=="b" ? "checked" : ""}}>
                <i class="input-helper"></i></label>
                <div class="_pilihan">
                  <span><b>b.</b> </span>
                  <div class="_pilihan_isi">
                    {!!$key->b!!}
                  </div>
                </div>
            </div>
            <div class="form-check">
              <label class="form-check-label">
                <input type="radio" class="form-check-input _radio" idpaketdtl="{{$key->id}}" name="radio_{{$key->id}}" value="c" {{$key->jawaban_user=="c" ? "checked" : ""}}>
                <i class="input-helper"></i></label>
                <div class="_pilihan">
                  <span><b>c.</b> </span>
                  <div class="_pilihan_isi">
                    {!!$key->c!!}
                  </div>
                </div>
            </div>
            <div class="form-check">
              <label class="form-check-label">
                <input type="radio" class="form-check-input _radio" idpaketdtl="{{$key->id}}" name="radio_{{$key->id}}" value="d" {{$key->jawaban_user=="d" ? "checked" : ""}}>
                <i class="input-helper"></i></label>
                <div class="_pilihan">
                  <span><b>d.</b> </span>
                  <div class="_pilihan_isi">
                    {!!$key->d!!}
                  </div>
                </div>
            </div>
            <div class="form-check">
              <label class="form-check-label">
                <input type="radio" class="form-check-input _radio" idpaketdtl="{{$key->id}}" name="radio_{{$key->id}}" value="e" {{$key->jawaban_user=="e" ? "checked" : ""}}>
                <i class="input-helper"></i></label>
                <div class="_pilihan">
                  <span><b>e.</b> </span>
                  <div class="_pilihan_isi">
                    {!!$key->e!!}
                  </div>
                </div>
            </div>
          </div>
          <div style="padding-bottom:30px">
            <span>
              @if (!$loop->first)
              <button idsoal="{{$key->id - 1}}" type="button" class="btn-next-back btn btn-sm btn-primary btn-rounded btn-fw">
                <i class="ti-back-left btn-icon-prepend"></i>                                                    
                Sebelumnya
              </button>
              @endif
            </span>
            <span style="float:right;padding-bottom:30px">
              @if (!$loop->last)
              <button idsoal="{{$key->id + 1}}" type="button" class="btn-next-back btn btn-sm btn-primary btn-rounded btn-fw">
                <i class="ti-back-right btn-icon-prepend"></i>                                                    
                Selanjutnya
              </button>
              @endif
            </span>
          </div>
      </div>
      @endforeach

    </div>
    </div>
    <div class="col-xl-3 col-md-3 col-sm-3 col-xs-3">
    <ul class="_soal nav nav-pills mb-3" id="pills-tab" role="tablist">
      @foreach($upaketsoalmst->u_paket_soal_dtl_r as $key)
      <li class="nav-item" role="presentation">
        <button id="btn_no_soal_{{$key->id}}" class="{{$key->jawaban_user ? '_ada_isi' : ''}} nav-link {{$key->no_soal==1 ? 'active' : ''}}" data-bs-toggle="pill" data-bs-target="#pills-{{$key->id}}" type="button" role="tab" aria-selected="true">{{$key->no_soal}}</button>
      </li>
      @endforeach
    </ul>
    <div>
      <button type="button" data-bs-toggle="modal" data-bs-target="#modalselesaiujian" class="btn btn-success btn-sm _btn_selesai_ujian _btn-waktu">
        <h6>Selesaikan Ujian</h6>
      </button>
    </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalselesaiujian">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Selesaikan Ujian?</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <h5><center style="font-weight:unset"><i>Jika anda menyelesaikan ujian, anda tidak dapat lagi mengubah jawaban sebelumnya. Apakah anda yakin untuk menyelesaikan ujian ini?</i></center></h5>
      </div>
      <div class="modal-footer" style="display:block;text-align: center;">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tidak</button>
        <button type="button" class="btn btn-outline-danger" id="btn-selesai" upaketsoalmst="{{Crypt::encrypt($upaketsoalmst->id)}}">Ya</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('footer')
<!-- jQuery -->
<!-- SweetAlert2 -->
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    /* Prevent screenshot by blurring content when window loses focus */
    body.blur-content .content-wrapper {
        filter: blur(10px);
        pointer-events: none;
    }
</style>
<script>
  $(document).ready(function(){

      // Detect when user switches tab or window (likely taking screenshot)
      var isBlurred = false;
      $(window).on('blur', function() {
          if (!isBlurred) {
              isBlurred = true;
              $('body').addClass('blur-content');
              Swal.fire({
                  icon: 'warning',
                  title: 'Peringatan!',
                  text: 'Terdeteksi aktivitas mencurigakan. Jangan beralih tab atau mengambil screenshot!',
                  confirmButtonText: 'Ok'
              });
          }
      });

      $(window).on('focus', function() {
          isBlurred = false;
          $('body').removeClass('blur-content');
      });

      // Detect visibility change (tab switching)
      document.addEventListener('visibilitychange', function() {
          if (document.hidden) {
              $('body').addClass('blur-content');
              Swal.fire({
                  icon: 'warning',
                  title: 'Peringatan!',
                  text: 'Terdeteksi perpindahan tab. Tetap fokus pada ujian!',
                  confirmButtonText: 'Ok'
              });
          } else {
              $('body').removeClass('blur-content');
          }
      });

      // Disable all screenshot methods
      document.addEventListener('keyup', function(e) {
          if (e.key == 'PrintScreen') {
              navigator.clipboard.writeText('');
              $('body').addClass('blur-content');
              Swal.fire({
                  icon: 'error',
                  title: 'Screenshot Dilarang!',
                  text: 'Screenshot tidak diperbolehkan selama ujian berlangsung. Pelanggaran akan dicatat.',
                  confirmButtonText: 'Ok'
              }).then(() => {
                  $('body').removeClass('blur-content');
              });
          }
      });

      document.addEventListener('keydown', function(e) {
          // Print Screen
          if (e.key == 'PrintScreen') {
              e.preventDefault();
              navigator.clipboard.writeText('');
              return false;
          }

          // Windows + Shift + S (Windows Snipping Tool)
          if (e.key == 'S' && e.shiftKey && (e.metaKey || e.ctrlKey)) {
              e.preventDefault();
              Swal.fire({
                  icon: 'error',
                  title: 'Screenshot Dilarang!',
                  text: 'Snipping tool tidak diperbolehkan selama ujian berlangsung.',
                  confirmButtonText: 'Ok'
              });
              return false;
          }

          // Cmd/Ctrl + Shift + 3 (Mac full screenshot)
          if (e.shiftKey && (e.metaKey || e.ctrlKey) && e.keyCode == 51) {
              e.preventDefault();
              Swal.fire({
                  icon: 'error',
                  title: 'Screenshot Dilarang!',
                  text: 'Screenshot tidak diperbolehkan selama ujian berlangsung.',
                  confirmButtonText: 'Ok'
              });
              return false;
          }

          // Cmd/Ctrl + Shift + 4 (Mac partial screenshot)
          if (e.shiftKey && (e.metaKey || e.ctrlKey) && e.keyCode == 52) {
              e.preventDefault();
              Swal.fire({
                  icon: 'error',
                  title: 'Screenshot Dilarang!',
                  text: 'Screenshot tidak diperbolehkan selama ujian berlangsung.',
                  confirmButtonText: 'Ok'
              });
              return false;
          }

          // F12 (Developer Tools)
          if (e.keyCode == 123) {
              e.preventDefault();
              Swal.fire({
                  icon: 'error',
                  title: 'Akses Ditolak!',
                  text: 'Developer tools tidak diperbolehkan selama ujian.',
                  confirmButtonText: 'Ok'
              });
              return false;
          }

          // Ctrl + Shift + I (Developer Tools)
          if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
              e.preventDefault();
              Swal.fire({
                  icon: 'error',
                  title: 'Akses Ditolak!',
                  text: 'Developer tools tidak diperbolehkan selama ujian.',
                  confirmButtonText: 'Ok'
              });
              return false;
          }

          // Ctrl + Shift + J (Console)
          if (e.ctrlKey && e.shiftKey && e.keyCode == 74) {
              e.preventDefault();
              return false;
          }

          // Ctrl + U (View Source)
          if (e.ctrlKey && e.keyCode == 85) {
              e.preventDefault();
              return false;
          }
      });

      // Disable right click
      $(document).bind("contextmenu", function(e) {
          e.preventDefault();
          Swal.fire({
              icon: 'warning',
              title: 'Peringatan!',
              text: 'Click kanan tidak diperbolehkan selama ujian berlangsung.',
              confirmButtonText: 'Ok'
          });
          return false;
      });

      // Disable cut, copy, paste
      $('body').on("cut copy paste", function(e) {
          e.preventDefault();
          Swal.fire({
              icon: 'warning',
              title: 'Peringatan!',
              text: 'Copy/Paste tidak diperbolehkan selama ujian berlangsung.',
              confirmButtonText: 'Ok'
          });
      });

      // Prevent drag and drop
      $('body').on('dragstart', function(e) {
          e.preventDefault();
          return false;
      });

      // Detect if DevTools is opened
      var devtools = {
          isOpen: false,
          orientation: null
      };

      var threshold = 300;
      var emitEvent = function(state, orientation) {
          if (devtools.isOpen !== state || devtools.orientation !== orientation) {
              devtools.isOpen = state;
              devtools.orientation = orientation;
              if (state) {
                  Swal.fire({
                      icon: 'error',
                      title: 'Peringatan Keras!',
                      text: 'Developer tools terdeteksi! Pelanggaran akan dilaporkan.',
                      confirmButtonText: 'Ok'
                  });
              }
          }
      };

      setInterval(function() {
          // Skip deteksi di mobile - sering false positive
          if (/Mobi|Android|iPhone|iPad/i.test(navigator.userAgent)) return;
          if (window.outerWidth - window.innerWidth > threshold || 
              window.outerHeight - window.innerHeight > threshold) {
              emitEvent(true, 'vertical');
          } else {
              emitEvent(false, null);
          }
      }, 500);

      $(document).on('click', '.btn-next-back', function (e) {
          idsoal = $(this).attr('idsoal');
          $('.tab-pane').removeClass('show active');
          $('.nav-link').removeClass('active');

          $('#pills-'+idsoal).addClass('show active');
          $('#btn_no_soal_'+idsoal).addClass('active');
      });

      $(document).on('change', '._radio', function (e) {
          jawaban = $(this).val();
          idpaketdl = $(this).attr('idpaketdtl');
          $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "{{url('updatejawaban')}}",
                async: false,
                data: {
                  jawaban : jawaban,
                  idpaketdl : idpaketdl
                },
                beforeSend: function () {
                    $.LoadingOverlay("show", {
                        image       : "{{asset('/image/global/loading.gif')}}"
                    });
                },
                success: function(response)
                {
                  if (response.status) {
                      $('#btn_no_soal_'+idpaketdl).addClass('_ada_isi');
                  }else{
                      Swal.fire({
                          html: response.message,
                          icon: 'error',
                          confirmButtonText: 'Ok'
                      });
                  }
                },
                error: function (xhr, status) {
                      alert('Error!!!');
                  },
                  complete: function () {
                      $.LoadingOverlay("hide");
                  }
              });
      });

      $(document).on('click', '#btn-selesai', function(e) {
                idpaketmst = $('#btn-selesai').attr('upaketsoalmst');
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    dataType: "JSON",
                    url: "{{ url('selesaiujian') }}",
                    data: {
                        idpaketmst: idpaketmst
                    },
                    beforeSend: function() {
                        $.LoadingOverlay("show", {
                            image: "{{ asset('/image/global/loading.gif') }}"
                        });
                    },
                    success: function(response) {
                        if (response.status) {
                            $('.modal').modal('hide');
                            document.getElementById("end").innerHTML = "UJIAN SELESAI!!";
                            reload_url(0, response.menu);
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
                    }
                });
            });

            // COUNDOWN
            var countDownDate = new Date("{{ $upaketsoalmst->selesai }}").getTime();
            i = 0;
            var myfunc = setInterval(function() {
                const now = new Date('{{ $now }}');
                now.setSeconds(now.getSeconds() + i);
                i++;

                var timeleft = countDownDate - now;
                var hours = Math.floor((timeleft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((timeleft % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((timeleft % (1000 * 60)) / 1000);

                document.getElementById("hours").innerHTML = hours + " Jam "
                document.getElementById("mins").innerHTML = minutes + " Menit "
                document.getElementById("secs").innerHTML = seconds + " Detik"

                if (timeleft < 0) {
                    clearInterval(myfunc);
                    document.getElementById("end").innerHTML = "UJIAN SELESAI!!";

                    idpaketmst = $('#btn-selesai').attr('upaketsoalmst');
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        type: "POST",
                        dataType: "JSON",
                        url: "{{ url('selesaiujian') }}",
                        data: {
                            idpaketmst: idpaketmst
                        },
                        beforeSend: function() {
                            $.LoadingOverlay("show", {
                                image: "{{ asset('/image/global/loading.gif') }}"
                            });
                        },
                        success: function(response) {
                            if (response.status) {
                                $('.modal').modal('hide');
                                reload_url(0, response.menu);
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
                        }
                    });
                }
            }, 1000);
        });
</script>
@endsection