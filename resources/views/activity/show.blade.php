@extends('layouts.app2')
@section('title', 'Show Activity')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">SHOW ACTIVITY</h3>
          </div>
          <div class="card-body">
               <div class="row">
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Nama Karyawan</td>
                                        <td width="2">:</td>
                                        <td>{{ $activity->user->name }}</td>
                                   </tr>
                                   <tr>
                                        <td>tanggal</td>
                                        <td>:</td>
                                        <td>{{ $activity->tanggal }}</td>
                                   </tr>
                                   <tr>
                                        <td>Waktu Mulai</td>
                                        <td>:</td>
                                        <td>{{ $activity->waktu_mulai }}</td>
                                   </tr>
                                   <tr>
                                        <td>Waktu Selesai</td>
                                        <td>:</td>
                                        <td>{{ $activity->waktu_selesai }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Aktivitas</td>
                                        <td width="2">:</td>
                                        <td>{{ $activity->aktivitas }}</td>
                                   </tr>
                                   <tr>
                                        <td>status</td>
                                        <td>:</td>
                                        <td>{{ $activity->status }}</td>
                                   </tr>
                                   <tr>
                                        <td>Keterangan</td>
                                        <td>:</td>
                                        <td>{{ $activity->keterangan }}</td>
                                   </tr>
                                   <tr>
                                        <td>Approved By</td>
                                        <td>:</td>
                                        <td>{{ $activity->approvedby->name ?? '-' }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
               </div>
               <hr>
               <div class="d-flex">
                    <a href="/activity" class="btn btn-danger mr-2">Kembali</a>
                    <a href="{{ route('activity.edit', $activity->id) }}" class="btn btn-warning">Edit</a>
               </div>
          </div>
     </div>
</div>
@endsection