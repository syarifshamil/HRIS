@extends('layouts.app3')
@section('title','Show Hak Akses')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="mb-0 pt-2">SHOW HAK AKSES</h3>
     </div>
     <div class="card-body">
          <div class="table-responsive">
               <table class="table">
                    <tr>
                         <td width="30%">Nama</td>
                         <td width="1%">:</td>
                         <td width="69%%">{{ $user->name }}</td>
                    </tr>
                    <tr>
                         <td>Email</td>
                         <td>:</td>
                         <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                         <td>Role Akses</td>
                         <td>:</td>
                         <td>{{ $user->role }}</td>
                    </tr>
               </table>
          </div>
          <hr>
          <div class="d-flex">
               <a href="{{ route('akses.index') }}" class="btn btn-danger mr-2">Kembali</a>
               <a href="{{ route('akses.edit', $user->id) }}" class="btn btn-warning">Edit Akses</a>
          </div>
     </div>
</div>
@endsection