<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="text-2xl font-extrabold text-blue-600 hover:text-blue-500 transition">
            Danijel <span class="text-purple-600">Jovanovic</span>
        </a>

        <!-- Menu Desktop -->
        <div class="space-x-8 hidden md:flex">
            <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-500 font-medium transition">Home</a>
            <a href="{{ route('about') }}" class="text-gray-700 hover:text-blue-500 font-medium transition">Over mij</a>
            <a href="{{ route('skills') }}" class="text-gray-700 hover:text-blue-500 font-medium transition">Skills</a>
            <a href="{{ route('projects') }}" class="text-gray-700 hover:text-blue-500 font-medium transition">Projecten</a>
        </div>

        <!-- Mobile Button -->
        <div class="md:hidden">
            <button id="menu-btn" class="text-gray-700 focus:outline-none text-3xl">☰</button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden px-6 pb-4 md:hidden bg-white shadow-lg rounded-b-lg">
        <a href="{{ route('home') }}" class="block py-2 border-b border-gray-200 hover:bg-blue-50 rounded transition">Home</a>
        <a href="{{ route('about') }}" class="block py-2 border-b border-gray-200 hover:bg-blue-50 rounded transition">Over mij</a>
        <a href="{{ route('skills') }}" class="block py-2 border-b border-gray-200 hover:bg-blue-50 rounded transition">Skills</a>
        <a href="{{ route('projects') }}" class="block py-2 hover:bg-blue-50 rounded transition">Projecten</a>
    </div>

    <script>
        document.getElementById('menu-btn').addEventListener('click', function () {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</nav>
