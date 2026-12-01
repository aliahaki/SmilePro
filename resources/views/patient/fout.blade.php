<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmilePro | Gegevens niet beschikbaar</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/patient-portaal.css') }}">
</head>

<body class="error-page">

    <main class="error-card" role="alert">

        <div class="error-icon">
            <i class="fa-solid fa-exclamation"></i>
        </div>

        <h1>SmilePro</h1>

        <h2>
            Uw gegevens kunnen momenteel niet worden geladen
        </h2>

        <p>Probeer het later opnieuw.</p>

        <a href="{{ route('patient.dashboard') }}" class="error-button">
            Terug naar dashboard
        </a>

    </main>

</body>

</html>
