<!DOCTYPE html>

<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">


    <link rel="stylesheet" href="../../assets/STYLE/global_style.css">
    <link rel="stylesheet" href="../../../bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="../../../fontawesome/css/solid.css">
    <link rel="stylesheet" href="../../../fontawesome/css/fontawesome.css">
	<title>admin login</title>






</head>
<body>
    <div class="container my-5">

        <h3 class="my-3 fw-bold text-center">Page de connexion d'administrateur</h3>
        @if (Session::has('error'))
        <div class="alert alert-danger" role="alert">
            {{ Session::get('error') }}
        </div>
        @endif

        <div class="row shadow">
             <!-- image à coté du formulaire de connexion -->
             <div class="img-contact col-lg-6 col-md-6 col-sm-12">
                <img src="../ASSETS/img_projet/img14.png" alt="" class="w-100 h-100">
             </div>

             <!-- formulaire de connexion -->

            <div class="col-lg-6 col-md-6 col-sm-12  my-4">
                @if (Session::has('error'))
                <div class="alert alert-danger" role="alert">
                    {{ Session::get('error') }}
                </div>
                @endif
                <h2 class="text-dark text-center my-4">se connecter</h2>
                <form class="forms-sample  my-4" method="POST" action="{{ route('login') }}">
                    @csrf

                    <label for="email" class="form-label ">Email <span class="text-primary">*</span></label>
                    <div class="input-group mb-4">
                      <span class="input-group-text">
                        <i class="fa fa-envelope"> </i>
                      </span>
                      <input type="text" class="form-control" id="login" name="login" placeholder="e.g : samuelnjoya08gmail.com">
                    </div>
                    <label for="mdp" class="form-label ">Mot de pass <span class="text-primary">*</span></label>
                    <div class="input-group mb-4">
                      <span class="input-group-text">
                        <i class="fa fa-key"> </i>
                      </span>
                      <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" placeholder="Password">
                    </div>

                   <div class="text-center">
                     <button type="submit" name="submit" class="btn-model w-100 fw-bold" >se connecter</button>
                   </div>
                 </form>
            </div>



        </div>
    </div>
    <!-- end admin login -->




</body>
</html>
