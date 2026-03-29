<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des stagiaires</title>
    <!-- Bootstrap JS local -->
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Font Awesome local -->
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">

<!-- CSS principal -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<div class="container">
    <h1>
        <i class="fa-solid fa-list"></i> 
        Liste des stagiaires
    </h1>

    <table>
        <thead>
            <tr>
                <th><i class="fa-solid fa-user"></i> Nom</th>
                <th><i class="fa-solid fa-user"></i> Prénom</th>
                <th><i class="fa-solid fa-envelope"></i> Email</th>
                <th><i class="fa-solid fa-phone"></i> Téléphone</th>
                <th><i class="fa-solid fa-book"></i> Formation</th>
                <th><i class="fa-solid fa-calendar"></i> Date</th>
            </tr>
        </thead>
        <tbody>
        <!-- Remplacez cette section par une boucle PHP pour afficher les données réelles de la base de données -->
            @foreach($students as $student)
            <tr>
                <td>{{ $student->nom }}</td>
                <td>{{ $student->prenom }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->telephone }}</td>
                <td>{{ $student->formation }}</td>
                <td>{{ $student->created_at?->format('d/m/Y') ?? 'N/A' }}</td>
            </tr>
            @endforeach
            
        </tbody>
    </table>

    <p class="total">Nombre total de stagiaires : <strong>{{ $students->count() }}</strong></p>
    

    <div style="text-align: center;">
        <a href="{{ route('students.create') }}" class="link">
            <i class="fa-solid fa-user-plus"></i> Ajouter un stagiaire
        </a>
    </div>
</div>
</body>
</html>
