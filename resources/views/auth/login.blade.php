{{--

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="login" :value="__('Email/Name/Phone')" />
            <x-text-input id="login" class="block mt-1 w-full" type="texte" name="login" :value="old('login')"
             required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

{{-- @extends('BourseT.menu.headerFooter')
@section('contenu')

<!-- vide --> <div class="vide"></div>


<div class="container my-5">

    <div class="row shadow">

         <!-- formulaire de connexion -->
        <div class="col-lg-6 col-md-6 col-sm-12">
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
            {{-- <form action="{{ route('login') }}" method="POST" class="my-3">
                @csrf

                <label for="" class="form-label ">email <span class="text-primary">*</span></label>
                <div class="input-group mb-3">
                  <span class="input-group-text">
                    <i class="fa fa-envelope"> </i>
                  </span>
                  <input type="email" class="form-control" name="login" :value="old('login')" placeholder="e.g : samuelnjoya08gmail.com" required>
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
               @if (Route::has('password.request'))
               <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                   {{ __('Forgot your password?') }}
               </a>
           @endif
          </form>
        </div>

          <!-- image à coté du formulaire de connexion -->
          <div class="img-contact col-lg-6 col-md-6 col-sm-12">
            <img src="../ASSETS/img_projet/img8.png" alt="" class="w-100 h-100">
         </div>


    </div>
</div>


@endsection --}} --}}
