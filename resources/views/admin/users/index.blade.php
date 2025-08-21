@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between mt-6 mb-4">
            <h1 class="text-2xl font-bold text-green-800">Daftar Pengguna</h1>

            <a onclick="openModal('createUserModal', event)"
                class="cursor-pointer inline-flex items-center px-4 py-2 bg-green-700 text-white text-sm font-semibold text-xl rounded-md shadow hover:bg-green-800">
                +
            </a>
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
        <table class="mt-8 min-w-full divide-y divide-gray-200 bg-white shadow-md rounded-lg overflow-hidden">
            <thead class="bg-green-700 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Foto Profil</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Role</th>
                    {{-- <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th> --}}
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($users as $user)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $user->id }}</td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($user->photo)
                                <img src="{{ asset('storage/photos/profiles/' . $user->photo) }}"
                                    class="w-10 h-10 rounded-full object-cover ring-1 ring-green-500" alt="Foto Profil">
                            @else
                                <div class="w-10 h-10">
                                    {!! Avatar::create($user->name)->setShape('circle')->setDimension(40)->setFontSize(18)->toSvg() !!}
                                </div>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-800">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-800">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-sm">
                            @if ($user->role === 'kasir')
                                <span
                                    class="px-2 py-1 rounded bg-blue-500 text-white uppercase text-xs font-semibold">{{ $user->role }}</span>
                            @elseif ($user->role === 'admin')
                                <span
                                    class="px-2 py-1 rounded bg-orange-500 text-white uppercase text-xs font-semibold">{{ $user->role }}</span>
                            @else
                                <span
                                    class="px-2 py-1 rounded bg-gray-400 text-white uppercase text-xs font-semibold">{{ $user->role }}</span>
                            @endif
                        </td>
                        {{-- <td class="px-6 py-4 text-sm text-gray-800 items-center gap-2">
                            <span class="inline-block w-2 h-2 rounded-full {{ $user->is_logged_in ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                            {{ $user->is_logged_in ? 'Online' : 'Offline' }}
                        </td> --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2 h-full">
                                <form method="POST" action="{{ route('admin.users.show', $user->id) }}">
                                    @csrf
                                    @method('GET')
                                    <button type="submit"
                                        class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-white rounded text-sm font-medium">Ubah</button>
                                </form>
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-sm font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('modals')
    <div id="createUserModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white w-full max-w-lg rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-6">
                <h2 class="text-2xl font-semibold mb-2 text-gray-800">Tambah Pengguna</h2>
                <p class="text-sm text-gray-500 mb-6">
                    Password default adalah: <code class="font-mono bg-gray-200 px-1 py-0.5 rounded">password</code>
                </p>

                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" name="name" id="name" required placeholder="Masukkan nama pengguna"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" id="email" required placeholder="test@example.com"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" id="role" required
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                            <option value="admin">Admin</option>
                            <option value="kasir">Kasir</option>
                        </select>
                    </div>

                    <div class="pt-4 flex justify-end gap-4">
                        <button type="button" onclick="closeModal('createUserModal')"
                            class="px-5 py-2 bg-white text-green-800 border border-gray-300 rounded-md hover:bg-gray-100">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-green-700 text-white rounded-md hover:bg-green-800">
                            Simpan
                        </button>
                    </div>
            </div>
        </div>
    </div>
@endpush
