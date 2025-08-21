@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between mt-6 mb-4">
            <h1 class="text-2xl font-bold text-green-800">Ubah Pengguna</h1>
        </div>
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

        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex items-center space-x-6">
                <form method="POST" action="{{ route('admin.users.update.photo', $user->id) }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div id="avatar-wrapper" class="w-20 h-20 cursor-pointer relative group">
                        @if ($user->photo)
                            <img src="{{ asset('storage/photos/profiles/' . $user->photo) }}"
                                class="w-full h-full rounded-full object-cover ring-2 ring-green-500">
                        @else
                            {!! Avatar::create($user->name)->setShape('circle')->setDimension(80)->setFontSize(18)->toSvg() !!}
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

                <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="flex-1">
                    @csrf
                    @method('PUT')

                    <input class="w-full text-xl font-bold text-green-900 bg-transparent focus:outline-none px-0 py-1"
                        value="{{ $user->name }}" type="text" name="name" onchange="this.form.submit()">

                    <input class="w-full text-gray-600 bg-transparent focus:outline-none px-0 py-1" type="email"
                        name="email" value="{{ $user->email }}" onchange="this.form.submit()">

                    <select class="text-sm text-gray-500 bg-transparent focus:outline-none px-0 py-1 capitalize"
                        name="role" onchange="this.form.submit()">
                        <option value="admin" @selected($user->role === 'admin')>Admin</option>
                        <option value="kasir" @selected($user->role === 'kasir')>Kasir</option>
                    </select>
                </form>
            </div>

            @if ($user->photo)
                <form action="{{ route('admin.users.delete.photo', $user->id) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:underline">Hapus Foto</button>
                </form>
            @endif

            <h3 class="text-lg font-semibold text-green-800 mb-4 mt-4">Ganti Password</h3>
            <form method="POST" action="{{ route('admin.users.update.password', $user->id) }}" class="space-y-4">
                @csrf
                @method('PUT')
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
                        onclick="document.getElementById('password_baru').type = this.checked ? 'text' : 'password'
                        document.getElementById('password_baru_confirmation').type = this.checked ? 'text' : 'password'"
                        class="text-green-600 rounded focus:ring-green-500">
                    <label for="togglePassword" class="text-sm text-gray-700">Tampilkan Kata Sandi</label>
                </div>

                <button type="submit" class="px-4 py-2 bg-green-700 text-white rounded hover:bg-green-800">Ubah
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

            function handleFieldChange(field) {
                if (field.value !== field.dataset.originalValue) {
                    field.form.submit();
                }
            }
        </script>
    @endpush
