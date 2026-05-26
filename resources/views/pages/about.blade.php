<x-layouts.app>
    <section class="relative py-20 px-6 bg-gradient-to-r from-blue-50 via-indigo-50 to-purple-50 overflow-hidden">

        <!-- achtergrond -->
        <div class="absolute top-0 left-0 w-72 h-72 bg-purple-200 rounded-full opacity-20 -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-indigo-200 rounded-full opacity-20 translate-x-1/3 translate-y-1/3 animate-pulse delay-2000"></div>

        <div class="max-w-6xl mx-auto">

            <!-- TITLE -->
            <div class="text-center mb-16">
                <h1 class="text-5xl md:text-7xl font-extrabold text-gray-900 mb-4">
                    Over <span class="bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent">mij</span>
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Leer mij beter kennen — mijn passie, mijn ontwikkeling en mijn ambities
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-12">

                <!-- LINKS -->
                <div class="space-y-8">

                    <!-- intro -->
                    <div class="bg-white/40 backdrop-blur-sm rounded-2xl p-6 shadow-lg">
                        <h2 class="text-2xl font-bold mb-3 flex items-center gap-2">👋 Hallo! Ik ben Danijel</h2>
                        <p class="text-gray-700 leading-relaxed">
                            Ik ben een software developer die graag werkt aan moderne en creatieve weboplossingen.
                            Ik vind het leuk om ideeën om te zetten in werkende digitale producten.
                        </p>
                    </div>

                    <!-- webdev -->
                    <div class="bg-white/40 backdrop-blur-sm rounded-2xl p-6 shadow-lg">
                        <h2 class="text-2xl font-bold mb-3 flex items-center gap-2">💻 Webdeveloper</h2>
                        <p class="text-gray-700 mb-4 leading-relaxed">
                            Ik richt mij op het bouwen van gebruiksvriendelijke webapplicaties met aandacht voor design,
                            performance en een goede gebruikerservaring.
                        </p>
                    </div>

                </div>

                <!-- RECHTS -->
                <div class="space-y-8">

                    <!-- gamer + voetbal gecombineerd -->
                    <div class="bg-white/40 backdrop-blur-sm rounded-2xl p-6 shadow-lg">
                        <h2 class="text-2xl font-bold mb-3 flex items-center gap-2">🎮 ⚽ Passies</h2>

                        <p class="text-gray-700 mb-4 leading-relaxed">
                            In mijn vrije tijd hou ik mij bezig met gaming en voetbal.
                            Dit helpt mij met strategie, teamwork en creatief denken.
                        </p>
                    </div>

                    <!-- doelen -->
                    <div class="bg-gradient-to-r from-purple-500 to-blue-500 rounded-2xl p-6 text-white">
                        <h2 class="text-2xl font-bold mb-3">🎯 Doelen</h2>

                        <ul class="space-y-2 text-white/90">
                            <li>• Groeien tot een sterke full-stack developer</li>
                            <li>• Werken aan echte grote projecten met impact</li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <style>
        @keyframes pulse {
            0%,100% { transform: scale(1); opacity: .2; }
            50% { transform: scale(1.1); opacity: .3; }
        }
        .animate-pulse { animation: pulse 8s ease-in-out infinite; }
    </style>
</x-layouts.app>
