@extends('layouts.app2')
@section('title', 'Show lamaran')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">DETAIL LAMARAN</h3>
          </div>
          <div class="card-body">
               <h4>{{ $lamaran->user->name .' - '. $lamaran->user->datapribadi->telepon}} || {{ $lamaran->job->level ." - ". $lamaran->job->posisi ." - ". $lamaran->job->jenis}}</h4>
               <p>{{ $lamaran->job->keterangan }}</p>
               <hr>
               <div class="row">
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table table-striped">
                                   <tr>
                                        <td>Pas Foto</td>
                                        <td width="2">:</td>
                                        <td>
                                             @if(!empty($lamaran->user->dataPribadi->scan_pas_foto)) 
                                                  <a href="{{ asset('storage/' . $lamaran->user->dataPribadi->scan_pas_foto) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>KTP</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($lamaran->user->dataPribadi->scan_ktp)) 
                                                  <a href="{{ asset('storage/' . $lamaran->user->dataPribadi->scan_ktp) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>Ijazah</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($lamaran->user->dataPribadi->scan_ijazah)) 
                                                  <a href="{{ asset('storage/' . $lamaran->user->dataPribadi->scan_ijazah) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>KK</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($lamaran->user->dataPribadi->scan_kk)) 
                                                  <a href="{{ asset('storage/' . $lamaran->user->dataPribadi->scan_kk) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                              </table>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table table-striped">
                                   <tr>
                                        <td>CV</td>
                                        <td width="2">:</td>
                                        <td>
                                             @if(!empty($lamaran->user->dataPribadi->scan_cv)) 
                                                  <a href="{{ asset('storage/' . $lamaran->user->dataPribadi->scan_cv) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>Portofolio</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($lamaran->user->dataPribadi->scan_portofolio)) 
                                                  <a href="{{ asset('storage/' . $lamaran->user->dataPribadi->scan_portofolio) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>Sertifikat</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($lamaran->user->dataPribadi->scan_sertifikat)) 
                                                  <a href="{{ asset('storage/' . $lamaran->user->dataPribadi->scan_sertifikat) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>Lainnya</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($lamaran->user->dataPribadi->scan_lainnya)) 
                                                  <a href="{{ asset('storage/' . $lamaran->user->dataPribadi->scan_lainnya) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                              </table>
                         </div>
                    </div>
               </div>
               
               <hr>

               <div class="">
                    @if ($errors->any())
                         <div class="alert alert-danger">
                              <strong>Oops!</strong><br>
                              <ul>
                                   @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                   @endforeach
                              </ul>
                         </div>
                    @endif
                    <form action="{{ route('lamaran.update', $lamaran->id) }}" method="POST">
                         @csrf
                         @method('PUT')
                         <input type="hidden" name="user_id" class="form-control" id="user_id" value="{{ old('user_id', isset($lamaran) ? $lamaran->user_id : '') }}">
                         <input type="hidden" name="job_id" class="form-control" id="job_id" value="{{ old('job_id', isset($lamaran) ? $lamaran->job_id : '') }}">
                         @if(old('status', isset($lamaran) ? $lamaran->status : '') == 'Approved')
                              <input type="hidden" name="status" value="Approved">
                         @endif
                         <div class="mb-3">
                              <label for="status" class="form-label">Status<sup class="text-danger">*</sup></label>
                              <select name="status" id="status" class="form-control"
                              {{ old('status', isset($lamaran) ? $lamaran->status : '') == 'Approved' ? 'disabled' : 'required' }}
                              @if(!(auth()->check() && (auth()->user()->role === 'HRD' || auth()->user()->role === 'Manager Divisi')))
                                   readonly 
                              @endif >
                                   <option value="" disabled {{ old('status', isset($lamaran) ? $lamaran->status : '') === '' ? 'selected' : '' }}>Pilih status</option>
                                   <option value="Processed" {{ old('status', isset($lamaran) ? $lamaran->status : '') == 'Processed' ? 'selected' : '' }}>Processed</option>
                                   <option value="Rejected" {{ old('status', isset($lamaran) ? $lamaran->status : '') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                   <option value="Approved" {{ old('status', isset($lamaran) ? $lamaran->status : '') == 'Approved' ? 'selected' : '' }}>Approved</option>
                              </select>
                         </div>
                         <div class="mb-3">
                              <label for="keterangan" class="form-label">Keterangan<sup class="text-danger">*</sup></label>
                              <textarea name="keterangan" class="form-control" id="keterangan" rows="3" required 
                                   @if(!(auth()->check() && (auth()->user()->role === 'HRD' || auth()->user()->role === 'Manager Divisi')))
                                   readonly 
                                   @endif>{{ old('keterangan', isset($lamaran) ? $lamaran->keterangan : '') }}</textarea>
                         </div>
                         <hr>
                         <div class="d-flex">
                              @if (auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi")
                              <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                              @endif
                              <a href="/lamaran" class="btn btn-danger">Kembali</a>
                         </div>
                    </form>
               </div>
          </div>
     </div>
</div>
@endsection
