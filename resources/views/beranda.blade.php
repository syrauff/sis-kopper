@extends('layouts.app')

@section('title', 'Beranda - SIS-KOPPER')

@section('content')

    <section id="beranda" class="gradient-bg pt-32 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row items-center justify-between">
                <div class="lg:w-1/2 text-white mb-10 lg:mb-0">
                    <h1 class="text-4xl lg:text-6xl font-bold mb-6 leading-tight">
                        Kelola Surat dengan
                        <span class="text-yellow-300">Mudah & Efisien</span>
                    </h1>
                    <p class="text-xl mb-8 text-gray-100 leading-relaxed">
                        Sistem pengelolaan surat digital lengkap untuk administrasi Surat Masuk, Keluar, SPT, SPPD, SK, dan Telaah Staf.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button onclick="showLoginModal()"
                            class="bg-yellow-400 text-gray-800 px-8 py-3 rounded-lg text-lg font-semibold hover:bg-yellow-300 transition-colors shadow-lg">
                            Mulai Sekarang
                        </button>
                        <button onclick="scrollToFeatures()"
                            class="border-2 border-white text-white px-8 py-3 rounded-lg text-lg font-semibold hover:bg-white hover:text-gray-800 transition-colors">
                            Lihat Fitur
                        </button>
                    </div>
                </div>
                <div class="lg:w-1/2 flex justify-center">
                    <div class="hero-animation">
                        <svg class="w-80 h-80 lg:w-96 lg:h-96" viewBox="0 0 400 400" fill="none">
                            <rect x="80" y="120" width="200" height="260" rx="10" fill="white" opacity="0.9" />
                            <rect x="90" y="110" width="200" height="260" rx="10" fill="white" opacity="0.7" />
                            <rect x="100" y="100" width="200" height="260" rx="10" fill="white" />
                            <line x1="130" y1="140" x2="270" y2="140" stroke="#667eea" stroke-width="3" />
                            <line x1="130" y1="160" x2="250" y2="160" stroke="#667eea" stroke-width="2" />
                            <line x1="130" y1="180" x2="260" y2="180" stroke="#667eea" stroke-width="2" />
                            <line x1="130" y1="200" x2="240" y2="200" stroke="#667eea" stroke-width="2" />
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
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-4">Fitur Lengkap</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Satu platform terintegrasi untuk semua kebutuhan administrasi persuratan Anda.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                
                <div class="feature-card bg-gradient-to-br from-blue-50 to-indigo-100 p-8 rounded-xl border border-blue-200">
                    <div class="bg-blue-600 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5a3.375 3.375 0 0 0-3.375 3.375v2.625m0 0H14.25m-2.625 0H19.5m0 0v2.625a3.375 3.375 0 0 1-3.375 3.375h-1.5a3.375 3.375 0 0 1-3.375-3.375v-2.625m0 0H14.25m-2.625 0H19.5m-16.5 0H.75c.621 0 1.125-.504 1.125-1.125V8.25c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v4.875c0 .621-.504 1.125-1.125 1.125H19.5m-16.5 0v2.625a3.375 3.375 0 0 0 3.375 3.375h1.5a3.375 3.375 0 0 0 3.375-3.375v-2.625m0 0H1.5m2.625 0H.75" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Surat Masuk & Disposisi</h3>
                    <p class="text-gray-600 mb-4 text-sm">
                        Catat surat masuk dan teruskan ke unit terkait dengan lembar disposisi digital yang mudah dicetak.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center"><span class="w-2 h-2 bg-blue-600 rounded-full mr-2"></span>Pencatatan detail surat</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-blue-600 rounded-full mr-2"></span>Cetak Lembar Disposisi</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-blue-600 rounded-full mr-2"></span>Arsip Digital</li>
                    </ul>
                </div>

                <div class="feature-card bg-gradient-to-br from-green-50 to-emerald-100 p-8 rounded-xl border border-green-200">
                    <div class="bg-green-600 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L6 12Zm0 0h7.5" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Surat Keluar</h3>
                    <p class="text-gray-600 mb-4 text-sm">
                        Kelola penomoran dan arsip surat keluar dengan rapi dan terstruktur.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center"><span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>Penomoran Surat</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>Upload File Arsip</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>Status Pengiriman</li>
                    </ul>
                </div>

                <div class="feature-card bg-gradient-to-br from-teal-50 to-teal-100 p-8 rounded-xl border border-teal-200">
                    <div class="bg-teal-600 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.09a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25v-4.09m18-8.21a2.25 2.25 0 0 0-2.25-2.25h-13.5a2.25 2.25 0 0 0-2.25 2.25v4.09m18 0a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25m18 0v-4.09m-18 0v4.09m18-8.21v4.09m0 0v-4.09m0 0a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25m13.5 0v-1.34a2.25 2.25 0 0 0-2.25-2.25h-4.5a2.25 2.25 0 0 0-2.25 2.25v1.34m13.5 0h-13.5" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Surat Perintah Tugas (SPT)</h3>
                    <p class="text-gray-600 mb-4 text-sm">
                        Buat dan kelola Surat Perintah Tugas untuk pegawai dengan mudah dan cepat.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center"><span class="w-2 h-2 bg-teal-600 rounded-full mr-2"></span>Detail Penugasan</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-teal-600 rounded-full mr-2"></span>Daftar Pegawai</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-teal-600 rounded-full mr-2"></span>Durasi Perjalanan</li>
                    </ul>
                </div>

                <div class="feature-card bg-gradient-to-br from-orange-50 to-orange-100 p-8 rounded-xl border border-orange-200">
                    <div class="bg-orange-600 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21V3m0 18c-1.631 0-3.21-.401-4.697-1.125M12 3c1.631 0 3.21.401 4.697 1.125m-9.394 0c.091.026.18.05.27.072M3.304 14.125c-.09-.026-.18-.05-.27-.072m0 0a3.004 3.004 0 0 0-2.73-1.65m2.73 1.65c.245.09.49.176.735.252m0 0c.245.09.49.176.735.252m5.084-2.812a.75.75 0 0 0 .158-.878l-1.025-1.777a.75.75 0 1 0-1.3 1.042l.635 1.1a.75.75 0 0 0 .878.158l.279-.15m5.084 2.812a.75.75 0 0 0 .158.878l1.025 1.777a.75.75 0 1 0 1.3-1.042l-.635-1.1a.75.75 0 0 0-.878-.158l-.279.15m-4.56-4.682a.75.75 0 1 0-1.025-1.139l-1.025 1.139a.75.75 0 0 0 1.025 1.139l1.025-1.139Z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">SPPD</h3>
                    <p class="text-gray-600 mb-4 text-sm">
                        Administrasi Surat Perintah Perjalanan Dinas yang terintegrasi dengan data penugasan.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center"><span class="w-2 h-2 bg-orange-600 rounded-full mr-2"></span>Integrasi SPT</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-orange-600 rounded-full mr-2"></span>Detail Biaya & Tujuan</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-orange-600 rounded-full mr-2"></span>Laporan Perjalanan</li>
                    </ul>
                </div>

                <div class="feature-card bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-xl border border-purple-200">
                    <div class="bg-purple-600 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.4-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.4-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.4 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.4.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Surat Keputusan (SK)</h3>
                    <p class="text-gray-600 mb-4 text-sm">
                        Arsipkan dan kelola Surat Keputusan (SK) yang diterbitkan oleh instansi.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center"><span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>Penomoran SK</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>Kategori SK</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-purple-600 rounded-full mr-2"></span>Arsip Digital Aman</li>
                    </ul>
                </div>

                <div class="feature-card bg-gradient-to-br from-emerald-50 to-emerald-100 p-8 rounded-xl border border-emerald-200">
                    <div class="bg-emerald-600 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5a3.375 3.375 0 0 0-3.375 3.375v2.625m9.75 4.125c.621 0 1.125-.504 1.125-1.125V11.25c0-.621-.504-1.125-1.125-1.125h-9.75c-.621 0-1.125.504-1.125 1.125v6.375c0 .621.504 1.125 1.125 1.125h9.75Z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Telaah & Keterangan</h3>
                    <p class="text-gray-600 mb-4 text-sm">
                        Kelola dokumen pendukung seperti Telaah Staf dan Surat Keterangan lainnya.
                    </p>
                    <ul class="text-sm text-gray-600 space-y-2">
                        <li class="flex items-center"><span class="w-2 h-2 bg-emerald-600 rounded-full mr-2"></span>Telaah Staf</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-emerald-600 rounded-full mr-2"></span>Surat Keterangan</li>
                        <li class="flex items-center"><span class="w-2 h-2 bg-emerald-600 rounded-full mr-2"></span>Format Standar</li>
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
                        <path d="M290 120 Q305 120 320 120" stroke="#667eea" stroke-width="2" fill="none" stroke-dasharray="5,5" />
                        <path d="M105 180 Q112 180 120 180" stroke="#667eea" stroke-width="2" fill="none" stroke-dasharray="5,5" />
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
                Sistem Pengelolaan surat SIS-KOPPER untuk mengelola administrasi surat dengan mudah dan efisien.
            </p>
            <button onclick="showLoginModal()"
                class="bg-yellow-400 text-gray-800 px-8 py-4 rounded-lg text-lg font-semibold hover:bg-yellow-300 transition-colors shadow-lg">
                Mulai Sekarang
            </button>
        </div>
    </section>

    @include('partials.footer')
@endsection