<div>
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="lg:col-span-2 flex items-center justify-between">
            <h3 class="text-lg font-semibold">Laporan Prestasi</h3>
            <button id="btnExportPDFReport" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">⤓ Export PDF</button>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold mb-3">Rekap per Kategori</h3>
            <div class="relative h-64">
                <canvas id="chartKategori"></canvas>
            </div>
            <div id="chartKategoriFallback" class="hidden text-sm text-gray-600 text-center py-8">Grafik tidak tersedia (offline)</div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold mb-3">Rekap per Tingkat</h3>
            <div class="relative h-64">
                <canvas id="chartTingkat"></canvas>
            </div>
            <div id="chartTingkatFallback" class="hidden text-sm text-gray-600 text-center py-8">Grafik tidak tersedia (offline)</div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 lg:col-span-2">
            <h3 class="text-lg font-semibold mb-3">Rekap per Tahun</h3>
            <div class="relative h-64">
                <canvas id="chartTahun"></canvas>
            </div>
            <div id="chartTahunFallback" class="hidden text-sm text-gray-600 text-center py-8">Grafik tidak tersedia (offline)</div>
        </div>
    </section>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        function renderLaporan() {
            const kategoriLabels = @json($kategoriLabels);
            const kategoriData = @json($kategoriData);
            const tingkatLabels = @json($tingkatLabels);
            const tingkatData = @json($tingkatData);
            const tahunLabels = @json($tahunLabels);
            const tahunData = @json($tahunData);
            
            makeChartOrFallback('chartKategori', 'chartKategoriFallback', 'doughnut', kategoriLabels, kategoriData);
            makeChartOrFallback('chartTingkat', 'chartTingkatFallback', 'bar', tingkatLabels, tingkatData);
            makeChartOrFallback('chartTahun', 'chartTahunFallback', 'line', tahunLabels, tahunData);
            
            document.getElementById('btnExportPDFReport').onclick = exportPDF;
        }
        
        function makeChartOrFallback(id, fid, type, labels, data) {
            const canvas = document.getElementById(id);
            const fallback = document.getElementById(fid);
            
            if (!canvas || typeof Chart === 'undefined') {
                if (fallback) fallback.classList.remove('hidden');
                return;
            }
            
            const ctx = canvas.getContext('2d');
            const optsCommon = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: type !== 'bar' }
                }
            };
            
            const ds = type === 'doughnut' || type === 'pie' 
                ? [{ data, backgroundColor: ['#5a79f0', '#2f3ea8', '#6366f1', '#a5b4fc', '#c7d2fe', '#818cf8', '#4f46e5'] }]
                : [{ label: 'Jumlah', data, backgroundColor: '#5a79f0', borderColor: '#4f46e5', borderWidth: 2 }];
            
            new Chart(ctx, {
                type,
                data: { labels, datasets: ds },
                options: optsCommon
            });
        }
        
        function exportPDF() {
            window.location.href = '{{ route("laporan.export-pdf") }}';
        }
        
        // Initialize charts when component is loaded
        renderLaporan();
    </script>
</div>
