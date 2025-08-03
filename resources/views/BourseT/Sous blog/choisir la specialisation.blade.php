@extends('BourseT.menu.headerFooter')
@section('contenu')

  
   <!-- vide --><div class="vide"></div>
  <!-- Modal -->
  <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5 text-center text-primary" id="staticBackdropLabel">s'inscrire</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
        
            <form action="" method="post" class="my-3">
                <label for="" class="form-label">username <span class="text-primary">*</span></label>
                <div class="input-group mb-3">
                   <span class="input-group-text">
                     <i class="fa fa-user"></i>
                   </span>
                    <input type="text" class="form-control" placeholder="username">
                </div>
                <label for="" class="form-label ">email <span class="text-primary">*</span></label>
                <div class="input-group mb-3">
                  <span class="input-group-text">
                    <i class="fa fa-envelope"> </i>
                  </span>
                  <input type="text" class="form-control" placeholder="e.g : samuelnjoya08gmail.com">
                </div>
        
              
               <div class="text-center">
                 <button type="submit" class="btn-lg btn btn-primary w-100" name="submit">s'inscrire</button>
               </div>
          </form>
        </div>
       
      </div>
    </div>
  </div>

        
 <div class="div"></div>
 

      <div class="baniere-comment-obtenir-bourse  p-5 mb-3">
       
        <h1 class="text-white mt-5 fw-bold">Étudier à l’étranger : Comment bien choisir <br> votre spécialisation</h1>
        <div class="barre-verte-bourse "></div>
        <p class="text-content text-white mt-3 py-3">
            Le choix de votre filière ou spécialisation d’étude à l’étranger n’est pas une chose à prendre à la légère. Voici les 4 étapes clés à suivre.  
        </p>
      </div>
    


    <div class="container mt-5">
        <div class="partie-content row">
            <div class="partie-fixe col-lg-4 col-md-4  col-sm-12">
                 <!--********* debut tous les liens ************ -->
               @include('BourseT.tousLesLiens')
               <!--********* fin tous les liens ************ -->
            </div>

            <div class="col-lg-8 col-md-8 col-sm-12">
                <div class="img-parti">
                    <img src="../ASSETS/img_projet/Etudiant seule/es6.png" alt="" class="img-fluid w-100">
                    <div class="info-image">
                       <h2>
                        Étudier à l’étranger : Comment bien choisir votre spécialisation
                       </h2>
                    </div>
                </div>

                <div class="information-bourse w-100 bg-light ">
                   <p>
                    Comme vous pouvez vous y attendre, le choix de votre filière ou spécialisation d’étude à l’étranger n’est pas une chose à prendre à la légère. Il s’agit d’un exercice qui exige de vous beaucoup de réflexion et la prise en compte de plusieurs facteurs. 

                    Lorsque vous devrez choisir la spécialisation pour votre projet d’études à l’étranger, ayez à l’esprit que faire le choix d’une filière de formation ou d’une spécialisation est déterminant pour votre avenir professionnel.
                    
                    Comment choisir votre spécialité de formation pour vos études à l’étranger ?
                    
                    En respectant scrupuleusement les 4 étapes de cet article, vous pourrez choisir en toute aisance la spécialisation qui vous convient le mieux.
                  </p>

                  <h2 class="fw-bold display-5 my-5">  Comment bien  choisir  votre spécialisation</h2>

                   <ol>
                    
                        <li> Identifiez vos centres d’intérêts, vos valeurs et vos passions</li>
                        <p class="my-3">
                        La première étape dans le choix de votre spécialisation est d’identifier les domaines et les secteurs qui vous intéressent. 
                      </p>
                        <p class="my-3">
                        Avant toute chose il est important pour vous de choisir une spécialisation qui corresponde à vos passions, intérêts et valeurs.
                      </p>
                        <p class="my-3">
                            Choisir une spécialisation en fonction de vos intérêts
                          </p>
                            <p class="my-3">
                        Tout professionnel de l’orientation académique vous dira de choisir une spécialisation qui cadre avec vos centres d’intérêts. Vos intérêts sont un excellent moyen pour déterminer la spécialisation qui vous convient le mieux.
                      </p>
                        <p class="my-3">
                            Choisir une spécialisation en fonction de vos valeurs
                          </p>
                            <p class="my-3">
                        Faire le choix d’une spécialisation en tenant en compte ce en quoi vous croyez vous conduira à un travail gratifiant et encourageant.
                      </p>
                        <p class="my-3">
                            Choisir une spécialisation en fonction de vos passions 
                          </p>
                            <p class="my-3">
                        Choisir une filière en fonction de vos passions est le meilleur choix que vous puissiez faire. Suivre vos passions, quelles qu’elles soient, est l’une des meilleures façons de choisir une spécialisation. 
                       </p>
                        <p class="my-3">
                        En choisissant une filière qui sied avec vos passions, vous serez plus engagé et motivé à aller jusqu’au bout de votre cursus.
                      </p>
                        <li> : Pensez à l’avenir</li>
                        <p class="my-3">
                        Choisir une filière de formation ne se limite pas seulement à faire un choix en fonction de vos intérêts, passions ou valeurs. Vous devez également effectuer le choix de votre spécialisation  en pensant à l’avenir, à votre avenir.
                      </p>
                        <p class="my-3">
                        Pour celà, vous devez vous poser plusieurs questions à savoir :
                        
                            Apprécierez-vous encore cette filière dans quelques années ?
                            Quel est le taux d’employabilité ?
                            Quel est le gain moyen mensuel ? 
                            Va-t-elle survivre à l’évolution technologique ?
                          </p>
                         <p class="my-3">   
                        Une fois que vous aurez trouvé des réponses à ces différentes questions vous serez à même de choisir une spécialité qui débouchera sur un métier d’avenir et gratifiant pour vous.
                        <li> : Faites le choix de votre école ou université</li>
                        <p class="my-3">
                        Le choix de votre université est déterminant pour la suite de votre carrière professionnelle. Une bonne université et un bon cadre de vie sont les clés du succès de votre projet d’études à l’étranger.
                       </p>
                        <p class="my-3">
                        C’est la raison pour laquelle il est conseillé de prendre son temps et de faire des recherches préliminaires sur des différentes universités de votre pays d’accueil. Il vous est également conseillé de vous renseigner sur les différentes filières ou spécialités et le programme de formation. Celà vous évitera d’abandonner vos études en cours de route.
                       </p>
                        <p class="my-3">
                        À ce niveau, le cabinet de conseil et de mobilité à l’étranger vous permet de trouver la bonne école en fonction de votre projet d’étude, ce qui vous évite des pertes de temps et de moyens.
                        <li> : Obtenez de l’aide en cas de doute</li>
                        <p class="my-3">
                        En cas de doute sur la spécialisation à choisir pour vos études à l’étranger, vous devez demander l’avis d’un spécialiste de l’orientation. Ce spécialiste vous offrira des conseils sur la spécialisation qui vous convient. 
                      </p>
                        <p class="my-3">
                        Vous pouvez également prendre l’avis de vos proches. Prendre l’avis de vos proches (parents et amis). Vos amis par exemple sont souvent d’une grande source d’inspiration et d’idées. Ils vous connaissent et partagent votre quotidien. Prendre en compte leurs avis et suggestions sera un plus pour vous.
                      </p>
                        <p class="my-3">
                        En respectant ces différentes étapes vous pourrez choisir la spécialisation qui conviendra à votre profil et à vos aspirations.
                      </p>
                        
                   </ol>
                </div>
                 <div class="petite-barre-noire my-5"></div>
                  <div class="partarger-article">
                      <span>partargez l'article</span>
                      <img src="../../ASSETS/img_projet/reseau/facebook_48px.png" alt="">
                      <img src="../../ASSETS/img_projet/reseau/instagram_logo_48px.png" alt="">
                      <img src="../../ASSETS/img_projet/reseau/telegram_app_48px.png" alt="">
                      <img src="../../ASSETS/img_projet/reseau/twitter_48px.png" alt="">
                      <img src="../../ASSETS/img_projet/reseau/whatsapp_48px.png" alt="">
                  </div>
            </div>


        </div>
    </div>

      <!--********* vous aimeriez aussi ************ -->
      @include('BourseT.Sous blog.vousAimerezAussiCeci')
      <!--*********fin vous aimeriez aussi ************ -->
       
                   <!--********* nos partenaire ************ -->

      <section id="partanaire" class="container my-4">
       <div class="block-titre-partenaire text-center mb-4">
            <h1 class="text-dark">Nos partenaires</h1>
            <p class="text-muted">
                Nos dix années de partenariat se traduisent par le nombre de relations
                que nous avons établies 
                avec des institutions de premier plan dans le monde entier.
            </p>
            <div class="barre-verte "></div>
       </div>
        <div class="card">
            <div class="row m-0 py-5">
                <img src="../../ASSETS/img_projet/p1.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../../ASSETS/img_projet/p2.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../../ASSETS/img_projet/p3.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../../ASSETS/img_projet/p4.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../../ASSETS/img_projet/p5.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
                <img src="../../ASSETS/img_projet/p6.png" alt="" class="img-fluid col-lg-2 col-md-4 col-6">
            </div>
         </div>
    </section>
 
@endsection