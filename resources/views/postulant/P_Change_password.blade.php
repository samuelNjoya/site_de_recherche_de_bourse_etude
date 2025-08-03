

@extends('dashboard')
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
<div class="row profile-body">
 <div class="d-none d-md-block col-md-5 col-xl-3 left-wrapper">
    <div class="card rounded">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap-column">

            <div>
                <img width="120px" height="120px" class="img-circle elevation-2" src="{{ (!empty($profileData->photo))?
                 url('assets/admin_images/'.$profileData->photo) : url('assets/images/login.png') }}">
                <span class="h4 ms-3 ">{{ $profileData->username }}</span>
            </div>
        </div>

        <div class="mt-3">
          <label class="tx-11 fw-bolder mb-0 text-uppercase">Nom</label>
          <p class="text-muted">{{ $profileData->name }}</p>
        </div>
        <div class="mt-3">
          <label class="tx-11 fw-bolder mb-0 text-uppercase">Email</label>
          <p class="text-muted">{{ $profileData->email }}</p>
        </div>
        <div class="mt-3">
          <label class="tx-11 fw-bolder mb-0 text-uppercase">Téléphone</label>
          <p class="text-muted">{{ $profileData->phone }}</p>
        </div>

        <div class="mt-3 d-flex social-links">
          <a href="javascript:;" class="btn btn-icon border btn-xs me-2">
            <i data-feather="github"></i>
          </a>
          <a href="javascript:;" class="btn btn-icon border btn-xs me-2">
            <i data-feather="twitter"></i>
          </a>
          <a href="javascript:;" class="btn btn-icon border btn-xs me-2">
            <i data-feather="instagram"></i>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="card col-md-8">
    <h3 class="fw-bold text-center my-2">Modifier le mot de passe</h3>
    <div class="card-body">



        <form class="forms-sample" method="POST" action="{{ route("postulant.update.password") }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="old_password" class="form-label">ancien mot de passe</label>
                <input type="password" id="old_password" autocomplete="off"  class="form-control"
                @error('old_password') is-invalid @enderror name="old_password" >
            </div>
            @error('old_password')
               <span class="text-danger">{{ $message }}</span>
            @enderror

            <div class="mb-3">
                <label for="new_password" class="form-label">nouveau mot de passe</label>
                <input type="password"  id="new_password" autocomplete="off" class="form-control"
                @error('new_password') is-invalid @enderror name="new_password" >
            </div>
            @error('new_password')
            <span class="text-danger">{{ $message }}</span>
            @enderror

            <div class="mb-3">
                <label for="new_password_confirm" class="form-label">confirmer nouveau mot password</label>
                <input type="password" class="form-control" id="new_password_confirm" autocomplete="off"
                 name="new_password_confirm" >
            </div>

              <button type="submit" class="btn btn-primary me-2">Sauvegader</button>

          </form>
    </div>
  </div>
</div>
</div>




@endsection


