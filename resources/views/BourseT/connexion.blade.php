@extends('BourseT.menu.headerFooter')
@section('contenu')

<!-- vide --> <div class="vide"></div>


<div class="container my-5">

    <div class="row ">

         <!-- formulaire de connexion shadow-->
        <div class="col-lg-6 col-offset-4 col-md-6 col-sm-12">
            <h3 class="text-center fw-bold">connexion</h3>
            @if (Session::has('error'))
            <div class="alert alert-danger" role="alert">
                {{ Session::get('error') }}
            </div>
            @endif
            {{-- @if (Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
            @endif --}}
            <form action="{{ route('loginPostulant') }}" method="POST" class="my-3">
                @csrf

                <label for="" class="form-label ">email <span class="text-primary">*</span></label>
                <div class="input-group mb-3">
                  <span class="input-group-text">
                    <i class="fa fa-envelope"> </i>
                  </span>
                  <input type="email" class="form-control" name="email" placeholder="e.g : samuelnjoya08gmail.com" required>
                </div>
                <label for="mdp" class="form-label ">Mot de pass <span class="text-primary">*</span></label>
                <div class="input-group mb-4">
                  <span class="input-group-text">
                    <i class="fa fa-key"> </i>
                  </span>
                  <input type="password" class="form-control" id="mdp" name="password" placeholder="" required>
                </div>

               <div class="text-center">
                 <button type="submit" class="btn-lg btn-model-connecter w-100" >connexion</button>
               </div>
               <a class="p-4 mt-3" href="{{route('admin.login') }}">se connecter en tant que admin</a>
          </form>
        </div>

          {{-- <!-- image à coté du formulaire de connexion -->
          <div class="img-contact col-lg-6 col-md-6 col-sm-12">
            <img src="../ASSETS/img_projet/img8.png" alt="" class="w-100 h-100">
         </div> --}}

    </div>
</div>


@endsection
