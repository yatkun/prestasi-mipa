<?php

namespace App\Livewire;

use App\Models\Prestasi;
use Livewire\Component;

class Laporan extends Component
{
    public function render()
    {
        $prestasis = Prestasi::all();
        
        // Group data by kategori, tingkat, and tahun
        $kategoriCount = collect($prestasis)->groupBy('kategori')->map->count();
        $tingkatCount = collect($prestasis)->groupBy('tingkat')->map->count();
        $tahunCount = collect($prestasis)->groupBy('tahun')->map->count()->sortKeys();
        
        return view('livewire.laporan', [
            'kategoriLabels' => $kategoriCount->keys(),
            'kategoriData' => $kategoriCount->values(),
            'tingkatLabels' => $tingkatCount->keys(),
            'tingkatData' => $tingkatCount->values(),
            'tahunLabels' => $tahunCount->keys(),
            'tahunData' => $tahunCount->values(),
        ]);
    }
}
