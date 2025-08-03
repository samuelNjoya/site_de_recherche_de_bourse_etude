<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"  />

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      {{-- <img src="{{asset('dist/img/AdminLTELogo.png" alt="AdminLTE Logo')}}" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
      <span class="brand-text font-weight-light">Espace utilisateur</span>
    </a>

    @php
         $id = Auth::user()->id;
         $profileData = App\Models\User::find($id);
    @endphp

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional)  user-panel -->
      <div class="mt-3 pb-3 mb-3">
        <div class="image">
          <img width="120px" height="120px" src="{{ (!empty($profileData->photo))?
            url('assets/admin_images/'.$profileData->photo) : url('assets/images/login.png') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info ">
          <a href="#" class="d-block">{{ $profileData->name }}</a>
        </div>
        <div class="info ">
            <a href="#" class="d-block">{{ $profileData->email }}</a>
          </div>
      </div>

      <!-- SidebarSearch Form -->
      {{-- <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div> --}}

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- les icons -->

          {{-- <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Forms
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">

              <li class="nav-item">
                <a href="pages/forms/advanced.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Advanced Elements</p>
                </a>
              </li>
            </ul>
          </li> --}}






          <li class="nav-item">
            <a href="{{route('postulant.profile') }}" class="nav-link">
                <i class="fa fa-user"></i>
              <p>Profile</p>
            </a>
          </li>
          <li class="nav-item mb-4">
            <a href="{{route('postulant.change.password') }}" class="nav-link">
              <i class="fa-solid fa-lock"></i>
              <p>changer mot de passe</p>
            </a>
          </li>

          <li class="nav-item mt-4">
            <a href="{{route('postulant.logout') }}" class="nav-link">
              <i class="fa-solid fa-right-from-bracket"></i>
              <p>Se deconecter</p>
            </a>
          </li>

        </ul>
      </nav>

      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
