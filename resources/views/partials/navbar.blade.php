<nav class="bg-white shadow-lg fixed w-full top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <div class=" flex items-center">
                    <img class="w-8 mr-2" src="{{ asset('images/logo_prov.png') }}" alt="Logo">
                    <span class="text-xl font-bold text-violet-900 my-auto">SIS-KOPPER</span>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="#beranda"
                        class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">Beranda</a>
                    <a href="#fitur"
                        class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">Fitur</a>
                    <a href="#tentang"
                        class="text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">Tentang</a>
                    @guest
                        <button onclick="showLoginModal()"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700 transition-colors">Masuk</button>
                    @endguest
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="text-indigo-500 hover:text-indigo-800 px-3 py-2 rounded-md text-sm font-medium transition-colors ring">Dashboard</a>
                        <button type="button" onclick="showLogoutModal()"
                            class="bg-red-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-red-600 transition-colors">
                            Keluar
                        </button>
                    @endauth
                </div>
            </div>
            <div class="md:hidden">
                <button onclick="toggleMobileMenu()" class="text-gray-700 hover:text-indigo-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobileMenu" class="md:hidden hidden bg-white border-t">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="#beranda"
                class="block text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-base font-medium">Beranda</a>
            <a href="#fitur"
                class="block text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-base font-medium">Fitur</a>
            <a href="#tentang"
                class="block text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-md text-base font-medium">Tentang</a>
            @guest
                <button onclick="showLoginModal()"
                    class="block w-full text-left bg-indigo-600 text-white px-3 py-2 rounded-md text-base font-medium hover:bg-indigo-700">Masuk</button>
            @endguest
            @auth
                <a href="{{ route('dashboard') }}"
                            class="text-indigo-500 hover:text-indigo-800 px-3 py-2 rounded-md text-sm font-medium transition-colors ring">Dashboard</a>
                <button type="button" onclick="showLogoutModal()"
                    class="bg-red-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-red-600 transition-colors">
                    Keluar
                </button>
            @endauth
        </div>
    </div>
</nav>
