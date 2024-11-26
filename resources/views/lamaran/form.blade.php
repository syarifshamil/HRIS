<div class="mb-3">
     <label for="user_id" class="form-label">Pelamar<sup class="text-danger">*</sup></label>
     <select name="user_id" id="user_id" class="form-control" required>
          <option value="" disabled {{ old('user_id', isset($lamaran) ? $lamaran->user_id : '') === '' ? 'selected' : '' }}>Pilih user_id</option>
          @foreach ($user as $u)
               <option value="{{ $u->id }}" {{ old('user_id', isset($lamaran) ? $lamaran->user_id : '') == $u->id ? 'selected' : '' }}>{{ $u->name }} {{ $u->dataPribadi->telepon }}</option>
          @endforeach
     </select>
</div>
<div class="mb-3">
     <label for="job_id" class="form-label">Job<sup class="text-danger">*</sup></label>
     <select name="job_id" id="job_id" class="form-control" required>
          <option value="" disabled {{ old('job_id', isset($lamaran) ? $lamaran->job_id : '') === '' ? 'selected' : '' }}>Pilih job_id</option>
          @foreach ($job as $job)
               <option value="{{ $job->id }}" {{ old('job_id', isset($lamaran) ? $lamaran->job_id : '') == $job->id ? 'selected' : '' }}>{{ $job->posisi }} - {{ $job->jabatan }} - {{ $job->departemen }}</option>
          @endforeach
     </select>
</div>
<div class="mb-3">
     <label for="status" class="form-label">Status<sup class="text-danger">*</sup></label>
     <select name="status" id="status" class="form-control" required>
          <option value="" disabled {{ old('status', isset($lamaran) ? $lamaran->status : '') === '' ? 'selected' : '' }}>Pilih status</option>
          <option value="Applied" {{ old('status', isset($lamaran) ? $lamaran->status : '') == 'Applied' ? 'selected' : '' }}>Applied</option>
          <option value="Processed" {{ old('status', isset($lamaran) ? $lamaran->status : '') == 'Processed' ? 'selected' : '' }}>Processed</option>
          <option value="Rejected" {{ old('status', isset($lamaran) ? $lamaran->status : '') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
          <option value="Approved" {{ old('status', isset($lamaran) ? $lamaran->status : '') == 'Approved' ? 'selected' : '' }}>Approved</option>
     </select>
</div>
<div class="mb-3">
     <label for="keterangan" class="form-label">keterangan<sup class="text-danger">*</sup></label>
     <textarea name="keterangan" class="form-control" id="keterangan" rows="3" required>{{ old('keterangan', isset($lamaran) ? $lamaran->keterangan : '') }}</textarea>
</div>
<hr>
<div class="d-flex">
     <button type="submit" class="btn btn-primary mr-2">Simpan</button>
     <a href="/lamaran" class="btn btn-danger">Kembali</a>
</div>