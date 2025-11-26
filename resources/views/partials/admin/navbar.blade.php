<header class="bg-white shadow-sm border-b border-gray-200">
    <div class="flex items-center justify-between px-6 py-4">
        <div class="flex items-center">
            <button onclick="toggleSidebar()" class="lg:hidden text-gray-600 hover:text-gray-900 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            
            <h1 id="pageTitle" class="text-2xl font-semibold text-gray-800">
                @yield('page-title', 'Dashboard')
            </h1>
        </div>
        
        <div class="flex items-center space-x-4">
            
            <button class="relative text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4 19h6v-7a1 1 0 011-1h4a1 1 0 011 1v7h6M4 10l8-8 8 8"></path>
                </svg>
                
                @php $notificationCount = 3; @endphp @if(isset($notificationCount) && $notificationCount > 0)
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                        {{ $notificationCount }}
                    </span>
                @endif
            </button>
            
            <div class="flex items-center space-x-3">
                <div class="text-right">
                    <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role ?? 'User' }}</p>
                </div>
                <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center">
                    @php
                        $name = auth()->user()->name;
                        $words = explode(" ", $name);
                        $initials = '';
                        foreach ($words as $word) {
                            $initials .= strtoupper(substr($word, 0, 1));
                        }
                    @endphp
                    <span class="text-white text-sm font-medium">{{ substr($initials, 0, 2) }}</span> 
                </div>
            </div>

            <button type="button" onclick="showLogoutModal()" class="bg-red-500 text-white px-3 py-1 rounded-md text-sm font-medium hover:bg-red-600 transition-colors">
                Keluar
            </button>

        </div>
    </div>
</header>