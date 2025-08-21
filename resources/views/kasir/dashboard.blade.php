@extends('layouts.app')

@section('content')
    @if (Hash::check('password', Auth::user()->password))
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mx-8 my-8 rounded">
            <p class="font-semibold">Peringatan!</p>
            <p>Password Anda masih menggunakan kata sandi default. Harap ubah di halaman profile untuk keamanan akun.</p>
        </div>
    @endif
    <div class="max-w-7xl mx-auto px-6">
        <div class="container mx-4 py-2">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-sm text-gray-600">Selamat Datang, {{ Auth::user()->name }}!</p>
                    <h1 class="text-2xl font-bold text-green-800">Dashboard Kasir</h1>
                </div>

                <form class="flex flex-col sm:flex-row gap-2 sm:gap-4 text-sm">
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        onchange="this.form.submit()"
                        class="rounded border border-gray-300 bg-white text-green-800 px-3 py-1 sm:w-48 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"
                        placeholder="Cari Nama Produk" />

                    <select name="category" id="category" onchange="this.form.submit()"
                        class="rounded border border-gray-300 bg-white text-green-800 px-3 py-1 sm:w-40 focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                        <option value="">Semua Kategori</option>
                        @foreach ($dropdowns as $d)
                            <option value="{{ $d->id }}" {{ request('category') == $d->id ? 'selected' : '' }}>
                                {{ $d->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mx-6 my-6">
            @foreach ($products as $product)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-4">
                    <img src="{{ asset('storage/photos/products/' . $product->photo) }}" alt="Product Photo"
                        class="w-full h-40 object-cover rounded-md mb-4">

                    <h3 class="text-lg font-semibold text-green-800">{{ $product->name }}</h3>

                    @if ($product->selling_price_before !== null)
                        <p class="text-orange-500 font-bold text-xs line-through">Rp.
                            {{ number_format($product->selling_price_before, 2, ',', '.') }}</p>
                        <p class="text-yellow-500 font-bold text-sm">{{ $product->discount->cut }}%
                            {{ $product->discount->name }}</p>
                    @endif

                    <p class="text-green-500 font-bold">Rp. {{ number_format($product->selling_price, 2, ',', '.') }}
                    </p>

                    <p class="text-sm text-gray-600 mt-1 flex items-center gap-2">
                        Kategori:
                        @if ($product->category && $product->category->photo)
                            <img src="{{ asset('storage/photos/categories/' . $product->category->photo) }}"
                                alt="{{ $product->category->name }}" class="w-6 h-6 object-contain">
                        @endif
                        <span class="font-medium">{{ $product->category->name ?? 'Tidak ada' }}</span>
                    </p>

                    <p class="text-sm text-gray-600 mt-1">Ketersediaan: {{ $product->stock }}</p>

                    <p class="text-sm text-gray-700 mt-2 overflow-hidden">
                        {{ $product->description }}
                    </p>

                    <a href="{{ route('add.to.cart', $product->id) }}"
                        class="block mt-4 text-center bg-green-700 hover:bg-green-800 text-white font-medium py-2 px-4 rounded">
                        Add to cart
                    </a>
                </div>
            @endforeach
        </div>

        <div class="fixed bottom-6 right-6 z-50">
            <div class="relative">
                <div id="cart-countdown"
                    class="hidden bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-2 mb-4 rounded">
                    <p class="text-sm flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Your cart will clear in </span>
                        <span id="countdown-timer" class="font-bold">5:00</span>
                    </p>
                </div>
                <!-- Cart Toggle Button -->
                <button id="cart-toggle" type="button"
                    class="bg-green-600 text-white px-4 py-2 rounded-full shadow-lg flex items-center space-x-2 hover:bg-green-800 focus:outline-none relative">
                    <!-- Cart Icon -->
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M16 11V9H4v2h12zm0 2H4v2h12v-2zM4 5h12v2H4V5z" />
                    </svg>

                    <!-- "Keranjang" Text -->
                    <span>Keranjang</span>

                    <!-- Item Count Badge -->
                    <span class="bg-red-500 text-white text-xs font-semibold px-2 py-0.5 rounded-full">
                        {{ array_sum(array_column((array) session('cart'), 'quantity')) }}
                    </span>

                    <!-- Countdown Indicator (initially hidden) -->
                    <span id="cart-countdown"
                        class="absolute -top-2 -right-2 bg-yellow-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full hidden">
                        5:00
                    </span>
                </button>


                <div id="cart-dropdown"
                    class="hidden absolute bottom-full right-0 mb-4 w-80 bg-white text-gray-800 border border-gray-200 rounded-lg shadow-lg p-4 max-h-[400px] overflow-y-auto">

                    <div class="flex justify-between items-center mb-2">
                        <span class="font-semibold text-lg">Your Cart</span>
                        @php
                            $cart = session('cart') ?? [];
                            $totalItems = array_sum(array_column($cart, 'quantity'));
                        @endphp
                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ $totalItems }} items</span>
                    </div>

                    @php $total = 0; @endphp
                    @if (session('cart') && count(session('cart')))
                        <div class="space-y-4">
                            @foreach (session('cart') as $id => $details)
                                @php $total += $details['price'] * $details['quantity']; @endphp
                                <div class="flex items-start space-x-3 border-b pb-3">
                                    <img src="{{ $details['image'] }}" alt="Product Image"
                                        class="w-14 h-14 object-cover rounded-md border">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-semibold">{{ $details['name'] }}</h4>
                                        <p class="text-xs text-gray-600 dark:text-gray-400">Price: Rp.
                                            {{ number_format($details['price'], 0, ',', '.') }}</p>
                                        <div class="flex items-center space-x-2 mt-1">
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <form action="{{ route('cart.decrease') }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $id }}">
                                                <button type="submit"
                                                    class="text-green-800 text-center w-4 rounded text-xs bg-gray-100">-</button>
                                            </form>
                                            <input type="number" name="quantity" value="{{ $details['quantity'] }}"
                                                min="1" readonly
                                                class="w-8 text-center text-xs border rounded px-1 py-0.5 bg-gray-100">
                                            <a href="{{ route('add.to.cart', $id) }}"
                                                class="text-green-800 text-center w-4 rounded text-xs bg-gray-100">+</a>
                                        </div>
                                    </div>
                                    <form action="{{ route('remove.from.cart') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="submit"
                                            class="text-red-500 text-xs hover:underline ml-2">Remove</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500 dark:text-gray-400">Your cart is empty.</p>
                    @endif

                    <div class="mt-4 border-t pt-3">
                        <p class="text-right font-semibold">Total: Rp. {{ number_format($total, 0, ',', '.') }}</p>
                        @if (session('cart') && count(session('cart')))
                            <form action="{{ route('pos.from.cart') }}" method="POST">
                                @csrf
                                @foreach (session('cart') as $id => $details)
                                    <input type="hidden" name="products[{{ $id }}][id]"
                                        value="{{ $id }}">
                                    <input type="hidden" name="products[{{ $id }}][name]"
                                        value="{{ $details['name'] }}">
                                    <input type="hidden" name="products[{{ $id }}][price]"
                                        value="{{ $details['price'] }}">
                                    <input type="hidden" name="products[{{ $id }}][quantity]"
                                        value="{{ $details['quantity'] }}">
                                @endforeach
                                <button type="submit"
                                    class="block mt-2 w-full text-center bg-green-600 text-white py-2 rounded hover:bg-green-700">
                                    Checkout
                                </button>
                            </form>
                        @else
                            <button
                                class="block mt-2 w-full text-center bg-green-400 text-white py-2 rounded cursor-not-allowed"
                                disabled>
                                Checkout
                            </button>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const toggleButton = document.getElementById('cart-toggle');
        const dropdown = document.getElementById('cart-dropdown');

        toggleButton.addEventListener('click', () => {
            dropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function(event) {
            if (!dropdown.contains(event.target) && !toggleButton.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });

        @if (session('open_cart'))
            dropdown.classList.remove('hidden');
        @endif

        document.addEventListener('DOMContentLoaded', function() {
            const cartButton = document.getElementById('cart-toggle');
            const countdownElement = document.getElementById('cart-countdown');
            let countdownInterval;
            let timeoutDuration = 1 * 10;
            let remainingTime = timeoutDuration;
            let cartHasItems = {{ session()->has('cart') ? 'true' : 'false' }};

            if (cartHasItems) {
                startCountdown();
            }

            function startCountdown() {
                countdownElement.classList.remove('hidden');
                clearInterval(countdownInterval);
                remainingTime = timeoutDuration;
                updateCountdownDisplay();

                countdownInterval = setInterval(() => {
                    remainingTime--;
                    updateCountdownDisplay();

                    if (remainingTime <= 0) {
                        clearInterval(countdownInterval);
                        clearCart();
                    }
                }, 1000);
            }

            function updateCountdownDisplay() {
                const minutes = Math.floor(remainingTime / 60);
                const seconds = remainingTime % 60;
                countdownElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

                if (remainingTime <= 30) {
                    countdownElement.classList.remove('bg-yellow-500');
                    countdownElement.classList.add('bg-red-500');
                }
            }

            function clearCart() {
                fetch('{{ route('cart.clear') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        countdownElement.classList.add('hidden');
                        // Update cart count
                        document.querySelector('.bg-red-500').textContent = '0';
                    })
                    .catch(error => {
                        window.location.reload();
                    });
            }

            cartButton.addEventListener('click', resetCountdown);

            ['keydown'].forEach(event => {
                window.addEventListener(event, resetCountdown, {
                    passive: true
                });
            });

            function resetCountdown() {
                if (cartHasItems) {
                    countdownElement.classList.remove('bg-red-500');
                    countdownElement.classList.add('bg-yellow-500');
                    startCountdown();
                }
            }
        });
    </script>
@endpush
