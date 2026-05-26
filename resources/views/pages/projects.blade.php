<x-layouts.app>
    <section class="relative py-20 px-6 bg-gradient-to-r from-blue-50 via-indigo-50 to-purple-50 overflow-hidden min-h-screen">
        <!-- Achtergrond -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-purple-200 rounded-full opacity-20 -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-indigo-200 rounded-full opacity-20 translate-x-1/3 translate-y-1/3 animate-pulse delay-2000"></div>

        <div class="max-w-6xl mx-auto relative z-10">
            <!-- Titel -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 mb-4">
                    Mijn <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">Projecten</span>
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Een overzicht van mijn werk en wat ik heb gebouwd
                </p>
            </div>

            @if(count($projects) > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                    @foreach($projects as $project)
                        <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-300 hover:-translate-y-3 border border-gray-100">

                            <!-- Image -->
                            <div class="h-52 bg-gradient-to-r from-purple-500 via-blue-500 to-indigo-500 flex items-center justify-center relative overflow-hidden">
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition"></div>

                                <span class="text-6xl transform group-hover:scale-125 transition duration-500">
                                    @switch($project['id'] % 5)
                                        @case(0) 🚀 @break
                                        @case(1) 💻 @break
                                        @case(2) 👤 @break
                                        @case(3) 📱 @break
                                        @case(4) 🎨 @break
                                    @endswitch
                                </span>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-purple-600 transition">
                                    {{ $project['title'] }}
                                </h3>

                                <p class="text-gray-600 mb-6 leading-relaxed">
                                    {{ $project['description'] }}
                                </p>

                                <a href="{{ route('projects.show', $project['id']) }}"
                                   class="inline-flex items-center gap-2 text-purple-600 font-semibold hover:text-purple-800 transition">
                                    Bekijk project
                                    <span class="transform group-hover:translate-x-1 transition">→</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty -->
                <div class="text-center py-20">
                    <div class="text-7xl mb-6">📂</div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">Geen projecten gevonden</h3>
                    <p class="text-gray-500">Er zijn nog geen projecten toegevoegd.</p>
                </div>
            @endif

            <!-- CTA -->
            <div class="mt-20 bg-gradient-to-r from-purple-500 to-blue-500 rounded-2xl p-10 text-center text-white shadow-xl">
                <p class="text-2xl font-semibold mb-4">Heb je een idee voor een project?</p>
                <a href="mailto:danijel.jovanovic@edu-kw1c.nl" class="inline-block bg-white text-purple-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
                    Neem contact op →
                </a>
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
