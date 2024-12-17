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
               <p>Berlaku sampai: {{ $job->expired_date ?? 'N/A'}}</p>
               <hr>
               <p>{{ $job->keterangan }}</p>
               <hr>
               <div class="d-flex">
                    <a href="/job" class="btn btn-danger mr-2">Kembali</a>
                    @if (auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi")
                    <a href="{{ route('job.edit', $job->id) }}" class="btn btn-warning">Edit</a>
                    @else
                         @php
                              $existingApplication = \App\Models\Lamaran::where('user_id', auth()->user()->id)->where('job_id', $job->id)->whereIn('status',['Applied','Processed'])->first();
                         @endphp
                         @if($existingApplication)
                              <button type="button" class="btn btn-secondary" disabled>Already Applied</button>
                         @else
                              <form action="{{ route('lamaran.store') }}" method="POST">
                                   @csrf
                                   <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                   <input type="hidden" name="job_id" value="{{ $job->id }}">
                                   <input type="hidden" name="status" value="Applied">
                                   <button type="submit" class="btn btn-success">Apply Job</button>
                              </form>
                         @endif
                    @endif
               </div>
          </div>
     </div>
</div>
@endsection
