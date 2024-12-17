@extends('layouts.app2')
@section('title','Form PERUSAHAAN')
@section('content')
     <div class="col-12 mb-4">
          <div class="card">
               <div class="card-header">
                    <h3 class="mb-0">FORM PERUSAHAAN</h3>
               </div>
               <div class="card-body">
                    @if ($errors->any())
                         <div class="alert alert-danger">
                              <strong>Oops!</strong> Ada kesalahan pada inputan:<br><br>
                              <ul>
                                   @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                   @endforeach
                              </ul>
                         </div>
                    @endif
                    <form action="{{ $perusahaan ? route('perusahaan.update', $perusahaan->id) : route('perusahaan.store') }}" method="POST" enctype="multipart/form-data">
                         @csrf
                         @if($perusahaan)
                              @method('PUT')
                         @endif
                         <div class="form-group">
                              <label for="nama">Nama Perusahaan</label>
                              <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', isset($perusahaan) ? $perusahaan->nama : '') }}" required>
                         </div>
                         <div class="form-group">
                              <label for="email">Email Perusahaan</label>
                              <input type="email" id="email" name="email" class="form-control" required aria-describedby="emailHelp" value="{{ old('email', isset($perusahaan) ? $perusahaan->email : '') }}">
                         </div>
                         <div class="form-group">
                              <label for="telepon" class="form-label">Telepon Perusahaan</label>
                              <input type="number" name="telepon" id="telepon" class="form-control" value="{{ old('telepon', isset($perusahaan) ? $perusahaan->telepon : '') }}">
                         </div>
                         <div class="form-group">
                              <label for="logo">Logo Perusahaan</label>
                              <input type="file" id="logo" name="logo" class="form-control">
                              @if($perusahaan && $perusahaan->logo)
                                   <label for="logo">Logo sebelumnya:</label>
                                   <img src="{{ asset('storage/' . $perusahaan->logo) }}" id="logo" alt="Logo" style="height: 100px; width:100px; border: 1px solid black; border-radius:10px;" class="mt-2">
                              @endif
                         </div>
                         <div class="form-group">
                              <label for="website">Website Perusahaan</label>
                              <input type="url" id="website" name="website" class="form-control" value="{{ old('website', isset($perusahaan) ? $perusahaan->website : '') }}">
                         </div>
                         <div class="form-group">
                              <label for="alamat" class="form-label">Alamat Lengkap</label>
                              <textarea name="alamat" id="alamat" rows="2" class="form-control">{{ old('alamat', isset($perusahaan) ? $perusahaan->alamat : '') }}</textarea>
                         </div>
          
                         <button type="submit" class="btn btn-primary">
                              {{ $perusahaan ? 'Update' : 'Simpan' }}
                         </button>
                    </form>
               </div>
          </div>
     </div>
@endsection