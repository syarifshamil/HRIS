@extends('layouts.app3')
@section('title', 'Create Kontrak Kerja')
@section('content')
<div class="card">
     <div class="card-header">
          <h3 class="mb-0 pt-2">CREATE KONTRAK KERJA</h3>
     </div>
     <div class="card-body">
          @if ($errors->any())
               <div class="alert alert-danger">
                    <strong>Oops!</strong> Ada kesalahan pada inputan:<br><br>
                    <ul>
                         @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                         @endforeach
                    </ul>
               </div>
          @endif
          @if (auth()->user()->role === "HRD")
               <form action="{{ route('kontrak-kerja.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('kontrak-kerja.form')
               </form>
          @else
          <div class="text-danger text-center">
               <h3>Ga Sopan akses ranahnya HRD</h3>
               <h5>Harap hubungi HRD untuk membuat kontrak kerja.</h5>
          </div>
          @endif
     </div>
</div>
@endsection
@push('scripts')
<script>
     $(document).ready(function() {
          $('.select2').select2();
     });
</script>
@endpush