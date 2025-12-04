<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class LaporanPDFController extends Controller
{
    public function export()
    {
        $prestasis = Prestasi::all();
        
        // Group data by kategori, tingkat, and tahun
        $kategoriCount = collect($prestasis)->groupBy('kategori')->map->count();
        $tingkatCount = collect($prestasis)->groupBy('tingkat')->map->count();
        $tahunCount = collect($prestasis)->groupBy('tahun')->map->count()->sortKeys();
        
        $data = [
            'title' => 'Laporan Prestasi',
            'date' => now()->format('d-m-Y H:i'),
            'total' => $prestasis->count(),
            'kategoriCount' => $kategoriCount,
            'tingkatCount' => $tingkatCount,
            'tahunCount' => $tahunCount,
            'prestasis' => $prestasis,
        ];
        
        $pdf = Pdf::loadView('reports.laporan-pdf', $data);
        return $pdf->download('Laporan-Prestasi-' . now()->format('Y-m-d') . '.pdf');
    }
}
