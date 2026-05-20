@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Profil Saya</h1>
            <p class="mt-2 text-sm text-gray-600">Ubah nama, email, dan foto profil Anda di halaman ini.</p>
        </div>

        @if (session('message'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700">
                {{ session('message') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid gap-4 lg:grid-cols-[140px_1fr] lg:items-center">
                <div class="text-sm font-semibold text-gray-700">Foto Profil</div>
                <div class="space-y-3">
                    <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=64748b&color=fff' }}" alt="Avatar" class="w-28 h-28 rounded-full object-cover border border-gray-200">
                    <input type="file" name="profile_photo" accept="image/*" class="block w-full text-sm text-gray-700" />
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-[140px_1fr] lg:items-center">
                <label class="text-sm font-semibold text-gray-700">Nama</label>
                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100" required />
            </div>

            <div class="grid gap-4 lg:grid-cols-[140px_1fr] lg:items-center">
                <label class="text-sm font-semibold text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100" required />
            </div>

            <div class="grid gap-4 lg:grid-cols-[140px_1fr] lg:items-center">
                <div></div>
                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
