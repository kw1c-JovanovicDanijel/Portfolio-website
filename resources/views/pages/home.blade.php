<x-layouts.app>
    <section class="relative w-full h-screen bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-700 text-white overflow-hidden flex items-center justify-center">
        <!-- Achtergronddecoraties -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute bg-white/10 rounded-full w-96 h-96 top-[-150px] left-[-150px] animate-ping-slow"></div>
            <div class="absolute bg-white/10 rounded-full w-72 h-72 bottom-[-120px] right-[-100px] animate-ping-slow delay-2000"></div>
            <div class="absolute bg-white/5 rounded-full w-80 h-80 top-1/4 left-3/4 animate-spin-slow"></div>
            <div class="absolute bg-white/5 rounded-full w-60 h-60 bottom-1/3 left-1/4 animate-spin-slow-reverse"></div>
            <div class="absolute bg-white/20 rounded-full w-[500px] h-[500px] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 animate-bounce-slow"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 text-center px-6">
            <h1 class="text-6xl sm:text-7xl md:text-8xl font-extrabold leading-tight mb-6 drop-shadow-xl">
                Hi, ik ben <span class="text-yellow-300">Danijel Jovanovic</span>
            </h1>

            <p class="text-xl sm:text-2xl md:text-3xl text-gray-200 mb-6">
                Software Developer met een passie voor moderne webapplicaties
            </p>

            <p class="text-md sm:text-lg md:text-xl text-gray-300 max-w-2xl mx-auto mb-10">
                Ik bouw snelle, gebruiksvriendelijke en visueel aantrekkelijke websites en applicaties.
                Of het nu gaat om een strak design of complexe functionaliteit ik hou ervan om ideeën tot leven te brengen.
            </p>

            <div class="flex justify-center gap-6 flex-wrap text-lg">
                <a href="{{ route('projects') }}"
                   class="bg-yellow-400 text-gray-900 font-bold px-10 py-5 rounded-full shadow-2xl hover:shadow-[0_25px_50px_rgba(0,0,0,0.25)] transition transform hover:-translate-y-2 hover:scale-110">
                    Bekijk mijn projecten
                </a>
                <a href="mailto:danijel.jovanovic@edu-kw1c.nl"
                   class="border-2 border-white text-white font-bold px-10 py-5 rounded-full hover:bg-white hover:text-gray-900 transition transform hover:-translate-y-2 hover:scale-110">
                    Neem contact op
                </a>
            </div>
        </div>

        <!-- Subtiele overlay voor contrast -->
        <div class="absolute inset-0 bg-black/10"></div>
    </section>

    <style>
        @keyframes spin-slow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes spin-slow-reverse {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(-360deg); }
        }
        @keyframes ping-slow {
            0%, 100% { transform: scale(1); opacity: 0.1; }
            50% { transform: scale(1.3); opacity: 0.2; }
        }
        @keyframes bounce-slow {
            0%, 100% { transform: translate(-50%, -50%) translateY(0); }
            50% { transform: translate(-50%, -50%) translateY(-30px); }
        }
        .animate-spin-slow { animation: spin-slow 60s linear infinite; }
        .animate-spin-slow-reverse { animation: spin-slow-reverse 60s linear infinite; }
        .animate-ping-slow { animation: ping-slow 8s ease-in-out infinite; }
        .animate-bounce-slow { animation: bounce-slow 10s ease-in-out infinite; }
    </style>
</x-layouts.app>
