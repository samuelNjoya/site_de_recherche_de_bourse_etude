<link rel="stylesheet" href="../assets/STYLE/bourse etude style.css">

@extends('BourseT.menu.headerFooter')
@section('contenu')
   <!-- vide --> <div class="vide"></div>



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
    {{$commentairess->links()}}
</div>


@endsection


