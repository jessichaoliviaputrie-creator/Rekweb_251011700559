<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('About Me') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Card Profil Simpel -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 text-center">
                
                <!-- Foto Profil (Ukuran Pas & Proporsional) -->
                <div class="flex justify-center mb-6">
                    <img
                        src="{{ asset('images/profile(2).jpg') }}"
                        alt="Foto Profil jesica olivia"
                        class="w-22 h-20 rounded-full object-cover shadow-md border-4 border-gray-100"
                    >
                </div>

                <!-- Nama & Deskripsi Ringkas -->
                <h1 class="text-2xl font-bold text-gray-900">Jessicha Olivia Putrie</h1>
                <p class="text-sm text-gray-500 mt-1">Mahasiswa Sistem Informasi S-1 • Universitas Pamulang</p>

                <!-- Identitas Detail -->
                <div class="mt-8 pt-6 border-t border-gray-100 max-w-md mx-auto text-left space-y-3">
                    <div class="flex justify-between py-1 border-b border-gray-50 text-sm">
                        <span class="font-medium text-gray-500">NIM</span>
                        <span class="font-semibold text-gray-800">251011700559</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-gray-50 text-sm">
                        <span class="font-medium text-gray-500">Email</span>
                        <span class="font-semibold text-gray-800">Jesica123@gmail.com</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-gray-50 text-sm">
                        <span class="font-medium text-gray-500">No.telepon</span>
                        <span class="font-semibold text-gray-800">085867290823</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-gray-50 text-sm">
                        <span class="font-medium text-gray-500">Program Studi</span>
                        <span class="font-semibold text-gray-800">Sistem Informasi S-1</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-gray-50 text-sm">,
                        <span class="font-medium text-gray-500">Mata Kuliah</span>
                        <span class="font-semibold text-gray-800">Rekayasa Web</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-gray-50 text-sm">
                        <span class="font-medium text-gray-500">Tempat, Tanggal Lahir</span>
                        <span class="font-semibold text-gray-800">Jakarta,21 Desember 2006</span>
                    </div>

                    <div class="flex justify-between py-1 border-b border-gray-50 text-sm">
                        <span class="font-medium text-gray-500">Framework</span>
                        <span class="font-semibold text-indigo-600">Laravel 13</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>