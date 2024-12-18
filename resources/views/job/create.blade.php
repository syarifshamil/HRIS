@extends('layouts.app2')
@section('title', 'Create Job')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">CREATE JOB</h3>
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
               @if (auth()->user()->role === "HRD")
                    <form action="{{ route('job.store') }}" method="POST">
                         @csrf
                         @include('job.form')
                    </form>
               @else
                    <div class="text-danger text-center">
                         <h3>Ga Sopan akses ranahnya HRD</h3>
                         <h5>Harap hubungi HRD untuk membuat job baru.</h5>
                    </div>
               @endif
          </div>
     </div>
</div>
@endsection