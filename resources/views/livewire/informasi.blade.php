<div>
    <section class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold">Informasi &amp; Pengumuman</h3>
            @auth
            <button wire:click="$toggle('showModal')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">➕ Tambah</button>
            @endauth
        </div>
        
        <div class="flex items-center gap-2 mt-3">
            <input type="search" placeholder="Cari…" class="px-3 py-2 border rounded-lg flex-1">
        </div>
        
        @if(count($informasis) > 0)
            <div class="space-y-3 mt-3">
                @foreach($informasis as $info)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($info['tipe'] == 'Informasi') bg-blue-100 text-blue-800
                                        @elseif($info['tipe'] == 'Pengumuman') bg-purple-100 text-purple-800
                                        @elseif($info['tipe'] == 'Beasiswa') bg-green-100 text-green-800
                                        @elseif($info['tipe'] == 'Kegiatan') bg-orange-100 text-orange-800
                                        @endif">
                                        {{ $info['tipe'] }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($info['created_at'])->format('d M Y') }}</span>
                                </div>
                                <h4 class="font-semibold text-base mb-1">{{ $info['judul'] }}</h4>
                                <p class="text-gray-600 text-sm mb-2">{{ Str::limit($info['isi'], 150) }}</p>
                                @if($info['tautan'])
                                    <a href="{{ $info['tautan'] }}" target="_blank" class="text-indigo-600 text-sm hover:underline">Lihat Selengkapnya →</a>
                                @endif
                            </div>
                            @if($info['poster'])
                                <img src="{{ Storage::url($info['poster']) }}" alt="{{ $info['judul'] }}" class="w-24 h-24 object-cover rounded-lg ml-3">
                            @endif
                        </div>
                        @auth
                        <div class="flex justify-end gap-2 mt-3 pt-3 border-t border-gray-200">
                            <button wire:click="hapusInformasi({{ $info['id'] }})" onclick="confirm('Yakin hapus?') || event.stopImmediatePropagation()" class="px-3 py-1 text-sm text-red-600 hover:bg-red-50 rounded transition">Hapus</button>
                        </div>
                        @endauth
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-600 text-center py-8">Belum ada informasi.</p>
        @endif
    </section>
    
    <!-- Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-white border-b border-gray-200 p-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Tambah Informasi / Pengumuman</h3>
                    <button wire:click="$toggle('showModal')" class="text-gray-500 hover:text-gray-700 text-xl">✖</button>
                </div>
                
                <form wire:submit="tambahInformasi" class="p-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe <span class="text-red-500">*</span></label>
                            <select wire:model.live="tipe" class="w-full px-3 py-2 border @error('tipe') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">-- Pilih Tipe --</option>
                                <option value="Informasi">Informasi</option>
                                <option value="Pengumuman">Pengumuman</option>
                                <option value="Beasiswa">Beasiswa</option>
                                <option value="Kegiatan">Kegiatan</option>
                            </select>
                            @error('tipe') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                            <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" disabled>
                            <p class="text-xs text-gray-500 mt-1">Tanggal otomatis saat dibuat</p>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                        <input type="text" wire:model.live="judul" placeholder="Masukkan judul informasi" class="w-full px-3 py-2 border @error('judul') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('judul') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Isi (ringkas) <span class="text-red-500">*</span></label>
                        <textarea wire:model.live="isi" rows="4" placeholder="Masukkan isi informasi" class="w-full px-3 py-2 border @error('isi') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                        @error('isi') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tautan (opsional)</label>
                        <input type="url" wire:model.live="tautan" placeholder="https://..." class="w-full px-3 py-2 border @error('tautan') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @error('tautan') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Poster/Gambar (opsional)</label>
                        <input type="file" wire:model.live="poster" accept="image/*" class="w-full px-3 py-2 border @error('poster') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
                        @if($poster)
                            <p class="text-xs text-green-600 mt-1">✓ File dipilih</p>
                        @endif
                        @error('poster') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-200">
                        <button type="button" wire:click="$toggle('showModal')" class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Simpan</button>
                    </div>
                    
                </form>
            </div>
        </div>
    @endif
</div>
