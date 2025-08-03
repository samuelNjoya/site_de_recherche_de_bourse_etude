<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" >
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../../assets/vendors/core/core.css">
   <link rel="stylesheet" href="../../../assets/fonts/feather-font/css/iconfont.css">
  <link rel="stylesheet" href="../../../assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="../../../assets/css/demo2/style.css">
<link rel="shortcut icon" href="../../../assets/images/favicon.png" />
@extends('admin.admin_dashbord')
@section('title','admin change passaword')
@section('contenu')



<div class="page-content">

    <div class="row profile-body">
      <!-- left wrapper start -->
      <div class="d-none d-md-block col-md-4 col-xl-3 left-wrapper">
        <div class="card rounded">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap-column">

                <div>
                    <img class="wd-100 rounded-circle" src="{{ (!empty($profileData->photo))?
                     url('assets/admin_images/'.$profileData->photo) : url('assets/images/login.png') }}">
                    <span class="h4 ms-3 ">{{ $profileData->username }}</span>
                </div>
            </div>

            <div class="mt-3">
              <label class="tx-11 fw-bolder mb-0 text-uppercase">Name</label>
              <p class="text-muted">{{ $profileData->name }}</p>
            </div>
            <div class="mt-3">
              <label class="tx-11 fw-bolder mb-0 text-uppercase">Email</label>
              <p class="text-muted">{{ $profileData->email }}</p>
            </div>
            <div class="mt-3">
              <label class="tx-11 fw-bolder mb-0 text-uppercase">Phone</label>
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
        <div class="card-body">
            <h6 class="card-title">change password</h6>

            <form class="forms-sample" method="POST" action="{{ route("admin.update.password") }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="old_password" class="form-label">Old password</label>
                    <input type="password" id="old_password" autocomplete="off"  class="form-control"
                    @error('old_password') is-invalid @enderror name="old_password" >
                </div>
                @error('old_password')
                   <span class="text-danger">{{ $message }}</span>
                @enderror

                <div class="mb-3">
                    <label for="new_password" class="form-label">new password</label>
                    <input type="password"  id="new_password" autocomplete="off" class="form-control"
                    @error('new_password') is-invalid @enderror name="new_password" >
                </div>
                @error('new_password')
                <span class="text-danger">{{ $message }}</span>
                @enderror

                <div class="mb-3">
                    <label for="new_password_confirm" class="form-label">confirm new password</label>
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

<script src="../../../assets/vendors/core/core.js"></script>
<script src="../../../assets/vendors/feather-icons/feather.min.js"></script>
<script src="../../../assets/js/template.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" ></script>
