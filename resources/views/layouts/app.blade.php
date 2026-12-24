<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            --sidebar-w: 250px;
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
            background: rgba(17,17,20,0.95);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            backdrop-filter: blur(12px);
            transition: transform 0.25s ease;
        }
        /* Mobile: hidden by default */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .app-body { margin-left: 0; }
        }
        @media (min-width: 1025px) {
            .app-body { margin-left: var(--sidebar-w); }
        }

        .sidebar-backdrop {
            display: none;
            position: fixed; inset: 0; z-index: 55;
            background: rgba(0,0,0,0.4);
        }
        @media (max-width: 1024px) {
            .sidebar-backdrop.show { display: block; }
        }

        /* Toggle button (hamburger) — top-left corner */
        .sidebar-toggle {
            position: fixed; top: 1rem; left: 1rem; z-index: 70;
            display: none; align-items: center; justify-content: center;
            width: 36px; height: 36px; border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--surface); color: var(--text);
            cursor: pointer; transition: all 0.15s ease;
        }
        .sidebar-toggle:hover { background: var(--surface-hover); border-color: #3f3f46; }
        .sidebar-toggle .icon { width: 18px; height: 18px; }
        @media (max-width: 1024px) {
            .sidebar-toggle { display: flex; }
        }

        .sidebar-brand {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 1.25rem;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo {
            width: 32px; height: 32px; border-radius: 10px;
            background: var(--brand); display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }
        .sidebar-brand span { font-weight: 700; font-size: 1rem; letter-spacing: -0.01em; }
        .sidebar-nav { flex: 1; overflow-y: auto; padding: 1rem 0; }
        .nav-item { display: block; padding: 0.625rem 1.25rem; display: flex; align-items: center; gap: 0.75rem; font-size: 0.875rem; font-weight: 500; color: var(--muted); transition: all 0.15s ease; border-left: 3px solid transparent; }
        .nav-item:hover { color: var(--text); background: rgba(255,255,255,0.04); }
        .nav-item.active { color: var(--text); background: rgba(255,255,255,0.08); border-left-color: var(--brand); }
        .nav-item .icon { width: 20px; height: 20px; flex-shrink: 0; }
        .nav-item .icon svg { width: 100%; height: 100%; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .nav-item.active .icon svg { stroke: var(--brand); }

        .sidebar-footer { padding: 1rem 1.25rem; border-top: 1px solid var(--border); }
        .engine-status {
            display: inline-flex; align-items: center; gap: 0.4rem;
            width: 100%; justify-content: center;
            padding: 0.5rem 0.75rem; border-radius: 999px; font-size: 0.7rem; font-weight: 600;
            background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25); color: #6EE7B7;
            margin-bottom: 0.75rem;
        }
        .engine-dot { width: 6px; height: 6px; border-radius: 50%; background: #34D399; box-shadow: 0 0 6px #34D399; }

        .btn-upload-sidebar {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.625rem 1rem; border-radius: 0.625rem; border: 1px solid var(--brand);
            background: var(--brand); color: #fff; font-size: 0.875rem; font-weight: 600;
            cursor: pointer; transition: all 0.15s ease;
        }
        .btn-upload-sidebar:hover { background: #ea6c0a; }
        .btn-upload-sidebar .icon svg { stroke: #fff; }

        /* Main content area */
        .app-body { min-height: 100vh; }
        .container { max-width: none; margin: 0 auto; padding: 1.5rem 2rem; width: 100%; }
        .page-header { display: flex; justify-content: space-between; align-items: flex-end; gap: 1rem; margin-bottom: 1.5rem; }
        .page-header h1 { margin: 0; font-size: 1.5rem; font-weight: 700; }
        .page-header p { margin: 0.25rem 0 0; color: var(--muted); font-size: 0.95rem; }

        .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 1rem; }
        .panel-pad { padding: 1.25rem; }
        .panel-title { font-size: 1rem; font-weight: 600; margin-bottom: 1rem; }
        .muted { color: var(--muted); }

        table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        th { text-align: left; padding: 0.75rem 1rem; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); border-bottom: 1px solid var(--border); }
        td { padding: 0.875rem 1rem; border-bottom: 1px solid #1f1f23; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.015); }

        .badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .badge-pos { background: rgba(16,185,129,0.12); color: #34D399; border: 1px solid rgba(16,185,129,0.25); }
        .badge-neg { background: rgba(244,63,94,0.12); color: #FB7185; border: 1px solid rgba(244,63,94,0.25); }
        .badge-neu { background: rgba(148,163,184,0.12); color: #CBD5E1; border: 1px solid rgba(148,163,184,0.25); }
        .badge-brand { background: rgba(249,115,22,0.12); color: #FDBA74; border: 1px solid rgba(249,115,22,0.3); }

        .alert { padding: 0.875rem 1rem; border-radius: 0.625rem; margin-bottom: 1rem; font-size: 0.875rem; border: 1px solid transparent; }
        .alert-success { background: rgba(16,185,129,0.08); color: #6EE7B7; border-color: rgba(16,185,129,0.2); }
        .alert-error { background: rgba(244,63,94,0.08); color: #FDA4AF; border-color: rgba(244,63,94,0.2); }

        .empty { text-align: center; padding: 3rem 1rem; color: var(--muted); }
        .empty h3 { margin: 0 0 0.5rem; color: var(--text); font-size: 1.125rem; }
        .empty p { margin: 0; font-size: 0.9rem; }

        /* Modal */
        .modal-overlay {
            position: fixed; inset: 0; z-index: 100;
            background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);
            display: none; align-items: center; justify-content: center; padding: 1rem;
        }
        .modal-overlay.show { display: flex; }
        .modal {
            background: var(--surface); border: 1px solid var(--border); border-radius: 1rem;
            max-width: 480px; width: 100%; padding: 1.5rem;
        }
        .modal h2 { margin: 0 0 1rem; font-size: 1.25rem; font-weight: 700; }
        .modal-close { float: right; background: none; border: none; color: var(--muted); font-size: 1.25rem; cursor: pointer; }
        .dropzone {
            border: 2px dashed #3f3f46; border-radius: 0.75rem; padding: 2rem 1rem; text-align: center;
            color: var(--muted); transition: all 0.15s ease; cursor: pointer;
        }
        .dropzone:hover, .dropzone.dragover { border-color: var(--brand); color: var(--text); background: rgba(249,115,22,0.04); }
        .form-label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text); }
        .form-input {
            width: 100%; padding: 0.625rem 0.875rem; border-radius: 0.5rem;
            border: 1px solid var(--border); background: #0f0f12; color: var(--text); font-family: inherit; font-size: 0.875rem;
        }
        .form-input:focus { outline: none; border-color: #52525b; }
        .form-input::placeholder { color: #52525b; }

        /* Page header actions */
        .page-actions { display: flex; align-items: center; gap: 0.75rem; }
        .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.5rem 1rem; border-radius: 0.5rem; border: 1px solid var(--border); font-size: 0.875rem; font-weight: 600; cursor: pointer; text-decoration: none; font-family: inherit; background: var(--surface-hover); color: var(--text); transition: all 0.15s ease; }
        .btn:hover { background: #27272A; }
        .btn-primary { background: var(--brand); border-color: var(--brand); color: #fff; }
        .btn-primary:hover { background: #ea6c0a; }
        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.8rem; }
    </style>
    @stack('styles')
</head>
<body>

<button class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu">
    <span class="icon"><svg viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg></span>
</button>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo">M</div>
        <span>Menfess Inspector</span>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="icon"><svg viewBox="0 0 24 24"><path d="M3 3v18h18V3H3z"/><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-4h7v4zm0-6H7V7h7v6z"/></svg></span>
            Inspector
        </a>
        <a href="{{ route('history.index') }}" class="nav-item {{ request()->routeIs('history.*') ? 'active' : '' }}">
            <span class="icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></span>
            Riwayat
        </a>
        <a href="{{ route('lexicon.index') }}" class="nav-item {{ request()->routeIs('lexicon.*') ? 'active' : '' }}">
            <span class="icon"><svg viewBox="0 0 24 24"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6l4 4v4a4 4 0 0 1-4 4H2a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4h12"/></svg></span>
            Kamus
        </a>
        <a href="{{ route('benchmark.index') }}" class="nav-item {{ request()->routeIs('benchmark.*') ? 'active' : '' }}">
            <span class="icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 18 15 12"/></svg></span>
            Benchmark
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="engine-status"><span class="engine-dot"></span> Rust Ready</div>
        <button class="btn-upload-sidebar" id="openUploadModal">
            <span class="icon"><svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></span>
            + Upload JSON
        </button>
    </div>
</aside>

<div class="app-body">
    <div class="container">
        @yield('content')
    </div>
</div>

<!-- Global Upload Modal -->
<div class="modal-overlay" id="uploadModal">
    <div class="modal">
        <button class="modal-close" id="closeUploadModal">&times;</button>
        <h2>Upload Dataset Baru</h2>
        <p class="muted" style="font-size:0.875rem; margin-bottom:1rem;">Upload file JSON/CSV hasil scraping Apify untuk dianalisis oleh Rust Engine.</p>
        <form action="{{ route('dashboard.process') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
            @csrf
            <label class="form-label" for="uploadLabel">Label / Nama Akun Menfess <span class="muted">(opsional)</span></label>
            <input type="text" id="uploadLabel" name="label" class="form-input" placeholder="cth: PNM Menfess Cerita" style="margin-bottom:1rem;">
            <label class="form-label">File Dataset</label>
            <div class="dropzone" id="dropzone">
                <input type="file" name="dataset" id="datasetFile" accept=".json,.csv" required style="display:none;">
                <div style="font-size:1.5rem; margin-bottom:0.5rem;">📄</div>
                <div style="font-size:0.875rem; font-weight:500;">Pilih file atau drag & drop di sini</div>
                <div style="font-size:0.75rem; margin-top:0.25rem;" id="dropzoneFile">Format: .json / .csv — Maks 5MB</div>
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
const sidebar = document.getElementById('sidebar');
const toggle = document.getElementById('sidebarToggle');
const backdrop = document.getElementById('sidebarBackdrop');

function openSidebar() {
    sidebar.classList.add('open');
    backdrop.classList.add('show');
}
function closeSidebar() {
    sidebar.classList.remove('open');
    backdrop.classList.remove('show');
}

toggle.addEventListener('click', () => {
    if (sidebar.classList.contains('open')) closeSidebar(); else openSidebar();
});
backdrop.addEventListener('click', closeSidebar);

// Close sidebar on route change (mobile)
window.addEventListener('turbo:load', closeSidebar);
window.addEventListener('load', closeSidebar);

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
fi.addEventListener('change', () => {
    if (fi.files.length > 0) dzLabel.textContent = fi.files[0].name;
});

document.getElementById('openUploadModal').addEventListener('click', () => {
    document.getElementById('uploadModal').classList.add('show');
});
document.getElementById('closeUploadModal').addEventListener('click', () => {
    document.getElementById('uploadModal').classList.remove('show');
});
document.getElementById('uploadModal').addEventListener('click', (e) => {
    if (e.target === e.currentTarget) e.currentTarget.classList.remove('show');
});
</script>
@endpush

@stack('scripts')
</body>
</html>