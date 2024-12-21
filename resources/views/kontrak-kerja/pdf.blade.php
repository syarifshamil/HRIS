<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <title>Data Kontrak Kerja | {{ $startDate || $endDate ? (\Carbon\Carbon::parse($startDate)->format('d F Y') ?? 'N/A') . ' - ' . (\Carbon\Carbon::parse($endDate)->format('d F Y') ?? 'N/A') : 'ALL' }}</title>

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
          .tabeldata {
               width: 100%;
               font-size: 0.6rem;
          }
          table tbody tr td {
               padding: 3px;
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
          DATA KONTRAK KERJA<br>
          {{ $startDate || $endDate ? (\Carbon\Carbon::parse($startDate)->format('d F Y') ?? 'N/A') . ' - ' . (\Carbon\Carbon::parse($endDate)->format('d F Y') ?? 'N/A') : 'ALL' }}
     </h3>
     <br>

     <table border="1" cellspacing="0" class="tabeldata">
          <thead>
               <tr>
                    <th width="10">No</th>
                    <th>Nama</th>
                    <th width="40">Level</th>
                    <th>Posisi</th>
                    <th>Jenis</th>
                    <th>Departemen</th>
                    <th width="50">Mulai Kontrak</th>
                    <th width="50">Selesai Kontrak</th>
                    <th width="40">Gaji (Rp)</th>
                    <th width="30">Status</th>
               </tr>
          </thead>
          <tbody>
               @foreach ($kk as $k)
                    <tr>
                         <td style="text-align: center;">{{ $loop->iteration }}</td>
                         <td>{{ $k->pihakkedua->name ?? 'N/A'}}</td>
                         <td style="text-align: center;">{{ $k->level ?? 'N/A' }}</td>
                         <td>{{ $k->posisi ?? 'N/A'}}</td>
                         <td>{{ $k->jenis ?? 'N/A' }}</td>
                         <td>{{ $k->departemen ?? 'N/A' }}</td>
                         <td style="text-align: center;">{{ \Carbon\Carbon::parse($k->tanggal_mulai_kerja)->format('d M Y') ?? 'N/A' }}</td>
                         <td style="text-align: center;">{{ \Carbon\Carbon::parse($k->tanggal_selesai_kerja)->format('d M Y') ?? 'N/A' }}</td>
                         <td style="text-align: right;">{{ number_format($k->gaji,0,',','.') ?? N/A }}</td>
                         <td style="text-align: center;">{{ $k->status ?? 'N/A' }}</td>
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