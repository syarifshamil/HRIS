@extends('layouts.app2')
@section('title', 'Show Kontrak Kerja')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">DETAIL KONTRAK KERJA</h3>
          </div>
          <div class="card-body">
               <div class="row">
                    <div class="col-md-6">
                         <p>File Kontrak Kerja : 
                              <a href="{{ url('/file-kontrak/' . $kk->id) }}" target="_blank" rel="noopener noreferrer">Lihat file</a>
                         </p>
                    </div>
                    <div class="col-md-6">
                         <p class="text-right">Dibuat pada : {{ \Carbon\Carbon::parse($kk->created_at)->format('d F Y') }}</p>
                    </div>
               </div>
               
               <div class="row">
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Nama</td>
                                        <td width="2">:</td>
                                        <td>{{ $kk->pihakkedua->name ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>NIK</td>
                                        <td width="2">:</td>
                                        <td>{{ $kk->pihakkedua->datapribadi->nik ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Email</td>
                                        <td>:</td>
                                        <td>{{ $kk->pihakkedua->email ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Telepon</td>
                                        <td>:</td>
                                        <td>{{ $kk->pihakkedua->datapribadi->telepon ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tempat Lahir</td>
                                        <td>:</td>
                                        <td>{{ $kk->pihakkedua->datapribadi->tempat_lahir ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tanggal Lahir</td>
                                        <td>:</td>
                                        <td>{{ \Carbon\Carbon::parse($kk->pihakkedua->datapribadi->tanggal_lahir)->format('d F Y') ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Gender</td>
                                        <td>:</td>
                                        <td>{{ $kk->pihakkedua->datapribadi->gender ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Alamat</td>
                                        <td>:</td>
                                        <td>{{ $kk->pihakkedua->datapribadi->alamat ?? 'N/A' }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Level</td>
                                        <td width="2">:</td>
                                        <td>{{ $kk->level ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Posisi</td>
                                        <td>:</td>
                                        <td>{{ $kk->posisi ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Jenis</td>
                                        <td>:</td>
                                        <td>{{ $kk->jenis ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Departemen</td>
                                        <td>:</td>
                                        <td>{{ $kk->departemen ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tanggal Mulai Kerja</td>
                                        <td>:</td>
                                        <td>{{ \Carbon\Carbon::parse($kk->tanggal_mulai_kerja)->format('d F Y') ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tanggal Selesai Kerja</td>
                                        <td>:</td>
                                        <td>{{ \Carbon\Carbon::parse($kk->tanggal_selesai_kerja)->format('d F Y') ?? 'N/A' }}</td>
                                   </tr>
                                   <tr>
                                        <td>Gaji</td>
                                        <td>:</td>
                                        <td>Rp {{ number_format($kk->gaji,0,',','.') ?? 0 }}</td>
                                   </tr>
                                   <tr>
                                        <td>Status</td>
                                        <td>:</td>
                                        <td>{{ $kk->status ?? 'N/A' }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
               </div>

               <hr>
               <div class="d-flex">
                    <a href="/kontrak-kerja" class="btn btn-danger mr-2">Kembali</a>
                    @if (auth()->user()->role === "HRD")
                    <a href="{{ route('kontrak-kerja.edit', $kk->id) }}" class="btn btn-warning">Edit</a>
                    @endif
               </div>
          </div>
     </div>
</div>
@endsection
