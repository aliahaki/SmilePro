@extends('patient.layout')

@section('titel', 'Facturen')

@section('inhoud')

    <style>
        /* Alleen de facturenpagina: geen invloed op de sidebar of topbar. */
        .facturen-pagina {
            min-width: 0;
            color: #1f2937;
        }

        .facturen-pagina .facturen-header {
            margin-bottom: 24px;
        }

        .facturen-pagina h1 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .facturen-pagina .facturen-header p {
            color: #6b7280;
            margin: 4px 0 0;
        }

        .facturen-pagina .facturen-tabel {
            overflow-x: auto;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .facturen-pagina table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        .facturen-pagina thead {
            background: #f3f4f6;
            color: #4b5563;
        }

        .facturen-pagina th,
        .facturen-pagina td {
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .facturen-pagina th {
            font-weight: 600;
        }

        .facturen-pagina tbody tr:hover {
            background: #f9fafb;
        }

        .facturen-pagina tbody tr:last-child td {
            border-bottom: 0;
        }

        .facturen-pagina .md\:hidden {
            display: none;
        }

        .facturen-pagina .whitespace-nowrap {
            white-space: nowrap;
        }

        .facturen-pagina .font-medium {
            font-weight: 500;
        }

        .facturen-pagina .font-semibold {
            font-weight: 600;
        }

        .facturen-pagina td a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 8px 16px;
            background: #ccfbf1;
            color: #115e59;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
        }

        .facturen-pagina td a:hover {
            background: #99f6e4;
        }

        .facturen-pagina [role="alert"] {
            margin-bottom: 24px;
            padding: 16px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
        }

        .facturen-pagina [role="alert"] p {
            margin: 4px 0;
        }

        .facturen-pagina td[colspan] {
            padding: 40px 16px;
            text-align: center;
            color: #6b7280;
        }

        .facturen-pagina td[colspan] i {
            font-size: 40px;
            color: #9ca3af;
        }

        @media (max-width: 767px) {
            .facturen-pagina .facturen-tabel {
                background: transparent;
                border: 0;
                overflow: visible;
            }

            .facturen-pagina table,
            .facturen-pagina tbody,
            .facturen-pagina tr {
                display: block;
                width: 100%;
            }

            .facturen-pagina thead {
                display: none;
            }

            .facturen-pagina tbody tr {
                box-sizing: border-box;
                background: white;
                padding: 12px;
                margin-bottom: 16px;
                border: 1px solid #e5e7eb;
                border-radius: 10px;
            }

            .facturen-pagina td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                padding: 10px 0;
                overflow-wrap: anywhere;
            }

            .facturen-pagina td:last-child {
                border-bottom: 0;
            }

            .facturen-pagina .md\:hidden {
                display: inline;
                color: #6b7280;
                font-weight: 600;
            }

            .facturen-pagina td[colspan] {
                display: block;
            }
        }
    </style>

    <div class="facturen-pagina">
        <!-- Header -->
        <header class="facturen-header mb-6">

            <h1 class="text-2xl font-bold">
                Facturen overzicht
            </h1>

            <p class="text-gray-500 mt-1">
                Bekijk het overzicht van alle facturen.
            </p>

        </header>

        <!-- Foutmelding -->
        @if (session('error'))

            <div role="alert" class="mb-6 p-4 rounded-lg border border-red-200 bg-red-50 text-red-700">

                <p class="font-semibold">
                    Factuur niet beschikbaar
                </p>

                <p class="mt-1 text-sm">
                    {{ session('error') }}
                </p>

            </div>

        @endif

        <!-- Facturen overzicht -->
        <div class="facturen-tabel overflow-x-auto">

            <table class="w-full text-left border-collapse block md:table" aria-label="Facturen overzicht">

                <!-- Tabelkoppen -->
                <thead class="hidden md:table-header-group bg-gray-100 border-b border-gray-200">

                    <tr>

                        <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">
                            Factuurnummer
                        </th>

                        <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">
                            Patiënt
                        </th>

                        <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">
                            Afspraak
                        </th>

                        <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">
                            Factuurdatum
                        </th>

                        <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">
                            Vervaldatum
                        </th>

                        <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">
                            Totaalbedrag
                        </th>

                        <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">
                            Acties
                        </th>

                    </tr>

                </thead>

                <!-- Tabelinhoud -->
                <tbody class="block md:table-row-group space-y-4 md:space-y-0">

                    @forelse ($facturen as $factuur)

                        <tr
                            class="block md:table-row bg-white md:bg-transparent p-4 md:p-0 rounded-lg shadow-sm md:shadow-none border border-gray-200 md:border-0 md:border-b hover:bg-gray-50 transition">

                            <!-- Factuurnummer -->
                            <td
                                class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                <span class="font-semibold text-gray-500 text-sm md:hidden">
                                    Factuurnummer:
                                </span>

                                <span class="font-medium text-gray-900">
                                    {{ $factuur->Factuurnummer }}
                                </span>

                            </td>

                            <!-- Patiënt -->
                            <td
                                class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                <span class="font-semibold text-gray-500 text-sm md:hidden">
                                    Patiënt:
                                </span>

                                <span>
                                    {{ $factuur->PatientNaam }}
                                </span>

                            </td>

                            <!-- Afspraak -->
                            <td
                                class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                <span class="font-semibold text-gray-500 text-sm md:hidden">
                                    Afspraak:
                                </span>

                                <span>
                                    {{ $factuur->AfspraakId }}
                                </span>

                            </td>

                            <!-- Factuurdatum -->
                            <td
                                class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                <span class="font-semibold text-gray-500 text-sm md:hidden">
                                    Factuurdatum:
                                </span>

                                <span class="whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($factuur->Factuurdatum)->format('d-m-Y') }}
                                </span>

                            </td>

                            <!-- Vervaldatum -->
                            <td
                                class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                <span class="font-semibold text-gray-500 text-sm md:hidden">
                                    Vervaldatum:
                                </span>

                                <span class="whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($factuur->Vervaldatum)->format('d-m-Y') }}
                                </span>

                            </td>

                            <!-- Totaalbedrag -->
                            <td
                                class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                <span class="font-semibold text-gray-500 text-sm md:hidden">
                                    Totaalbedrag:
                                </span>

                                <span class="font-medium text-gray-900 whitespace-nowrap">
                                    € {{ number_format($factuur->totaalbedrag, 2, ',', '.') }}
                                </span>

                            </td>

                            <!-- Acties -->
                            <td class="flex justify-between items-center py-3 md:px-4 md:table-cell">

                                <span class="font-semibold text-gray-500 text-sm md:hidden">
                                    Acties:
                                </span>

                                <a href="{{ route('facturen.bekijken', $factuur->Id) }}"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-teal-100 hover:bg-teal-200 text-teal-800 rounded-lg text-sm font-medium transition whitespace-nowrap">

                                    <i class="fa-regular fa-eye" aria-hidden="true"></i>

                                    Bekijk factuur

                                </a>

                            </td>

                        </tr>

                    @empty

                        <!-- Geen facturen gevonden -->
                        <tr class="bg-white">

                            <td colspan="7" class="p-10 text-center text-gray-600">

                                <div class="flex flex-col items-center gap-3">

                                    <i class="fa-regular fa-file-lines text-5xl text-gray-400" aria-hidden="true"></i>

                                    <p class="text-sm text-gray-500">
                                        Er zijn momenteel geen facturen beschikbaar.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


    </div>

@endsection