<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Prestasi;

class Galeri extends Component
{
    public $selectedImage = null;
    public $showLightbox = false;
    public $searchKeyword = '';
    public $filterTingkat = 'All';
    public $pageSize = 12;

    public function mount()
    {
        // Initialize component
    }

    public function setFilterTingkat($tingkat)
    {
        $this->filterTingkat = $tingkat;
    }

    public function openLightbox($imagePath, $prestasiTitle)
    {
        $this->selectedImage = [
            'path' => $imagePath,
            'title' => $prestasiTitle
        ];
        $this->showLightbox = true;
    }

    public function closeLightbox()
    {
        $this->showLightbox = false;
        $this->selectedImage = null;
    }

    public function render()
    {
        $query = Prestasi::query();

        // Filter by tingkat
        if ($this->filterTingkat !== 'All') {
            $query->where('tingkat', $this->filterTingkat);
        }

        // Search by judul or nama
        if ($this->searchKeyword) {
            $query->where(function ($q) {
                $q->where('judul_prestasi', 'like', '%' . $this->searchKeyword . '%')
                  ->orWhere('nama', 'like', '%' . $this->searchKeyword . '%');
            });
        }

        // Get gambar (sertifikat, penyerahan hadiah)
        $prestasis = $query->paginate($this->pageSize);

        // Build image array (hanya penyerahan hadiah)
        $images = collect();
        foreach ($prestasis as $prestasi) {
            if ($prestasi->penyerahan_hadiah) {
                $images->push([
                    'path' => \Illuminate\Support\Facades\Storage::url($prestasi->penyerahan_hadiah),
                    'title' => $prestasi->judul_prestasi,
                    'type' => 'Penyerahan Hadiah',
                    'prestasi_id' => $prestasi->id,
                    'nama' => $prestasi->nama
                ]);
            }
        }

        return view('livewire.galeri', [
            'images' => $images,
            'totalCount' => $images->count(),
            'tingkatList' => ['All', 'Universitas', 'Kabupaten', 'Provinsi', 'Regional', 'Nasional', 'Internasional']
        ]);
    }
}
