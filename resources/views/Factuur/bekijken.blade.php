<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Factuur bekijken - SmilePro</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 30px;
            color: #1f2937;
        }

        .factuur {
            max-width: 850px;
            margin: 0 auto;
            background-color: white;
            padding: 45px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #059669;
            padding-bottom: 20px;
        }

        .logo {
            color: #059669;
            font-size: 32px;
            font-weight: bold;
        }

        .factuur-titel {
            text-align: right;
        }

        .factuur-titel h1 {
            margin: 0;
        }

        .gegevens {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            margin: 35px 0;
        }

        .gegevens > div {
            flex: 1;
        }

        h3 {
            color: #059669;
        }

        p {
            line-height: 1.6;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th {
            background-color: #059669;
            color: white;
            text-align: left;
            padding: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
        }

        .bedrag {
            text-align: right;
            white-space: nowrap;
        }

        .totaal {
            text-align: right;
            margin-top: 25px;
            padding: 20px;
            background-color: #ecfdf5;
            border-radius: 6px;
            font-size: 22px;
            font-weight: bold;
            color: #047857;
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 14px;
            color: #6b7280;
        }

        .acties {
            max-width: 850px;
            margin: 20px auto;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-terug {
            background-color: #374151;
            color: white;
        }

        .btn-print {
            background-color: #059669;
            color: white;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .factuur {
                padding: 20px;
            }

            .gegevens {
                flex-direction: column;
            }

            th, td {
                padding: 8px;
            }
        }

        @page {
            size: A4;
            margin: 15mm;
        }

        @media print {
            body {
                background-color: white;
                padding: 0;
            }

            .factuur {
                max-width: 100%;
                box-shadow: none;
                border-radius: 0;
                padding: 0;
            }

            .acties {
                display: none;
            }

            tr {
                break-inside: avoid;
            }

            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

    <div class="acties">

        <a href="{{ url()->previous() }}"
           class="btn btn-terug">
            Terug naar overzicht
        </a>

        <button onclick="window.print()"
                class="btn btn-print">
            Factuur afdrukken / PDF
        </button>

    </div>

    <div class="factuur">

        <!-- Factuur header -->
        <div class="header">

            <div>
                <div class="logo">SmilePro</div>
                <p>Tandartspraktijk</p>
            </div>

            <div class="factuur-titel">
                <h1>FACTUUR</h1>

                <p>{{ $factuur->Factuurnummer }}</p>
            </div>

        </div>

        <!-- Patiënt en factuurgegevens -->
        <div class="gegevens">

            <div>

                <h3>Patiëntgegevens</h3>

                <p>
                    <strong>Naam:</strong>
                    {{ $factuur->PatientNaam }}
                </p>

                <p>
                    <strong>E-mail:</strong>
                    {{ $factuur->Email }}
                </p>

                <p>
                    <strong>Telefoon:</strong>
                    {{ $factuur->Telefoonnummer ?? 'Niet bekend' }}
                </p>

            </div>

            <div>

                <h3>Factuurgegevens</h3>

                <p>
                    <strong>Factuurnummer:</strong>
                    {{ $factuur->Factuurnummer }}
                </p>

                <p>
                    <strong>Factuurdatum:</strong>
                    {{ \Carbon\Carbon::parse($factuur->Factuurdatum)->format('d-m-Y') }}
                </p>

                <p>
                    <strong>Vervaldatum:</strong>
                    {{ \Carbon\Carbon::parse($factuur->Vervaldatum)->format('d-m-Y') }}
                </p>

                <p>
                    <strong>Afspraaknummer:</strong>
                    {{ $factuur->AfspraakId }}
                </p>

            </div>

        </div>

        <!-- Behandelaar -->
        <h3>Behandelingsgegevens</h3>

        <p>
            <strong>Behandelaar:</strong>
            {{ $factuur->MedewerkerNaam }}
        </p>

        <p>
            <strong>Functie:</strong>
            {{ $factuur->MedewerkerFunctie }}
        </p>

        <p>
            <strong>Behandeldatum:</strong>
            {{ \Carbon\Carbon::parse($factuur->StartDatumTijd)->format('d-m-Y H:i') }}
        </p>

        <!-- Factuurregels -->
        <table>

            <thead>
                <tr>
                    <th>Behandeling</th>
                    <th>Duur</th>
                    <th class="bedrag">Bedrag</th>
                </tr>
            </thead>

            <tbody>

                <tr>

                    <td>
                        <strong>
                            {{ $factuur->BehandelingNaam }}
                        </strong>

                        <p>
                            {{ $factuur->BehandelingBeschrijving }}
                        </p>
                    </td>

                    <td>
                        {{ $factuur->DuurInminuten }} minuten
                    </td>

                    <td class="bedrag">
                        € {{ number_format($factuur->totaalbedrag, 2, ',', '.') }}
                    </td>

                </tr>

            </tbody>

        </table>

        <!-- Totaalbedrag -->
        <div class="totaal">

            Totaal te betalen:
            € {{ number_format($factuur->totaalbedrag, 2, ',', '.') }}

        </div>

        <!-- Eventuele opmerkingen -->
        @if(!empty($factuur->opmerkingen))

            <h3>Opmerkingen</h3>

            <p>{{ $factuur->opmerkingen }}</p>

        @endif

        <!-- Footer -->
        <div class="footer">

            <p>
                Gelieve het factuurbedrag uiterlijk op
                {{ \Carbon\Carbon::parse($factuur->Vervaldatum)->format('d-m-Y') }}
                te voldoen.
            </p>

            <p>
                Bedankt voor uw vertrouwen in SmilePro.
            </p>

        </div>

    </div>

</body>

</html>