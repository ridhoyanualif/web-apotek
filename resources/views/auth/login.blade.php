@extends('layouts.auth')

@section('content')
    <img src="{{ asset('favicon.png') }}" alt="logo"
        class="px-4 py-2 mx-auto mb-6 w-30 h-24 rounded-full border border-green-200 shadow-md">

    <h2 class="text-2xl font-bold text-center text-green-800 mb-6">Halaman Masuk</h2>
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Perhatian!</strong>
            <span class="block sm:inline">Pastikan email dan kata sandi yang Anda masukkan benar.</span>
        </div>
    @endif

    <form method="POST"action="{{ route('login.attempt') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block font-semibold mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                class="w-full px-4 py-2 border border-green-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent" placeholder="nama@example.com">
        </div>

        <div>
            <label for="password" class="block font-semibold mb-1">Kata Sandi</label>
            <input type="password" name="password" id="password" placeholder="minimum 8 karakter"
                class="w-full px-4 py-2 border border-green-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent">
            <div class="flex items-center mt-4 space-x-2">
                <input type="checkbox" placeholder="Min. 8 Karakter" onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'"
                    class="text-green-600 rounded focus:ring-green-500">
                <label for="togglePassword" class="text-sm text-gray-700">Tampilkan Kata Sandi</label>
            </div>
        </div>

        <button type="submit"
            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg transition">
            Masuk
        </button>
    </form>
@endsection
