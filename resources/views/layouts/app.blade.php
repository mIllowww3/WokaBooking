<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title', 'Woka Academy')</title>

  <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/logo.woka.png') }}">

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.1/css/dataTables.dataTables.css" />

  <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    /* ================= BRAND LOGO ================= */
    .brand-logo {
      padding: 18px 20px;
    }

    .brand-link {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }

    .brand-logo-img {
      height: 36px;
    }

    .brand-logo-text {
      font-size: 18px;
      font-weight: 700;
      color: #0d6efd;
      letter-spacing: 0.3px;
    }

    /* ================= SIDEBAR ================= */
    .sidebar-link {
      color: #495057;
      display: flex;
      align-items: center;
      padding: 10px 16px;
      margin: 4px 12px;
      text-decoration: none;
      border-radius: 10px;
      transition: all 0.25s ease;
      font-size: 14px;
    }

    .sidebar-link iconify-icon {
      font-size: 20px;
    }

    .sidebar-link span {
      margin-left: 12px;
      font-weight: 500;
    }

    .sidebar-link:hover {
      background-color: rgba(13, 110, 253, 0.08);
      color: #0d6efd;
    }

    .sidebar-link.active {
      background: linear-gradient(135deg, #0d6efd, #4dabf7);
      color: #fff;
      box-shadow: 0 6px 18px rgba(13, 110, 253, 0.35);
    }

    .sidebar-link.active iconify-icon {
      color: #fff;
    }

    /* ================= LOGOUT FLOAT ================= */
    .logout-float {
      position: fixed;
      bottom: 24px;
      left: 24px;
      z-index: 9999;
      background: linear-gradient(135deg, #dc3545, #ff6b6b);
      color: #fff;
      border: none;
      padding: 12px 20px;
      border-radius: 999px;
      font-size: 14px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      box-shadow: 0 8px 22px rgba(220, 53, 69, 0.35);
      transition: all 0.25s ease;
    }

    .logout-float:hover {
      transform: translateY(-2px);
      opacity: 0.95;
    }

    /* ================= DARK MODE SUPPORT ================= */
    [data-theme="dark"] .sidebar-link {
      color: #dee2e6;
    }

    [data-theme="dark"] .sidebar-link:hover {
      background-color: rgba(255, 255, 255, 0.08);
      color: #ffffff;
    }

    [data-theme="dark"] .brand-logo-text {
      color: #ffffff;
    }
  </style>

</head>

<body>

  {{-- ================= ADMIN LAYOUT ================= --}}
  @if(auth()->check() && auth()->user()->role === 'admin')

    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
      data-sidebar-position="fixed" data-header-position="fixed">

      <!-- Sidebar Admin -->
      <aside class="left-sidebar">
        <div>
          <div class="brand-logo">
            <a href="{{ route('admin.dashboard') }}" class="brand-link">
              <img src="{{ asset('assets/images/logos/logo-woka.png') }}" alt="Woka Logo" class="brand-logo-img">
              <span class="brand-logo-text">Woka Academy</span>
            </a>
          </div>

          <nav class="sidebar-nav scroll-sidebar">
            <ul>

              <li class="sidebar-item">
                <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                  href="{{ route('admin.dashboard') }}">
                  <iconify-icon icon="solar:home-smile-bold-duotone"></iconify-icon>
                  <span>Dashboard</span>
                </a>
              </li>

              <li class="sidebar-item">
                <a class="sidebar-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}"
                  href="{{ route('admin.classes.index') }}">
                  <iconify-icon icon="solar:book-bold-duotone"></iconify-icon>
                  <span>Kelas</span>
                </a>
              </li>

              <li class="sidebar-item">
                <a class="sidebar-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}"
                  href="{{ route('admin.schedules.index') }}">
                  <iconify-icon icon="solar:calendar-bold-duotone"></iconify-icon>
                  <span>Jadwal</span>
                </a>
              </li>

              <li class="sidebar-item">
                <a class="sidebar-link {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}"
                  href="{{ route('admin.booking.index') }}">
                  <iconify-icon icon="solar:layers-minimalistic-bold-duotone"></iconify-icon>
                  <span>Booking</span>
                </a>
              </li>

            </ul>
          </nav>
        </div>
      </aside>

      <div class="body-wrapper">
        <!--  Header Start -->
        <header class="app-header" style="background-color: #fff; border-bottom: 1px solid rgb(229, 234, 239);">
          <nav class="navbar navbar-expand-lg navbar-light">
            <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
              <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                <li class="nav-item dropdown">
                  <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                  </a>
                  <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                    <div class="message-body">
                      <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item"
                        data-bs-toggle="modal" data-bs-target="#profileModal">
                        <i class="ti ti-user fs-6"></i>
                        <p class="mb-0 fs-3">My Profile</p>
                      </a>
                      <a href="#" class="btn btn-outline-primary mx-3 mt-2 d-block"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                      </a>

                      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                      </form>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </nav>
        </header>
        <!--  Header End -->
        @yield('content')
      </div>
    </div>

    {{-- ================= USER LAYOUT ================= --}}
  @elseif(auth()->check() && auth()->user()->role === 'user')

    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
      data-sidebar-position="fixed" data-header-position="fixed">

      <!-- Sidebar User -->
      <aside class="left-sidebar">
        <div>
          <div class="brand-logo">
            <a href="{{ route('user.dashboard') }}" class="brand-link">
              <img src="{{ asset('assets/images/logos/logo-woka.png') }}" alt="Woka Logo" class="brand-logo-img">
              <span class="brand-logo-text">Woka Academy</span>
            </a>
          </div>

          <nav class="sidebar-nav scroll-sidebar">
            <ul>

              <li class="sidebar-item">
                <a class="sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
                  href="{{ route('user.dashboard') }}">
                  <iconify-icon icon="solar:home-smile-bold-duotone"></iconify-icon>
                  <span>Dashboard</span>
                </a>
              </li>

              <li class="sidebar-item">
                <a class="sidebar-link {{ request()->routeIs('user.classes.*') ? 'active' : '' }}"
                  href="{{ route('user.classes.index') }}">
                  <iconify-icon icon="solar:book-bold-duotone"></iconify-icon>
                  <span>Kelas</span>
                </a>
              </li>

              <li class="sidebar-item">
                <a class="sidebar-link {{ request()->routeIs('user.booking.*') ? 'active' : '' }}"
                  href="{{ route('user.booking.create') }}">
                  <iconify-icon icon="solar:layers-minimalistic-bold-duotone"></iconify-icon>
                  <span>Booking</span>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>
      <div class="body-wrapper">
        <!--  Header Start -->
        <header class="app-header" style="background-color: #fff; border-bottom: 1px solid rgb(229, 234, 239);">
          <nav class="navbar navbar-expand-lg navbar-light">
            <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
              <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                <li class="nav-item dropdown">
                  <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                  </a>
                  <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                    <div class="message-body">
                      <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item"
                        data-bs-toggle="modal" data-bs-target="#profileModal">
                        <i class="ti ti-user fs-6"></i>
                        <p class="mb-0 fs-3">My Profile</p>
                      </a>
                      <a href="#" class="btn btn-outline-primary mx-3 mt-2 d-block"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                      </a>

                      <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                      </form>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </nav>
        </header>
        <!--  Header End -->
        @yield('content')
      </div>
    </div>
  @else
    {{-- PUBLIC / LANDING PAGE --}}
    <nav class="navbar navbar-light bg-light">
      <div class="container">
        <a class="navbar-brand fw-bold" href="/">Woka Academy</a>
      </div>
    </nav>

    <div class="container mt-5">
      @yield('content')
    </div>
  @endif

  {{-- SCRIPT --}}
  <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>


  <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

        <!-- Header -->
        <div class="modal-header">
          <h5 class="modal-title" id="profileModalLabel">My Profile</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- Body -->
        <div class="modal-body">
          <div class="text-center mb-3">
            <img src="{{ asset('assets/images/profile/user-1.jpg') }}" class="rounded-circle" width="100" alt="Profile">
          </div>

          <p><strong>Nama:</strong> {{ auth()->user()->name }}</p>
          <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
          <p><strong>Role:</strong> {{ auth()->user()->role ?? '-' }}</p>
        </div>

        <!-- Footer -->
        <div class="modal-footer">
          <a href="{{ auth()->user()->role === 'admin'
  ? route('admin.profile.edit')
  : route('user.profile.edit') }}" class="btn btn-primary btn-sm">
            Edit Profile
          </a>

          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.datatables.net/2.3.1/js/dataTables.js"></script>

  <script>
    $(document).ready(function () {
      $('#myTable').DataTable();
    });
  </script>

</body>

</html>