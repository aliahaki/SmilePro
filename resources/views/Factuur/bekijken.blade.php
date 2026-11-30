
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Factuur {{ $factuur->Factuurnummer }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            padding: 30px;
            color: #333;
        }

        .factuur {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 50px;
            border-radius: 8px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
        }

        h1 {
            color: #2563eb;
        }

        .gegevens {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .details {
            margin-top: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        .totaal {
            text-align: right;
            font-size: 24px;
            color: #2563eb;
            margin-top: 30px;
        }

        .print {
            display: block;
            margin: 20px auto;
            padding: 12px 25px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .factuur {
                max-width: none;
                padding: 20px;
            }

            .print {
                display: none;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }
    </style>
</head>

<body>

<div class="factuur">

    <div class="header">
        <div>
            <h1>SmilePro</h1>
            <p>Tandheelkundige praktijk</p>
        </div>

        <div>
            <h1>FACTUUR</h1>
            <strong>{{ $factuur->Factuurnummer }}</strong>
        </div>
    </div>

    <div class="gegevens">
        <div>
            <h3>Factuur aan:</h3>
            <p>
                {{ $factuur->Voornaam }}
                {{ $factuur->Achternaam }}
            </p>
            <p>Patiëntnummer: {{ $factuur->PatientId }}</p>
        </div>

        <div>
            <h3>Factuurgegevens:</h3>
            <p>
                Factuurdatum:
                {{ \Carbon\Carbon::parse($factuur->Factuurdatum)->format('d-m-Y') }}
            </p>

            <p>
                Vervaldatum:
                {{ \Carbon\Carbon::parse($factuur->Vervaldatum)->format('d-m-Y') }}
            </p>
        </div>
    </div>

    <div class="details">
        <h3>Factuurspecificatie</h3>

        <table>
            <thead>
                <tr>
                    <th>Omschrijving</th>
                    <th>Bedrag</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Tandheelkundige behandeling</td>
                    <td>
                        € {{ number_format($factuur->totaalbedrag, 2, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="totaal">
            <strong>
                Totaal: €
                {{ number_format($factuur->totaalbedrag, 2, ',', '.') }}
            </strong>
        </div>

        @if($factuur->opmerkingen)
            <p>
                <strong>Opmerkingen:</strong>
                {{ $factuur->opmerkingen }}
            </p>
        @endif
    </div>

    <button class="print" onclick="window.print()">
        Factuur afdrukken / opslaan als PDF
    </button>

</div>

</body>
</html>
