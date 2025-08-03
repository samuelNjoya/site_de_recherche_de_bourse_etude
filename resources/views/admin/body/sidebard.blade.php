<nav class="sidebar">
    <div class="sidebar-header">
      <a href="#" class="sidebar-brand">
        Espace<span>Admin</span>
      </a>
      <div class="sidebar-toggler not-active">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
    <div class="sidebar-body">
        @php
            $id = Auth::user()->id;
            $profileData = App\Models\User::find($id);
        @endphp

<!-- Sidebar user panel (optional)  user-panel mt-3 pb-3 mb-3-->
   <div class="container mx-4">
        <div class="image mb-2">
            <img width="120px" height="120px" class="rounded-circle" src="{{ (!empty($profileData->photo))?
                url('assets/admin_images/'.$profileData->photo) : url('assets/images/login.png') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
           <a href="#" class="d-block fs-3">{{ $profileData->name }}</a>
        </div>
        <div class="info">
            <a href="#" class="d-block fs-4">{{ $profileData->email }}</a>
        </div>
  </div>

      <ul class="nav">

        {{-- <li class="nav-item my-1">
          <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <i class="link-icon" data-feather="box"></i>
            <span class="link-title fs-4">Accueil admin</span>

          </a>
        </li> --}}



        <li class="nav-item my-1">
            <a href="{{ route('admin.dashboard') }}">
              <i class="fa fa-home"></i>
              <span class="link-title fs-4">Accueil admin</span>
            </a>
        </li>

        <li class="nav-item ">
          <a href="{{ route("admin.profile")}}">
            <i class="nav-icon fa fa-user"></i>
            <span class="link-title fs-4">profile</span>
          </a>
        </li>

        <li class="nav-item my-1">
            <a href="{{ route("offres_etude.create")}}">
              <i class="fa-duotone fa-plus"></i>
              <span class="link-title fs-4">Ajouter une bourse</span>
            </a>
        </li>
        <li class="nav-item my-1">
          <a href="{{ route("offres_etude.index") }}">
            <i class="fa-regular fa-border-all"></i>
            <span class="link-title fs-4">toutes les Bourse</span>
          </a>
        </li>
        <li class="nav-item my-1">
          <a href="{{route('theses_etude.create')}}">
            <i class="fa-duotone fa-plus"></i>
            <span class="link-title fs-4">Ajouter une thèse</span>
          </a>
      </li>
      <li class="nav-item my-1 mb-4">
          <a href="{{route('theses_etude.index')}}">
            <i class="fa-regular fa-border-all"></i>
            <span class="link-title fs-4">toutes les thèses</span>
          </a>
      </li>



        <li class="nav-item mt-4">
          <a href="{{ route("admin.logout")}}">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span class="link-title fs-4 ms-1">Deconnexion</span>
          </a>
        </li>
      </ul>
    </div>
  </nav>
