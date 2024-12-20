@extends('layouts.app3')
@section('title', 'Set Hak Akses')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="m-0 pt-2">PENGATURAN HAK AKSES</h3>
     </div>
     <div class="card-body">
          <div class="d-flex justify-content-between">
               <div class="d-flex">
                    <a href="{{ route('hak-akses.pdf') }}" class="btn btn-danger mr-1" target="_blank" title="Export PDF">
                         <i class="fe fe-printer" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('hak-akses.excel') }}" class="btn btn-success" title="Export Excel">
                         <i class="fe fe-file-text" aria-hidden="true"></i>
                    </a>
               </div>
          </div>
          <hr>
          @include('alert')
          <div class="table-responsive mt-3">
               <table class="table table-bordered table-hover" id="tabel-setting" width="100%">
                    <thead>
                         <tr>
                              <th width="10">No</th>
                              <th>Nama Karyawan</th>
                              <th>Email</th>
                              <th>Akses Role</th>
                              <th width="40">Status</th>
                              <th width="75">#</th>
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
          $('#tabel-setting').DataTable({
               processing: true,
               serverSide: true,
               ajax: "/setting/hak-akses",
               columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'role', name: 'role' },
                    {
                         data: 'status',
                         name: 'status',
                         render: function(data, type, row) {
                              return data == 1 ? 
                                   '<span class="badge badge-success" style="display: block; text-align: center;">Aktif</span>' : 
                                   '<span class="badge badge-danger" style="display: block; text-align: center;">Non Aktif</span>';
                         }
                    },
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
                         url: '/setting/hak-akses/' + userId,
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
                              $('#tabel-setting').DataTable().ajax.reload();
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