{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

@extends('BourseT.menu.headerFooter')
@section('contenu')

<!-- vide --> <div class="vide"></div>


<div class="container my-5">

    <div class="row shadow">

         <!-- formulaire de connexion -->
        <div class="col-lg-6 col-md-6 col-sm-12">
            {{-- @if(Session::has('success'))
            <div class="alert alert-success text-light text-center m-2" role="alert">
              {{ Session::get('success') }}
            </div>
            @endif
            @if(Session::has('error'))
            <div class="alert alert-danger text-light text-center m-2" role="alert">
              {{ Session::get('error') }}
            </div>
            @endif --}}
            {{-- {{ route('inscriptionPostulant.store') }} --}}
            <h2 class="text-dark text-center fw-bold">S'inscrire</h2>
            <form method="POST" action="{{ route('register') }}" class="my-3">
                @csrf

                <label for="nom" class="form-label">Nom<span class="text-primary">*</span></label>
                <div class="input-group mb-4">
                   <span class="input-group-text">
                     <i class="fa fa-user"></i>
                   </span>
                    <input type="text" class="form-control" name="name" :value="old('name')" id="nom" placeholder="votre nom" required>
                </div>
                <label for="email" class="form-label ">Email <span class="text-primary">*</span></label>
                <div class="input-group mb-4">
                  <span class="input-group-text">
                    <i class="fa fa-envelope"> </i>
                  </span>
                  <input type="email" class="form-control" name="email" id="email" :value="old('email')" placeholder="e.g : samuelnjoya08gmail.com" required>
                </div>
                <label for="mdp" class="form-label ">Mot de passe <span class="text-primary">*</span></label>
                <div class="input-group mb-4">
                  <span class="input-group-text">
                    <i class="fa fa-key"> </i>
                  </span>
                  <input type="password" name="password" class="form-control" id="mdp" required>
                </div>
                <label for="cmdp" class="form-label ">confirmer mot de passe <span class="text-primary">*</span></label>
                <div class="input-group mb-4">
                    <span class="input-group-text">
                        <i class="fa fa-key"> </i>
                    </span>
                        <x-text-input id="password"
                        type="password"
                        name="password_confirmation"
                        required autocomplete="new-password" class="form-control" />

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>





               <div class="text-center">
                 <button type="submit"  class="btn-model w-100 fw-bold" >s'inscrire</button>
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
