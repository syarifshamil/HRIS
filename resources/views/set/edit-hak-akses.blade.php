@extends('layouts.app3')
@section('title','Edit Hak Akses')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="mb-0 pt-2">EDIT HAK AKSES</h3>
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
          <form action="{{ route('akses.update', $user->id) }}" method="POST">
               @csrf
               @method('PUT')
               <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" id="name" value="{{ $user->name }}" readonly>
               </div>
               <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" name="email" class="form-control" id="email" value="{{ $user->email }}" readonly>
               </div>
               <div class="mb-3">
                    <label for="role" class="form-label">Akses Role<sup class="text-danger">*</sup></label>
                    <select name="role" id="role" class="form-control" required>
                         <option value="" disabled selected>Pilih role</option>
                         <option value="HRD" {{ old('role', isset($user) ? $user->role : '') == 'HRD' ? 'selected' : '' }}>HRD</option>
                         <option value="Manager Divisi" {{ old('role', isset($user) ? $user->role : '') == 'Manager Divisi' ? 'selected' : '' }}>Manager Divisi</option>
                         <option value="Karyawan" {{ old('role', isset($user) ? $user->role : '') == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                         <option value="Pelamar" {{ old('role', isset($user) ? $user->role : '') == 'Pelamar' ? 'selected' : '' }}>Pelamar</option>
                    </select>
               </div>
               <div class="mb-3">
                    <label for="status" class="form-label">Status<sup class="text-danger">*</sup></label>
                    <select name="status" id="status" class="form-control" required>
                         <option value="" disabled selected>Pilih status</option>
                         <option value="1" {{ old('status', isset($user) ? $user->status : '') == '1' ? 'selected' : '' }}>Aktif</option>
                         <option value="0" {{ old('status', isset($user) ? $user->status : '') == '0' ? 'selected' : '' }}>Non Aktif</option>
                    </select>
               </div>

               <hr>
               <div class="d-flex">
                    <button type="submit" class="btn btn-primary mr-2">Simpan</button>
                    <a href="/setting/hak-akses" class="btn btn-danger">Kembali</a>
               </div>
          </form>
     </div>
</div>
@endsection