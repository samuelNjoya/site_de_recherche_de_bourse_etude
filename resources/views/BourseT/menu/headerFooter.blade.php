<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/STYLE/global_style.css">
    <link rel="stylesheet" href="../../../bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="../../../fontawesome/css/solid.css">
    <link rel="stylesheet" href="../../../fontawesome/css/fontawesome.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" ></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" >
     <!--   lien du l'animation au scrole    -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!--   script bootstrap et script de  l'animation au scrole    -->
    <script src="{{asset('../../bootstrap/js/bootstrap.bundle.js')}}"></script>
    <script>
      AOS.init();
    </script>
    <title>@yield('title')</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" ></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" >
</head>
<body>

    <!--    *****************     header   *******************      -->
   <header>
    <div class="Flash-info">
        <div class="bg-vert">Flash info</div>
        <div class="cote-defilement-text"> <marquee behavior="" direction="">Participez au SEEDUC 2023 les 14 et 15 avril 2023 et décrochez votre admission dans les meilleurs écoles et universités en France, Canada, Angleterre et Etats Unis.</marquee></div>
   </div>
    <div>
    <nav class="navbar navbar-expand-md navbar-light  bg-light">
        <div class="container">
          <a class="navbar-brand " href="#"><img class="logo-img" src="../ASSETS/logo.png" alt=""></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarCollapse">
            <ul class="navbar-nav ms-auto mb-2 mb-md-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="{{ route('accueil') }}">Accueil</a>
              </li>

              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                  Bourse
                </a>
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="{{ route('touteBourse') }}">toutes les bourses</a></li>
                  <li><a class="dropdown-item" href="{{ route('BEcomplete') }}">Complète</a></li>
                  <li><a class="dropdown-item" href="{{ route('BEincomplete') }}">Partielle</a></li>
                  {{-- <li><hr class="dropdown-divider"></li> --}}
                  {{-- <li><a class="dropdown-item" href="{{ route('theses_etude.accueil') }}">Thèse</a></li> --}}
                </ul>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="{{ route('partenaire') }}">Nos partenaires</a>
              </li>
              <li class="nav-item">
                <a class="nav-link " aria-current="page" href="{{ route('blog') }}">Blog</a>
              </li>
              <li class="nav-item">
                <a class="nav-link " aria-current="page" href="{{ route('contact') }}">contact</a>
              </li>
            </ul>


              <button type="button" class="btn-model-connecter mx-3" >
                <a href="{{ route('loginPostulantGet') }}" class="lien-inscription">connexion</a>
              </button>


              <button type="button" class="btn-model" >
               <a href="{{ route('register') }}" class="lien-inscription">s'inscrire</a>
              </button>


          </div>
        </div>
      </nav>
    </div>

   </header>



  <!-- Modal -->
  <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">

    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5 text-center text-primary" id="staticBackdropLabel">connexion</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @if (Session::has('error'))
            <div class="alert alert-danger" role="alert">
                {{ Session::get('error') }}
            </div>
            @endif
            @if (Session::has('success'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('success') }}
            </div>
            @endif
            <form action="{{ route('loginPostulant') }}" method="post" class="my-3">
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
                 <button type="submit" class="btn-lg btn-model-connecter w-100" name="submit">connexion</button>
               </div>
          </form>
        </div>

      </div>
    </div>
  </div>

@yield('contenu')

    <!--********* footer ************ -->
    <div class="footer p-5">
        <div class="aside">
           <div class="aside1">
              <h2>canaux</h2>
              <p>Maison</p>
              <p>Recherche de bourse</p>
              <p>Aide financière</p>
              <p>Blog</p>
              <p>soumettre une bourse</p>
              <p>ressourse</p>
           </div>
            <div class="aside1">
              <h2>bourse d'etude</h2>
              <p>Recherche de bourse </p>
              <p>Repertoire de bourse</p>
              <p>bourse pour femme</p>
              <p>bourse de redaction</p>
              <p>bourse d'edude en floride</p>
              <p>bourse d'etude en soin infirmier</p>
            </div>
            <div class="aside1">
              <h2>collège</h2>
              <p>Recherche de collège</p>
              <p>Preparation au collège</p>
              <p>Aide financière</p>
              <p>Prêts étudiants</p>
              <p>partenariats collégiaux</p>
            </div>
            <div class="aside1">
              <h2>aide</h2>
              <p>FAQ</p>
              <p>Mise en relation</p>
              <p>A propos de nous</p>
              <p>Contactez-nous</p>
              <p>Plan du site</p>
              <p>opportunités de carrière</p>
              <p>Partenariats</p>
            </div>
        </div>
        <div class="aside-bottom">
          <p class="text-center text-muted">Rechercher vos bourses d'etudes ici</p>
          <p class="text-center text-muted">copyright 2023-2024</p>

        </div>
    </div>
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" ></script> --}}
    {{-- <script rel="stylesheet" href="../../../bootstrap/js/bootstrap.bundle.min.js"> </script> --}}
      <script>
        AOS.init();
      </script>
  </body>
  </html>
