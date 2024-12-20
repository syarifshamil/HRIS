@extends('layouts.app3')
@section('title', 'Evaluasi Kinerja')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="m-0 pt-2">DATA EVALUASI KINERJA</h3>
     </div>
     <div class="card-body">
          @if (auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi")
               <div class="row align-items-center mb-3">
                    <div class="col-md-2 mb-2 mb-md-0 d-flex justify-content-between">
                         @if (auth()->user()->role === "HRD")
                              <div class="d-flex">
                                   <a href="{{ route('evaluasi-kinerja.pdf', ['filter_bulan' => request('filter_bulan')]) }}" class="btn btn-danger mr-1" title="Export PDF" target="_blank">
                                        <i class="fe fe-printer" aria-hidden="true"></i>
                                   </a>
                                   <a href="{{ route('evaluasi-kinerja.excel', ['filter_bulan' => request('filter_bulan')]) }}" class="btn btn-success" title="Export Excel">
                                        <i class="fe fe-file-text" aria-hidden="true"></i>
                                   </a>
                              </div>
                         @endif
                    </div>
                    <div class="col-md-10">
                         <form action="" class="d-flex justify-content-end">
                              <div class="d-flex">
                                   <input type="month" id="filter_bulan" class="form-control" name="filter_bulan" placeholder="Filter Bulan" style="max-width: 180px;" value="{{ request('filter_bulan') }}" title="Filter Bulan">
                              </div>
                              <div class="d-flex">
                                   <button type="submit" id="filter" class="btn btn-primary mr-1 ml-2" title="Filter"><i class="fe fe-search"></i></button>
                                   <a href="/evaluasi-kinerja" type="button" class="btn btn-secondary" id="reset" title="Reset"><i class="fe fe-refresh-ccw"></i></a>
                              </div>
                         </form>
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
                              <th>Catatan</th>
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
               ajax: {
                    url: "/evaluasi-kinerja",
                    data: function(d) {
                         d.filter_bulan = $('#filter_bulan').val() || '';
                    }
               },
               columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'user.name', name: 'user.name' },
                    { data: 'bulan', name: 'bulan' },
                    { data: 'catatan', name: 'catatan' },
                    { data: 'nilai', name: 'nilai' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
               ]
          });

          $('#filter').click(function() {
               table.draw();
          });

          $('#reset').click(function() {
               $('#filter_bulan').val('');
               table.ajax.reload();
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