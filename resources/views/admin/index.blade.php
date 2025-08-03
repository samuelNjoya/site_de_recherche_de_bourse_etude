@extends('admin.admin_dashbord')
@section('title','index dadmin')
@section('contenu')
<!-- partial -->




    <!-- partial -->
<div class="page-content">






<div class="row">
  <div class="col-lg-10 col-xl-10 stretch-card">
    <div class="card">
      <div class="card-body">
        <h1 class="text-center">Bienvenu a l'espace administrateur</h1>
      </div>
    </div>
</div>
</div> <!-- row -->
<h1 class="text-center">Liste des utilisateurs</h1>

<table class="table table-stripied">
    <thead>
        <tr>
            <th>#</td>
            <th>nom</th>
            <th>Email</th>
            <th>Mot de passe</th>
            <th>role</th>
            <th>statut</th>
            <th>Date d'enregistrement</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($postulants as $ptl)
            <tr>
                <th>{{ $ptl->id }}</th>
                <td>{{ $ptl->name }}</td>
                <td>{{ $ptl->email }}</td>
                <td>{{ $ptl->password }}</td>
                <td>{{ $ptl->role }}</td>
                <td>{{ $ptl->status }}</td>
                <td>{{ $ptl->created_at }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="panination-postulant my-4">
     {{ $postulants->links() }}
</div>

</div>

@foreach ($postulants as $commentaire)
        {{-- <div class="col-sm-12 col-md-6 col-lg-4 " data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-delay="50">
            <div class="contents text-center ">
                {{-- <div class="contents-img">
                    <img src="../../ASSETS/img_projet/Etudiant seule/es3.png" alt="">
                </div> 
                <div class="contents-text">

                  <h2>{{ $commentaire->usercmt->name }}</h2>
                     <span>{{ $commentaire->usercmt->email }}</span>

                    <p><i class="fa-solid fa-quote-left"></i>
                        {{ $commentaire->libellecmt }}
                        <i class="fa-solid fa-quote-right"></i>
                    </p>
                    <span class="text-secondary"> <p>{{ date('d-m-Y',strtotime($commentaire->created_at)) }}</p></span>
                </div>
            </div>
        </div> --}}
    @endforeach
@endsection


