<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta http-equiv="X-UA-Compatible" content="ie=edge">
     <title>Cek</title>

     <style>
          body{
               padding: 100px;
          }
     </style>
</head>
<body>
     <div style="background-color:lightblue">
          <h1>Jabatan anda saat ini: {{ Auth::user()->getRoleNames()->implode(',') }}</h1>
     </div>
</body>
</html>