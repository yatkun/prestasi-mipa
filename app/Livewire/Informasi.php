<?php

namespace App\Livewire;

use App\Models\Informasi as ModelInformasi;
use Livewire\Component;
use Livewire\WithFileUploads;

class Informasi extends Component
{
    use WithFileUploads;
    
    public $informasis = [];
    public $showModal = false;
    public $tipe = '';
    public $judul = '';
    public $isi = '';
    public $tautan = '';
    public $poster = null;
    public $editingId = null;
    
    protected $rules = [
        'tipe' => 'required|in:Informasi,Pengumuman,Beasiswa,Kegiatan',
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
        'tautan' => 'nullable|url',
        'poster' => 'nullable|image|max:5120',
    ];
    
    public function mount()
    {
        $this->loadInformasi();
    }
    
    public function loadInformasi()
    {
        $this->informasis = ModelInformasi::latest()->get()->toArray();
    }
    
    public function tambahInformasi()
    {
        $this->validate();
        
        $posterPath = null;
        if ($this->poster) {
            $posterPath = $this->poster->store('informasi', 'public');
        }
        
        ModelInformasi::create([
            'tipe' => $this->tipe,
            'judul' => $this->judul,
            'isi' => $this->isi,
            'tautan' => $this->tautan,
            'poster' => $posterPath,
        ]);
        
        $this->resetForm();
        $this->loadInformasi();
        $this->dispatch('showNotif', message: 'Informasi berhasil ditambahkan');
    }
    
    public function hapusInformasi($id)
    {
        $informasi = ModelInformasi::find($id);
        if ($informasi) {
            if ($informasi->poster) {
                \Storage::disk('public')->delete($informasi->poster);
            }
            $informasi->delete();
            $this->loadInformasi();
            $this->dispatch('showNotif', message: 'Informasi berhasil dihapus');
        }
    }
    
    public function resetForm()
    {
        $this->tipe = '';
        $this->judul = '';
        $this->isi = '';
        $this->tautan = '';
        $this->poster = null;
        $this->editingId = null;
        $this->showModal = false;
    }
    
    public function render()
    {
        return view('livewire.informasi');
    }
}
