@extends('layouts.app2')
@section('title', 'Show Kontrak Kerja')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">DETAIL KONTRAK KERJA</h3>
          </div>
          <div class="card-body">
               <p>File Kontrak Kerja : 
                    @if (!empty($kk->file_kontrak_kerja) && Storage::exists('public/' . $kk->file_kontrak_kerja))
                         <a href="{{ asset('storage/' . $kk->file_kontrak_kerja) }}" target="_blank">{{ $kk->file_kontrak_kerja }}</a>
                    @else
                         <span>No File</span>
                    @endif
               </p>
               <div class="row">
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Nama</td>
                                        <td width="2">:</td>
                                        <td>{{ $kk->user->name }}</td>
                                   </tr>
                                   <tr>
                                        <td>NIK</td>
                                        <td width="2">:</td>
                                        <td>{{ $kk->user->datapribadi->nik }}</td>
                                   </tr>
                                   <tr>
                                        <td>Email</td>
                                        <td>:</td>
                                        <td>{{ $kk->user->email }}</td>
                                   </tr>
                                   <tr>
                                        <td>Telepon</td>
                                        <td>:</td>
                                        <td>{{ $kk->user->datapribadi->telepon }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tempat Lahir</td>
                                        <td>:</td>
                                        <td>{{ $kk->user->datapribadi->tempat_lahir }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tanggal Lahir</td>
                                        <td>:</td>
                                        <td>{{ \Carbon\Carbon::parse($kk->user->datapribadi->tanggal_lahir)->format('d F Y') }}</td>
                                   </tr>
                                   <tr>
                                        <td>Gender</td>
                                        <td>:</td>
                                        <td>{{ $kk->user->datapribadi->gender }}</td>
                                   </tr>
                                   <tr>
                                        <td>Alamat</td>
                                        <td>:</td>
                                        <td>{{ $kk->user->datapribadi->alamat }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Posisi</td>
                                        <td width="2">:</td>
                                        <td>{{ $kk->posisi }}</td>
                                   </tr>
                                   <tr>
                                        <td>Jabatan</td>
                                        <td>:</td>
                                        <td>{{ $kk->jabatan }}</td>
                                   </tr>
                                   <tr>
                                        <td>Departemen</td>
                                        <td>:</td>
                                        <td>{{ $kk->departemen }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tanggal Mulai Kerja</td>
                                        <td>:</td>
                                        <td>{{ \Carbon\Carbon::parse($kk->tanggal_mulai_kerja)->format('d F Y') }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tanggal Selesai Kerja</td>
                                        <td>:</td>
                                        <td>{{ \Carbon\Carbon::parse($kk->tanggal_selesai_kerja)->format('d F Y') }}</td>
                                   </tr>
                                   <tr>
                                        <td>Gaji</td>
                                        <td>:</td>
                                        <td>Rp {{ number_format($kk->gaji,0,',','.') ?? 0 }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tunjangan</td>
                                        <td>:</td>
                                        <td>Rp {{ number_format($kk->tunjangan,0,',','.') ?? 0 }}</td>
                                   </tr>
                                   <tr>
                                        <td>Status</td>
                                        <td>:</td>
                                        <td>{{ $kk->status }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
               </div>

               <hr>
               <div class="d-flex">
                    <a href="/kontrak-kerja" class="btn btn-danger mr-2">Kembali</a>
                    <a href="{{ route('kontrak-kerja.edit', $kk->id) }}" class="btn btn-warning">Edit</a>
               </div>
          </div>
     </div>
</div>
@endsection
