<div id="sidebar"
    class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg sidebar-transition transform lg:translate-x-0 -translate-x-full">
    <div class="flex items-center justify-center h-16 bg-indigo-600">
        <div class="flex items-center">
            <div class="bg-white rounded-full w-12">
                <img src="{{ asset('images/logo_prov.png') }}" alt="" class="p-2">
            </div>
            <span class="ml-2 text-xl font-bold text-white">SIS-KOPPER</span>
        </div>
    </div>

    <nav class="mt-8">
        <div class="px-4 space-y-2">
            {{-- 1. DASHBOARD (Semua Role) --}}
            <a href="{{ route('dashboard') }}"
                class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors
                {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5 mr-3">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                </svg>
                Dashboard
            </a>

            {{-- 2. SURAT MASUK / DISPOSISI SURAT (Semua Role) --}}
            <a href="{{ route('surat-masuk.index') }}"
                class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors
                {{ request()->routeIs('surat-masuk.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700' }}">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5 mr-3">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5a3.375 3.375 0 0 0-3.375 3.375v2.625m0 0H14.25m-2.625 0H19.5m0 0v2.625a3.375 3.375 0 0 1-3.375 3.375h-1.5a3.375 3.375 0 0 1-3.375-3.375v-2.625m0 0H14.25m-2.625 0H19.5m-16.5 0H.75c.621 0 1.125-.504 1.125-1.125V8.25c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v4.875c0 .621-.504 1.125-1.125 1.125H19.5m-16.5 0v2.625a3.375 3.375 0 0 0 3.375 3.375h1.5a3.375 3.375 0 0 0 3.375-3.375v-2.625m0 0H1.5m2.625 0H.75" />
                </svg>
                {{-- Ubah Label berdasarkan Role --}}
                @if(auth()->user()->role == 'kadis')
                    Disposisi Surat
                @else
                    Surat Masuk
                @endif
            </a>

            {{-- 3. MENU KHUSUS ADMIN --}}
            @if (auth()->user()->role == 'admin')
                
                {{-- Surat Keluar --}}
                <a href="{{ route('surat-keluar.index') }}"
                    class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors
                {{ request()->routeIs('surat-keluar.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 mr-3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L6 12Zm0 0h7.5" />
                    </svg>
                    Surat Keluar
                </a>

                {{-- Surat Keputusan --}}
                <a href="{{ route('surat-keputusan.index') }}"
                    class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors
                {{ request()->routeIs('surat-keputusan.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 mr-3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.4-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.4-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.4 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.4.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                    </svg>
                    Surat Keputusan
                </a>

                {{-- SPT --}}
                <a href="{{ route('surat-spt.index') }}"
                    class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors
                {{ request()->routeIs('surat-spt.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 mr-3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.25 14.15v4.09a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25v-4.09m18-8.21a2.25 2.25 0 0 0-2.25-2.25h-13.5a2.25 2.25 0 0 0-2.25 2.25v4.09m18 0a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25m18 0v-4.09m-18 0v4.09m18-8.21v4.09m0 0v-4.09m0 0a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25m13.5 0v-1.34a2.25 2.25 0 0 0-2.25-2.25h-4.5a2.25 2.25 0 0 0-2.25 2.25v1.34m13.5 0h-13.5" />
                    </svg>
                    SPT
                </a>

                {{-- SPPD --}}
                <a href="{{ route('surat-sppd.index') }}"
                    class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors
                {{ request()->routeIs('surat-sppd.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 mr-3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21V3m0 18c-1.631 0-3.21-.401-4.697-1.125M12 3c1.631 0 3.21.401 4.697 1.125m-9.394 0c.091.026.18.05.27.072M3.304 14.125c-.09-.026-.18-.05-.27-.072m0 0a3.004 3.004 0 0 0-2.73-1.65m2.73 1.65c.245.09.49.176.735.252m0 0c.245.09.49.176.735.252m5.084-2.812a.75.75 0 0 0 .158-.878l-1.025-1.777a.75.75 0 1 0-1.3 1.042l.635 1.1a.75.75 0 0 0 .878.158l.279-.15m5.084 2.812a.75.75 0 0 0 .158.878l1.025 1.777a.75.75 0 1 0 1.3-1.042l-.635-1.1a.75.75 0 0 0-.878-.158l-.279.15m-4.56-4.682a.75.75 0 1 0-1.025-1.139l-1.025 1.139a.75.75 0 0 0 1.025 1.139l1.025-1.139Z" />
                    </svg>
                    SPPD
                </a>

                {{-- Surat Telaah --}}
                <a href="{{ route('surat-telaah.index') }}"
                    class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors
                {{ request()->routeIs('surat-telaah.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 mr-3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5a3.375 3.375 0 0 0-3.375 3.375v2.625m9.75 4.125c.621 0 1.125-.504 1.125-1.125V11.25c0-.621-.504-1.125-1.125-1.125h-9.75c-.621 0-1.125.504-1.125 1.125v6.375c0 .621.504 1.125 1.125 1.125h9.75Z" />
                    </svg>
                    Surat Telaah
                </a>

                {{-- Pegawai --}}
                <a href="{{ route('pegawai.index') }}"
                    class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors
                {{ request()->routeIs('pegawai.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 mr-3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                    Pegawai
                </a>

                {{-- Rekapan --}}
                <a href="{{ route('rekapan.index') }}"
                    class="nav-item flex items-center px-4 py-3 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors
                {{ request()->routeIs('rekapan.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 mr-3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                    Rekapan
                </a>

            @endif
        </div>
    </nav>
</div>