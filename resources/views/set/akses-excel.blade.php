<tr>
     <th colspan="5" class="text-center">DATA HAK AKSES</th>
</tr>
<br>
<table>
     <tr>
          <th>No</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Keterangan</th>
          <th>Status</th>
          <th>created_at</th>
          <th>updated_at</th>
     </tr>
     @foreach($akses as $j)
          <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $j->name }}</td>
               <td>{{ $j->email }}</td>
               <td>{{ $j->role }}</td>
               <td>{{ $j->keterangan }}</td>
               <td>{{ $j->status }}</td>
               <td>{{ $j->created_at }}</td>
               <td>{{ $j->updated_at }}</td>
          </tr>
     @endforeach
</table>
