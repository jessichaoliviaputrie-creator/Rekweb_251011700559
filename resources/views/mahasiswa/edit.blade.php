
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Data Mahasiswa
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-white p-6 rounded-lg shadow">

                <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nim">NIM</label>
                        <input type="text"
                               id="nim"
                               name="nim"
                               value="{{ old('nim', $mahasiswa->nim) }}"
                               class="block w-full border rounded p-2">

                        @error('nim')
                            <p class="text-red-600 text-sm">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama', $mahasiswa->nama) }}"
                               class="block w-full border rounded p-2">

                        @error('nama')
                            <p class="text-red-600 text-sm">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="jurusan">Program Studi / Jurusan</label>
                        <input type="text"
                               id="jurusan"
                               name="jurusan"
                               value="{{ old('jurusan', $mahasiswa->jurusan) }}"
                               class="block w-full border rounded p-2">

                        @error('jurusan')
                            <p class="text-red-600 text-sm">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="submit"
                                class="bg-amber-600 text-white px-5 py-2 rounded">
                            Perbarui Data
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
