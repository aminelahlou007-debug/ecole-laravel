@extends('layouts.app')

@section('title', 'Accueil - École La Plume')

@section('content')
    <h2 class="mb-3">Présentation de l'école la plume</h2>
    <p class="text-muted">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Laboriosam nihil dicta vero atque ipsam,
        ut nam pariatur voluptatum hic optio error dolores aliquid, consectetur eius quidem, praesentium
        voluptate delectus earum.
    </p>

    <div class="row g-3 mt-2">
        @foreach($articles as $article)
            <div class="col-md-4">
                <x-article
                    :image="$article['image']"
                    :titre="$article['titre']"
                    :texte="$article['texte']"
                    :url="$article['url']"
                />
            </div>
        @endforeach
    </div>
@endsection