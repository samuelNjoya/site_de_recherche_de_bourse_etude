@extends('admin.admin_dashbord')
@section('title','index dadmin')
@section('contenu')

 <div class="page-content">
    <div class="container">

        <div class="my-2 d-flex justify-content-between">
            <h1 >Liste des theses</h1>
            <a href="{{ route("theses_etude.create") }}" class="btn btn-primary">Ajouter une thèse</a>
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
                    {{-- <th scope="col">Catégorie</th> --}}
                    <th scope="col">Date limite</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($theses as $these)
                    <tr >
                        {{-- <th>{{ $loop->index + 1 }}</th>  --}}
                        <th scope="row">{{$these->id}}</th>
                        <td>{!! strip_tags(Str::substr($these->titre,0,40))  !!}</td>
                        <td scope="row" style="height: 50px">{!! strip_tags(Str::substr($these->description,0,50))  !!}</td>
                        {{-- <td>{{ $these->categorieTheses->nom }}</td> --}}
                        <td> <span class="text-danger"> {{ date('d-m-Y',strtotime($these->delais_date)) }} </span></td>
                        <td>

                            <a href="{{ route('theses_etude.show', $these) }}" class="btn btn-primary"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('theses_etude.edit', $these) }}" class="btn btn-secondary"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form action="{{ route('theses_etude.destroy', $these) }}" method="POST" style="display: inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"  onclick="return confirm('Voulez-vous vraiment supprimer cette these?')"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="lien-pagination my-4">
            {{ $theses->links() }}
        </div>
    </div>
 </div>

@endsection


