@extends('layouts.app2')
@section('title', 'Show Job')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">DETAIL JOB</h3>
          </div>
          <div class="card-body">
               <div class="d-flex">
                    <h4 class="m-0 mr-2">{{ $job->level . ' ' . $job->posisi . ' - ' . $job->jenis }}</h4>
                    <p class="badge {{ $job->status ? 'badge-success' : 'badge-danger' }} badge-xs">
                         {{ $job->status ? 'Aktif' : 'Nonaktif' }}
                    </p>
               </div>
               
               <h6>{{ $job->salary_range }}</h6>
               <p>Berlaku sampai: {{ $job->expired_date }}</p>
               <hr>
               <p>{{ $job->keterangan }}</p>
               <hr>
               <div class="d-flex">
                    <a href="/job" class="btn btn-danger mr-2">Kembali</a>
                    <a href="{{ route('job.edit', $job->id) }}" class="btn btn-warning">Edit</a>
               </div>
          </div>
     </div>
</div>
@endsection
