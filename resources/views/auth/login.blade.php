<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="google-site-verification" content="AQtBnKan7uwJ5-Ivm8g3ar9vE3uAhlUPgK6CLkmVA7w" />
  @php
    $template = App\Models\Template::where('id','<>','~')->first();
  @endphp
  <title>Masuk — {{$template->nama}}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" href="{{asset($template->logo_kecil)}}" />
  <style>
    :root {
      --utbk-primary: #00609e;
      --utbk-primary-dark: #004775;
      --utbk-input-bg: #f1f5f9;
      --utbk-text: #0f172a;
      --utbk-muted: #64748b;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      color: var(--utbk-text);
      min-height: 100vh;
      background: linear-gradient(160deg, #072442 0%, #005b96 100%);
    }

    .auth-wrapper {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px 14px;
    }

    .auth-card {
      width: 100%;
      max-width: 460px;
      background: #ffffff;
      border-radius: 22px;
      overflow: hidden;
      box-shadow: 0 12px 32px rgba(0, 15, 35, 0.28);
    }

    /* Hero Header */
    .auth-hero {
      position: relative;
      background: linear-gradient(160deg, #00497a 0%, #0068a8 100%);
      background-image:
        linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.06) 1px, transparent 1px),
        linear-gradient(160deg, #00497a 0%, #0068a8 100%);
      background-size: 22px 22px, 22px 22px, 100% 100%;
      padding: 26px 20px 20px;
      text-align: center;
      color: #ffffff;
    }

    .logo-circle {
      width: 86px;
      height: 86px;
      margin: 0 auto 14px;
      background: #ffffff;
      border-radius: 50%;
      padding: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 6px 18px rgba(0, 20, 45, 0.22);
    }

    .logo-circle img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
    }

    .hero-title {
      font-size: 1.2rem;
      font-weight: 700;
      line-height: 1.3;
      margin: 0 0 4px;
    }

    .hero-subtitle {
      font-size: 0.85rem;
      color: rgba(255, 255, 255, 0.88);
      font-weight: 400;
      margin-bottom: 10px;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.25);
      padding: 4px 12px;
      border-radius: 999px;
      font-size: 0.7rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      color: #ffffff;
      margin-bottom: 16px;
    }

    .hero-badge-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #4ade80;
    }

    /* Interactive 4-Program Grid */
    .program-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
    }

    .program-pill {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: 8px;
      min-height: 44px;
      padding: 8px 11px;
      border-radius: 11px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #ffffff;
      font-size: 0.76rem;
      font-weight: 600;
      text-align: left;
      line-height: 1.25;
      cursor: pointer;
      transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
      -webkit-tap-highlight-color: transparent;
    }

    .program-pill.active {
      background: #ffffff;
      color: var(--utbk-primary-dark);
      border-color: #ffffff;
    }

    .program-pill svg {
      flex-shrink: 0;
      width: 16px;
      height: 16px;
    }

    .program-detail-box {
      margin-top: 10px;
      background: rgba(0, 22, 45, 0.28);
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 11px;
      padding: 9px 12px;
      font-size: 0.76rem;
      line-height: 1.45;
      color: rgba(255, 255, 255, 0.95);
      text-align: left;
      display: flex;
      align-items: flex-start;
      gap: 8px;
    }

    /* Card Body */
    .auth-body {
      padding: 20px 22px 24px;
    }

    .auth-tabs {
      display: grid;
      grid-template-columns: 1fr 1fr;
      background: #f1f5f9;
      padding: 4px;
      border-radius: 12px;
      margin-bottom: 16px;
    }

    .auth-tab {
      text-align: center;
      padding: 9px 12px;
      border-radius: 9px;
      font-size: 0.85rem;
      font-weight: 700;
      color: var(--utbk-muted);
      text-decoration: none;
    }

    .auth-tab.active {
      background: #ffffff;
      color: var(--utbk-primary);
      box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
    }

    .info-callout {
      display: flex;
      align-items: center;
      gap: 10px;
      background: #eff6ff;
      border: 1px solid #dbeafe;
      color: #1e40af;
      border-radius: 11px;
      padding: 10px 12px;
      font-size: 0.8rem;
      line-height: 1.4;
      margin-bottom: 16px;
    }

    .info-callout svg {
      flex-shrink: 0;
      color: var(--utbk-primary);
    }

    .field-label {
      display: block;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      color: #475569;
      margin-bottom: 6px;
    }

    .input-icon-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-leading-icon {
      position: absolute;
      left: 13px;
      color: #94a3b8;
      pointer-events: none;
      display: flex;
    }

    .utbk-input {
      width: 100%;
      height: 44px;
      background: var(--utbk-input-bg);
      border: 1.5px solid transparent;
      border-radius: 11px;
      padding: 0 14px 0 40px;
      font-size: 0.92rem;
      font-weight: 500;
      color: var(--utbk-text);
      outline: none;
      transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .utbk-input.has-trailing { padding-right: 44px; }

    .utbk-input:focus {
      background: #ffffff;
      border-color: var(--utbk-primary);
    }

    .input-icon-wrap:focus-within .input-leading-icon {
      color: var(--utbk-primary);
    }

    .utbk-input.is-invalid {
      border-color: #ef4444;
      background: #fef2f2;
    }

    .toggle-pass-btn {
      position: absolute;
      right: 8px;
      background: transparent;
      border: none;
      color: #64748b;
      padding: 6px;
      border-radius: 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .invalid-feedback {
      display: block;
      font-size: 0.76rem;
      color: #dc2626;
      margin-top: 4px;
      font-weight: 600;
    }

    .btn-utbk-primary {
      width: 100%;
      height: 46px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      background: var(--utbk-primary);
      color: #ffffff;
      border: none;
      border-radius: 11px;
      font-size: 0.95rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.15s ease;
    }

    .btn-utbk-primary:hover {
      background: var(--utbk-primary-dark);
      color: #ffffff;
    }

    .btn-utbk-outline {
      width: 100%;
      height: 44px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #ffffff;
      color: var(--utbk-primary);
      border: 1.5px solid #cbd5e1;
      border-radius: 11px;
      font-size: 0.9rem;
      font-weight: 700;
      text-decoration: none;
      transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .btn-utbk-outline:hover {
      border-color: var(--utbk-primary);
      background: #f0f9ff;
      color: var(--utbk-primary-dark);
    }

    .divider-text {
      display: flex;
      align-items: center;
      gap: 12px;
      color: #94a3b8;
      font-size: 0.78rem;
      margin: 16px 0 12px;
    }

    .divider-text::before,
    .divider-text::after {
      content: "";
      flex: 1;
      height: 1px;
      background: #e2e8f0;
    }

    .auth-footer {
      margin-top: 16px;
      text-align: center;
      color: rgba(255, 255, 255, 0.78);
      font-size: 0.76rem;
    }

    .auth-footer a {
      color: #ffffff;
      font-weight: 600;
      text-decoration: none;
    }

    @media (max-width: 480px) {
      .auth-wrapper { padding: 12px 10px; justify-content: flex-start; }
      .auth-hero { padding: 22px 16px 18px; }
      .logo-circle { width: 78px; height: 78px; }
      .hero-title { font-size: 1.12rem; }
      .auth-body { padding: 18px 16px 22px; }
      .program-pill { font-size: 0.72rem; padding: 7px 9px; }
    }
  </style>
</head>

<body>
  <div class="auth-wrapper">
    <div class="auth-card">
      <div class="auth-hero">
        <a href="{{url('/')}}" class="logo-circle">
          <img src="{{asset($template->logo_besar)}}?v=111" alt="Logo {{$template->nama}}">
        </a>
        <h1 class="hero-title">No.1 Tryout CAT Seleksi &amp; UTBK</h1>
        <div class="hero-subtitle">Disusun oleh Tim UTBK</div>
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          <span>Portal Resmi &middot; Platform CAT Nasional</span>
        </div>

        <div class="program-grid" role="tablist" aria-label="Program Tryout UTBK">
          <button type="button" class="program-pill active" data-program="sekolah">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            <span>Seleksi Sekolah</span>
          </button>
          <button type="button" class="program-pill" data-program="ptn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            <span>Seleksi Perguruan Tinggi</span>
          </button>
          <button type="button" class="program-pill" data-program="tka">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            <span>Ujian TKA</span>
          </button>
          <button type="button" class="program-pill" data-program="kedinasan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <span>Seleksi Kedinasan</span>
          </button>
        </div>

        <div class="program-detail-box">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7dd3fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
          <span id="programDetailText">Simulasi CAT masuk sekolah unggulan &amp; favorit dengan penilaian real-time dan pembahasan lengkap.</span>
        </div>
      </div>

      <div class="auth-body">
        <div class="auth-tabs">
          <a href="{{url('login')}}" class="auth-tab active">Masuk</a>
          <a href="{{url('buatakun')}}" class="auth-tab">Daftar Akun</a>
        </div>

        <div class="info-callout">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
          <span>Masukkan alamat email dan kata sandi yang terdaftar untuk mulai mengerjakan Tryout CAT.</span>
        </div>

        @if($errors->any())
        <div class="alert alert-danger py-2 px-3 rounded-3 small" role="alert">
          {{$errors->first()}}
        </div>
        @endif

        <form method="post" id="formLogin">
          @csrf
          <div class="form-group mb-3">
            <label class="field-label" for="username">Email</label>
            <div class="input-icon-wrap">
              <span class="input-leading-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </span>
              <input type="email" class="utbk-input" id="username" name="username" placeholder="nama@email.com" autocomplete="email">
            </div>
          </div>

          <div class="form-group mb-3">
            <label class="field-label" for="password">Password</label>
            <div class="input-icon-wrap">
              <span class="input-leading-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              </span>
              <input type="password" class="utbk-input has-trailing" id="password" name="password" placeholder="Masukkan Password" autocomplete="current-password">
              <button type="button" class="toggle-pass-btn" data-target="password" aria-label="Tampilkan atau sembunyikan password">
                <svg class="eye-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg class="eye-closed d-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
            <label class="d-inline-flex align-items-center gap-2 text-muted small" style="cursor:pointer;">
              <input type="checkbox" class="form-check-input m-0">
              <span>Ingat Saya</span>
            </label>
            <a href="{{url('lupapassword')}}" class="small fw-bold text-decoration-none" style="color: var(--utbk-primary);">Lupa Kata Sandi?</a>
          </div>

          <button type="submit" class="btn-utbk-primary" id="btnLoginSubmit">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
            <span>Masuk</span>
          </button>

          <div class="divider-text">Belum punya akun?</div>

          <a href="{{url('buatakun')}}" class="btn-utbk-outline">
            Daftar Akun Baru
          </a>
        </form>
      </div>
    </div>

    <div class="auth-footer">
      &copy; {{ date('Y') }} Tim UTBK &middot; <a href="{{url('/')}}">{{$template->nama}}</a>
    </div>
  </div>

  <script src="{{ asset('layout/adminlte3/plugins/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('layout/adminlte3/plugins/jquery-validation/additional-methods.min.js') }}"></script>
  <script src='https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.6/dist/loadingoverlay.min.js'></script>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{ asset('js/global.js') }}"></script>
  <script>
    $(document).ready(function(){
      const programInfo = {
        sekolah: "Simulasi CAT masuk sekolah unggulan & favorit dengan penilaian real-time dan pembahasan lengkap.",
        ptn: "Tryout UTBK-SNBT & seleksi mandiri Perguruan Tinggi Negeri berbasis sistem CAT & analisis peluang lolos.",
        tka: "Latihan Tes Kemampuan Akademik (TKA) terstruktur lengkap dengan timer ujian, skor, dan kunci jawaban.",
        kedinasan: "Persiapan seleksi sekolah kedinasan (STAN, STIS, IPDN, dll) dengan soal HOTS sesuai kisi-kisi terbaru."
      };

      $('.program-pill').on('click', function(){
        const key = $(this).data('program');
        $('.program-pill').removeClass('active');
        $(this).addClass('active');
        $('#programDetailText').text(programInfo[key]);
      });

      $('.toggle-pass-btn').on('click', function(){
        const targetId = $(this).data('target');
        const input = $('#' + targetId);
        const isPass = input.attr('type') === 'password';
        input.attr('type', isPass ? 'text' : 'password');
        $(this).find('.eye-open').toggleClass('d-none', isPass);
        $(this).find('.eye-closed').toggleClass('d-none', !isPass);
      });

      $('#formLogin').validate({
        rules: {
          username: { required: true, email: true },
          password: { required: true }
        },
        messages: {
          username: {
            required: "Email tidak boleh kosong",
            email: "Masukkan email yang benar!"
          },
          password: {
            required: "Password tidak boleh kosong"
          }
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
        },
        highlight: function (element) { $(element).addClass('is-invalid'); },
        unhighlight: function (element) { $(element).removeClass('is-invalid'); },
        submitHandler: function () {
          var formData = new FormData($('#formLogin')[0]);
          var url = "{{ url('userauth') }}";
          $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
          });
          $.ajax({
            url: url,
            type: 'POST',
            dataType: "JSON",
            data: formData,
            contentType: false,
            processData: false,
            beforeSend: function () {
              $.LoadingOverlay("show", { image: "{{asset('/image/global/loading.gif')}}" });
            },
            success: function (response) {
              if (response.status === true) {
                Swal.fire({
                  title: response.message,
                  icon: 'success',
                  showConfirmButton: false
                });
                setTimeout(function () {
                  window.location.href = response.redirect;
                }, 1000);
              } else {
                Swal.fire({
                  title: response.message,
                  icon: 'error',
                  confirmButtonText: 'Ok',
                  showCloseButton: true
                });
              }
            },
            error: function () {
              Swal.fire({
                title: 'Terjadi kesalahan, silakan coba lagi.',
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
    });
  </script>
</body>

</html>
