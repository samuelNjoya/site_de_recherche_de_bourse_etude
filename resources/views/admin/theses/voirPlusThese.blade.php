@extends("BourseT.menu.headerFooter")
@section("contenu")
  <!-- vide --> <div class="vide"></div>


  <h1 class="titre-bleu text-center fw-bold py-5">thèse de doctorat</h1>




 <div class="content-grid px-5">
    <div class="row row-cols-1 row-cols-md-2 row-cols-sm-1 row-cols-lg-4">



   <div class="col mb-4">
       <div class="card">

          <div class="card-body">
              <h4 class="titre fw-bold text-primary">{!! $these->titre,0,40  !!}</h4>
              <p class="description">{!! $these->description,0,120 !!}</p>

          </div>
          {{-- <div class="card-footer">
           <p>valable du
               <em class="text-primary">{{ date('d-m-Y',strtotime($these->created_at)) }}</em> au
               <em class="text-danger">{{ date('d-m-Y',strtotime($these->delais_date)) }}</em>
          </p>
          </div> --}}
       </div>
    </div>



    </div>
 </div>





@endsection
