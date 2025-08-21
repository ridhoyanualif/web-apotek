@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between mt-6 mb-4">
            <h1 class="text-2xl font-bold text-green-800">Daftar Kategori</h1>

            <a onclick="openModal('createKategoriModal', event)"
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

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3 p-4">
            @foreach ($categories as $category)
                <div class="flex items-center gap-3 p-3 bg-white rounded-md border border-gray-200">
                    <!-- Photo -->
                    <form method="POST" action="{{ route('admin.categories.update.photo', $category->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="avatar-wrapper w-20 h-20 cursor-pointer relative group">
                            @if ($category->photo)
                                <img src="{{ asset('storage/photos/categories/' . $category->photo) }}"
                                    class="w-full h-full rounded-full object-cover">
                            @else
                                {!! Avatar::create($category->name)->setShape('circle')->setDimension(80)->setFontSize(18)->toSvg() !!}
                            @endif

                            {{-- Plus on hover --}}
                            <div
                                class="absolute inset-0 bg-black bg-opacity-60 flex items-center justify-center rounded-full opacity-0 group-hover:opacity-100 transition">
                                <span class="text-4xl bold text-white">+</span>
                            </div>
                        </div>
                        <input type="file" name="photo" id="profile-input" class="hidden" accept="image/*"
                            onchange="this.form.submit()">
                    </form>

                    <!-- Name + Buttons -->
                    <div class="flex-1 min-w-0">
                        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" class="flex-1">
                            @csrf
                            @method('PUT')
                            <input
                                class="text-base font-medium text-gray-800 truncate bg-transparent truncate focus:outline-none px-0 py-1"
                                value="{{ $category->name }}" type="text" name="name" onchange="this.form.submit()">
                        </form>
                        <div class="mt-1 flex gap-1.5">
                            <!-- Buttons -->
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-sm font-medium">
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
    <div id="createKategoriModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white w-full max-w-lg rounded-xl shadow-lg overflow-hidden">
            <div class="px-8 py-6">
                <h2 class="text-2xl font-semibold mb-2 text-gray-800">Tambah Kategori</h2>
                <p class="text-sm text-gray-500 mb-6">
                    Nama kategori tidak boleh sama dengan kategori yang sudah ada.
                </p>

                <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-5"
                    enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                        <input type="file" name="photo" required
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2"
                            accept="image/*">
                    </div>
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" name="name" id="name" required placeholder="Masukkan nama kategori"
                            class="block w-full rounded-md bg-gray-200 border-gray-300 shadow-sm focus:ring-green-500 focus:border-green-500 text-base px-4 py-2">
                    </div>

                    <div class="pt-4 flex justify-end gap-4">
                        <button type="button" onclick="closeModal('createKategoriModal')"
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
