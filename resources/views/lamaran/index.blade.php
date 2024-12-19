@extends('layouts.app3')
@section('title', 'Lamaran')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="m-0 pt-2">DATA LAMARAN</h3>
     </div>
     <div class="card-body">
          <div class="d-flex justify-content-between">
               <a href="{{ route('lamaran.create') }}" class="btn btn-primary">Tambah</a>
               <div class="d-flex">
                    <a href="" class="btn btn-danger mr-1" title="Export PDF">
                         <i class="fe fe-printer" aria-hidden="true"></i>
                    </a>
                    <a href="/lamaran/export-excel" class="btn btn-success" title="Export Excel">
                         <i class="fe fe-file-text" aria-hidden="true"></i>
                    </a>
               </div>
          </div>

          <hr>
          @include('alert')
          <div class="table-responsive mt-3">
               <table class="table table-bordered table-hover" id="tabel-lamaran" width="100%">
                    <thead>
                         <tr>
                              <th width="10">No</th>
                              <th>Tanggal</th>
                              <th>Nama Pelamar</th>
                              <th>Level</th>
                              <th>Posisi</th>
                              <th>Jenis</th>
                              <th width="75">Status</th>
                              <th width="100">#</th>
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
          $('#tabel-lamaran').DataTable({
               processing: true,
               serverSide: true,
               ajax: "/lamaran",
               columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'tanggal', name: 'tanggal' },
                    { data: 'user.name', name: 'user.name' },
                    { data: 'job.level', name: 'job.level' },
                    { data: 'job.posisi', name: 'job.posisi' },
                    { data: 'job.jenis', name: 'job.jenis' },
                    { data: 'status', name: 'status',
                         render: function(data, type, row) {
                              if (data === 'Approved') {
                                   return '<span class="badge badge-success">'+data+'</span>';
                              } else if (data === 'Rejected') {
                                   return '<span class="badge badge-danger">'+data+'</span>';
                              } else if (data === 'Processed') {
                                   return '<span class="badge badge-warning">'+data+'</span>';
                              } else if (data === 'Applied') {
                                   return '<span class="badge badge-info">'+data+'</span>';
                              } else {
                                   return '<span class="badge badge-secondary">'+data+'</span>';
                              }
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
                         url: '/lamaran/' + userId,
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
                              $('#tabel-lamaran').DataTable().ajax.reload();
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