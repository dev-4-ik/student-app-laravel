<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des stagiaires</title>
    <!-- Bootstrap CSS local -->
    <link rel="stylesheet" href="{{asset('bootstrap/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('fontawesome/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('style.css')}}">
</head>
<body>

<div class="container">
     <h1>
        <i class="fa-solid fa-graduation-cap"></i> 
        Contôle N°2
    </h1>
    <h1>
        Application de gestion des stagiaires
    </h1>

    <p style="text-align: center; color: #718096; font-size: 18px; margin-bottom: 30px;">
        Bienvenue dans l'application de gestion des stagiaires du centre de formation.
    </p>

    <div class="menu">
        <a href="{{ route('students.create') }}" class="btn">
            <i class="fa-solid fa-user-plus"></i> Ajouter un stagiaire
        </a>

        <a href="{{ route('students.read') }}" class="btn">
            <i class="fa-solid fa-list"></i> Liste des stagiaires
        </a>
    </div>
</div>
</div>
    <!-- Bootstrap JS local -->
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
