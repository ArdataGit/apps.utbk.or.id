@extends('layouts.Skydash')
<!-- partial -->
@section('content')
<div class="content-wrapper">
  <div class="row">
    <div class="col-md-12">
      <div class="row">
        <div class="col-xl-9 col-md-9 col-sm-9 col-xs-9">
          <h3 class="font-weight-bold text-primary" style="text-align:center;margin-bottom:15px">{{$upaketsoalmst->judul}}</h3>
          <table class="table table-sm">
            <tbody>
              <tr style="border-style: hidden;">
                <td width="20%">Total Soal</td>
                <td>: {{$upaketsoalmst->total_soal}} Butir Master / {{count($upaketsoaldtl)}} Butir Detail</td>
              </tr>
              <tr style="border-style: hidden;">
                <td width="20%">KKM</td>
                <td>: {{$upaketsoalmst->kkm}}</td>
              </tr>
            </tbody>
          </table>
          <br>
        </div>
        <div class="col-xl-3 col-md-3 col-sm-3 col-xs-3">
            <button type="button" class="btn btn-outline-primary btn-sm _btn-waktu">
              <h6 id="end">Waktu Tersisa<br><span id="hours"></span><span id="mins"></span><span id="secs"></span></h6>
            </button>
            <!-- <p id="days" style="display:hidden"></p> -->
              <!-- <p id="hours"></p>
              <p id="mins"></p>
              <p id="secs"></p> -->
              <!-- <h2 id="end"></h2> -->
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-xl-9 col-md-9 col-sm-9 col-xs-9">
      <div class="soal_master">
          <div class="row">
              <div class="d-none d-lg-block d-md-block col-sm-4">
                  <h6 class="text-danger" style="text-align:center;padding-top:75px">Soal ada pada kotak<br>di bawah ini</h6>
                  <a class="arrow down">Down</a>
              </div>
              <div class="col-sm-8">
                <div class="table-responsive">
                  <table class="table table-bordered" style="margin-bottom:0">
                      <tbody>
                        <tr>
                          @foreach(json_decode($soalmst->karakter) as $loopdatamaster)
                          <td><h2><b>{{$loopdatamaster}}</b></h2></td>
                          @endforeach
                        </tr>
                        <tr>
                          @foreach(json_decode($soalmst->kiasan) as $loopdatamaster)
                          <td><h5><b>{{$loopdatamaster}}</b></h5></td>
                          @endforeach
                        </tr>
                      </tbody>
                  </table>
                </div>
              </div>
              <div class="d-block d-lg-none d-md-none col-sm-4">
                  <h6 class="text-danger" style="text-align:center;padding-top:75px">Perhatikan kotak di bawah ini</h6>
                  <a class="arrow down">Down</a>
              </div>
          </div>
      </div>
      <div class="row">
        @if(count($soalmst->u_paket_soal_kecermatan_soal_dtl_r)>0)
        <div class="col-lg-4 col-md-4">
          <div class="_soal_content_kecermatan tab-content" id="pills-tabContent">
            @foreach($soalmst->u_paket_soal_kecermatan_soal_dtl_r as $key)
            <div class="soaldtl tab-pane fade" idsoaldtl="{{$key->id}}" detik_mulai="{{$key->detik_mulai}}" detik_akhir="{{$key->detik_akhir}}" id="pills-{{$key->id}}" role="tabpanel">
              <div class="parent">
                @foreach(json_decode($key->soal) as $loopdatadtl)
                  <div class="child"><h2 style="margin-bottom:0rem">{{$loopdatadtl}}</h2></div>
                @endforeach
              </div>
            </div>
            @endforeach
          </div>
          <div class="soal_dtl_bawah">
            <div class="parent">
              @foreach(json_decode($soalmst->kiasan) as $loopdatamaster)
                <div class="child">
                  <h5>{{$loopdatamaster}}</h5>
                    <div class="form-check">
                      <label class="form-check-label">
                        <input type="radio" class="form-check-input _radio" name="radio_{{$key->id}}" value="{{$loopdatamaster}}">
                        <i class="input-helper"></i></label>
                    </div>  
                </div>
              @endforeach
            </div>
          </div>
        </div>
        @else
        <div class="col-lg-4 col-md-4">
          <center><i>Soal Tidak Ditemukan!!!</i></center>
        </div>
        @endif
      </div>
    </div>
    <div class="col-xl-3 col-md-3 col-sm-3 col-xs-3">   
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

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Selesaikan Ujian?</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <center><h5 style="font-weight:unset"><i>Jika anda menyelesaikan ujian, anda tidak dapat lagi mengubah jawaban sebelumnya. Apakah anda yakin untuk menyelesaikan ujian ini?</i></h5></center>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer" style="display:block;text-align: center;">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tidak</button>
        <button type="button" class="btn btn-outline-danger" id="btn-selesai" soalmst="{{Crypt::encrypt($soalmst->id)}}">Ya</button>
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

      var threshold = 160;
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
          if (window.outerWidth - window.innerWidth > threshold || 
              window.outerHeight - window.innerHeight > threshold) {
              emitEvent(true, 'vertical');
          } else {
              emitEvent(false, null);
          }
      }, 500);
      $(document).on('click', '#btn-selesai', function (e) {
          idpaketmst = "{{Crypt::encrypt($upaketsoalmst->id)}}";
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });
          $.ajax({
              type: "POST",
              dataType: "JSON",
              url: "{{url('selesaiujiankecermatanfix')}}",
              data: {
                idpaketmst : idpaketmst
              },
              beforeSend: function () {
                  $.LoadingOverlay("show", {
                      image       : "{{asset('/image/global/loading.gif')}}"
                  });
              },
              success: function(response)
              {
                if (response.status) {
                    $('.modal').modal('hide');
                    Swal.fire({
                        html: 'Jawaban telah tersimpan. Ujian selesai!',
                        icon: 'success',
                        showConfirmButton: true
                    }).then((result) => {
                        $.LoadingOverlay("show", {
                          image       : "{{asset('/image/global/loading.gif')}}"
                        });
                        reload_url(1500,'{{url("hasilujian")}}');
                    });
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

      var saveKecermatanTimers = {};
      var saveKecermatanRequests = {};

      $(document).on('change', '._radio', function (e) {
          var jawaban = $(this).val();
          var idpaketdl = $('.soaldtl.tab-pane.fade.show.active').attr('idsoaldtl');
          if(idpaketdl){
            clearTimeout(saveKecermatanTimers[idpaketdl]);
            saveKecermatanTimers[idpaketdl] = setTimeout(function() {
              if (saveKecermatanRequests[idpaketdl]) {
                saveKecermatanRequests[idpaketdl].abort();
              }

              saveKecermatanRequests[idpaketdl] = $.ajax({
                  type: "POST",
                  dataType: "JSON",
                  url: "{{url('updatejawabankecermatan')}}",
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  data: {
                    jawaban : jawaban,
                    idpaketdl : idpaketdl
                  },
                  error: function (xhr, status) {
                    if (status !== 'abort') {
                      setTimeout(function() {
                        $.post("{{url('updatejawabankecermatan')}}", {
                          _token: $('meta[name="csrf-token"]').attr('content'),
                          jawaban: jawaban,
                          idpaketdl: idpaketdl
                        });
                      }, 1000);
                    }
                  },
                  complete: function () {
                    saveKecermatanRequests[idpaketdl] = null;
                  }
              });
            }, 250);
          }else{
            Swal.fire({
                html: "Tunggu soal muncul terlebih dahulu",
                icon: 'warning',
                confirmButtonText: 'Ok'
            });
            $('._radio').prop('checked', false);
          }

      });

      // COUNDOWN
      // The data/time we want to countdown to
      var countDownDate = new Date("{{$soalmst->selesai}}").getTime();

      i=0;
      // Run myfunc every second
      var myfunc = setInterval(function() {

      const now = new Date('{{$now}}');
      now.setSeconds(now.getSeconds() + i);
      i++;

      var timeleft = (countDownDate - now) + 5000;
      var strdetik = Math.floor(timeleft / 1000);

      $('.tab-pane').each(function(i, obj) {
          detik_mulai = $(this).attr('detik_mulai');
          detik_akhir = $(this).attr('detik_akhir');
          if(strdetik<=detik_mulai && strdetik>=detik_akhir){
            var str = $(this).attr('class'), st = "show active";
            if(str.indexOf(st) > -1)
            {

            }else{
              $('.tab-pane').removeClass('show active');
              $(this).addClass('show active');
              $('._radio').prop('checked', false);
            }
          }
      });
  
      // Calculating the days, hours, minutes and seconds left
      // var days = Math.floor(timeleft / (1000 * 60 * 60 * 24));
      var hours = Math.floor((timeleft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      var minutes = Math.floor((timeleft % (1000 * 60 * 60)) / (1000 * 60));
      var seconds = Math.floor((timeleft % (1000 * 60)) / 1000);
          
      // Result is output to the specific element
      // document.getElementById("days").innerHTML = days + ""
      document.getElementById("hours").innerHTML = hours + " Jam " 
      document.getElementById("mins").innerHTML = minutes + " Menit " 
      document.getElementById("secs").innerHTML = seconds + " Detik" 
          
      // console.log(timeleft);
      // Display the message when countdown is over
      if (timeleft < 0) {
          clearInterval(myfunc);
          // document.getElementById("days").innerHTML = ""
          // document.getElementById("hours").innerHTML = "" 
          // document.getElementById("mins").innerHTML = ""
          // document.getElementById("secs").innerHTML = ""
          document.getElementById("end").innerHTML = "Mohon Tunggu...";

          idsoalmst = $('#btn-selesai').attr('soalmst');
          $.ajaxSetup({
              headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
          });
          $.ajax({
              type: "POST",
              dataType: "JSON",
              url: "{{url('selesaiujiankecermatan')}}",
              data: {
                idsoalmst : idsoalmst
              },
              beforeSend: function () {
                  $.LoadingOverlay("show", {
                      image       : "{{asset('/image/global/loading.gif')}}"
                  });
              },
              success: function(response)
              {
                if (response.status) {
                    if(response.isterakhir=='ya'){
                        $('.modal').modal('hide');
                        Swal.fire({
                            html: 'Jawaban telah tersimpan, Ujian selesai',
                            icon: 'success',
                            showConfirmButton: true
                        }).then((result) => {
                            $.LoadingOverlay("show", {
                              image       : "{{asset('/image/global/loading.gif')}}"
                            });
                            reload_url(1500,'{{url("hasilujian")}}');
                        })
                    }else{
                      $.LoadingOverlay("show", {
                        image       : "{{asset('/image/global/loading.gif')}}"
                      });
                      reload(500);
                    }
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
        }
      }, 1000);
      // END COUNDOWN
  });
</script>
<!-- Loading Overlay -->
@endsection


