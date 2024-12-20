@extends('layouts.app3')
@section('title', 'Show Calon Karyawan')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="m-0 pt-2">DETAIL CALON KARYAWAN</h3>
     </div>
     <div class="card-body">
          <h5 class="text-center mt-2"><b>BIODATA</b></h5>
          <div class="row">
               <div class="col-md-6">
                    <div class="table-responsive">
                         <table class="table">
                              <tr>
                                   <th width="30%">Nama</th>
                                   <td width="1%">:</td>
                                   <td width="69%">{{ $karyawan->name }}</td>
                              </tr>
                              <tr>
                                   <th>Role</th>
                                   <td>:</td>
                                   <td>{{ $karyawan->role }}</td>
                              </tr>
                              <tr>
                                   <th>Email</th>
                                   <td>:</td>
                                   <td>{{ $karyawan->email }}</td>
                              </tr>
                              <tr>
                                   <th>Telepon</th>
                                   <td>:</td>
                                   <td>{{ $karyawan->datapribadi->telepon }}</td>
                              </tr>
                              <tr>
                                   <th>NIK</th>
                                   <td>:</td>
                                   <td>{{ $karyawan->datapribadi->nik }}</td>
                              </tr>
                         </table>
                    </div>
               </div>
               <div class="col-md-6">
                    <div class="table-responsive">
                         <table class="table">
                              <tr>
                                   <th width="30%">Tempat Lahir</th>
                                   <td width="1%">:</td>
                                   <td width="69%">{{ $karyawan->datapribadi->tempat_lahir }}</td>
                              </tr>
                              <tr>
                                   <th>Tanggal Lahir</th>
                                   <td width="2">:</td>
                                   <td>{{ \Carbon\Carbon::parse($karyawan->datapribadi->tanggal_lahir)->format('d F Y') }}</td>
                              </tr>
                              <tr>
                                   <th>Gender</th>
                                   <td>:</td>
                                   <td>{{ $karyawan->datapribadi->gender }}</td>
                              </tr>
                              <tr>
                                   <th>Status akun</th>
                                   <td>:</td>
                                   <td><span class="badge {{ $karyawan->status == 1 ? 'badge-success' : 'badge-danger' }}">{{ $karyawan->status == 1 ? 'Aktif' : 'Nonaktif' }}</span></td>
                              </tr>
                              <tr>
                                   <th>Alamat</th>
                                   <td>:</td>
                                   <td>{{ $karyawan->datapribadi->alamat }}</td>
                              </tr>
                         </table>
                    </div>
               </div>
          </div>

          <hr class="border border-primary border-1 opacity-50">

          <h5 class="text-center mt-2"><b>DOKUMEN</b></h5>
          <div class="row">
               <div class="col-md-6">
                    <div class="table-responsive">
                         <table class="table table-striped">
                              <tr>
                                   <th width="30%">Pas Foto</th>
                                   <td width="1%">:</td>
                                   <td width="69%">
                                        @if(!empty($karyawan->dataPribadi->scan_pas_foto)) 
                                             <a href="{{ asset('storage/' . $karyawan->dataPribadi->scan_pas_foto) }}" target="_blank" class="text-primary">Lihat File</a>
                                             @else
                                             <span>-</span>
                                        @endif
                                   </td>
                              </tr>
                              <tr>
                                   <th>KTP</th>
                                   <td>:</td>
                                   <td>
                                        @if(!empty($karyawan->dataPribadi->scan_ktp)) 
                                             <a href="{{ asset('storage/' . $karyawan->dataPribadi->scan_ktp) }}" target="_blank" class="text-primary">Lihat File</a>
                                             @else
                                             <span>-</span>
                                        @endif
                                   </td>
                              </tr>
                              <tr>
                                   <th>Ijazah</th>
                                   <td>:</td>
                                   <td>
                                        @if(!empty($karyawan->dataPribadi->scan_ijazah)) 
                                             <a href="{{ asset('storage/' . $karyawan->dataPribadi->scan_ijazah) }}" target="_blank" class="text-primary">Lihat File</a>
                                             @else
                                             <span>-</span>
                                        @endif
                                   </td>
                              </tr>
                              <tr>
                                   <th>KK</th>
                                   <td>:</td>
                                   <td>
                                        @if(!empty($karyawan->dataPribadi->scan_kk)) 
                                             <a href="{{ asset('storage/' . $karyawan->dataPribadi->scan_kk) }}" target="_blank" class="text-primary">Lihat File</a>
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
                                   <th width="30%">CV</th>
                                   <td width="1%">:</td>
                                   <td width="69%">
                                        @if(!empty($karyawan->dataPribadi->scan_cv)) 
                                             <a href="{{ asset('storage/' . $karyawan->dataPribadi->scan_cv) }}" target="_blank" class="text-primary">Lihat File</a>
                                             @else
                                             <span>-</span>
                                        @endif
                                   </td>
                              </tr>
                              <tr>
                                   <th>Portofolio</th>
                                   <td>:</td>
                                   <td>
                                        @if(!empty($karyawan->dataPribadi->scan_portofolio)) 
                                             <a href="{{ asset('storage/' . $karyawan->dataPribadi->scan_portofolio) }}" target="_blank" class="text-primary">Lihat File</a>
                                             @else
                                             <span>-</span>
                                        @endif
                                   </td>
                              </tr>
                              <tr>
                                   <td>Sertifikat</td>
                                   <td>:</td>
                                   <td>
                                        @if(!empty($karyawan->dataPribadi->scan_sertifikat)) 
                                             <a href="{{ asset('storage/' . $karyawan->dataPribadi->scan_sertifikat) }}" target="_blank" class="text-primary">Lihat File</a>
                                             @else
                                             <span>-</span>
                                        @endif
                                   </td>
                              </tr>
                              <tr>
                                   <th>Lainnya</th>
                                   <td>:</td>
                                   <td>
                                        @if(!empty($karyawan->dataPribadi->scan_lainnya)) 
                                             <a href="{{ asset('storage/' . $karyawan->dataPribadi->scan_lainnya) }}" target="_blank" class="text-primary">Lihat File</a>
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
               <a href="/calon-karyawan" class="btn btn-danger mr-2">Kembali</a>
               <a href="{{ route('calon-karyawan.edit', $karyawan->id) }}" class="btn btn-warning">Edit</a>
          </div>
     </div>
</div>
@endsection
