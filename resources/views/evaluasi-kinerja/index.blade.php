@extends('layouts.app3')
@section('title', 'Evaluasi Kinerja')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="m-0 pt-2">DATA EVALUASI KINERJA</h3>
     </div>
     <div class="card-body">
          @if (auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi")
               <div class="d-flex justify-content-between">
                    <div class="d-flex">
                         <a href="" class="btn btn-danger mr-1" title="Export PDF">
                              <i class="fe fe-printer" aria-hidden="true"></i>
                         </a>
                         <a href="/evaluasi-kinerja/export-excel" class="btn btn-success" title="Export Excel">
                              <i class="fe fe-file-text" aria-hidden="true"></i>
                         </a>
                    </div>
               </div>
               <hr>
          @endif

          @include('alert')
          <div class="table-responsive mt-3">
               <table class="table table-bordered table-hover" id="tabel-evaluasi-kinerja" width="100%">
                    <thead>
                         <tr>
                              <th width="10">No</th>
                              <th>Nama Karyawan</th>
                              <th>bulan</th>
                              <th>Review</th>
                              <th>Nilai</th>
                              <th width="120">#</th>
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
          $('#tabel-evaluasi-kinerja').DataTable({
               processing: true,
               serverSide: true,
               ajax: "/evaluasi-kinerja",
               columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'user.name', name: 'user.name' },
                    { data: 'bulan', name: 'bulan' },
                    { data: 'catatan', name: 'catatan' },
                    { data: 'nilai', name: 'nilai' },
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
                         url: '/evaluasi-kinerja/' + userId,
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
                              $('#tabel-evaluasi-kinerja').DataTable().ajax.reload();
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