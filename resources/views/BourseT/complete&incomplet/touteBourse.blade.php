@extends("BourseT.menu.headerFooter")
@section("contenu")
  <!-- vide --> <div class="vide"></div>

<section id="partie-barre-recherche">
    <div class="recherche container col-lg-12">
         <div class="r-bourse">
            <p class="px-5">
                Rechercher facilement vos bourses ici
            </p>
         </div>
         <div class="filtre-recherche ">
            <div class="input-group  ">
                <form action="/search" method="GET" class="d-flex">
                    <input type="search" class="form-control col-lg-5" placeholder="recherche..." name="search" value="{{ isset($search) ? $search : "" }}">
                    {{-- <span  class="input-group-text" id="recherche">

                    </span> --}}
                    <button type="submit" class="btn-recherche-bourse" > <i  class="fa fa-search"></i></button>
                </form>
            </div>

            <div class="filter">
                <form action="filter" method="GET">
                    <label for="">debut</label>
                    <input type="date" name="start_date">
                    <label for="">fin</label>
                    <input type="date" name="end_date">
                    <button class="btn btn-primary" type="submit">filter</button>
                </form>
            </div>
        </div>
         {{-- <div class="categorie-filtre">
            <select name="" id="" class="form-controls">
                <option value="">categorie</option>
                @foreach ($categories as $categorie)
                        <option value="{{ $categorie->nom }}" >{{ $categorie->nom }}</option>
                 @endforeach
            </select>
         </div> --}}

    </div>

    <div class="categorie_toutes_bourses">
        <a href="{{ route('sSociale') }}">Sciences sociales</a>
        <a href="{{ route('sSanté') }}">Sciences sante</a>
        <a href="{{ route('sIngenerie') }}">Sciences ingenerie</a>
        <a href="{{ route('sEducation') }}">Sciences Education</a>
        <a href="{{ route('sHumaines') }}">Sciences Humaine</a>
        <a href="{{ route('sNaturelle') }}">Sciences Naturelle</a>
        <a href="{{ route('sCommunication') }}">Sciences Communication</a>
        <a href="{{ route('sEnvironnement') }}">Sciences Environnement</a>
    </div>

 </section>


<h2 class="titre-bleu text-center fw-bold py-5">toutes les bourses d'étude</h2>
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
   @if ($offres->count()>0)
   @foreach ($offres as $offre)

   <div class="col mb-4">
       <div class="card">
           <img style="width: 100% ; height: 250px;" src="{{ asset('images/' . $offre->image) }}"  >
          <div class="card-body">
              <h5 class="titre fw-bold text-primary">{!! strip_tags(Str::substr($offre->titre,0,40))  !!}</h5>
              <p class="description">{!! strip_tags(Str::substr($offre->description,0,60))  !!}</p>
              <a href="{{ route('offres_etude.voirPlus', $offre) }}" class="btn btn-primary">voir plus &nbsp;&nbsp;<i class="fa-solid fa-arrow-right"></i></a>
          </div>
          <div class="card-footer">
           <p>{{-- valable du
               <em class="text-primary">{{ date('d-m-Y',strtotime($offre->created_at)) }}</em> au --}}
               date limite :<em class="text-success">{{ date('d-m-Y',strtotime($offre->delais_date)) }}</em>
          </p>
          </div>
       </div>
    </div>
   @endforeach
   @else
        <p>desolé il y'a pas de bourse disponible pour cette critère de recherche</p>
   @endif


    </div>
 </div>

 <div class="lien-pagination container my-4">
    {{ $offres->links() }}
 </div>

{{-- <script>
    var btn = document.getElementById("recherche")
    btn.addEventListener('click',e=>{
        setTimeout(() => {
            alert('veillez rechercher une instruction')
        }, 200);
    })
</script> --}}

@endsection
