

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un stagiaire</title>

    <!-- Bootstrap JS local -->
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Font Awesome local -->
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">

<!-- CSS principal -->
    <link rel="stylesheet" href="{{ asset('style.css') }}">

   
</head>
<body>

<div class="container">
    <h1 class="text-center mb-4">
        <i class="fa-solid fa-user-plus"></i> Ajouter un stagiaire
    </h1>

    <form method="post">
    @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Nom *</label>
                <input type="text" name="nom" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Prénom *</label>
                <input type="text" name="prenom" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Formation</label>
                <select name="formation" class="form-select">
                    <option value="">-- Choisir --</option>
                    <option>Programmation</option>
                    <option>Réseaux</option>
                    <option>Bureautique</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Date d'inscription</label>
            <input type="date" name="date_inscription" class="form-control">
        </div>

<div class="actions">
            <button type="submit" class="btn">
                <i class="fa-solid fa-floppy-disk"></i> Enregistrer
            </button>
            <a href="{{ route('welcome') }}" class="btn btn-secondary">
                
                <i class="fa-solid fa-arrow-left"></i> Retour
            </a>
        </div>

    </form>
</div>
    <!-- Bootstrap JS local -->
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
