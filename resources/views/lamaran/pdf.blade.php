<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <title>Data Lamaran | {{ $startDate || $endDate ? (\Carbon\Carbon::parse($startDate)->format('d F Y') ?? 'N/A') . ' - ' . (\Carbon\Carbon::parse($endDate)->format('d F Y') ?? 'N/A') : 'ALL' }}</title>

     <style>
          *{
               padding: 0;
               margin: 0;
          }
          body{
               margin: 50px;
          }
          table {
               width: 100%;
               font-size: 0.8rem;
          }
          table tbody tr td {
               padding: 5px;
          }
     </style>
</head>
<body>
     <table>
          <tr>
               <td>
                    <img src="{{ storage_path('app/public/'.$perusahaan->logo) }}" alt="logo CGS" height="90">
               </td>
               <td  style="padding-left: 10px">
                    <h1>{{ strtoupper($perusahaan->nama) }}</h1>
                    <small>{{ $perusahaan->alamat }}</small><br>
                    <small>Telp: {{ $perusahaan->telepon }} / Email: {{ $perusahaan->email }} / Website: {{ $perusahaan->website }}</small>
               </td>
          </tr>
     </table>
     <hr style="border: 1px solid black;">
     <h3 style="text-align: center; margin-top:20px;">
          DATA LAMARAN<br>
          {{ $startDate || $endDate ? (\Carbon\Carbon::parse($startDate)->format('d F Y') ?? 'N/A') . ' - ' . (\Carbon\Carbon::parse($endDate)->format('d F Y') ?? 'N/A') : 'ALL' }}
     </h3>
     <br>

     <table border="1" cellspacing="0">
          <thead>
               <th width="10">No</th>
               <th>Nama Pelamar</th>
               <th width="40">Level</th>
               <th>Posisi</th>
               <th>Jenis</th>
               <th width="60">Applied</th>
               <th width="50">Status</th>
          </thead>
          <tbody>
               @foreach ($lamaran as $l)
                    <tr>
                         <td style="text-align: center;">{{ $loop->iteration }}</td>
                         <td>{{ $l->user->name ?? 'N/A'}}</td>
                         <td style="text-align: center;">{{ $l->job->level ?? 'N/A' }}</td>
                         <td>{{ $l->job->posisi ?? 'N/A'}}</td>
                         <td>{{ $l->job->jenis ?? 'N/A' }}</td>
                         <td style="text-align: center;">{{ \Carbon\Carbon::parse($l->created_at)->format('d M Y') ?? 'N/A' }}</td>
                         <td style="text-align: center;">{{ $l->status ?? 'N/A' }}</td>
                    </tr>
               @endforeach
          </tbody>
     </table>
     
     <br><br><br>
     <table>
          <tr>
               <td>
                    <small>Dicetak pada : {{ \Carbon\Carbon::parse(now())->format('d F Y H:i:s' ) }} WIB</small>
               </td>
               <td>
                    <p style="text-align: right;">Sleman, {{ \Carbon\Carbon::parse(now())->format('d F Y') }}</p>
                    <p style="text-align: right;">{{ $perusahaan->nama }}</p>
               </td>
          </tr>
     </table>
</body>
</html>