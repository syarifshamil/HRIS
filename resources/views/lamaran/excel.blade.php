<tr>
     <th colspan="5" class="text-center">DATA LAMARAN {{ $startDate || $endDate ? (\Carbon\Carbon::parse($startDate)->format('d F Y') ?? 'N/A') . ' - ' . (\Carbon\Carbon::parse($endDate)->format('d F Y') ?? 'N/A') : 'ALL' }}</th>
</tr>
<br>
<table>
     <tr>
          <th>No</th>
          <th>Nama Pelamar</th>
          <th>Level</th>
          <th>Posisi</th>
          <th>Jenis</th>
          <th>Status</th>
          <th>created_at</th>
          <th>updated_at</th>
     </tr>
     @foreach($lamaran as $l)
          <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $l->user->name }}</td>
               <td>{{ $l->job->level }}</td>
               <td>{{ $l->job->posisi }}</td>
               <td>{{ $l->job->jenis }}</td>
               <td>{{ $l->status }}</td>
               <td>{{ $l->created_at }}</td>
               <td>{{ $l->updated_at }}</td>
          </tr>
     @endforeach
</table>
