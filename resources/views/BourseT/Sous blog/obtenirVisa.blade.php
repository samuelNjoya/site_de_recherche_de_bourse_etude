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
       
        <h1 class="text-white mt-5 fw-bold">Obtenir un visa d’étude à l’étranger : <br> les étapes à suivre</h1>
        <div class="barre-verte-bourse "></div>
        <p class="text-content text-white mt-3 py-3">
            obtenir un visa étudiant exige de vous le respect scrupuleux de quelques étapes, Une fois ces étapes respectées à la lettre, vous aurez de forte chance d’obtenir votre pass pour des études supérieures dans le pays de votre choix. 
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
                    <img src="../ASSETS/img_projet/Etudiant seule/es1.png" alt="" class="img-fluid w-100">
                    <div class="info-image">
                       <h2>
                        Obtenir un visa d’étude à l’étranger : les étapes à suivre
                       </h2>
                    </div>
                </div>

                <div class="information-bourse w-100 bg-light ">
                   <p>
                    Si obtenir une admission dans une grande école ou une université à l’étranger est difficile, obtenir un visa étudiant l’est davantage. Sans ce dernier, il vous est pratiquement impossible d’atteindre votre rêve d’étudier à l’étranger. Qu’importe le pays dans lequel vous souhaitez immigrer pour vos études, vous aurez à faire une demande pour l’obtention d’un visa étudiant.

                    Contrairement au passeport, il n’existe pas une seule demande de visa étudiant car les exigences diffèrent d’un pays à l’autre. Néanmoins, il existe des directives de base ainsi que celles du pays dans lequel vous souhaitez immigrer qui, appliquées à lettre vous permettra de décrocher le précieux sésame qui vous permettra de poursuivre sereinement vos études à l’étranger.
                  </p>

                  <h2 class="fw-bold display-5 my-5"> Obtenir un visa d’étude à l’étranger : les étapes à suivre</h2>

                   <ol>
                     
                        
                        <li> Obtenir une admission de l’école ou de l’université de votre choix</li>
                        <p class="my-3">
                        Avant de soumettre votre candidature pour l’obtention d’un visa étudiant, vous devez obtenir une admission de l’école ou de l’université dans laquelle vous souhaitez étudier. Sans cette admission, il vous sera impossible, non seulement d’intégrer une université, mais aussi d’obtenir un visa. Il s’agit donc d’un indispensable pour votre projet d’étude.
                        </p>
                        <p class="my-3">
                        L’admission est cette documentation que vous devez fournir à l’université afin d’y être inscrit. Vous devez pour cela fournir au service d’admission de l’école dans laquelle vous désirez étudier plusieurs documents. Notamment : la lettre de motivation, les lettres de recommandation, les relevés de notes, les résultats des tests de langue et d’admission etc…
                       </p>
                        <p class="my-3">
                        Lire également – Comment obtenir une admission dans une université à l’étranger ?
                        </p>
                        <li> Faire une demande de visa</li>
                        <p class="my-3">
                        Après avoir reçu la lettre d’admission de l’école ou de l’université dans laquelle vous avez postulé, il est temps de constituer votre dossier de demande de visa étudiant. Sans visa, vous ne pourrez malheureusement pas poursuivre votre rêve d’étudier à l’étranger.
                       </p>
                        <p class="my-3">
                        Pour votre demande de visa étudiant vous aurez à fournir des documents précis, notamment votre passeport, la lettre d’admission de votre école. Dans de nombreux cas, vous avez également besoin d’autres documents comme une assurance, des relevés de notes certifiés, des relevés de compte bancaire, des photos, etc. 
                        </p>
                        <p class="my-3">
                        N’oubliez surtout pas que chaque pays a des règles différentes. Pour ne pas être surpris, vérifiez les informations sur les visas sur le site Web de l’ambassade du pays dans lequel vous désirez étudier.
                        </p>
                        <li> Payer les frais de visa</li>
                        
                        <p class="my-3">
                        Après avoir constitué votre dossier de visa étudiant, la suite logique est le paiement des frais de visa étudiant. Qu’importe le pays dans lequel vous souhaitez immigrer, vous aurez à payer des frais de visa avant le traitement de votre demande. C’est un impératif !
                       </p>
                        <p class="my-3">
                        Les frais de traitement du visa étudiant varient en fonction des pays et ces frais sont non remboursables dans tous les pays.
                       </p>
                        <li> Prendre Rendez-vous </li>
                        <p class="my-3">
                        Rendez-vous à l’ambassade pour remettre vos documents et dans certains cas faire un entretien de visa. Certains pays vous permettent de faire l’intégralité de la demande en ligne, mais de nombreux pays exigent toujours que vous visitiez leur ambassade. Un bilan de santé peut également vous être demandé.
                        </p>
                        <p class="my-3">
                        Après avoir soumis votre candidature, il ne vous reste plus qu’à attendre d’obtenir le visa étudiant pour le pays de vos rêves. De manière générale, il vous faudra attendre environ deux à un mois suivant la demande. Mais en réalité, ce délai dépend de plusieurs facteurs, notamment le pays dans lequel vous souhaitez vous rendre pour vos études et l’ampleur de votre charge de travail, car sachez-le si votre demande ne sera pas la seule à être traitée. 
                        </p>
                        <p class="my-3">
                        Si vous estimez que cette procédure est compliquée, il existe des cabinets comme EducAssist dont le rôle est de vous accompagner tout au long du processus.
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