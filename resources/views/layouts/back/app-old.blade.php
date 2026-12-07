{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') — [Nom de la SGI]</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')


    <style>
        /* public/css/admin.css */
        :root {
            --sidebar-w: 260px;
            --navy: #0d2340;        /* bleu marine finance */
            --navy-light: #16355e;
            --gold: #c9a227;        /* accent doré */
        }
        body { background: #f4f6f9; font-size: .95rem; }

        /* --- Sidebar --- */
        .admin-sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--navy); color: #fff;
            display: flex; flex-direction: column;
            z-index: 1030; transition: transform .25s ease;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: .65rem;
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
            color: #fff; text-decoration: none;
        }
        .brand-logo {
            width: 38px; height: 38px; flex-shrink: 0;
            border-radius: 9px; background: var(--gold); color: var(--navy);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
        }
        .sidebar-nav { flex: 1; padding: 1rem .75rem; overflow-y: auto; }
        .nav-link-sidebar {
            display: flex; align-items: center; gap: .75rem;
            color: rgba(255,255,255,.72); text-decoration: none;
            padding: .7rem .9rem; border-radius: .5rem; margin-bottom: .15rem;
        }
        .nav-link-sidebar:hover { background: var(--navy-light); color: #fff; }
        .nav-link-sidebar.active { background: var(--navy-light); color: var(--gold); }
        .sidebar-separator { border-color: rgba(255,255,255,.12); margin: 1rem .5rem; }
        .sidebar-footer { padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,.08); }

        /* --- Contenu --- */
        .admin-wrapper { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }
        .admin-topbar {
            background: #fff; padding: .9rem 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
            position: sticky; top: 0; z-index: 1020;
        }
        .admin-content { padding: 1.5rem; flex: 1; }

        /* --- Cartes stats --- */
        .stat-icon {
            width: 48px; height: 48px; border-radius: .75rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; margin-right: 1rem; flex-shrink: 0;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-wrapper { margin-left: 0; }
        }
    </style>


</head>
<body>

{{-- ===== Sidebar ===== --}}
<aside class="admin-sidebar" id="adminSidebar">
    <a href="{{-- route('admin.dashboard') --}}" class="sidebar-brand">
        {{-- Remplace par <img src="{{ asset('images/logo-blanc.png') }}"> --}}
        <span class="brand-logo">SG</span>
        <span>
            <span class="fw-bold d-block">[Nom de la SGI]</span>
            <small class="text-white-50">Administration</small>
        </span>
    </a>

    <nav class="sidebar-nav">
        <a href="{{-- route('admin.dashboard') --}}"
           class="nav-link-sidebar {{-- request()->routeIs('admin.dashboard') ? 'active' : '' --}}">
            <i class="bi bi-speedometer2"></i> Tableau de bord
        </a>
        <a href="{{-- route('admin.articles.index') --}}"
           class="nav-link-sidebar {{-- request()->routeIs('admin.articles.*') ? 'active' : '' --}}">
            <i class="bi bi-newspaper"></i> Actualités
        </a>
        <a href="{{-- route('admin.users.index') --}}"
           class="nav-link-sidebar {{-- request()->routeIs('admin.users.*') ? 'active' : '' --}}">
            <i class="bi bi-people"></i> Utilisateurs
        </a>

        <hr class="sidebar-separator">

        <a href="{{ url('/') }}" target="_blank" class="nav-link-sidebar">
            <i class="bi bi-box-arrow-up-right"></i> Voir le site
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2">
            <div class="brand-logo">Moi user auth{{-- strtoupper(substr(auth()->user()->name, 0, 1)) --}}</div>
            <div class="text-truncate">
                <div class="fw-semibold text-truncate">Moi user auth{{-- auth()->user()->name --}}</div>
                <small class="text-white-50 text-truncate d-block">user@gmail.com{{-- auth()->user()->email --}}</small>
            </div>
        </div>
        <form method="POST" action="{{-- route('logout') --}}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light w-100 mt-3">
                <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>

{{-- ===== Contenu ===== --}}
<div class="admin-wrapper">
    <header class="admin-topbar d-flex align-items-center justify-content-between">
        <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <h1 class="h5 mb-0">@yield('page_title')</h1>
    </header>

    <main class="admin-content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')

<script>
    /* public/js/admin.js */
    $(function () {
        // Sidebar mobile
        $('#sidebarToggle').on('click', function (e) {
            e.stopPropagation();
            $('#adminSidebar').toggleClass('show');
        });
        $(document).on('click', function (e) {
            if (window.innerWidth < 992 && !$(e.target).closest('#adminSidebar, #sidebarToggle').length) {
                $('#adminSidebar').removeClass('show');
            }
        });

        // Confirmation avant suppression
        $(document).on('submit', 'form[data-confirm]', function (e) {
            if (!window.confirm($(this).data('confirm'))) e.preventDefault();
        });

        // Génération automatique du slug (stoppe si l'utilisateur le modifie)
        let slugTouched = $('#slug').length > 0 && $('#slug').val().length > 0;
        $('#slug').on('input', function () { slugTouched = true; });
        $('#title').on('input', function () {
            if (slugTouched) return;
            $('#slug').val(
                $(this).val().toLowerCase()
                    .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '')
            );
        });
    });
</script>

</body>
</html>