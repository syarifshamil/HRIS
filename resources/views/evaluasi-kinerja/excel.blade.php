<tr>
     <th colspan="5" class="text-center">DATA EVALUASI KINERJA {{ $filterBulan ? (\Carbon\Carbon::parse($filterBulan)->format('F Y') ?? 'N/A') : 'ALL' }}</th>
</tr>
<br>
<table>
     <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Bulan</th>
          <th>Catatan</th>
          <th>Keterangan</th>
          <th>Nilai</th>
          <th>ReviewedBy</th>
          <th>created_at</th>
          <th>updated_at</th>
     </tr>
     @foreach($evaluasi as $ek)
          <tr>
               <td>{{ $loop->iteration }}</td>
               <td>{{ $ek->user->name }}</td>
               <td>{{ $ek->bulan }}</td>
               <td>{{ $ek->catatan ?? 'N/A'}}</td>
               <td>{{ $ek->keterangan ?? 'N/A'}}</td>
               <td>{{ $ek->nilai ?? 'N/A'}}</td>
               <td>{{ $ek->reviewedby->name ?? 'N/A'}}</td>
               <td>{{ $ek->created_at }}</td>
               <td>{{ $ek->updated_at }}</td>
          </tr>
     @endforeach
</table>
