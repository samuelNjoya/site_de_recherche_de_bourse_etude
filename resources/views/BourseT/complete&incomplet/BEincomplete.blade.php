@extends("BourseT.menu.headerFooter")
@section("contenu")
  <!-- vide --> <div class="vide"></div>

<section id="partie-barre-recherche">
    <div class="recherche">
         <div class="r-bourse">
            <p class="px-5">
                Rechercher facilement vos bourses ici
            </p>
         </div>
        <div class="input-group  col-md-5 me">
             <input type="search" class="form-control" placeholder="recherche...">
             <span class="input-group-text" id="recherche">
                <i class="fa fa-search"></i>
              </span>
         </div>
    </div>

 </section>


<h1 class="titre-bleu text-center fw-bold py-5">bourse d'etude partielle programme <br> d'etude à l' etranger</h1>
 <div class="content-grid px-5">
    <div class="row row-cols-1 row-cols-md-2 row-cols-sm-1 row-cols-lg-4">
        {{-- <div class="col mb-4">
            <div class="card">
                 <img style="width: 100% ; height: 250px;" src="../../../ASSETS/img_projet/Etudiant seule/es6.png"  >
                <div class="card-body">
                    <h3 class="titre">mon titre</h3>
                    <p class="description">description of scholarship</p>
                    <a href="" target="_blank" class="btn btn-primary">voir plus &nbsp;&nbsp;<i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="card-footer">
                    <p>du
                        <em class="text-primary">date debut</em> au
                        <em class="text-danger">date limite</em>
                   </p>
                </div>
            </div>
        </div> --}}

        @foreach ($offres as $offre)

        <div class="col mb-4">
            <div class="card">
                <img style="width: 100% ; height: 250px;" src="{{ asset('images/' . $offre->image) }}"  >
               <div class="card-body">
                   <h4 class="titre fw-bold text-primary">{!! strip_tags(Str::substr($offre->titre,0,40))  !!}</h4>
                   <p class="description">{!! strip_tags(Str::substr($offre->description,0,60))  !!}</p>
                   {{-- <a href="" class="btn btn-primary">voir plus &nbsp;&nbsp;<i class="fa-solid fa-arrow-right"></i></a> --}}
               </div>
               <div class="card-footer">
                {{-- <p>du
                    <em class="text-primary">{{ date('d-m-Y',strtotime($offre->created_at)) }}</em> au
                    <em class="text-danger">{{ date('d-m-Y',strtotime($offre->delais_date)) }}</em>
               </p> --}}
               </div>
            </div>
         </div>
        @endforeach

    </div>
 </div>


<script>
    var btn = document.getElementById("recherche")
    btn.addEventListener('click',e=>{
        setTimeout(() => {
            alert('veillez rechercher une instruction')
        }, 200);
    })
</script>

@endsection
