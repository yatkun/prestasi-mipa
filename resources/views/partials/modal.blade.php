 <!-- Modal Login (Supabase Auth) -->
    <div id="modalLogin" class="modal hidden">
        <div class="modal-card w-full max-w-lg p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold">Login Admin</h3>
                <button class="btn" onclick="closeModal('modalLogin')">✖</button>
            </div>

            <form id="formLogin" class="space-y-3">
                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input name="email" type="email" required class="w-full px-3 py-2 border rounded-xl" placeholder="admin@unsulbar.ac.id">
                </div>
                <div>
                    <label class="text-sm font-medium">Password</label>
                    <input name="password" type="password" required class="w-full px-3 py-2 border rounded-xl" placeholder="••••••••">
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="btn" onclick="closeModal('modalLogin')">Batal</button>
                    <button type="submit" class="btn primary">Masuk</button>
                </div>
            </form>
            <!-- Tidak ada hint password default di sini (sesuai permintaan) -->
        </div>
    </div>

    <!-- Modal Register (Sivitas) -->
    <div id="modalRegister" class="modal hidden">
        <div class="modal-card w-full max-w-lg p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold">Daftar Akun Sivitas</h3>
                <button class="btn" onclick="closeModal('modalRegister')">✖</button>
            </div>
            <form id="formRegister" class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm font-medium">Jenis</label>
                        <select name="jenis" class="w-full px-3 py-2 border rounded-xl">
                            <option>NIM</option>
                            <option>NIDN</option>
                            <option>NIP</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-medium">Nomor (angka)</label>
                        <input name="nomor" required class="w-full px-3 py-2 border rounded-xl" placeholder="contoh: 2201...">
                    </div>
                </div>
                <div>
                    <label class="text-sm font-medium">Nama Lengkap</label>
                    <input name="nama" required class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="text-sm font-medium">Email (opsional)</label>
                    <input name="email" type="email" class="w-full px-3 py-2 border rounded-xl" placeholder="nama@unsulbar.ac.id">
                </div>
                <p class="text-xs text-gray-600">
                    Pendaftaran akan 
                    <b>diverifikasi admin</b>
                     sebelum Anda dapat menambah prestasi.
                </p>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="btn" onclick="closeModal('modalRegister')">Batal</button>
                    <button type="submit" class="btn primary">Kirim Pendaftaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Kelola Pendaftar (Admin) -->
    <div id="modalUsers" class="modal hidden">
        <div class="modal-card w-full max-w-3xl p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold">Kelola Pendaftar</h3>
                <button class="btn" onclick="closeModal('modalUsers')">✖</button>
            </div>
            <div class="flex items-center gap-2 mb-2">
                <select id="fltUserStatus" class="px-3 py-2 border rounded-xl">
                    <option value="pending">Pending</option>
                    <option value="approved">Disetujui</option>
                    <option value="rejected">Ditolak</option>
                    <option value="">Semua</option>
                </select>
                <input id="searchUsers" type="search" placeholder="Cari nama/nomor..." class="px-3 py-2 border rounded-xl">
            </div>
            <div class="table-wrap">
                <table class="table w-full text-sm">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Nomor</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyUsers"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Prestasi -->
    <div id="modalForm" class="modal hidden">
        <div class="modal-card w-full max-w-2xl p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 id="modalTitle" class="text-lg font-semibold">Tambah Prestasi</h3>
                <button class="btn" onclick="closeModal('modalForm')">✖</button>
            </div>
            <form id="formPrestasi" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="text-sm font-medium">
                        Kategori 
                        <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori" required class="w-full px-3 py-2 border rounded-xl">
                        <option value="">- pilih -</option>
                        <option>Mahasiswa</option>
                        <option>Dosen</option>
                        <option>Tenaga Kependidikan</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium">
                        Nama 
                        <span class="text-red-500">*</span>
                    </label>
                    <input name="nama" required class="w-full px-3 py-2 border rounded-xl" placeholder="Nama lengkap">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">
                        Prestasi / Kegiatan 
                        <span class="text-red-500">*</span>
                    </label>
                    <input name="judul" required class="w-full px-3 py-2 border rounded-xl" placeholder="Judul prestasi / lomba / publikasi">
                </div>
                <div>
                    <label class="text-sm font-medium">Tingkat</label>
                    <select name="tingkat" class="w-full px-3 py-2 border rounded-xl">
                        <option>Universitas</option>
                        <option>Kabupaten</option>
                        <option>Provinsi</option>
                        <option>Regional</option>
                        <option>Nasional</option>
                        <option>Internasional</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium">Jurusan</label>
                    <select name="jurusan" class="w-full px-3 py-2 border rounded-xl">
                        <option>Matematika</option>
                        <option>Bioteknologi</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium">Program Studi</label>
                    <select name="prodi" class="w-full px-3 py-2 border rounded-xl">
                        <option>Matematika</option>
                        <option>Statistika</option>
                        <option>Aktuaria</option>
                        <option>Bioteknologi</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium">Tahun</label>
                    <input name="tahun" type="number" min="2000" max="2100" value="2025" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div>
                    <label class="text-sm font-medium">Tanggal</label>
                    <input name="tanggal" type="date" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">Link Sertifikat (URL)</label>
                    <input name="linkSertifikat" type="url" placeholder="https://..." class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">Unggah Sertifikat (PDF)</label>
                    <input name="pdfSertifikat" type="file" accept="application/pdf" class="w-full px-3 py-2 border rounded-xl bg-white">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">Foto Penyerahan Hadiah (JPG/PNG)</label>
                    <input name="fotoPenyerahan" type="file" accept="image/*" class="w-full px-3 py-2 border rounded-xl bg-white">
                </div>
                <div>
                    <label class="text-sm font-medium">Status</label>
                    <input name="status" value="Menunggu Validasi" readonly class="w-full px-3 py-2 border rounded-xl bg-gray-100">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full px-3 py-2 border rounded-xl" placeholder="Opsional"></textarea>
                </div>
                <div class="md:col-span-2 flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="btn" onclick="closeModal('modalForm')">Batal</button>
                    <button type="submit" class="btn primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Informasi (Admin only) -->
    <div id="modalInfo" class="modal hidden">
        <div class="modal-card w-full max-w-xl p-4">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-lg font-semibold">Tambah Informasi / Pengumuman</h3>
                <button class="btn" onclick="closeModal('modalInfo')">✖</button>
            </div>
            <form id="formInfo" class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="text-sm font-medium">Tipe</label>
                    <select name="tipe" class="w-full px-3 py-2 border rounded-xl">
                        <option>Informasi</option>
                        <option>Pengumuman</option>
                        <option>Beasiswa</option>
                        <option>Kegiatan</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium">Tanggal</label>
                    <input name="tanggal" type="date" class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">
                        Judul 
                        <span class="text-red-500">*</span>
                    </label>
                    <input name="judul" required class="w-full px-3 py-2 border rounded-xl">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">
                        Isi (ringkas) 
                        <span class="text-red-500">*</span>
                    </label>
                    <textarea name="isi" rows="4" required class="w-full px-3 py-2 border rounded-xl"></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">Tautan (opsional)</label>
                    <input name="link" type="url" class="w-full px-3 py-2 border rounded-xl" placeholder="https://...">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium">Poster/Gambar (opsional)</label>
                    <input name="gambar" type="file" accept="image/*" class="w-full px-3 py-2 border rounded-xl bg-white">
                </div>
                <div class="md:col-span-2 flex items-center justify-end gap-2 pt-2">
                    <button type="button" class="btn" onclick="closeModal('modalInfo')">Batal</button>
                    <button type="submit" class="btn primary">Simpan</button>
                </div>
            </form>
            <p class="text-xs text-gray-600 mt-2">Hanya admin yang dapat menambahkan informasi.</p>
        </div>
    </div>