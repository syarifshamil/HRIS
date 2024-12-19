@extends('layouts.app3')
@section('title', 'Show Kontrak Kerja')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="m-0 pt-2">DETAIL KONTRAK KERJA</h3>
     </div>
     <div class="card-body">
          <div class="row">
               <div class="col-md-6">
                    <p>File Kontrak Kerja : 
                         <a href="{{ url('/file-kontrak/' . $kk->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-danger">Lihat file <i class="fe fe-printer"></i></a>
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
                                   <th width="30%">Nama</th>
                                   <td width="1%">:</td>
                                   <td width="69%">{{ $kk->pihakkedua->name ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>NIK</th>
                                   <td width="2">:</td>
                                   <td>{{ $kk->pihakkedua->datapribadi->nik ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Email</th>
                                   <td>:</td>
                                   <td>{{ $kk->pihakkedua->email ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Telepon</th>
                                   <td>:</td>
                                   <td>{{ $kk->pihakkedua->datapribadi->telepon ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Tempat Lahir</th>
                                   <td>:</td>
                                   <td>{{ $kk->pihakkedua->datapribadi->tempat_lahir ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Tanggal Lahir</th>
                                   <td>:</td>
                                   <td>{{ \Carbon\Carbon::parse($kk->pihakkedua->datapribadi->tanggal_lahir)->format('d F Y') ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Gender</th>
                                   <td>:</td>
                                   <td>{{ $kk->pihakkedua->datapribadi->gender ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Alamat</th>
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
                                   <th width="30%">Level</th>
                                   <td width="1%">:</td>
                                   <td width="69%">{{ $kk->level ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Posisi</th>
                                   <td>:</td>
                                   <td>{{ $kk->posisi ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Jenis</th>
                                   <td>:</td>
                                   <td>{{ $kk->jenis ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Departemen</th>
                                   <td>:</td>
                                   <td>{{ $kk->departemen ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Tanggal Mulai Kerja</th>
                                   <td>:</td>
                                   <td>{{ \Carbon\Carbon::parse($kk->tanggal_mulai_kerja)->format('d F Y') ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Tanggal Selesai Kerja</th>
                                   <td>:</td>
                                   <td>{{ \Carbon\Carbon::parse($kk->tanggal_selesai_kerja)->format('d F Y') ?? 'N/A' }}</td>
                              </tr>
                              <tr>
                                   <th>Gaji</th>
                                   <td>:</td>
                                   <td>Rp {{ number_format($kk->gaji,0,',','.') ?? 0 }}</td>
                              </tr>
                              <tr>
                                   <th>Status</th>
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
@endsection
