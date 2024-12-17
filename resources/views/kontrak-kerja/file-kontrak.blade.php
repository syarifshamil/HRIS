<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <title>Kontrak Kerja {{ $kk->pihakkedua->name }} - {{ $kk->level }} {{ $kk->posisi }} {{ $kk->jenis }}</title>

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
          }
     </style>
</head>
<body>
     <table>
          <tr>
               <td>
                    {{-- <img src="img/logo_cgs.jpg" alt="logo CGS" height="90"> --}}
                    <img src="{{ public_path('storage/' . $perusahaan->logo) }}" alt="logo CGS" height="90">
               </td>
               <td  style="padding-left: 10px">
                    <h1>{{ strtoupper($perusahaan->nama) }}</h1>
                    <small>{{ $perusahaan->alamat }}</small><br>
                    <small>Telp: {{ $perusahaan->telepon }} / Email: {{ $perusahaan->email }} / Website: {{ $perusahaan->website }}</small>
               </td>
          </tr>
     </table>
     <hr style="border: 1px solid black;">
     <h3 style="text-align: center; margin-top:20px;">SURAT KONTRAK KERJA</h3><br>
     <small>Nomor : {{ $kk->id }}</small><br><br>
     <p>Pada {{ \Carbon\Carbon::parse($kk->created_at)->format('d F Y') }} telah dibuat kesepakatan oleh kedua belah pihak yakni perjanjian kerja antara</p><br>
     <table id="pihak-pertama" style="margin-left:20px;">
          <tr>
               <td width="100">Nama</td>
               <td width="10px">:</td>
               <td>{{ $kk->pihakpertama->name }}</td>
          </tr>
          <tr>
               <td>Jabatan</td>
               <td>:</td>
               <td>{{ $kk->pihakpertama->role }}</td>
          </tr>
          <tr>
               <td>Instansi</td>
               <td>:</td>
               <td>{{ $perusahaan->nama }}</td>
          </tr>
     </table>
     <p>Dalam hal ini bertindak dan atas nama PT. Citra Gama Sakti yang mana disebut sebagai pihak pertama.</p><br>
     <table id="pihak-kedua" style="margin-left:20px;">
          <tr>
               <td width="100">Nama</td>
               <td width="10px">:</td>
               <td>{{ $kk->pihakkedua->name }}</td>
          </tr>
          <tr>
               <td>Email / Telepon</td>
               <td>:</td>
               <td>{{ $kk->pihakkedua->email }} / {{ $kk->pihakkedua->datapribadi->telepon }}</td>
          </tr>
          <tr>
               <td>Posisi</td>
               <td>:</td>
               <td>{{ $kk->level . ' - ' . $kk->posisi }}</td>
          </tr>
          <tr>
               <td>Jenis</td>
               <td>:</td>
               <td>{{ $kk->jenis }}</td>
          </tr>
          <tr>
               <td>Alamat</td>
               <td>:</td>
               <td>{{ $kk->pihakkedua->datapribadi->alamat }}</td>
          </tr>
     </table>
     <p>Dalam hal ini bertindak untuk dan atas nama sendiri dalam perjanjian kerja ini yang mana selanjutnya akan disebut sebagai pihak kedua.</p><br>
     <p>Kedua belah pihak telah sepakat untuk mengikatkan diri dalam sebuah perjanjian kerja dengan kententuan sebagai berikut :</p>
     <br>
     <h4 style="text-align: center;">PASAL 1<br>KETENTUAN UMUM</h4>
     <ol style="margin-left: 20px;">
          <li>Pihak pertama punya kuasa penuh atas segala kebujakan serta peraturan dalam perusahaan. Pihak pertama pun berhak untuk pemutusan ataupun melanjutkan kontrak dengan pihak kedua.</li>
          <li>Pihak kedua bersedia menjadi karyawan pada pihak pertama dalam posisi {{ $kk->level .' '.$kk->posisi }}</li>
          <li>Kedua belah pihak bersedia mengikuti serta menaati isi dari perjanjian ini.</li>
     </ol>
     <br>
     <h4 style="text-align: center;">PASAL 2<br>WAKTU BERLAKU KONTRAK</h4>
     <p>Surat perjanjian kerja ini berlaku sejak {{ \Carbon\Carbon::parse($kk->tanggal_mulai_kerja)->format('d F Y') }} sampai dengan {{ \Carbon\Carbon::parse($kk->tanggal_selesai_kerja)->format('d F Y') }} selama kurun waktu tersebut pihak kedua akan menjadi karyawan dari PT. Citra Gama Sakti.</p>
     <br>
     <h4 style="text-align: center;">PASAL 3<br>WAKTU KERJA DAN UPAH</h4>
     <ol style="margin-left: 20px;">
          <li>Pihak kedua wajib untuk memenuhi waktu kerja selama 8 (delapan) jam dalam sehari dan 6 (enam) hari selama seminggu.</li>
          <li>Pihak kedua juga akan menerima gaji sebesar Rp {{ number_format($kk->gaji,0,',','.') }}.</li>
     </ol>
     <br><br><br>
     <p style="text-align: right;">Sleman, {{ \Carbon\Carbon::parse($kk->created_at)->format('d F Y') }}</p>
     <p style="text-align: right;">{{ $perusahaan->nama }}</p>
</body>
</html>