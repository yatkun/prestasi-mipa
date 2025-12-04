<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Sistem Data Prestasi | FMIPA Unsulbar</title>
    <meta name="description" content="Sistem Data Prestasi FMIPA Unsulbar - SPA (Supabase)">
    <script src="https://cdn.tailwindcss.com" onerror="document.documentElement.dataset.tw='off'"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js" onerror="window.__chartOffline=true"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js" onerror="window.__pdfOffline=true"></script>
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    <style>
    :root {
        --brand1: #5a79f0;
        --brand2: #2f3ea8
    }

    .brand-hero {
        background: linear-gradient(135deg, var(--brand1), var(--brand2));
        color: #fff
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .55rem .9rem;
        border-radius: .8rem;
        border: 1px solid #e5e7eb;
        background: #fff
    }

    .btn.primary {
        background: var(--brand1);
        color: #fff;
        border-color: transparent
    }

    .btn.light {
        background: #fff;
        color: #2f3ea8;
        border: 1px solid rgba(255, 255, 255, .6)
    }

    .btn.danger {
        background: #ef4444;
        color: #fff;
        border-color: transparent
    }

    .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        box-shadow: 0 8px 30px rgba(31, 41, 55, .06)
    }

    .chip {
        border: 1px solid rgba(99, 102, 241, .35);
        padding: .3rem .6rem;
        border-radius: 999px;
        font-size: .85rem
    }

    .chip.active {
        background: rgba(99, 102, 241, .12)
    }

    .toast {
        position: fixed;
        right: 1rem;
        bottom: 1rem;
        display: flex;
        flex-direction: column;
        gap: .5rem;
        z-index: 60
    }

    .toast-item {
        background: #0f172a;
        color: #fff;
        padding: .7rem 1rem;
        border-radius: .7rem;
        box-shadow: 0 8px 30px rgba(0, 0, 0, .25)
    }

    .modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .45);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        z-index: 100
    }

    .modal-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 1rem;
        max-height: 90vh;
        overflow: auto
    }

    .table-wrap {
        overflow:auto
    }

    .table {
        min-width: 900px;
        border-collapse: separate;
        border-spacing: 0
    }

    .table th, .table td {
        padding: .65rem .75rem;
        border-bottom: 1px solid #e5e7eb;
        vertical-align: top
    }

    .table th {
        font-weight: 600;
        white-space: nowrap;
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 1
    }
    </style>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <div id="toast" class="toast"></div>

    <!-- Header -->
   

    

    <!-- Root -->
    <main id="app" class="max-w-7xl mx-auto px-4 py-6 space-y-6">
    <section class="relative overflow-hidden rounded-2xl brand-hero p-6 sm:p-8">
      <div class="max-w-3xl">
        <h2 class="text-2xl sm:text-3xl font-semibold">Sistem Data Prestasi FMIPA</h2>
        <p class="mt-2 text-white/90">Dokumentasi prestasi &amp; informasi akademik yang rapi, mudah diakses, dan siap untuk akreditasi.</p>
        <div class="mt-4 flex items-center gap-2">
          <button id="ctaAdd" class="btn light">➕ Tambah Prestasi</button>
          <a href="#/mahasiswa" class="btn light">Lihat Data</a>
        </div>
      </div>
      <div class="absolute -right-16 -bottom-16 w-64 h-64 rounded-full bg-white/10 blur-2xl"></div>
    </section>

    <!-- 4 Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
      <div class="card p-4">
        <div class="text-sm text-gray-600">Prestasi Mahasiswa</div>
        <div id="countMahasiswa" class="text-3xl font-semibold mt-1">0</div>
      </div>
      <div class="card p-4">
        <div class="text-sm text-gray-600">Prestasi Dosen</div>
        <div id="countDosen" class="text-3xl font-semibold mt-1">0</div>
      </div>
      <div class="card p-4">
        <div class="text-sm text-gray-600">Prestasi Tendik</div>
        <div id="countTendik" class="text-3xl font-semibold mt-1">0</div>
      </div>
      <div class="card p-4">
        <div class="text-sm text-gray-600">Total Prestasi</div>
        <div id="countTotal" class="text-3xl font-semibold mt-1">0</div>
      </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
      <div>
        <h3 class="text-lg font-semibold mb-3">Prestasi Terbaru</h3>
        <div id="listTerbaru" class="space-y-3"></div>
        <p id="emptyBeranda" class="text-sm text-gray-600">Belum ada data.</p>
      </div>
      <div>
        <h3 class="text-lg font-semibold mb-3">Informasi Terbaru</h3>
        <div id="listInfoTerbaru" class="space-y-3"></div>
        <p id="emptyInfoHome" class="text-sm text-gray-600">Belum ada informasi.</p>
      </div>
    </section>
  </main>

   

    <!-- ===== MODALS ===== -->

   

    <!-- Templates -->
    <template id="tpl-beranda">
        <section class="relative overflow-hidden rounded-2xl brand-hero p-6 sm:p-8">
            <div class="max-w-3xl">
                <h2 class="text-2xl sm:text-3xl font-semibold">Sistem Data Prestasi FMIPA</h2>
                <p class="mt-2 text-white/90">Dokumentasi prestasi & informasi akademik yang rapi, mudah diakses, dan siap untuk akreditasi.</p>
                <div class="mt-4 flex items-center gap-2">
                    <button id="ctaAdd" class="btn light">➕ Tambah Prestasi</button>
                    <a href="#/mahasiswa" class="btn light">Lihat Data</a>
                </div>
            </div>
            <div class="absolute -right-16 -bottom-16 w-64 h-64 rounded-full bg-white/10 blur-2xl"></div>
        </section>

        <!-- 4 Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            <div class="card p-4">
                <div class="text-sm text-gray-600">Prestasi Mahasiswa</div>
                <div id="countMahasiswa" class="text-3xl font-semibold mt-1">0</div>
            </div>
            <div class="card p-4">
                <div class="text-sm text-gray-600">Prestasi Dosen</div>
                <div id="countDosen" class="text-3xl font-semibold mt-1">0</div>
            </div>
            <div class="card p-4">
                <div class="text-sm text-gray-600">Prestasi Tendik</div>
                <div id="countTendik" class="text-3xl font-semibold mt-1">0</div>
            </div>
            <div class="card p-4">
                <div class="text-sm text-gray-600">Total Prestasi</div>
                <div id="countTotal" class="text-3xl font-semibold mt-1">0</div>
            </div>
        </section>

        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            <div>
                <h3 class="text-lg font-semibold mb-3">Prestasi Terbaru</h3>
                <div id="listTerbaru" class="space-y-3"></div>
                <p id="emptyBeranda" class="hidden text-sm text-gray-600">Belum ada data.</p>
            </div>
            <div>
                <h3 class="text-lg font-semibold mb-3">Informasi Terbaru</h3>
                <div id="listInfoTerbaru" class="space-y-3"></div>
                <p id="emptyInfoHome" class="hidden text-sm text-gray-600">Belum ada informasi.</p>
            </div>
        </section>
    </template>

    <template id="tpl-tabel">
        <section>
            <div class="flex flex-wrap items-center gap-2 mb-3">
                <button class="chip" data-chip data-chip-level="All">Semua Tingkat</button>
                <button class="chip" data-chip data-chip-level="Universitas">Universitas</button>
                <button class="chip" data-chip data-chip-level="Kabupaten">Kabupaten</button>
                <button class="chip" data-chip data-chip-level="Provinsi">Provinsi</button>
                <button class="chip" data-chip data-chip-level="Regional">Regional</button>
                <button class="chip" data-chip data-chip-level="Nasional">Nasional</button>
                <button class="chip" data-chip data-chip-level="Internasional">Internasional</button>
                <span class="mx-1 text-gray-300">|</span>
                <button class="chip" data-chip data-chip-status="All">Semua Status</button>
                <button class="chip" data-chip data-chip-status="Menunggu Validasi">Menunggu</button>
                <button class="chip" data-chip data-chip-status="Disetujui">Disetujui</button>
                <button class="chip" data-chip data-chip-status="Ditolak">Ditolak</button>
            </div>
            <div class="card p-4">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mb-3">
                    <select id="filterJurusan" class="px-3 py-2 border rounded-xl">
                        <option value="">Semua Jurusan</option>
                        <option>Matematika</option>
                        <option>Bioteknologi</option>
                    </select>
                    <select id="filterProdi" class="px-3 py-2 border rounded-xl">
                        <option value="">Semua Prodi</option>
                        <option>Matematika</option>
                        <option>Statistika</option>
                        <option>Aktuaria</option>
                        <option>Bioteknologi</option>
                    </select>
                    <select id="filterTingkat" class="px-3 py-2 border rounded-xl">
                        <option value="">Semua Tingkat</option>
                        <option>Universitas</option>
                        <option>Kabupaten</option>
                        <option>Provinsi</option>
                        <option>Regional</option>
                        <option>Nasional</option>
                        <option>Internasional</option>
                    </select>
                    <select id="filterStatus" class="px-3 py-2 border rounded-xl">
                        <option value="">Semua Status</option>
                        <option>Menunggu Validasi</option>
                        <option>Disetujui</option>
                        <option>Ditolak</option>
                    </select>
                    <select id="pageSize" class="px-3 py-2 border rounded-xl" title="Baris per halaman">
                        <option>10</option>
                        <option selected>15</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                </div>
                <div class="table-wrap -mx-2 sm:mx-0">
                    <div class="min-w-full px-2">
                        <table class="table text-sm w-full">
                            <thead>
                                <tr>
                                    <th class="sort" data-sort="tanggal">Tanggal</th>
                                    <th class="sort" data-sort="nama">Nama</th>
                                    <th class="sort" data-sort="kategori">Kategori</th>
                                    <th class="sort" data-sort="judul">Prestasi</th>
                                    <th class="sort" data-sort="tingkat">Tingkat</th>
                                    <th class="sort" data-sort="jurusan">Jurusan</th>
                                    <th class="sort" data-sort="prodi">Prodi</th>
                                    <th class="sort" data-sort="tahun">Tahun</th>
                                    <th class="sort" data-sort="status">Status</th>
                                    <th>Link</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyData"></tbody>
                        </table>
                    </div>
                </div>
                <div class="flex items-center justify-between mt-3">
                    <div id="infoPage" class="text-sm text-gray-600"></div>
                    <div class="flex items-center gap-2">
                        <button id="prevPage" class="btn">‹</button>
                        <span id="pageNow" class="px-2"></span>
                        <button id="nextPage" class="btn">›</button>
                    </div>
                </div>
            </div>
        </section>
    </template>

    <template id="tpl-laporan">
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="lg:col-span-2 flex items-center justify-between">
                <h3 class="text-lg font-semibold">Laporan Prestasi</h3>
                <button id="btnExportPDFReport" class="btn primary">⤓ Export PDF</button>
            </div>
            <div class="card p-4">
                <h3 class="text-lg font-semibold mb-3">Rekap per Kategori</h3>
                <div class="relative h-64">
                    <canvas id="chartKategori" class="absolute inset-0 w-full h-full">
                    </canvas>
                </div>
                <div id="chartKategoriFallback" class="hidden text-sm text-gray-600">Grafik fallback (offline).</div>
            </div>
            <div class="card p-4">
                <h3 class="text-lg font-semibold mb-3">Rekap per Tingkat</h3>
                <div class="relative h-64">
                    <canvas id="chartTingkat" class="absolute inset-0 w-full h-full">
                    </canvas>
                </div>
                <div id="chartTingkatFallback" class="hidden text-sm text-gray-600">Grafik fallback (offline).</div>
            </div>
            <div class="card p-4 lg:col-span-2">
                <h3 class="text-lg font-semibold mb-3">Rekap per Tahun</h3>
                <div class="relative h-64">
                    <canvas id="chartTahun" class="absolute inset-0 w-full h-full">
                    </canvas>
                </div>
                <div id="chartTahunFallback" class="hidden text-sm text-gray-600">Grafik fallback (offline).</div>
            </div>
        </section>
    </template>

    <template id="tpl-galeri">
        <section>
            <h3 class="text-lg font-semibold mb-3">Galeri Penyerahan Hadiah</h3>
            <div id="gridGaleri" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4"></div>
            <p id="galeriKosong" class="text-sm text-gray-600 hidden mt-2">Belum ada foto yang diunggah.</p>
        </section>
    </template>

    <template id="tpl-info">
        <section class="card p-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold">Informasi & Pengumuman</h3>
                <button id="btnAddInfo" class="btn">➕ Tambah</button>
            </div>
            <div class="flex items-center gap-2 mt-3">
                <select id="filterInfoTipe" class="px-3 py-2 border rounded-xl">
                    <option value="">Semua Tipe</option>
                    <option>Informasi</option>
                    <option>Pengumuman</option>
                    <option>Beasiswa</option>
                    <option>Kegiatan</option>
                </select>
                <input id="searchInfo" type="search" placeholder="Cari…" class="px-3 py-2 border rounded-xl"/>
            </div>
            <div id="listInfo" class="space-y-3 mt-3"></div>
            <p id="infoKosong" class="text-sm text-gray-600 hidden">Belum ada informasi.</p>
        </section>
    </template>

    <template id="tpl-tentang">
        <section class="card p-4 space-y-3 leading-relaxed">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold">Tentang FMIPA Unsulbar</h3>
            </div>
            <div id="kontenTentang" class="prose max-w-none">
                <p>FMIPA Universitas Sulawesi Barat berkomitmen pada pengembangan sains dan teknologi yang berdampak.
                        Sistem ini mendukung transparansi dan akuntabilitas prestasi sivitas akademika.</p>
                <h4 class="text-base font-semibold mt-4">Struktur Jurusan & Program Studi</h4>
                <ul class="list-disc pl-6">
                    <li>
                        <b>Jurusan Matematika</b>
                        : Prodi 
                        <i>Matematika</i>
                        , 
                        <i>Statistika</i>
                        , 
                        <i>Aktuaria</i>
                        .
                    </li>
                    <li>
                        <b>Jurusan Bioteknologi</b>
                        : Prodi 
                        <i>Bioteknologi</i>
                        .
                    </li>
                </ul>
            </div>
        </section>
    </template>

   
</body>
</html>
