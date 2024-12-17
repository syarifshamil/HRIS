<div class="mb-3">
     <label for="pihak_pertama" class="form-label">Pihak Pertama<sup class="text-danger">*</sup></label>
     <input type="hidden" name="pihak_pertama" value="{{ auth()->user()->id }}">
     <div class="form-control">{{ auth()->user()->name }} - {{ auth()->user()->role }} - PT Citra Gama Sakti</div>
</div>
<div class="mb-3">
     <label for="pihak_kedua" class="form-label">Pihak Kedua<sup class="text-danger">*</sup></label>
     @if (isset($kk))
          <input type="hidden" name="pihak_kedua" value="{{ old('pihak_kedua', isset($kk) ? $kk->pihak_kedua : '') }}" class="form-control">
          <div class="form-control">{{ $kk->pihakkedua->name .' - '. $kk->pihakkedua->email .' - '. $kk->pihakkedua->datapribadi->telepon }}</div>
     @else
          <select name="pihak_kedua" id="pihak_kedua" class="form-control select2" required>
               <option value="" disabled {{ old('pihak_kedua', isset($kk) ? $kk->pihak_kedua : '') === '' ? 'selected' : '' }}>Pilih kandidat</option>
               @foreach ($kandidat as $k)
                    <option value="{{ $k->id }}" {{ old('pihak_kedua', isset($kk) ? $kk->pihak_kedua : '') == $k->id ? 'selected' : '' }}>{{ $k->name }} - {{ $k->email }} - {{ $k->datapribadi->telepon }}</option>
               @endforeach
          </select>
     @endif
</div>
<div class="mb-3">
     <label for="level" class="form-label">Level<sup class="text-danger">*</sup></label>
     <select name="level" id="level" class="form-control" required>
          <option value="" disabled {{ old('level', isset($kk) ? $kk->level : '') === '' ? 'selected' : '' }}>Pilih level</option>
          <option value="Junior" {{ old('level', isset($kk) ? $kk->level : '') == 'Junior' ? 'selected' : '' }}>Junior</option>
          <option value="Middle" {{ old('level', isset($kk) ? $kk->level : '') == 'Middle' ? 'selected' : '' }}>Middle</option>
          <option value="Senior" {{ old('level', isset($kk) ? $kk->level : '') == 'Senior' ? 'selected' : '' }}>Senior</option>
     </select>
</div>
<div class="mb-3">
     <label for="posisi" class="form-label">Posisi<sup class="text-danger">*</sup></label>
     <input type="text" name="posisi" id="posisi" class="form-control" value="{{ old('posisi', isset($kk) ? $kk->posisi : '') }}" required>
</div>
<div class="mb-3">
     <label for="jenis" class="form-label">Jenis<sup class="text-danger">*</sup></label>
     <select name="jenis" id="jenis" class="form-control" required>
          <option value="" disabled {{ old('jenis', isset($kk) ? $kk->jenis : '') === '' ? 'selected' : '' }}>Pilih jenis</option>
          <option value="Internship Remote" {{ old('jenis', isset($kk) ? $kk->jenis : '') == 'Internship Remote' ? 'selected' : '' }}>Internship Remote</option>
          <option value="Internship Onsite" {{ old('jenis', isset($kk) ? $kk->jenis : '') == 'Internship Onsite' ? 'selected' : '' }}>Internship Onsite</option>
          <option value="Fulltime Remote" {{ old('jenis', isset($kk) ? $kk->jenis : '') == 'Fulltime Remote' ? 'selected' : '' }}>Fulltime Remote</option>
          <option value="Fulltime Onsite" {{ old('jenis', isset($kk) ? $kk->jenis : '') == 'Fulltime Onsite' ? 'selected' : '' }}>Fulltime Onsite</option>
          <option value="Parttime" {{ old('jenis', isset($kk) ? $kk->jenis : '') == 'Parttime' ? 'selected' : '' }}>Parttime</option>
          <option value="Freelance" {{ old('jenis', isset($kk) ? $kk->jenis : '') == 'Freelance' ? 'selected' : '' }}>Freelance</option>
     </select>
</div>
<div class="mb-3">
     <label for="departemen" class="form-label">Departemen</label>
     <input type="text" name="departemen" id="departemen" class="form-control" value="{{ old('departemen', isset($kk) ? $kk->departemen : '') }}">
</div>
<div class="row">
     <div class="col-md-6 mb-3">
          <div class="tgl-mulai">
               <label for="tanggal_mulai_kerja" class="form-label">Tanggal Mulai Kontrak<sup class="text-danger">*</sup></label>
               <input type="date" name="tanggal_mulai_kerja" id="tanggal_mulai_kerja" class="form-control" value="{{ old('tanggal_mulai_kerja', isset($kk) ? $kk->tanggal_mulai_kerja : '') }}" required>
          </div>
     </div>
     <div class="col-md-6">
          <div class="tgl-selesai mb-3">
               <label for="tanggal_selesai_kerja" class="form-label">Tanggal Selesai Kontrak<sup class="text-danger">*</sup></label>
               <input type="date" name="tanggal_selesai_kerja" id="tanggal_selesai_kerja" class="form-control" value="{{ old('tanggal_selesai_kerja', isset($kk) ? $kk->tanggal_selesai_kerja : '') }}" required>
          </div>
     </div>
</div>
<div class="mb-3">
     <label for="gaji" class="form-label">Gaji<sup class="text-danger">* IDR</sup></label>
     <input type="number" name="gaji" id="gaji" class="form-control" value="{{ old('gaji', isset($kk) ? $kk->gaji : '') }}" required min="1" oninput="this.value = this.value ? Math.max(0, this.value) : '';">
</div>
<div class="mb-3">
     <label for="status" class="form-label">status<sup class="text-danger">*</sup></label>
     <select name="status" id="status" class="form-control" required>
          <option value="" disabled selected>Pilih status</option>
          <option value="Aktif" {{ old('status', isset($kk) ? $kk->status : '') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
          <option value="Selesai" {{ old('status', isset($kk) ? $kk->status : '') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
     </select>
</div>
<hr>
<div class="d-flex">
     <button type="submit" class="btn btn-primary mr-2">Simpan</button>
     <a href="/kontrak-kerja" class="btn btn-danger">Kembali</a>
</div>
