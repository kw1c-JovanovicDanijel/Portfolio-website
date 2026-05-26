<x-layouts.app>
    <section class="relative py-20 px-6 bg-gradient-to-r from-blue-50 via-indigo-50 to-purple-50 overflow-hidden min-h-screen">
        <!-- Achtergrond -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-purple-200 rounded-full opacity-20 -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-indigo-200 rounded-full opacity-20 translate-x-1/3 translate-y-1/3 animate-pulse delay-2000"></div>

        <div class="max-w-4xl mx-auto relative z-10">

            <!-- Terug knop -->
            <div class="mb-8">
                <a href="{{ route('projects') }}"
                   class="inline-flex items-center gap-2 text-purple-600 hover:text-purple-800 font-semibold transition group">
                    <span class="transform group-hover:-translate-x-1 transition">←</span>
                    Terug naar projecten
                </a>
            </div>

            @php
                $title = strtolower($project['title']);

                if (str_contains($title, 'lamna') || str_contains($title, 'vrijwilligersportaal')) {
                    $year = 2026;
                } else {
                    $year = 2025;
                }

                if (str_contains($title, 'chocolate')) {
                    $features = [
                        'Speciaal voor Prestop tablets ontwikkeld',
                        'Interactieve weergave van historische chocoladeblikken',
                        'Touch-geoptimaliseerde museum ervaring',
                        'Offline / vaste locatie presentatie',
                    ];
                } elseif (str_contains($title, 'lamna')) {
                    $features = [
                        'Alleen voor laptop gebruik ontworpen',
                        'Efficiënt vrijwilligersbeheer systeem',
                        'Snelle en overzichtelijke admin interface',
                        'Focus op interne organisatie en workflow',
                    ];
                } elseif (str_contains($title, 'vrijwilligersportaal')) {
                    $features = [
                        'Progressive Web App (PWA)',
                        'Werkt op mobiel, tablet en desktop',
                        'Realtime vrijwilligersbeheer',
                        'Altijd en overal toegankelijk',
                    ];
                } else {
                    $features = [
                        'Modern en responsive design',
                        'Gebruiksvriendelijke interface',
                        'Snelle en efficiënte werking',
                        'Schaalbare architectuur',
                    ];
                }
            @endphp

                <!-- Project card -->
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl overflow-hidden shadow-xl">

                <!-- Header -->
                <div class="h-64 md:h-80 bg-gradient-to-r from-purple-500 via-blue-500 to-indigo-500 flex items-center justify-center relative">
                    <div class="absolute inset-0 bg-black/20"></div>
                    <div class="relative z-10 text-center">
                        <span class="text-8xl md:text-9xl">🚀</span>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-8 md:p-10">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">
                        {{ $project['title'] }}
                    </h1>

                    <div class="flex flex-wrap gap-3 mb-6">
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">Voltooid</span>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                            {{ $year }}
                        </span>
                    </div>

                    <p class="text-gray-700 leading-relaxed text-lg mb-8">
                        {{ $project['description'] }}
                    </p>

                    <!-- Project details -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">📋 Over dit project</h2>

                    <p class="text-gray-600 leading-relaxed mb-8">
                        @if(str_contains($title, 'chocolate'))
                            Dit project is ontwikkeld voor Prestop tablets en richt zich op het presenteren van historische chocoladeblikken in een interactieve ervaring. Het is speciaal geoptimaliseerd voor gebruik op tablets in een museum- of presentatieomgeving.

                        @elseif(str_contains($title, 'lamna'))
                            Lamna is een interne applicatie die is ontwikkeld om vrijwilligers te beheren. Deze tool is uitsluitend ontworpen voor laptopgebruik en focust op overzicht, snelheid en efficiënt administratiebeheer.

                        @elseif(str_contains($title, 'vrijwilligersportaal'))
                            Het Vrijwilligersportaal is een progressieve webapp (PWA) die volledig responsive is en werkt op alle apparaten. Het systeem is gebouwd om vrijwilligers eenvoudig te beheren, overal en altijd toegankelijk.

                        @else
                            Dit project is ontwikkeld met focus op gebruiksvriendelijkheid, performance en een moderne uitstraling. Het doel was om een sterke en betrouwbare oplossing te bouwen die aansluit bij de wensen van de gebruiker.
                        @endif
                    </p>

                    <!-- Features -->
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">✨ Kenmerken</h2>

                    <ul class="space-y-2 text-gray-600">
                        @foreach($features as $feature)
                            <li class="flex items-center gap-2">✓ {{ $feature }}</li>
                        @endforeach
                    </ul>

                </div>
            </div>
        </div>
    </section>

    <style>
        .animate-pulse {
            animation: pulse 8s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.2; }
            50% { transform: scale(1.1); opacity: 0.3; }
        }
    </style>
</x-layouts.app>
