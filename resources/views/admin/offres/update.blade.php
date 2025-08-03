<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" >
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../../assets/vendors/core/core.css">
   <link rel="stylesheet" href="../../../assets/fonts/feather-font/css/iconfont.css">
  <link rel="stylesheet" href="../../../assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="../../../assets/css/demo2/style.css">
<link rel="shortcut icon" href="../../../assets/images/favicon.png" />


@extends('admin.admin_dashbord')
@section('title','index dadmin')
@section('contenu')

<div class="page-content">

    <form action="{{ route('offres_etude.update', $offre) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" class="form-control" value="{{ $offre->titre }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" required>{{ $offre->description }}</textarea>
        </div>

        <div class="form-group">
            <label for="categorie_id">Catégorie</label>
            <select name="categorie_id" id="categorie_id" class="form-control" required>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" {{ $offre->categorie_id == $categorie->id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" name="image" id="image" class="form-control-file">
            @if ($offre->image)
                <div class="mt-2">
                    <img src="{{ asset('images/' . $offre->image) }}" alt="Image de l'offre" width="100">
                </div>
            @endif
        </div>
        <div class="form-group">
            <input type="date" name="delais_date" class="form-control" value="{{ $offre->delais_date }}">
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
    </div>
</div>
@endsection
