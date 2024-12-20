@extends('layouts.app3')
@section('title','Dashboard')
@section('content')
<div class="mb-2 align-items-center">
     <div class="card shadow mb-4">
          <div class="card-body">
               <div class="row mt-1 align-items-center">
                    <div class="col-12 col-lg-4 text-left pl-4">
                         <h1 class="mb-1">DASHBOARD</h1>
                    </div>
                    <div class="col-6 col-lg-2 text-center py-4">
                         <p class="mb-1 small text-muted">Job Publish</p>
                         <span class="h3">{{ $job ?? 0 }}</span><br />
                         <span class="fe fe-award text-success fe-12"></span>
                    </div>
                    <div class="col-6 col-lg-2 text-center py-4">
                         <p class="mb-1 small text-muted">Lamaran</p>
                         <span class="h3">{{ $total_lamaran ?? 0 }}</span><br />
                         <span class="fe fe-mail text-success fe-12"></span>
                    </div>
                    @if (auth()->user()->role !== "Pelamar")
                         <div class="col-6 col-lg-2 text-center py-4">
                              <p class="mb-1 small text-muted">Evaluasi Kinerja</p>
                              <span class="h3">{{ number_format($kinerja, 1, ',', '') }} <sub>/100</sub></span><br />
                              <span class="fe fe-settings text-success fe-12"></span>
                         </div>
                         @if (auth()->user()->role === "HRD")
                              <div class="col-6 col-lg-2 text-center py-4">
                                   <p class="mb-1 small text-muted">Karyawan</p>
                                   <span class="h3">{{ $karyawan ?? 0 }}</span><br />
                                   <span class="fe fe-users text-success fe-12"></span>
                              </div>
                              @else
                              <div class="col-6 col-lg-2 text-center py-4">
                                   <p class="mb-1 small text-muted">Done Activity</p>
                                   <span class="h3">{{ $done_activity ?? 0 }}</span><br />
                                   <span class="fe fe-users text-success fe-12"></span>
                              </div>
                         @endif
                    @endif
               </div>
               <div class="chartbox mr-4">
                    <div id="lamaranChart"></div>
               </div>
          </div>
     </div>
</div>

<script>
     document.addEventListener('DOMContentLoaded', function () {
          var dates = @json($dates);
          var approved = @json($approved);
          var apply = @json($apply);
          var rejected = @json($rejected);

          var options = {
               series: [
                    
                    {
                         name: 'Approved',
                         data: approved
                    },
                    {
                         name: 'Rejected',
                         data: rejected
                    },
                    {
                         name: 'Apply',
                         data: apply
                    }
               ],
               colors: ['#4CAF50', '#FF9800', '#2196F3'],
               chart: {
                    type: 'area',
                    height: 350
               },
               dataLabels: {
                    enabled: false
               },
               stroke: {
                    curve: 'smooth'
               },
               title: {
                    text: 'Chart Lamaran per tanggal',
                    align: 'left',
                    style: {
                         fontSize: '12px',
                         color: '#6c757d'
                    }
               },
               xaxis: {
                    categories: dates,
                    title: {
                         text: 'Tanggal',
                         style: {
                              color: '#6c757d'
                         }
                    }
               },
               yaxis: {
                    title: {
                         text: 'Jumlah',
                         style: {
                              color: '#6c757d'
                         }
                    }
               },
               legend: {
                    position: 'bottom',
                    horizontalAlign: 'center',
                    floating: false,
                    labels: {
                         useSeriesColors: true
                    },
                    markers: {
                         width: 10,
                         height: 10,
                         radius: 12
                    },
                    itemMargin: {
                         horizontal: 5,
                         vertical: 5
                    },
                    cssClass: 'text-muted'
               },
               tooltip: {
                    shared: true,
                    intersect: false
               }
          };

          var chart = new ApexCharts(document.querySelector("#lamaranChart"), options);
          chart.render();
     });
</script>
@if (auth()->user()->role !== "Pelamar")
<div class="row">
     <div class="col-md-12 col-lg-4 mb-4">
          <div class="card shadow mb-4">
               <div class="card-header">
                    <strong class="card-title mb-0">Activity Chart</strong>
               </div>
               <div class="card-body text-center">
                    <div id="chartUser"></div>
               </div>
          </div>
     </div>
     
     <div class="col-md-12 col-lg-8">
          <div class="card shadow">
               <div class="card-header">
                    <strong class="card-title">Recent Data Activity</strong>
                    <a class="float-right small text-muted" href="/activity">View all</a>
               </div>
               <div class="card-body my-n2">
                    <table class="table table-striped table-hover table-borderless">
                         <thead>
                              <tr>
                                   <th>Nama</th>
                                   <th>Aktivitas</th>
                                   <th>Tanggal</th>
                                   <th>Status</th>
                              </tr>
                         </thead>
                         <tbody>
                              @foreach ($activity as $a)
                              <tr>
                                   <td>{{ $a->user->name }}</td>
                                   <td>{{ $a->aktivitas }}</td>
                                   <td>{{ $a->tanggal }}</td>
                                   <td>{{ $a->status }}</td>
                              </tr>
                              @endforeach
                         </tbody>
                    </table>
               </div>
          </div>
     </div> <!-- Striped rows -->
</div>

<script>
     document.addEventListener('DOMContentLoaded', function () {
          var activityCounts = @json($activityCounts);
     
          var options = {
               series: [activityCounts.done, activityCounts.processed, activityCounts.revisi],
               chart: {
                    type: 'donut',
                    height: 360,
               },
               labels: ['Done', 'Processed', 'Revisi'],
               colors: ['#4CAF50', '#2196F3', '#FF9800'],
               legend: {
                    position: 'bottom',
                    horizontalAlign: 'center',
                    formatter: function (label, opts) {
                         return `<span class="text-muted">${label}</span>`;
                    }
               },
               responsive: [{
                    breakpoint: 480,
                    options: {
                         chart: {
                              width: 300,
                         },
                         legend: {
                              position: 'bottom'
                         }
                    }
               }]
          };
     
          var chart = new ApexCharts(document.querySelector("#chartUser"), options);
          chart.render();
     });
</script>
@endif
@endsection