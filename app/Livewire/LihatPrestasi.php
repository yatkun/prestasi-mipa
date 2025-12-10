<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Prestasi;
use Illuminate\Support\Facades\Auth;

class LihatPrestasi extends Component
{

    public $chipTingkat = 'All';
    public $jurusan = '';
    public $prodi = '';
    public $pageSize = 15;
    public $listProdi = [];
    public $showDetailModal = false;
    public $detailPrestasi = null;
    public $showEditModal = false;
    public $editPrestasi = null;
    
    // Form edit fields
    public $edit_kategori = '';
    public $edit_nama = '';
    public $edit_judul_prestasi = '';
    public $edit_tingkat = '';
    public $edit_jurusan = '';
    public $edit_prodi = '';
    public $edit_tahun = '';
    public $edit_tanggal = '';
    public $edit_keterangan = '';

    protected $rules = [
        'edit_nama' => 'required|string|max:255',
        'edit_judul_prestasi' => 'required|string|max:255',
        'edit_kategori' => 'required|string|max:255',
        'edit_tingkat' => 'required|string|max:255',
        'edit_jurusan' => 'required|string|max:255',
        'edit_prodi' => 'required|string|max:255',
        'edit_tahun' => 'required|string|max:4',
        'edit_tanggal' => 'required|date',
        'edit_keterangan' => 'nullable|string',
    ];

    public function resetProdi()
    {
        $this->prodi = '';
    }

    public function setChipTingkat($value)
    {
        $this->chipTingkat = $value;
    }

    public function mount() {
        $this->listProdi = Prestasi::distinct()->pluck('prodi')->toArray();
    }

    public function updatedJurusan($value)
    {
        $this->prodi = '';

        $this->listProdi = Prestasi::where('jurusan', $value)
            ->distinct()
            ->pluck('prodi')
            ->toArray();
    }

    public function validasiPrestasi($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            $this->dispatch('error', message: 'Hanya admin yang dapat memvalidasi prestasi');
            return;
        }

        $prestasi = Prestasi::find($id);
        if (!$prestasi) {
            $this->dispatch('error', message: 'Prestasi tidak ditemukan');
            return;
        }

        $prestasi->update([
            'status' => 'Tervalidasi',
            'validated_by' => Auth::id(),
            'validated_at' => now(),
        ]);

        $this->dispatch('success', message: 'Prestasi berhasil divalidasi');
    }

    public function ubahStatus($id, $status)
    {
        if (!Auth::check()) {
            $this->dispatch('error', message: 'Anda harus login terlebih dahulu');
            return;
        }

        $prestasi = Prestasi::find($id);
        if (!$prestasi) {
            $this->dispatch('error', message: 'Prestasi tidak ditemukan');
            return;
        }

        // Validasi status yang diperbolehkan
        $statusValid = ['Menunggu Validasi', 'Tervalidasi', 'Ditolak'];
        if (!in_array($status, $statusValid)) {
            $this->dispatch('error', message: 'Status tidak valid');
            return;
        }

        // Update status
        $updateData = ['status' => $status];
        
        // Jika status Tervalidasi dan user adalah admin, set validated_by dan validated_at
        if ($status === 'Tervalidasi' && Auth::user()->role === 'admin') {
            $updateData['validated_by'] = Auth::id();
            $updateData['validated_at'] = now();
        }

        $prestasi->update($updateData);
        
        // Dispatch success event dengan nama user
        $this->dispatch('success', message: "Status prestasi '{$prestasi->judul_prestasi}' berhasil diubah menjadi {$status}");
    }

    public function openDetail($id)
    {
        $this->detailPrestasi = Prestasi::find($id);
        if (!$this->detailPrestasi) {
            $this->dispatch('error', message: 'Prestasi tidak ditemukan');
            return;
        }
        $this->showDetailModal = true;
    }

    public function closeDetail()
    {
        $this->showDetailModal = false;
        $this->detailPrestasi = null;
    }

    public function deletePrestasi($id)
    {
        if (!Auth::check()) {
            $this->dispatch('error', message: 'Anda harus login terlebih dahulu');
            return;
        }

        $prestasi = Prestasi::find($id);
        if (!$prestasi) {
            $this->dispatch('error', message: 'Prestasi tidak ditemukan');
            return;
        }

        // Simpan judul sebelum delete untuk notifikasi
        $judulPrestasi = $prestasi->judul_prestasi;

        // Delete associated files
        if ($prestasi->sertifikat) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($prestasi->sertifikat);
        }
        if ($prestasi->dok_sertifikat) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($prestasi->dok_sertifikat);
        }
        if ($prestasi->penyerahan_hadiah) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($prestasi->penyerahan_hadiah);
        }
        if ($prestasi->dokumentasi_kegiatan) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($prestasi->dokumentasi_kegiatan);
        }

        // Delete prestasi
        $prestasi->delete();

        $this->dispatch('success', message: "Prestasi '{$judulPrestasi}' berhasil dihapus");
        $this->closeDetail();
    }

    public function openEditModal($id)
    {
        if (!Auth::check()) {
            $this->dispatch('error', message: 'Anda harus login terlebih dahulu');
            return;
        }

        $prestasi = Prestasi::find($id);
        if (!$prestasi) {
            $this->dispatch('error', message: 'Prestasi tidak ditemukan');
            return;
        }

        // Populate form fields
        $this->editPrestasi = $prestasi;
        $this->edit_kategori = $prestasi->kategori;
        $this->edit_nama = $prestasi->nama;
        $this->edit_judul_prestasi = $prestasi->judul_prestasi;
        $this->edit_tingkat = $prestasi->tingkat;
        $this->edit_jurusan = $prestasi->jurusan;
        $this->edit_prodi = $prestasi->prodi;
        $this->edit_tahun = $prestasi->tahun;
        $this->edit_tanggal = $prestasi->tanggal;
        $this->edit_keterangan = $prestasi->keterangan;

        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editPrestasi = null;
        $this->resetEditFields();
    }

    public function resetEditFields()
    {
        $this->edit_kategori = '';
        $this->edit_nama = '';
        $this->edit_judul_prestasi = '';
        $this->edit_tingkat = '';
        $this->edit_jurusan = '';
        $this->edit_prodi = '';
        $this->edit_tahun = '';
        $this->edit_tanggal = '';
        $this->edit_keterangan = '';
    }

    public function saveEdit()
    {
        if (!Auth::check()) {
            $this->dispatch('error', message: 'Anda harus login terlebih dahulu');
            return;
        }

        if (!$this->editPrestasi) {
            $this->dispatch('error', message: 'Data prestasi tidak ditemukan');
            return;
        }

        // Validasi
        $validated = $this->validate([
            'edit_kategori' => 'required|string|max:255',
            'edit_nama' => 'required|string|max:255',
            'edit_judul_prestasi' => 'required|string|max:255',
            'edit_tingkat' => 'required|string|max:255',
            'edit_jurusan' => 'required|string|max:255',
            'edit_prodi' => 'required|string|max:255',
            'edit_tahun' => 'required|string|max:4',
            'edit_tanggal' => 'required|date',
            'edit_keterangan' => 'nullable|string',
        ]);

        // Update data
        $this->editPrestasi->update([
            'kategori' => $this->edit_kategori,
            'nama' => $this->edit_nama,
            'judul_prestasi' => $this->edit_judul_prestasi,
            'tingkat' => $this->edit_tingkat,
            'jurusan' => $this->edit_jurusan,
            'prodi' => $this->edit_prodi,
            'tahun' => $this->edit_tahun,
            'tanggal' => $this->edit_tanggal,
            'keterangan' => $this->edit_keterangan,
        ]);

        $this->dispatch('success', message: 'Data prestasi berhasil diperbarui');
        $this->closeEditModal();
    }

    public function render()
    {

        return view('livewire.lihat-prestasi', [
            'prestasis' => Prestasi::filterTingkat($this->chipTingkat)
                ->when($this->jurusan, fn($q) => $q->where('jurusan', $this->jurusan))
                ->when($this->prodi, fn($q) => $q->where('prodi', $this->prodi))
                ->paginate($this->pageSize),
        ]);
    }
}

