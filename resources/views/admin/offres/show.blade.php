@extends('admin.admin_dashbord')
@section('title','index dadmin')
@section('contenu')

  <div class="page-content">
    <div class="container">
        <h1>Détails de l'offre : {{ $offre->titre }}</h1>

        <div class="card">
            <div class="card-body d-flex">
                <div class="part-1">
                    @if ($offre->image)
                        <div>
                            <img src="{{ asset('images/' . $offre->image) }}" alt="Image de l'offre" width="90%" height="500px">
                        </div>
                    @else
                        <p class="card-text">Pas d'image</p>
                    @endif
                    <div class="my-3">
                        <a href="{{ route('offres_etude.edit', $offre) }}" class="btn btn-primary me-2">Modifier</a>
                        <form action="{{ route('offres_etude.destroy', $offre) }}" method="POST" style="display: inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette offre?')">Supprimer</button>
                        </form>
                    </div>
                </div>
                <div class="part-2">
                    <h3 class="card-title">{{ $offre->titre }}</h3>
                    <p class="card-text">{{ $offre->description }}</p>
                    <p class="card-text">Catégorie: {{ $offre->categorie->nom }}</p>
                </div>
            </div>
        </div>
    </div>
  </div>
@endsection
