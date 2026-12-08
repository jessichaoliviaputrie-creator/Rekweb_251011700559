
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Pesan sukses --}}
                    @if (session('success'))
                        <div class="mb-4 rounded bg-green-100 p-3 text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Judul dan tombol tambah --}}
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="text-lg font-semibold">
                            Data Mahasiswa
                        </h3>

                        @if(auth()->user()->role === 'admin')
                        <a href="{{ route('mahasiswa.create') }}"
                           class="rounded bg-blue-600 px-4 py-2 text-white">
                            + Tambah Mahasiswa
                        </a>
                        @endif
                    </div>

                    {{-- Tabel mahasiswa --}}
                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-2 text-left border">No</th>
                                    <th class="p-2 text-left border">NIM</th>
                                    <th class="p-2 text-left border">Nama</th>
                                    <th class="p-2 text-left border">Jurusan</th>
                                    @if(auth()->user()->role === 'admin')
                                        <th class="p-2 text-center border">Aksi</th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($mahasiswa as $mhs)
                                    <tr>
                                        <td class="p-2 border">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="p-2 border">
                                            {{ $mhs->NIM }}
                                        </td>

                                        <td class="p-2 border">
                                            {{ $mhs->nama }}
                                        </td>

                                        <td class="p-2 border">
                                            {{ $mhs->jurusan }}
                                        </td>

                                        @if(auth()->user()->role === 'admin')
                                            <td class="p-2 border">
                                                <div class="flex justify-center gap-2">

                                                {{-- Tombol edit --}}
                                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                                                  class="bg-amber-600 text-white px-3 py-1 rounded">
                                                    Edit
                                                </a>

                                                {{-- Tombol hapus --}}
                                                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="rounded bg-red-600 px-3 py-1 text-white">
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="p-4 text-center">
                                            Belum ada data mahasiswa.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
