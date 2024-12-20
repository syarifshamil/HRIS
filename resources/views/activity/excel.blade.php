<tr>
     <th colspan="5" class="text-center">DATA ACTIVITY {{ $startDate || $endDate ? (\Carbon\Carbon::parse($startDate)->format('d F Y') ?? 'N/A') . ' - ' . (\Carbon\Carbon::parse($endDate)->format('d F Y') ?? 'N/A') : 'ALL' }}</th>
</tr>
<br>
<table>
     <tr>
          <th>No</th>
          <th>Nama</th>
          <th>aktivitas</th>
          <th>tanggal</th>
          <th>Waktu Mulai</th>
          <th>Waktu Selesai</th>
          <th>Keterangan</th>
          <th>Approved By</th>
          <th>Status</th>
          <th>created_at</th>
          <th>updated_at</th>
     </tr>
     @foreach($activity as $l)
          <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $l->user->name }}</td>
               <td>{{ $l->aktivitas }}</td>
               <td>{{ $l->tanggal }}</td>
               <td>{{ $l->waktu_mulai }}</td>
               <td>{{ $l->waktu_selesai }}</td>
               <td>{{ $l->keterangan ?? 'N/A'}}</td>
               <td>{{ $l->approvedby->name ?? 'N/A'}}</td>
               <td>{{ $l->status }}</td>
               <td>{{ $l->created_at }}</td>
               <td>{{ $l->updated_at }}</td>
          </tr>
     @endforeach
</table>
