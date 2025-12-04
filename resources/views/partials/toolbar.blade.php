<!-- Toolbar -->
    <div class="border-b border-gray-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center gap-2 justify-between">
            <div class="flex items-center gap-2">
                <button id="btnAdd" class="btn primary hidden">➕ Tambah Prestasi</button>
                <button id="btnExportCSV" class="btn hidden">↓ CSV</button>
                <button id="btnExportJSON" class="btn hidden">↓ JSON</button>
                <label id="lblImportJSON" class="btn hidden cursor-pointer">
                    ↑ Impor JSON 
                    <input id="inputImport" type="file" accept="application/json" class="hidden">
                </label>
            </div>
            <input id="quickSearch" type="search" placeholder="Cari cepat…" class="w-44 sm:w-64 md:w-80 px-3 py-2 border rounded-xl outline-none focus:ring-2 focus:ring-indigo-500"/>
        </div>
    </div>