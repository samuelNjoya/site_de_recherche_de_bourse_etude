@extends("BourseT.menu.headerFooter")
@section("contenu")
  <!-- vide --> <div class="vide"></div>


<div class="container">
    <img style="width: 100% ; height: 600px;" src="{{ asset('images/' . $offre->image) }}"  >
    <h3 class="titre my-4">{{ $offre->titre }}</h3>
    <div class="description my-4">
        {{ $offre->description }}
    </div>
    <div class="my-4">
        <p>du
            <em class="text-primary">{{ date('d-m-Y',strtotime($offre->created_at)) }}</em> au
            <em class="text-danger">{{ date('d-m-Y',strtotime($offre->delais_date)) }}</em>
    </p>
    </div>
    <div class="btn btn-primary my-2">
        postuler
    </div>
</div>
@endsection
