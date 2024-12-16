@extends('layouts.app2')
@section('title', 'Edit Pelamar')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">EDIT PELAMAR</h3>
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
               <form action="{{ route('pelamar.update', $pelamar->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('pelamar.form')
               </form>
          </div>
     </div>
</div>
@endsection