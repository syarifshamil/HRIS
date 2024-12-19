<div class="mb-3">
     <label for="user_id" class="form-label">Nama Karyawan<sup class="text-danger">*</sup></label>
     @if (Route::currentRouteName() == 'activity.create')
          @if(auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi")
               <select name="user_id" id="user_id" class="form-control select2" required>
                    <option value="" selected disabled>Pilih Karyawan</option>
                    @foreach ($user as $u)
                         <option value="{{ $u->id }}">{{ $u->name }} - {{ $u->email }}</option>
                    @endforeach
               </select>
          @else
               <input type="hidden" name="user_id" id="user_id" value="{{ auth()->user()->id }}">
               <div class="form-control">{{ auth()->user()->name }}</div>
          @endif
     @elseif (Route::currentRouteName() == 'activity.edit')
          <div class="form-control">{{ $activity->user->name }}</div>
     @endif
</div>
<div class="mb-3">
     <label for="aktivitas" class="form-label">Aktivitas<sup class="text-danger">*</sup></label>
     <textarea name="aktivitas" class="form-control" id="aktivitas" rows="2" required>{{ old('aktivitas', isset($activity) ? $activity->aktivitas : '') }}</textarea>
</div>
<div class="row">
     <div class="col-md-4 mb-3">
          <label for="tanggal" class="form-label">Tanggal<sup class="text-danger">*</sup></label>
          <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ isset($activity) ? $activity->tanggal : '' }}" required>
     </div>
     <div class="col-md-4 mb-3">
          <label for="waktu_mulai" class="form-label">Waktu Mulai<sup class="text-danger">* WIB</sup></label>
          <input type="time" name="waktu_mulai" id="waktu_mulai" class="form-control" value="{{ isset($activity) ? date('H:i', strtotime($activity->waktu_mulai)) : '' }}" required>
     </div>
     <div class="col-md-4 mb-3">
          <label for="waktu_selesai" class="form-label">Waktu Selesai<sup class="text-danger">* WIB</sup></label>
          <input type="time" name="waktu_selesai" id="waktu_selesai" class="form-control" value="{{ isset($activity) ? date('H:i', strtotime($activity->waktu_selesai)) : '' }}" required>
     </div>
</div>

@if(auth()->user()->role === 'HRD' || auth()->user()->role === 'Manager Divisi')
     <div class="mb-3">
          <label for="status" class="form-label">Status<sup class="text-danger">*</sup></label>
          <select name="status" id="status" class="form-control" required>
               <option value="" disabled {{ old('status', isset($activity) ? $activity->status : '') === '' ? 'selected' : '' }}>Pilih status</option>
               <option value="Processed" {{ old('status', isset($activity) ? $activity->status : '') == 'Processed' ? 'selected' : '' }}>Processed</option>
               <option value="Revisi" {{ old('status', isset($activity) ? $activity->status : '') == 'Revisi' ? 'selected' : '' }}>Revisi</option>
               <option value="Done" {{ old('status', isset($activity) ? $activity->status : '') == 'Done' ? 'selected' : '' }}>Done</option>
          </select>
     </div>
     <div class="mb-3">
          <label for="keterangan" class="form-label">keterangan</label>
          <textarea name="keterangan" class="form-control" id="keterangan" rows="2">{{ old('keterangan', isset($activity) ? $activity->keterangan : '') }}</textarea>
     </div>
     <div class="mb-3">
          <label for="approved_by" class="form-label">Approved By</label>
          <input type="hidden" name="approved_by" id="approved_by" value="{{ auth()->user()->id }}">
          <div class="form-control">{{ auth()->user()->name }}</div>
     </div>
@endif
<hr>
<div class="d-flex">
     <button type="submit" class="btn btn-primary mr-2">Simpan</button>
     <a href="/activity" class="btn btn-danger">Kembali</a>
</div>