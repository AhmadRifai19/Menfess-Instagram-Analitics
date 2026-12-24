<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Data Processor' }} | Data Processor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; margin: 0; padding: 0; background: #09090B; color: #FAFAFA; line-height: 1.5; }
        .container { max-width: 1000px; margin: 0 auto; padding: 1rem; }
        .app-header { background: #111114; color: #fff; padding: 1rem 0; margin-bottom: 1.5rem; border-bottom: 1px solid #27272A; }
        .app-header .container { display: flex; justify-content: space-between; align-items: center; }
        .app-header h1 { margin: 0; font-size: 1.25rem; font-weight: 700; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; gap: 1rem; }
        .page-header div { flex: 1; min-width: 0; }
        .page-header h1 { margin: 0; font-size: 1.5rem; font-weight: 800; }
        .page-header p { margin: 0.25rem 0 0; color: #A1A1AA; font-size: 0.95rem; }
        h1 { font-size: 1.5rem; font-weight: 800; margin: 0 0 1rem; }
        h2 { font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem; }
        p { margin: 0 0 1rem; }
        .text-muted { color: #A1A1AA; }
        .alert { padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 1rem; background: #111114; color: #FAFAFA; border: 1px solid #27272A; }
        .alert-success { background: rgba(16,185,129,0.1); color: #6EE7B7; border-color: rgba(16,185,129,0.25); }
        .filter-bar { display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; margin-bottom: 1rem; background: #111114; padding: 1rem; border-radius: 8px; border: 1px solid #27272A; }
        .filter-bar .input { padding: 0.5rem 0.75rem; border: 1px solid #3f3f46; border-radius: 6px; font-size: 0.95rem; min-width: 200px; background: #09090B; color:#FAFAFA; }
        .filter-bar .btn { margin-left: auto; }
        .clear-filters { color: #A1A1AA; text-decoration: none; font-size: 0.9rem; margin-top: 0.5rem; display: inline-block; }
        .clear-filters:hover { text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; background: #111114; border-radius: 8px; overflow: hidden; border: 1px solid #27272A; margin-bottom: 1.5rem; }
        th, td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #1f1f23; }
        thead th { background: #18181B; font-weight: 700; color: #A1A1AA; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.05em; }
        tr:last-child td { border-bottom: none; }
        .text-right { text-align: right; }
        .td-desc { max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .badge { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #fff; }
        .badge-active { background: #10b981; }
        .badge-inactive { background: #f59e0b; }
        .badge-archived { background: #64748b; }
        .row-actions { display: flex; gap: 0.4rem; }
        .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 1rem; border-radius: 6px; border: 1px solid #27272A; font-size: 0.95rem; font-weight: 600; cursor: pointer; text-decoration: none; font-family: inherit; background: #18181B; color: #FAFAFA; }
        .btn:hover { background: #27272A; }
        .btn-primary { background: #F97316; color: #fff; border-color: #F97316; }
        .btn-primary:hover { background: #ea6c0a; }
        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.85rem; }
        .btn-danger { background: rgba(244,63,94,0.1); color: #FDA4AF; border-color: rgba(244,63,94,0.25); }
        .btn-danger:hover { background: rgba(244,63,94,0.18); }
        .pagination { display: flex; justify-content: center; gap: 0.35rem; margin-top: 1rem; }
        .pagination a, .pagination span { padding: 0.4rem 0.75rem; border: 1px solid #27272A; border-radius: 6px; color: #A1A1AA; text-decoration: none; font-size: 0.9rem; background: #111114; }
        .pagination a:hover { border-color: #F97316; color: #F97316; }
        .pagination span { background: #F97316; color: #fff; border-color: #F97316; }
        .empty { text-align: center; padding: 2rem; color: #A1A1AA; }
        .empty a { color: #F97316; text-decoration: underline; font-weight: 600; }
        .back-link { color: #A1A1AA; text-decoration: none; font-size: 0.95rem; margin-top: 1rem; display: inline-block; }
        .back-link:hover { text-decoration: underline; }
        .form-row { margin-bottom: 1rem; }
        .form-label { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 0.35rem; color: #E4E4E7; }
        .form-label span.req { color: #FB7185; font-weight: 700; }
        .form-input { width: 100%; max-width: 400px; padding: 0.55rem 0.85rem; border: 1px solid #3f3f46; border-radius: 6px; font-size: 0.95rem; font-family: inherit; background:#09090B; color:#FAFAFA; }
        .form-input:focus { outline: none; border-color: #F97316; box-shadow: 0 0 0 2px rgba(249,115,22,0.15); }
        .form-text { font-size: 0.8rem; color: #A1A1AA; margin-top: 0.25rem; display: block; }
        .form-error { color: #FB7185; font-size: 0.85rem; margin-top: 0.3rem; display: block; font-weight: 600; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 640px) { .grid-2 { grid-template-columns: 1fr; } .page-header { flex-direction: column; align-items: flex-start; gap: 0.5rem; } .filter-bar .btn { margin-left: 0; width: 100%; margin-top: 0.5rem; } .row-actions { flex-direction: column; } .table-container { overflow-x: auto; } }
        .table-container { overflow-x: auto; }
        .form-actions { margin-top: 1.5rem; display: flex; gap: 0.75rem; }
    </style>
    @stack('styles')
</head>
<body>
    @unless(str_starts_with(request()->getRequestUri(), '/dashboard') || str_starts_with(request()->getRequestUri(), '/analyses'))
    <header class="app-header">
        <div class="container">
            <h1>📊 Data Processor</h1>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('dashboard') }}" class="btn btn-sm">Dashboard</a>
                <a href="{{ route('records.index') }}" class="btn btn-sm">Records</a>
            </div>
        </div>
    </header>

    <div class="container">
        @yield('content')
    </div>
    @else
        @yield('content')
    @endunless
    @stack('scripts')
</body>
</html>
