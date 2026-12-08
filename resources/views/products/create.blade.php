<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Produk Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Menampilkan Pesan Error Validasi Server-side --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Tambah Produk --}}
                <form action="{{ route('products.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    {{-- Pilihan Kategori --}}
                    <div class="mb-4">
                        <label for="category_id" class="block text-gray-700 font-bold mb-2">
                            Kategori Produk:
                        </label>

                        <select name="category_id" id="category_id"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                            <option value="">-- Pilih Kategori --</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Judul Produk --}}
                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-bold mb-2">
                            Judul Produk:
                        </label>

                        <input type="text" name="title" id="title"
                            value="{{ old('title') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                    </div>

                    {{-- Deskripsi Produk --}}
                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 font-bold mb-2">
                            Deskripsi Produk:
                        </label>

                        <textarea name="description" id="description" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">{{ old('description') }}</textarea>
                    </div>

                    {{-- Harga Produk --}}
                    <div class="mb-4">
                        <label for="price" class="block text-gray-700 font-bold mb-2">
                            Harga (Rp):
                        </label>

                        <input type="number" name="price" id="price"
                            value="{{ old('price') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                    </div>

                    {{-- Stok Produk --}}
                    <div class="mb-4">
                        <label for="stock" class="block text-gray-700 font-bold mb-2">
                            Jumlah Stok:
                        </label>

                        <input type="number" name="stock" id="stock"
                            value="{{ old('stock') }}"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                    </div>

                    {{-- Upload Gambar Produk --}}
                    <div class="mb-4">
                        <label for="image" class="block text-gray-700 font-bold mb-2">
                            Gambar Produk:
                        </label>

                        <input type="file" name="image" id="image"
                            accept="image/*"
                            class="w-full border rounded p-2">

                        @error('image')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Tombol Action --}}
                    <div class="flex items-center gap-2 mt-6">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">
                            Simpan Produk
                        </button>

                        <a href="{{ route('products.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-md">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>