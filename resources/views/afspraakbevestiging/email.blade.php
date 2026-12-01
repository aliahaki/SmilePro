<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Afspraakbevestiging SmilePro</title>
</head>
<body>
    <h1>Bedankt voor uw afspraak bij SmilePro!</h1>

    <p>Beste {{ $afspraak->Voornaam }} {{ $afspraak->Achternaam }},</p>

    <p>Uw afspraak is bevestigd. Hieronder vindt u de gegevens:</p>

    <h2>Gegevens van uw afspraak</h2>

    <p>
        <strong>Behandeling:</strong>
        {{ $afspraak->BehandelingNaam }}
    </p>

    <p>
        <strong>Medewerker:</strong>
        {{ $afspraak->MedewerkerNaam }}
    </p>

    <p>
        <strong>Datum:</strong>
        {{ \Carbon\Carbon::parse($afspraak->StartDatumTijd)->format('d-m-Y') }}
    </p>

    <p>
        <strong>Tijd:</strong>
        {{ \Carbon\Carbon::parse($afspraak->StartDatumTijd)->format('H:i') }}
        -
        {{ \Carbon\Carbon::parse($afspraak->EindDatumTijd)->format('H:i') }}
    </p>

    <p>Wij kijken uit naar uw komst!</p>

    <p>Met vriendelijke groet,<br>Team SmilePro</p>
</body>
</html>
