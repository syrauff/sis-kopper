@extends('admin.layouts.admin')

@section('title', 'Dashboard - SIS-KOPPER')
@section('page-title', 'Dashboard')

@section('content')
    <div id="dashboard-section" class="section-content">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <div class="card-hover bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-500 rounded-md flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5a3.375 3.375 0 0 0-3.375 3.375v2.625m0 0H14.25m-2.625 0H19.5m0 0v2.625a3.375 3.375 0 0 1-3.375 3.375h-1.5a3.375 3.375 0 0 1-3.375-3.375v-2.625m0 0H14.25m-2.625 0H19.5m-16.5 0H.75c.621 0 1.125-.504 1.125-1.125V8.25c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v4.875c0 .621-.504 1.125-1.125 1.125H19.5m-16.5 0v2.625a3.375 3.375 0 0 0 3.375 3.375h1.5a3.375 3.375 0 0 0 3.375-3.375v-2.625m0 0H1.5m2.625 0H.75" /></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Surat Masuk</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalSuratMasuk }}</p>
                    </div>
                </div>
            </div>

            <div class="card-hover bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-12 h-12 bg-green-500 rounded-md flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L6 12Zm0 0h7.5" /></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Surat Keluar</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalSuratKeluar }}</p>
                    </div>
                </div>
            </div>

            <div class="card-hover bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-12 h-12 bg-purple-500 rounded-md flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 5.314 9.566 5.314m0 0a2.25 2.25 0 1 0 0 2.186m0-2.186a2.25 2.25 0 1 0 0-2.186m0 0A2.25 2.25 0 0 0 16.5 13.5m0 2.186c-.18.324-.283.696-.283 1.093s.103.77.283 1.093m0-2.186-9.566-5.314m-9.566 5.314-9.566 5.314m9.566 0a2.25 2.25 0 1 0 0 2.186m0-2.186a2.25 2.25 0 1 0 0-2.186m0 0A2.25 2.25 0 0 0 16.5 13.5m0 2.186c-.18.324-.283.696-.283 1.093s.103.77.283 1.093m0-2.186-9.566-5.314" /></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Disposisi</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalDisposisi }}</p>
                    </div>
                </div>
            </div>

            <div class="card-hover bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-12 h-12 bg-purple-500 rounded-md flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.4-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.4-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.4 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.4.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" /></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total SK</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalSk }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 lg:w-3/4 lg:mx-auto gap-6 mb-8">
             <div class="card-hover bg-white rounded-lg shadow p-6 border-l-4 border-teal-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-12 h-12 bg-teal-500 rounded-md flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.09a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25v-4.09m18-8.21a2.25 2.25 0 0 0-2.25-2.25h-13.5a2.25 2.25 0 0 0-2.25 2.25v4.09m18 0a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25m18 0v-4.09m-18 0v4.09m18-8.21v4.09m0 0v-4.09m0 0a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25m13.5 0v-1.34a2.25 2.25 0 0 0-2.25-2.25h-4.5a2.25 2.25 0 0 0-2.25 2.25v1.34m13.5 0h-13.5" /></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total SPT</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalSpt }}</p>
                    </div>
                </div>
            </div>

            <div class="card-hover bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-12 h-12 bg-orange-500 rounded-md flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21V3m0 18c-1.631 0-3.21-.401-4.697-1.125M12 3c1.631 0 3.21.401 4.697 1.125m-9.394 0c.091.026.18.05.27.072M3.304 14.125c-.09-.026-.18-.05-.27-.072m0 0a3.004 3.004 0 0 0-2.73-1.65m2.73 1.65c.245.09.49.176.735.252m0 0c.245.09.49.176.735.252m5.084-2.812a.75.75 0 0 0 .158-.878l-1.025-1.777a.75.75 0 1 0-1.3 1.042l.635 1.1a.75.75 0 0 0 .878.158l.279-.15m5.084 2.812a.75.75 0 0 0 .158.878l1.025 1.777a.75.75 0 1 0 1.3-1.042l-.635-1.1a.75.75 0 0 0-.878-.158l-.279.15m-4.56-4.682a.75.75 0 1 0-1.025-1.139l-1.025 1.139a.75.75 0 0 0 1.025 1.139l1.025-1.139Z" /></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total SPPD</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalSppd }}</p>
                    </div>
                </div>
            </div>

            <div class="card-hover bg-white rounded-lg shadow p-6 border-l-4 border-emerald-500">
                <div class="flex items-center">
                    <div class="flex-shrink-0 w-12 h-12 bg-emerald-500 rounded-md flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5a3.375 3.375 0 0 0-3.375 3.375v2.625m9.75 4.125c.621 0 1.125-.504 1.125-1.125V11.25c0-.621-.504-1.125-1.125-1.125h-9.75c-.621 0-1.125.504-1.125 1.125v6.375c0 .621.504 1.125 1.125 1.125h9.75Z" /></svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Telaah</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $totalTelaah }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistik 6 Bulan Terakhir</h3>
                <div class="h-64"> <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Surat Masuk Terbaru</h3>
                <div class="space-y-4">
                    @forelse ($recentSuratMasuk as $surat)
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 {{ $surat->disposisis->count() > 0 ? 'bg-purple-500' : 'bg-blue-500' }} rounded-full mt-2"></div>
                            <div>
                                <p class="text-sm text-gray-800">
                                    <span class="font-medium">{{ $surat->nomor_surat }}</span> 
                                    dari {{ $surat->alamat_pengirim }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    Diterima: {{ \Carbon\Carbon::parse($surat->tanggal_diterima)->diffForHumans() }}
                                    @if($surat->disposisis->count() > 0)
                                        <span class="mx-1">·</span> <span class="text-purple-600">Telah didisposisi</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 text-center">Belum ada aktivitas surat masuk.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-7 gap-4">
                <a href="{{ route('surat-masuk.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-blue-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition-colors">
                    <svg class="w-8 h-8 text-blue-500 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5a3.375 3.375 0 0 0-3.375 3.375v2.625m9.75 4.125c.621 0 1.125-.504 1.125-1.125V11.25c0-.621-.504-1.125-1.125-1.125h-9.75c-.621 0-1.125.504-1.125 1.125v6.375c0 .621.504 1.125 1.125 1.125h9.75Z" /></svg>
                    <p class="text-sm font-medium text-blue-600">Surat Masuk</D>
                </a>
                
                <a href="{{ route('surat-keluar.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-green-300 rounded-lg hover:border-green-500 hover:bg-green-50 transition-colors">
                    <svg class="w-8 h-8 text-green-500 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L6 12Zm0 0h7.5" /></svg>
                    <p class="text-sm font-medium text-green-600">Surat Keluar</p>
                </a>
                
                <a href="{{ route('surat-spt.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-teal-300 rounded-lg hover:border-teal-500 hover:bg-teal-50 transition-colors">
                    <svg class="w-8 h-8 text-teal-500 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.09a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25v-4.09m18-8.21a2.25 2.25 0 0 0-2.25-2.25h-13.5a2.25 2.25 0 0 0-2.25 2.25v4.09m18 0a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25m18 0v-4.09m-18 0v4.09m18-8.21v4.09m0 0v-4.09m0 0a2.25 2.25 0 0 1-2.25 2.25h-13.5a2.25 2.25 0 0 1-2.25-2.25m13.5 0v-1.34a2.25 2.25 0 0 0-2.25-2.25h-4.5a2.25 2.25 0 0 0-2.25 2.25v1.34m13.5 0h-13.5" /></svg>
                    <p class="text-sm font-medium text-teal-600">Buat SPT</p>
                </a>

                <a href="{{ route('surat-sppd.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-orange-300 rounded-lg hover:border-orange-500 hover:bg-orange-50 transition-colors">
                    <svg class="w-8 h-8 text-orange-500 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21V3m0 18c-1.631 0-3.21-.401-4.697-1.125M12 3c1.631 0 3.21.401 4.697 1.125m-9.394 0c.091.026.18.05.27.072M3.304 14.125c-.09-.026-.18-.05-.27-.072m0 0a3.004 3.004 0 0 0-2.73-1.65m2.73 1.65c.245.09.49.176.735.252m0 0c.245.09.49.176.735.252m5.084-2.812a.75.75 0 0 0 .158-.878l-1.025-1.777a.75.75 0 1 0-1.3 1.042l.635 1.1a.75.75 0 0 0 .878.158l.279-.15m5.084 2.812a.75.75 0 0 0 .158.878l1.025 1.777a.75.75 0 1 0 1.3-1.042l-.635-1.1a.75.75 0 0 0-.878-.158l-.279.15m-4.56-4.682a.75.75 0 1 0-1.025-1.139l-1.025 1.139a.75.75 0 0 0 1.025 1.139l1.025-1.139Z" /></svg>
                    <p class="text-sm font-medium text-orange-600">Buat SPPD</p>
                </a>
                
                <a href="{{ route('surat-keputusan.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-purple-300 rounded-lg hover:border-purple-500 hover:bg-purple-50 transition-colors">
                    <svg class="w-8 h-8 text-purple-500 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.4-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.4-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.4 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.4.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" /></svg>
                    <p class="text-sm font-medium text-purple-600">Buat SK</p>
                </a>

                <a href="{{ route('surat-telaah.create') }}" class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-emerald-300 rounded-lg hover:border-emerald-500 hover:bg-emerald-50 transition-colors">
                    <svg class="w-8 h-8 text-emerald-500 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5a3.375 3.375 0 0 0-3.375 3.375v2.625m9.75 4.125c.621 0 1.125-.504 1.125-1.125V11.25c0-.621-.504-1.125-1.125-1.125h-9.75c-.621 0-1.125.504-1.125 1.125v6.375c0 .621.504 1.125 1.125 1.125h9.75Z" /></svg>
                    <p class="text-sm font-medium text-emerald-600">Buat Telaah</p>
                </a>

                <a href="{{ route('surat-masuk.index') }}" class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-gray-300 rounded-lg hover:border-gray-500 hover:bg-gray-50 transition-colors">
                    <svg class="w-8 h-8 text-gray-500 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 5.314 9.566 5.314m0 0a2.25 2.25 0 1 0 0 2.186m0-2.186a2.25 2.25 0 1 0 0-2.186m0 0A2.25 2.25 0 0 0 16.5 13.5m0 2.186c-.18.324-.283.696-.283 1.093s.103.77.283 1.093m0-2.186-9.566-5.314m-9.566 5.314-9.566 5.314m9.566 0a2.25 2.25 0 1 0 0 2.186m0-2.186a2.25 2.25 0 1 0 0-2.186m0 0A2.25 2.25 0 0 0 16.5 13.5m0 2.186c-.18.324-.283.696-.283 1.093s.103.77.283 1.093m0-2.186-9.566-5.314" /></svg>
                    <p class="text-sm font-medium text-gray-600">Buat Disposisi</p>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('monthlyChart').getContext('2d');
            
            // Mengambil semua data dari controller
            const labels = @json($labels);
            const dataMasuk = @json($dataMasuk);
            const dataKeluar = @json($dataKeluar);
            const dataSpt = @json($dataSpt);
            const dataSppd = @json($dataSppd);
            const dataSk = @json($dataSk);
            const dataTelaah = @json($dataTelaah);

            new Chart(ctx, {
                // Diubah ke 'bar' agar lebih mudah dibaca
                type: 'bar', 
                data: {
                    labels: labels,
                    datasets: [
                    {
                        label: 'Surat Masuk',
                        data: dataMasuk,
                        backgroundColor: 'rgb(59, 130, 246)', // Blue-500
                    }, 
                    {
                        label: 'Surat Keluar',
                        data: dataKeluar,
                        backgroundColor: 'rgb(34, 197, 94)', // Green-500
                    },
                    {
                        label: 'SPT',
                        data: dataSpt,
                        backgroundColor: 'rgb(20, 184, 166)', // Teal-500
                    },
                    {
                        label: 'SPPD',
                        data: dataSppd,
                        backgroundColor: 'rgb(249, 115, 22)', // Orange-500
                    },
                    {
                        label: 'SK',
                        data: dataSk,
                        backgroundColor: 'rgb(168, 85, 247)', // Purple-500
                    },
                    {
                        label: 'Telaah',
                        data: dataTelaah,
                        backgroundColor: 'rgb(16, 185, 129)', // Emerald-500
                    }
                ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        },
                        // Opsi untuk bar chart (agar tidak tumpang tindih)
                        x: {
                            stacked: true, 
                        },
                        y: {
                            stacked: true
                        }
                    }
                }
            });
        });
    </script>
@endpush