<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chargement...</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="loading-page">
    <div class="loader">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
        <p>Chargement du tableau de bord...</p>
    </div>

    <script>
        // Redirection automatique vers le dashboard après 2 secondes
        setTimeout(function() {
            window.location.href = "{{ route('dashboard') }}";
        }, 2000);
    </script>
</body>
</html>