<div class="mb-3">
     <label for="level" class="form-label">Level<sup class="text-danger">*</sup></label>
     <select name="level" id="level" class="form-control" required>
          <option value="" disabled {{ old('level', isset($job) ? $job->level : '') === '' ? 'selected' : '' }}>Pilih level</option>
          <option value="Junior" {{ old('level', isset($job) ? $job->level : '') == 'Junior' ? 'selected' : '' }}>Junior</option>
          <option value="Middle" {{ old('level', isset($job) ? $job->level : '') == 'Middle' ? 'selected' : '' }}>Middle</option>
          <option value="Senior" {{ old('level', isset($job) ? $job->level : '') == 'Senior' ? 'selected' : '' }}>Senior</option>
     </select>
</div>
<div class="mb-3">
     <label for="posisi" class="form-label">Posisi<sup class="text-danger">*</sup></label>
     <input type="text" name="posisi" class="form-control" id="posisi" value="{{ old('posisi', isset($job) ? $job->posisi : '') }}" required>
</div>
<div class="mb-3">
     <label for="jenis" class="form-label">Jenis<sup class="text-danger">*</sup></label>
     <select name="jenis" id="jenis" class="form-control" required>
          <option value="" disabled {{ old('jenis', isset($job) ? $job->jenis : '') === '' ? 'selected' : '' }}>Pilih jenis</option>
          <option value="Internship Remote" {{ old('jenis', isset($job) ? $job->jenis : '') == 'Internship Remote' ? 'selected' : '' }}>Internship Remote</option>
          <option value="Internship Onsite" {{ old('jenis', isset($job) ? $job->jenis : '') == 'Internship Onsite' ? 'selected' : '' }}>Internship Onsite</option>
          <option value="Fulltime Remote" {{ old('jenis', isset($job) ? $job->jenis : '') == 'Fulltime Remote' ? 'selected' : '' }}>Fulltime Remote</option>
          <option value="Fulltime Onsite" {{ old('jenis', isset($job) ? $job->jenis : '') == 'Fulltime Onsite' ? 'selected' : '' }}>Fulltime Onsite</option>
          <option value="Parttime" {{ old('jenis', isset($job) ? $job->jenis : '') == 'Parttime' ? 'selected' : '' }}>Part Time</option>
          <option value="Freelance" {{ old('jenis', isset($job) ? $job->jenis : '') == 'Freelance' ? 'selected' : '' }}>Freelance</option>
     </select>
</div>
<div class="mb-3">
     <label for="keterangan" class="form-label">Keterangan<sup class="text-danger">*</sup></label>
     <div id="editorKeterangan" class="form-control" style="height: 200px;">
          {!! old('keterangan', isset($job) ? $job->keterangan : '') !!}
     </div>
     <textarea name="keterangan" class="form-control" id="keterangan" hidden>
          {{ old('keterangan', isset($job) ? $job->keterangan : '') }}
     </textarea>
</div>
<div class="mb-3">
     <label for="salary_range" class="form-label">Salary Range</label>
     <input type="text" name="salary_range" class="form-control" id="salary_range" value="{{ old('salary_range', isset($job) ? $job->salary_range : '') }}">
</div>
<div class="mb-3">
     <label for="expired_date" class="form-label">Berlaku sampai</label>
     <input type="date" name="expired_date" id="expired_date" class="form-control" value="{{ old('expired_date', isset($job) ? $job->expired_date : '') }}">
</div>
<div class="mb-3">
     <label for="status" class="form-label">Status</label>
     <select name="status" id="status" class="form-control">
          <option value="" disabled {{ old('status', isset($job) ? $job->status : '') === '' ? 'selected' : '' }}>Pilih status</option>
          <option value="0" {{ old('status', isset($job) ? $job->status : '') == '0' ? 'selected' : '' }}>Draft</option>
          <option value="1" {{ old('status', isset($job) ? $job->status : '') == '1' ? 'selected' : '' }}>Publish</option>
     </select>
</div>
<hr>
<div class="d-flex">
     <button type="submit" class="btn btn-primary mr-2">Simpan</button>
     <a href="/job" class="btn btn-danger">Kembali</a>
</div>


<script>
     document.addEventListener('DOMContentLoaded', function () {
          var editor = document.getElementById('editorKeterangan');
          var hiddenField = document.getElementById('keterangan');

          if (editor && !editor.hasAttribute('data-quill-initialized')) {
               editor.setAttribute('data-quill-initialized', 'true');
     
               var toolbarOptions = [
                    [{ 'font': [] }],
                    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    ['blockquote', 'code-block'],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    [{ 'script': 'sub' }, { 'script': 'super' }],
                    [{ 'indent': '-1' }, { 'indent': '+1' }],
                    [{ 'direction': 'rtl' }],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    ['clean']
               ];
               
               var quill = new Quill(editor, {
                    modules: {
                         toolbar: toolbarOptions
                    },
                    theme: 'snow'
               });
               
               quill.on('text-change', function () {
                    hiddenField.value = quill.root.innerHTML;
               });
               
               quill.root.innerHTML = hiddenField.value;

               var form = editor.closest('form');
               if (form) {
                    form.addEventListener('submit', function () {
                         hiddenField.value = quill.root.innerHTML;
                    });
               }
          }
     });
</script>