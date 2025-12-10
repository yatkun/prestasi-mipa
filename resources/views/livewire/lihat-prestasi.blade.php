<div>
    <section>
        <div class="flex flex-wrap items-center gap-2 mb-3">
            <button class="chip {{ $chipTingkat === 'All' ? 'active' : '' }}" data-chip data-chip-level="All"
                wire:click="setChipTingkat('All')">Semua Tingkat</button>
            <button class="chip {{ $chipTingkat === 'Universitas' ? 'active' : '' }}" data-chip
                data-chip-level="Universitas" wire:click="setChipTingkat('Universitas')">Universitas</button>
            <button class="chip {{ $chipTingkat === 'Kabupaten' ? 'active' : '' }}" data-chip data-chip-level="Kabupaten"
                wire:click="setChipTingkat('Kabupaten')">Kabupaten</button>
            <button class="chip {{ $chipTingkat === 'Provinsi' ? 'active' : '' }}" data-chip data-chip-level="Provinsi"
                wire:click="setChipTingkat('Provinsi')">Provinsi</button>
            <button class="chip {{ $chipTingkat === 'Regional' ? 'active' : '' }}" data-chip data-chip-level="Regional"
                wire:click="setChipTingkat('Regional')">Regional</button>
            <button class="chip {{ $chipTingkat === 'Nasional' ? 'active' : '' }}" data-chip data-chip-level="Nasional"
                wire:click="setChipTingkat('Nasional')">Nasional</button>
            <button class="chip {{ $chipTingkat === 'Internasional' ? 'active' : '' }}" data-chip
                data-chip-level="Internasional" wire:click="setChipTingkat('Internasional')">Internasional</button>

        </div>
        <div class="card p-4">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mb-3">

                {{-- PILIH JURUSAN --}}
                <select wire:model.live="jurusan" wire:change="resetProdi" class="px-3 py-2 border rounded-xl">
                    <option value="">Semua Jurusan</option>
                    <option value="Matematika">Matematika</option>
                    <option value="Bioteknologi">Bioteknologi</option>
                </select>

                {{-- PILIH PRODI (MUNCUL HANYA JIKA JURUSAN DIPILIH) --}}
                @if ($jurusan !== '')
                    <select wire:model.live="prodi" class="px-3 py-2 border rounded-xl">
                        <option value="">Pilih Prodi</option>

                        @foreach ($listProdi as $p)
                            <option value="{{ $p }}">{{ $p }}</option>
                        @endforeach
                    </select>
                @endif

                {{-- PAGE SIZE --}}
                <select wire:model="pageSize" class="px-3 py-2 border rounded-xl" title="Baris per halaman">
                    <option value="10">10</option>
                    <option value="15">15</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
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
                                <th>Keterangan</th>
                                @auth
                                <th>Aksi</th>
                                <th>Status</th>
                                @endauth
                            </tr>
                        </thead>
                        <tbody id="tbodyData">
                            @foreach ($prestasis as $prestasi)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($prestasi->tanggal)->format('d M Y') }}</td>
                                    <td>{{ $prestasi->nama }}</td>
                                    <td>{{ $prestasi->kategori }}</td>
                                    <td>{{ $prestasi->judul_prestasi }}</td>
                                    <td>{{ $prestasi->tingkat }}</td>
                                    <td>{{ $prestasi->jurusan }}</td>
                                    <td>{{ $prestasi->prodi }}</td>
                                    <td>{{ $prestasi->tahun }}</td>

                                    @auth
                                       
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <button wire:click="openDetail({{ $prestasi->id }})"
                                                    class="text-indigo-600 hover:underline text-sm">Detail</button>
                                                <button wire:click="openEditModal({{ $prestasi->id }})"
                                                    class="text-blue-600 hover:underline text-sm">Edit</button>
                                                <button wire:click="deletePrestasi({{ $prestasi->id }})" 
                                                    onclick="return confirm('Yakin ingin menghapus prestasi ini?')"
                                                    class="text-red-600 hover:underline text-sm">Hapus</button>
                                            </div>
                                        </td>

                                         <td>
                                            <select wire:change="ubahStatus({{ $prestasi->id }}, $event.target.value)" 
                                                class="px-2 py-1 text-xs border rounded text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                                wire:click.stop>
                                                <option value="Menunggu Validasi" {{ $prestasi->status === 'Menunggu Validasi' ? 'selected' : '' }}>Menunggu Validasi</option>
                                                <option value="Tervalidasi" {{ $prestasi->status === 'Tervalidasi' ? 'selected' : '' }}>Tervalidasi</option>
                                                <option value="Ditolak" {{ $prestasi->status === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                            </select>
                                        </td>
                                    @else
                                        <td>
                                            <button wire:click="openDetail({{ $prestasi->id }})"
                                                class="text-indigo-600 hover:underline text-sm">Detail</button>
                                        </td>
                                    @endauth
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="flex items-center justify-between mt-3">
                <div id="infoPage" class="text-sm text-gray-600"></div>
                <div class="flex items-center gap-2"><button id="prevPage" class="btn">‹</button><span
                        id="pageNow" class="px-2"></span><button id="nextPage" class="btn">›</button></div>
            </div>


        </div>

    </section>

    <!-- Modal Detail Prestasi -->
    @if ($showDetailModal && $detailPrestasi)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" wire:click="closeDetail()">
            <div class="bg-white rounded-lg shadow-lg max-w-2xl w-full max-h-screen overflow-y-auto" wire:click.stop>
                <!-- Header Modal -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200 sticky top-0 bg-white">
                    <h2 class="text-2xl font-bold text-gray-800">Detail Prestasi</h2>
                    <button wire:click="closeDetail()" class="text-gray-600 hover:text-gray-900 text-2xl leading-none">&times;</button>
                </div>

                <!-- Konten Modal -->
                <div class="p-6 space-y-6">
                    <!-- Judul Prestasi -->
                    <div>
                        <h3 class="text-xl font-bold text-indigo-600 mb-2">{{ $detailPrestasi->judul_prestasi }}</h3>
                    </div>

                    <!-- Grid Informasi -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Nama</label>
                            <p class="text-gray-600">{{ $detailPrestasi->nama }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Kategori</label>
                            <p class="text-gray-600">{{ $detailPrestasi->kategori }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Tingkat</label>
                            <p class="text-gray-600">{{ $detailPrestasi->tingkat }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Tahun</label>
                            <p class="text-gray-600">{{ $detailPrestasi->tahun }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Jurusan</label>
                            <p class="text-gray-600">{{ $detailPrestasi->jurusan }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Prodi</label>
                            <p class="text-gray-600">{{ $detailPrestasi->prodi }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Tanggal</label>
                            <p class="text-gray-600">{{ \Carbon\Carbon::parse($detailPrestasi->tanggal)->translatedFormat('d F Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Status</label>
                            <div class="inline-block px-3 py-1 rounded-full text-sm font-semibold
                                @if ($detailPrestasi->status === 'Tervalidasi')
                                    bg-green-100 text-green-800
                                @elseif ($detailPrestasi->status === 'Ditolak')
                                    bg-red-100 text-red-800
                                @else
                                    bg-yellow-100 text-yellow-800
                                @endif">
                                {{ $detailPrestasi->status }}
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    @if ($detailPrestasi->keterangan)
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">Keterangan</label>
                            <p class="text-gray-600 bg-gray-50 p-3 rounded">{{ $detailPrestasi->keterangan }}</p>
                        </div>
                    @endif

                    <!-- Link -->
                    @if ($detailPrestasi->tautan ?? false)
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">Link</label>
                            <a href="{{ $detailPrestasi->tautan }}" target="_blank" rel="noopener noreferrer" 
                                class="text-indigo-600 hover:underline break-all">
                                {{ $detailPrestasi->tautan }}
                            </a>
                        </div>
                    @endif

                    <!-- File Sertifikat -->
                    @if ($detailPrestasi->dok_sertifikat)
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">Dokumen Sertifikat</label>
                            <a href="{{ Storage::url($detailPrestasi->dok_sertifikat) }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16v-4m0-4v4m0 0h4m-4 0H8"></path>
                                </svg>
                                Unduh Sertifikat
                            </a>
                        </div>
                    @endif

                    <!-- Gambar Sertifikat -->
                    @if ($detailPrestasi->sertifikat)
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">Gambar Sertifikat</label>
                            <img src="{{ Storage::url($detailPrestasi->sertifikat) }}" alt="Sertifikat" class="rounded max-h-96 w-full object-cover">
                        </div>
                    @endif

                    <!-- Gambar Penyerahan Hadiah -->
                    @if ($detailPrestasi->penyerahan_hadiah)
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">Gambar Penyerahan Hadiah</label>
                            <img src="{{ Storage::url($detailPrestasi->penyerahan_hadiah) }}" alt="Penyerahan Hadiah" class="rounded max-h-96 w-full object-cover">
                        </div>
                    @endif

                    <!-- Dokumentasi Kegiatan -->
                    @if ($detailPrestasi->dokumentasi_kegiatan)
                        <div>
                            <label class="text-sm font-semibold text-gray-700 block mb-2">Dokumentasi Kegiatan</label>
                            <img src="{{ Storage::url($detailPrestasi->dokumentasi_kegiatan) }}" alt="Dokumentasi Kegiatan" class="rounded max-h-96 w-full object-cover">
                        </div>
                    @endif
                </div>

                <!-- Footer Modal -->
                <div class="flex justify-end gap-2 p-6 border-t border-gray-200">
                    <button wire:click="closeDetail()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Edit Prestasi -->
    @if ($showEditModal && $editPrestasi)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" wire:click="closeEditModal()">
            <div class="bg-white rounded-lg shadow-lg max-w-2xl w-full max-h-screen overflow-y-auto" wire:click.stop>
                <!-- Header Modal -->
                <div class="flex items-center justify-between p-6 border-b border-gray-200 sticky top-0 bg-white">
                    <h2 class="text-2xl font-bold text-gray-800">Edit Data Prestasi</h2>
                    <button wire:click="closeEditModal()" class="text-gray-600 hover:text-gray-900 text-2xl leading-none">&times;</button>
                </div>

                <!-- Konten Modal -->
                <div class="p-6 space-y-4">
                    <!-- Nama -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama</label>
                        <input type="text" wire:model.live="edit_nama" placeholder="Nama" class="w-full px-3 py-2 border @error('edit_nama') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('edit_nama') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                        <input type="text" wire:model.live="edit_kategori" placeholder="Kategori" class="w-full px-3 py-2 border @error('edit_kategori') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('edit_kategori') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Judul Prestasi -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Prestasi</label>
                        <input type="text" wire:model.live="edit_judul_prestasi" placeholder="Judul Prestasi" class="w-full px-3 py-2 border @error('edit_judul_prestasi') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('edit_judul_prestasi') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Tingkat -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tingkat</label>
                            <input type="text" wire:model.live="edit_tingkat" placeholder="Tingkat" class="w-full px-3 py-2 border @error('edit_tingkat') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('edit_tingkat') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Jurusan -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Jurusan</label>
                            <input type="text" wire:model.live="edit_jurusan" placeholder="Jurusan" class="w-full px-3 py-2 border @error('edit_jurusan') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('edit_jurusan') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Prodi -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Prodi</label>
                            <input type="text" wire:model.live="edit_prodi" placeholder="Prodi" class="w-full px-3 py-2 border @error('edit_prodi') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('edit_prodi') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Tahun -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun</label>
                            <input type="text" wire:model.live="edit_tahun" placeholder="Tahun" maxlength="4" class="w-full px-3 py-2 border @error('edit_tahun') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            @error('edit_tahun') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal</label>
                        <input type="date" wire:model.live="edit_tanggal" class="w-full px-3 py-2 border @error('edit_tanggal') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('edit_tanggal') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan</label>
                        <textarea wire:model.live="edit_keterangan" placeholder="Keterangan (opsional)" rows="3" class="w-full px-3 py-2 border @error('edit_keterangan') border-red-500 @else border-gray-300 @enderror rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                        @error('edit_keterangan') <span class="text-red-500 text-sm block mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="flex justify-end gap-2 p-6 border-t border-gray-200">
                    <button wire:click="closeEditModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">
                        Batal
                    </button>
                    <button wire:click="saveEdit()" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
