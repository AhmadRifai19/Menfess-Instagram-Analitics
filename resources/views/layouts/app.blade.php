<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Data Processor' }} | Menfess Inspector</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])\
    <style>
        :root {
            --bg: #09090B;
            --surface: #111114;
            --surface-hover: #18181B;
            --border: #27272A;
            --text: #FAFAFA;
            --muted: #A1A1AA;
            --brand: #F97316;
            --pos: #34D399;
            --neu: #CBD5E1;
            --neg: #FB7185;
            --negation: #FBBF24;
            --sidebar-w: 260px;
            --sidebar-collapsed-w: 72px;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', Inter, system-ui, sans-serif; margin: 0; padding: 0; background: var(--bg); color: var(--text); line-height: 1.5; overflow-x: hidden; }
        .mono { font-family: 'JetBrains Mono', ui-monospace, monospace; font-variant-numeric: tabular-nums; }
        a { color: inherit; text-decoration: none; }

        /* Sidebar — LEFT, fixed */
        .sidebar {
            position: fixed; inset: 0 auto 0 0;
            width: var(--sidebar-w);
            z-index: 60;
            background: rgba(17,17,20,0.98);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            backdrop-filter: blur(12px);
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Sidebar Header & Toggle */
        .sidebar-header {
            display: flex; align-items: center; justify-content: space-between;
            height: 70px; padding: 0 1.25rem; border-bottom: 1px solid var(--border);
            overflow: hidden; white-space: nowrap; flex-shrink: 0;
        }
        .sidebar-brand-wrap { display: flex; align-items: center; gap: 0.75rem; overflow: hidden; transition: opacity 0.2s ease; }
        .sidebar-logo {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--brand); display: flex; align-items: center; justify-content: center;
            font-size: 16px; font-weight: 700; flex-shrink: 0; color: #fff;
        }
        .sidebar-title { font-weight: 700; font-size: 0.95rem; white-space: nowrap; }

        .sidebar-toggle {
            width: 32px; height: 32px; border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--surface-hover); color: var(--text);
            cursor: pointer; transition: all 0.15s ease;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-toggle:hover { background: #27272A; border-color: #52525b; }
        .sidebar-toggle .icon { width: 16px; height: 16px; }
        .sidebar-toggle .icon svg { width: 100%; height: 100%; fill: none; stroke: currentColor; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

        /* Navigation */
        .sidebar-nav { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 1rem 0; display: flex; flex-direction: column; gap: 0.25rem; }
        .nav-item {
            display: flex; align-items: center; gap: 0.85rem;
            height: 46px; padding: 0 1.25rem;
            font-size: 0.875rem; font-weight: 500; color: var(--muted);
            transition: all 0.15s ease; border-left: 3px solid transparent;
            white-space: nowrap; overflow: hidden;
        }
        .nav-item:hover { color: var(--text); background: rgba(255,255,255,0.04); }
        .nav-item.active { color: var(--text); background: rgba(255,255,255,0.08); border-left-color: var(--brand); }
        .nav-item .icon { width: 20px; height: 20px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .nav-item .icon svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .nav-item.active .icon svg { stroke: var(--brand); }
        .nav-text { white-space: nowrap; transition: opacity 0.2s ease; }

        /* Footer */
        .sidebar-footer {
            padding: 1rem; border-top: 1px solid var(--border);
            display: flex; flex-direction: column; gap: 0.75rem;
            flex-shrink: 0; overflow: hidden;
        }
        .engine-status {
            padding: 0.4rem 0.75rem; border-radius: 999px; font-size: 0.7rem; font-weight: 600;
            background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25); color: #6EE7B7;
            display: flex; align-items: center; justify-content: center; gap: 0.4rem; white-space: nowrap;
        }
        .engine-dot { width: 6px; height: 6px; border-radius: 50%; background: #34D399; box-shadow: 0 0 6px #34D399; }
        .btn-upload-sidebar {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.65rem 1rem; border-radius: 0.5rem; border: 1px solid var(--brand);
            background: var(--brand); color: #fff; font-size: 0.875rem; font-weight: 600;
            cursor: pointer; transition: all 0.15s ease; white-space: nowrap;
        }
        .btn-upload-sidebar:hover { background: #ea6c0a; }

        /* COLLAPSED STATE (Desktop) */
        body.sidebar-collapsed .sidebar { width: var(--sidebar-collapsed-w); }
        body.sidebar-collapsed .app-body { margin-left: var(--sidebar-collapsed-w) !important; }
        
        body.sidebar-collapsed .sidebar .sidebar-brand-wrap,
        body.sidebar-collapsed .sidebar .nav-text,
        body.sidebar-collapsed .sidebar .sidebar-footer {
            opacity: 0; pointer-events: none; visibility: hidden;
        }
        body.sidebar-collapsed .sidebar .sidebar-header {
            justify-content: center; padding: 0;
        }
        body.sidebar-collapsed .sidebar .nav-item {
            justify-content: center; padding: 0;
            padding-left: 3px; /* account for active border-left */
        }

        /* Main content area */
        .app-body { margin-left: var(--sidebar-w); transition: margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1); min-height: 100vh; }

        /* Mobile adjustments */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); width: var(--sidebar-w) !important; }
            body.mobile-sidebar-open .sidebar { transform: translateX(0); }
            .app-body { margin-left: 0 !important; }
            .sidebar-backdrop {
                display: none; position: fixed; inset: 0; z-index: 55;
                background: rgba(0,0,0,0.5); backdrop-filter: blur(2px);
            }
            body.mobile-sidebar-open .sidebar-backdrop { display: block; }
        }

        .container { max-width: none; margin: 0 auto; padding: 1.5rem 2rem; width: 100%; }
        .modal-overlay { position: fixed; inset: 0; z-index: 100; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; padding: 1rem; }
        .modal-overlay.show { display: flex; }
        .modal { background: var(--surface); border: 1px solid var(--border); border-radius: 1rem; max-width: 480px; width: 100%; padding: 1.5rem; }
        .modal-close { float: right; background: none; border: none; color: var(--muted); font-size: 1.25rem; cursor: pointer; }
        .dropzone { border: 2px dashed #3f3f46; border-radius: 0.75rem; padding: 2rem 1rem; text-align: center; color: var(--muted); transition: all 0.15s ease; cursor: pointer; }
        .dropzone:hover, .dropzone.dragover { border-color: var(--brand); color: var(--text); background: rgba(249,115,22,0.04); }
        .form-label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text); }
        .form-input { width: 100%; padding: 0.625rem 0.875rem; border-radius: 0.5rem; border: 1px solid var(--border); background: #0f0f12; color: var(--text); font-family: inherit; font-size: 0.875rem; }
        .form-input:focus { outline: none; border-color: #52525b; }
        .form-input::placeholder { color: #52525b; }
        .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 1rem; border-radius: 0.5rem; border: 1px solid var(--border); font-size: 0.875rem; font-weight: 600; cursor: pointer; text-decoration: none; font-family: inherit; background: var(--surface-hover); color: var(--text); transition: all 0.15s ease; }
        .btn-primary { background: var(--brand); border-color: var(--brand); color: #fff; }
        .btn-primary:hover { background: #ea6c0a; }
        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.8rem; }
    </style>
    @stack('styles')
</head>
<body>

<div class=\"sidebar-backdrop\" id=\"sidebarBackdrop\"></div>

<aside class=\"sidebar\" id=\"sidebar\">
    <div class=\"sidebar-header\">
        <div class=\"sidebar-brand-wrap\">
            <div class=\"sidebar-logo\">M</div>
            <span class=\"sidebar-title\">Menfess Inspector</span>
        </div>
        <button class=\"sidebar-toggle\" id=\"sidebarToggle\" aria-label=\"Toggle menu\" title=\"Toggle Sidebar\">\n            <span class=\"icon\" id=\"toggleIcon\"><svg viewBox=\"0 0 24 24\"><polyline points=\"15 18 9 12 15 6\"/></svg></span>\n        </button>
    </div>

    <nav class=\"sidebar-nav\">
        <a href=\"{{ route('dashboard') }}\" class=\"nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}\" title=\"Inspector\">\n            <span class=\"icon\"><svg viewBox=\"0 0 24 24\"><path d=\"M3 3v18h18V3H3z\"/><path d=\"M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-4h7v4zm0-6H7V7h7v6z\"/></svg></span>\n            <span class=\"nav-text\">Inspector</span>\n        </a>
        <a href=\"{{ route('history.index') }}\" class=\"nav-item {{ request()->routeIs('history.*') ? 'active' : '' }}\" title=\"Riwayat\">\n            <span class=\"icon\"><svg viewBox=\"0 0 24 24\"><circle cx=\"12\" cy=\"12\" r=\"10\"/><path d=\"M12 6v6l4 2\"/></svg></span>\n            <span class=\"nav-text\">Riwayat</span>\n        </a>
        <a href=\"{{ route('lexicon.index') }}\" class=\"nav-item {{ request()->routeIs('lexicon.*') ? 'active' : '' }}\" title=\"Kamus\">\n            <span class=\"icon\"><svg viewBox=\"0 0 24 24\"><path d=\"M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z\"/><path d=\"M22 3h-6l4 4v4a4 4 0 0 1-4 4H2a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4h12\"/></svg></span>\n            <span class=\"nav-text\">Kamus</span>\n        </a>
        <a href=\"{{ route('benchmark.index') }}\" class=\"nav-item {{ request()->routeIs('benchmark.*') ? 'active' : '' }}\" title=\"Benchmark\">\n            <span class=\"icon\"><svg viewBox=\"0 0 24 24\"><circle cx=\"12\" cy=\"12\" r=\"10\"/><polyline points=\"12 6 12 18 15 12\"/></svg></span>\n            <span class=\"nav-text\">Benchmark</span>\n        </a>
    </nav>

    <div class=\"sidebar-footer\">
        <div class=\"engine-status\"><span class=\"engine-dot\"></span> Rust Ready</div>
        <button class=\"btn-upload-sidebar\" id=\"openUploadModal\" title=\"Upload JSON\">\n            <span class=\"icon\"><svg viewBox=\"0 0 24 24\"><path d=\"M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4\"/><polyline points=\"7 10 12 15 17 10\"/><line x1=\"12\" y1=\"15\" x2=\"12\" y2=\"3\"/></svg></span>\n            <span class=\"nav-text\">+ Upload JSON</span>\n        </button>
    </div>
</aside>

<div class=\"app-body\">\n    <div class=\"container\">\n        @yield('content')\n    </div>\n</div>\n\n<div class=\"modal-overlay\" id=\"uploadModal\">\n    <div class=\"modal\">\n        <button class=\"modal-close\" id=\"closeUploadModal\">&times;</button>\n        <h2>Upload Dataset Baru</h2>\n        <form action=\"{{ route('dashboard.process') }}\" method=\"POST\" enctype=\"multipart/form-data\" id=\"uploadForm\">\n            @csrf\n            <label class=\"form-label\" for=\"uploadLabel\">Label / Nama Akun Menfess <span class=\"muted\">(opsional)</span></label>\n            <input type=\"text\" id=\"uploadLabel\" name=\"label\" class=\"form-input\" placeholder=\"cth: PNM Menfess Cerita\" style=\"margin-bottom:1rem;\">\n            <label class=\"form-label\">File Dataset</label>\n            <div class=\"dropzone\" id=\"dropzone\">\n                <input type=\"file\" name=\"dataset\" id=\"datasetFile\" accept=\".json,.csv\" required style=\"display:none;\">\n                <div style=\"font-size:1.5rem; margin-bottom:0.5rem;\">📄</div>\n                <div style=\"font-size:0.875rem; font-weight:500;\" id=\"dropzoneFile\">Pilih file atau drag & drop di sini</div>\n            </div>\n            <div style=\"margin-top:1rem; display:flex; gap:0.75rem; justify-content:flex-end;\">\n                <button type=\"button\" class=\"btn\" onclick=\"document.getElementById('datasetFile').click()\">Pilih File</button>\n                <button type=\"submit\" class=\"btn btn-primary\" id=\"uploadSubmitBtn\">⚡ Analisis Sekarang</button>\n            </div>\n        </form>\n    </div>\n</div>\n\n@push('scripts')\n<script>\nconst toggle = document.getElementById('sidebarToggle');\nconst toggleIcon = document.getElementById('toggleIcon');\nconst backdrop = document.getElementById('sidebarBackdrop');\n\nconst chevronLeft = '<svg viewBox=\"0 0 24 24\"><polyline points=\"15 18 9 12 15 6\"/></svg>';\nconst chevronRight = '<svg viewBox=\"0 0 24 24\"><polyline points=\"9 18 15 12 9 6\"/></svg>';\n\ntoggle.addEventListener('click', () => {\n    if (window.innerWidth <= 1024) {\n        document.body.classList.toggle('mobile-sidebar-open');\n    } else {\n        const isCollapsed = document.body.classList.toggle('sidebar-collapsed');\n        toggleIcon.innerHTML = isCollapsed ? chevronRight : chevronLeft;\n    }\n});\n\nbackdrop.addEventListener('click', () => {\n    document.body.classList.remove('mobile-sidebar-open');\n});\n\n// Modal Logic\nconst modal = document.getElementById('uploadModal');\ndocument.getElementById('openUploadModal').addEventListener('click', () => modal.classList.add('show'));\ndocument.getElementById('closeUploadModal').addEventListener('click', () => modal.classList.remove('show'));\nmodal.addEventListener('click', (e) => { if(e.target === modal) modal.classList.remove('show'); });\n\n// File drop\nconst dz = document.getElementById('dropzone');\nconst fi = document.getElementById('datasetFile');\nconst dzLabel = document.getElementById('dropzoneFile');\ndz.addEventListener('click', () => fi.click());\ndz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('dragover'); });\ndz.addEventListener('dragleave', () => dz.classList.remove('dragover'));\ndz.addEventListener('drop', e => {\n    e.preventDefault(); dz.classList.remove('dragover');\n    if (e.dataTransfer.files.length > 0) {\n        fi.files = e.dataTransfer.files;\n        dzLabel.textContent = fi.files[0].name;\n    }\n});\nfi.addEventListener('change', () => { if (fi.files.length > 0) dzLabel.textContent = fi.files[0].name; });\n</script>\n@endpush\n@stack('scripts')\n</body>\n</html>