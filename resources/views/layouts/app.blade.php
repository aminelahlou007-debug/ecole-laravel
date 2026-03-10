<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'École La Plume')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f1f1;
        }

        .page-wrapper {
            max-width: 980px;
            margin: 20px auto;
            background: #fff;
        }

        .hero-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .main-content {
            min-height: 300px;
        }

        .footer-zone {
            background: #f8f9fa;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="page-wrapper border">
    <nav class="navbar navbar-expand-lg bg-light border-bottom px-3 py-2">
        <div class="container-fluid p-0">
            <a class="navbar-brand text-danger" href="{{ route('accueil') }}">École</a>

            <div class="collapse navbar-collapse show">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('accueil') ? 'active fw-bold' : '' }}" href="{{ route('accueil') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('presentation') ? 'active fw-bold' : '' }}" href="{{ route('presentation') }}">Présentation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('resultats') ? 'active fw-bold' : '' }}" href="{{ route('resultats') }}">Résultat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active fw-bold' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>

                <form class="d-flex" method="GET" action="#">
                    <input class="form-control form-control-sm me-2" type="search" placeholder="Search">
                    <button class="btn btn-sm btn-outline-success" type="submit">Rechercher</button>
                </form>
            </div>
        </div>
    </nav>

    <section class="text-center py-3 border-bottom">
        <h3 class="h4 mb-3">Le chemin vers l'excellence</h3>
        <img class="hero-image" src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1600&q=90" alt="Bannière école">
    </section>

    <main class="main-content p-4">
        @yield('content')
    </main>

    <footer class="footer-zone border-top p-3">
        <div class="row">
            <div class="col-md-4">
                <a class="d-block" href="{{ route('accueil') }}">Accueil</a>
                <a class="d-block" href="{{ route('presentation') }}">Présentation</a>
                <a class="d-block" href="{{ route('contact') }}">Contact</a>
            </div>
            <div class="col-md-4 text-md-center mt-2 mt-md-0">
                Téléphone : 06748285
            </div>
            <div class="col-md-4 text-md-end mt-2 mt-md-0">
                Adresse : Rue Mounahidia, Hay Saada, Fès
            </div>
        </div>
        <div class="text-center mt-2">© copyright 2023</div>
    </footer>
</div>
</body>
</html>