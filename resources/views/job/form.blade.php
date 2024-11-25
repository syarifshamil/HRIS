<div class="mb-3">
     <label for="jabatan" class="form-label">Jabatan</label>
     <input type="text" name="jabatan" class="form-control" id="jabatan" value="{{ old('jabatan', isset($job) ? $job->jabatan : '') }}" required>
</div>
<div class="mb-3">
     <label for="departemen" class="form-label">Departemen</label>
     <input type="text" name="departemen" class="form-control" id="departemen" value="{{ old('departemen', isset($job) ? $job->departemen : '') }}" required>
</div>
<div class="mb-3">
     <label for="keterangan" class="form-label">keterangan</label>
     <textarea name="keterangan" class="form-control" id="keterangan" rows="10" required>{{ old('keterangan', isset($job) ? $job->keterangan : '') }}</textarea>
</div>
<div class="mb-3">
     <label for="status" class="form-label">Status</label>
     <select name="status" id="status" class="form-control" required>
          <option value="" disabled {{ old('status', isset($job) ? $job->status : '') === '' ? 'selected' : '' }}>Pilih status</option>
          <option value="1" {{ old('status', isset($job) ? $job->status : '') == '1' ? 'selected' : '' }}>Aktif</option>
          <option value="0" {{ old('status', isset($job) ? $job->status : '') == '0' ? 'selected' : '' }}>Non Aktif</option>
     </select>
</div>

<div class="">
     <button type="submit" class="btn btn-primary">Simpan</button>
     <a href="/job" class="btn btn-danger">Kembali</a>
</div>