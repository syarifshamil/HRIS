@extends('layouts.app2')
@section('title', 'Data Pribadi')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">DATA PRIBADI</h3>
          </div>
          <div class="card-body">
               @include('alert')
               @if ($errors->any())
               <div class="alert alert-danger">
                    <strong>Whoops!</strong> Ada kesalahan pada inputan Anda.<br><br>
                    <ul>
                         @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                         @endforeach
                    </ul>
               </div>
               @endif
               <form action="{{ route('data-pribadi.update', $user->id) }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                         <label for="name" class="form-label">Nama Lengkap<sup class="text-danger">*</sup></label>
                         <input type="text" name="name" class="form-control" id="name" value="{{ old('name', isset($user) ? $user->name : '') }}" readonly required>
                    </div>
                    <div class="mb-3">
                         <label for="email" class="form-label">Email<sup class="text-danger">*</sup></label>
                         <input type="text" name="email" class="form-control" id="email" value="{{ old('email', isset($user) ? $user->email : '') }}" aria-describedby="emailHelp" required readonly>
                    </div>
                    <div class="mb-3">
                         <label for="telepon" class="form-label">Telepon<sup class="text-danger">*</sup></label>
                         <input type="text" name="telepon" class="form-control" id="telepon" value="{{ old('telepon', isset($user) ? $user->dataPribadi->telepon : '') }}" required>
                    </div>
                    <div class="mb-3">
                         <label for="nik" class="form-label">NIK<sup class="text-danger">*</sup></label>
                         <input type="text" name="nik" class="form-control" id="nik" value="{{ old('nik', isset($user) ? $user->dataPribadi->nik : '') }}" required>
                    </div>
                    <div class="mb-3">
                         <label for="no_kk" class="form-label">Nomor KK</label>
                         <input type="text" name="no_kk" class="form-control" id="no_kk" value="{{ old('no_kk', isset($user) ? $user->dataPribadi->no_kk : '') }}">
                    </div>

                    <div class="row">
                         <div class="col-md-4">
                              <div class="mb-3">
                                   <label for="tempat_lahir" class="form-label">Tempat Lahir<sup class="text-danger">*</sup></label>
                                   <input type="text" name="tempat_lahir" class="form-control" id="tempat_lahir" value="{{ old('tempat_lahir', isset($user) ? $user->dataPribadi->tempat_lahir : '') }}" required>
                              </div>
                         </div>
                         <div class="col-md-4">
                              <div class="mb-3">
                                   <label for="tanggal_lahir" class="form-label">Tanggal Lahir<sup class="text-danger">*</sup></label>
                                   <input type="date" name="tanggal_lahir" class="form-control" id="tanggal_lahir" value="{{ old('tanggal_lahir', isset($user) ? $user->dataPribadi->tanggal_lahir : '') }}" required>
                              </div>
                         </div>
                         <div class="col-md-4">
                              <div class="mb-3">
                                   <label for="gender" class="form-label">Gender<sup class="text-danger">*</sup></label>
                                   <select name="gender" id="gender" class="form-control" required>
                                        <option value="" disabled selected>Pilih status</option>
                                        <option value="Pria" {{ old('gender', isset($user) ? $user->dataPribadi->gender : '') == 'Pria' ? 'selected' : '' }}>Pria</option>
                                        <option value="Wanita" {{ old('gender', isset($user) ? $user->dataPribadi->gender : '') == 'Wanita' ? 'selected' : '' }}>Wanita</option>
                                        <option value="Lainnya" {{ old('gender', isset($user) ? $user->dataPribadi->gender : '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                   </select>
                              </div>
                         </div>
                    </div>

                    <div class="mb-3">
                         <label for="alamat" class="form-label">Alamat Lengkap<sup class="text-danger">*</sup></label>
                         <input type="text" name="alamat" class="form-control" id="alamat" value="{{ old('alamat', isset($user) ? $user->dataPribadi->alamat : '') }}" required>
                    </div>

                    <hr>

                    <div class="row">
                         <div class="col-md-6">
                              <div class="mb-3">
                                   <label for="scan_ktp" class="form-label">Scan KTP<sup class="text-danger">*</sup>
                                        @if(!empty($dataPribadi->scan_ktp)) 
                                             <a href="{{ asset('storage/' . $dataPribadi->scan_ktp) }}" target="_blank" class="text-primary">Lihat File</a>
                                        @endif
                                   </label>
                                   {{-- <input type="file" class="form-control" id="scan_ktp" name="scan_ktp" required> --}}
                                   <input type="file" class="form-control" id="scan_ktp" name="scan_ktp" 
                                        @if(!empty($dataPribadi->scan_ktp)) 
                                             @else required 
                                        @endif >
                              </div>
                              <div class="mb-3">
                                   <label for="scan_kk" class="form-label">Scan Nomor KK
                                        @if(!empty($dataPribadi->scan_kk)) 
                                             <a href="{{ asset('storage/' . $dataPribadi->scan_kk) }}" target="_blank" class="text-primary">Lihat File</a>
                                        @endif
                                   </label>
                                   <input type="file" class="form-control" id="scan_kk" name="scan_kk">
                              </div>
                              <div class="mb-3">
                                   <label for="scan_pas_foto" class="form-label">Scan Pas Foto<sup class="text-danger">*</sup>
                                        @if(!empty($dataPribadi->scan_pas_foto)) 
                                             <a href="{{ asset('storage/' . $dataPribadi->scan_pas_foto) }}" target="_blank" class="text-primary">Lihat File</a>
                                        @endif
                                   </label>
                                   <input type="file" class="form-control" id="scan_pas_foto" name="scan_pas_foto">
                              </div>
                              <div class="mb-3">
                                   <label for="scan_ijazah" class="form-label">Scan Ijazah<sup class="text-danger">*</sup>
                                        @if(!empty($dataPribadi->scan_ijazah)) 
                                             <a href="{{ asset('storage/' . $dataPribadi->scan_ijazah) }}" target="_blank" class="text-primary">Lihat File</a>
                                        @endif
                                   </label>
                                   <input type="file" class="form-control" id="scan_ijazah" name="scan_ijazah">
                              </div>
                         </div>
                         <div class="col-md-6">
                              <div class="mb-3">
                                   <label for="scan_cv" class="form-label">Scan CV<sup class="text-danger">*</sup>
                                        @if(!empty($dataPribadi->scan_cv)) 
                                             <a href="{{ asset('storage/' . $dataPribadi->scan_cv) }}" target="_blank" class="text-primary">Lihat File</a>
                                        @endif
                                   </label>
                                   <input type="file" class="form-control" id="scan_cv" name="scan_cv">
                              </div>
                              <div class="mb-3">
                                   <label for="scan_sertifikat" class="form-label">Scan Sertifikat
                                        @if(!empty($dataPribadi->scan_sertifikat)) 
                                             <a href="{{ asset('storage/' . $dataPribadi->scan_sertifikat) }}" target="_blank" class="text-primary">Lihat File</a>
                                        @endif
                                   </label>
                                   <input type="file" class="form-control" id="scan_sertifikat" name="scan_sertifikat">
                              </div>
                              <div class="mb-3">
                                   <label for="scan_portofolio" class="form-label">Scan Portofolio
                                        @if(!empty($dataPribadi->scan_portofolio)) 
                                             <a href="{{ asset('storage/' . $dataPribadi->scan_portofolio) }}" target="_blank" class="text-primary">Lihat File</a>
                                        @endif
                                   </label>
                                   <input type="file" class="form-control" id="scan_portofolio" name="scan_portofolio">
                              </div>
                              <div class="mb-3">
                                   <label for="lainnya" class="form-label">Dokumen lainnya
                                        @if(!empty($dataPribadi->lainnya)) 
                                             <a href="{{ asset('storage/' . $dataPribadi->lainnya) }}" target="_blank" class="text-primary">Lihat File</a>
                                        @endif
                                   </label>
                                   <input type="file" class="form-control" id="lainnya" name="lainnya">
                              </div>
                         </div>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary">Simpan</button>
               </form>
          </div>
     </div>
</div>
@endsection