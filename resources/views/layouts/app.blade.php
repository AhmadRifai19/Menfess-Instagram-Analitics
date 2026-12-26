<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Data Processor' }} | Menfess Inspector</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
            --sidebar-w: 280px;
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
            min-width: 0;
            z-index: 60;
            background: rgba(17,17,20,0.95);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            backdrop-filter: blur(12px);
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* Sidebar Header */
        .sidebar-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.25rem; border-bottom: 1px solid var(--border);
            height: 64px; flex-shrink: 0; gap: 0.5rem;
        }
        .sidebar-brand { display: flex; align-items: center; gap: 0.75rem; overflow: hidden; }
        .sidebar-logo {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--brand); display: flex; align-items: center; justify-content: center;
            font-size: 16px; font-weight: 700; flex-shrink: 0; color: #fff;
        }
        .sidebar-title { font-weight: 700; font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Toggle Button — di dalam header, kanan */
        .sidebar-toggle {
            width: 32px; height: 32px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: var(--surface-hover); color: var(--muted);
            cursor: pointer; transition: all 0.15s ease;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-toggle:hover { background: #27272A; color: var(--text); border-color: #52525b; }
        .sidebar-toggle .icon { width: 16px; height: 16px; }
        .sidebar-toggle .icon svg { width: 100%; height: 100%; fill: none; stroke: currentColor; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

        /* Navigation */
        .sidebar-nav { flex: 1; overflow-y: auto; padding: 1rem 0; display: flex; flex-direction: column; gap: 0.25rem; }
        .nav-item {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem; font-weight: 500; color: var(--muted);
            transition: all 0.15s ease; border-left: 3px solid transparent;
            white-space: nowrap; overflow: hidden;
        }
        .nav-item:hover { color: var(--text); background: rgba(255,255,255,0.04); }
        .nav-item.active { color: var(--text); background: rgba(255,255,255,0.08); border-left-color: var(--brand); }
        .nav-item .icon { width: 20px; height: 20px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .nav-item .icon svg { width: 20px; height: 20px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .nav-item.active .icon svg { stroke: var(--brand); }
        .nav-text { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; transition: opacity 0.2s ease; }

        /* Footer */
        .sidebar-footer {
            padding: 1rem 1.25rem; border-top: 1px solid var(--border);
            display: flex; flex-direction: column; gap: 0.5rem; flex-shrink: 0;
        }
        .engine-status {
            padding: 0.35rem 0.75rem; border-radius: 999px; font-size: 0.7rem; font-weight: 600;
            background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25); color: #6EE7B7;
            display: flex; align-items: center; justify-content: center; gap: 0.4rem; white-space: nowrap;
        }
        .engine-dot { width: 6px; height: 6px; border-radius: 50%; background: #34D399; box-shadow: 0 0 6px #34D399; }
        .btn-upload-sidebar {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.625rem 1rem; border-radius: 0.5rem; border: 1px solid var(--brand);
            background: var(--brand); color: #fff; font-size: 0.875rem; font-weight: 600;
            cursor: pointer; transition: all 0.15s ease; white-space: nowrap;
        }
        .btn-upload-sidebar:hover { background: #ea6c0a; }

        /* COLLAPSED STATE (Desktop) */
        body.sidebar-collapsed .sidebar { width: var(--sidebar-collapsed-w); }
        body.sidebar-collapsed .app-body { margin-left: var(--sidebar-collapsed-w) !important; }

        /* Hide text elements when collapsed */
        body.sidebar-collapsed .sidebar .sidebar-title,
        body.sidebar-collapsed .sidebar .nav-text,
        body.sidebar-collapsed .sidebar .engine-status .status-text {
            display: none !important;
        }

        /* Header: logo di atas, toggle di bawahnya (stacked & centered) */
        body.sidebar-collapsed .sidebar .sidebar-header {
            flex-direction: column; justify-content: center; align-items: center;
            gap: 0.5rem; padding: 0.75rem 0; height: auto; min-height: 72px;
        }
        body.sidebar-collapsed .sidebar .sidebar-brand { gap: 0; }
        body.sidebar-collapsed .sidebar .sidebar-toggle { margin: 0; }

        /* Nav: icon-only, centered */
        body.sidebar-collapsed .sidebar .nav-item {
            justify-content: center; padding: 0.75rem 0;
            border-left: none !important; border-right: none !important;
        }
        body.sidebar-collapsed .sidebar .nav-item.active {
            border-left-color: transparent !important;
            background: rgba(249,115,22,0.12);
            border-radius: 8px; margin: 0 0.5rem;
        }

        /* Footer: status jadi dot-only, upload jadi icon-only */
        body.sidebar-collapsed .sidebar .sidebar-footer {
            padding: 0.75rem; gap: 0.5rem; align-items: center;
        }
        body.sidebar-collapsed .sidebar .engine-status {
            padding: 0.25rem 0.5rem; width: fit-content;
        }
        body.sidebar-collapsed .sidebar .btn-upload-sidebar {
            width: 40px; height: 40px; margin: 0 auto; padding: 0;
            border-radius: 8px; justify-content: center;
        }
        body.sidebar-collapsed .sidebar .btn-upload-sidebar .icon { width: 20px; height: 20px; }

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

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <div class="sidebar-logo">M</div>
            <span class="sidebar-title">Menfess Inspector</span>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle menu" title="Toggle Sidebar">
            <span class="icon" id="toggleIcon"><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></span>
        </button>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Inspector">
            <span class="icon"><svg viewBox="0 0 24 24"><path d="M3 3v18h18V3H3z"/><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-4h7v4zm0-6H7V7h7v6z"/></svg></span>
            <span class="nav-text">Inspector</span>
        </a>
        <a href="{{ route('history.index') }}" class="nav-item {{ request()->routeIs('history.*') ? 'active' : '' }}" title="Riwayat">
            <span class="icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>
            <span class="nav-text">Riwayat</span>
        </a>
        <a href="{{ route('lexicon.index') }}" class="nav-item {{ request()->routeIs('lexicon.*') ? 'active' : '' }}" title="Kamus">
            <span class="icon"><svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6l4 4v4a4 4 0 0 1-4 4H2a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4h12"/></svg></span>
            <span class="nav-text">Kamus</span>
        </a>
        <a href="{{ route('benchmark.index') }}" class="nav-item {{ request()->routeIs('benchmark.*') ? 'active' : '' }}" title="Benchmark">
            <span class="icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 18 15 12"/></svg></span>
            <span class="nav-text">Benchmark</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="engine-status"><span class="engine-dot"></span><span class="status-text">Rust Ready</span></div>
        <button class="btn-upload-sidebar" id="openUploadModal" title="Upload JSON">
            <span class="icon"><svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></span>
            <span class="nav-text">+ Upload JSON</span>
        </button>
    </div>
</aside>

<div class="app-body">
    <div class="container">
        @yield('content')
    </div>
</div>

<div class="modal-overlay" id="uploadModal">
    <div class="modal">
        <button class="modal-close" id="closeUploadModal">&times;</button>
        <h2>Upload Dataset Baru</h2>
        <form action="{{ route('dashboard.process') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
            @csrf
            <label class="form-label" for="uploadLabel">Label / Nama Akun Menfess <span class="muted">(opsional)</span></label>
            <input type="text" id="uploadLabel" name="label" class="form-input" placeholder="cth: PNM Menfess Cerita" style="margin-bottom:1rem;">
            <label class="form-label">File Dataset</label>
            <div class="dropzone" id="dropzone">
                <input type="file" name="dataset" id="datasetFile" accept=".json,.csv" required style="display:none;">
                <div style="font-size:1.5rem; margin-bottom:0.5rem;">📄</div>
                <div style="font-size:0.875rem; font-weight:500;" id="dropzoneFile">Pilih file atau drag & drop di sini</div>
            </div>
            <div style="margin-top:1rem; display:flex; gap:0.75rem; justify-content:flex-end;">
                <button type="button" class="btn" onclick="document.getElementById('datasetFile').click()">Pilih File</button>
                <button type="submit" class="btn btn-primary" id="uploadSubmitBtn">⚡ Analisis Sekarang</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const toggle = document.getElementById('sidebarToggle');
const toggleIcon = document.getElementById('toggleIcon');
const backdrop = document.getElementById('sidebarBackdrop');

const chevronLeft = '<svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>';
const chevronRight = '<svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>';

toggle.addEventListener('click', () => {
    if (window.innerWidth <= 1024) {
        document.body.classList.toggle('mobile-sidebar-open');
    } else {
        const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
        toggleIcon.innerHTML = isCollapsed ? chevronRight : chevronLeft;
    }
});

backdrop.addEventListener('click', () => {
    document.body.classList.remove('mobile-sidebar-open');
});

// Modal Logic
const modal = document.getElementById('uploadModal');
document.getElementById('openUploadModal').addEventListener('click', () => modal.classList.add('show'));
document.getElementById('closeUploadModal').addEventListener('click', () => modal.classList.remove('show'));
modal.addEventListener('click', (e) => { if(e.target === modal) modal.classList.remove('show'); });

// File drop
const dz = document.getElementById('dropzone');
const fi = document.getElementById('datasetFile');
const dzLabel = document.getElementById('dropzoneFile');
dz.addEventListener('click', () => fi.click());
dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('dragover'); });
dz.addEventListener('dragleave', () => dz.classList.remove('dragover'));
dz.addEventListener('drop', e => {
    e.preventDefault(); dz.classList.remove('dragover');
    if (e.dataTransfer.files.length > 0) {
        fi.files = e.dataTransfer.files;
        dzLabel.textContent = fi.files[0].name;
    }
});
fi.addEventListener('change', () => { if (fi.files.length > 0) dzLabel.textContent = fi.files[0].name; });
</script>
@endpush
@stack('scripts')
</body>
</html>
