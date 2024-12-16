@extends('layouts.app2')
@section('title', 'Edit lamaran')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">EDIT LAMARAN</h3>
          </div>
          <div class="card-body">
               <form action="{{ route('lamaran.update', $lamaran->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('lamaran.form')
               </form>
          </div>
     </div>
</div>
@endsection