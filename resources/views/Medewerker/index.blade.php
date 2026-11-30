<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medewerkers | SmilePro</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <!-- Verwijder deze CDN regel als je Tailwind al via Vite/app.css laadt -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
    <!-- Flex-col op mobiel, flex-row op desktop -->
    <div class="app-layout flex flex-col md:flex-row min-h-screen">
        
        <!-- Sidebar: volledige breedte op mobiel, vaste breedte op desktop -->
        <aside class="sidebar w-full md:w-64 shrink-0">
            <a class="brand block p-4" href="{{ url('/') }}">
                Smile<span>Pro</span>
            </a>

            <!-- Navigatie: horizontaal/flex op mobiel, onder elkaar op desktop -->
            <nav class="sidebar-nav flex flex-row md:flex-col overflow-x-auto gap-2 p-2 md:p-4" aria-label="Hoofdnavigatie">
                <a class="whitespace-nowrap px-3 py-2 rounded" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="whitespace-nowrap px-3 py-2 rounded" href="{{ url('/agenda') }}">Agenda</a>
                <a class="whitespace-nowrap px-3 py-2 rounded" href="{{ route('patienten.index') }}">Patiënten</a>
                <a class="whitespace-nowrap px-3 py-2 rounded" href="{{ url('/behandelingen') }}">Behandelingen</a>
                <a class="whitespace-nowrap px-3 py-2 rounded" href="{{ route('Medewerker.index') }}" aria-current="page">Medewerker</a>
            </nav>
        </aside>

        <main class="dashboard flex-1 p-4 md:p-8">
            <header class="dashboard-header mb-6">
                <h1 class="text-2xl font-bold">Medewerkers overzicht</h1>
            </header>

            <div class="patienten-tabel">
                <!-- Op mobiel (block) worden rijen kaartjes; vanaf 'md' (table) weer een echte tabel -->
                <table class="w-full text-left border-collapse block md:table" aria-label="Geregistreerde medewerkers">
                    
                    <!-- Tabelkoppen verbergen op mobiel (hidden), tonen op desktop (md:table-header-group) -->
                    <thead class="hidden md:table-header-group bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">Naam</th>
                            <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">Functie</th>
                            <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">E-mailadres</th>
                            <th scope="col" class="py-3 px-4 font-semibold text-sm text-gray-600">Beschikbaarheid</th>
                        </tr>
                    </thead>

                    <tbody class="block md:table-row-group space-y-4 md:space-y-0">
                        @foreach ($medewerkers as $medewerker)
                            <!-- Elke rij is een wit kaartje met schaduw op mobiel, en een normale rij op desktop -->
                            <tr class="block md:table-row bg-white md:bg-transparent p-4 md:p-0 rounded-lg shadow-sm md:shadow-none border border-gray-200 md:border-0 md:border-b hover:bg-gray-50 transition">
                                
                                <!-- Elke cel is op mobiel een flex-rij (label links, waarde rechts) -->
                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">
                                    <span class="font-semibold text-gray-500 text-sm md:hidden">Naam:</span>
                                    <span class="font-medium text-gray-900">{{ $medewerker->Naam }}</span>
                                </td>

                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">
                                    <span class="font-semibold text-gray-500 text-sm md:hidden">Functie:</span>
                                    <span>{{ $medewerker->Functie }}</span>
                                </td>

                                <td class="flex justify-between items-center py-2 md:py-3 md:px-4 border-b border-gray-100 md:border-none md:table-cell">
                                    <span class="font-semibold text-gray-500 text-sm md:hidden">E-mailadres:</span>
                                    <span class="break-all text-right md:text-left">{{ $medewerker->Email }}</span>
                                </td>

                                <td class="flex justify-between items-center pt-2 md:py-3 md:px-4 md:table-cell">
                                    <span class="font-semibold text-gray-500 text-sm md:hidden">Beschikbaarheid:</span>
                                    <span>{{ $medewerker->Beschikbaarheid }}</span>
                                </td>
                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($medewerkers->isEmpty())
                    <p class="mt-4 text-gray-600">Er zijn geen medewerkers gevonden.</p>
                @endif
            </div>
        </main>
    </div>

    @if ($medewerkers->isEmpty())
        <div class="medewerkers-toast fixed bottom-4 right-4 bg-white p-4 rounded-lg shadow-lg border border-gray-200">
            <strong class="block text-gray-900">Medewerkers overzicht</strong>
            <p class="text-sm text-gray-600">Er zijn geen medewerkers gevonden.</p>
        </div>

        <dialog id="medewerkers-melding"
                class="patienten-dialog rounded-lg p-6 shadow-xl backdrop:bg-black/50 max-w-sm w-full"
                aria-labelledby="melding-titel">

            <h2 id="melding-titel" class="text-lg font-bold mb-2">Medewerkers overzicht</h2>
            <p class="text-gray-600 mb-4">Er zijn geen medewerkers gevonden.</p>

            <form method="dialog" class="text-right">
                <button type="submit" autofocus class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Sluiten</button>
            </form>
        </dialog>

        <script>
            const melding = document.getElementById('medewerkers-melding');

            melding.showModal();

            setTimeout(() => {
                if (melding.open) {
                    melding.close();
                }
            }, 3000);
        </script>
    @endif

</body>
</html>