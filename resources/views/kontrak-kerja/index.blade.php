@extends('layouts.app2')
@section('title', 'Kontrak Kerja')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">DATA KONTRAK KERJA</h3>
          </div>
          <div class="card-body">
               @if (auth()->user()->role === "HRD")
               <div class="d-flex justify-content-between">
                    <a href="{{ route('kontrak-kerja.create') }}" class="btn btn-primary">Tambah</a>
                    <div>
                         <a href="/kontrak-kerja/export-excel" class="btn btn-success mr-1"><i class="fa fa-file-excel" aria-hidden="true"></i></a>
                    </div>
               </div>
               <hr>
               @endif

               @include('alert')
               <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover" id="tabel-kontrak-kerja" width="100%">
                         <thead>
                              <tr>
                                   <th width="10">No</th>
                                   <th>Nama</th>
                                   <th>Posisi</th>
                                   <th>Jenis</th>
                                   <th>Departemen</th>
                                   <th>Tanggal Mulai</th>
                                   <th>Tanggal Selesai</th>
                                   <th>Status</th>
                                   <th width="110">#</th>
                              </tr>
                         </thead>
                    </table>
               </div>
          </div>
     </div>
</div>
@endsection

@push('scripts')
<script>
     $(document).ready(function() {
          $('#tabel-kontrak-kerja').DataTable({
               processing: true,
               serverSide: true,
               ajax: "/kontrak-kerja",
               columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'pihakkedua.name', name: 'pihakkedua.name' },
                    { data: 'posisi', name: 'posisi' },
                    { data: 'jenis', name: 'jenis' },
                    { data: 'departemen', name: 'departemen' },
                    { data: 'tanggal_mulai_kerja', name: 'tanggal_mulai_kerja' },
                    { data: 'tanggal_selesai_kerja', name: 'tanggal_selesai_kerja' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
               ]
          });
     });
</script>

<script>
     function alert_delete(userId) {
          Swal.fire({
               title: "Are you sure?",
               text: "Data tersebut akan dihapus.",
               icon: "warning",
               showCancelButton: true,
               confirmButtonColor: "#3085d6",
               cancelButtonColor: "#d33",
               confirmButtonText: "Delete!"
          }).then((result) => {
               if (result.isConfirmed) {
                    $.ajax({
                         url: '/kontrak-kerja/' + userId,
                         type: 'POST',
                         data: {
                              _method: 'DELETE',
                              _token: '{{ csrf_token() }}'
                         },
                         success: function(response) {
                              Swal.fire({
                              title: "Deleted!",
                              text: response.message,
                              icon: "success"
                              });
                              $('#tabel-kontrak-kerja').DataTable().ajax.reload();
                         },
                         error: function() {
                              Swal.fire({
                              title: "Failed!",
                              text: "Terjadi kesalahan saat menghapus.",
                              icon: "error"
                              });
                         }
                    });
               }
          });
     }
</script>
@endpush