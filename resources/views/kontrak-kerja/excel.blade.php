<tr>
     <th colspan="5" class="text-center">DATA KONTRAK KERJA {{ $startDate || $endDate ? (\Carbon\Carbon::parse($startDate)->format('d F Y') ?? 'N/A') . ' - ' . (\Carbon\Carbon::parse($endDate)->format('d F Y') ?? 'N/A') : 'ALL' }}</th>
</tr>
<br>
<table>
     <tr>
          <th>No</th>
          <th>Pihak Pertama</th>
          <th>Pihak Kedua</th>
          <th>Level</th>
          <th>Posisi</th>
          <th>Jenis</th>
          <th>Departemen</th>
          <th>Tanggal Mulai Kontrak</th>
          <th>Tanggal Selesai Kontrak</th>
          <th>Gaji</th>
          <th>Status</th>
          <th>created_at</th>
          <th>updated_at</th>
     </tr>
     @foreach($kk as $k)
          <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $k->pihakpertama->name }}</td>
               <td>{{ $k->pihakkedua->name }}</td>
               <td>{{ $k->posisi }}</td>
               <td>{{ $k->posisi }}</td>
               <td>{{ $k->jenis }}</td>
               <td>{{ $k->departemen }}</td>
               <td>{{ $k->tanggal_mulai_kerja }}</td>
               <td>{{ $k->tanggal_selesai_kerja }}</td>
               <td>{{ $k->gaji }}</td>
               <td>{{ $k->status }}</td>
               <td>{{ $k->created_at }}</td>
               <td>{{ $k->updated_at }}</td>
          </tr>
     @endforeach
</table>
