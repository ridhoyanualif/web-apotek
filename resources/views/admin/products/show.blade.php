@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between mt-6 mb-4">
            <h1 class="text-2xl font-bold text-green-800">Rincian Produk</h1>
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
        <div class="bg-white p-6 rounded-lg shadow-md max-w-3xl mx-auto">
            <!-- Photo & Basic Info Section -->
            <div class="flex items-start gap-6 mb-8">
                <!-- Photo Upload -->
                <form method="POST" action="{{ route('admin.products.update.photo', $product->id) }}"
                    enctype="multipart/form-data" class="flex-shrink-0">
                    @csrf
                    <div id="avatar-wrapper" class="w-24 h-24 cursor-pointer relative group rounded-lg overflow-hidden">
                        @if ($product->photo)
                            <img src="{{ asset('storage/photos/products/' . $product->photo) }}"
                                class="w-full h-full object-cover bg-gray-100">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif

                        <!-- Hover overlay -->
                        <div
                            class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
                    <input type="file" name="photo" id="profile-input" class="hidden" accept="image/*"
                        onchange="this.form.submit()">
                </form>

                <!-- Product Info -->
                <form method="POST" action="{{ route('admin.products.update', $product->id) }}" class="flex-1 space-y-3">
                    @csrf
                    @method('PUT')

                    <div>
                        <input
                            class="w-full text-2xl font-bold text-gray-800 bg-transparent focus:outline-none px-0 py-1 border-b border-transparent focus:border-green-500 transition-colors"
                            value="{{ $product->name }}" type="text" name="name" onchange="this.form.submit()">
                    </div>

                    <div>
                        <textarea
                            class="w-full text-gray-600 bg-transparent focus:outline-none px-0 py-1 border-b border-transparent focus:border-green-300 transition-colors resize-none"
                            name="description" rows="2" onchange="this.form.submit()">{{ $product->description }}</textarea>
                    </div>

                    <div>
                        <select
                            class="text-sm text-gray-600 bg-transparent focus:outline-none px-0 py-1 border-b border-transparent focus:border-green-300 transition-colors w-full"
                            name="kategori" onchange="this.form.submit()">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $product->category->id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
            </div>

            <!-- Product Details Section -->
            <div class="border-t pt-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-6">Product Details</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kadaluarsa</label>
                            <input type="date" name="kadaluarsa" value="{{ $product->expired_date }}"
                                onchange="this.form.submit()"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                            <input type="number" name="stok" value="{{ $product->stock }}"
                                onchange="this.form.submit()"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Potongan</label>
                            <select name="potongan" onchange="this.form.submit()" id="potongan"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                <option value="">Tidak memilih potongan</option>
                                @foreach ($discounts as $discount)
                                    <option value="{{ $discount->id }}" {{ $product->discount?->id == $discount->id ? 'selected' : '' }}>{{ $discount->cut }}% {{ $discount->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-4">
                        @if ($product->fid_discount === null)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual</label>
                                <input type="number" name="harga_jual" value="{{ $product->selling_price }}"
                                    onchange="this.form.submit()"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Modal</label>
                                <input type="number" name="modal" value="{{ $product->modal }}"
                                    onchange="this.form.submit()"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Untung</label>
                                <input type="number" value="{{ $product->profit }}"
                                    class="w-full px-4 py-2 bg-gray-100 rounded-lg" readonly>
                            </div>
                        @else
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-yellow-700">
                                            Produk sedang dalam discount aktif. Harga tidak dapat diubah.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-4 pt-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Harga Jual</label>
                                    <div class="text-lg font-medium text-gray-900">
                                        <input type="number" name="harga_jual" class="hidden" value="{{ $product->selling_price }}" readonly>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Modal</label>
                                    <div class="text-lg font-medium text-gray-900">
                                        <input type="number" name="modal" value="{{ $product->modal }}" readonly class="hidden">Rp {{ number_format($product->modal, 0, ',', '.') }}</div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Untung</label>
                                    <div class="text-lg font-medium text-green-600">Rp
                                        {{ number_format($product->profit, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                    </form>
                </div>
            </div>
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
