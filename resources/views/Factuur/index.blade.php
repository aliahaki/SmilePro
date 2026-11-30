<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facturen | SmilePro</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">

    <div class="app-layout flex flex-col md:flex-row min-h-screen">

        <!-- Sidebar -->
        <aside class="sidebar w-full md:w-64 shrink-0">

            <a class="brand block p-4" href="{{ url('/') }}">
                Smile<span>Pro</span>
            </a>

            <nav class="sidebar-nav flex flex-row md:flex-col overflow-x-auto gap-2 p-2 md:p-4"
                 aria-label="Hoofdnavigatie">

                <a class="whitespace-nowrap px-3 py-2 rounded"
                   href="{{ route('dashboard') }}">
                    Dashboard
                </a>

                <a class="whitespace-nowrap px-3 py-2 rounded"
                   href="{{ url('/agenda') }}">
                    Agenda
                </a>

                <a class="whitespace-nowrap px-3 py-2 rounded"
                   href="{{ route('patienten.index') }}">
                    Patiënten
                </a>

                <a class="whitespace-nowrap px-3 py-2 rounded"
                   href="{{ url('/behandelingen') }}">
                    Behandelingen
                </a>

                <a class="whitespace-nowrap px-3 py-2 rounded"
                   href="{{ route('Medewerker.index') }}">
                    Medewerker
                </a>

                <a class="whitespace-nowrap px-3 py-2 rounded bg-blue-100 text-blue-700"
                   href="{{ route('facturen.index') }}"
                   aria-current="page">
                    Facturen
                </a>

            </nav>

        </aside>

        <!-- Hoofdinhoud -->
        <main class="dashboard flex-1 p-4 md:p-8">

            <!-- Header -->
            <header class="dashboard-header mb-6">

                <h1 class="text-2xl font-bold">
                    Facturen overzicht
                </h1>

                <p class="text-gray-500 mt-1">
                    Bekijk het overzicht van alle facturen.
                </p>

            </header>

            <!-- Facturen overzicht -->
            <div class="patienten-tabel">

                <table class="w-full text-left border-collapse block md:table"
                       aria-label="Facturen overzicht">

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
                                Status
                            </th>

                        </tr>

                    </thead>

                    <!-- Tabelinhoud -->
                    <tbody class="block md:table-row-group space-y-4 md:space-y-0">

                        @forelse ($facturen as $factuur)

                            <tr class="block md:table-row bg-white md:bg-transparent p-4 md:p-0 rounded-lg shadow-sm md:shadow-none border border-gray-200 md:border-0 md:border-b hover:bg-gray-50 transition">

                                <!-- Factuurnummer -->
                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Factuurnummer:
                                    </span>

                                    <span class="font-medium text-gray-900">
                                        {{ $factuur->Factuurnummer }}
                                    </span>

                                </td>

                                <!-- Patiënt -->
                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Patiënt:
                                    </span>

                                    <span>
                                        {{ $factuur->PatientNaam }}
                                    </span>

                                </td>

                                <!-- Afspraak -->
                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Afspraak:
                                    </span>

                                    <span>
                                        {{ $factuur->AfspraakId }}
                                    </span>

                                </td>

                                <!-- Factuurdatum -->
                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Factuurdatum:
                                    </span>

                                    <span>
                                        {{ \Carbon\Carbon::parse($factuur->Factuurdatum)->format('d-m-Y') }}
                                    </span>

                                </td>

                                <!-- Vervaldatum -->
                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Vervaldatum:
                                    </span>

                                    <span>
                                        {{ \Carbon\Carbon::parse($factuur->Vervaldatum)->format('d-m-Y') }}
                                    </span>

                                </td>

                                <!-- Totaalbedrag -->
                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Totaalbedrag:
                                    </span>

                                    <span class="font-medium text-gray-900">
                                        € {{ number_format($factuur->totaalbedrag, 2, ',', '.') }}
                                    </span>

                                </td>

                                <!-- Status -->
                                <td class="flex justify-between items-center pt-2 md:py-3 md:px-4 md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Status:
                                    </span>

                                    @if ($factuur->Status === 'Betaald')

                                        <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">
                                            Betaald
                                        </span>

                                    @elseif ($factuur->Status === 'Openstaand')

                                        <span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-700">
                                            Openstaand
                                        </span>

                                    @else

                                        <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-700">
                                            Verlopen
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr class="bg-white">

                                <td colspan="7" class="p-4 text-gray-600">
                                    Er zijn geen facturen gevonden.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

                
            </div>

        </main>

    </div>

</body>
</html>
