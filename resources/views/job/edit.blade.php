@extends('layouts.app2')
@section('title', 'Edit Job')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">EDIT JOB</h3>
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
               <form action="{{ route('job.update', $job->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('job.form')
               </form>
          </div>
     </div>
</div>
@endsection