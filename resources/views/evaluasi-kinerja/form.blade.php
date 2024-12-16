<div class="mb-3">
     <label for="catatan" class="form-label">Catatan<sup class="text-danger">*</sup></label>
     <textarea name="catatan" id="catatan" rows="2" class="form-control" required>{{ $evaluasi->catatan ?? ''}}</textarea>
</div>
<div class="mb-3">
     <label for="keterangan" class="form-label">Keterangan<sup class="text-danger">*</sup></label>
     <textarea name="keterangan" id="keterangan" rows="3" class="form-control" required>{{ $evaluasi->keterangan ?? ''}}</textarea>
</div>
<div class="mb-3">
     <label for="nilai" class="form-label">Nilai<sup class="text-danger">* 1-100</sup></label>
     <input name="nilai" type="number" id="nilai" class="form-control" value="{{ old('nilai', isset($evaluasi) ? $evaluasi->nilai : '') }}" required min="1" max="100" oninput="this.value = this.value.replace(/^0+/, '')">
</div>
<div class="mb-3">
     <label for="reviewed_by" class="form-label">Reviewer By<sup class="text-danger">*</sup></label>
     <div class="form-control">{{ auth()->user()->name }}</div>
</div>
<hr>
<div class="d-flex">
     <button type="submit" class="btn btn-primary mr-2">Simpan</button>
     <a href="/evaluasi-kinerja" class="btn btn-danger">Kembali</a>
</div>