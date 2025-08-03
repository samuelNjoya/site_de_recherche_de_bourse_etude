@extends('admin.admin_dashbord')
@section('title','index dadmin')
@section('contenu')

<style>
    body{

    }
</style>
 <div class="page-content">
    <div class="container">

        <div class="my-2 d-flex justify-content-between">
            <h1 >Liste des bourses d'études</h1>
            <a href="{{ route("offres_etude.create") }}" class="btn btn-primary">Ajouter une bourse</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered" >
            <thead >
                <tr class="fs-3 fw-bold">
                    <th scope="col">#</th>
                    <th scope="col">Titre</th>
                    <th scope="col">Description</th>
                    <th scope="col">Catégorie</th>
                    <th scope="col">Image</th>
                    <th scope="col">Date limite</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($offres as $offre)
                    <tr >
                        {{-- <th>{{ $loop->index + 1 }}</th>  --}}
                        <th scope="row">{{$offre->id}}</th>
                        <td>{!! strip_tags(Str::substr($offre->titre,0,25))  !!}</td>
                        <td scope="row" style="height: 50px">{!! strip_tags(Str::substr($offre->description,0,45))  !!}</td>
                        <td>{{ $offre->categorie->nom }}</td>
                        <td>
                            @if ($offre->image)
                                <img src="{{ asset('images/' . $offre->image) }}" alt="Image de l'offre" width="100" height="60" >
                            @else
                                Pas d'image
                            @endif
                        </td>
                        <td> <span class="text-danger"> {{ date('d-m-Y',strtotime($offre->delais_date)) }} </span></td>
                        <td>
                            {{-- <a href="{{ route('offres_etude.shows', $offre) }}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a> --}}
                            <a href="{{ route('offres_etude.show', $offre) }}" class="btn btn-primary"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('offres_etude.edit', $offre) }}" class="btn btn-secondary"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form action="{{ route('offres_etude.destroy', $offre) }}" method="POST" style="display: inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"  onclick="return confirm('Voulez-vous vraiment supprimer cette offre?')"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="lien-pagination my-4">
            {{ $offres->links() }}
        </div>
    </div>
 </div>

@endsection


