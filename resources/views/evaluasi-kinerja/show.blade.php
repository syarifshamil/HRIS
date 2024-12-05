@extends('layouts.app2')
@section('title', 'Show Evaluasi')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">SHOW EVALUASI KINERJA</h3>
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
                                        <td>{{ \Carbon\Carbon::parse($evaluasi->activity->tanggal)->format('d F Y') }}</td>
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
               <div class="table-responsive">
                    <table class="table">
                         <tr>
                              <td width="100">Aktivitas</td>
                              <td width="2">:</td>
                              <td>{{ $evaluasi->activity->aktivitas ?? '-' }}</td>
                         </tr>
                         <tr>
                              <td>keterangan</td>
                              <td>:</td>
                              <td>{{ $evaluasi->activity->keterangan ?? '-' }}</td>
                         </tr>
                    </table>
               </div>

               <h5 class="text-center"><b>REVIEW ACTIVITY</b></h5>
               <div class="row">
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Review</td>
                                        <td width="2">:</td>
                                        <td>{{ $evaluasi->review ?? '-' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Keterangan</td>
                                        <td>:</td>
                                        <td>{{ $evaluasi->keterangan ?? '-' }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Nilai Activity</td>
                                        <td width="2">:</td>
                                        <td>{{ $evaluasi->nilai_activity ?? '-' }} /100</td>
                                   </tr>
                                   <tr>
                                        <td>Reviewer</td>
                                        <td>:</td>
                                        <td>{{ $evaluasi->reviewedby->name ?? '-' }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
               </div>
               <hr>
               <div class="d-flex">
                    <a href="/evaluasi-kinerja" class="btn btn-danger mr-2">Kembali</a>
                    <a href="{{ route('evaluasi-kinerja.edit', $evaluasi->id) }}" class="btn btn-warning">Edit or Review</a>
               </div>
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