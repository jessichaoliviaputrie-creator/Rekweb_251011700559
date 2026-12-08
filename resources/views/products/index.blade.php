
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Products') }}
            </h2>

            @if (auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('products.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow">
                    + Tambah Produk
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                {{-- Pesan sukses --}}
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase border">No</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase border">Nama Produk</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase border">Gambar Produk</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase border">Deskripsi</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase border">Harga</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase border">Stok</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase border">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50">

                                    <td class="px-4 py-4 text-sm text-gray-600 text-center border">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-4 py-4 text-sm font-semibold text-gray-800 border">
                                        {{ $product->title }}
                                    </td>

                                    {{-- Gambar Produk --}}
                                    <td class="px-4 py-4 text-center border">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="Gambar Produk"
                                                 width="80"
                                                 class="rounded-lg shadow mx-auto">
                                        @else
                                            <span class="text-gray-400 text-sm">
                                                Belum ada gambar
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4 text-sm text-gray-600 border">
                                        {{ $product->description ?? '-' }}
                                    </td>

                                    <td class="px-4 py-4 text-sm text-gray-700 text-center border whitespace-nowrap">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-4 text-sm text-gray-700 text-center border">
                                        {{ $product->stock }}
                                    </td>

                                    {{-- Tombol Aksi --}}
                                    <td class="px-4 py-4 text-center border">
                                        <div style="display: flex; align-items: center; justify-content: center; gap: 8px; flex-wrap: wrap;">

                                            {{-- Detail untuk semua user --}}
                                            <a href="{{ route('products.show', $product->id) }}"
                                               style="background-color: #2563eb; color: white; padding: 9px 16px; border-radius: 7px; font-size: 13px; font-weight: bold; text-decoration: none; display: inline-block; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                                                Detail
                                            </a>

                                            {{-- Edit dan Hapus khusus Admin --}}
                                            @if (auth()->check() && auth()->user()->role === 'admin')

                                                <a href="{{ route('products.edit', $product->id) }}"
                                                   style="background-color: #f59e0b; color: #ffffff; padding: 9px 16px; border-radius: 7px; font-size: 13px; font-weight: bold; text-decoration: none; display: inline-block; border: 1px solid #d97706; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                                                    Edit
                                                </a>

                                                <form action="{{ route('products.destroy', $product->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            style="background-color: #dc2626; color: white; padding: 9px 16px; border-radius: 7px; font-size: 13px; font-weight: bold; border: none; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                                                        Hapus
                                                    </button>
                                                </form>

                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500 border">
                                        Data produk masih kosong.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
