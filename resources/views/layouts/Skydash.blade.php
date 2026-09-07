<!DOCTYPE html>

<html lang="en">



<head>

  <!-- Required meta tags -->

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  @php

    $template = cache()->remember('template.primary', 300, fn () => App\Models\Template::where('id','<>','~')->first());

  @endphp

  <title>{{$template->nama}}</title>

  <meta name="csrf-token" content="{{ csrf_token() }}" />

  <!-- Google Font -->

  <link rel="preconnect" href="https://fonts.googleapis.com">

  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


  <!-- plugins:css -->

  <link rel="stylesheet" href="{{ asset('layout/skydash/vendors/feather/feather.css') }}">

  <link rel="stylesheet" href="{{ asset('layout/skydash/vendors/ti-icons/css/themify-icons.css') }}">

  <link rel="stylesheet" href="{{ asset('layout/skydash/vendors/css/vendor.bundle.base.css') }}">

  <!-- endinject -->

  <!-- Plugin css for this page -->

  <link rel="stylesheet" href="{{ asset('layout/skydash/vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">

  <link rel="stylesheet" href="{{ asset('layout/skydash/vendors/ti-icons/css/themify-icons.css') }}">

  <link rel="stylesheet" type="text/css" href="{{ asset('layout/skydash/js/select.dataTables.min.css') }}">

  <!-- End plugin css for this page -->

  <!-- inject:css -->

  <link rel="stylesheet" href="{{ asset('layout/skydash/css/vertical-layout-light/style.css') }}">

  <!-- endinject -->

  <link rel="shortcut icon" href="{{asset($template->logo_kecil)}}" />

  <link rel="stylesheet" href="{{ asset('layout/skydash/vendors/mdi/css/materialdesignicons.min.css') }}">

  <link rel="stylesheet" href="{{ asset('css/skydash.css') }}?v={{ file_exists(public_path('css/skydash.css')) ? filemtime(public_path('css/skydash.css')) : '1' }}">

  <script src="https://kit.fontawesome.com/f121295e13.js" crossorigin="anonymous"></script>



</head>

<body>
  <style>
    @media (max-width: 991px) {

        /* DEFAULT: sidebar disembunyikan */
        .sidebar-offcanvas {
            left: -260px !important;
            transition: left 0.3s ease-in-out !important;
        }

        /* SAAT ACTIVE: sidebar muncul */
        .sidebar-offcanvas.active {
            left: 0 !important;
        }
    }

  </style>
  <div class="container-scroller">

    <!-- partial:partials/_navbar.html -->
    
    @if(auth()->check())

    <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">

      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center d-sm-none">

      <!--  <a class="navbar-brand brand-logo mr-5" href="https://apps.utbk.or.id/"><img src="{{asset($template->logo_besar)}}" class="mr-2" alt="logo"/></a>

        <a class="navbar-brand brand-logo-mini" href="https://apps.utbk.or.id/"><img src="{{asset($template->logo_kecil)}}" alt="logo"/></a>
-->
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">

          <span class="icon-menu"></span>

        </button>

      </div>

      <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">

        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">

          <span class="icon-menu"></span>

        </button>
        <!-- <ul class="navbar-nav mr-lg-2">

          <li class="nav-item nav-search d-none d-lg-block">

            <div class="input-group">

              <div class="input-group-prepend hover-cursor" id="navbar-search-icon">

                <span class="input-group-text" id="search">

                  <i class="icon-search"></i>

                </span>

              </div>

              <input type="text" class="form-control" id="navbar-search-input" placeholder="Search now" aria-label="search" aria-describedby="search">

            </div>

          </li>

        </ul> -->

        @php
          $jumlahTransaksiBelumBayar = 0;
          $jumlahKeranjang = 0;

          if(auth()->check()){
              $jumlahTransaksiBelumBayar = cache()->remember('nav.pending_tx.'.Auth::id(), 30, fn () =>
                  App\Models\Transaksi::where('fk_user_id', Auth::id())->where('status', 0)->count()
              );

              $jumlahKeranjang = cache()->remember('nav.cart.'.Auth::id(), 30, fn () =>
                  App\Models\Keranjang::where('fk_user_id', Auth::id())->where('status', 0)->count()
              );
          }
        @endphp

        <ul class="navbar-nav navbar-nav-right">

          <!-- <li class="nav-item dropdown">

            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="{{url('keranjangku')}}">

              <i class="ti-shopping-cart mx-0"></i>

              @if($jumlahKeranjang > 0)

              <span class="count"></span>

              @endif

            </a>

          </li> -->

          <li class="nav-item dropdown">

            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">

              <i class="icon-bell mx-0"></i>

              @if($jumlahTransaksiBelumBayar > 0)

              <span class="count"></span>

              @endif

            </a>

            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">

              <p class="mb-0 font-weight-normal float-left dropdown-header">Notifikasi</p>

              <a href="{{url('pembelian')}}" class="dropdown-item preview-item">

                <div class="preview-thumbnail">

                  <div class="preview-icon bg-warning">

                    <i class="ti-shopping-cart mx-0"></i>

                  </div>

                </div>

                <div class="preview-item-content">

                  <h6 class="preview-subject font-weight-normal">Transaksi</h6>

                  <p class="font-weight-light small-text mb-0 text-muted">

                    @if($jumlahTransaksiBelumBayar > 0)

                      {{$jumlahTransaksiBelumBayar}} transaksi belum dibayar

                    @else

                      Belum ada transaksi baru

                    @endif

                  </p>

                </div>

              </a>

            </div>

          </li>

          <li class="nav-item nav-profile dropdown">

            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">

            @if(auth()->check())
                <img src="{{ Auth::user()->photo ? asset(Auth::user()->photo) : asset('image/global/unknown_user.png') }}" alt="profile"/>
            @else
                <img src="{{ asset('image/global/unknown_user.png') }}" alt="profile"/>
            @endif
            </a>

            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">

              <!-- <a href="{{url('profileuser')}}" class="dropdown-item">

                <i class="ti-user text-primary"></i>

                Akun Saya

              </a> -->

              <!-- <a href="{{url('listalamat')}}" class="dropdown-item">

                <i class="ti-location-pin text-primary"></i>

                Alamat

              </a> -->

              <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">

                <i class="ti-power-off text-primary"></i>

                Logout

              </a>

              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">

                  @csrf

              </form>

            </div>

          </li>

          <!-- <li class="nav-item nav-settings d-none d-lg-flex">

            <a class="nav-link" href="#">

              <i class="icon-ellipsis"></i>

            </a>

          </li> -->

        </ul>

      </div>

    </nav>

    <!-- partial -->

    <div class="container-fluid page-body-wrapper"><!-- partial:partials/_settings-panel.html -->

      <div class="theme-setting-wrapper">
        <div id="settings-trigger" data-bs-toggle="tooltip" data-bs-placement="top" title="Klik Untuk Informasi Lebih Lanjut">
          <a href="https://api.whatsapp.com/send?phone={{ $template->no_hp }}&text=Halo%20Admin%20Saya%20Mau%20Bertanya" style="border-radius: 50%;" target="_blank" type="button" class="btn btn-success btn-sm btn-icon-text wa-button" style="white-space:nowrap">
          <img width="30px" src="{{asset('image/global/wa.png')}}" alt="">
          </a>
        </div>
        <!-- <div id="theme-settings" class="settings-panel">

          <i class="settings-close ti-close"></i>

          <p class="settings-heading">SIDEBAR SKINS</p>

          <div class="sidebar-bg-options selected" id="sidebar-light-theme"><div class="img-ss rounded-circle bg-light border mr-3"></div>Light</div>

          <div class="sidebar-bg-options" id="sidebar-dark-theme"><div class="img-ss rounded-circle bg-dark border mr-3"></div>Dark</div>

          <p class="settings-heading mt-2">HEADER SKINS</p>

          <div class="color-tiles mx-0 px-4">

            <div class="tiles success"></div>

            <div class="tiles warning"></div>

            <div class="tiles danger"></div>

            <div class="tiles info"></div>

            <div class="tiles dark"></div>

            <div class="tiles default"></div>

          </div>

        </div> -->

      </div>

      <div id="right-sidebar" class="settings-panel">

        <i class="settings-close ti-close"></i>

        <ul class="nav nav-tabs border-top" id="setting-panel" role="tablist">

          <li class="nav-item">

            <a class="nav-link active" id="todo-tab" data-toggle="tab" href="#todo-section" role="tab" aria-controls="todo-section" aria-expanded="true">TO DO LIST</a>

          </li>

          <li class="nav-item">

            <a class="nav-link" id="chats-tab" data-toggle="tab" href="#chats-section" role="tab" aria-controls="chats-section">CHATS</a>

          </li>

        </ul>

        <div class="tab-content" id="setting-content">

          <div class="tab-pane fade show active scroll-wrapper" id="todo-section" role="tabpanel" aria-labelledby="todo-section">

            <div class="add-items d-flex px-3 mb-0">

              <form class="form w-100">

                <div class="form-group d-flex">

                  <input type="text" class="form-control todo-list-input" placeholder="Add To-do">

                  <button type="submit" class="add btn btn-primary todo-list-add-btn" id="add-task">Add</button>

                </div>

              </form>

            </div>

            <div class="list-wrapper px-3">

              <ul class="d-flex flex-column-reverse todo-list">

                <li>

                  <div class="form-check">

                    <label class="form-check-label">

                      <input class="checkbox" type="checkbox">

                      Team review meeting at 3.00 PM

                    </label>

                  </div>

                  <i class="remove ti-close"></i>

                </li>

                <li>

                  <div class="form-check">

                    <label class="form-check-label">

                      <input class="checkbox" type="checkbox">

                      Prepare for presentation

                    </label>

                  </div>

                  <i class="remove ti-close"></i>

                </li>

                <li>

                  <div class="form-check">

                    <label class="form-check-label">

                      <input class="checkbox" type="checkbox">

                      Resolve all the low priority tickets due today

                    </label>

                  </div>

                  <i class="remove ti-close"></i>

                </li>

                <li class="completed">

                  <div class="form-check">

                    <label class="form-check-label">

                      <input class="checkbox" type="checkbox" checked>

                      Schedule meeting for next week

                    </label>

                  </div>

                  <i class="remove ti-close"></i>

                </li>

                <li class="completed">

                  <div class="form-check">

                    <label class="form-check-label">

                      <input class="checkbox" type="checkbox" checked>

                      Project review

                    </label>

                  </div>

                  <i class="remove ti-close"></i>

                </li>

              </ul>

            </div>

            <h4 class="px-3 text-muted mt-5 font-weight-light mb-0">Events</h4>

            <div class="events pt-4 px-3">

              <div class="wrapper d-flex mb-2">

                <i class="ti-control-record text-primary mr-2"></i>

                <span>Feb 11 2018</span>

              </div>

              <p class="mb-0 font-weight-thin text-gray">Creating component page build a js</p>

              <p class="text-gray mb-0">The total number of sessions</p>

            </div>

            <div class="events pt-4 px-3">

              <div class="wrapper d-flex mb-2">

                <i class="ti-control-record text-primary mr-2"></i>

                <span>Feb 7 2018</span>

              </div>

              <p class="mb-0 font-weight-thin text-gray">Meeting with Alisa</p>

              <p class="text-gray mb-0 ">Call Sarah Graves</p>

            </div>

          </div>

          <!-- To do section tab ends -->

          <div class="tab-pane fade" id="chats-section" role="tabpanel" aria-labelledby="chats-section">

            <div class="d-flex align-items-center justify-content-between border-bottom">

              <p class="settings-heading border-top-0 mb-3 pl-3 pt-0 border-bottom-0 pb-0">Friends</p>

              <small class="settings-heading border-top-0 mb-3 pt-0 border-bottom-0 pb-0 pr-3 font-weight-normal">See All</small>

            </div>

            <ul class="chat-list">

              <li class="list active">

                <div class="profile"><img src="{{ asset('layout/skydash/images/faces/face1.jpg') }}" alt="image"><span class="online"></span></div>

                <div class="info">

                  <p>Thomas Douglas</p>

                  <p>Available</p>

                </div>

                <small class="text-muted my-auto">19 min</small>

              </li>

              <li class="list">

                <div class="profile"><img src="{{ asset('layout/skydash/images/faces/face2.jpg') }}" alt="image"><span class="offline"></span></div>

                <div class="info">

                  <div class="wrapper d-flex">

                    <p>Catherine</p>

                  </div>

                  <p>Away</p>

                </div>

                <div class="badge badge-success badge-pill my-auto mx-2">4</div>

                <small class="text-muted my-auto">23 min</small>

              </li>

              <li class="list">

                <div class="profile"><img src="{{ asset('layout/skydash/images/faces/face3.jpg') }}" alt="image"><span class="online"></span></div>

                <div class="info">

                  <p>Daniel Russell</p>

                  <p>Available</p>

                </div>

                <small class="text-muted my-auto">14 min</small>

              </li>

              <li class="list">

                <div class="profile"><img src="{{ asset('layout/skydash/images/faces/face4.jpg') }}" alt="image"><span class="offline"></span></div>

                <div class="info">

                  <p>James Richardson</p>

                  <p>Away</p>

                </div>

                <small class="text-muted my-auto">2 min</small>

              </li>

              <li class="list">

                <div class="profile"><img src="{{ asset('layout/skydash/images/faces/face5.jpg') }}" alt="image"><span class="online"></span></div>

                <div class="info">

                  <p>Madeline Kennedy</p>

                  <p>Available</p>

                </div>

                <small class="text-muted my-auto">5 min</small>

              </li>

              <li class="list">

                <div class="profile"><img src="{{ asset('layout/skydash/images/faces/face6.jpg') }}" alt="image"><span class="online"></span></div>

                <div class="info">

                  <p>Sarah Graves</p>

                  <p>Available</p>

                </div><small class="text-muted my-auto">47 min</small>

              </li>

            </ul>

          </div>

          <!-- chat tab ends -->

        </div>

      </div>

      <!-- partial -->

      <!-- partial:partials/_sidebar.html -->

<!-- partial:partials/_sidebar.html -->
<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
    <a class="navbar-brand brand-logo m-0" href="https://apps.utbk.or.id/">
      <img src="{{ asset($template->logo_besar) }}" alt="logo"/>
    </a>
    <a class="navbar-brand brand-logo-mini m-0" href="https://apps.utbk.or.id/">
      <img src="{{ asset($template->logo_kecil) }}?v=1" alt="logo"/>
    </a>
  </div>

  <ul class="nav">

    <!-- HEADER MENU -->
    <li class="single-sidebar-menu"><div class="menulabel">MENU</div></li>

@php
    $sidebarMenus = App\Models\SidebarMenu::with('children')->whereNull('parent_id')->where('status', 1)->orderBy('urutan', 'asc')->get();
@endphp

@foreach($sidebarMenus as $item)
    @if($item->url == 'DYNAMIC_PAKET_SAYA')
        @if(auth()->check())
        <!-- PAKET SAYA (Dinamis berdasarkan transaksi pembelian) -->
        <li class="nav-item {{ $menu == 'paketsayaktg' ? 'active' : '' }}">
          <a class="nav-link collapsed" data-bs-toggle="collapse" href="#paketsayaktg" aria-expanded="false" aria-controls="paketsayaktg">
            <i class="{{ $item->icon ?: 'ti-folder' }} menu-icon"></i>
            <span class="menu-title">{{ $item->nama }}</span>
            @if($item->is_new == 1)
              <span class="badge badge-danger badge-sm" style="font-size: 8px; padding: 2px 5px; margin-left: 5px; border-radius: 4px; line-height: 1; vertical-align: middle;">NEW</span>
            @endif
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse {{ $menu == 'paketsayaktg' ? 'show' : '' }}" id="paketsayaktg">
            <ul class="nav flex-column sub-menu">
                  @php
                  $kategori = cache()->remember('nav.paket_kategori.'.Auth::id(), 60, function () {
                    $kategoriIds = App\Models\Transaksi::where('fk_user_id', Auth::id())
                      ->where('status', 1)
                      ->distinct()
                      ->pluck('fk_paket_kategori');
                    return App\Models\PaketKategori::whereIn('id', $kategoriIds)->orderBy('judul', 'asc')->get();
                  });
                  foreach ($kategori as $data) {
                    echo '<li class="nav-item"><a class="nav-link" href="' . url('paketsayasubktg') . '/' . Crypt::encrypt($data->id) . '">' . $data->judul . '</a></li>';
                  }
                  @endphp   
              <li class="nav-item"><a class="nav-link" href="{{ url('paketgratis') }}">Paket Gratis</a></li>
            </ul>
          </div>
        </li>
        @endif
    @elseif($item->children->count() > 0)
        <!-- Collapsible Dropdown Menu (seperti TKA) -->
        <li class="nav-item {{ $menu == strtolower($item->nama) ? 'active' : '' }}">
          <a class="nav-link collapsed"
             data-bs-toggle="collapse"
             href="#menu_dropdown_{{ $item->id }}"
             aria-expanded="false"
             aria-controls="menu_dropdown_{{ $item->id }}">
            <i class="{{ $item->icon ?: 'icon-grid' }} menu-icon"></i>
            <span class="menu-title">{{ $item->nama }}</span>
            @if($item->is_new == 1)
              <span class="badge badge-danger badge-sm" style="font-size: 8px; padding: 2px 5px; margin-left: 5px; border-radius: 4px; line-height: 1; vertical-align: middle;">NEW</span>
            @endif
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse {{ $menu == strtolower($item->nama) ? 'show' : '' }}" id="menu_dropdown_{{ $item->id }}">
            <ul class="nav flex-column sub-menu">
              @foreach($item->children as $child)
                @if($child->status == 1)
                    @php
                      $childUrl = '#';
                      if ($child->url == 'TKA_SMP') {
                          $smpSub = App\Models\PaketSubkategori::where('judul', 'like', '%SMP%')->first();
                          $childUrl = $smpSub ? url('belipaket/' . Crypt::encrypt($smpSub->id)) : '#';
                      } elseif ($child->url == 'TKA_SMA') {
                          $smaSub = App\Models\PaketSubkategori::where('judul', 'like', '%SMA%')->first();
                          $childUrl = $smaSub ? url('belipaket/' . Crypt::encrypt($smaSub->id)) : '#';
                      } else {
                          $childUrl = url($child->url);
                      }
                    @endphp
                    <li class="nav-item">
                      <a class="nav-link" href="{{ $childUrl }}">
                        {{ $child->nama }}
                      </a>
                    </li>
                @endif
              @endforeach
            </ul>
          </div>
        </li>
    @else
        <!-- Single/Standard Menu Item -->
        @php
            $itemUrl = '#';
            $isActive = false;
            
            if ($item->url == 'home') {
                $itemUrl = auth()->check() && Auth::user()->user_level == 3 ? url('dashboard') : url('home');
                $isActive = ($menu == 'home');
            } elseif ($item->url == 'allpaket') {
                $itemUrl = url('allpaket');
                $isActive = ($menu == 'allpaket');
            } elseif ($item->url == 'pembelian') {
                $itemUrl = url('pembelian');
                $isActive = ($menu == 'pembelian');
            } elseif ($item->url == 'faq') {
                $itemUrl = url('faq');
                $isActive = ($menu == 'faq');
            } elseif (str_starts_with($item->url, 'belipaketsubktg/')) {
                $catId = str_replace('belipaketsubktg/', '', $item->url);
                $itemUrl = url('belipaketsubktg') . '/' . Crypt::encrypt($catId);
                
                $activeCatId = null;
                if (request()->segment(2)) {
                    try {
                        $activeCatId = Crypt::decrypt(request()->segment(2));
                    } catch (\Exception $e) {}
                }
                $isActive = ($menu == 'belipaketktg' && $activeCatId == $catId);
            } else {
                $itemUrl = url($item->url);
                $isActive = ($menu == strtolower($item->nama));
            }
            
            // Cek otentikasi untuk menu tertentu
            $showMenu = true;
            if (in_array($item->url, ['pembelian', 'faq']) && !auth()->check()) {
                $showMenu = false;
            }
        @endphp
        
        @if($showMenu)
        <li class="nav-item {{ $isActive ? 'active' : '' }}">
          <a class="nav-link _nav-link" href="#" _link="{{ $itemUrl }}">
            <i class="{{ $item->icon ?: 'icon-grid' }} menu-icon"></i>
            <span class="menu-title">{{ $item->nama }}</span>
            @if($item->is_new == 1)
              <span class="badge badge-danger badge-sm" style="font-size: 8px; padding: 2px 5px; margin-left: 5px; border-radius: 4px; line-height: 1; vertical-align: middle;">NEW</span>
            @endif
          </a>
        </li>
        @endif
    @endif
@endforeach
    
    @if(auth()->check())
        <!-- PENGATURAN HEADER -->
        <li class="single-sidebar-menu mt-3">
            <div class="menulabel">PENGATURAN</div>
        </li>
        <!-- Akun Saya -->
        <li class="nav-item {{ $menu == 'ticket' ? 'active' : '' }}">
            <a class="nav-link _nav-link"
               href="#"
               _ceklink="tickets"
               _link="{{ url('tickets') }}">
                <i class="ti-ticket menu-icon"></i>
                <span class="menu-title">Tiket Saya</span>
            </a>
        </li>

        <!-- Akun Saya -->
        <li class="nav-item {{ $menu == 'profiluser' ? 'active' : '' }}">
            <a class="nav-link _nav-link"
               href="#"
               _ceklink="profiluser"
               _link="{{ url('profileuser') }}">
                <i class="ti-user menu-icon"></i>
                <span class="menu-title">Akun Saya</span>
            </a>
        </li>
        <!-- Akun Saya 
        <li class="nav-item {{ $menu == 'activity' ? 'active' : '' }}">
            <a class="nav-link _nav-link"
               href="#"
               _ceklink="profiluser"
               _link="{{ url('my-activity') }}">
                <i class="ti-clock menu-icon"></i>
                <span class="menu-title">Log Activity</span>
            </a>
        </li>-->
    @endif


    <!-- Logout -->
    @if(auth()->check())
      <li class="nav-item mt-4">
        <a class="nav-link _nav-link btn btn-primary bg-blue rounded-pill text-white border-0"
           href="#" _link="{{ url('logout') }}">
          <i class="ti-power-off menu-icon text-white"></i>
          <span class="menu-title">Logout</span>
        </a>
      </li>
      @else
      <li class="nav-item mt-4">
        <a class="nav-link _nav-link btn btn-success rounded-pill text-white border-0"
           href="#" _link="{{ url('login') }}">
          <i class="ti-user menu-icon text-white"></i>
          <span class="menu-title">Login</span>
        </a>
      </li>
      @endif

  </ul>
</nav>
      
     @endif



      <div class="{{ Auth::check() ? 'main-panel' : 'main-panel-notauth' }}">


      @section('content')        



      @show

        <!-- content-wrapper ends -->

        <!-- partial:partials/_footer.html -->
        
    @if(auth()->check())

        <footer class="footer">

          <div class="d-sm-flex justify-content-center justify-content-sm-between">

            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">{{$template->copyright}}</span>

            <!-- <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="ti-heart text-danger ml-1"></i></span> -->

          </div>

          <!-- <div class="d-sm-flex justify-content-center justify-content-sm-between">

            <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Distributed by <a href="https://www.themewagon.com/" target="_blank">Themewagon</a></span> 

          </div> -->

        </footer> 
        @endif

        <!-- partial -->

      </div>

      <!-- main-panel ends -->

    </div>   

    <!-- page-body-wrapper ends -->

  </div>

  <!-- container-scroller -->

  <!-- Bootstrap -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- plugins:js -->

  <script src="{{ asset('layout/skydash/vendors/js/vendor.bundle.base.js') }}"></script>

  <!-- endinject -->

  <!-- Plugin js for this page -->

  <script src="{{ asset('layout/skydash/vendors/chart.js/Chart.min.js') }}"></script>

  <script src="{{ asset('layout/skydash/vendors/datatables.net/jquery.dataTables.js') }}"></script>

  <script src="{{ asset('layout/skydash/vendors/datatables.net-bs4/dataTables.bootstrap4.js') }}"></script>

  <script src="{{ asset('layout/skydash/js/dataTables.select.min.js') }}"></script>



  <!-- End plugin js for this page -->

  <!-- inject:js -->

  <script src="{{ asset('layout/skydash/js/off-canvas.js') }}"></script>

  <script src="{{ asset('layout/skydash/js/hoverable-collapse.js') }}"></script>

  <script src="{{ asset('layout/skydash/js/template.js') }}"></script>

  <script src="{{ asset('layout/skydash/js/settings.js') }}"></script>

  <script src="{{ asset('layout/skydash/js/todolist.js') }}"></script>

  <!-- endinject -->

  <!-- Custom js for this page-->

  <script src="{{ asset('layout/skydash/js/dashboard.js') }}"></script>

  <script src="{{ asset('layout/skydash/js/Chart.roundedBarCharts.js') }}"></script>

  <script src="{{ asset('js/global.js') }}"></script>

  <script src="{{ asset('layout/adminlte3/plugins/jquery/jquery.min.js') }}"></script>

  <script src='https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.6/dist/loadingoverlay.min.js'></script>

  <!-- jQuery -->

  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>


  <script>

      $(document).ready(function(){

        $("._nav-link").on('click', function () {

          link = $(this).attr('_link');

          ceklink = $(this).attr('_ceklink');

          if(ceklink=="paketsayaktg"){

            $.ajaxSetup({

                headers: {

                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                }

              });

              $.ajax({

                  type: "POST",

                  dataType: "JSON",

                  url: "{{url('cekujian')}}",

                  data: "id=0",

                  // contentType: false,

                  // processData: false,

                  beforeSend: function () {

                      $.LoadingOverlay("show", {

                          image       : "{{asset('/image/global/loading.gif')}}"

                      });

                  },

                  success: function(response)

                  {

                    if (response.status === true) {

                        window.location.href = '{{url("paketsayaktg")}}';

                        return false;

                    }else{

                      

                      Swal.fire({

                        icon: 'warning',

                        html: response.message,

                        showDenyButton: true,

                        showCancelButton: true,

                        confirmButtonText: 'Lanjutkan',

                        cancelButtonText: 'Batal',

                        denyButtonText: 'Selesaikan Ujian',

                        }).then((result) => {

                            /* Read more about isConfirmed, isDenied below */

                            if (result.isConfirmed) {

                              window.location.href = '{{url("ujian")}}/'+response.idpaket;

                            }else if (result.isDenied){

                              // Selesaikan Ujian

                              idpaketmst = response.idpaket;

                              $.ajaxSetup({

                                    headers: {

                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                                    }

                                });

                                $.ajax({

                                    type: "POST",

                                    dataType: "JSON",

                                    url: "{{url('selesaiujian')}}",

                                    // async: false,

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

                                                html: response.message,

                                                icon: 'success',

                                                showConfirmButton: true

                                            }).then((result) => {

                                                $.LoadingOverlay("show", {

                                                  image       : "{{asset('/image/global/loading.gif')}}"

                                                });

                                                reload_url(1500,'{{url("paketsayaktg")}}');

                                            })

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

                              // Akhir Selesaikan Ujian

                            }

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

          }else{

            window.location.href = link;

            return false;

          }

        });

      });

      function copyPaketUrlUser(elem) {
          var url = elem.getAttribute('data-url');
          if (navigator.clipboard && window.isSecureContext) {
              navigator.clipboard.writeText(url).then(function() {
                  Swal.fire({ html: 'Link paket berhasil disalin!', icon: 'success', timer: 1500, showConfirmButton: false });
              }).catch(function() {
                  fallbackCopyTextUser(url);
              });
          } else {
              fallbackCopyTextUser(url);
          }
      }

      function fallbackCopyTextUser(text) {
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
              Swal.fire({ html: 'Link paket berhasil disalin!', icon: 'success', timer: 1500, showConfirmButton: false });
          } catch (err) {
              Swal.fire({ html: 'Gagal menyalin link paket', icon: 'error' });
          }
          document.body.removeChild(textArea);
      }
  </script>

  <!-- End custom js for this page-->

  @section('footer')        



  @show

</body>
</html>