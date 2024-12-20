<div class="mb-3">
     <label for="name" class="form-label">Nama Lengkap<sup class="text-danger">*</sup></label>
     <input type="text" name="name" class="form-control" id="name" value="{{ old('name', isset($karyawan) ? $karyawan->name : '') }}" required>
</div>
<div class="mb-3">
     <label for="role" class="form-label">Role<sup class="text-danger">*</sup></label>
     <select name="role" id="role" class="form-control" required>
          <option value="" disabled selected>Pilih role</option>
          <option value="HRD" {{ old('role', isset($karyawan) ? $karyawan->role : '') == 'HRD' ? 'selected' : '' }}>HRD</option>
          <option value="Manager Divisi" {{ old('role', isset($karyawan) ? $karyawan->role : '') == 'Manager Divisi' ? 'selected' : '' }}>Manager Divisi</option>
          <option value="Karyawan" {{ old('role', isset($karyawan) ? $karyawan->role : '') == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
     </select>
</div>
<div class="mb-3">
     <label for="keterangan" class="form-label">Keterangan<sup class="text-danger">*</sup></label>
     <select name="keterangan" id="keterangan" class="form-control" required>
          <option value="" disabled selected>Pilih keterangan</option>
          <option value="Kontrak" {{ old('keterangan', isset($karyawan) ? $karyawan->keterangan : '') == 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
          <option value="Tetap" {{ old('keterangan', isset($karyawan) ? $karyawan->keterangan : '') == 'Tetap' ? 'selected' : '' }}>Tetap</option>
     </select>
</div>
<div class="mb-3">
     <label for="email" class="form-label">Email<sup class="text-danger">*</sup></label>
     <input type="email" name="email" class="form-control" id="email" value="{{ old('email', isset($karyawan) ? $karyawan->email : '') }}" aria-describedby="emailHelp" required>
</div>
@if(Request::is('*/create'))
<div class="mb-3">
     <label for="password" class="form-label">Password<sup class="text-danger">*</sup></label>
     <input type="password" name="password" class="form-control" id="password" required>
</div>
@endif
<div class="mb-3">
     <label for="telepon" class="form-label">Telepon<sup class="text-danger">*</sup></label>
     <input type="number" name="telepon" class="form-control" id="telepon" value="{{ old('telepon', isset($karyawan) ? $karyawan->dataPribadi->telepon : '') }}" required>
</div>
<div class="mb-3">
     <label for="nik" class="form-label">NIK<sup class="text-danger">*</sup></label>
     <input type="number" name="nik" class="form-control" id="nik" value="{{ old('nik', isset($karyawan) ? $karyawan->dataPribadi->nik : '') }}" required>
</div>
<div class="row">
     <div class="col-md-4">
          <div class="mb-3">
               <label for="tempat_lahir" class="form-label">Tempat Lahir<sup class="text-danger">*</sup></label>
               <input type="text" name="tempat_lahir" class="form-control" id="tempat_lahir" value="{{ old('tempat_lahir', isset($karyawan) ? $karyawan->dataPribadi->tempat_lahir : '') }}" required>
          </div>
     </div>
     <div class="col-md-4">
          <div class="mb-3">
               <label for="tanggal_lahir" class="form-label">Tanggal Lahir<sup class="text-danger">*</sup></label>
               <input type="date" name="tanggal_lahir" class="form-control" id="tanggal_lahir" value="{{ old('tanggal_lahir', isset($karyawan) ? $karyawan->dataPribadi->tanggal_lahir : '') }}" required>
          </div>
     </div>
     <div class="col-md-4">
          <div class="mb-3">
               <label for="gender" class="form-label">Gender<sup class="text-danger">*</sup></label>
               <select name="gender" id="gender" class="form-control" required>
                    <option value="" disabled selected>Pilih status</option>
                    <option value="Pria" {{ old('gender', isset($karyawan) ? $karyawan->dataPribadi->gender : '') == 'Pria' ? 'selected' : '' }}>Pria</option>
                    <option value="Wanita" {{ old('gender', isset($karyawan) ? $karyawan->dataPribadi->gender : '') == 'Wanita' ? 'selected' : '' }}>Wanita</option>
                    <option value="Lainnya" {{ old('gender', isset($karyawan) ? $karyawan->dataPribadi->gender : '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
               </select>
          </div>
     </div>
</div>
<div class="mb-3">
     <label for="alamat" class="form-label">Alamat Lengkap<sup class="text-danger">*</sup></label>
     <textarea name="alamat" id="alamat" class="form-control" rows="3" required>{{ old('alamat', isset($karyawan) ? $karyawan->dataPribadi->alamat : '') }}</textarea>
</div>
<hr>
<div class="d-flex">
     <button type="submit" class="btn btn-primary mr-2">Simpan</button>
     <a href="/karyawan" class="btn btn-danger">Kembali</a>
</div>