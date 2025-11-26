@extends('layouts.app')

@section('title', 'Beranda - SIS-KOPPER')

@section('content')

    <section id="beranda" class="gradient-bg pt-20 pb-16" style="padding-top: 8rem;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center justify-between">
                <div class="lg:w-1/2 text-white mb-10 lg:mb-0">
                    <h1 class="text-4xl lg:text-6xl font-bold mb-6 leading-tight">
                        Kelola Surat dengan
                        <span class="text-yellow-300">Mudah & Efisien</span>
                    </h1>
                    <p class="text-xl mb-8 text-gray-100 leading-relaxed">
                        Sistem pengelolaan surat digital yang membantu organisasi Anda mengelola surat masuk, surat keluar,
                        dan disposisi dengan lebih terorganisir.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button onclick="showLoginModal()"
                            class="bg-yellow-400 text-gray-800 px-8 py-3 rounded-lg text-lg font-semibold hover:bg-yellow-300 transition-colors shadow-lg">
                            Mulai Sekarang
                        </button>
                        <button onclick="scrollToFeatures()"
                            class="border-2 border-white text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-white hover:text-gray-800 transition-colors">
                            Pelajari Lebih Lanjut
                        </button>
                    </div>
                </div>
                <div class="lg:w-1/2 flex justify-center">
                    <div class="hero-animation">
                        <svg class="w-80 h-80 lg:w-96 lg:h-96" viewBox="0 0 400 400" fill="none">
                            <rect x="80" y="120" width="200" height="260" rx="10" fill="white"
                                opacity="0.9" />
                            <rect x="90" y="110" width="200" height="260" rx="10" fill="white"
                                opacity="0.7" />
                            <rect x="100" y="100" width="200" height="260" rx="10" fill="white" />

                            <line x1="130" y1="140" x2="270" y2="140" stroke="#667eea"
                                stroke-width="3" />
                            <line x1="130" y1="160" x2="250" y2="160" stroke="#667eea"
                                stroke-width="2" />
                            <line x1="130" y1="180" x2="260" y2="180" stroke="#667eea"
                                stroke-width="2" />
                            <line x1="130" y1="200" x2="240" y2="200" stroke="#667eea"
                                stroke-width="2" />

                            <path d="M120 250 L200 290 L280 250 L280 320 L120 320 Z" fill="#fbbf24" />
                            <path d="M120 250 L200 290 L280 250" stroke="#f59e0b" stroke-width="2" fill="none" />

                            <circle cx="320" cy="160" r="25" fill="#10b981" />
                            <path d="M310 160 L318 168 L330 152" stroke="white" stroke-width="3" fill="none" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-4">Fitur Unggulan</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Kelola semua kebutuhan administrasi surat Anda dalam satu platform yang terintegrasi
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div
                    class="feature-card bg-gradient-to-br from-blue-50 to-indigo-100 p-8 rounded-xl border border-blue-200">
                    <div class="bg-blue-600 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Input Surat Masuk</h3>
                    <p class="text-gray-600 mb-6">
                        Catat dan kelola semua surat yang masuk ke organisasi Anda dengan sistem yang terorganisir dan mudah
                        dicari.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                            Pencatatan otomatis tanggal terima
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                            Kategorisasi berdasarkan jenis surat
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-blue-600 rounded-full mr-3"></span>
                            Upload file lampiran
                        </li>
                    </ul>
                </div>

                <div
                    class="feature-card bg-gradient-to-br from-green-50 to-emerald-100 p-8 rounded-xl border border-green-200">
                    <div class="bg-green-600 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Input Surat Keluar</h3>
                    <p class="text-gray-600 mb-6">
                        Kelola dan lacak semua surat yang dikirim dari organisasi Anda dengan sistem penomoran otomatis.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-green-600 rounded-full mr-3"></span>
                            Penomoran surat otomatis
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-green-600 rounded-full mr-3"></span>
                            Template surat siap pakai
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-green-600 rounded-full mr-3"></span>
                            Tracking status pengiriman
                        </li>
                    </ul>
                </div>

                <div
                    class="feature-card bg-gradient-to-br from-purple-50 to-violet-100 p-8 rounded-xl border border-purple-200">
                    <div class="bg-purple-600 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Disposisi Surat</h3>
                    <p class="text-gray-600 mb-6">
                        Teruskan surat ke pihak yang tepat dengan sistem disposisi yang memudahkan koordinasi antar divisi.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Disposisi multi-level
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Notifikasi real-time
                        </li>
                        <li class="flex items-center">
                            <span class="w-2 h-2 bg-purple-600 rounded-full mr-3"></span>
                            Riwayat disposisi lengkap
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-6">
                        Mengapa Memilih SIS-KOPPER?
                    </h2>
                    <p class="text-lg text-gray-600 mb-8">
                        SIS-KOPPER hadir untuk membantu organisasi modern dalam mengelola administrasi surat dengan lebih
                        efisien dan terorganisir. Dengan teknologi terdepan, kami menyediakan solusi digital yang mudah
                        digunakan.
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="bg-indigo-600 w-8 h-8 rounded-full flex items-center justify-center mr-4 mt-1">
                                <span class="text-white font-bold text-sm">✓</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-2">Mudah Digunakan</h4>
                                <p class="text-gray-600">Interface yang intuitif dan user-friendly untuk semua kalangan</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-indigo-600 w-8 h-8 rounded-full flex items-center justify-center mr-4 mt-1">
                                <span class="text-white font-bold text-sm">✓</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-2">Aman & Terpercaya</h4>
                                <p class="text-gray-600">Keamanan data terjamin dengan enkripsi tingkat enterprise</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="bg-indigo-600 w-8 h-8 rounded-full flex items-center justify-center mr-4 mt-1">
                                <span class="text-white font-bold text-sm">✓</span>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-2">Support 24/7</h4>
                                <p class="text-gray-600">Tim support yang siap membantu Anda kapan saja</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-center">
                    <svg class="w-80 h-80" viewBox="0 0 400 400" fill="none">
                        <rect x="150" y="100" width="100" height="200" fill="#667eea" rx="5" />
                        <rect x="120" y="150" width="160" height="150" fill="#4f46e5" rx="5" />

                        <rect x="135" y="170" width="15" height="15" fill="white" rx="2" />
                        <rect x="155" y="170" width="15" height="15" fill="white" rx="2" />
                        <rect x="175" y="170" width="15" height="15" fill="white" rx="2" />
                        <rect x="195" y="170" width="15" height="15" fill="white" rx="2" />
                        <rect x="215" y="170" width="15" height="15" fill="white" rx="2" />
                        <rect x="235" y="170" width="15" height="15" fill="white" rx="2" />

                        <rect x="135" y="200" width="15" height="15" fill="white" rx="2" />
                        <rect x="155" y="200" width="15" height="15" fill="white" rx="2" />
                        <rect x="175" y="200" width="15" height="15" fill="white" rx="2" />
                        <rect x="195" y="200" width="15" height="15" fill="white" rx="2" />
                        <rect x="215" y="200" width="15" height="15" fill="white" rx="2" />
                        <rect x="235" y="200" width="15" height="15" fill="white" rx="2" />

                        <rect x="185" y="260" width="30" height="40" fill="#1e293b" rx="3" />

                        <circle cx="320" cy="120" r="30" fill="#10b981" />
                        <path d="M310 120 L318 128 L330 108" stroke="white" stroke-width="3" fill="none" />

                        <circle cx="80" cy="180" r="25" fill="#f59e0b" />
                        <rect x="72" y="172" width="16" height="16" fill="white" rx="2" />

                        <path d="M290 120 Q305 120 320 120" stroke="#667eea" stroke-width="2" fill="none"
                            stroke-dasharray="5,5" />
                        <path d="M105 180 Q112 180 120 180" stroke="#667eea" stroke-width="2" fill="none"
                            stroke-dasharray="5,5" />
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <section class="gradient-bg py-16">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-6">
                Siap Memulai Pengelolaan Surat Digital?
            </h2>
            <p class="text-xl text-gray-100 mb-8">
                Bergabunglah dengan ribuan organisasi yang telah mempercayai SIS-KOPPER untuk mengelola administrasi surat
                mereka.
            </p>
            <button onclick="showLoginModal()"
                class="bg-yellow-400 text-gray-800 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-yellow-300 transition-colors shadow-lg">
                Mulai Gratis Sekarang
            </button>
        </div>
    </section>

    @include('partials.footer')
@endsection
