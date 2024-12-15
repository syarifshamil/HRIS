<div class="mb-3">
     <label for="catatan" class="form-label">Catatan<sup class="text-danger">*</sup></label>
     <textarea name="catatan" id="catatan" rows="2" class="form-control" required>{{ $evaluasi->catatan ?? ''}}</textarea>
</div>
<div class="mb-3">
     <label for="keterangan" class="form-label">Keterangan<sup class="text-danger">*</sup></label>
     <textarea name="keterangan" id="keterangan" rows="2" class="form-control" required>{{ $evaluasi->keterangan ?? ''}}</textarea>
</div>
<div class="mb-3">
     <label for="nilai_activity" class="form-label">Nilai Activity<sup class="text-danger">* 1-100</sup></label>
     <input name="nilai_activity" type="number" id="nilai_activity" class="form-control" value="{{ old('nilai_activity', isset($evaluasi) ? $evaluasi->nilai_activity : '') }}" required min="1" max="100" oninput="this.value = this.value.replace(/^0+/, '')">
</div>
<div class="mb-3">
     <label for="reviewed_by" class="form-label">Reviewer By<sup class="text-danger">*</sup></label>
     <select name="reviewed_by" id="reviewed_by" class="form-control select2" required>
          <option value="" disabled {{ old('reviewed_by', $evaluasi->reviewed_by ?? '') == '' ? 'selected' : '' }}>Pilih approver</option>
          @foreach ($reviewedby as $reviewer)
               <option value="{{ $reviewer->id }}" {{ old('reviewed_by', $evaluasi->reviewed_by ?? '') == $reviewer->id ? 'selected' : '' }}>
                    {{ $reviewer->name }} - {{ $reviewer->role }}
               </option>
          @endforeach
     </select>
</div>
<hr>
<div class="d-flex">
     <button type="submit" class="btn btn-primary mr-2">Simpan</button>
     <a href="/evaluasi-kinerja" class="btn btn-danger">Kembali</a>
</div>