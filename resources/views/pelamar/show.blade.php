@extends('layouts.app2')
@section('title', 'Show Pelamar')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">DETAIL PELAMAR</h3>
          </div>
          <div class="card-body">
               <div class="row">
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Nama</td>
                                        <td width="2">:</td>
                                        <td>{{ $pelamar->name }}</td>
                                   </tr>
                                   <tr>
                                        <td>Role</td>
                                        <td>:</td>
                                        <td>{{ $pelamar->role }}</td>
                                   </tr>
                                   <tr>
                                        <td>Email</td>
                                        <td>:</td>
                                        <td>{{ $pelamar->email }}</td>
                                   </tr>
                                   <tr>
                                        <td>Telepon</td>
                                        <td>:</td>
                                        <td>{{ $pelamar->datapribadi->telepon }}</td>
                                   </tr>
                                   <tr>
                                        <td>NIK</td>
                                        <td>:</td>
                                        <td>{{ $pelamar->datapribadi->nik }}</td>
                                   </tr>
                                   <tr>
                                        <td>No KK</td>
                                        <td>:</td>
                                        <td>{{ $pelamar->datapribadi->no_kk }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table">
                                   <tr>
                                        <td>Tempat Lahir</td>
                                        <td width="2">:</td>
                                        <td>{{ $pelamar->datapribadi->tempat_lahir }}</td>
                                   </tr>
                                   <tr>
                                        <td>Tempat Lahir</td>
                                        <td width="2">:</td>
                                        <td>{{ \Carbon\Carbon::parse($pelamar->datapribadi->tanggal_lahir)->format('d F Y') }}</td>
                                   </tr>
                                   <tr>
                                        <td>Gender</td>
                                        <td>:</td>
                                        <td>{{ $pelamar->datapribadi->gender }}</td>
                                   </tr>
                                   <tr>
                                        <td>Status akun</td>
                                        <td>:</td>
                                        <td><span class="badge {{ $pelamar->status == 1 ? 'badge-success' : 'badge-danger' }}">{{ $pelamar->status == 1 ? 'Aktif' : 'Nonaktif' }}</span></td>
                                   </tr>
                                   <tr>
                                        <td>Alamat</td>
                                        <td>:</td>
                                        <td>{{ $pelamar->datapribadi->alamat }}</td>
                                   </tr>
                              </table>
                         </div>
                    </div>
               </div>

               <hr>

               <div class="row">
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table table-striped">
                                   <tr>
                                        <td>Pas Foto</td>
                                        <td width="2">:</td>
                                        <td>
                                             @if(!empty($pelamar->dataPribadi->scan_pas_foto)) 
                                                  <a href="{{ asset('storage/' . $pelamar->dataPribadi->scan_pas_foto) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>KTP</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($pelamar->dataPribadi->scan_ktp)) 
                                                  <a href="{{ asset('storage/' . $pelamar->dataPribadi->scan_ktp) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>Ijazah</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($pelamar->dataPribadi->scan_ijazah)) 
                                                  <a href="{{ asset('storage/' . $pelamar->dataPribadi->scan_ijazah) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>KK</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($pelamar->dataPribadi->scan_kk)) 
                                                  <a href="{{ asset('storage/' . $pelamar->dataPribadi->scan_kk) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                              </table>
                         </div>
                    </div>
                    <div class="col-md-6">
                         <div class="table-responsive">
                              <table class="table table-striped">
                                   <tr>
                                        <td>CV</td>
                                        <td width="2">:</td>
                                        <td>
                                             @if(!empty($pelamar->dataPribadi->scan_cv)) 
                                                  <a href="{{ asset('storage/' . $pelamar->dataPribadi->scan_cv) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>Portofolio</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($pelamar->dataPribadi->scan_portofolio)) 
                                                  <a href="{{ asset('storage/' . $pelamar->dataPribadi->scan_portofolio) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>Sertifikat</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($pelamar->dataPribadi->scan_sertifikat)) 
                                                  <a href="{{ asset('storage/' . $pelamar->dataPribadi->scan_sertifikat) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                                   <tr>
                                        <td>Lainnya</td>
                                        <td>:</td>
                                        <td>
                                             @if(!empty($pelamar->dataPribadi->scan_lainnya)) 
                                                  <a href="{{ asset('storage/' . $pelamar->dataPribadi->scan_lainnya) }}" target="_blank" class="text-primary">Lihat File</a>
                                                  @else
                                                  <span>-</span>
                                             @endif
                                        </td>
                                   </tr>
                              </table>
                         </div>
                    </div>
               </div>

               <hr>
               <div class="d-flex">
                    <a href="/pelamar" class="btn btn-danger mr-2">Kembali</a>
                    <a href="{{ route('pelamar.edit', $pelamar->id) }}" class="btn btn-warning">Edit</a>
               </div>
          </div>
     </div>
</div>
@endsection
