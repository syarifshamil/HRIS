<div class="mb-3">
     <label for="user_id" class="form-label">Nama<sup class="text-danger">*</sup></label>
     <select name="user_id" id="user_id" class="form-control select2" required>
          <option value="" disabled {{ old('user_id', isset($kk) ? $kk->user_id : '') === '' ? 'selected' : '' }}>Pilih kandidat</option>
          @foreach ($lamaran as $l)
               <option value="{{ $l->user->id }}" {{ old('user_id', isset($kk) ? $kk->user_id : '') == $l->user->id ? 'selected' : '' }}>{{ $l->user->name }} - {{ $l->user->email }} - {{ $l->user->datapribadi->nik }}</option>
          @endforeach
     </select>
</div>
<div class="mb-3">
     <label for="posisi" class="form-label">Posisi<sup class="text-danger">*</sup></label>
     <select name="posisi" id="posisi" class="form-control select2" required>
          <option value="" disabled {{ old('posisi', isset($kk) ? $kk->posisi : '') === '' ? 'selected' : '' }}>Pilih posisi</option>
          @foreach ($lamaran as $l)
               <option value="{{ $l->job->posisi }}" {{ old('posisi', isset($kk) ? $kk->posisi : '') == $l->job->posisi ? 'selected' : '' }}>{{ $l->job->posisi }}</option>
          @endforeach
     </select>
</div>
<div class="mb-3">
     <label for="jabatan" class="form-label">Jabatan<sup class="text-danger">*</sup></label>
     <select name="jabatan" id="jabatan" class="form-control select2" required>
          <option value="" disabled {{ old('jabatan', isset($kk) ? $kk->jabatan : '') === '' ? 'selected' : '' }}>Pilih jabatan</option>
          @foreach ($lamaran as $l)
               <option value="{{ $l->job->jabatan }}" {{ old('jabatan', isset($kk) ? $kk->jabatan : '') == $l->job->jabatan ? 'selected' : '' }}>{{ $l->job->jabatan }}</option>
          @endforeach
     </select>
</div>
<div class="mb-3">
     <label for="departemen" class="form-label">Departemen<sup class="text-danger">*</sup></label>
     <select name="departemen" id="departemen" class="form-control select2" required>
          <option value="" disabled {{ old('departemen', isset($kk) ? $kk->departemen : '') === '' ? 'selected' : '' }}>Pilih departemen</option>
          @foreach ($lamaran as $l)
               <option value="{{ $l->job->departemen }}" {{ old('departemen', isset($kk) ? $kk->departemen : '') == $l->job->departemen ? 'selected' : '' }}>{{ $l->job->departemen }}</option>
          @endforeach
     </select>
</div>
<div class="d-flex mb-3">
     <div class="tgl-mulai mr-5">
          <label for="tanggal_mulai_kerja" class="form-label">Tanggal Mulai Kerja</label>
          <input type="date" name="tanggal_mulai_kerja" id="tanggal_mulai_kerja" class="form-control" value="{{ old('tanggal_mulai_kerja', isset($kk) ? $kk->tanggal_mulai_kerja : '') }}" required>
     </div>
     <div class="tgl-selesai">
          <label for="tanggal_selesai_kerja" class="form-label">Tanggal Selesai Kerja</label>
          <input type="date" name="tanggal_selesai_kerja" id="tanggal_selesai_kerja" class="form-control" value="{{ old('tanggal_selesai_kerja', isset($kk) ? $kk->tanggal_selesai_kerja : '') }}" required>
     </div>
</div>
<div class="mb-3">
     <label for="gaji" class="form-label">Gaji</label>
     <input type="number" name="gaji" id="gaji" class="form-control" value="{{ old('gaji', isset($kk) ? $kk->gaji : '') }}" required>
</div>
<div class="mb-3">
     <label for="tunjangan" class="form-label">Tunjangan</label>
     <input type="number" name="tunjangan" id="tunjangan" class="form-control" value="{{ old('tunjangan', isset($kk) ? $kk->tunjangan : '') }}" required>
</div>
<div class="mb-3">
     <label for="file_kontrak_kerja" class="form-label">File Kontrak Kerja<sup class="text-danger"> pdf</sup>
          @if(!empty($kk->file_kontrak_kerja)) 
               <a href="{{ asset('storage/' . $kk->file_kontrak_kerja) }}" target="_blank" class="text-primary">Lihat File</a>
          @endif
     </label>
     <input type="file" class="form-control" id="file_kontrak_kerja" name="file_kontrak_kerja">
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
