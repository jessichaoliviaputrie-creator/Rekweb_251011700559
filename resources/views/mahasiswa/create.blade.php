
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Data Mahasiswa
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-white p-6 rounded-lg shadow">

                <form action="{{ route('mahasiswa.store') }}" method="POST">
                    @csrf

                    {{-- Input NIM --}}
                    <div class="mb-4">
                        <label for="nim">NIM</label>
                        <input type="text"
                               id="nim"
                               name="nim"
                               value="{{ old('nim') }}"
                               placeholder="Contoh: 2021001"
                               class="block w-full border rounded p-2"
                               required>

                        @error('nim')
                            <p class="text-red-600 text-sm">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Input nama --}}
                    <div class="mb-4">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama') }}"
                               placeholder="Masukkan nama lengkap"
                               class="block w-full border rounded p-2"
                               required>

                        @error('nama')
                            <p class="text-red-600 text-sm">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Input jurusan --}}
                    <div class="mb-4">
                        <label for="jurusan">Program Studi / Jurusan</label>
                        <input type="text"
                               id="jurusan"
                               name="jurusan"
                               value="{{ old('jurusan') }}"
                               placeholder="Contoh: Sistem Informasi"
                               class="block w-full border rounded p-2"
                               required>

                        @error('jurusan')
                            <p class="text-red-600 text-sm">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="flex gap-3 mt-6">
                        <button type="submit"
                                class="bg-blue-600 text-white px-5 py-2 rounded">
                            Simpan Data
                        </button>

                        <a href="{{ route('mahasiswa.index') }}"
                           class="bg-gray-200 px-5 py-2 rounded">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
