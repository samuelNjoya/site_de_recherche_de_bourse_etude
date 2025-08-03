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
       
        <h1 class="text-white mt-5 fw-bold">Comment obtenir une admission dans une <br> université à l’étranger ?</h1>
        <div class="barre-verte-bourse "></div>
        <p class="text-content text-white mt-3 py-3">
            L'admission dans une université à l'étranger est tout simplement la documentation qui vous permet
            de vous inscrire dans une université à l'étranger.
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
                    <img src="../ASSETS/img_projet/Etudiant seule/es3.png" alt="" class="img-fluid w-100">
                    <div class="info-image">
                       <h2>
                        Comment obtenir une admission dans une  université à l’étranger ?
                       </h2>
                    </div>
                </div>

                <div class="information-bourse w-100 bg-light ">
                   <p>
                    Avant de se lancer dans la préparation de votre demande d’admission, il est important de définir ce terme : une admission est tout simplement la documentation qui vous permet de vous inscrire dans une université à l’étranger. Cette dernière est gratuite et peut être accordée par les universités à tout étudiant qui en fait la demande, à condition de remplir les différents critères et conditions.

                  Il est important de noter que le processus d’admission dans une université à l’étranger diffère d’un pays à l’autre. Cependant, il existe des règles et étapes générales que vous devez suivre pour décrocher l’admission dans l’université de vos rêves.
                  </p>

                  <h2 class="fw-bold display-5 my-5"> Comment obtenir une admission dans une  université à l’étranger ?</h2>

                   <ol>
                     <li>Choisir un programme de formation</li>
                        <p class="my-3">
                          L’une des premières choses à faire est de décider de l’endroit où vous souhaitez étudier à l’étranger, du domaine et du niveau d’études qui vous intéressent. Vous devez également vous assurer de posséder les qualifications requises pour le programme de formation choisi.

                          Dans le choix de votre programme de formation, vous devez également prendre en compte vos perspectives de carrière. Choisissez un programme qui correspond à vos objectifs et préférez une université bien classée, jouissant d’une excellente réputation pour le programme et la spécialisation choisie ou répondant à d’autres critères qui sont importants pour vous.
                        </p>
                      
                     <li> Ecrire une lettre de motivation</li>
                        <p class="my-3">
                          Pour être admissible dans certaines des universités à l’étranger, vous devrez rédiger et soumettre une bonne lettre de motivation. Si vous ne savez pas comment rédiger une lettre de motivation, vous trouverez sur internet de nombreux exemples de lettre de motivation. Vous pourrez vous en inspirer pour rédiger la vôtre.

                          La lettre de motivation doit traduire votre intérêt pour le programme et le diplôme choisi. Elle doit inclure une évaluation de vos compétences et réalisations. Vous devez à ce niveau, être le plus honnête possible. Assurez-vous d’expliquer pourquoi étudier dans cette université compte pour vous et ce que vous pouvez gagner et offrir en étant l’un de leurs étudiants.

                        <li>Obtenir des lettres de recommandation</li>
                        <p class="my-3">
                          L’admission à l’université requiert très souvent une ou plusieurs lettres de recommandations. La lettre de recommandation est donc cette lettre dans laquelle un référent académique ou professionnel fait part des raisons qui l’incitent à penser que vous êtes le candidat idéal pour le le programme auquel vous postulez. 

                          N’hésitez donc pas à demander une lettre de recommandation aux professeurs avec lesquels vous entretenez de bonnes relations. Certaines universités étrangères définissent généralement le format de la lettre de recommandation, de sorte que l’auteur n’a qu’à classer le candidat en fonction des critères demandés par l’école ou l’université. 
                          
                          Assurez-vous d’informer l’auteur à l’avance du type de questions auquel il devra s’attendre afin d’éviter des surprises désagréables.
                        </p>

                        <li> Préparez-vous aux tests de langues</li>
                        <p class="my-3">
                          Les tests de langue sont nécessaires pour votre admission dans une université étrangère. Ils permettent de vérifier vos compétences linguistiques et d’attester vos connaissances pour la spécialisation de votre choix. 

                          De manière générale, les tests permettent aux universités et entreprises étrangères de faire le choix de leurs étudiants ou de leurs collaborateurs. Il existe aujourd’hui une pluralité de tests de langue et d’admissibilité. Tout dépendant du pays dans lequel vous souhaitez immigrer et des études que vous souhaitez y effectuer. Peu importe le test, vous devrez le préparer avec sérieux.
                          
                          Lors de la planification de votre calendrier d’études à l’étranger et de la réservation de votre test, tenez compte du temps de préparation du test et du délai de l’envoi de votre candidature.
                          
                          Lire également l’article suivant – Étudier à l’étranger : Quels tests faut-il passer ?
                        </p>
                        <li> Traduire et authentifier vos documents</li>
                        <p class="my-3">
                          Si vous souhaitez suivre un programme dispensé en anglais ou dans une langue autre que la vôtre à l’étranger, vous devrez traduire tous vos documents (y compris votre diplôme et vos relevés de notes) dans la langue du pays dans lequel vous souhaitez immigrer. 

                          Notez également que les traductions doivent être authentifiées par une autorité compétente. Si vous manquez d’informations sur les autorités acceptées par votre potentielle université, consultez leur site Web ou renseignez vous auprès d’un responsable des admissions.
                        </p>
                        <li>Candidater en ligne </li>
                        <p class="my-3">
                          Aujourd’hui, de nombreuses écoles et universités étrangères utilisent une plateforme en ligne pour faciliter l’envoi des candidatures des étudiants aux programmes. L’envoi des documents par voie électronique plutôt que par la poste est préféré par la plupart des écoles et des étudiants car c’est plus rapide et généralement moins cher ou gratuit.
                        </p>
                        <li>S’inscrire à l’examen d’entrée </li>
                        <p class="my-3">
                          Certains pays, et certaines institutions académiques, comme les écoles de médecine, ont des examens d’entrée qui testent vos connaissances en sciences naturelles et vos compétences dans des matières comme les langues ou les mathématiques. Si vous optez pour ce type de programme, vous devrez vous préparer à passer les tests et examens d’admission en vigueur dans les différentes universités. 

                          Vous devez pour cela vérifiez la date et le lieu de l’examen, car il a généralement lieu un à deux mois avant le jour d’ouverture de l’école. Vous devrez vous inscrire au test à l’avance et, si nécessaire, planifier votre voyage à l’étranger. Assurez-vous également de savoir à quoi vous attendre le jour de l’examen. 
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