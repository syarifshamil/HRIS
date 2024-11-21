@if(session('message'))
     <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
          {{ session('message') }}
          <button type="button" class="close ml-auto" data-dismiss="alert" aria-label="Close">
               <span aria-hidden="true">&times;</span>
          </button>
     </div>
@endif
