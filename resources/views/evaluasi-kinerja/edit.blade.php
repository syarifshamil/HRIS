@extends('layouts.app2')
@section('title', 'Review Kinerja')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">EVALUASI KINERJA - Review</h3>
          </div>
          <div class="card-body">
               <h5 class="text-center text-uppercase"><b>ACTIVITY {{ $evaluasi->user->name }} - {{ \Carbon\Carbon::parse($evaluasi->bulan)->format('F Y') }}</b></h5>
               <div class="table-responsive">
                    <table class="table table-striped table-hover" id="table-activity">
                         <thead>
                              <tr>
                                   <th>Tanggal</th>
                                   <th>Aktivitas</th>
                                   <th>Waktu Mulai</th>
                                   <th>Waktu Selesai</th>
                                   <th>Status</th>
                              </tr>
                         </thead>
                         <tbody>
                              @foreach ($activity as $item)
                                   <tr>
                                        <td>{{ $item->tanggal }}</td>
                                        <td>{{ $item->aktivitas }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} WIB</td>
                                        <td>{{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }} WIB</td>
                                        <td>{{ $item->status }}</td>
                                   </tr>
                              @endforeach
                         </tbody>
                    </table>
               </div>
               <hr class="border border-primary border-1 opacity-50">
               <div class="row">
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <th>Nama Karyawan</th>
                                        <td width="2">:</td>
                                        <td>{{ $evaluasi->user->name ?? '-' }}</td>
                                   </tr>
                                   <tr>
                                        <th>Bulan</th>
                                        <td>:</td>
                                        <td>{{ \Carbon\Carbon::parse($evaluasi->bulan)->format('F Y') ?? '-'}}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <th>Role</th>
                                        <td width="2">:</td>
                                        <td>{{ $evaluasi->user->role }}</td>
                                   </tr>
                                   <tr>
                                        <th>Email</th>
                                        <td>:</td>
                                        <td>{{ $evaluasi->user->email }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
               </div>
               <hr class="border border-primary border-1 opacity-50">

               <h5 class="text-center mt-2"><b>REVIEW ACTIVITY</b></h5>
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