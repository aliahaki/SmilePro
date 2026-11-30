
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
        <main class="dashboard flex-1 min-w-0 p-4 md:p-8">

            <!-- Header -->
            <header class="dashboard-header mb-6">

                <h1 class="text-2xl font-bold">
                    Facturen overzicht
                </h1>

                <p class="text-gray-500 mt-1">
                    Bekijk het overzicht van alle facturen.
                </p>

            </header>

            <!-- Foutmelding -->
            @if (session('error'))

                <div role="alert"
                     class="mb-6 p-4 rounded-lg border border-red-200 bg-red-50 text-red-700">

                    <p class="font-semibold">
                        Factuur niet beschikbaar
                    </p>

                    <p class="mt-1 text-sm">
                        {{ session('error') }}
                    </p>

                </div>

            @endif

            <!-- Facturen overzicht -->
            <div class="patienten-tabel overflow-x-auto">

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
                                Acties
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
                                        {{ $factuur->PatientNaam  }}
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

                                    <span class="whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($factuur->Factuurdatum)->format('d-m-Y') }}
                                    </span>

                                </td>

                                <!-- Vervaldatum -->
                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Vervaldatum:
                                    </span>

                                    <span class="whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($factuur->Vervaldatum)->format('d-m-Y') }}
                                    </span>

                                </td>

                                <!-- Totaalbedrag -->
                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Totaalbedrag:
                                    </span>

                                    <span class="font-medium text-gray-900 whitespace-nowrap">
                                        € {{ number_format($factuur->totaalbedrag, 2, ',', '.') }}
                                    </span>

                                </td>

                                
                                </td>

                                <!-- Acties -->
                                <td class="flex justify-between items-center py-3 md:px-4 md:table-cell">

                                    <span class="font-semibold text-gray-500 text-sm md:hidden">
                                        Acties:
                                    </span>

                                    <a href="{{ route('facturen.bekijken', $factuur->Id) }}"
                                       class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-teal-100 hover:bg-teal-200 text-teal-800 rounded-lg text-sm font-medium transition whitespace-nowrap">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-4 w-4"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="2"
                                             aria-hidden="true">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />

                                        </svg>

                                        Bekijk factuur

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <!-- Geen facturen gevonden -->
                            <tr class="bg-white">

                                <td colspan="8" class="p-10 text-center text-gray-600">

                                    <div class="flex flex-col items-center gap-3">

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-12 w-12 text-gray-400"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             aria-hidden="true">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M9 12h6m-6 4h6M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z" />

                                        </svg>

                                        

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

        </main>

    </div>

</body>

</html>
