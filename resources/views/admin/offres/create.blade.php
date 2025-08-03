@extends('admin.admin_dashbord')
@section('title','admin profile')
@section('contenu')

 <div class="page-content">
    <div class="container m-4 col-md-8">
        <h1>Ajouter une bourse d'étude</h1>

        <form action="{{ route('offres_etude.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="titre">Titre</label>
                <input type="text" name="titre" id="titre" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control" required></textarea>
            </div>

            <div class="form-group">
                <label for="categorie_id">Catégorie</label>
                <select name="categorie_id" id="categorie_id" class="form-control" required>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image" id="image" class="form-control">
            </div>

            <div class="form-group">
                <label for="date-limite">Date limite</label>
                <input type="date" name="delais_date" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary my-2">Ajouter</button>
        </form>
    </div>
  </div>
@endsection
