@extends('layouts.app2')
@section('title', 'Create Karyawan')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">CREATE KARYAWAN</h3>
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
               <form action="{{ route('karyawan.store') }}" method="POST">
                    @csrf
                    @include('karyawan.form')
               </form>
          </div>
     </div>
</div>
@endsection