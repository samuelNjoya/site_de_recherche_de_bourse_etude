@extends('admin.admin_dashbord')
@section('title','index dadmin')
@section('contenu')

  <div class="page-content">
    <div class="container">
        <h4>Détails de la these : {{ $these->titre }}</h4>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $these->titre }}</h5>
                <p class="card-text">{{ $these->description }}</p>
                {{-- <p class="card-text">Catégorie: {{ $these->categorie->nom  }}</p> --}}

                <a href="{{ route('theses_etude.edit', $these) }}" class="btn btn-primary">Modifier</a>
                <form action="{{ route('theses_etude.destroy', $these) }}" method="POST" style="display: inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette these?')">Supprimer</button>
                </form>
            </div>
        </div>
    </div>
  </div>
@endsection
