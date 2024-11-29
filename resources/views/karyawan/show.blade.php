@extends('layouts.app2')
@section('title', 'Show Karyawan')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">DETAIL KARYAWAN</h3>
          </div>
          <div class="card-body">
               <p>Nama : {{ $karyawan->name }}</p>
               <p>Email : {{ $karyawan->email }}</p>
               <p>Role : {{ $karyawan->role }}</p>
               <p>Status : {{ $karyawan->status }}</p>
               <p>Telepon : {{ $karyawan->datapribadi->telepon }}</p>
               <p>NIK : {{ $karyawan->datapribadi->nik }}</p>
          </div>
     </div>
</div>
@endsection
