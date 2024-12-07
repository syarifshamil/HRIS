<tr>
     <th colspan="5" class="text-center">DATA JOB</th>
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
          <th>Status</th>
     </tr>
     @foreach($job as $j)
          <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $j->level }}</td>
               <td>{{ $j->posisi }}</td>
               <td>{{ $j->jenis }}</td>
               <td>{{ $j->salary_range }}</td>
               <td>{{ $j->keterangan }}</td>
               <td>{{ $j->status }}</td>
          </tr>
     @endforeach
</table>
