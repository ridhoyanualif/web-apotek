@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between gap-4 mt-6 mb-4">
            <h1 class="text-2xl font-bold text-green-800">Daftar Potongan</h1>
            <div class="flex items-center gap-2">
                <a onclick="openModal('createDiscountModal', event)"
                    class="cursor-pointer inline-flex items-center px-4 py-2 bg-green-700 text-white text-sm font-semibold text-xl rounded-md shadow hover:bg-green-800">
                    +
                </a>
            </div>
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
        <table class="mt-8 min-w-full divide-y divide-gray-200 bg-white shadow-md rounded-t-lg overflow-hidden">
            <thead class="bg-green-700 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider">Nama</th>
                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider">Deskripsi</th>
                    <th class="py-3 text-left text-xs font-medium uppercase tracking-wider">Potongan (%)</th>
                    <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider">Dimulai Pada</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Berakhir Pada</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Produk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($discounts as $discount)
                    <tr>
                        <form method="POST" action="{{ route('admin.discounts.update', $discount->id) }}">
                            @csrf
                            @method('PUT')
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $discount->id }}</td>
                            <td class="px-3 py-4 text-sm text-gray-800"><input
                                    class="focus:outline-none focus:border-b focus:border-gray-400" type="text"
                                    name="name" value="{{ $discount->name }}" onchange="this.form.submit()"></td>
                            <td class="px-3 py-4 text-sm text-gray-800"><input name="description"
                                    class="focus:outline-none focus:border-b focus:border-gray-400" type="text"
                                    value="{{ $discount->description }}" onchange="this.form.submit()"></td>
                            <td class="px-3 py-4 text-sm text-gray-800">
                                <div class="relative">
                                    <input name="cut"
                                        class="focus:outline-none focus:border-b focus:border-gray-400" type="number"
                                        value="{{ $discount->cut }}" onchange="this.form.submit()">
                                    <span class="absolute inset-y-0 ml-6 flex items-center text-gray-500 pointer-events-none text-sm">%</span>
                                </div>
                            </td>
                            <td class="px-3 py-4 text-sm text-gray-800"><input name="start_datetime"
                                    class="focus:outline-none focus:border-b focus:border-gray-400" type="datetime-local"
                                    value="{{ $discount->start_datetime }}" onchange="this.form.submit()"></td>
                            <td class="px-6 py-4 text-sm text-gray-800"><input name="end_datetime"
                                    class="focus:outline-none focus:border-b focus:border-gray-400" type="datetime-local"
                                    value="{{ $discount->end_datetime }}" onchange="this.form.submit()"></td>
                            <td class="px-3 py-4 text-sm text-gray-800">
                                @foreach ($products as $product)
                                    @if ($discount->products->contains($product->id))
                                        <span>
                                            {{ $product->name }},
                                        </span>
                                    @endif
                                @endforeach
                            </td>
                        </form>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2 h-full">
                                <form action="{{ route('admin.discounts.destroy', $discount->id) }}" method="POST">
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
        @if ($discounts->isEmpty())
            <div class="text-center py-4 text-gray-500 bg-gray-100 rounded-b">No discounts found.</div>
        @endif
    </div>
@endsection

@push('modals')
    <div id="createDiscountModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white w-full max-w-lg rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-6">
                <h2 class="text-2xl font-semibold mb-2 text-gray-800">Tambah Potongan</h2>
                <p class="text-sm text-gray-500 mb-6">
                    Potongan dalam persen. nilai diantara: <code
                        class="font-mono bg-gray-200 px-1 py-0.5 rounded">1-100%</code>
                </p>

                <form method="POST" action="{{ route('admin.discounts.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" name="name" id="name" required placeholder="Masukkan nama potongan"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <input type="text" name="description" id="description" required
                            placeholder="Masukkan deskripsi potongan"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="cut" class="block text-sm font-medium text-gray-700 mb-1">Potongan</label>
                        <div class="relative mb-4">
                            <input type="number" name="cut" id="cut" required placeholder="Masukkan potongan"
                                class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2 pr-10">
                            <span
                                class="absolute inset-y-0 right-3 flex items-center text-gray-500 pointer-events-none text-base">%</span>
                        </div>

                        <div>
                            <label for="start_datetime" class="block text-sm font-medium text-gray-700 mb-1">Dimulai
                                Pada</label>
                            <input type="datetime-local" name="start_datetime" id="start_datetime" required
                                placeholder="Masukkan waktu mulai potongan"
                                class="block w-full mb-4 rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                        </div>

                        <div>
                            <label for="end_datetime" class="block text-sm font-medium text-gray-700 mb-1">Berakhir
                                Pada</label>
                            <input type="datetime-local" name="end_datetime" id="end_datetime" required
                                placeholder="Masukkan waktu berakhir potongan"
                                class="block w-full mb-4 rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                        </div>

                        <div>
                            <label for="end_datetime" class="block text-sm font-medium text-gray-700 mb-1">Pilih
                                Produk: <code
                        class="font-mono bg-gray-200 px-1 py-0.5 rounded">Ctrl</code></label>
                            <select name="produk[]" id="produk" multiple class="form-control">
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} - {{ $product->category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="pt-4 flex justify-end gap-4">
                            <button type="button" onclick="closeModal('createDiscountModal')"
                                class="px-5 py-2 bg-white text-green-800 border border-gray-300 rounded-md hover:bg-gray-100">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-5 py-2 bg-green-700 text-white rounded-md hover:bg-green-800">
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
