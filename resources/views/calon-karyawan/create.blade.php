@extends('layouts.app3')
@section('title', 'Create Calon Karyawan')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="mb-0">CREATE CALON KARYAWAN</h3>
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
          <form action="{{ route('calon-karyawan.store') }}" method="POST">
               @csrf
               @include('calon-karyawan.form')
          </form>
     </div>
</div>
@endsection