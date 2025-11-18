@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow-sm">
        <h2 class="text-xl font-semibold mb-6">
            {{ isset($job->id) ? 'Edit Lowongan Pekerjaan' : 'Tambah Lowongan Pekerjaan' }}
        </h2>

        <form action="{{ route('jobs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($job->id))
                <input type="hidden" name="id" value="{{ $job->id }}">
            @endif

            <!-- Judul Lowongan -->
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Lowongan</label>
                <input type="text" name="title" id="title"
                    value="{{ old('title', $job->title ?? '') }}"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-1 focus:ring-gray-400 focus:outline-none"
                    required>
            </div>

            <!-- Deskripsi -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-1 focus:ring-gray-400 focus:outline-none"
                    required>{{ old('description', $job->description ?? '') }}</textarea>
            </div>

            <!-- Lokasi -->
            <div class="mb-4">
                <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                <input type="text" name="location" id="location"
                    value="{{ old('location', $job->location ?? '') }}"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-1 focus:ring-gray-400 focus:outline-none"
                    required>
            </div>

            <!-- Nama Perusahaan -->
            <div class="mb-4">
                <label for="company" class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan</label>
                <input type="text" name="company" id="company"
                    value="{{ old('company', $job->company ?? '') }}"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-1 focus:ring-gray-400 focus:outline-none"
                    required>
            </div>

            <!-- Gaji -->
            <div class="mb-4">
                <label for="salary" class="block text-sm font-medium text-gray-700 mb-1">Gaji</label>
                <input type="number" name="salary" id="salary"
                    value="{{ old('salary', $job->salary ?? '') }}"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-1 focus:ring-gray-400 focus:outline-none">
            </div>

            <!-- Logo Perusahaan -->
            <div class="mb-6">
                <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">Logo Perusahaan</label>
                <input type="file" name="logo" id="logo"
                    class="block text-sm text-gray-700 border border-gray-300 rounded-md w-full p-1 focus:outline-none">
                
                @if(isset($job->logo))
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $job->logo) }}" alt="Logo Perusahaan" width="80" class="rounded">
                    </div>
                @endif
            </div>

            <!-- Jenis Pekerjaan -->
            <div class="mb-4">
                <label for="job_type" class="block text-sm font-medium text-gray-700 mb-1">Jenis Pekerjaan</label>
                <select name="job_type" id="job_type"
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring-1 focus:ring-gray-400 focus:outline-none"
                    required>
                    <option value="Full-time" {{ old('job_type', $job->job_type ?? '') == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                    <option value="Part-time" {{ old('job_type', $job->job_type ?? '') == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                </select>
            </div>

            <!-- Tombol -->
            <div class="flex space-x-3 mt-6">
                <button type="submit"
                    style="background-color: #000; color: #fff; border-radius: 4px; padding: 8px 16px;">
                    {{ isset($job->id) ? 'SIMPAN PERUBAHAN' : 'SIMPAN' }}
                </button>
                <a href="{{ route('jobs.index') }}"
                    class="px-4 py-2 text-sm text-gray-700 hover:underline">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
