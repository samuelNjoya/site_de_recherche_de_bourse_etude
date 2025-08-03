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
       
        <h1 class="text-white mt-5 fw-bold">Quels documents fournir pour l’obtention d’un <br> visa étudiant à l’étranger ?</h1>
        <div class="barre-verte-bourse "></div>
        <p class="text-content text-white mt-3 py-3">
            Contrairement à ce que beaucoup de jeunes étudiants africains pensent, obtenir 
             une bourse d’études  ne relève pas de la magie ou de l’impossible. Il vous faut 
             simplement pour cela avoir les bonnes informations et une parfaite orientation. 
              Vous aurez dans cet article toutes les informations utiles qui vous 
             permettront de décrocher la bourse d’études qui correspond à votre profil.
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
                    <img src="../../ASSETS/img_projet/img13.png" alt="" class="img-fluid w-100">
                    <div class="info-image">
                       <h2>
                        Quels documents fournir pour l’obtention d’un visa étudiant à l’étranger ?
                       </h2>
                    </div>
                </div>

                <div class="information-bourse w-100 bg-light ">
                   <p>
                    Le processus d’admission dans les universités étrangères peut être complexe. Pour cela, vous devez vous préparer plusieurs mois à l’avance et rassembler toute la documentation dont vous aurez besoin pour votre admission.

                    Quels documents devez vous fournir pour votre admission dans une université à l’étranger ?
                    
                    Les principaux documents dont vous aurez besoin pour une admission dans les universités à l’étranger comprendront :
                  </p>

                  <h2 class="fw-bold display-5 my-5">Quels documents fournir pour l’obtention d’un <br>
                    visa étudiant à l’étranger ?</h2>

                   <ol>
                     <li>Un Formulaire de demande d’admission dûment rempli</li>
                        <p class="my-3">
                          Réservé aux étudiants internationaux, le Formulaire de demande d’admission est l’un des documents les plus importants de votre demande d’admission dans l’université de votre choix. Il s’agit d’un document qui comprend toutes vos données personnelles et professionnelles. 

                        Vous devez le remplir soigneusement avec des informations correctes vous concernant. Une fois le document rempli, prenez la peine de vérifier plusieurs fois avant de le soumettre.
                      </p>
                     <li>Une Lettre de motivation ou déclaration d’intention</li>
                        <p class="my-3">
                          La lettre de motivation est cruciale pour votre candidature. Il s’agit d’une lettre dans laquelle vous devez faire mention de votre parcours, de la raison du choix de votre programme dans l’université indiquée et de vos objectifs de carrière. Cette lettre doit être clairement structurée, bien écrite et assez succincte (une à deux pages suffisent).

                        Votre lettre de motivation doit répondre aux questions suivantes :Pourquoi voulez-vous suivre ce programme dans cette université, et comment avez- vous pris connaissance de ce programme ?
                        </p>
                           <ul>
                             <li>Qu’est-ce qui vous intéresse dans le contenu dudit programme et qu’est-ce qui en fait la meilleure option d’étude pour vous ?</li>
                             <li>Quels sont les facteurs qui vous ont incité à choisir ce programme (réputation, professeurs, options d’emploi, etc.) ?</li>
                             <li>Quelle carrière vous visez après l’obtention du diplôme et comment ce diplôme correspond à votre plan ?</li>
                           </ul>
                           <p class="my-3">
                            Aussi, investissez beaucoup de temps dans la rédaction de votre lettre de motivation. C’est elle qui aidera votre candidature à se démarquer parmi les milliers de candidats.
                          </p>
                     <li>Les relevés de notes</li>
                     <p class="my-3">
                      Également très importants, les relevés de notes fournissent à l’université un aperçu des cours et des modules que vous avez étudiés. Ils donnent également à votre potentielle université un aperçu de vos compétences et facultés intellectuelles. Ils peuvent également aider les universités à décider si vous avez les connaissances et les compétences nécessaires pour le programme auquel vous postulez.
                        </p>
                        <li>Les lettres de recommandation</li>
                     <p class="my-3">
                      Comme nous l’avons mentionné plus tôt, la lettre de recommandation est une lettre dans laquelle un référent fait part des raisons qui l’incitent à penser que vous êtes le candidat idéal pour le programme auquel vous postulez.

                      Aussi, une lettre de recommandation est considérée comme une preuve supplémentaire de votre capacité à réussir le programme de formation auquel vous postulez. Assurez-vous de demander les lettres de référence bien à l’avance afin qu’elles parviennent à l’université à temps.
                      </p>
                      <li>Un curriculum vitae (CV)</li>
                      <p class="my-3">
                        Le Curriculum vitae (CV) est votre carte de visite. Il permet aux responsables du service d’admission de votre université d’avoir un aperçu complet de votre calendrier académique et professionnel.

                        Assurez-vous de mentionner tous vos diplômes, certificats, stages et expériences de travail pertinentes, mais n’en faites pas trop. Les universités veulent voir comment votre expérience correspond au programme pour lequel vous postulez.
                       </p>
                       <li>Les résultats des tests de langue et d’admission</li>
                       <p class="my-3">
                        Les tests de langue et d’admission sont importants pour votre dossier de candidature. Les scores de ces tests peuvent affecter vos chances d’entrer dans l’université ou l’école de votre choix. Par conséquent, il est obligatoire d’envoyer vos résultats de tests avec votre candidature.

                        La plupart des pays et des institutions exigent vos résultats aux tests de langue pour s’assurer que vous pouvez lire, parler et écrire la langue du pays d’accueil.
                        
                        
                        En fonction de votre choix de pays et d’institution, vous devrez peut-être également passer des tests d’admission tels que le SAT ou le GRE.
                        </p>
                        <li>Les Essais</li>
                        <p class="my-3">
                          Certaines universités peuvent vous demander de soumettre un essai d’études à l’étranger pour vous assurer que vous êtes sérieux au sujet de vos projets d’études à l’étranger. Cet essai peut être une excellente occasion de faire une première impression impeccable et de montrer à l’administration universitaire que vous êtes prêt et déterminé à poursuivre ledit cours dans leur organisation.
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