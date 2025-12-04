<div>
    <section>
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Galeri Prestasi</h1>
            <p class="text-gray-600">Koleksi gambar sertifikat dan penyerahan hadiah prestasi</p>
        </div>

        <!-- Filter Tingkat -->
        <div class="flex flex-wrap gap-2 mb-6 overflow-x-auto">
            @foreach ($tingkatList as $tingkat)
                <button 
                    wire:click="setFilterTingkat('{{ $tingkat }}')"
                    class="px-4 py-2 rounded-full whitespace-nowrap font-semibold transition-all
                        @if ($filterTingkat === $tingkat)
                            bg-indigo-600 text-white shadow-md
                        @else
                            bg-gray-200 text-gray-700 hover:bg-gray-300
                        @endif">
                    {{ $tingkat }}
                </button>
            @endforeach
        </div>

        <!-- Search Box -->
        <div class="mb-6">
            <input 
                wire:model.live="searchKeyword" 
                type="text" 
                placeholder="Cari prestasi atau nama..."
                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-indigo-600">
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
            @forelse ($images as $image)
                <div class="group relative overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-shadow bg-gray-100 aspect-square cursor-pointer"
                    wire:click="openLightbox('{{ $image['path'] }}', '{{ addslashes($image['title']) }}')">
                    
                    <!-- Image -->
                    <img src="{{ $image['path'] }}" alt="{{ $image['title'] }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition-all duration-300 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100">
                        <svg class="w-12 h-12 text-white mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"></path>
                        </svg>
                        <span class="text-white text-sm font-semibold">Lihat</span>
                    </div>

                    <!-- Badge -->
                    <div class="absolute top-2 left-2 bg-indigo-600 text-white text-xs px-2 py-1 rounded">
                        {{ $image['type'] }}
                    </div>

                    <!-- Info -->
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-3 text-white">
                        <p class="text-xs font-semibold truncate">{{ $image['nama'] }}</p>
                        <p class="text-xs truncate opacity-80">{{ $image['title'] }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-500 text-lg font-semibold">Tidak ada gambar</p>
                        <p class="text-gray-400 text-sm">Coba ubah filter atau cari dengan keyword lain</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Info -->
        <div class="text-center text-gray-600 text-sm mb-4">
            Menampilkan {{ $totalCount }} gambar
        </div>
    </section>

    <!-- Lightbox Modal -->
    @if ($showLightbox && $selectedImage)
        <div class="fixed inset-0 bg-black/90 flex items-center justify-center z-50 p-4" wire:click="closeLightbox()">
            <div class="relative max-w-4xl w-full" wire:click.stop>
                <!-- Close Button -->
                <button wire:click="closeLightbox()" 
                    class="absolute right-0 text-white hover:text-gray-300 text-3xl font-bold">
                    ✕
                </button>

                <!-- Image -->
                <img src="{{ $selectedImage['path'] }}" alt="{{ $selectedImage['title'] }}" 
                    class="w-full h-auto max-h-[80vh] object-contain rounded-lg">

                <!-- Title -->
                <div class="text-center mt-4">
                    <p class="text-white text-lg font-semibold">{{ $selectedImage['title'] }}</p>
                </div>

                <!-- Navigation Info -->
                <div class="text-center mt-2">
                    <p class="text-gray-400 text-sm">Klik di luar gambar untuk menutup</p>
                </div>
            </div>
        </div>
    @endif
</div>
