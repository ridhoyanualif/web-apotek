@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between mt-6 mb-4">
            <h1 class="text-2xl font-bold text-green-800">Daftar Anggota</h1>

            <a onclick="openModal('createMemberModal', event)"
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

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                <div class="flex items-center">
                    {{ session('error') }}
                </div>
            </div>
        @endif
        <table class="mt-8 min-w-full divide-y divide-gray-200 bg-white shadow-md rounded-t-lg overflow-hidden">
            <thead class="bg-green-700 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Telephone</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Point</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                    @if (Auth::user()->role === 'admin')
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($members as $member)
                    @if (Auth::user()->role === 'admin')
                        <tr>
                            <form method="POST" action="{{ route('admin.members.update', $member->id) }}">
                                @csrf
                                @method('PUT')
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $member->id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-800"><input
                                        class="focus:outline-none focus:border-b focus:border-gray-400" type="text"
                                        name="name" value="{{ $member->name }}" onchange="this.form.submit()"></td>
                                <td class="px-6 py-4 text-sm text-gray-800"><input name="telephone"
                                        class="focus:outline-none focus:border-b focus:border-gray-400" type="number"
                                        value="{{ $member->telephone }}" onchange="this.form.submit()"></td>
                                <td class="px-6 py-4 text-sm text-gray-800"><input name="point"
                                        class="focus:outline-none focus:border-b focus:border-gray-400" type="number"
                                        value="{{ $member->point }}" onchange="this.form.submit()"></td>
                                <td class="px-6 py-4 text-sm">
                                    <select name="status" id="" name="status"
                                        class="focus:outline-none focus:border-b focus:border-gray-400"
                                        onchange="this.form.submit()">
                                        <option value="active" @selected($member->status === 'active')>Active</option>
                                        <option class="text-red-600" value="non-active" @selected($member->status === 'non-active')>
                                            Non-Active
                                        </option>
                                    </select>
                                </td>
                            </form>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2 h-full">
                                    <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST">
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
                    @endif
                    @if (Auth::user()->role === 'kasir')
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $member->id }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $member->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $member->telephone }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $member->point }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span
                                    class="px-3 py-1 rounded-full text-white
                                    {{ $member->status === 'active' ? 'bg-green-600' : 'bg-red-600' }}">
                                    {{ $member->status === 'active' ? 'Active' : 'Non-Active' }}
                                </span>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
        @if ($members->isEmpty())
            <div class="text-center py-4 text-gray-500 bg-gray-100 rounded-b">No members found.</div>
        @endif
    </div>
@endsection

@push('modals')
    <div id="createMemberModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white w-full max-w-lg rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-6">
                <h2 class="text-2xl font-semibold mb-2 text-gray-800">Tambah Anggota</h2>
                <p class="text-sm text-gray-500 mb-6">
                    Nomor telepon whatsapp yang aktif. contoh: <code
                        class="font-mono bg-gray-200 px-1 py-0.5 rounded">081234567890</code>
                </p>

                <form method="POST"
                    @if (Auth::user()->role === 'admin') action="{{ route('admin.members.store') }}"
                @elseif (Auth::user()->role === 'kasir')
                    action="{{ route('kasir.members.store') }}" @endif
                    class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" name="name" id="name" required placeholder="Masukkan nama pengguna"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">Telephone</label>
                        <input type="telephone" name="telephone" id="telephone" required placeholder="minimal 12 digit"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div class="pt-4 flex justify-end gap-4">
                        <button type="button" onclick="closeModal('createMemberModal')"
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
@push('scripts')
    <script>
        function handleFieldChange(field) {
            if (field.value !== field.dataset.originalValue) {
                field.form.submit();
            }
        }
    </script>
@endpush
