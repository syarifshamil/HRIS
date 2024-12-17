@extends('layouts.app2')
@section('title', 'myProfile')
@section('content')
<div class="col-12 mb-4">
     <div class="card">
          <div class="card-header">
               <h3 class="m-0">MY PROFIL</h3>
          </div>
          <div class="card-body">
                         <div class="card mb-4">
                              <div class="card-header text-center">
                                   <h5 class="m-0">Update Profile</h5>
                              </div>
                              <div class="card-body">
                                   <form action="{{ route('profile.update') }}" method="POST">
                                        @csrf
                                        @method('patch')
                                        <div class="mb-3">
                                             <label for="name" class="form-label">Nama Lengkap</label>
                                             <input type="text" name="name" class="form-control" id="name" value="{{ old('name', isset($user) ? $user->name : '') }}" required>
                                        </div>
                                        <div class="mb-3">
                                             <label for="role" class="form-label">Role</label>
                                             <input type="text" class="form-control" value="{{ old('role', isset($user) ? $user->role : '') }}" readonly>
                                        </div>
                                        <div class="mb-3">
                                             <label for="email" class="form-label">Email</label>
                                             <input type="email" name="email" class="form-control" id="email" value="{{ old('email', isset($user) ? $user->email : '') }}" aria-describedby="emailHelp" readonly required>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                             <button type="submit" class="btn btn-primary">Save</button>
                                             @if(session('message'))
                                                  <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-0" role="alert">
                                                       {{ session('message') }}
                                                       <button type="button" class="close ml-auto" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                       </button>
                                                  </div>
                                             @endif
                                        </div>
                                   </form>
                              </div>
                         </div>

                         <div class="card mb-4">
                              <div class="card-header text-center">
                                   <h5 class="m-0">Update Password</h5>
                              </div>
                              <div class="card-body">
                                   <form method="post" action="{{ route('password.update') }}">
                                        @csrf
                                        @method('put')
                                        <div class="mb-3">
                                             <label for="update_password_current_password" class="form-label">{{ __('Current Password') }}</label>
                                             <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
                                             @if ($errors->updatePassword->has('current_password'))
                                                  <div class="text-danger mt-2">{{ $errors->updatePassword->first('current_password') }}</div>
                                             @endif
                                        </div>
                                        
                                        <div class="mb-3">
                                             <label for="update_password_password" class="form-label">{{ __('New Password') }}</label>
                                             <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
                                             @if ($errors->updatePassword->has('password'))
                                                  <div class="text-danger mt-2">{{ $errors->updatePassword->first('password') }}</div>
                                             @endif
                                        </div>
                                        
                                        <div class="mb-3">
                                             <label for="update_password_password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                                             <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
                                             @if ($errors->updatePassword->has('password_confirmation'))
                                                  <div class="text-danger mt-2">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                                             @endif
                                        </div>
                                        
                                        <div class="d-flex align-items-center justify-content-between">
                                             <button type="submit" class="btn btn-primary">Save</button>
                                             @if(session('status'))
                                                  <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-0" role="alert">
                                                       {{ session('status') }}
                                                       <button type="button" class="close ml-auto" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                       </button>
                                                  </div>
                                             @endif
                                        </div>
                                   </form>
                              </div>
                         </div>

               <div class="card">
                    <div class="card-header text-center">
                         <h5 class="m-0">Delete Account</h5>
                    </div>
                    <div class="card-body">
                         <form method="post" action="{{ route('profile.destroy') }}">
                              @csrf
                              @method('delete')
                              <h5 class="font-weight-bold text-dark">Are you sure you want to delete your account?</h5>
                              <p class="mt-2 text-muted small">
                                   Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.
                              </p>
                              <div class="mt-4">
                                   <label for="password" class="form-label sr-only">{{ __('Password') }}</label>
                                   <input id="password" name="password" type="password" class="form-control" placeholder="Password">
                                   @if ($errors->userDeletion->has('password'))
                                        <div class="text-danger mt-2">{{ $errors->userDeletion->first('password') }}</div>
                                   @endif
                              </div>
                              <div class="mt-4 d-flex justify-content-end">
                                   <button type="button" class="btn btn-secondary mr-2" data-bs-dismiss="modal">Cancel</button>
                                   <button type="submit" class="btn btn-danger ms-3">Delete Account</button>
                              </div>
                         </form>
                    </div>
               </div>
          </div>
     </div>
</div>
@endsection