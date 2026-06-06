<!doctype html>
<html lang="en" data-bs-theme="{{ request()->cookie('theme', 'light') }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IMS') - {{ config('app.name', 'IMS') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root { --ims-sidebar: #172033; --ims-accent: #0f766e; --ims-warn: #b45309; }
        body { min-height: 100vh; background: var(--bs-tertiary-bg); }
        .sidebar { background: var(--ims-sidebar); min-height: 100vh; }
        .sidebar .nav-link { color: #cbd5e1; border-radius: .5rem; margin-bottom: .2rem; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { background: rgba(255,255,255,.1); color: #fff; }
        .metric { border: 0; border-left: 4px solid var(--ims-accent); box-shadow: 0 .25rem 1rem rgba(15,23,42,.06); }
        .table > :not(caption) > * > * { vertical-align: middle; }
        .document-page { background: #fff; color: #111827; max-width: 960px; margin: 24px auto; padding: 32px; }
        @media print { .no-print { display: none !important; } body { background: #fff; } .document-page { box-shadow: none; margin: 0; max-width: none; } }
    </style>
</head>
<body>
@auth
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 col-md-3 sidebar p-3 position-sticky top-0">
            <div class="text-white fw-bold fs-5 mb-4">IMS Finance</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Customers</a>
                <a class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}" href="{{ route('sales.index') }}">Sales</a>
                <a class="nav-link {{ request()->routeIs('recoveries.*') ? 'active' : '' }}" href="{{ route('recoveries.index') }}">Recoveries</a>
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">Reports</a>
                <a class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}" href="{{ route('staff.index') }}">Staff</a>
                <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">Settings</a>
                <a class="nav-link {{ request()->routeIs('backups.*') ? 'active' : '' }}" href="{{ route('backups.index') }}">Backup</a>
            </nav>
        </aside>
        <main class="col-lg-10 col-md-9 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0">@yield('title', 'Dashboard')</h1>
                    <div class="text-secondary small">{{ now()->format('l, d M Y') }}</div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <button class="btn btn-outline-secondary btn-sm" id="themeToggle" type="button">Dark</button>
                    <span class="small text-secondary">{{ auth()->user()->name }} ({{ auth()->user()->role?->name }})</span>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-danger">Logout</button></form>
                </div>
            </div>
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>
@else
    @yield('content')
@endauth
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.querySelectorAll('.datatable').forEach(table => new DataTable(table));
document.getElementById('themeToggle')?.addEventListener('click', () => {
    const html = document.documentElement;
    const next = html.dataset.bsTheme === 'dark' ? 'light' : 'dark';
    html.dataset.bsTheme = next;
    document.cookie = `theme=${next}; path=/; max-age=31536000`;
});
</script>
@stack('scripts')
</body>
</html>
