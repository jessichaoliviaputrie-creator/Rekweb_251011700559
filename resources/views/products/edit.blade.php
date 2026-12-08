<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Form Edit Produk --}}
                <form action="{{ route('products.update', $product->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Pilihan Kategori --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">
                            Kategori Produk:
                        </label>

                        <select name="category_id"
                            class="w-full border-gray-300 rounded-md shadow-sm">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Judul Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">
                            Judul Produk:
                        </label>

                        <input type="text" name="title"
                            value="{{ old('title', $product->title) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    {{-- Deskripsi Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">
                            Deskripsi Produk:
                        </label>

                        <textarea name="description" rows="3"
                            class="w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea>
                    </div>

                    {{-- Harga Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">
                            Harga (Rp):
                        </label>

                        <input type="number" name="price"
                            value="{{ old('price', $product->price) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    {{-- Jumlah Stok --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">
                            Jumlah Stok:
                        </label>

                        <input type="number" name="stock"
                            value="{{ old('stock', $product->stock) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    {{-- Upload Gambar Produk --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">
                            Gambar Produk:
                        </label>

                        <input type="file" name="image" accept="image/*"
                            class="w-full border rounded p-2">

                        @error('image')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror

                        {{-- Preview gambar lama --}}
                        @if ($product->image)
                            <div class="mt-3">
                                <p class="text-sm text-gray-600 mb-2">
                                    Gambar saat ini:
                                </p>

                                <img src="{{ asset('storage/' . $product->image) }}"
                                    alt="Gambar Produk"
                                    width="120"
                                    class="rounded shadow">
                            </div>
                        @else
                            <p class="text-gray-500 text-sm mt-2">
                                Belum ada gambar produk.
                            </p>
                        @endif
                    </div>

                    {{-- Tombol Action --}}
                    <div class="flex items-center gap-2 mt-6">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md">
                            Perbarui Produk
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