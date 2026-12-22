<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  @php
    $template = App\Models\Template::where('id','<>','~')->first();
  @endphp
  <title>Daftar Akun — {{$template->nama}}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" href="{{asset($template->logo_kecil)}}" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
      max-width: 520px;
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
      padding: 24px 20px 18px;
      text-align: center;
      color: #ffffff;
    }

    .logo-circle {
      width: 86px;
      height: 86px;
      margin: 0 auto 12px;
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
      font-size: 1.18rem;
      font-weight: 700;
      line-height: 1.3;
      margin: 0 0 4px;
    }

    .hero-subtitle {
      font-size: 0.84rem;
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
      font-size: 0.68rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      color: #ffffff;
      margin-bottom: 14px;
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
      padding: 8px 12px;
      font-size: 0.75rem;
      line-height: 1.45;
      color: rgba(255, 255, 255, 0.95);
      text-align: left;
      display: flex;
      align-items: flex-start;
      gap: 8px;
    }

    /* Body */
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

    /* Stepper */
    .wizard-stepper {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 16px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 9px 12px;
    }

    .step-item {
      display: flex;
      align-items: center;
      gap: 8px;
      flex: 1;
      font-size: 0.78rem;
      font-weight: 600;
      color: #94a3b8;
      cursor: pointer;
    }

    .step-item.active {
      color: var(--utbk-primary);
      font-weight: 700;
    }

    .step-item.done { color: #059669; }

    .step-num {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      font-weight: 700;
      background: #e2e8f0;
      color: #64748b;
      flex-shrink: 0;
    }

    .step-item.active .step-num {
      background: var(--utbk-primary);
      color: #ffffff;
    }

    .step-item.done .step-num {
      background: #10b981;
      color: #ffffff;
    }

    .step-divider {
      width: 20px;
      height: 2px;
      background: #cbd5e1;
      flex-shrink: 0;
    }

    /* Form Controls */
    .field-label {
      display: block;
      font-size: 0.74rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      color: #475569;
      margin-bottom: 5px;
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
      z-index: 2;
    }

    .utbk-input,
    .utbk-select {
      width: 100%;
      height: 44px;
      background: var(--utbk-input-bg);
      border: 1.5px solid transparent;
      border-radius: 11px;
      padding: 0 14px 0 40px;
      font-size: 0.9rem;
      font-weight: 500;
      color: var(--utbk-text);
      outline: none;
      transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .utbk-select { padding-left: 14px; }
    .utbk-input.has-trailing { padding-right: 42px; }

    .utbk-input:focus,
    .utbk-select:focus {
      background: #ffffff;
      border-color: var(--utbk-primary);
    }

    .input-icon-wrap:focus-within .input-leading-icon {
      color: var(--utbk-primary);
    }

    .utbk-input.is-invalid,
    .utbk-select.is-invalid {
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
      font-size: 0.74rem;
      color: #dc2626;
      margin-top: 4px;
      font-weight: 600;
    }

    /* Select2 styling override */
    .select2-container { width: 100% !important; }

    .select2-container--default .select2-selection--single {
      height: 44px !important;
      background: var(--utbk-input-bg) !important;
      border: 1.5px solid transparent !important;
      border-radius: 11px !important;
      display: flex !important;
      align-items: center !important;
      padding-left: 8px !important;
    }

    .select2-container--default.select2-container--open .select2-selection--single {
      background: #ffffff !important;
      border-color: var(--utbk-primary) !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 42px !important;
      right: 8px !important;
    }

    .select2-error .select2-selection--single {
      border-color: #ef4444 !important;
      background: #fef2f2 !important;
    }

    .match-hint {
      font-size: 0.73rem;
      font-weight: 600;
      margin-top: 4px;
      display: none;
    }

    .match-hint.ok { display: block; color: #059669; }
    .match-hint.warn { display: block; color: #dc2626; }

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
      font-size: 0.93rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.15s ease;
    }

    .btn-utbk-primary:hover {
      background: var(--utbk-primary-dark);
      color: #ffffff;
    }

    .btn-utbk-secondary {
      height: 46px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      background: #f1f5f9;
      color: #334155;
      border: 1px solid #cbd5e1;
      border-radius: 11px;
      padding: 0 16px;
      font-size: 0.9rem;
      font-weight: 700;
      cursor: pointer;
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
      font-size: 0.88rem;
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
      .auth-hero { padding: 20px 15px 16px; }
      .logo-circle { width: 78px; height: 78px; }
      .hero-title { font-size: 1.1rem; }
      .auth-body { padding: 16px 15px 22px; }
      .program-pill { font-size: 0.72rem; padding: 7px 8px; }
      .wizard-stepper { padding: 8px 10px; font-size: 0.74rem; }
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
          <span>Pendaftaran Akun Resmi &middot; Gratis</span>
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
          <a href="{{url('login')}}" class="auth-tab">Masuk</a>
          <a href="{{url('buatakun')}}" class="auth-tab active">Daftar Akun</a>
        </div>

        <div class="wizard-stepper">
          <div class="step-item active" id="stepIndicator1" data-step="1">
            <span class="step-num">1</span>
            <span>Data Diri &amp; Akun</span>
          </div>
          <div class="step-divider"></div>
          <div class="step-item" id="stepIndicator2" data-step="2">
            <span class="step-num">2</span>
            <span>Wilayah &amp; Target</span>
          </div>
        </div>

        <form method="post" id="formRegister">
          @csrf
          <input type="hidden" id="affiliate_code_hidden" name="affiliate_code" value="{{ $ref }}">

          <!-- STEP 1 -->
          <div id="stepPanel1">
            <div class="row g-2 mb-2">
              <div class="col-sm-6">
                <div class="form-group mb-2">
                  <label class="field-label" for="name">Nama Lengkap</label>
                  <div class="input-icon-wrap">
                    <span class="input-leading-icon">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <input type="text" class="utbk-input" id="name" name="name" placeholder="Nama lengkap">
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group mb-2">
                  <label class="field-label" for="no_wa">No. Telepon / WhatsApp</label>
                  <div class="input-icon-wrap">
                    <span class="input-leading-icon">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </span>
                    <input type="text" class="utbk-input angka" id="no_wa" name="no_wa" placeholder="08123xxxxxx" inputmode="numeric">
                  </div>
                </div>
              </div>
            </div>

            <div class="row g-2 mb-2">
              <div class="col-sm-6">
                <div class="form-group mb-2">
                  <label class="field-label" for="email">Email</label>
                  <div class="input-icon-wrap">
                    <span class="input-leading-icon">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </span>
                    <input type="email" class="utbk-input" id="email" name="email" placeholder="nama@email.com">
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group mb-2">
                  <label class="field-label" for="ulangi_email">Ulangi Email</label>
                  <div class="input-icon-wrap">
                    <span class="input-leading-icon">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                    <input type="email" class="utbk-input" id="ulangi_email" name="ulangi_email" placeholder="Ulangi email">
                  </div>
                  <div class="match-hint" id="emailMatchHint"></div>
                </div>
              </div>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-sm-6">
                <div class="form-group mb-2">
                  <label class="field-label" for="password">Password</label>
                  <div class="input-icon-wrap">
                    <span class="input-leading-icon">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input type="password" class="utbk-input has-trailing" id="password" name="password" placeholder="Min. 4 karakter">
                    <button type="button" class="toggle-pass-btn" data-target="password" aria-label="Tampilkan password">
                      <svg class="eye-open" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                      <svg class="eye-closed d-none" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group mb-2">
                  <label class="field-label" for="ulangi_password">Ulangi Password</label>
                  <div class="input-icon-wrap">
                    <span class="input-leading-icon">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input type="password" class="utbk-input has-trailing" id="ulangi_password" name="ulangi_password" placeholder="Ulangi password">
                    <button type="button" class="toggle-pass-btn" data-target="ulangi_password" aria-label="Tampilkan ulangi password">
                      <svg class="eye-open" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                      <svg class="eye-closed d-none" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                  </div>
                  <div class="match-hint" id="passMatchHint"></div>
                </div>
              </div>
            </div>

            <button type="button" class="btn-utbk-primary" id="btnNextStep">
              <span>Lanjut ke Wilayah &amp; Target</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </div>

          <!-- STEP 2 -->
          <div class="d-none" id="stepPanel2">
            <div class="row g-2 mb-2">
              <div class="col-sm-6">
                <div class="form-group mb-2">
                  <label class="field-label" for="provinsi">Provinsi</label>
                  <select class="form-control _select2" id="provinsi" name="provinsi">
                    <option value=""></option>
                    @foreach($provinsi as $data)
                    <option value="{{$data->id_prov}}">{{$data->nama}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group mb-2">
                  <label class="field-label" for="kabupaten">Kota / Kabupaten</label>
                  <select class="form-control _select2" id="kabupaten" name="kabupaten">
                    <option value=""></option>
                  </select>
                </div>
              </div>
            </div>

            <div class="form-group mb-3">
              <label class="field-label" for="univ_tujuan">Rencana Pendidikan / Kuliah (opsional)</label>
              <select class="utbk-select" id="univ_tujuan" name="univ_tujuan">
                <option value="Perguruan Tinggi Dalam Negeri">Perguruan Tinggi Dalam Negeri</option>
                <option value="Perguruan Tinggi Luar Negeri">Perguruan Tinggi Luar Negeri</option>
                <option value="Pondok Pesantren / Keagamaan">Pondok Pesantren / Keagamaan</option>
              </select>
            </div>

            <div class="form-group mb-3">
              <label class="field-label" for="nama_kampus">Nama Sekolah / Kampus Target (opsional)</label>
              <div class="input-icon-wrap">
                <span class="input-leading-icon">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                </span>
                <input type="text" class="utbk-input" id="nama_kampus" name="nama_kampus" placeholder="Contoh: UGM / UI / PKN STAN / SMA Unggulan">
              </div>
            </div>

            <div class="form-group mb-4">
              <label class="field-label" for="affiliate_code">Kode Affiliate (opsional)</label>
              <div class="input-icon-wrap">
                <span class="input-leading-icon">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                </span>
                <input type="text" class="utbk-input" id="affiliate_code" name="affiliate_code_display" placeholder="Masukkan kode affiliate jika ada">
              </div>
            </div>

            <div class="d-flex gap-2">
              <button type="button" class="btn-utbk-secondary" id="btnPrevStep">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                <span>Kembali</span>
              </button>
              <button type="submit" class="btn-utbk-primary flex-grow-1">
                <span>Daftar Sekarang</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
              </button>
            </div>
          </div>

          <div class="divider-text">Sudah punya akun?</div>

          <a href="{{url('login')}}" class="btn-utbk-outline">
            Masuk Sekarang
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
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="{{ asset('js/global.js') }}"></script>

  <script>
    if (!localStorage.getItem('redirect_after_login')) {
      localStorage.setItem('redirect_after_login', window.location.href);
    }

    document.addEventListener("DOMContentLoaded", function () {
      let refFromURL = @json($ref);
      let storedRef = localStorage.getItem('affiliate_code');
      if (refFromURL) {
        localStorage.setItem('affiliate_code', refFromURL);
        $('#affiliate_code').val(refFromURL);
        $('#affiliate_code_hidden').val(refFromURL);
      } else if (storedRef) {
        $('#affiliate_code').val(storedRef);
        $('#affiliate_code_hidden').val(storedRef);
      }
    });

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

      $('#email, #ulangi_email').on('input', function(){
        const e1 = $('#email').val();
        const e2 = $('#ulangi_email').val();
        const hint = $('#emailMatchHint');
        if (!e2) { hint.removeClass('ok warn').text(''); return; }
        if (e1 === e2) {
          hint.removeClass('warn').addClass('ok').text('Email cocok');
        } else {
          hint.removeClass('ok').addClass('warn').text('Email belum sama');
        }
      });

      $('#password, #ulangi_password').on('input', function(){
        const p1 = $('#password').val();
        const p2 = $('#ulangi_password').val();
        const hint = $('#passMatchHint');
        if (!p2) { hint.removeClass('ok warn').text(''); return; }
        if (p1 === p2) {
          hint.removeClass('warn').addClass('ok').text('Password cocok');
        } else {
          hint.removeClass('ok').addClass('warn').text('Password belum sama');
        }
      });

      getSemuaKota('provinsi','kabupaten','{{ url("/getKabupaten") }}','{{asset("/image/global/loading.gif")}}');

      $(".angka").on('input paste', function () { hanyaAngka(this); });

      var validator = $('#formRegister').validate({
        ignore: [],
        rules: {
          name: { required: true },
          no_wa: { required: true, minlength: 10, maxlength: 15 },
          email: { required: true, email: true },
          ulangi_email: { email: true, required: true, equalTo: "#email" },
          password: { required: true, minlength: 4 },
          ulangi_password: { required: true, equalTo: "#password" },
          provinsi: { required: true },
          kabupaten: { required: true }
        },
        messages: {
          name: { required: "Nama tidak boleh kosong" },
          no_wa: {
            required: "Nomor telepon/whatsapp tidak boleh kosong",
            minlength: "Masukkan nomor yang benar",
            maxlength: "Masukkan nomor yang benar"
          },
          email: {
            required: "Email tidak boleh kosong",
            email: "Masukkan email yang benar"
          },
          ulangi_email: {
            equalTo: "Ulangi email harus sama",
            required: "Ulangi email tidak boleh kosong",
            email: "Masukkan email yang benar"
          },
          password: {
            required: "Password tidak boleh kosong",
            minlength: "Masukkan minimal 4 karakter"
          },
          ulangi_password: {
            required: "Ulangi password tidak boleh kosong",
            equalTo: "Ulangi password harus sama"
          },
          provinsi: { required: "Provinsi tidak boleh kosong" },
          kabupaten: { required: "Kota/Kabupaten tidak boleh kosong" }
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
          error.addClass('invalid-feedback');
          element.closest('.form-group').append(error);
        },
        highlight: function (element) {
          $(element).addClass('is-invalid');
          if (element.tagName.toLowerCase() === 'select') {
            $('#' + element.getAttribute('id')).parent().addClass('select2-error');
          }
        },
        unhighlight: function (element) {
          $(element).removeClass('is-invalid');
          if (element.tagName.toLowerCase() === 'select') {
            $('#' + element.getAttribute('id')).parent().removeClass('select2-error');
          }
        },
        submitHandler: function () {
          let refLocal = localStorage.getItem('affiliate_code');
          let affiliateCode = $('#affiliate_code').val().trim() || refLocal || $('#affiliate_code_hidden').val();
          $('#affiliate_code_hidden').val(affiliateCode);
          var formData = new FormData($('#formRegister')[0]);
          var url = "{{ url('/storeregister') }}";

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
                  let redirect = localStorage.getItem('redirect_after_login') || response.redirect;
                  if (redirect) {
                    localStorage.removeItem('redirect_after_login');
                    window.location.href = redirect;
                  } else {
                    window.location.href = "{{ url('/home') }}";
                  }
                }, 1500);
              } else {
                Swal.fire({
                  title: response.message,
                  icon: 'error',
                  confirmButtonText: 'Ok',
                  showCloseButton: true
                });
              }
            },
            error: function (xhr) {
              let msg = 'Terjadi kesalahan, silakan coba lagi.';
              if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
              }
              Swal.fire({
                title: msg,
                icon: 'warning',
                confirmButtonText: 'Ok',
                confirmButtonColor: '#00609e'
              });
            },
            complete: function () {
              $.LoadingOverlay("hide");
            }
          });
        }
      });

      function goToStep(step) {
        if (step === 2) {
          const step1Fields = ['#name', '#no_wa', '#email', '#ulangi_email', '#password', '#ulangi_password'];
          let valid = true;
          step1Fields.forEach(function(sel){
            if (!validator.element(sel)) valid = false;
          });
          if (!valid) return;

          $('#stepPanel1').addClass('d-none');
          $('#stepPanel2').removeClass('d-none');
          $('#stepIndicator1').removeClass('active').addClass('done');
          $('#stepIndicator2').addClass('active');
        } else {
          $('#stepPanel2').addClass('d-none');
          $('#stepPanel1').removeClass('d-none');
          $('#stepIndicator2').removeClass('active');
          $('#stepIndicator1').removeClass('done').addClass('active');
        }
      }

      $('#btnNextStep, #stepIndicator2').on('click', function(){ goToStep(2); });
      $('#btnPrevStep, #stepIndicator1').on('click', function(){ goToStep(1); });
    });
  </script>
</body>

</html>
