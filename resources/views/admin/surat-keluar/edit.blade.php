@extends('admin.layouts.admin')

@section('title', 'Edit Surat Keluar')
@section('page-title', 'Edit Surat Keluar')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <div class="mb-6">
            <a href="{{ route('surat-keluar.index') }}" class="text-sm text-gray-600 hover:text-gray-800 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali
            </a>
        </div>

        <form action="{{ route('surat-keluar.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
            @method('PUT') @include('admin.surat-keluar._form') 

        </form>
    </div>
@endsection