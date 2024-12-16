<tr>
     <th colspan="5" class="text-center">DATA JOB</th>
</tr>
<br>
<table>
     <tr>
          <th>No</th>
          <th>Jabatan</th>
          <th>Departemen</th>
          <th>Keterangan</th>
          <th>Status</th>
     </tr>
     @foreach($job as $j)
          <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $j->jabatan }}</td>
               <td>{{ $j->departemen }}</td>
               <td>{{ $j->keterangan }}</td>
               <td>{{ $j->status }}</td>
          </tr>
     @endforeach
</table>
