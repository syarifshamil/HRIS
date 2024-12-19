<div class="form-group mb-3">
     <label for="user_id" class="form-label">Pelamar<sup class="text-danger">*</sup></label>
     @if (isset($lamaran))
          <input type="hidden" name="user_id" value="{{ old('user_id', isset($lamaran) ? $lamaran->user_id : '') }}" class="form-control">
          <div class="form-control">{{ $lamaran->user->name .' '. $lamaran->user->datapribadi->telepon }}</div>
     @else
          <select name="user_id" id="user_id" class="form-control select2" required>
               <option value="" disabled {{ old('user_id', isset($lamaran) ? $lamaran->user_id : '') === '' ? 'selected' : '' }}>Pilih pelamar</option>
               @foreach ($user as $u)
                    <option value="{{ $u->id }}" {{ old('user_id', isset($lamaran) ? $lamaran->user_id : '') == $u->id ? 'selected' : '' }}>{{ $u->name }} {{ $u->dataPribadi->telepon }}</option>
               @endforeach
          </select>
     @endif
</div>
<div class="form-group mb-3">
     <label for="job_id" class="form-label">Job<sup class="text-danger">*</sup></label>
     @if (isset($lamaran))
          <input type="hidden" name="job_id" value="{{ old('job_id', isset($lamaran) ? $lamaran->job_id : '') }}" class="form-control">
          <div class="form-control">{{ $lamaran->job->level .' - '. $lamaran->job->posisi .' - '. $lamaran->job->jenis }}</div>
     @else
     <select name="job_id" id="job_id" class="form-control select2" required>
          <option value="" disabled {{ old('job_id', isset($lamaran) ? $lamaran->job_id : '') === '' ? 'selected' : '' }}>Pilih job</option>
          @foreach ($job as $job)
               <option value="{{ $job->id }}" {{ old('job_id', isset($lamaran) ? $lamaran->job_id : '') == $job->id ? 'selected' : '' }}>{{ $job->level }} - {{ $job->posisi }} - {{ $job->jenis }}</option>
          @endforeach
     </select>
     @endif
</div>
<div class="form-group mb-3">
     @if (isset($lamaran))
          <label for="status" class="form-label">Status<sup class="text-danger">*</sup></label>
          <select name="status" id="status" class="form-control" required>
               <option value="Applied" disabled {{ old('status', $lamaran->status ?? '') === 'Applied' ? 'selected' : '' }}>Applied</option>
               <option value="Processed" {{ old('status', $lamaran->status ?? '') == 'Processed' ? 'selected' : '' }}>Processed</option>
               <option value="Rejected" {{ old('status', $lamaran->status ?? '') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
               <option value="Approved" {{ old('status', $lamaran->status ?? '') == 'Approved' ? 'selected' : '' }}>Approved</option>
          </select>
     @else
          <input type="hidden" name="status" id="status" class="form-control" value="Applied" readonly>
     @endif
</div>
@if (isset($lamaran))
     <div class="form-group mb-3">
          <label for="keterangan" class="form-label">keterangan<sup class="text-danger">*</sup></label>
          <textarea name="keterangan" class="form-control" id="keterangan" rows="3" required>{{ old('keterangan', isset($lamaran) ? $lamaran->keterangan : '') }}</textarea>
     </div>
@endif
<hr>
<div class="d-flex">
     <button type="submit" class="btn btn-primary mr-2">Simpan</button>
     <a href="/lamaran" class="btn btn-danger">Kembali</a>
</div>