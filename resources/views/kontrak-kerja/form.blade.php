<div class="mb-3">
     <label for="user_id" class="form-label">Nama<sup class="text-danger">*</sup></label>
     <select name="user_id" id="user_id" class="form-control select2" required>
          <option value="" disabled {{ old('user_id', isset($kk) ? $kk->user_id : '') === '' ? 'selected' : '' }}>Pilih kandidat</option>
          @foreach ($user as $user)
               <option value="{{ $user->id }}" {{ old('user_id', isset($kk) ? $kk->user_id : '') == $user->id ? 'selected' : '' }}>{{ $user->name }} - {{ $user->email }} - {{ $user->datapribadi->nik }}</option>
          @endforeach
     </select>
</div>
<div class="mb-3">
     <label for="posisi" class="form-label">Posisi<sup class="text-danger">*</sup></label>
     <input type="text" name="posisi" id="posisi" class="form-control" required>
</div>
<div class="mb-3">
     <label for="jabatan" class="form-label">Jabatan<sup class="text-danger">*</sup></label>
     <input type="text" name="jabatan" id="jabatan" class="form-control" required>
</div>
<div class="mb-3">
     <label for="departemen" class="form-label">Departemen<sup class="text-danger">*</sup></label>
     <input type="text" name="departemen" id="departemen" class="form-control" required>
</div>
<div class="d-flex mb-3">
     <div class="tgl-mulai mr-5">
          <label for="tanggal_mulai_kerja" class="form-label">Tanggal Mulai Kerja</label>
          <input type="date" name="tanggal_mulai_kerja" id="tanggal_mulai_kerja" class="form-control" required>
     </div>
     <div class="tgl-selesai">
          <label for="tanggal_selesai_kerja" class="form-label">Tanggal Selesai Kerja</label>
          <input type="date" name="tanggal_selesai_kerja" id="tanggal_selesai_kerja" class="form-control" required>
     </div>
</div>
<div class="mb-3">
     <label for="gaji" class="form-label">Gaji</label>
     <input type="number" name="gaji" id="gaji" class="form-control" required>
</div>
<div class="mb-3">
     <label for="tunjangan" class="form-label">Tunjangan</label>
     <input type="number" name="tunjangan" id="tunjangan" class="form-control" required>
</div>
<div class="mb-3">
     <label for="file_kontrak_kerja" class="form-label">File Kontrak Kerja<sup class="text-danger"> pdf</sup>
          @if(!empty($kk->file_kontrak_kerja)) 
               <a href="{{ asset('storage/' . $kk->file_kontrak_kerja) }}" target="_blank" class="text-primary">Lihat File</a>
          @endif
     </label>
     <input type="file" class="form-control" id="file_kontrak_kerja" name="file_kontrak_kerja">
</div>
<hr>
<div class="d-flex">
     <button type="submit" class="btn btn-primary mr-2">Simpan</button>
     <a href="/kontrak-kerja" class="btn btn-danger">Kembali</a>
</div>
