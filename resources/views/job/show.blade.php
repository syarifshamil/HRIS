@extends('layouts.app2')
@section('title', 'Show Job')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">DETAIL JOB</h3>
          </div>
          <div class="card-body">
               <h4>{{ $job->jabatan ." - ". $job->departemen ." - ". $job->status}}</h4>
               <p>{{ $job->keterangan }}</p>
          </div>
          <div class="card-footer">
               <a href="/job" class="btn btn-danger">Kembali</a>
          </div>
     </div>
</div>
@endsection
