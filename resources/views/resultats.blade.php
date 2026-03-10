@extends('layouts.app')

@section('title', 'Résultat - École La Plume')

@section('content')
    <h2 class="text-center">Liste des notes</h2>

    <form class="d-flex justify-content-center gap-2 my-3" method="GET" action="{{ route('resultats') }}">
        <input type="text" class="form-control" style="max-width: 240px" name="q" placeholder="Entrer un nom" value="{{ request('q') }}">
        <button class="btn btn-secondary btn-sm" type="submit">Rechercher</button>
    </form>

    @php
        $recherche = strtolower(request('q', ''));
        $notesFiltrees = collect($notes)->filter(function ($note) use ($recherche) {
            if ($recherche === '') {
                return true;
            }

            return str_contains(strtolower($note['nom']), $recherche);
        });
    @endphp

    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Nom</th>
            <th>Note</th>
        </tr>
        </thead>
        <tbody>
        @forelse($notesFiltrees as $note)
            <tr>
                <td>{{ $note['nom'] }}</td>
                <td>{{ $note['note'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2" class="text-center">Aucun élève trouvé</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection