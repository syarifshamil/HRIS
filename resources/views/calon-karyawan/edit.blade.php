@extends('layouts.app3')
@section('title', 'Edit Calon Karyawan')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="mb-0 pt-2">EDIT CALON KARYAWAN</h3>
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
          <form action="{{ route('calon-karyawan.update', $karyawan->id) }}" method="POST">
               @csrf
               @method('PUT')
               @include('calon-karyawan.form')
          </form>
     </div>
</div>
@endsection