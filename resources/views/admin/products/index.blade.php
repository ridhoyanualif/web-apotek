@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between gap-4 mt-6 mb-4">
            <h1 class="text-2xl font-bold text-green-800">Daftar Potongan</h1>
            <div class="flex items-center gap-2">
                <a href="{{ route('products.labels') }}"
                    class="cursor-pointer inline-flex items-center px-4 py-2 bg-green-700 text-white text-sm font-semibold text-xl rounded-md shadow hover:bg-green-800">
                    Unduh Label
                </a>
                <a onclick="openModal('createProdukModal', event)"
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

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                <div class="flex items-center">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 p-4">
            @foreach ($products as $product)
                <div class="flex flex-col bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <!-- Photo -->
                    <form method="POST" action="{{ route('admin.products.update.photo', $product->id) }}"
                        enctype="multipart/form-data" class="flex justify-center items-center pt-4 px-2 pb-2">
                        @csrf
                        <div class="avatar-wrapper cursor-pointer w-14 h-14 relative group">
                            @if ($product->photo)
                                <img src="{{ asset('storage/photos/products/' . $product->photo) }}"
                                    class="w-full h-full rounded object-cover">
                            @else
                                {!! Avatar::create($product->name)->setShape('circle')->setDimension(96)->setFontSize(24)->toSvg() !!}
                            @endif
                            <div
                                class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center rounded opacity-0 group-hover:opacity-100 transition">
                                <span class="text-3xl font-bold text-white">+</span>
                            </div>
                        </div>
                        <input type="file" name="photo" id="profile-input" class="hidden" accept="image/*"
                            onchange="this.form.submit()">
                    </form>

                    <!-- Name + Buttons -->
                    <div class="flex-1 px-5 pb-4 flex flex-col justify-between">
                        <div>
                            <p class="text-lg font-semibold text-gray-900 truncate">{{ $product->name }}</p>
                            <p class="text-sm text-gray-500 mb-1">{{ $product->stock }} Buah</p>
                            <div class="flex items-center gap-2 mb-1">
                                <img src="{{ asset('storage/photos/categories/' . $product->category->photo) }}"
                                    alt="" class="w-6 h-6 rounded-full object-cover border border-gray-300">
                                <span class="text-sm text-gray-700">{{ $product->category->name }}</span>
                            </div>
                            @if (isset($product->selling_price_before))
                                <div class="flex flex-col mt-2">
                                    <span
                                        class="text-xs font-semibold text-white bg-blue-600 rounded px-2 py-0.5 shadow w-fit">
                                        {{ $product->discount->cut }}% {{ $product->discount->name }}
                                    </span>
                                    <div>
                                        <span class="text-red-600 line-through mr-2">
                                            {{ 'Rp. ' . number_format($product->selling_price_before, 2, ',', '.') }}
                                        </span>
                                        <span class="text-green-700 font-bold">
                                            {{ 'Rp. ' . number_format($product->selling_price, 2, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <p class="text-base font-medium text-gray-800 mt-2">
                                    <span class="text-green-700 font-bold">
                                        {{ 'Rp. ' . number_format($product->selling_price, 2, ',', '.') }}
                                    </span>
                                </p>
                            @endif
                        </div>
                        <div class="mt-4 flex gap-2">
                            <form action="{{ route('admin.products.show', $product->id) }}" method="POST">
                                @csrf
                                @method('GET')
                                <button type="submit"
                                    class="px-4 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded-md text-sm font-medium transition">
                                    Ubah
                                </button>
                            </form>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-4 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-sm font-medium transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@push('modals')
    <div id="createProdukModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white w-full max-w-lg rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-6">
                <h2 class="text-2xl font-semibold mb-2 text-gray-800">Tambah Produk</h2>
                <p class="text-sm text-gray-500 mb-6">
                    Ingin generate barcode? tinggalkan input: <code
                        class="font-mono bg-gray-200 px-1 py-0.5 rounded">Barcode</code>
                </p>

                <form method="POST" action="{{ route('admin.products.store') }}" class="space-y-5"
                    enctype="multipart/form-data">
                    @csrf

                    <div>
                        <label for="barcode" class="block text-sm font-medium text-gray-700 mb-1">Barcode</label>
                        <input type="number" name="barcode" id="barcode" placeholder="Masukkan barcode"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                        <input type="file" name="photo" required
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2"
                            accept="image/*">
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" name="name" id="name" required placeholder="Masukkan nama produk"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <input type="text" name="description" id="description" required
                            placeholder="Masukkan deskripsi produk"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="kadaluarsa" class="block text-sm font-medium text-gray-700 mb-1">Waktu
                            Kadaluarsa</label>
                        <input type="datetime-local" name="kadaluarsa" id="kadaluarsa" required
                            placeholder="Masukkan waktu kadaluarsa"
                            class="block w-full mb-4 rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori
                            Produk</label>
                        <select name="kategori" id="kategori"
                            class="block w-full mb-4 rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="stok" class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" name="stok" id="stok" placeholder="Masukkan stok produk"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="modal" class="block text-sm font-medium text-gray-700 mb-1">Modal</label>
                        <input type="number" name="modal" id="modal" placeholder="Masukkan modal produk"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div>
                        <label for="modal" class="block text-sm font-medium text-gray-700 mb-1">Harga Jual</label>
                        <input type="number" name="harga_jual" id="harga_jual" placeholder="Masukkan harga jual produk"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div class="pt-4 flex justify-end gap-4">
                        <button type="button" onclick="closeModal('createProdukModal')"
                            class="px-5 py-2 bg-white text-green-800 border border-gray-300 rounded-md hover:bg-gray-100">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-green-700 text-white rounded-md hover:bg-green-800">
                            Simpan
                        </button>
                    </div>
            </div>
        </div>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.addEventListener('click', function(e) {
                    if (e.target.closest('.avatar-wrapper')) {
                        const wrapper = e.target.closest('.avatar-wrapper');
                        const fileInput = wrapper.nextElementSibling;
                        fileInput.click();
                    }
                });
            });

            function handleFieldChange(field) {
                if (field.value !== field.dataset.originalValue) {
                    field.form.submit();
                }
            }
        </script>
    @endpush
