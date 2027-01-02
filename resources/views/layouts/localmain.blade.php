<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>HRIS || RSIA Kenari Graha Medika</title>
    <meta content="Sistem Informasi HRD" name="description">
    <meta content="HRIS, RSIA" name="keywords">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    @yield('css')

    <style>
        /* Global Font & Background */
        body, .dashboard-container, .card, .table, .btn, .form-control, .form-select, .sidebar, .navbar {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        body {
            background-color: #f8fafc; /* Warna background abu-abu sangat muda/kebiruan */
            color: #334155;
        }

        /* --- Glassmorphism Header --- */
        #header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            transition: all 0.3s;
        }
        
        .logo span {
            color: #0f172a;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .toggle-sidebar-btn {
            color: #64748b;
            transition: color 0.2s;
        }
        .toggle-sidebar-btn:hover { color: #3b82f6; }

        /* --- Modern Sidebar --- */
        #sidebar {
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            box-shadow: none; /* Hilangkan shadow bawaan yang kaku */
            padding-top: 20px;
        }

        .sidebar-nav .nav-item {
            margin-bottom: 4px;
        }

        .sidebar-nav .nav-link {
            border-radius: 10px;
            margin: 0 15px;
            padding: 10px 15px;
            color: #64748b;
            background: transparent;
            font-weight: 500;
            transition: all 0.25s ease;
        }

        .sidebar-nav .nav-link i {
            font-size: 1.1rem;
            color: #94a3b8;
        }

        /* Active & Hover States */
        .sidebar-nav .nav-link:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }
        .sidebar-nav .nav-link:hover i { color: #3b82f6; }

        .sidebar-nav .nav-link:not(.collapsed) {
            background-color: #eff6ff; /* Soft Blue */
            color: #2563eb;
            font-weight: 600;
        }
        .sidebar-nav .nav-link:not(.collapsed) i {
            color: #2563eb;
        }

        /* Sub-menu styling */
        .sidebar-nav .nav-content { padding-left: 10px; }
        .sidebar-nav .nav-content a {
            border-radius: 8px;
            margin: 2px 15px;
            color: #64748b;
            font-weight: 500;
        }
        .sidebar-nav .nav-content a:hover, 
        .sidebar-nav .nav-content a.active {
            color: #2563eb;
            background-color: transparent;
        }
        .sidebar-nav .nav-content a.active i { background-color: #2563eb; }

        /* --- Profile Dropdown UI --- */
        .header-nav .profile {
            min-width: 240px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            padding: 10px 0;
            margin-top: 10px !important;
        }
        .header-nav .profile .dropdown-header h6 {
            font-weight: 700; color: #0f172a;
        }
        .header-nav .profile .dropdown-item {
            font-weight: 500; color: #475569; padding: 10px 20px; transition: 0.2s;
        }
        .header-nav .profile .dropdown-item:hover {
            background-color: #f8fafc; color: #2563eb;
        }
        .header-nav .profile .dropdown-item i {
            font-size: 1.2rem; color: #94a3b8; transition: 0.2s;
        }
        .header-nav .profile .dropdown-item:hover i { color: #2563eb; }

        /* User Avatar Placeholder */
        .user-avatar-text {
            width: 35px; height: 35px; border-radius: 50%;
            background-color: #eff6ff; color: #2563eb;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 700; border: 1px solid #bfdbfe;
        }

        /* --- Footer --- */
        .footer {
            padding: 1.5rem 2rem; font-size: 0.85rem; color: #64748b;
            background-color: transparent; border-top: 1px solid #e2e8f0;
            margin-top: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
        }
        .footer .copyright { font-weight: 500; }
        .footer .copyright strong span { color: #334155; font-weight: 700; letter-spacing: 0.5px; }
        .footer .credits { font-size: 0.8rem; color: #94a3b8; }
        @media (max-width: 768px) {
            .footer { flex-direction: column; text-align: center; gap: 0.5rem; padding: 1.5rem 1rem; }
        }

        /* Main Container */
        #main {
            padding: 20px 30px;
            transition: all 0.3s;
        }
        @media (max-width: 991px) { #main { padding: 20px; } }
        
        .hidden { display: none; }
    </style>
</head>

<body>

    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="/" class="logo d-flex align-items-center text-decoration-none">
                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
                <span class="d-none d-lg-block ms-2">HRIS KGM</span>
            </a>
            <i class="bi bi-list toggle-sidebar-btn fs-4 ms-3" style="cursor: pointer;"></i>
        </div>

        <nav class="header-nav ms-auto">
            <ul class="d-flex align-items-center">

                <li class="nav-item dropdown pe-3">
                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                        <div class="user-avatar-text shadow-sm">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="d-none d-md-block dropdown-toggle ps-2 fw-medium text-dark">
                            {{ Auth::user()->name }}
                        </span>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end profile">
                        <li class="dropdown-header text-start px-4 py-2">
                            <h6>{{ Auth::user()->name }}</h6>
                            <span class="text-muted small">
                                {{ \App\Models\Employee::where('uuid', Session::get('uuid'))->exists() ? 'Karyawan' : 'Administrator' }}
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>

                        @if (Session::has('uuid'))
                            <li>
                                <a class="dropdown-item d-flex align-items-center" href="/profile">
                                    <i class="bx bx-user me-2"></i> <span>Profil Saya</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        @endif

                        <li>
                            <form class="dropdown-item d-flex align-items-center text-danger" method="POST" action="/logout-akun">
                                @csrf
                                <button type="submit" class="btn btn-link dropdown-item d-flex align-items-center text-danger" style="background:none;border:none;width:100%;text-decoration:none;color:inherit;">
                                    <i class="bx bx-log-out me-2 text-danger"></i> <span>Keluar Sistem</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </header>

    <aside id="sidebar" class="sidebar">
        <ul class="sidebar-nav" id="sidebar-nav">
            
            @foreach (getMenus() as $item)
                @if (count(getSubMenu($item->id)) > 0)
                    <li class="nav-item">
                        <a class="nav-link collapsed" data-bs-target="#submenu-{{$item->id}}" data-bs-toggle="collapse" href="#">
                            <i class="{{$item->icon}}"></i><span>{{$item->name}}</span>
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>
                        <ul id="submenu-{{$item->id}}" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                            @foreach (getSubMenu($item->id) as $itemD)
                                <li>
                                    <a href="{{$itemD->href}}" class="{{ '/' . Request::path() == $itemD->href ? 'active' : '' }}">
                                        <i class="bi bi-circle"></i><span>{{$itemD->name}}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ '/' . Request::path() == $item->href ? '' : 'collapsed' }}" href="{{$item->href}}">
                            <i class="{{$item->icon}}"></i>
                            <span>{{$item->name}}</span>
                        </a>
                    </li>
                @endif
            @endforeach

        </ul>
    </aside>

    <main id="main" class="main" style="min-height: 100vh;">
        
        @if (auth()->check() && \App\Http\Middleware\EnsurePasswordChanged::masihBawaan(auth()->user()))
            <div class="alert alert-warning d-flex flex-wrap align-items-center justify-content-between gap-2" role="alert">
                <span><i class="bi bi-exclamation-triangle me-1"></i> Password Anda masih bawaan. Segera ubah password.</span>
                <a href="{{ route('password.wajib') }}" class="btn btn-sm btn-warning">Ubah Password</a>
            </div>
        @endif

        {{ $slot }}

    </main>

    <footer id="footer" class="footer">
        <div class="copyright">
            &copy; {{ date('Y') }} <strong><span>RSIA KENARI GRAHA MEDIKA</span></strong>.
        </div>
        <div class="credits">
            <span class="d-none d-md-inline">HRIS Enterprise v2.0 &nbsp;&bull;&nbsp; </span> 
            Powered by <a href="#" target="_blank">IT Department</a>
        </div>
    </footer>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center bg-primary shadow">
        <i class="bi bi-arrow-up-short text-white"></i>
    </a>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
    <script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/quill/quill.js') }}"></script>
    <script src="{{ asset('assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
    <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>

    <script src="{{ asset('assets/js/main.js') }}"></script>

    @yield('js')
    @yield('jsMaster')

</body>
</html>