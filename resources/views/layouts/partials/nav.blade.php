<nav class="w-full bg-white shadow-md px-6 py-3 flex items-center justify-between">

    <a
        @if (Auth::user()->role === 'admin') href="{{ route('admin.dashboard') }}"
                @elseif (Auth::user()->role === 'kasir') href="{{ route('kasir.dashboard') }}" @endif>
        <div class="flex items-center space-x-3">
            <img src="{{ asset('favicon.png') }}" alt="Logo"
                class="h-10 w-10 rounded-full border border-green-300 shadow-sm">
            <span class="text-xl font-semibold text-green-800">Web-Apotek</span>
        </div>
    </a>

    <div class="flex items-center space-x-6">
        <div class="flex items-center space-x-6 font-medium">
            <a
                @if (Auth::user()->role === 'admin') href="{{ route('admin.dashboard') }}"
                @elseif (Auth::user()->role === 'kasir') href="{{ route('kasir.dashboard') }}" @endif>
                <div
                    class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('admin.dashboard') || request()->routeIs('kasir.dashboard') ? 'border-b-2 border-green-600' : '' }}">
                    Beranda
                </div>
            </a>
            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin.users.index') }}">
                    <div
                        class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('admin.users.index') ? 'border-b-2 border-green-600' : '' }}">
                        Pengguna
                    </div>
                </a>
                <a href="{{ route('admin.categories.index') }}">
                    <div
                        class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('admin.categories.index') ? 'border-b-2 border-green-600' : '' }}">
                        Kategori
                    </div>
                </a>
                <a href="{{ route('admin.products.index') }}">
                    <div
                        class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('admin.products.index') ? 'border-b-2 border-green-600' : '' }}">
                        Produk
                    </div>
                </a>
                <a href="{{ route('admin.members.index') }}">
                    <div
                        class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('admin.members.index') ? 'border-b-2 border-green-600' : '' }}">
                        Anggota
                    </div>
                </a>
                <a href="{{ route('admin.discounts.index') }}">
                    <div class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('admin.discounts.index') ? 'border-b-2 border-green-600' : '' }}">
                        Potongan
                    </div>
                </a>
                <a href="{{ route('history.index') }}">
                    <div class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('history.index') ? 'border-b-2 border-green-600' : '' }}">
                        Riwayat
                    </div>
                </a>
            @endif
            @if (Auth::user()->role === 'kasir')
                <a href="{{ route('kasir.members.index') }}">
                    <div class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('kasir.members.index') ? 'border-b-2 border-green-600' : '' }}">
                        Anggota
                    </div>
                </a>
                <a href="{{ route('pos.index') }}">
                    <div class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('pos.index') ? 'border-b-2 border-green-600' : '' }}">
                        Kassa
                    </div>
                </a>
                <a href="{{ route('history.index') }}">
                    <div class="text-green-800 px-2 pb-1 hover:border-b-2 hover:border-green-600 {{ request()->routeIs('history.index') ? 'border-b-2 border-green-600' : '' }}">
                        Riwayat
                    </div>
                </a>
            @endif
        </div>
    </div>

    <div class="flex items-center space-x-4">
        @auth
            <a @if (Auth::user()->role === 'admin') href="{{ route('admin.profile.index') }}"
                @elseif (Auth::user()->role === 'kasir') href="{{ route('kasir.profile.index') }}" @endif
                class="flex items-center space-x-2 group bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-md">
                @if (Auth::user()->photo)
                    <img src="{{ asset('storage/photos/profiles/' . Auth::user()->photo) }}" alt="Profile Photo"
                        class="w-8 h-8 rounded-full object-cover ring-1 ring-green-500 group-hover:ring-green-700 transition" />
                @else
                    <div class="w-8 h-8">
                        {!! Avatar::create(Auth::user()->name)->setShape('circle')->setDimension(32)->setFontSize(18)->toSvg() !!}
                    </div>
                @endif
                <span class="text-green-700 font-medium">
                    {{ Auth::user()->name }}
                </span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" onclick="this.form.submit()" class="text-red-600 hover:text-red-700 font-semibold">
                    Keluar
                </button>
            </form>
        @endauth
    </div>
</nav>

@push('scripts')
    <script>
        window.openModal = function(modalId) {
            const button = event.currentTarget;
            const modal = document.getElementById(modalId);
            if (modal) {
                // const name = button.getAttribute('data-name');
                // if (name && document.getElementById('namePlaceholder')) {
                // document.getElementById('namePlaceholder').textContent = name;
                // }
                modal.classList.remove('hidden');
                modal.style.display = 'flex';
            } else {
                console.error("Modal ID not found:", modalId);
            }
        };

        window.closeModal = function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
                modal.style.display = 'none';
            }
        };
    </script>
@endpush
