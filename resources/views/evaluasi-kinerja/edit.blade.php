@extends('layouts.app2')
@section('title', 'Review Kinerja')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">EVALUASI KINERJA - Review</h3>
          </div>
          <div class="card-body">
               <h5 class="text-center"><b>ACTIVITY KARYAWAN</b></h5>
               <div class="row">
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Nama Karyawan</td>
                                        <td width="2">:</td>
                                        <td>{{ $evaluasi->activity->user->name }}</td>
                                   </tr>
                                   <tr>
                                        <td>Status Activity</td>
                                        <td>:</td>
                                        <td>{{ $evaluasi->activity->status }}</td>
                                   </tr>
                                   <tr>
                                        <td>Approved By</td>
                                        <td>:</td>
                                        <td>{{ $evaluasi->activity->approvedby->name }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Tanggal</td>
                                        <td width="2">:</td>
                                        <td>{{ $evaluasi->activity->tanggal }}</td>
                                   </tr>
                                   <tr>
                                        <td>Waktu Mulai</td>
                                        <td>:</td>
                                        <td>{{ $evaluasi->activity->waktu_mulai }}</td>
                                   </tr>
                                   <tr>
                                        <td>Waktu Selesai</td>
                                        <td>:</td>
                                        <td>{{ $evaluasi->activity->waktu_selesai }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
               </div>
               <div class="mb-3">
                    <label for="aktivitas" class="form-label">Aktivitas</label>
                    <textarea id="aktivitas" rows="2" class="form-control" readonly>{{ $evaluasi->activity->aktivitas ?? '' }}</textarea>
               </div>
               <div class="mb-3">
                    <label for="keterangan" class="form-label">keterangan</label>
                    <textarea id="keterangan" rows="2" class="form-control" readonly>{{ $evaluasi->activity->keterangan ?? '' }}</textarea>
               </div>

               <h5 class="text-center mt-5"><b>REVIEW ACTIVITY</b></h5>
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
               <form action="{{ route('evaluasi-kinerja.update', $evaluasi->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('evaluasi-kinerja.form')
               </form>
          </div>
     </div>
</div>
@endsection
@push('scripts')
<script>
     $(document).ready(function() {
          $('.select2').select2();
     });
</script>
@endpush