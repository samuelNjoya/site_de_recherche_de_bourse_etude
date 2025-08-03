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
       
        <h1 class="text-white mt-5 fw-bold">Comment postuler et obtenir  une bourse <br> d’études  à l’étranger ?</h1>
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
                    <img src="../ASSETS/img_projet/Etudiant seule/es.png" alt="" class="img-fluid w-100">
                    <div class="info-image">
                       <h2>
                         comment postuler et obtenir une bourse d'etude a l'etranger
                       </h2>
                    </div>
                </div>

                <div class="information-bourse w-100 bg-light ">
                   <p>
                        Chaque année, de nombreux étudiants camerounais et africains, en
                        quête d’une éducation de qualité et de nouveaux challenges postulent
                        pour obtenir une bourse d’études à l’étranger. Bien que des milliers de 
                        candidats postulent, quelques-uns seulement réussissent à décrocher ce précieux sésame.
                   </p>
                   <p >
                        Contrairement à ce que beaucoup de jeunes étudiants africains pensent, obtenir 
                        une bourse d’études à l’étranger ne relève pas de la magie ou
                        de l’impossible. Il vous faut tout simplement avoir <b>les bonnes informations </b>.   
                  </p>
                  <p>
                    Vous aurez dans cet article toutes les informations utiles
                     qui vous permettront de décrocher la bourse d’études qui correspond à votre profil.
                  </p>

                  <h2 class="fw-bold display-5 my-5">comment obtenir une bourse <br> d'etude a l'etranger ?</h2>

                   <ol>
                     <li>Etablir une liste de contrôle</li>
                        <p class="my-3">
                          comme pour tout projet, il est important de s’organiser. Dans un premier temps, établissez 
                          une liste de toutes les bourses pour lesquelles vous souhaitez postuler, puis notez notez 
                          les critères de de ces bourses. 
                        </p>
                        <p class="my-3">
                          Si vous savez à l’avance ce dont vous aurez besoin pour chaque bourse, il sera beaucoup plus 
                          facile de rassembler tous documents nécessaires. 
                        </p>
                      <p class="my-3">
                        Vous pouvez également noter la valeur de chaque bourse et les classer en fonction de celles auxquelles vous êtes le plus éligible. 
                        Une fois votre liste organisée, il est temps de vous lancer !
                      </p>
                     <li>Réunir la documentation nécessaire pour votre candidature</li>
                        <p class="my-3">
                          Les relevés de notes, les essais et les lettres de recommandation constituent les éléments essentiels de votre demande de bourse d’études à l’étranger. Cependant,
                           vérifiez plusieurs fois pour vous assurer que rien d’autre n’est requis. 
                        </p>
                        <p class="my-3">
                          De plus, n’oubliez pas que cela peut prendre beaucoup de temps pour demander et recevoir à la fois des relevés de notes et des lettres de recommandation, et vous voudrez prendre votre temps pour rédiger l’essai, alors commencez ce processus dès
                           que possible pour vous assurer de ne pas rater la date limite !
                        </p>
                        <b class="my-3">
                           les rélévés de notes
                        </b>
                        <p class="my-3">
                          Un relevé de notes est un enregistrement de vos notes académiques. Il s’agit d’un des éléments commun d’une demande de bourse d’études. Il existe ainsi deux types de relevés de notes, notamment les
                           relévés de notes officiels et les relevés de notes non officiels. 
                        </p>
                        <p class="my-3">
                          Les relevés de notes officiels sont délivrés directement par l’université. En revanche, les relevés de notes non officiels sont des impressions de vos notes et de vos réalisations. Il est important à ce niveau d’avoir connaissance du type de relevé de notes requis pour votre candidature et de prévoir
                           suffisamment de temps pour la livraison ainsi que la date limite de candidature.
                        </p>

                        <b class="my-3">
                          la lettre de motivation
                        </b>
                        <p class="my-3">
                        L’objectif d’une lettre de recommandation est de donner aux fournisseurs de bourses un aperçu de vos qualifications à travers le prisme de quelqu’un qui vous connaît personnellement. Il est préférable de demander une référence à quelqu’un qui vous connaît professionnellement
                         ou académiquement, car ils ont tendance à avoir plus de poids. 
                        </p>
                        <p class="my-3">
                        Cependant, certaines bourses ne le précisent pas, donc si vous n’avez pas de référence professionnelle à donner, demandez à quelqu’un que vous connaissez personnellement. Il est toujours recommandé d’avertir à l’avance la personne que vous avez l’intention de demander afin que cela ne soit pas une surprise lorsque 
                        quelqu’un la contacte pour lui poser des questions sur vos réalisations.
                      </p>
                        <p class="my-3">
                        Si la date limite de candidature approche et que votre parrain n’a pas encore envoyé la lettre, n’ayez pas peur d’envoyer un rappel poli ! Heureusement, il n’y a pas grand-chose d’autre à faire à part remercier les personnes
                         qui ont passé du temps à écrire votre lettre par la suite !
                        </p>

                        <b class="my-3">
                         un essaie
                        </b>
                        <p class="my-3">
                        Dans de nombreux cas, il vous sera demandé de rédiger un essai. Pour presque toutes les bourses d’études à l’étranger, un essai sera requis. Ainsi, vous devez considérer l’essai comme votre chance d’expliquer aux donateurs de bourses d’études
                         pourquoi vous méritez vraiment leur soutien financier.
                        </p>
                         <p class="my-3">
                         Si le fournisseur de bourses vous demande simplement pourquoi vous méritez un financement pour une expérience d’études à l’étranger, faites simplement valoir certains des points suivants pour les convaincre que vous méritez d’obtenir
                          cette aide et que vous êtes prêt à la prendre au sérieux :
                        </p>
                           <ul>
                             <li>Expliquez pourquoi étudier à l’étranger fera une différence pour vos études</li>
                             <li>Dites leur pourquoi vous avez choisi l’endroit où vous voulez étudier</li>
                             <li>Décrivez pourquoi vous avez besoin de leur soutien financier pour réaliser votre rêve</li>
                             <li>Expliquez comment vous prévoyez d’allouer les fonds de manière appropriée</li>
                             <li>Présentez votre personnalité, votre passion et vos expériences précédentes</li>
                           </ul>
                           <p class="my-3">
                           Autre chose importante, n’oubliez pas de relire avant de remettre votre essai. Si possible, faites lire votre essai à un de vos professeur ou par quelqu’un
                           qui a déjà rédigé un essai de bourse d’études à l’étranger.
                          </p>
                     <li>Examiner et soumettre votre dossier de candidature</li>
                     <p class="my-3">
                      Une fois que vous avez terminé toutes les étapes nécessaires, prenez un moment pour examiner minutieusement votre dossier de candidature. De cette façon, vous pouvez vous assurer que vous avez suivi toutes
                        les instructions et que vous avez inclus tous les documents requis.
                      </p>
                        <p class="my-3">
                        Tenez également compte des délais. Chaque demande de bourse d’études à l’étranger a sa propre date limite. Il existe des milliers de programmes de bourses avec des dates limites de printemps et d’été, et des milliers
                        d’autres avec des dates limites d’automne et d’hiver.
                      </p>
                        <p class="my-3">
                        N’oubliez pas que chaque demande de bourse internationale a des directives différentes pour la documentation requise. Assurez vous de vous accorder suffisamment de temps pour vous organiser et remplir votre demande. Cela vous permettra d’éviter le stress
                          tout en réalisant la meilleure application possible !
                        </p>
                   </ol>
                </div>
                 <div class="petite-barre-noire my-5"></div>
                  <div class="partarger-article">
                      <span>partargez l'article</span>
                      <img src="../ASSETS/img_projet/reseau/facebook_48px.png" alt="">
                      <img src="../ASSETS/img_projet/reseau/instagram_logo_48px.png" alt="">
                      <img src="../ASSETS/img_projet/reseau/telegram_app_48px.png" alt="">
                      <img src="../ASSETS/img_projet/reseau/twitter_48px.png" alt="">
                      <img src="../ASSETS/img_projet/reseau/whatsapp_48px.png" alt="">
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