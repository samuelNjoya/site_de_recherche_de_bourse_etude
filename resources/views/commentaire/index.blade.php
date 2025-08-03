<link rel="stylesheet" href="../assets/STYLE/bourse etude style.css">

@extends('BourseT.menu.headerFooter')
@section('contenu')
   <!-- vide --> <div class="vide"></div>


<div class="py-4 my-3" data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-in-out">
    <h1 class="titre-bleu text-center display-4 fw-bold ">Banière de bourse</h1>
    <div class="barre-verte"></div>
 </div>
  <div class="content-msg">
     <div class="container">

         <div class="row">
         <div class="col-sm-12 col-md-6 col-lg-6">
             <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
                 <div class="carousel-inner">
                 <div class="carousel-item active" data-bs-interval="10000">
                     <img src="../../ASSETS/img_projet/img13.png" class="d-block w-100" alt="...">
                 </div>
                 <div class="carousel-item" data-bs-interval="2000">
                     <img src="../../ASSETS/img_projet/img14.png" class="d-block w-100" alt="...">
                 </div>
                 <div class="carousel-item">
                     <img src="../../ASSETS/img_projet/img12.png" class="d-block w-100" alt="...">
                 </div>
                 </div>
                 <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
                 <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                 <span class="visually-hidden">Previous</span>
                 </button>
                 <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
                 <span class="carousel-control-next-icon" aria-hidden="true"></span>
                 <span class="visually-hidden">Next</span>
                 </button>
             </div>
         </div>

         <!-- information bourse -->
         <div class="col-sm-12 col-md-6 col-lg-6">
            <div class="information-bourse">
              <p>
                 "Obtenez une bourse d'étude et réalisez vos ambitions académiques. Nous croyons en votre potentiel et souhaitons vous aider à atteindre vos objectifs. Postulez dès maintenant!"
              </p>
              <p>
                 "Une éducation de qualité est à portée de main! Découvrez nos bourses d'étude et ouvrez la porte à un avenir brillant."
              </p>
            </div>
         </div>
         </div>
     </div>
  </div>
<div class="block-titre-partenaire text-center" data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-in-out">
    <h1 class="text-dark text-center fw-bold mb-5 display-5">ce que les gens pensent de nous</h1>
    <div class="barre-verte mb-5"></div>
  </div>

<div class="cover-content row px-5">
    @foreach ($commentairess as $commentaire)
        <div class="col-sm-12 col-md-6 col-lg-4 " data-aos="fade-right" data-aos-duration="1000" data-aos-easing="ease-in-out" data-aos-delay="50">
            <div class="contents text-center ">
                {{-- <div class="contents-img">
                    <img src="../../ASSETS/img_projet/Etudiant seule/es3.png" alt="">
                </div> --}}
                <div class="contents-text">

                    <h2>{{ $commentaire->usercmt->name }}</h2>
                    <span>{{ $commentaire->usercmt->email }}</span>
                    {{-- <p class="p">bourse d'etude genie informatique</p> --}}
                    <p><i class="fa-solid fa-quote-left"></i>
                        {{ $commentaire->libellecmt }}
                        <i class="fa-solid fa-quote-right"></i>
                    </p>
                    <span class="text-secondary"> <p>{{ date('d-m-Y',strtotime($commentaire->created_at)) }}</p></span>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="container m-4">
    <a href="{{ route('commentaires.plus') }}" class="btn btn-primary">plus de commentaire&nbsp;&nbsp;<i class="fa-solid fa-arrow-right"></i></a>
</div>
@endsection


