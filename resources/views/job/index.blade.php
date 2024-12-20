@extends('layouts.app3')
@section('title', 'Job')
@section('content')
@if (auth()->user()->role === "HRD")
     <div class="card">
          <div class="card-header">
               <h3 class="m-0 pt-2">DATA JOB</h3>
          </div>
          <div class="card-body">
               <div class="row align-items-center mb-3">
                    <div class="col-md-2 mb-2 mb-md-0 d-flex justify-content-between">
                         <a href="{{ route('job.create') }}" class="btn btn-primary mr-3">Tambah</a>
                         <div class="d-flex">
                              <a href="{{ route('job.pdf', ['start_date' => request('start_date'),'end_date' => request('end_date')]) }}" class="btn btn-danger mr-1" title="Export PDF" target="_blank">
                                   <i class="fe fe-printer" aria-hidden="true"></i>
                              </a>
                              <a href="{{ route('job.excel', ['start_date' => request('start_date'),'end_date' => request('end_date')]) }}" class="btn btn-success" title="Export Excel">
                                   <i class="fe fe-file-text" aria-hidden="true"></i>
                              </a>
                         </div>
                    </div>
                    <div class="col-md-10">
                         <form action="" class="d-flex justify-content-end">
                              <div class="d-flex">
                                   <input type="date" name="start_date" id="start_date" class="form-control mr-4" placeholder="Start Date" style="max-width: 140px;" value="{{ request('start_date') }}" title="Tanggal Awal" required>
                                   <input type="date" name="end_date" id="end_date" class="form-control" placeholder="End Date" style="max-width: 140px;" value="{{ request('end_date') }}" title="Tanggal Akhir">
                              </div>
                              <div class="d-flex">
                                   <button type="submit" id="filter" class="btn btn-primary mr-1 ml-2" title="Filter"><i class="fe fe-search"></i></button>
                                   <a href="/job" type="button" class="btn btn-secondary" id="reset" title="Reset"><i class="fe fe-refresh-ccw"></i></a>
                              </div>
                         </form>
                    </div>
               </div>
               <hr>
               @include('alert')
               <div class="table-responsive mt-3">
                    <table class="table datatables table-hover" id="tabel-job" width="100%">
                         <thead>
                              <tr>
                                   <th width="10">No</th>
                                   <th>Level</th>
                                   <th>Posisi</th>
                                   <th>Jenis</th>
                                   <th width="50">Status</th>
                                   <th width="100">#</th>
                              </tr>
                         </thead>
                    </table>
               </div>
          </div>
     </div>
@else
<div class="card">
     <div class="card-body">
          <form action="{{ route('job.index') }}" method="GET" class="row">
               <div class="col-md-4">
                    <div class="form-group">
                         <select name="jenis" id="jenis" class="form-control">
                              <option value="">All job</option>
                              <option value="Internship Remote" {{ request('jenis') == 'Internship Remote' ? 'selected' : '' }}>Internship Remote</option>
                              <option value="Internship Onsite" {{ request('jenis') == 'Internship Onsite' ? 'selected' : '' }}>Internship Onsite</option>
                              <option value="Fulltime Remote" {{ request('jenis') == 'Fulltime Remote' ? 'selected' : '' }}>Fulltime Remote</option>
                              <option value="Fulltime Onsite" {{ request('jenis') == 'Fulltime Onsite' ? 'selected' : '' }}>Fulltime Onsite</option>
                              <option value="Parttime" {{ request('jenis') == 'Parttime' ? 'selected' : '' }}>Part Time</option>
                              <option value="Freelance" {{ request('jenis') == 'Freelance' ? 'selected' : '' }}>Freelance</option>
                         </select>
                    </div>
               </div>
               <div class="col-md-8">
                    <div class="input-group">
                         <input type="text" name="search" class="form-control" placeholder="Search job" value="{{ request('search') }}">
                         <div class="input-group-append">
                              <button class="btn btn-outline-primary" type="submit" id="button-addon2"><i class="fe fe-search"></i></button>
                         </div>
                         <div class="input-group-append">
                              <a href="{{ route('job.index') }}" class="btn btn-outline-secondary"><i class="fe fe-refresh-cw"></i></a>
                         </div>
                    </div>
               </div>
          </form>
          <hr style="border: 1px solid blue;">
          <div class="row">
               @forelse ($job as $j)
               <div class="col-lg-4 mb-3">
                    <div class="card h-100 border-primary">
                         <div class="card-body">
                              <h5>{{ $j->level .' '.$j->posisi}}</h5>
                              <hr>
                              <p>Jenis : {{ $j->jenis }}</p>
                              <p>Salary range : {{ $j->salary_range ?? 'N/A' }}</p>
                              <p>Berlaku sampai : {{ $j->expired_date ?? 'N/A' }}</p>
                              <p>Status:
                                   @if ($j->status = 1)
                                        <span class="badge badge-success">Aktif</span>
                                        @else
                                        <span class="badge badge-danger">Non Aktif</span>
                                   @endif
                              </p>
                         </div>
                         <div class="d-flex card-footer justify-content-between">
                              <a href="{{ route('job.show', $j->id) }}" class="btn btn-outline-primary"><i class="fe fe-alert-octagon"></i> Detail</a>
                              @php
                                   $existingApplication = \App\Models\Lamaran::where('user_id', auth()->user()->id)->where('job_id', $j->id)->whereIn('status',['Applied','Processed'])->first();
                              @endphp
                              @if($existingApplication)
                                   <button type="button" class="btn btn-secondary" disabled>Applied</button>
                              @else
                                   <form action="{{ route('lamaran.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                                        <input type="hidden" name="job_id" value="{{ $j->id }}">
                                        <input type="hidden" name="status" value="Applied">
                                        <button type="submit" class="btn btn-success">Apply Job</button>
                                   </form>
                              @endif
                         </div>
                    </div>
               </div>
               @empty
               <div class="col-md-12 text-center">
                    <h4 class="text-muted">Job tidak ditemukan.</h4>
               </div>
               @endforelse
          </div>
     </div>
</div>
@endif
@endsection

@push('scripts')
<script>
     $(document).ready(function() {
          $('#tabel-job').DataTable({
               processing: true,
               serverSide: true,
               ajax: {
                    url: "/job",
                    data: function(d) {
                         d.start_date = $('#start_date').val() || '';
                         d.end_date = $('#end_date').val() || '';
                    }
               },
               columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'level', name: 'level' },
                    { data: 'posisi', name: 'posisi' },
                    { data: 'jenis', name: 'jenis' },
                    {  data: 'status', name: 'status',
                         render: function(data, type, row) {
                              if (data == 1) {
                                   return '<span class="badge badge-success">Publish</span>';
                              } else {
                                   return '<span class="badge badge-danger">Draft</span>';
                              }
                         }
                    },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
               ]
          });

          $('#filter').click(function() {
               table.draw();
          });

          $('#reset').click(function() {
               $('#start_date').val('');
               $('#end_date').val('');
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
                         url: '/job/' + userId,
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
                              $('#tabel-job').DataTable().ajax.reload();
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