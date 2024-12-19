@extends('layouts.app3')
@section('title', 'Show Activity')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="m-0 pt-2">SHOW ACTIVITY</h3>
     </div>
     <div class="card-body">
          <div class="row">
               <div class="col-md-6">
                    <div class="table-responsive">
                         <table class="table">
                              <tr>
                                   <th width="30%">Nama Karyawan</th>
                                   <td width="1%">:</td>
                                   <td width="69%">{{ $activity->user->name }}</td>
                              </tr>
                              <tr>
                                   <th>tanggal</th>
                                   <td>:</td>
                                   <td>{{ $activity->tanggal }}</td>
                              </tr>
                              <tr>
                                   <th>Waktu Mulai</th>
                                   <td>:</td>
                                   <td>{{ $activity->waktu_mulai }}</td>
                              </tr>
                              <tr>
                                   <th>Waktu Selesai</th>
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
                                   <th width="30%">Aktivitas</th>
                                   <td width="1%">:</td>
                                   <td width="69%">{{ $activity->aktivitas }}</td>
                              </tr>
                              <tr>
                                   <th>status</th>
                                   <td>:</td>
                                   <td>{{ $activity->status }}</td>
                              </tr>
                              <tr>
                                   <th>Keterangan</th>
                                   <td>:</td>
                                   <td>{{ $activity->keterangan }}</td>
                              </tr>
                              <tr>
                                   <th>Approved By</th>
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
@endsection