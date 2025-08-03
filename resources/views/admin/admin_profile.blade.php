@extends('admin.admin_dashbord')
@section('title','admin profile')
@section('contenu')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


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
              <label class="tx-11 fw-bolder mb-0 text-uppercase">Nom</label>
              <p class="text-muted">{{ $profileData->name }}</p>
            </div>
            <div class="mt-3">
              <label class="tx-11 fw-bolder mb-0 text-uppercase">Email</label>
              <p class="text-muted">{{ $profileData->email }}</p>
            </div>
            <div class="mt-3">
              <label class="tx-11 fw-bolder mb-0 text-uppercase">Telephone</label>
              <p class="text-muted">{{ $profileData->phone }}</p>
            </div>


          </div>
        </div>
      </div>


      <div class="card col-md-8">
        <div class="card-body">
            <h6 class="card-title">Modifier profile</h6>

            <form class="forms-sample" method="POST" action="{{ route("admin.profile.update") }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" autocomplete="off"
                     placeholder="Username" name="username" value="{{ $profileData->username }}">
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="name" autocomplete="off"
                     placeholder="Name" name="name" value="{{ $profileData->name }}">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" autocomplete="off"
                     placeholder="samuelnjoya08@gmail.com" name="email" value="{{ $profileData->email }}">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Telephone</label>
                    <input type="text" class="form-control" id="name" autocomplete="off"
                     name="phone" value="{{ $profileData->phone }}">
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">photo</label>
                    <input type="file" name="photo" class="form-control" id="image" autocomplete="off">
                </div>
                <div class="mb-3">
                    <img id="showImage" class="wd-75 rounded-circle" src="{{ (!empty($profileData->photo))?
                        url('assets/admin_images/'.$profileData->photo) : url('assets/images/login.png') }}">
                </div>




                  <button type="submit" class="btn btn-primary me-2">Sauvegader</button>

              </form>
        </div>
      </div>

    </div>
 </div>

 <script>
    $(document).ready(function(){
        $('#image').change(function(){
            var reader = new FileReader();
            reader.onload = function(e){
                $("#showImage").attr('src', e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        })
    })
 </script>
@endsection
