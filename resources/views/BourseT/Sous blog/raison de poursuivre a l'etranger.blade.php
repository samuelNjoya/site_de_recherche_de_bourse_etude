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
       
        <h1 class="text-white mt-5 fw-bold">10 bonnes raisons de poursuivre vos <br> études à l’étranger</h1>
        <div class="barre-verte-bourse "></div>
        <p class="text-content text-white mt-3 py-3">
            Partir étudier à l'étranger est le rêve de nombreux jeunes étudiants camerounais.
             Voici 10 bonnes raisons de poursuivre vos études à l'étranger.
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
                    <img src="../ASSETS/img_projet/Etudiant seule/es7.png" alt="" class="img-fluid w-100">
                    <div class="info-image">
                       <h2>
                         10 bonnes raisons pour poursuivre vos études à l'étranger
                       </h2>
                    </div>
                </div>

                <div class="information-bourse w-100 bg-light ">
                   <p>
                    Partir de son pays d’origine pour aller étudier à l’étranger est une décision importante que doit prendre chaque jeune  étudiant camerounais.
                    </p>
                    <p>
                        
                        Comme vous, de nombreux jeunes camerounais nourrissent le rêve d’étudier à l’étranger. En plus d’être un atout important pour votre CV et déterminant pour votre future carrière professionnelle, étudier dans une prestigieuse université étrangère vous offre de nombreux autres avantages. 
                    </p>
                    <p>
                     
                    Nous avons sélectionné pour vous 10 des principaux avantages qu’offrent des études à l’étranger. 
                  </p>

                  <h2 class="fw-bold display-5 my-5"> 10 bonnes raisons pour poursuivre <br> vos études à l'étranger</h2>

                   <ol>
                     <li>Decouvrir le monde</li>
                        <p class="my-3">
                            L’une des principales raisons pour laquelle vous devriez envisager d’étudier à l’étranger est l’opportunité d’explorer et de découvrir le monde. En optant pour des études à l’étranger, vous découvrirez un tout nouveau pays avec de nouvelles perspectives, coutumes et activités incroyables etc…. 
                        </p>
                        <p class="my-3">
                            Les avantages d’étudier à l’étranger incluent également la possibilité de découvrir des merveilles naturelles, des musées et des monuments de votre pays d’accueil.
                        </p>
                        <p class="my-3">
                            Il faut également noter qu’une fois à l’étranger, vous avez la possibilité de voyager en dehors du pays dans lequel vous étudiez, et ce sans limitation. Si vous étudiez en Belgique par exemple, vous aurez la possibilité de voyager dans les différents pays membres de l’Union Européenne, notamment la France, la Bulgarie, l’Espagne, l’Allemagne etc…
                        </p>
                      
                     <li> Découvrir une nouvelle culture </li>
                        <p class="my-3">
                            Dans un monde de plus en plus interconnecté, la communication interculturelle est une compétence vitale et les personnes capables de s’engager dans la diversité sont très demandées. 

                            Comme cela ne peut    pas être enseigné dans un manuel, une expérience de la vie réelle est nécessaire pour apprendre à communiquer avec des personnes d’horizons différents.

                            Il est plus important que jamais d’avoir la possibilité d’explorer d’autres modes de vie. En tant qu’étudiant étranger, vous découvrirez de nouveaux aliments, coutumes, traditions, modes de vie et atmosphères sociales incroyables.

                            En plus d’une compréhension plus large de diverses valeurs culturelles de votre pays d’accueil, vous rencontrerez également les étudiants du monde entier, ce qui vous permettra de construire un réseau de nouvelles amitiés.

                        <li>Élargir ses connaissances</li>
                        <p class="my-3">
                            Étudier à l’étranger est une grande opportunité à saisir. Cela offre la possibilité de poursuivre vos passions. 

                            À l’étranger, vous avez la possibilité d’étudier dans des universités de renoms, avec des chercheurs de premier plan comme enseignants, d’accéder aux bibliothèques et aux laboratoires ultra équipés ou explorer des scènes artistiques de pointe. Toutes ces nouvelles expériences contribuent à une meilleure compréhension de la filière que vous étudiez.

                            Poursuivre vos études dans un lieu international vous permet de suivre vos intérêts tout en approfondissant vos connaissances du sujet et en introduisant la découverte de nouveaux intérêts et de de nouvelles activités vivre à proximité d’un large panel d’activités rendra vos années universitaires plus significatives.
                             d’éligibilité et de sélection des programmes varient selon les pays.
                        </p>

                        <li>Améliorer vos compétences linguistiques</li>
                        <p class="my-3">
                            Étudier à l’étranger est d’un sérieux avantage pour vous sur le plan linguistique. En choisissant d’étudier hors des frontières de votre pays, vous aurez l’opportunité de vous immerger complètement dans une nouvelle langue. 

                                En plus de la pratique linguistique considérable que vous obtiendrez dans la vie de tous les jours, votre université d’accueil proposera probablement des cours de langue pour vous offrir une éducation plus formelle.
                            également des opportunités de bourse dans le pays choisi pour vos études.
                        </p>

                        <li>Profiter des opportunités de Carrière</li>
                        <p class="my-3">
                            Après des études à l’étranger, un boulevard d’opportunité s’offre à vous. Vous pouvez par exemple choisir de mettre vos compétences au service de votre pays. 

                            Nul besoin de vous rappeler qu’en décidant de retourner au pays, vous reviendrez avec une nouvelle perspective sur la culture, les compétences linguistiques, une excellente éducation et une volonté d’apprendre. Inutile de dire que tous ces éléments sont très attrayants pour les futurs employeurs.

                            Vous pouvez également choisir de rester dans votre pays d’accueil. Vos compétences et votre éducation locale vous aideront dans la recherche d’un emploi dans ce pays.
                        </p>

                        <li>Impact positif sur le CV</li>
                        <p class="my-3">
                            Aujourd’hui, le monde professionnel est extrêmement compétitif. Tout le monde recherche ce petit truc à ajouter à son Curriculum Vitae (CV) qui lui permettra de se démarquer des autres candidats.

                            Mentionner la maîtrise totale d’une langue étrangère sur votre CV est une passerelle vers la carrière de vos rêves.
                            
                            En plus du bilinguisme, votre séjour à l’étranger vous aidera également à développer un des compétences interculturelles, particulièrement recherchées par les recruteurs du monde entier.
                        </p>

                        <li>Se faire de nouveaux amis et développer son réseau </li>
                        <p class="my-3">
                            L’un des plus grands avantages d’étudier à l’étranger est l’opportunité de rencontrer de nouveaux amis de culture et d’horizons différents. Pendant vos études à l’étranger, vous serez scolarisé(e) et vivrez avec des étudiants d’origines et de nationalités diverses. 

                            Vous pourrez ainsi apprendre à mieux les connaître et créer des relations durables avec eux.

                            Avoir des amis d’horizons différents va vous permettre non seulement d’enrichir vos connaissances culturelles, mais aussi d’étoffer votre carnet d’adresses. Cependant, ne perdez pas de vue votre objectif premier, vos études !
                        </p>

                       

                        <li>Devenir autonome et indépendant</li>
                        <p class="my-3">
                            Vivre et étudier à l’étranger exige de vous une autonomie et un sens poussé des responsabilités. En étudiant à l’étranger, vous aurez la chance de voir le monde sous un nouveau jour. De nombreux étudiants internationaux déclarent que cette expérience à changer leur vie du point de vue personnel.

                            Étudier à l’étranger fait ressortir votre nature indépendante, vous permettant ainsi de vous adapter à diverses situations tout en étant capable de résoudre les problèmes auxquels vous êtes confronté.
                        </p>

                        <li>Decouvrir de nouvelle méthodes d'enseignement</li>
                        <p class="my-3">
                            L’éducation est le socle de tout voyage d’études à l’étranger. Étudier à l’étranger c’est faire face à une nouvelle méthode d’enseignement et à un système éducatif différent. 

                            Les cours sont dans la langue de votre pays d’accueil et les relations professeurs-étudiants diffèrent aussi en fonction du pays. Dans de nombreux pays d’Europe comme la France, la Géorgie, la Belgique etc…, les professeurs sont accessibles et présents pour tous les étudiants, les cours sont interactifs et l’accent est mis sur les débats et les échanges. 

                            Aussi, étudier à l’étranger vous permet de recevoir plus facilement le meilleur enseignement possible dans le domaine d’études que vous avez choisi.
                        </p>

                        <li>Trouver de nouveaux centre d'intèrêt</li>
                        <p class="my-3">
                            Étudier dans un autre pays autre que le vôtre offre de nombreuses nouvelles activités et intérêts que vous n’auriez peut-être jamais découverts si vous étiez resté chez vous. Vous découvrirez peut-être que vous avez un talent encore inconnu pour la peinture, les sports nautiques ou divers autres nouveaux sports que vous n’avez peut-être jamais essayés chez vous.

                            Vous aurez également la possibilité de découvrir d’autres nouvelles formes. Les pièces de théâtre, les films, la danse, les discothèques et les concerts ne sont que quelques activités dont vous pouvez profiter en faisant le choix d’étudier à l’étranger.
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