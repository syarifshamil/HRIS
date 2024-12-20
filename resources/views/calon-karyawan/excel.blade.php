<tr>
     <th colspan="5" class="text-center">DATA CALON KARYAWAN</th>
</tr>
<br>
<table>
     <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Telepon</th>
          <th>Email</th>
          <th>Role</th>
          <th>Keterangan</th>
          <th>NIK</th>
          <th>Tempat Lahir</th>
          <th>Tanggal Lahir</th>
          <th>Gender</th>
          <th>Alamat</th>
     </tr>
     @foreach($karyawan as $j)
          <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $j->name }}</td>
               <td>{{ $j->datapribadi->telepon }}</td>
               <td>{{ $j->email }}</td>
               <td>{{ $j->role }}</td>
               <td>{{ $j->keterangan }}</td>
               <td>{{ $j->nik }}</td>
               <td>{{ $j->datapribadi->tempat_lahir }}</td>
               <td>{{ $j->datapribadi->tanggal_lahir }}</td>
               <td>{{ $j->datapribadi->gender }}</td>
               <td>{{ $j->datapribadi->alamat }}</td>
          </tr>
     @endforeach
</table>
