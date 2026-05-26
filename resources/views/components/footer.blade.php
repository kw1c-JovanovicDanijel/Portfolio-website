<footer class="relative bg-[#0f172a] text-gray-300 overflow-hidden">
    <div class="absolute -top-24 -left-20 w-96 h-96 bg-blue-600/20 rounded-full blur-[100px]"></div>
    <div class="absolute -bottom-24 -right-20 w-96 h-96 bg-purple-600/20 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-6 py-16 grid md:grid-cols-2 gap-12 relative z-10 justify-items-center md:justify-items-start text-center md:text-left">

        <div>
            <h2 class="text-3xl font-extrabold text-white mb-4">
                Danijel <span class="text-purple-400">Jovanovic</span>
            </h2>
            <p class="text-gray-400 leading-relaxed">
                Software Developer • Webdevelopment • Creatief<br>
                <span class="text-sm opacity-80 text-blue-300">Gebouwd met passie voor moderne webapplicaties.</span>
            </p>
        </div>

        <div>
            <h3 class="text-lg font-bold mb-4 text-white uppercase tracking-wider">Contact</h3>
            <a href="mailto:danijel.jovanovic@edu-kw1c.nl"
               class="text-blue-400 hover:text-purple-400 transition-all duration-300 font-medium break-words flex items-center gap-2 justify-center md:justify-start">
                <span class="text-xl">📧</span> danijel.jovanovic@edu-kw1c.nl
            </a>
        </div>

    </div>

    <div class="py-6 text-center text-gray-500 text-sm border-t border-white/5 bg-black/20">
        © {{ date('Y') }} <span class="text-gray-400 font-semibold">Danijel Jovanovic</span> — Alle rechten voorbehouden.
    </div>
</footer>
