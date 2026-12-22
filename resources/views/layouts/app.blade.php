<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Data Processor' }} | Data Processor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; margin: 0; padding: 0; background: #f8fafc; color: #1e293b; line-height: 1.5; }
        .container { max-width: 1000px; margin: 0 auto; padding: 1rem; }
        header { background: #1f2937; color: #fff; padding: 1rem 0; margin-bottom: 1.5rem; }
        header .container { display: flex; justify-content: space-between; align-items: center; }
        header h1 { margin: 0; font-size: 1.25rem; font-weight: 700; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; gap: 1rem; }
        .page-header div { flex: 1; min-width: 0; }
        .page-header h1 { margin: 0; font-size: 1.5rem; font-weight: 800; }
        .page-header p { margin: 0.25rem 0 0; color: #64748b; font-size: 0.95rem; }
        h1 { font-size: 1.5rem; font-weight: 800; margin: 0 0 1rem; }
        h2 { font-size: 1.25rem; font-weight: 700; margin-bottom: 1rem; }
        p { margin: 0 0 1rem; }
        .text-muted { color: #64748b; }
        .alert { padding: 0.75rem 1rem; border-radius: 6px; margin-bottom: 1rem; background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .alert-success { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .filter-bar { display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; margin-bottom: 1rem; background: #fff; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0; }
        .filter-bar .input { padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; min-width: 200px; background: #fff; }
        .filter-bar .btn { margin-left: auto; }
        .clear-filters { color: #475569; text-decoration: none; font-size: 0.9rem; margin-top: 0.5rem; display: inline-block; }
        .clear-filters:hover { text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; margin-bottom: 1.5rem; }
        th, td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #f1f5f9; }
        thead th { background: #f8fafc; font-weight: 700; color: #475569; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.05em; }
        tr:last-child td { border-bottom: none; }
        .text-right { text-align: right; }
        .td-desc { max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .badge { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #fff; }
        .badge-active { background: #10b981; }
        .badge-inactive { background: #f59e0b; }
        .badge-archived { background: #64748b; }
        .row-actions { display: flex; gap: 0.4rem; }
        .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 1rem; border-radius: 6px; border: none; font-size: 0.95rem; font-weight: 600; cursor: pointer; text-decoration: none; font-family: inherit; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn { background: #e2e8f0; color: #334155; }
        .btn:hover { background: #cbd5e1; }
        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.85rem; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-sm.btn-danger { padding: 0.3rem 0.65rem; font-size: 0.8rem; }
        .pagination { display: flex; justify-content: center; gap: 0.35rem; margin-top: 1rem; }
        .pagination a, .pagination span { padding: 0.4rem 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px; color: #475569; text-decoration: none; font-size: 0.9rem; background: #fff; }
        .pagination a:hover { border-color: #2563eb; color: #2563eb; }
        .pagination span { background: #2563eb; color: #fff; border-color: #2563eb; }
        .empty { text-align: center; padding: 2rem; color: #64748b; }
        .empty a { color: #2563eb; text-decoration: underline; font-weight: 600; }
        .back-link { color: #475569; text-decoration: none; font-size: 0.95rem; margin-top: 1rem; display: inline-block; }
        .back-link:hover { text-decoration: underline; }
        .form-row { margin-bottom: 1rem; }
        .form-label { display: block; font-size: 0.9rem; font-weight: 600; margin-bottom: 0.35rem; color: #374151; }
        .form-label span.req { color: #dc2626; font-weight: 700; }
        .form-input { width: 100%; max-width: 400px; padding: 0.55rem 0.85rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.95rem; font-family: inherit; }
        .form-input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37,99,235,0.15); }
        .form-text { font-size: 0.8rem; color: #64748b; margin-top: 0.25rem; display: block; }
        .form-error { color: #dc2626; font-size: 0.85rem; margin-top: 0.3rem; display: block; font-weight: 600; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        @media (max-width: 640px) { .grid-2 { grid-template-columns: 1fr; } .page-header { flex-direction: column; align-items: flex-start; gap: 0.5rem; } .filter-bar .btn { margin-left: 0; width: 100%; margin-top: 0.5rem; } .row-actions { flex-direction: column; } .table-container { overflow-x: auto; } }
        .table-container { overflow-x: auto; }
        .form-actions { margin-top: 1.5rem; display: flex; gap: 0.75rem; }
    </style>
    @stack('styles')
</head>
<body>
    <header>
        <div class="container">
            <h1>📊 Data Processor</h1>
            <a href="{{ route('records.index') }}" class="btn" style="color:#fff;background:#374151;">Records</a>
        </div>
    </header>

    <div class="container">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
