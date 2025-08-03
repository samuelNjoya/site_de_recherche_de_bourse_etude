@extends('BourseT.menu.headerFooter')
@section('contenu')

<!-- vide --> <div class="vide"></div>


<div class="container my-5">

    <div class="row shadow">

         <!-- formulaire de connexion -->
        <div class="col-lg-6 col-md-6 col-sm-12">
            @if(Session::has('success'))
            <div class="alert alert-success text-light text-center m-2" role="alert">
              {{ Session::get('success') }}
            </div>
            @endif
            @if(Session::has('error'))
            <div class="alert alert-danger text-light text-center m-2" role="alert">
              {{ Session::get('error') }}
            </div>
            @endif
            {{--  --}}
            <h2 class="text-dark text-center">S'inscrire</h2>
            <form action="{{ route('inscriptionPostulant.store') }}" method="post" class="my-3">
                @csrf
                <label for="nom" class="form-label">Nom<span class="text-primary">*</span></label>
                <div class="input-group mb-4">
                   <span class="input-group-text">
                     <i class="fa fa-user"></i>
                   </span>
                    <input type="text" class="form-control" name="name" id="nom" placeholder="votre nom" required>
                </div>
                <label for="email" class="form-label ">Email <span class="text-primary">*</span></label>
                <div class="input-group mb-4">
                  <span class="input-group-text">
                    <i class="fa fa-envelope"> </i>
                  </span>
                  <input type="email" class="form-control" name="email" id="email" placeholder="e.g : samuelnjoya08gmail.com" required>
                </div>
                <label for="mdp" class="form-label ">Mot de pass <span class="text-primary">*</span></label>
                <div class="input-group mb-4">
                  <span class="input-group-text">
                    <i class="fa fa-key"> </i>
                  </span>
                  <input type="password" name="password" class="form-control" id="mdp" placeholder="" required>
                </div>
                {{-- <label for="cmdp" class="form-label ">confirmer mot de pass <span class="text-primary">*</span></label>
                <div class="input-group mb-4">
                  <span class="input-group-text">
                    <i class="fa fa-key"> </i>
                  </span>
                  <input type="password" name="confirmPassword" class="form-control" id="cmdp" placeholder="" >
                </div> --}}

               <div class="text-center">
                 <button  class="btn-model w-100 fw-bold" >s'inscrire</button>
               </div>
             </form>
        </div>

          <!-- image à coté du formulaire de connexion -->
          <div class="img-contact col-lg-6 col-md-6 col-sm-12">
            <img src="../ASSETS/img_projet/img8.png" alt="" class="w-100 h-100">
         </div>

    </div>
</div>


@endsection
