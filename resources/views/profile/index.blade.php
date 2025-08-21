@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto py-10 px-6">

        <h1 class="text-2xl font-semibold text-green-800 mb-6">Profil Saya</h1>

        <div class="bg-white p-6 rounded-lg shadow mb-8">
            <div class="flex items-center space-x-6">
                <form method="POST"
                    @if (Auth::user()->role === 'admin') action="{{ route('admin.profile.update.photo') }}" @elseif (Auth::user()->role === 'kasir')
                action="{{ route('kasir.profile.update.photo') }}" @endif
                    enctype="multipart/form-data">
                    @csrf

                    <div id="avatar-wrapper" class="w-20 h-20 cursor-pointer relative group">
                        @if (Auth::user()->photo)
                            <img src="{{ asset('storage/photos/profiles/' . Auth::user()->photo) }}"
                                class="w-20 h-20 rounded-full object-cover ring-2 ring-green-500">
                        @else
                            {!! Avatar::create(Auth::user()->name)->setShape('circle')->setDimension(75)->setFontSize(18)->toSvg() !!}
                        @endif

                        {{-- Plus on hover --}}
                        <div
                            class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center rounded-full opacity-0 group-hover:opacity-100 transition">
                            <span class="text-4xl bold text-white">+</span>
                        </div>
                    </div>

                    <input type="file" name="profile_img" id="profile-input" class="hidden" accept="image/*"
                        onchange="this.form.submit()">
                </form>

                <div>
                    <h2 class="text-xl font-bold text-green-900">{{ Auth::user()->name }}</h2>
                    <p class="text-gray-600">{{ Auth::user()->email }}</p>
                    <p class="text-sm text-gray-500 mt-1 capitalize">Role: {{ Auth::user()->role }}</p>
                </div>
            </div>

            {{-- Delete Photo --}}
            @if (Auth::user()->photo)
                <form
                    @if (Auth::user()->role === 'admin') action="{{ route('admin.profile.delete.photo') }}"
                @elseif (Auth::user()->role === 'kasir')
                action="{{ route('kasir.profile.delete.photo') }}" @endif
                    method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:underline">Hapus Foto</button>
                </form>
            @endif
        </div>

        {{-- Update Password --}}
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold text-green-800 mb-4">Ganti Password</h3>
            <form method="POST"
                @if (Auth::user()->role === 'admin') action="{{ route('admin.profile.update') }}"
            @elseif(Auth::user()->role === 'kasir')
            action="{{ route('kasir.profile.update') }}" @endif
                class="space-y-4">
                @csrf
                @if (session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div>
                    <label class="block text-sm text-gray-700">Password Lama</label>
                    <input type="password" name="password_saat_ini" id="password_saat_ini"
                        class="w-full mt-1 px-3 py-2 border rounded-md" required>
                </div>

                <div>
                    <label class="block text-sm text-gray-700">Password Baru</label>
                    <input type="password" name="password_baru" id="password_baru"
                        class="w-full mt-1 px-3 py-2 border rounded-md" required>
                </div>

                <div>
                    <label class="block text-sm text-gray-700">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation" id="password_baru_confirmation"
                        class="w-full mt-1 px-3 py-2 border rounded-md" required>
                </div>
                <div class="flex items-center mt-4 space-x-2">
                    <input type="checkbox" placeholder="Min. 8 Karakter"
                        onclick="document.getElementById('password_saat_ini').type = this.checked ? 'text' : 'password'
                        document.getElementById('password_baru').type = this.checked ? 'text' : 'password'
                        document.getElementById('password_baru_confirmation').type = this.checked ? 'text' : 'password'"
                        class="text-green-600 rounded focus:ring-green-500">
                    <label for="togglePassword" class="text-sm text-gray-700">Tampilkan Kata Sandi</label>
                </div>

                <button type="submit" class="px-4 py-2 bg-green-700 text-white rounded hover:bg-green-800">Update
                    Password</button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('avatar-wrapper').addEventListener('click', function() {
            document.getElementById('profile-input').click();
        });
    </script>
@endpush
