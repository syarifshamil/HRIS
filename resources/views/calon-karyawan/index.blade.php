@extends('layouts.app3')
@section('title', 'Calon Karyawan')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="m-0 pt-2">DATA CALON KARYAWAN</h3>
     </div>
     <div class="card-body">
          <div class="d-flex justify-content-between">
               <a href="{{ route('calon-karyawan.create') }}" class="btn btn-primary">Tambah</a>
               <div class="d-flex">
                    <a href="" class="btn btn-danger mr-1" title="Export PDF">
                         <i class="fe fe-printer" aria-hidden="true"></i>
                    </a>
                    <a href="/calon-karyawan/export-excel" class="btn btn-success" title="Export Excel">
                         <i class="fe fe-file-text" aria-hidden="true"></i>
                    </a>
               </div>
          </div>

          <hr>
          @include('alert')
          <div class="table-responsive mt-3">
               <table class="table table-bordered table-hover" id="tabel-calon-karyawan" width="100%">
                    <thead>
                         <tr>
                              <th width="10">No</th>
                              <th>Nama</th>
                              <th>Telepon</th>
                              <th>Email</th>
                              <th>Role</th>
                              <th>Keterangan</th>
                              <th width="110">#</th>
                         </tr>
                    </thead>
               </table>
          </div>
     </div>
</div>
@endsection

@push('scripts')
<script>
     $(document).ready(function() {
          $('#tabel-calon-karyawan').DataTable({
               processing: true,
               serverSide: true,
               ajax: "/calon-karyawan",
               columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'datapribadi.telepon', name: 'datapribadi.telepon' },
                    { data: 'email', name: 'email' },
                    { data: 'role', name: 'role' },
                    { data: 'keterangan', name: 'keterangan' },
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
                         url: '/calon-karyawan/' + userId,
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
                              $('#tabel-calon-karyawan').DataTable().ajax.reload();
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