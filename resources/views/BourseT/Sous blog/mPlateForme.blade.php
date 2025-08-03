@extends('BourseT.menu.headerFooter')
@section('contenu')
        
 <div class="div"></div>
 

      <div class="baniere-comment-obtenir-bourse  p-5 mb-3">
       
        <h1 class="text-white mt-5 fw-bold">Les 10 meilleures plateformes de <br> bourses d’études</h1>
        <div class="barre-verte-bourse "></div>
        <p class="text-content text-white mt-3 py-3">
            Il existe sur les sites des organisations et organismes diverses bourses
             d’études pouvant permettre aux étudiants internationaux de poursuivre leurs études
              universitaires à l’étranger sans avoir à se soucier des finances. Nous avons 
              recensé et sélectionné pour vous les 10 meilleurs plateformes de bourses d'études
             qui vous permettront de financer vos études supérieures à l’étranger.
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
                    <img src="../ASSETS/img_projet/Etudiant seule/es4.png" alt="" class="img-fluid w-100">
                    <div class="info-image">
                       <h2>
                        Les 10 meilleures plateformes de bourses d’études
                       </h2>
                    </div>
                </div>

                <div class="information-bourse w-100 bg-light ">
                   <p>
                    Tous les jeunes étudiants aimeraient obtenir une bourse pour étudier à l’étranger.
                     Mais, comment faire, comment faut-il s’y prendre et quels sites
                     internet faut-il consulter pour espérer décrocher le précieux GRAAL ?
                   </p>
                   <p >
                    Il existe sur les sites des organisations et organismes diverses bourses d’études 
                    pouvant permettre aux étudiants internationaux de poursuivre 
                    leurs études universitaires à l’étranger sans avoir à se soucier des finances.
                  </p>
                  <p>
                    Nous avons recensé et sélectionné pour vous les 10 meilleurs plateformes de bourses d’études
                     qui vous permettront de financer vos études supérieures à l’étranger.
                  </p>

                  <h2 class="fw-bold display-5 my-5">Classement des 10 meilleures plateformes <br> de bourses d’études</h2>

                   <ol>
                     <li>International Scholarships</li>
                        <p class="my-3">
                            La première de ces 10 meilleures plateformes de bouses d’études est le site InternationalScholarships.com  est une base de données d’aide financière en ligne totalement gratuite pour les étudiants du monde entier. Sur cette plateforme, vous trouverez des listes complètes de bourses internationales, de programmes de prêts
                             et d’autres informations pour vous aider à financer vos études à l’étranger.
                        </p>
                      
                     <li>Scholarships.com</li>
                        <p class="my-3">
                            Le site Scholarships.com  vous enverra des e-mails correspondant à vos critères d’abonnement. Vous pouvez également rechercher gratuitement des bourses internationales sur le site. Sur cette plateforme, vous pourrez également parcourir une collection organisée de bourses pour étudiants internationaux, consulter le blog d’études à l’étranger, trouver des informations
                             importantes sur les destinations populaires et bien  plus encore.
                        </p>

                        <li>Fulbright Foreign Student Program</li>
                        <p class="my-3">
                            Le Fulbright Foreign Student Program offre plus de 4 000 bourses par an à des étudiants diplômés, de jeunes professionnels et des artistes de plus de 160 pays. Les procédures
                             d’éligibilité et de sélection des programmes varient selon les pays.
                        </p>

                        <li>worldscholarshipforum.com</li>
                        <p class="my-3">
                            La plateforme worldsholarshipforum.com est l’une des plateformes les plus visitées pour les bourses internationales. Lancé en 2013 ce site entend devenir le portail de bourses d’études n ° 1 au monde. Ce portail vous offre 
                            également des opportunités de bourse dans le pays choisi pour vos études.
                        </p>

                        <li>CollegeNet.com</li>
                        <p class="my-3">
                            Avec une base de données mise à jour tous les mois, collagenet.com offre aux jeunes étudiants internationaux de nouvelles opportunités de bourses d’études. Cette plateforme dispose d’un accord de licence 
                            lui permettant de partager de nouvelles informations sur les bourses. 
                        </p>

                        <li>Fast web</li>
                        <p class="my-3">
                            Fondé et lancé il y a environ 15 ans, le site Fast web peut, à juste titre, se targuer d’avoir plus de 1.5 million de bourses
                             et 3.4 milliards de dollars dans sa base de données. En 15 ans d’existence, Fast web a aidé un peu plus de 50 étudiants à trouver des bourses et à en faire la demande.
                            </p>
                            <p class="my-3">
                            Il vous est possible de vous inscrire gratuitement, de devenir membre, quel que soit le type de bourses que vous souhaitez obtenir.
                        </p>

                        <li>FinAid.com</li>
                        <p class="my-3">
                            finaid.com est l’une des plateformes en ligne les plus connues pour trouver plus d’informations sur les bourses d’études à l’étranger et l’aide financière. Les aides sont fonction de vos revenus, de votre âge et de votre scolarité précédente que vous avez terminée.
                           </p>
                            <p class="my-3">
                            Le site vous permet de rechercher des informations supplémentaires et fiables concernant 
                            l’authenticité des bourses que vous devez prendre en considération.
                        </p>

                       

                        <li>Peterson’s</li>
                        <p class="my-3">
                            Peterson’s aide les étudiants et les futurs étudiants à obtenir des bourses d’études adaptées à leurs cursus, grâce à plus de 5
                             fournisseurs de bourses. Ce site Web de bourses fournit environ 10 milliards de dollars en bourses, subventions, prix et prêts-subventions.
                             </p>
                             <p class="my-3">
                            Peterson’s fournit une interface simple avec des outils, des astuces, des filtres et un bref sondage qui associera les bourses à vos antécédents scolaires, à votre expérience de la vie, etc.
                        </p>

                        <li>SallieMae</li>
                        <p class="my-3">
                            La plateforme salliemae n’est plus seulement connue pour fournir divers prêts aux maisons et aux étudiants. Cette dernière est également un répertoire 
                            de ressources vous permettant de rechercher de nouvelles bourses.
                        </p>

                        <li>Le College Board</li>
                        <p class="my-3">
                            Fondée au 19e siècle, Le College Board est  l’une des plus anciennes organisations éducatives encore en existence. Aujourd’hui, le College Board est devenu une importante base de données de plus de 3 milliards de dollars de diverses bourses d’études disponibles et reçues par des étudiants du monde entier.
                           </p>
                            <p class="my-3">
                            C’est une ressource à ne pas négliger dans votre recherche de bourses d’études à l’étranger.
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