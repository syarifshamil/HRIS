@extends('layouts.app2')
@section('title', 'Create Lamaran')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">CREATE LAMARAN</h3>
          </div>
          <div class="card-body">
               <form action="{{ route('lamaran.store') }}" method="POST">
                    @csrf
                    @include('lamaran.form')
               </form>
          </div>
     </div>
</div>
@endsection