<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'FMIPA Prestasi' }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
   
  <script src="https://cdn.jsdelivr.net/npm/chart.js" onerror="window.__chartOffline=true"></script>
  <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js" onerror="window.__pdfOffline=true"></script>
    <style>
    :root{--brand1:#5a79f0;--brand2:#2f3ea8}
    .brand-hero{background:linear-gradient(135deg,var(--brand1),var(--brand2));color:#fff}
    .btn{display:inline-flex;align-items:center;gap:.5rem;padding:.55rem .9rem;border-radius:.8rem;border:1px solid #e5e7eb;background:#fff}
    .btn.primary{background:var(--brand1);color:#fff;border-color:transparent}
    .btn.light{background:#fff;color:#2f3ea8;border:1px solid rgba(255,255,255,.6)}
    .btn.danger{background:#ef4444;color:#fff;border-color:transparent}
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:1rem;box-shadow:0 8px 30px rgba(31,41,55,.06)}
    .chip{border:1px solid rgba(99,102,241,.35);padding:.3rem .6rem;border-radius:999px;font-size:.85rem}
    .chip.active{background:rgba(99,102,241,.12)}
    .toast{position:fixed;right:1rem;bottom:1rem;display:flex;flex-direction:column;gap:.5rem;z-index:60}
    .toast-item{background:#0f172a;color:#fff;padding:.7rem 1rem;border-radius:.7rem;box-shadow:0 8px 30px rgba(0,0,0,.25)}
    
    .table-wrap{overflow:auto}.table{min-width:900px;border-collapse:separate;border-spacing:0}
    .table th,.table td{padding:.65rem .75rem;border-bottom:1px solid #e5e7eb;vertical-align:top}
    .table th{font-weight:600;white-space:nowrap;position:sticky;top:0;background:#fff;z-index:1}
  </style>
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body class="bg-gray-50 text-gray-900">

    @include('partials.header')

    <main class="max-w-7xl mx-auto px-4 py-6 space-y-6">
        {{ $slot }}
    </main>

    @include('partials.footer')
    @include('components.toast')

    @livewireScripts
</body>
</html>
