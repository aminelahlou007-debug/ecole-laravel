@props(['image', 'titre', 'texte', 'url'])

<div class="card h-100">
    <img src="{{ $image }}" class="card-img-top" alt="{{ $titre }}" style="height: 140px; object-fit: cover;">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $titre }}</h5>
        <p class="card-text">{{ $texte }}</p>
        <a href="{{ $url }}" class="btn btn-primary btn-sm mt-auto">Lire la suite</a>
    </div>
</div>