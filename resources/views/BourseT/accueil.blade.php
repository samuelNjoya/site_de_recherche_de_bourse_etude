

@extends("BourseT.menu.headerFooter")
@section("contenu")
  <!-- vide --> <div class="vide"></div>
  <!-- caroussel -->
  <div class="containt_carousel">
    <div id="carouselExampleDark" class="carousel carousel-dark slide">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active" data-bs-interval="2500">
            <img src="../ASSETS/img_projet/img5.png" class="img d-block w-100 h-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <h5>Etudiez dans les meilleurs universités <br> et écoles du monde </h5>
              <p>Nous vous accompagnerons dans les differents phases de votre projet.</p>
              <p>commencer avec une consultation gratuite</p>
                                <!-- Button trigger modal -->
                <a type="button" class="btn-model" href="{{ route('commentaires.index') }}">
                  ce que les gens pensent de nous
                </a>
            </div>
          </div>
          <div class="carousel-item" data-bs-interval="2500">
            <img src="../ASSETS/img_projet/img3.png" height="70%" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <h5>En quête de financement pour poursuivre mes études, <br> je suis à la recherche de bourses d'études disponibles.</h5>
              <p>Toute aide serait grandement appréciée !</p>
                   <!-- Button trigger modal -->
                   <a type="button" class="btn-model" href="{{ route('commentaires.index') }}">
                    ce que les gens pensent de nous
                   </a>
            </div>
          </div>
          <div class="carousel-item">
            <img src="../ASSETS/img_projet/img6.png" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <h5 class="text-in-carousel">Une éducation de qualité est à portée de main! Découvrez nos bourses d'étude <br> et ouvrez la porte à un avenir brillant.</h5>
              <p>Postulez dès aujourd'hui!</p>
                   <!-- Button trigger modal -->
                   <a type="button" class="btn-model" href="{{ route('commentaires.index') }}">
                    ce que les gens pensent de nous
                   </a>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>


     <div class="container mb-5" data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-in-out">
      <div class=" p-5">
        <h1 class="text-dark text-center fw-bold mb-5 display-4">Destinations recentes</h1>
        <p class="text-center mt-3">
          Nous avons aidé des centaines d’étudiants à se créer
          un avenir brillant dans différents pays. C’est maintenant votre tour.
      </p>
        <div class="barre-verte "></div>
    </div>
    </div>


    <!-- destination recente -->
       <div class="font-bleu-content">
           <div class="content-pays-destination">
               <div class="pays col-sm-12 col-md-4 col-lg-4">
                   <img src="../ASSETS/img_projet/pays/angleterre.png" alt="">
                   <p class="text-center fw-400">Angleterre</p>
               </div>
               <div class="pays col-sm-12 col-md-4 col-lg-4">
                <img src="../ASSETS/img_projet/pays/canada.png" alt="">
                <p class="text-center fw-400">Canda</p>
               </div>
                <div class="pays col-sm-12 col-md-4 col-lg-4">
                  <img src="../ASSETS/img_projet/pays/france.png" alt="">
                  <p class="text-center fw-400">France</p>
               </div>
                <div class="pays col-sm-12 col-md-4 col-lg-4">
                  <img src="../ASSETS/img_projet/pays/australie.png" alt="">
                  <p class="text-center fw-400">Australie</p>
               </div>
                <div class="pays col-sm-12 col-md-4 col-lg-4">
                  <img src="../ASSETS/img_projet/pays/usa.png" alt="">
                  <p class="text-center fw-400">USA</p>
                </div>
                <div class="pays col-sm-12 col-md-4 col-lg-4">
                  <img src="../ASSETS/img_projet/pays/italie.png" alt="">
                  <p class="text-center fw-400"> Italie</p>
                </div>
           </div>
       </div>
                    <!--********* nous aimerons entendre vos commentaire ************ -->
               <div class="container my-5">
                <div class="block-titre-partenaire text-center" data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-in-out">
                  <h1 class="text-dark text-center fw-bold mb-5 display-4">Nous aimerons entendre vos commentaires</h1>
                  <div class="barre-verte mb-5"></div>
                </div>
                   <div class="row ">
                         <!--  -->
                         <div class="col-lg-6 col-md-6 col-sm-12 d-flex align-items-center justify-content-center  fs-5">
                             <p class="">
                              "Bourses d'étude ouvertes à tous! Si vous avez une passion pour l'apprentissage et la réussite, ne manquez pas cette occasion unique de poursuivre vos études grâce à notre soutien financier."
                                <br><br>
                              "Développez vos compétences et votre expertise grâce à notre programme de bourses d'étude. Faites partie d'une communauté d'apprenants exceptionnels et préparez-vous à un avenir prometteur."
                              <br><br>
                              Nous aimerons entendre vos commentaires<br><br>
                              <a class="btn-model my-3 mx-3 lien" href="{{ route('contact') }}">Partagez avec nous !</a>
                             </p>

                         </div>
                           <!-- image à coté du texte-->
                       <div class="img-contact col-lg-6 col-md-6 col-sm-12">
                             <img src="../ASSETS/img_projet/img7.png" alt="" class="w-100 h-100">
                       </div>

                  </div>
              </div>

            {{-- @foreach ($commentairess as $commentaire)
            <div>
                <h4>{{ $commentaire->usercmt->name }}</h4>
                <h4>{{ $commentaire->usercmt->email }}</h4>
                <p>{{ $commentaire->libellecmt }}</p>
                <p>{{ $commentaire->created_at }}</p>
            </div>
          @endforeach --}}
          {{-- @if(isset($commentairess))
            @foreach($commentairess as $comment)
                <p>{{ $comment->libellecmt }}</p>
            @endforeach
            @else
            <p>bonjour</p>
          @endif --}}
                   <!--********* nos partenaire ************ -->

      <section id="partanaire" class="container my-4">
       <div class="block-titre-partenaire text-center" data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-in-out">
            <h1 class="text-dark text-center fw-bold mb-5 display-4">Nos partenaires</h1>
            <p class="text-muted">
                Nos dix années de partenariat se traduisent par le nombre de relations
                que nous avons établies
                avec des institutions de premier plan dans le monde entier.
            </p>
            <div class="barre-verte mb-5"></div>
       </div>
        <div class="card">
            <div class="row m-0 py-5">
                <img src="../ASSETS/img_projet/p1.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../ASSETS/img_projet/p2.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../ASSETS/img_projet/p3.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../ASSETS/img_projet/p4.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../ASSETS/img_projet/p5.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../ASSETS/img_projet/p6.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
            </div>

         </div>

    </section>

@endsection
