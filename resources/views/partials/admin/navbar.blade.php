<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-30">
    <div class="flex items-center justify-between px-4 sm:px-6 py-4">
        
        <div class="flex items-center flex-1 min-w-0 mr-4">
            <button onclick="toggleSidebar()" class="lg:hidden text-gray-600 hover:text-gray-900 mr-3 focus:outline-none flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            
            <h1 id="pageTitle" class="text-lg sm:text-2xl font-semibold text-gray-800 truncate" title="@yield('page-title')">
                @yield('page-title', 'Dashboard')
            </h1>
        </div>
        
        <div class="flex items-center space-x-2 sm:space-x-4 flex-shrink-0">
            
            <button class="relative text-gray-600 hover:text-gray-900 hidden xs:block">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-7a1 1 0 011-1h4a1 1 0 011 1v7h6M4 10l8-8 8 8"></path>
                </svg>
            </button>
            
            <div class="flex items-center space-x-2 sm:space-x-3">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-medium text-gray-700 truncate max-w-[150px]">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role ?? 'User' }}</p>
                </div>

                <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center flex-shrink-0">
                    @php
                        $name = auth()->user()->name;
                        $initials = strtoupper(substr($name, 0, 2));
                    @endphp
                    <span class="text-white text-sm font-medium">{{ $initials }}</span> 
                </div>
            </div>

            <button type="button" onclick="showNavbarLogoutModal()" class="bg-red-500 text-white px-3 py-1.5 sm:px-4 sm:py-2 rounded-md text-xs sm:text-sm font-medium hover:bg-red-600 transition-colors flex-shrink-0">
                Keluar
            </button>

        </div>
    </div>

    <div id="navbarLogoutModal" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity backdrop-blur-sm"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all w-full sm:my-8 sm:w-full sm:max-w-lg">
                    
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">Konfirmasi Keluar</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">Apakah Anda yakin ingin mengakhiri sesi ini?</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <form method="POST" action="{{ route('logout') }}" class="inline-block w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                                Ya, Keluar
                            </button>
                        </form>
                        
                        <button type="button" onclick="hideNavbarLogoutModal()" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showNavbarLogoutModal() {
            var modal = document.getElementById('navbarLogoutModal');
            if (modal) {
                modal.classList.remove('hidden');
            }
        }

        function hideNavbarLogoutModal() {
            var modal = document.getElementById('navbarLogoutModal');
            if (modal) {
                modal.classList.add('hidden');
            }
        }
    </script>
</header>