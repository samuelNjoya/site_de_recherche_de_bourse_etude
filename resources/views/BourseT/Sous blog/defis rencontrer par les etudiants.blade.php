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
       
        <h1 class="text-white mt-5 fw-bold">5 principaux défis rencontrer par les <br> étudiants internationaux</h1>
        <div class="barre-verte-bourse "></div>
        <p class="text-content text-white mt-3 py-3">
            Étudier à l’étranger présente de nombreux avantages, mais aussi de nombreux défis que vous devez relever. Voici 5 défis rencontrés par les étudiants internationaux.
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
                    <img src="../../ASSETS/img_projet/img8.png" alt="" class="img-fluid w-100">
                    <div class="info-image">
                       <h2>
                       5 principaux défis rencontrer par les  étudiants internationaux
                       </h2>
                    </div>
                </div>

                <div class="information-bourse w-100 bg-light ">
                   <p>
                    Étudier à l’étranger est un fabuleux choix et une expérience inoubliable pour tous les jeunes étudiants camerounais et africains. 

                    Bien que partir étudier à l’étranger présente de nombreux avantages, de nombreux étudiants étrangers sont confrontés à de nombreux défis et obstacles.

                    En tant qu’étudiant international, vous ferez face à ces différents défis. Heureusement pour vous, cet article vous présente ces différents obstacles et les moyens d’y faire face.
                  </p>

                  <h2 class="fw-bold display-5 my-5"> 5  obstacles auxquels font face les étudiants internationaux <br> vos études à l'étranger</h2>

                   <ol>
                     <li>barrière linguistique</li>
                        <p class="my-3">
                            La langue est l’un des principaux défis auxquels sont confrontés les étudiants étrangers. La grande majorité d’étudiants internationaux ne maîtrisent pas la langue officielle et d’enseignement de leur pays d’accueil.

                            Sans une bonne maîtrise de la langue officielle de votre pays d’accueil, vous aurez des difficultés à suivre les enseignements dispensés dans votre université, à vous intégrer et à faire de nouvelles connaissances.
                            
                            Le meilleur moyen pour vous de lutter contre la barrière linguistique est de mettre en pratique vos compétences linguistiques en discutant avec vos voisins et camarades, en vous inscrivant aux cours de langue.
                        </p>
                      
                     <li> choc culturel</li>
                        <p class="my-3">
                            Une fois dans votre pays d’accueil, vous devrez faire face à des défis d’adaptation culturels importants. Comme tout étudiant étranger, vous devrez vous adapter à des éléments culturels nouveaux, au mode de vie et à la culture de votre pays d’accueil et ce en très peu de temps.

                            Bien qu’il puisse sembler déroutant au début, sachez que vous n’êtes pas le seul ! Pour surmonter ces défis, il est primordial de parler avec d’autres étudiants internationaux, de faire des activités qui vous sont familières et de rester en contact permanent avec votre famille et vos amis restés au pays. 

                        <li>trouver un logement</li>
                        <p class="my-3">
                            Trouver un logement à l’étranger est un autre défi auquel vous ferez face. La recherche d’un logement à l’étranger est loin d’être une balade de santé. Il vous faut pour celà passer par plusieurs étapes ou alors faire recours aux services et systèmes de soutien en place dans votre pays d’accueil pour rendre ce processus aussi simple que possible.
                        </p>

                        <li>se faire de nouveaux amis </li>
                        <p class="my-3">
                            En partant de votre pays, vous laissez derrière vous votre famille, mais aussi et surtout vos amis de longue date. Se faire de nouveaux amis dans un nouveau pays peut-être particulièrement  intimidant et parfois très difficile.

                            Pour surmonter ce défi, soyez ouverts et faites connaissance avec vos nouveaux camarades, discutez avec vos voisins, n’hésitez pas à faire des sorties et à intégrer des groupes d’étudiants de votre spécialisation et pourquoi de votre université.
                        </p>

                        <li>trouver un emploi</li>
                        <p class="my-3">
                            Votre statut d’étudiant vous donne la possibilité de travailler pendant vos études. Mais, est-ce facile de trouver un emploi dans un pays qu’on ne connaît pas ?  

                            Pour trouver un emploi à l’étranger, il faut savoir comment et où chercher. Vous devez être proactif et patient. Vous devez pour celà effectuer des recherches sur des sites d’emploi, consulter  le service d’orientation 
                            professionnelle de votre école ou université. Une fois que vous avez trouvé les postes qui vous intéressent, rendez-vous sur place pour y déposer votre CV ou, postulez en ligne.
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