@extends("BourseT.menu.headerFooter")
@section("contenu")
  <!-- vide --> <div class="vide"></div>


  <h1 class="titre-bleu text-center fw-bold py-5">thèse de doctorat</h1>
<section id="partie-barre-recherche">
    <div class="recherche container col-lg-12">
         <div class="r-bourse">
            {{-- <p class="px-5">
                Rechercher facilement vos bourses ici
            </p> --}}
         </div>
         <div class="filtre-recherche ">
            <div class="input-group  ">
                <form action="/searchT" method="GET" class="d-flex">
                    <input type="search" class="form-control col-lg-5" placeholder="recherche..." name="searchT" value="{{ isset($searchT) ? $searchT : "" }}">
                    {{-- <span  class="input-group-text" id="recherche">

                    </span> --}}
                    <button type="submit" class="btn-recherche-bourse" > <i  class="fa fa-search"></i></button>
                </form>
            </div>

            {{-- <div class="filter">
                <form action="filter" method="GET">
                    <label for="">debut</label>
                    <input type="date" name="start_date">
                    <label for="">fin</label>
                    <input type="date" name="end_date">
                    <button class="btn btn-primary" type="submit">filter</button>
                </form>
            </div> --}}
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


 </section>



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
   @if ($theses->count()>0)
   @foreach ($theses as $these)

   <div class="col mb-4">
       <div class="card">

          <div class="card-body">
              <h4 class="titre fw-bold text-primary">{!! strip_tags(Str::substr($these->titre,0,40))  !!}</h4>
              <p class="description">{!! strip_tags(Str::substr($these->description,0,120))  !!}</p>
              <a href="{{ route('theses_etude.voirPlus', $these) }}" class="btn btn-primary">En savoir plus &nbsp;&nbsp;<i class="fa-solid fa-arrow-right"></i></a>
          </div>
          {{-- <div class="card-footer">
           <p>valable du
               <em class="text-primary">{{ date('d-m-Y',strtotime($these->created_at)) }}</em> au
               <em class="text-danger">{{ date('d-m-Y',strtotime($these->delais_date)) }}</em>
          </p>
          </div> --}}
       </div>
    </div>
   @endforeach
   @else
        <p>desolé il y'a pas de thèse disponible pour cette critère de recherche</p>
   @endif


    </div>
 </div>

 <div class="lien-pagination container my-4">
    {{ $theses->links() }}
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
