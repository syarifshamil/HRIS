@extends('layouts.app3')
@section('title','Perusahaan')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="mb-0 pt-2">PENGATURAN PERUSAHAAN</h3>
     </div>
     <div class="card-body">
          @if($perusahaan)
               <a href="{{ route('perusahaan.form', $perusahaan->id) }}" class="btn btn-primary">
                    <i class="fe fe-edit"></i> Edit Perusahaan
               </a>
          @else
               <a href="{{ route('perusahaan.form') }}" class="btn btn-success">
                    <i class="fe fe-plus"></i> Tambah Perusahaan
               </a>
          @endif
          <hr>
          @include('alert')
          <div class="logo">
               @if($perusahaan && $perusahaan->logo)
                    <img src="{{ asset('storage/' . $perusahaan->logo) }}" alt="Logo Perusahaan">
               @else
                    <span>Logo belum tersedia</span>
               @endif
          </div>
          <div class="table-responsive">
               <table class="table table-striped">
                    <tr>
                         <th width="100">Instansi</th>
                         <td width="2">:</td>
                         <td>{{ $perusahaan->nama ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                         <th>Email</th>
                         <td>:</td>
                         <td>{{ $perusahaan->email ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                         <th>Telepon</th>
                         <td>:</td>
                         <td>{{ $perusahaan->telepon ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                         <th>Website</th>
                         <td>:</td>
                         <td>{{ $perusahaan->website ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                         <th>Alamat</th>
                         <td>:</td>
                         <td>{{ $perusahaan->alamat ?? 'N/A' }}</td>
                    </tr>
               </table>
          </div>
     </div>
</div>
@endsection
@push('css')
<style>
     .logo {
          display: flex;
          justify-content: center;
          align-items: center;
          height: 150px;
          margin-bottom: 25px;
     }

     .logo img {
          width: 150px;
          height: 150px;
          border: 1px solid #000;
          border-radius: 10px;
          padding: 5px;
          background-color: #fff;
     }
</style>
@endpush
