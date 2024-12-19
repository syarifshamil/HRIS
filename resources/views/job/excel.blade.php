<tr>
     <th colspan="5" class="text-center">DATA JOB {{ $startDate || $endDate ? (\Carbon\Carbon::parse($startDate)->format('d F Y') ?? 'N/A') . ' - ' . (\Carbon\Carbon::parse($endDate)->format('d F Y') ?? 'N/A') : 'ALL' }}</th>
</tr>
<br>
<table>
     <tr>
          <th>No</th>
          <th>Level</th>
          <th>Posisi</th>
          <th>Jenis</th>
          <th>Salary Range</th>
          <th>Keterangan</th>
          <th>Expired Date</th>
          <th>Status</th>
          <th>created_at</th>
          <th>updated_at</th>
     </tr>
     @foreach($job as $j)
          <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $j->level }}</td>
               <td>{{ $j->posisi }}</td>
               <td>{{ $j->jenis }}</td>
               <td>{{ $j->salary_range }}</td>
               <td>{{ $j->keterangan }}</td>
               <td>{{ $j->expired_date }}</td>
               <td>{{ $j->status }}</td>
               <td>{{ $j->created_at }}</td>
               <td>{{ $j->updated_at }}</td>
          </tr>
     @endforeach
</table>
