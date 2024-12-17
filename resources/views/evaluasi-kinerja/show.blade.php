@extends('layouts.app2')
@section('title', 'Show Evaluasi')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">SHOW EVALUASI KINERJA</h3>
          </div>
          <div class="card-body">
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
               <h5 class="text-center"><b>REVIEW</b></h5>
               <div class="row">
                    <div class="col-md-6">
                         <div class="mb-3">
                              <label for="nilai" class="form-label">Nilai</label>
                              <textarea id="nilai" class="form-control" rows="1" readonly>{{ $evaluasi->nilai ?? '-'}} / 100</textarea>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="mb-3">
                              <label for="reviewedby" class="form-label">Reviewed By</label>
                              <textarea id="reviewedby" class="form-control" rows="1" readonly>{{ $evaluasi->reviewedby->name ?? '-'}}</textarea>
                         </div>
                    </div>
               </div>
               <div class="mb-3">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea id="catatan" class="form-control" rows="2" readonly>{{ $evaluasi->catatan ?? '-'}}</textarea>
               </div>
               <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea id="keterangan" class="form-control" rows="3" readonly>{{ $evaluasi->keterangan ?? '-'}}</textarea>
               </div>
               <hr class="border border-primary border-1 opacity-50">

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

               <hr>
               <div class="d-flex">
                    <a href="/evaluasi-kinerja" class="btn btn-danger mr-2">Kembali</a>
                    @if (auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi")
                    <a href="{{ route('evaluasi-kinerja.edit', $evaluasi->id) }}" class="btn btn-warning">Review</a>
                    @endif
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