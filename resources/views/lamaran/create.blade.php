@extends('layouts.app2')
@section('title', 'Create Lamaran')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="mb-0">CREATE LAMARAN</h3>
          </div>
          <div class="card-body">
               @if ($errors->any())
                    <div class="alert alert-danger">
                         <strong>Oops!</strong><br>
                         <ul>
                              @foreach ($errors->all() as $error)
                                   <li>{{ $error }}</li>
                              @endforeach
                         </ul>
                    </div>
               @endif
               @if (auth()->user()->role === "HRD")
                    <form action="{{ route('lamaran.store') }}" method="POST">
                         @csrf
                         @include('lamaran.form')
                    </form>
               @else
                    <div class="text-danger text-center">
                         <h3>Ga Sopan akses ranahnya HRD</h3>
                         <h5>Harap hubungi HRD untuk membuat kontrak kerja.</h5>
                    </div>
               @endif
          </div>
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