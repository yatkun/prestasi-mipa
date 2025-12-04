<?php

namespace App\Livewire;

use App\Models\Prestasi;
use Livewire\Component;

class Beranda extends Component
{
    use \Livewire\WithFileUploads;

    public $countMahasiswa = 0;
    public $countDosen = 0;
    public $countTendik = 0;
    public $countTotal = 0;

    public $prestasi_id;
    public $kategori, $nama, $judul_prestasi, $tingkat, $jurusan, $prodi, $tanggal, $sertifikat, $dok_sertifikat, $penyerahan_hadiah, $dokumentasi_kegiatan, $keterangan;
    public $tahun = 2025;
    protected $rules = [
        'nama' => 'required|string|max:255',
        'judul_prestasi' => 'required|string|max:255',
        'kategori' => 'required|string|max:255',
        'tingkat' => 'required|string|max:255',
        'jurusan' => 'required|string|max:255',
        'prodi' => 'required|string|max:255',
        'tahun' => 'required|string|max:4',
        'tanggal' => 'required',
        'sertifikat' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        'dok_sertifikat' => 'nullable|mimes:pdf,png,jpg,jpeg|max:1024',
        'penyerahan_hadiah' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        'dokumentasi_kegiatan' => 'nullable|image|mimes:jpg,jpeg,png|max:1024',
        'keterangan' => 'nullable|string',
    ];
    public function mount()
    {
       $mahasiswa = Prestasi::where('kategori', 'Mahasiswa')->count();
       $dosen = Prestasi::where('kategori', 'Dosen')->count();
       $tendik = Prestasi::where('kategori', 'Tendik')->count();

       $this->countMahasiswa = $mahasiswa;
       $this->countDosen = $dosen;
       $this->countTendik = $tendik;
       $this->countTotal = $mahasiswa + $dosen + $tendik;
    }

    // Auto-clear error saat field berubah
    #[\Livewire\Attributes\On('input')]
    public function updatedKategori()
    {
        $this->validateOnly('kategori');
    }

    public function updatedNama()
    {
        $this->validateOnly('nama');
    }

    public function updatedJudulPrestasi()
    {
        $this->validateOnly('judul_prestasi');
    }

    public function updatedTingkat()
    {
        $this->validateOnly('tingkat');
    }

    public function updatedJurusan()
    {
        $this->validateOnly('jurusan');
    }

    public function updatedProdi()
    {
        $this->validateOnly('prodi');
    }

    public function updatedTahun()
    {
        $this->validateOnly('tahun');
    }

    public function updatedTanggal()
    {
        $this->validateOnly('tanggal');
    }

    public function prestasi()
    {
        // Validasi semua input
        $this->validate();

        $old = Prestasi::find($this->prestasi_id);

       
        $dokPath = $old->dok_sertifikat ?? null;
        $hadiahPath = $old->penyerahan_hadiah ?? null;
        $kegiatanPath = $old->dokumentasi_kegiatan ?? null;

        
        if ($this->dok_sertifikat) {
            $dokPath = $this->dok_sertifikat->store('prestasi/dokumen', 'public');
        }

        if ($this->penyerahan_hadiah) {
            $hadiahPath = $this->penyerahan_hadiah->store('prestasi/penyerahan_hadiah', 'public');
        }

        if ($this->dokumentasi_kegiatan) {
            $kegiatanPath = $this->dokumentasi_kegiatan->store('prestasi/dokumentasi_kegiatan', 'public');
        }
        //save dokumen image and file


        Prestasi::updateorcreate(
            [
                'id' => $this->prestasi_id,

            ],
            [
                'nama' => $this->nama,
                'judul_prestasi' => $this->judul_prestasi,
                'kategori' => $this->kategori,
                'tingkat' => $this->tingkat,
                'jurusan' => $this->jurusan,
                'prodi' => $this->prodi,
                'tahun' => $this->tahun,
                'tanggal' => $this->tanggal,
                'sertifikat' => $this->sertifikat,
                'dok_sertifikat' => $dokPath,
                'penyerahan_hadiah' => $hadiahPath,
                'dokumentasi_kegiatan' => $kegiatanPath,
                'keterangan' => $this->keterangan,
            ]
        );

        $this->reset([
            'prestasi_id',
            'nama',
            'judul_prestasi',
            'kategori',
            'tingkat',
            'jurusan',
            'prodi',
            'tahun',
            'tanggal',
            'sertifikat',
            'dok_sertifikat',
            'penyerahan_hadiah',
            'dokumentasi_kegiatan',
            'keterangan',
        ]);

        $this->dispatch('success', message: 'Data prestasi berhasil disimpan!');
        $this->dispatch('close-modal');
    }

    public function render()
    {
        #get data prestasi jika status Tervalidasi atau Menunggu validasi
        return view('livewire.beranda', [
            'title' => 'Beranda',
            'prestasi' => Prestasi::whereIn('status', ['Tervalidasi', 'Menunggu Validasi'])->latest()->limit(5)->get(),
        ]);
    }
}
