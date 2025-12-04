<div>
    <section class="relative overflow-hidden rounded-2xl brand-hero p-6 sm:p-8">
        <div class="max-w-3xl">
            <h2 class="text-2xl sm:text-3xl font-semibold">
                Sistem Data Prestasi FMIPA
            </h2>
            <p class="mt-2 text-white/90">Dokumentasi prestasi &amp; informasi akademik.</p>
            <div class="mt-4 flex items-center gap-2">
                <button x-on:click="$dispatch('open-modal')" class="btn light cursor-pointer">➕ Tambah
                    Prestasi</button>
                <a href="/lihat-prestasi" wire:navigate class="btn light">Lihat Data</a>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
        <div class="card p-4">
            <div class="text-sm text-gray-600">Prestasi Mahasiswa</div>
            <div class="text-3xl font-semibold mt-1">{{ $countMahasiswa }}</div>
        </div>

        <div class="card p-4">
            <div class="text-sm text-gray-600">Prestasi Dosen</div>
            <div class="text-3xl font-semibold mt-1">{{ $countDosen }}</div>
        </div>

        <div class="card p-4">
            <div class="text-sm text-gray-600">Prestasi Tendik</div>
            <div class="text-3xl font-semibold mt-1">{{ $countTendik }}</div>
        </div>

        <div class="card p-4">
            <div class="text-sm text-gray-600">Total Prestasi</div>
            <div class="text-3xl font-semibold mt-1">{{ $countTotal }}</div>
        </div>
    </section>



    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div>
            <h3 class="text-lg font-semibold mb-3">Prestasi Terbaru</h3>
            {{-- LIST TERBARU --}}
            @if ($prestasi->isEmpty())
                <div class="text-center py-6 text-gray-500">
                    <p class="text-sm">Belum ada data prestasi terbaru.</p>
                </div>
            @else
                <div class="space-y-3">

                    @foreach ($prestasi as $x)
                        <div class="p-3 border rounded-xl bg-white shadow-sm flex items-start justify-between gap-3">

                            {{-- Left Info --}}
                            <div class="min-w-0">
                                <div class="text-sm text-gray-600">
                                    {{ \Carbon\Carbon::parse($x->tanggal)->format('d M Y') }}
                                    • <b>{{ $x->kategori }}</b>
                                    • {{ $x->tingkat ?? '-' }}
                                </div>

                                <div class="font-semibold truncate">
                                    {{ $x->judul_prestasi ?? '-' }}
                                </div>

                                <div class="text-sm text-gray-700 truncate">
                                    {{ $x->nama ?? '-' }} —
                                    {{ $x->jurusan ?? '-' }}/{{ $x->prodi ?? '-' }}
                                </div>
                            </div>

                            {{-- Status Badge --}}
                            @php
                                $status = $x->status ?? '-';
                                $statusClass = match ($status) {
                                    'Disetujui' => 'bg-green-100 text-green-700',
                                    'Ditolak' => 'bg-red-100 text-red-700',
                                    default => 'bg-amber-100 text-amber-700',
                                };
                            @endphp

                            <span class="px-2 py-0.5 rounded text-xs {{ $statusClass }}">
                                {{ $status }}
                            </span>

                        </div>
                    @endforeach

                </div>
            @endif
        </div>

    </section>





    <!-- MODAL -->
    <div x-data="{ open: false }" x-show="open" x-on:open-modal.window="open = true"
        x-on:close-modal.window="open = false" x-transition.opacity x-on:click.self="open = false"
        class="fixed inset-0 bg-black/50 z-50 overflow-y-auto p-5">

        <!-- Modal Panel -->
        <div x-show="open" x-transition
            class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-auto 
                   overflow-y-auto max-h-[90vh]">

           

                <!-- Header -->
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <h2 class="text-lg font-semibold">
                        {{ $prestasi_id ? 'Edit Prestasi' : 'Tambah Prestasi' }}
                    </h2>
                    <button x-on:click="open = false" class="text-gray-500 hover:text-gray-700 text-xl">✖</button>
                </div>

             <form wire:submit.prevent="prestasi">

                <!-- Body -->
                <div class="px-6 py-4 grid grid-cols-1 md:grid-cols-2 gap-4">

                    <!-- KATEGORI -->
                    <div>
                        <label class="text-sm font-medium">Kategori <span class="text-red-500">*</span></label>
                        <select wire:model.live="kategori" class="w-full px-3 py-2 border @error('kategori') border-red-500 @elseif($kategori) border-green-500 @else rounded-xl @enderror rounded-xl">
                            <option value="">- pilih -</option>
                            <option value="Mahasiswa">Mahasiswa</option>
                            <option value="Dosen">Dosen</option>
                            <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-sm block mt-1">✗ {{ $message }}</p>
                        @elseif($kategori)
                            <p class="text-green-500 text-sm block mt-1">✓ Terisi dengan benar</p>
                        @enderror
                    </div>

                    <!-- NAMA -->
                    <div>
                        <label class="text-sm font-medium">Nama <span class="text-red-500">*</span></label>
                        <input wire:model.live="nama" class="w-full px-3 py-2 border @error('nama') border-red-500 @elseif($nama) border-green-500 @else rounded-xl @enderror rounded-xl" placeholder="Nama lengkap">
                        @error('nama')
                            <p class="text-red-500 text-sm block mt-1">✗ {{ $message }}</p>
                        @elseif($nama)
                            <p class="text-green-500 text-sm block mt-1">✓ Terisi dengan benar</p>
                        @enderror
                    </div>

                    <!-- JUDUL PRESTASI -->
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Prestasi / Kegiatan <span
                                class="text-red-500">*</span></label>
                        <input wire:model.live="judul_prestasi" class="w-full px-3 py-2 border @error('judul_prestasi') border-red-500 @elseif($judul_prestasi) border-green-500 @else rounded-xl @enderror rounded-xl"
                            placeholder="Judul prestasi / lomba / publikasi">
                        @error('judul_prestasi')
                            <p class="text-red-500 text-sm block mt-1">✗ {{ $message }}</p>
                        @elseif($judul_prestasi)
                            <p class="text-green-500 text-sm block mt-1">✓ Terisi dengan benar</p>
                        @enderror
                    </div>

                    <!-- TINGKAT -->
                    <div>
                        <label class="text-sm font-medium">Tingkat</label>
                        <select wire:model.live="tingkat" class="w-full px-3 py-2 border @error('tingkat') border-red-500 @elseif($tingkat) border-green-500 @else rounded-xl @enderror rounded-xl">
                            <option>Pilih Tingkat</option>
                            <option value="Universitas">Universitas</option>
                            <option value="Kabupaten">Kabupaten</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Regional">Regional</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                        </select>
                        @error('tingkat')
                            <p class="text-red-500 text-sm block mt-1">✗ {{ $message }}</p>
                        @elseif($tingkat)
                            <p class="text-green-500 text-sm block mt-1">✓ Terisi dengan benar</p>
                        @enderror
                    </div>

                    <!-- JURUSAN -->
                    <div>
                        <label class="text-sm font-medium">Jurusan</label>
                        <select wire:model.live="jurusan" class="w-full px-3 py-2 border @error('jurusan') border-red-500 @elseif($jurusan) border-green-500 @else rounded-xl @enderror rounded-xl">
                            <option>Pilih jurusan</option>
                            <option value="Matematika">Matematika</option>
                            <option value="Bioteknologi">Bioteknologi</option>
                        </select>
                        @error('jurusan')
                            <p class="text-red-500 text-sm block mt-1">✗ {{ $message }}</p>
                        @elseif($jurusan)
                            <p class="text-green-500 text-sm block mt-1">✓ Terisi dengan benar</p>
                        @enderror
                    </div>

                    <!-- PRODI -->
                    <div>
                        <label class="text-sm font-medium">Program Studi</label>
                        <select wire:model.live="prodi" class="w-full px-3 py-2 border @error('prodi') border-red-500 @elseif($prodi) border-green-500 @else rounded-xl @enderror rounded-xl">
                            <option>Pilih program studi</option>
                            <option value="Matematika">Matematika</option>
                            <option value="Statistika">Statistika</option>
                            <option value="Aktuaria">Aktuaria</option>
                            <option value="Bioteknologi">Bioteknologi</option>
                        </select>
                        @error('prodi')
                            <p class="text-red-500 text-sm block mt-1">✗ {{ $message }}</p>
                        @elseif($prodi)
                            <p class="text-green-500 text-sm block mt-1">✓ Terisi dengan benar</p>
                        @enderror
                    </div>

                    <!-- TAHUN -->
                    <div>
                        <label class="text-sm font-medium">Tahun</label>
                        <input wire:model.live="tahun" type="number" min="2024" max="2100" value="2025"
                            class="w-full px-3 py-2 border @error('tahun') border-red-500 @elseif($tahun) border-green-500 @else rounded-xl @enderror rounded-xl">
                        @error('tahun')
                            <p class="text-red-500 text-sm block mt-1">✗ {{ $message }}</p>
                        @elseif($tahun)
                            <p class="text-green-500 text-sm block mt-1">✓ Terisi dengan benar</p>
                        @enderror
                    </div>

                    <!-- TANGGAL -->
                    <div>
                        <label class="text-sm font-medium">Tanggal</label>
                        <input wire:model.live="tanggal" type="date" class="w-full px-3 py-2 border @error('tanggal') border-red-500 @elseif($tanggal) border-green-500 @else rounded-xl @enderror rounded-xl">
                        @error('tanggal')
                            <p class="text-red-500 text-sm block mt-1">✗ {{ $message }}</p>
                        @elseif($tanggal)
                            <p class="text-green-500 text-sm block mt-1">✓ Terisi dengan benar</p>
                        @enderror
                    </div>

                    <!-- LINK SERTIFIKAT -->
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Link Sertifikat (URL)</label>
                        <input wire:model.live="sertifikat" placeholder="https://..."
                            class="w-full px-3 py-2 border @error('sertifikat') border-red-500 @else rounded-xl @enderror rounded-xl">
                        @error('sertifikat')
                            <p class="text-red-500 text-sm block mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- FILE PDF -->
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Unggah Sertifikat (PDF)</label>
                        <input type="file" wire:model.live="dok_sertifikat" type="file" accept="application/pdf"
                            class="w-full px-3 py-2 border @error('dok_sertifikat') border-red-500 @else rounded-xl @enderror rounded-xl bg-white">
                        @error('dok_sertifikat')
                            <p class="text-red-500 text-sm block mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- FOTO -->
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Foto Penyerahan Hadiah (JPG/PNG)</label>
                        <input type="file" wire:model.live="penyerahan_hadiah" type="file" accept="image/*"
                            class="w-full px-3 py-2 border @error('penyerahan_hadiah') border-red-500 @else rounded-xl @enderror rounded-xl bg-white">
                        @error('penyerahan_hadiah')
                            <p class="text-red-500 text-sm block mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- DOKUMENTASI KEGIATAN -->
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Dokumentasi Kegiatan (JPG/PNG)</label>
                        <input type="file" wire:model.live="dokumentasi_kegiatan" type="file" accept="image/*"
                            class="w-full px-3 py-2 border @error('dokumentasi_kegiatan') border-red-500 @else rounded-xl @enderror rounded-xl bg-white">
                        <p class="text-xs text-gray-500 mt-1">Foto dokumentasi kegiatan atau event yang relevan dengan prestasi</p>
                        @error('dokumentasi_kegiatan')
                            <p class="text-red-500 text-sm block mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- KETERANGAN -->
                    <div class="md:col-span-2">
                        <label class="text-sm font-medium">Keterangan</label>
                        <textarea wire:model.live="keterangan" rows="3" class="w-full px-3 py-2 border @error('keterangan') border-red-500 @else rounded-xl @enderror rounded-xl" placeholder="Opsional"></textarea>
                        @error('keterangan')
                            <p class="text-red-500 text-sm block mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Footer -->
                <div class="px-6 py-3 bg-gray-100 flex justify-end gap-2">

                    <button type="button" x-on:click="open = false"
                        class="cursor-pointer px-4 py-2 bg-white border rounded-md">
                        Cancel
                    </button>

                    <button type="submit"
                        class="cursor-pointer px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-500">
                        {{ $prestasi_id ? 'Update' : 'Tambah' }}
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
