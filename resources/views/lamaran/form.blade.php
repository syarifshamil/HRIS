<div class="mb-3">
     <label for="user_id" class="form-label">Pelamar<sup class="text-danger">*</sup></label>
     <select name="user_id" id="user_id" class="form-control" required>
          <option value="" disabled {{ old('user_id', isset($lamaran) ? $lamaran->user_id : '') === '' ? 'selected' : '' }}>Pilih user_id</option>
          @foreach ($user as $u)
               <option value="{{ $u->id }}" {{ old('user_id', isset($lamaran) ? $lamaran->user_id : '') == $u->id ? 'selected' : '' }}>{{ $u->name }} {{ $u->dataPribadi->telepon }}</option>
          @endforeach
     </select>
</div>